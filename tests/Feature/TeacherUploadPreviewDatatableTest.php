<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeacherUploadPreviewDatatableTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_upload_preview_datatable_endpoint_returns_json_and_handles_pagination_and_removed_rows(): void
    {
        Storage::fake();

        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        $token = 'test-teacher-token-12345';
        $rows = [];
        for ($i = 1; $i <= 25; $i++) {
            $rows[] = [
                'nama_lengkap' => 'Guru '.$i,
                'alamat_email' => 'guru'.$i.'@example.com',
                'password' => 'password123',
                'employee_number' => 'NIP'.$i,
                'specialization' => 'Matematika',
                'max_hours_per_week' => 24,
            ];
        }

        $header = ['Nama Lengkap', 'Alamat Email', 'Password', 'Employee Number', 'Specialization', 'Max Hours Per Week'];
        $errors = [
            0 => ['Alamat email duplikat dalam file.'],
        ];

        Storage::put("imports/tmp/{$token}.json", json_encode([
            'header' => $header,
            'rows' => $rows,
            'errors' => $errors,
            'fileName' => 'teachers.xlsx',
        ]));

        // Test page length 20
        $response = $this->actingAs($user)->postJson(route('teachers.upload.preview.data'), [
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
        $responseWithRemoved = $this->actingAs($user)->postJson(route('teachers.upload.preview.data'), [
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

    public function test_teacher_upload_preview_handles_large_batches_over_500_teachers(): void
    {
        Storage::fake();

        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        $token = 'large-batch-teacher-token-550';
        $rows = [];
        for ($i = 1; $i <= 550; $i++) {
            $rows[] = [
                'nama_lengkap' => 'Guru Hebat Ke-'.$i,
                'alamat_email' => 'guru'.$i.'@sekolah.sch.id',
                'password' => 'secret12345',
                'employee_number' => '19850101'.str_pad($i, 6, '0', STR_PAD_LEFT),
                'specialization' => $i % 2 === 0 ? 'Fisika' : 'Kimia',
                'max_hours_per_week' => 24,
            ];
        }

        $header = ['Nama Lengkap', 'Alamat Email', 'Password', 'Employee Number', 'Specialization', 'Max Hours Per Week'];

        Storage::put("imports/tmp/{$token}.json", json_encode([
            'header' => $header,
            'rows' => $rows,
            'errors' => [],
            'fileName' => 'data_550_guru.xlsx',
        ]));

        $startTime = microtime(true);

        $response = $this->actingAs($user)->postJson(route('teachers.upload.preview.data'), [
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

    public function test_teacher_upload_preview_endpoint_handles_uploaded_file(): void
    {
        Storage::fake();

        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        // Upload tanpa file harus redirect back dengan error
        $responseNoFile = $this->actingAs($user)->post(route('teachers.upload.preview'), []);
        $responseNoFile->assertSessionHasErrors(['file']);

        // Upload dengan file CSV valid
        $csvContent = "Nama Lengkap,Alamat Email,Password,Employee Number,Specialization,Max Hours Per Week\nGuru Baru,gurubaru@sekolah.sch.id,password123,19800101,Matematika,24\n";
        $file = UploadedFile::fake()->createWithContent('guru.csv', $csvContent);

        $response = $this->actingAs($user)->post(route('teachers.upload.preview'), [
            'file' => $file,
        ]);

        $response->assertOk();
        $response->assertViewIs('teachers.upload');
        $response->assertViewHas('previewToken');
        $response->assertViewHas('previewRows');
    }
}
