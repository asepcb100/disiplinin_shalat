<?php

namespace Tests\Feature;

use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentPhotoDropzoneTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        $role = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $user = User::factory()->create();
        $user->roles()->attach($role);

        return $user;
    }

    public function test_student_edit_page_contains_dropzone_and_preview_elements(): void
    {
        $class = ClassRoom::factory()->create();
        $student = Student::factory()->create([
            'class_id' => $class->id,
            'photo_path' => 'students/photos/test_photo.jpg',
        ]);

        $response = $this->actingAs($this->adminUser())->get(route('students.edit', $student->id));

        $response->assertOk();
        $response->assertSee('Foto Siswa (Untuk Kartu)');
        $response->assertSee('Tarik &amp; Lepas Foto Siswa ke Sini', false);
        $response->assertSee('Ganti Foto');
        $response->assertSee('Hapus Foto');
        $response->assertSee('remove_photo');
        $response->assertSee('name="photo"', false);
    }

    public function test_student_photo_can_be_updated_and_removed(): void
    {
        Storage::fake('public');

        $class = ClassRoom::factory()->create();
        $student = Student::factory()->create([
            'class_id' => $class->id,
            'nis' => '12345',
            'full_name' => 'Budi Santoso',
            'gender' => 'male',
        ]);

        // 1. Upload new photo
        $file = UploadedFile::fake()->image('budi.jpg', 300, 400);

        $updateResponse = $this->actingAs($this->adminUser())->put(route('students.update', $student->id), [
            'class_id' => $class->id,
            'nis' => '12345',
            'full_name' => 'Budi Santoso',
            'gender' => 'male',
            'photo' => $file,
            'remove_photo' => 0,
        ]);

        $updateResponse->assertRedirect(route('students.show', $student->id));
        $student->refresh();
        $this->assertNotNull($student->photo_path);
        Storage::disk('public')->assertExists($student->photo_path);

        // 2. Remove photo via remove_photo flag
        $removeResponse = $this->actingAs($this->adminUser())->put(route('students.update', $student->id), [
            'class_id' => $class->id,
            'nis' => '12345',
            'full_name' => 'Budi Santoso',
            'gender' => 'male',
            'remove_photo' => 1,
        ]);

        $removeResponse->assertRedirect(route('students.show', $student->id));
        $student->refresh();
        $this->assertNull($student->photo_path);
    }
}
