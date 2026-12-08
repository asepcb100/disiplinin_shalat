<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class StudentPhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        $role = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($role);

        return $user;
    }

    private function makePhoto(): string
    {
        $image = imagecreatetruecolor(4, 4);
        imagefill($image, 0, 0, imagecolorallocate($image, 255, 128, 0));
        ob_start();
        imagepng($image);
        $data = ob_get_clean();
        imagedestroy($image);

        return $data;
    }

    private function makeZip(array $entries): string
    {
        $path = tempnam(sys_get_temp_dir(), 'foto_zip_');

        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::OVERWRITE);
        foreach ($entries as $name => $contents) {
            $zip->addFromString($name, $contents);
        }
        $zip->close();

        return $path;
    }

    private function zipUpload(string $zipPath, string $name = 'photos.zip'): UploadedFile
    {
        return new UploadedFile($zipPath, $name, 'application/zip', null, true);
    }

    public function test_admin_can_open_photo_upload_page(): void
    {
        $response = $this->actingAs($this->adminUser())->get(route('students.photos.upload'));

        $response->assertOk();
        $response->assertViewIs('students.photos');
    }

    public function test_non_admin_is_forbidden_from_photo_upload_page(): void
    {
        $user = User::factory()->create(['role' => 'student']);

        $this->actingAs($user)->get(route('students.photos.upload'))->assertForbidden();
    }

    public function test_bulk_photo_upload_matches_by_nis_and_stores_photo(): void
    {
        Storage::fake('public');
        $student = Student::factory()->create(['nis' => '12345']);
        $zipPath = $this->makeZip(['12345.png' => $this->makePhoto()]);

        $response = $this->actingAs($this->adminUser())
            ->from(route('students.photos.upload'))
            ->post(route('students.photos.import'), ['file' => $this->zipUpload($zipPath)]);

        $response->assertRedirect(route('students.photos.upload'));

        $this->assertSame('students/photos/12345.png', $student->fresh()->photo_path);
        Storage::disk('public')->assertExists('students/photos/12345.png');
    }

    public function test_bulk_photo_upload_overwrites_existing_photo(): void
    {
        Storage::fake('public');
        $student = Student::factory()->create(['nis' => '12345', 'photo_path' => null]);

        Storage::disk('public')->put('students/photos/12345.png', 'old-photo-content');
        $student->update(['photo_path' => 'students/photos/12345.png']);

        $zipPath = $this->makeZip(['12345.png' => $this->makePhoto()]);

        $response = $this->actingAs($this->adminUser())
            ->from(route('students.photos.upload'))
            ->post(route('students.photos.import'), ['file' => $this->zipUpload($zipPath)]);

        $response->assertRedirect(route('students.photos.upload'));

        $this->assertSame('students/photos/12345.png', $student->fresh()->photo_path);
        $this->assertTrue(session('photo_import_result')['overwritten'] === 1);
        Storage::disk('public')->assertExists('students/photos/12345.png');
    }

    public function test_bulk_photo_upload_handles_leading_zero_nis(): void
    {
        Storage::fake('public');
        $student = Student::factory()->create(['nis' => '00123']);
        $zipPath = $this->makeZip(['123.jpg' => $this->makePhoto()]);

        $this->actingAs($this->adminUser())
            ->from(route('students.photos.upload'))
            ->post(route('students.photos.import'), ['file' => $this->zipUpload($zipPath)]);

        $this->assertSame('students/photos/123.jpg', $student->fresh()->photo_path);
    }

    public function test_bulk_photo_upload_reports_unmatched_files(): void
    {
        Storage::fake('public');
        $student = Student::factory()->create(['nis' => '12345']);
        $zipPath = $this->makeZip(['99999.png' => $this->makePhoto()]);

        $this->actingAs($this->adminUser())
            ->from(route('students.photos.upload'))
            ->post(route('students.photos.import'), ['file' => $this->zipUpload($zipPath)]);

        $this->assertNull($student->fresh()->photo_path);

        $result = session('photo_import_result');
        $this->assertSame(0, $result['imported']);
        $this->assertSame(1, $result['unmatchedCount']);
        $this->assertContains('99999.png', $result['unmatched']);
    }

    public function test_bulk_photo_upload_rejects_non_zip_file(): void
    {
        Storage::fake('public');
        $student = Student::factory()->create(['nis' => '12345']);

        $response = $this->actingAs($this->adminUser())
            ->from(route('students.photos.upload'))
            ->post(route('students.photos.import'), [
                'file' => UploadedFile::fake()->create('foto.pdf', 100, 'application/pdf'),
            ]);

        $response->assertSessionHasErrors('file');
        $this->assertNull($student->fresh()->photo_path);
    }
}
