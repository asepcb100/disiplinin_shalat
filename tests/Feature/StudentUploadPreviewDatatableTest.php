<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Student;
use App\Models\StudentCard;
use App\Models\StudentPoint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Excel;
use Tests\TestCase;

class StudentUploadPreviewDatatableTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_upload_preview_datatable_endpoint_returns_json_and_handles_pagination_and_removed_rows(): void
    {
        Storage::fake();

        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        $token = 'test-token-12345';
        $rows = [];
        for ($i = 1; $i <= 25; $i++) {
            $rows[] = [
                'nis' => 'NIS'.$i,
                'nisn' => 'NISN'.$i,
                'nama_lengkap' => 'Siswa '.$i,
                'jenis_kelamin' => 'male',
                'tanggal_lahir' => '2008-01-01',
                'kelas' => 'X RPL 1',
            ];
        }

        $header = ['NIS', 'NISN', 'Nama Lengkap', 'Jenis Kelamin', 'Tanggal Lahir', 'Kelas'];
        $errors = [
            0 => ['NIS duplikat dalam file.'],
        ];

        Storage::put("imports/tmp/{$token}.json", json_encode([
            'header' => $header,
            'rows' => $rows,
            'errors' => $errors,
            'fileName' => 'students.xlsx',
        ]));

        // Test page length 20 (default requested: "isi 20 data")
        $response = $this->actingAs($user)->postJson(route('students.upload.preview.data'), [
            'preview_token' => $token,
            'draw' => 1,
            'start' => 0,
            'length' => 20,
        ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
            'totalCount',
            'validCount',
            'errorCount',
        ]);

        $json = $response->json();
        $this->assertEquals(25, $json['recordsTotal']);
        $this->assertEquals(20, count($json['data'])); // Exactly 20 records on page 1
        $this->assertEquals(1, $json['errorCount']);
        $this->assertEquals(24, $json['validCount']);

        // Check that SVG hand icon is present in the rendered HTML row
        $firstRowHtml = $json['data'][0][0];
        $this->assertStringContainsString('hand-hover-icon', $firstRowHtml);
        $this->assertStringContainsString('<svg', $firstRowHtml);

        // Test removing the error row (index 0)
        $responseWithRemoved = $this->actingAs($user)->postJson(route('students.upload.preview.data'), [
            'preview_token' => $token,
            'draw' => 2,
            'start' => 0,
            'length' => 20,
            'removed_indices' => json_encode([0]),
        ]);

        $responseWithRemoved->assertOk();
        $jsonRemoved = $responseWithRemoved->json();
        $this->assertEquals(24, $jsonRemoved['recordsTotal']);
        $this->assertEquals(0, $jsonRemoved['errorCount']);
        $this->assertEquals(24, $jsonRemoved['validCount']);
    }

    public function test_student_upload_preview_handles_large_batches_over_500_students(): void
    {
        Storage::fake();

        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        $token = 'large-batch-token-550';
        $rows = [];
        for ($i = 1; $i <= 550; $i++) {
            $rows[] = [
                'nis' => '1000'.str_pad($i, 4, '0', STR_PAD_LEFT),
                'nisn' => '005000'.str_pad($i, 4, '0', STR_PAD_LEFT),
                'nama_lengkap' => 'Siswa Hebat Ke-'.$i,
                'jenis_kelamin' => $i % 2 === 0 ? 'female' : 'male',
                'tanggal_lahir' => '2008-05-15',
                'kelas' => 'X RPL '.(($i % 3) + 1),
            ];
        }

        $header = ['NIS', 'NISN', 'Nama Lengkap', 'Jenis Kelamin', 'Tanggal Lahir', 'Kelas'];

        Storage::put("imports/tmp/{$token}.json", json_encode([
            'header' => $header,
            'rows' => $rows,
            'errors' => [],
            'fileName' => 'data_550_siswa.xlsx',
        ]));

        $startTime = microtime(true);

        $response = $this->actingAs($user)->postJson(route('students.upload.preview.data'), [
            'preview_token' => $token,
            'draw' => 1,
            'start' => 40,
            'length' => 20,
            'search' => ['value' => 'Ke-499'],
        ]);

        $elapsedTime = microtime(true) - $startTime;

        $response->assertOk();
        $json = $response->json();

        $this->assertEquals(550, $json['recordsTotal']);
        $this->assertEquals(1, $json['recordsFiltered']); // Filtered accurately to 1
        $this->assertLessThan(1.5, $elapsedTime); // Must respond fast under 1.5 seconds
    }

    public function test_student_upload_preview_endpoint_handles_uploaded_file(): void
    {
        Storage::fake();

        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        // Upload tanpa file harus redirect back dengan error
        $responseNoFile = $this->actingAs($user)->post(route('students.upload.preview'), []);
        $responseNoFile->assertSessionHasErrors(['file']);

        // Upload dengan file CSV valid
        $csvContent = "NIS,NISN,Nama Lengkap,Jenis Kelamin,Tanggal Lahir,Kelas\n1001,005001,Budi Santoso,male,2008-01-01,X RPL 1\n";
        $file = UploadedFile::fake()->createWithContent('siswa.csv', $csvContent);

        $response = $this->actingAs($user)->post(route('students.upload.preview'), [
            'file' => $file,
        ]);

        $response->assertOk();
        $response->assertViewIs('students.upload');
        $response->assertViewHas('previewToken');
        $response->assertViewHas('previewRows');
    }

    public function test_student_import_creates_users_with_student_role_and_links_to_users_list(): void
    {
        Storage::fake();

        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $studentRole = Role::firstOrCreate(['name' => 'student'], ['display_name' => 'Siswa']);

        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole);

        $period = AcademicPeriod::factory()->current()->create();
        $class = ClassRoom::factory()->create(['name' => 'X RPL 1', 'academic_period_id' => $period->id]);

        $export = new class implements FromArray, WithHeadings
        {
            public function array(): array
            {
                return [
                    ['99881', '0099881', 'Siswa Baru Import', '2008-03-25', 'male', 'X RPL 1'],
                ];
            }

            public function headings(): array
            {
                return ['NIS', 'NISN', 'Nama Lengkap', 'Tanggal Lahir', 'Jenis Kelamin', 'Kelas'];
            }
        };

        $excelBytes = \Maatwebsite\Excel\Facades\Excel::raw($export, Excel::XLSX);
        $file = UploadedFile::fake()->createWithContent('siswa_baru.xlsx', $excelBytes);

        // 1. Preview upload
        $previewResponse = $this->actingAs($admin)->post(route('students.upload.preview'), [
            'file' => $file,
        ]);
        $previewResponse->assertOk();
        $token = $previewResponse->viewData('previewToken');

        // 2. Import upload
        $importResponse = $this->actingAs($admin)->post(route('students.upload.import'), [
            'preview_token' => $token,
            'removed_indices' => '[]',
        ]);
        $importResponse->assertRedirect(route('students.index'));
        $importResponse->assertSessionHas('success');

        // 3. Verifikasi di database students & users
        $student = Student::where('nis', '99881')->first();
        $this->assertNotNull($student);
        $this->assertNotNull($student->user_id);

        $user = User::find($student->user_id);
        $this->assertNotNull($user);
        $this->assertEquals('Siswa Baru Import', $user->name);
        $this->assertEquals($studentRole->id, $user->role_id);
        $this->assertEquals('student', $user->role);
        $this->assertTrue($user->roles->contains($studentRole));

        // 4. Verifikasi muncul di endpoint Pengguna (users.data) dengan filter role siswa
        $usersDataResponse = $this->actingAs($admin)->getJson(route('users.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'role_id' => $studentRole->id,
        ]));
        $usersDataResponse->assertOk();
        $this->assertGreaterThanOrEqual(1, $usersDataResponse->json('recordsFiltered'));
        $this->assertStringContainsString('Siswa Baru Import', json_encode($usersDataResponse->json('data')));
    }

    public function test_student_import_handles_bulk_500_students_via_ajax_with_json_response(): void
    {
        Storage::fake();

        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        Role::firstOrCreate(['name' => 'student'], ['display_name' => 'Siswa']);

        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole);

        $period = AcademicPeriod::factory()->current()->create();
        ClassRoom::factory()->create(['name' => 'X RPL 1', 'academic_period_id' => $period->id]);

        $token = 'bulk-import-500-token';
        $rows = [];
        for ($i = 1; $i <= 500; $i++) {
            $rows[] = [
                'nis' => '500'.str_pad($i, 4, '0', STR_PAD_LEFT),
                'nisn' => '00500'.str_pad($i, 4, '0', STR_PAD_LEFT),
                'nama_lengkap' => 'Siswa Angkatan 500 Ke-'.$i,
                'jenis_kelamin' => $i % 2 === 0 ? 'female' : 'male',
                'tanggal_lahir' => '2008-01-15',
                'kelas' => 'X RPL 1',
            ];
        }

        $header = ['NIS', 'NISN', 'Nama Lengkap', 'Jenis Kelamin', 'Tanggal Lahir', 'Kelas'];

        Storage::put("imports/tmp/{$token}.json", json_encode([
            'header' => $header,
            'rows' => $rows,
            'errors' => [],
            'fileName' => 'data_500_siswa.xlsx',
        ]));

        $startTime = microtime(true);

        $response = $this->actingAs($admin)->postJson(route('students.upload.import'), [
            'preview_token' => $token,
            'removed_indices' => '[]',
        ]);

        $elapsedTime = microtime(true) - $startTime;

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'message' => '500 data siswa berhasil diimpor!',
            'redirect' => route('students.index'),
        ]);

        // Verifikasi keutuhan 500 data siswa tersimpan di database
        $this->assertEquals(500, Student::where('nis', 'like', '500%')->count());
        $this->assertEquals(500, StudentCard::count());
        $this->assertEquals(500, StudentPoint::where('starting_point', 100)->count());

        // Verifikasi performa backend: 500 siswa harus selesai dalam waktu wajar (< 15 detik di test runner)
        $this->assertLessThan(15, $elapsedTime);
    }
}
