<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Student;
use App\Models\StudentPoint;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\ExamTypeSeeder;
use Database\Seeders\RewardCategorySeeder;
use Database\Seeders\RolesTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminSidebarRewardExamTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected AcademicPeriod $period;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesTableSeeder::class);
        $this->seed(ExamTypeSeeder::class);
        $this->seed(RewardCategorySeeder::class);

        $year = AcademicYear::factory()->create(['is_active' => true]);
        $this->period = AcademicPeriod::factory()->create([
            'academic_year_id' => $year->id,
            'is_current' => true,
        ]);

        $roleId = Str::uuid()->toString();
        Role::firstOrCreate(
            ['name' => 'admin'],
            ['id' => $roleId, 'display_name' => 'Administrator']
        );
        $role = Role::where('name', 'admin')->first();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'role_id' => $role->id,
        ]);
        $this->admin->roles()->sync([$role->id]);
    }

    public function test_dashboard_renders_with_reward_and_exam_sidebar_menus(): void
    {
        $response = $this->actingAs($this->admin)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Reward Siswa');
        $response->assertSee('Leaderboard Siswa');
        $response->assertSee('Kategori Reward');
        $response->assertSee('Nilai &amp; Ujian', false);
        $response->assertSee('Jenis Ujian');
    }

    public function test_admin_can_access_student_rewards_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('student-rewards.index'));

        $response->assertStatus(200);
        $response->assertSee('Catatan Reward');
    }

    public function test_admin_can_access_student_rewards_leaderboard(): void
    {
        $response = $this->actingAs($this->admin)->get(route('student-rewards.leaderboard'));

        $response->assertStatus(200);
        $response->assertSee('Leaderboard');
        $response->assertSee('Siswa Berprestasi');
    }

    public function test_admin_can_access_reward_categories_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('reward-categories.index'));

        $response->assertStatus(200);
        $response->assertSee('Master Kategori Reward');
    }

    public function test_admin_can_access_exam_types_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('exam-types.index'));

        $response->assertStatus(200);
        $response->assertSee('Master Jenis Ujian');
        $response->assertSee('UH');
        $response->assertSee('UTS');
    }

    public function test_admin_can_access_grades_and_exams_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('teacher.grades.index'));

        $response->assertStatus(200);
        $response->assertSee('Penilaian');
        $response->assertSee('Nilai Ujian');
    }

    public function test_administrator_role_sees_full_admin_dashboard_with_reward_and_exam_modules(): void
    {
        $roleId = Str::uuid()->toString();
        $adminRole = Role::firstOrCreate(
            ['name' => 'administrator'],
            ['id' => $roleId, 'display_name' => 'Administrator']
        );

        $adminUser = User::factory()->create([
            'role' => 'administrator',
            'role_id' => $adminRole->id,
        ]);
        $adminUser->roles()->sync([$adminRole->id]);

        $response = $this->actingAs($adminUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Ringkasan Kedisiplinan');
        $response->assertSee('Beri Reward Siswa');
        $response->assertSee('Leaderboard Prestasi');
        $response->assertSee('Nilai Siswa');
        $response->assertSee('Teladan');
        $response->assertSee('REWARD');
        $response->assertSee('APRESIASI SISWA');
        $response->assertSee('PENILAIAN');
        $response->assertSee('Leaderboard 10 Siswa Teratas');
        $response->assertSee('Buka Leaderboard Lengkap');
    }

    public function test_teacher_role_dashboard_does_not_display_reward_and_exam_cards_but_preserves_attendance_and_schedule(): void
    {
        $roleId = Str::uuid()->toString();
        $teacherRole = Role::firstOrCreate(
            ['name' => 'teacher'],
            ['id' => $roleId, 'display_name' => 'Guru']
        );

        $teacherUser = User::factory()->create([
            'role' => 'teacher',
            'role_id' => $teacherRole->id,
            'name' => 'Guru Pengajar',
        ]);
        $teacherUser->roles()->sync([$teacherRole->id]);

        Teacher::factory()->create([
            'user_id' => $teacherUser->id,
        ]);

        $response = $this->actingAs($teacherUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Presensi & Kinerja', false);
        $response->assertSee('Jadwal Pelajaran Saya Hari Ini');
        $response->assertSee('Beri Reward Siswa');
        $response->assertSee('Leaderboard Prestasi');
        $response->assertDontSee('REWARD & APRESIASI SISWA', false);
        $response->assertDontSee('PENILAIAN & NILAI UJIAN GURU', false);
    }

    public function test_student_role_sees_dashboard_with_rewards_scholarships_and_leaderboard(): void
    {
        $roleId = Str::uuid()->toString();
        $studentRole = Role::firstOrCreate(
            ['name' => 'student'],
            ['id' => $roleId, 'display_name' => 'Siswa']
        );

        $studentUser = User::factory()->create([
            'role' => 'student',
            'role_id' => $studentRole->id,
            'name' => 'Ahmad Siswa Berprestasi',
        ]);
        $studentUser->roles()->sync([$studentRole->id]);

        $classRoom = ClassRoom::factory()->create();

        $student = Student::factory()->create([
            'user_id' => $studentUser->id,
            'class_id' => $classRoom->id,
            'full_name' => 'Ahmad Siswa Berprestasi',
        ]);

        $activeYear = AcademicYear::active();

        StudentPoint::create([
            'student_id' => $student->id,
            'academic_year_id' => $activeYear?->id,
            'starting_point' => 100,
            'points_deducted' => 0,
            'points_rewarded' => 25,
            'remaining_point' => 125,
            'total_point' => 125,
            'total_reward_records' => 1,
        ]);

        $response = $this->actingAs($studentUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Status Poin Kedisiplinan & Prestasi', false);
        $response->assertSee('Program Beasiswa & Bantuan Pendidikan', false);
        $response->assertSee('Leaderboard 10 Siswa Teratas');
        $response->assertSee('Reward (+25 Pts)');
        $response->assertSee('Beasiswa Saya');
        $response->assertSee('Leaderboard Siswa');
    }

    public function test_student_can_access_student_reward_and_beasiswa_pages(): void
    {
        $roleId = Str::uuid()->toString();
        $studentRole = Role::firstOrCreate(
            ['name' => 'student'],
            ['id' => $roleId, 'display_name' => 'Siswa']
        );

        $studentUser = User::factory()->create([
            'role' => 'student',
            'role_id' => $studentRole->id,
            'name' => 'Budi Siswa Teladan',
        ]);
        $studentUser->roles()->sync([$studentRole->id]);

        $classRoom = ClassRoom::factory()->create();

        Student::factory()->create([
            'user_id' => $studentUser->id,
            'class_id' => $classRoom->id,
            'full_name' => 'Budi Siswa Teladan',
        ]);

        $rewardRes = $this->actingAs($studentUser)->get(route('student.reward'));
        $rewardRes->assertStatus(200);
        $rewardRes->assertSee('Reward & Prestasi Saya', false);
        $rewardRes->assertSee('Poin Berjalan');

        $beasiswaRes = $this->actingAs($studentUser)->get(route('student.beasiswa'));
        $beasiswaRes->assertStatus(200);
        $beasiswaRes->assertSee('Program Beasiswa Saya');
        $beasiswaRes->assertSee('Total Bantuan Diterima');
    }
}
