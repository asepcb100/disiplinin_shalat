<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Scholarship;
use App\Models\Student;
use App\Models\StudentScholarship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class StudentScholarshipTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Student $student;

    private AcademicYear $academicYear;

    private AcademicPeriod $academicPeriod;

    private ClassRoom $classRoom;

    private Scholarship $program;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRoleId = Str::uuid()->toString();
        Role::create([
            'id' => $adminRoleId,
            'name' => 'admin',
            'display_name' => 'Administrator',
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'role_id' => $adminRoleId,
        ]);
        $this->admin->roles()->sync([$adminRoleId]);

        $this->academicYear = AcademicYear::factory()->create([
            'is_active' => true,
            'year_label' => '2026/2027',
        ]);

        $this->academicPeriod = AcademicPeriod::factory()->current()->create([
            'academic_year_id' => $this->academicYear->id,
            'start_date' => now()->startOfYear(),
            'end_date' => now()->endOfYear(),
        ]);

        $this->classRoom = ClassRoom::factory()->create([
            'academic_period_id' => $this->academicPeriod->id,
            'name' => 'XII-MIPA-1',
        ]);

        $this->student = Student::factory()->create([
            'class_id' => $this->classRoom->id,
            'full_name' => 'Budi Santoso',
            'nis' => '24251099',
        ]);

        $this->program = Scholarship::create([
            'name' => 'Program Indonesia Pintar (PIP)',
            'code' => 'PIP-2026',
            'category' => 'afirmasi_kip',
            'source' => 'Kemendikbud',
            'default_amount' => 1000000,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_manage_master_scholarship_programs(): void
    {
        // 1. Index
        $response = $this->actingAs($this->admin)->get(route('scholarship-programs.index'));
        $response->assertOk();
        $response->assertSee('Master Program Beasiswa');
        $response->assertSee('Program Indonesia Pintar (PIP)');

        // 2. Create Page (No Modal)
        $createPage = $this->actingAs($this->admin)->get(route('scholarship-programs.create'));
        $createPage->assertOk();
        $createPage->assertSee('Tambah Program Beasiswa');

        // 3. Store
        $storeResponse = $this->actingAs($this->admin)->post(route('scholarship-programs.store'), [
            'name' => 'Beasiswa Sang Surya Lazismu',
            'code' => 'LZM-SURYA',
            'category' => 'lazismu',
            'source' => 'Lazismu Beji',
            'default_amount' => 1500000,
            'is_active' => 1,
        ]);
        $storeResponse->assertRedirect(route('scholarship-programs.index'));
        $this->assertDatabaseHas('scholarships', [
            'name' => 'Beasiswa Sang Surya Lazismu',
            'code' => 'LZM-SURYA',
        ]);

        // 4. Edit & Update
        $newProgram = Scholarship::where('code', 'LZM-SURYA')->first();
        $editPage = $this->actingAs($this->admin)->get(route('scholarship-programs.edit', $newProgram->id));
        $editPage->assertOk();

        $updateResponse = $this->actingAs($this->admin)->put(route('scholarship-programs.update', $newProgram->id), [
            'name' => 'Beasiswa Sang Surya Lazismu Updated',
            'code' => 'LZM-SURYA-REV',
            'category' => 'lazismu',
            'source' => 'Lazismu Beji',
            'default_amount' => 1800000,
            'is_active' => 1,
        ]);
        $updateResponse->assertRedirect(route('scholarship-programs.index'));
        $this->assertDatabaseHas('scholarships', [
            'id' => $newProgram->id,
            'name' => 'Beasiswa Sang Surya Lazismu Updated',
        ]);
    }

    public function test_admin_can_view_scholarships_index_page_and_metrics(): void
    {
        StudentScholarship::create([
            'scholarship_id' => $this->program->id,
            'student_id' => $this->student->id,
            'academic_year_id' => $this->academicYear->id,
            'assistance_type' => 'tunai',
            'amount' => 1000000,
            'received_date' => today(),
            'recorded_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('scholarships.index'));

        $response->assertOk();
        $response->assertSee('Data Beasiswa Siswa');
        $response->assertSee('Buku Register & Rekapitulasi', false);
        $response->assertSee('Program Indonesia Pintar (PIP)');
        $response->assertSee('Budi Santoso');
        $response->assertSee('Rp 1.000.000');
    }

    public function test_admin_can_store_student_scholarship_without_approval_workflow(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('bukti_penyerahan.pdf', 500, 'application/pdf');

        $payload = [
            'scholarship_id' => $this->program->id,
            'student_id' => $this->student->id,
            'academic_year_id' => $this->academicYear->id,
            'assistance_type' => 'potongan_spp',
            'amount' => 1250000,
            'received_date' => today()->toDateString(),
            'reference_number' => 'SK-PIP-2026/01',
            'notes' => 'Potongan SPP 5 Bulan',
            'proof_file' => $file,
        ];

        $response = $this->actingAs($this->admin)->post(route('scholarships.store'), $payload);

        $response->assertRedirect(route('scholarships.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('student_scholarships', [
            'scholarship_id' => $this->program->id,
            'student_id' => $this->student->id,
            'amount' => 1250000,
            'recorded_by' => $this->admin->id,
        ]);

        $rec = StudentScholarship::where('student_id', $this->student->id)->first();
        $this->assertNotNull($rec->proof_file_path);
        Storage::disk('public')->assertExists($rec->proof_file_path);
    }

    public function test_admin_can_update_student_scholarship_record(): void
    {
        $rec = StudentScholarship::create([
            'scholarship_id' => $this->program->id,
            'student_id' => $this->student->id,
            'academic_year_id' => $this->academicYear->id,
            'assistance_type' => 'tunai',
            'amount' => 1000000,
            'received_date' => today(),
        ]);

        $editPage = $this->actingAs($this->admin)->get(route('scholarships.edit', $rec->id));
        $editPage->assertOk();
        $editPage->assertSee('Edit Catatan Beasiswa');

        $response = $this->actingAs($this->admin)->put(route('scholarships.update', $rec->id), [
            'scholarship_id' => $this->program->id,
            'student_id' => $this->student->id,
            'academic_year_id' => $this->academicYear->id,
            'assistance_type' => 'tunai',
            'amount' => 1500000,
            'received_date' => today()->toDateString(),
        ]);

        $response->assertRedirect(route('scholarships.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('student_scholarships', [
            'id' => $rec->id,
            'amount' => 1500000,
        ]);
    }

    public function test_admin_can_delete_student_scholarship_record(): void
    {
        $rec = StudentScholarship::create([
            'scholarship_id' => $this->program->id,
            'student_id' => $this->student->id,
            'academic_year_id' => $this->academicYear->id,
            'assistance_type' => 'tunai',
            'amount' => 500000,
            'received_date' => today(),
        ]);

        $response = $this->actingAs($this->admin)->delete(route('scholarships.destroy', $rec->id));

        $response->assertRedirect(route('scholarships.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('student_scholarships', [
            'id' => $rec->id,
        ]);
    }

    public function test_student_profile_displays_scholarships_tab(): void
    {
        StudentScholarship::create([
            'scholarship_id' => $this->program->id,
            'student_id' => $this->student->id,
            'academic_year_id' => $this->academicYear->id,
            'assistance_type' => 'potongan_spp',
            'amount' => 2000000,
            'received_date' => today(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('students.show', $this->student->id));

        $response->assertOk();
        $response->assertSee('Beasiswa (1)');
        $response->assertSee('Program Indonesia Pintar (PIP)');
        $response->assertSee('Kemendikbud');
        $response->assertSee('Rp 2.000.000');
    }

    public function test_admin_can_view_scholarship_show_page(): void
    {
        $rec = StudentScholarship::create([
            'scholarship_id' => $this->program->id,
            'student_id' => $this->student->id,
            'academic_year_id' => $this->academicYear->id,
            'assistance_type' => 'tunai',
            'amount' => 1500000,
            'received_date' => today(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('scholarships.show', $rec->id));

        $response->assertOk();
        $response->assertSee('Detail Catatan Beasiswa');
        $response->assertSee('Budi Santoso');
        $response->assertSee('Program Indonesia Pintar (PIP)');
        $response->assertSee('Rp 1.500.000');
    }

    public function test_admin_can_view_scholarship_program_show_page(): void
    {
        StudentScholarship::create([
            'scholarship_id' => $this->program->id,
            'student_id' => $this->student->id,
            'academic_year_id' => $this->academicYear->id,
            'assistance_type' => 'tunai',
            'amount' => 1000000,
            'received_date' => today(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('scholarship-programs.show', $this->program->id));

        $response->assertOk();
        $response->assertSee('Program Indonesia Pintar (PIP)');
        $response->assertSee('Kemendikbud');
        $response->assertSee('Budi Santoso');
    }
}
