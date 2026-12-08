<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\RewardCategory;
use App\Models\Role;
use App\Models\Student;
use App\Models\StudentPoint;
use App\Models\StudentReward;
use App\Models\User;
use Database\Seeders\DisciplineStageSeeder;
use Database\Seeders\RewardCategorySeeder;
use Database\Seeders\RolesTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class StudentRewardCartTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected AcademicPeriod $period;

    protected RewardCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesTableSeeder::class);
        $this->seed(DisciplineStageSeeder::class);
        $this->seed(RewardCategorySeeder::class);

        $year = AcademicYear::factory()->create(['is_active' => true]);
        $this->period = AcademicPeriod::factory()->create([
            'academic_year_id' => $year->id,
            'is_current' => true,
        ]);

        $role = Role::where('name', 'admin')->first() ?? Role::create([
            'id' => Str::uuid()->toString(),
            'name' => 'admin',
            'display_name' => 'Administrator',
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'role_id' => $role->id,
        ]);
        $this->admin->roles()->sync([$role->id]);

        $this->category = RewardCategory::first();
    }

    public function test_can_view_student_reward_create_cart_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('student-rewards.create'));

        $response->assertStatus(200);
        $response->assertSee('Beri Reward Siswa (Keranjang / Multi-Siswa)');
        $response->assertSee('studentRewardCart');
        $response->assertSee('autocomplete');
    }

    public function test_can_store_bulk_rewards_from_cart(): void
    {
        $class = ClassRoom::factory()->create(['academic_period_id' => $this->period->id]);
        $student1 = Student::factory()->create(['class_id' => $class->id, 'full_name' => 'Siswa Satu']);
        $student2 = Student::factory()->create(['class_id' => $class->id, 'full_name' => 'Siswa Dua']);

        $response = $this->actingAs($this->admin)->post(route('student-rewards.store'), [
            'reward_category_id' => $this->category->id,
            'date' => now()->toDateString(),
            'notes' => 'Juara 1 Lomba Cerdas Cermat',
            'custom_point' => 15,
            'rewards' => [
                [
                    'student_id' => $student1->id,
                    'point' => 20,
                    'notes' => 'Juara 1 Perorangan',
                ],
                [
                    'student_id' => $student2->id,
                    'point' => 15,
                    'notes' => 'Juara 1 Kelompok',
                ],
            ],
        ]);

        $response->assertRedirect(route('student-rewards.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('student_rewards', [
            'student_id' => $student1->id,
            'point_awarded' => 20,
            'notes' => 'Juara 1 Perorangan',
        ]);

        $this->assertDatabaseHas('student_rewards', [
            'student_id' => $student2->id,
            'point_awarded' => 15,
            'notes' => 'Juara 1 Kelompok',
        ]);

        // Verify points recalculation (Modal 100 + reward)
        $sp1 = StudentPoint::where('student_id', $student1->id)->first();
        $this->assertNotNull($sp1);
        $this->assertEquals(120, $sp1->remaining_point);

        $sp2 = StudentPoint::where('student_id', $student2->id)->first();
        $this->assertNotNull($sp2);
        $this->assertEquals(115, $sp2->remaining_point);
    }

    public function test_can_view_edit_reward_page(): void
    {
        $class = ClassRoom::factory()->create(['academic_period_id' => $this->period->id]);
        $student = Student::factory()->create(['class_id' => $class->id, 'full_name' => 'Budi Santoso']);

        $reward = StudentReward::create([
            'student_id' => $student->id,
            'academic_period_id' => $this->period->id,
            'reward_category_id' => $this->category->id,
            'point_awarded' => 10,
            'date' => now()->toDateString(),
            'notes' => 'Catatan awal',
            'awarded_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('student-rewards.edit', $reward->id));

        $response->assertStatus(200);
        $response->assertSee('Edit Data Reward Siswa');
        $response->assertSee('Budi Santoso');
    }

    public function test_can_update_reward_record(): void
    {
        $class = ClassRoom::factory()->create(['academic_period_id' => $this->period->id]);
        $student = Student::factory()->create(['class_id' => $class->id, 'full_name' => 'Budi Santoso']);

        $reward = StudentReward::create([
            'student_id' => $student->id,
            'academic_period_id' => $this->period->id,
            'reward_category_id' => $this->category->id,
            'point_awarded' => 10,
            'date' => now()->toDateString(),
            'notes' => 'Catatan awal',
            'awarded_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->put(route('student-rewards.update', $reward->id), [
            'student_id' => $student->id,
            'reward_category_id' => $this->category->id,
            'date' => now()->toDateString(),
            'point_awarded' => 25,
            'notes' => 'Diperbarui menjadi 25 poin karena juara tingkat provinsi',
        ]);

        $response->assertRedirect(route('student-rewards.index'));
        $this->assertDatabaseHas('student_rewards', [
            'id' => $reward->id,
            'point_awarded' => 25,
            'notes' => 'Diperbarui menjadi 25 poin karena juara tingkat provinsi',
        ]);

        // Points should reflect updated 25 pts (100 + 25 = 125)
        $sp = StudentPoint::where('student_id', $student->id)->first();
        $this->assertEquals(125, $sp->remaining_point);
    }
}
