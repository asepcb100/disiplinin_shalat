<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\SchoolProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SchoolProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Buat role admin
        $this->adminRole = Role::create(['name' => 'admin']);
        $this->userRole = Role::create(['name' => 'teacher']);

        $this->admin = User::factory()->create(['role_id' => $this->adminRole->id, 'role' => 'admin']);
        $this->user = User::factory()->create(['role_id' => $this->userRole->id, 'role' => 'teacher']);
    }

    public function test_admin_can_view_school_profile_edit_page()
    {
        $response = $this->actingAs($this->admin)->get(route('school-profiles.edit'));
        $response->assertStatus(200);
        $response->assertViewIs('master.school-profile');
    }

    public function test_non_admin_cannot_view_school_profile_edit_page()
    {
        $response = $this->actingAs($this->user)->get(route('school-profiles.edit'));
        $response->assertStatus(403);
    }

    public function test_admin_can_update_school_profile()
    {
        $response = $this->actingAs($this->admin)->put(route('school-profiles.update'), [
            'name' => 'SMKN 1 Baru',
            'npsn' => '87654321',
            'city' => 'Jakarta',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('school_profiles', [
            'name' => 'SMKN 1 Baru',
            'npsn' => '87654321',
            'city' => 'Jakarta',
        ]);
    }

    public function test_singleton_behavior_is_maintained()
    {
        SchoolProfile::current();

        $this->actingAs($this->admin)->put(route('school-profiles.update'), [
            'name' => 'SMKN 1 Baru',
        ]);

        $this->assertEquals(1, SchoolProfile::count());
    }

    public function test_login_landing_uses_custom_school_background_when_set()
    {
        $backgroundPath = public_path('uploads/profiles/custom-bg.webp');
        $directory = dirname($backgroundPath);

        if (! is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        file_put_contents($backgroundPath, 'fake-image-content');

        SchoolProfile::create([
            'name' => 'SMKN 1 Jakarta',
            'image_background' => 'uploads/profiles/custom-bg.webp',
        ]);

        $response = $this->get(route('landing'));

        $response->assertOk();
        $response->assertSee('uploads/profiles/custom-bg.webp');
    }

    public function test_admin_can_upload_school_background_image()
    {
        $file = UploadedFile::fake()->image('background.jpg', 1200, 800);

        $response = $this->actingAs($this->admin)->put(route('school-profiles.update'), [
            'name' => 'SMKN 1 Baru',
            'image_background' => $file,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $profile = SchoolProfile::first();

        $this->assertNotNull($profile);
        $this->assertNotNull($profile->image_background);
        $this->assertStringStartsWith('uploads/profiles/', $profile->image_background);
    }
}
