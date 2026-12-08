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

class StudentRewardServerSideDataTableTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected AcademicPeriod $period;

    protected ClassRoom $class;

    protected Student $student;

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

        $this->class = ClassRoom::factory()->create(['academic_period_id' => $this->period->id]);
        $this->student = Student::factory()->create([
            'class_id' => $this->class->id,
            'full_name' => 'Ahmad Zaki',
            'nis' => '998877',
        ]);

        $this->category = RewardCategory::first();

        // Create a sample reward
        StudentReward::create([
            'student_id' => $this->student->id,
            'academic_period_id' => $this->period->id,
            'reward_category_id' => $this->category->id,
            'point_awarded' => 15,
            'date' => now()->toDateString(),
            'notes' => 'Juara Lomba Matematika',
            'awarded_by' => $this->admin->id,
        ]);

        StudentPoint::create([
            'student_id' => $this->student->id,
            'academic_year_id' => $year->id,
            'academic_period_id' => $this->period->id,
            'starting_point' => 100,
            'points_rewarded' => 15,
            'points_deducted' => 0,
            'remaining_point' => 115,
            'level' => 'aman',
            'stage_code' => 'kategori_1',
        ]);
    }

    public function test_student_rewards_index_page_loads_with_overview_cards_and_datatable(): void
    {
        $response = $this->actingAs($this->admin)->get(route('student-rewards.index'));

        $response->assertStatus(200);
        $response->assertSee('Catatan Reward');
        $response->assertSee('Total Catatan Reward');
        $response->assertSee('studentRewardsTable');
        $response->assertSee(route('student-rewards.data'));
    }

    public function test_student_rewards_serverside_data_endpoint(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('student-rewards.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => 'Ahmad'],
        ]));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
        ]);

        $this->assertEquals(1, $response->json('recordsTotal'));
        $this->assertEquals(1, $response->json('recordsFiltered'));
        $this->assertStringContainsString('Ahmad Zaki', $response->json('data.0.1'));
    }

    public function test_leaderboard_page_loads_with_overview_cards_and_datatable(): void
    {
        $response = $this->actingAs($this->admin)->get(route('student-rewards.leaderboard'));

        $response->assertStatus(200);
        $response->assertSee('Leaderboard');
        $response->assertSee('Siswa Teladan');
        $response->assertSee('leaderboardTable');
        $response->assertSee(route('student-rewards.leaderboard.data'));
    }

    public function test_leaderboard_serverside_data_endpoint(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('student-rewards.leaderboard.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
        ]));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
        ]);

        $this->assertGreaterThanOrEqual(1, $response->json('recordsTotal'));
        $this->assertStringContainsString('Ahmad Zaki', $response->json('data.0.1'));
        $this->assertStringContainsString('115', $response->json('data.0.5')); // Saldo poin > 100
    }

    public function test_reward_categories_index_page_loads_with_overview_cards_and_datatable(): void
    {
        $response = $this->actingAs($this->admin)->get(route('reward-categories.index'));

        $response->assertStatus(200);
        $response->assertSee('Master Kategori Reward');
        $response->assertSee('Total Kategori');
        $response->assertSee('rewardCategoriesTable');
        $response->assertSee(route('reward-categories.data'));
    }

    public function test_reward_categories_serverside_data_endpoint(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('reward-categories.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
        ]));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
        ]);

        $this->assertGreaterThan(0, $response->json('recordsTotal'));
    }

    public function test_student_role_reward_index_page_omits_action_column_and_create_button(): void
    {
        $studentUser = User::factory()->create([
            'role' => 'student',
            'name' => 'Siti Siswi',
        ]);
        $studentRole = Role::where('name', 'student')->first();
        if ($studentRole) {
            $studentUser->roles()->sync([$studentRole->id]);
        }

        $myStudent = Student::factory()->create([
            'user_id' => $studentUser->id,
            'class_id' => $this->class->id,
            'full_name' => 'Siti Siswi',
            'nis' => '112233',
        ]);

        StudentReward::create([
            'student_id' => $myStudent->id,
            'academic_period_id' => $this->period->id,
            'reward_category_id' => $this->category->id,
            'point_awarded' => 10,
            'date' => now()->toDateString(),
            'notes' => 'Disiplin Waktu Terbaik',
            'awarded_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($studentUser)->get(route('student-rewards.index'));

        $response->assertStatus(200);
        $response->assertSee('Catatan Reward &amp; Prestasi Saya', false);
        $response->assertSee('Total Reward Saya');
        $response->assertSee('Leaderboard Siswa');
        $response->assertDontSee('Beri Reward Siswa (Cart)');
        $response->assertDontSee('Master Kategori');
        $response->assertDontSee('<th>Aksi</th>', false);
    }

    public function test_student_role_reward_data_endpoint_only_returns_active_students_rewards_without_actions(): void
    {
        $studentUser = User::factory()->create([
            'role' => 'student',
            'name' => 'Siti Siswi',
        ]);
        $studentRole = Role::where('name', 'student')->first();
        if ($studentRole) {
            $studentUser->roles()->sync([$studentRole->id]);
        }

        $myStudent = Student::factory()->create([
            'user_id' => $studentUser->id,
            'class_id' => $this->class->id,
            'full_name' => 'Siti Siswi',
            'nis' => '112233',
        ]);

        StudentReward::create([
            'student_id' => $myStudent->id,
            'academic_period_id' => $this->period->id,
            'reward_category_id' => $this->category->id,
            'point_awarded' => 10,
            'date' => now()->toDateString(),
            'notes' => 'Disiplin Waktu Terbaik',
            'awarded_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($studentUser)->getJson(route('student-rewards.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
        ]));

        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('recordsTotal'));
        $this->assertEquals(1, $response->json('recordsFiltered'));
        $data = $response->json('data');
        $this->assertCount(1, $data);
        // Ensure 7 columns only (no 8th action column)
        $this->assertCount(7, $data[0]);
        $this->assertStringContainsString('Siti Siswi', $data[0][1]);
        $this->assertStringNotContainsString('Ahmad Zaki', $data[0][1]);
    }

    public function test_student_role_leaderboard_page_shows_personal_card_and_omits_action_column(): void
    {
        $studentUser = User::factory()->create([
            'role' => 'student',
            'name' => 'Siti Siswi',
        ]);
        $studentRole = Role::where('name', 'student')->first();
        if ($studentRole) {
            $studentUser->roles()->sync([$studentRole->id]);
        }

        $myStudent = Student::factory()->create([
            'user_id' => $studentUser->id,
            'class_id' => $this->class->id,
            'full_name' => 'Siti Siswi',
            'nis' => '112233',
        ]);

        StudentPoint::create([
            'student_id' => $myStudent->id,
            'academic_year_id' => AcademicYear::active()?->id,
            'academic_period_id' => $this->period->id,
            'starting_point' => 100,
            'points_rewarded' => 30,
            'points_deducted' => 0,
            'remaining_point' => 130,
            'level' => 'aman',
            'stage_code' => 'kategori_1',
        ]);

        $response = $this->actingAs($studentUser)->get(route('student-rewards.leaderboard'));

        $response->assertStatus(200);
        $response->assertSee('Peringkat Sekolah Saya');
        $response->assertSee('Saldo Poin Saya');
        $response->assertSee('Total Reward Diperoleh');
        $response->assertSee('Status Karakter');
        $response->assertDontSee('Beri Reward Siswa (Cart)');
        $response->assertDontSee('Master Kategori');
        $response->assertDontSee('<th>Aksi</th>', false);
    }

    public function test_student_role_leaderboard_data_endpoint_highlights_student_and_omits_actions(): void
    {
        $studentUser = User::factory()->create([
            'role' => 'student',
            'name' => 'Ahmad Zaki',
        ]);
        $studentRole = Role::where('name', 'student')->first();
        if ($studentRole) {
            $studentUser->roles()->sync([$studentRole->id]);
        }

        $this->student->update(['user_id' => $studentUser->id]);

        $response = $this->actingAs($studentUser)->getJson(route('student-rewards.leaderboard.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
        ]));

        $response->assertStatus(200);
        $data = $response->json('data');
        $this->assertNotEmpty($data);
        // Ensure 7 columns only (no 8th action column)
        $this->assertCount(7, $data[0]);
        // Ensure 'Anda' badge is rendered for active student
        $this->assertStringContainsString('Anda', $data[0][1]);
    }

    public function test_student_cannot_access_create_or_destroy_endpoints(): void
    {
        $studentUser = User::factory()->create([
            'role' => 'student',
            'name' => 'Siti Siswi',
        ]);
        $studentRole = Role::where('name', 'student')->first();
        if ($studentRole) {
            $studentUser->roles()->sync([$studentRole->id]);
        }

        $createRes = $this->actingAs($studentUser)->get(route('student-rewards.create'));
        $createRes->assertStatus(403);

        $reward = StudentReward::first();
        $destroyRes = $this->actingAs($studentUser)->delete(route('student-rewards.destroy', $reward->id));
        $destroyRes->assertStatus(403);
    }
}
