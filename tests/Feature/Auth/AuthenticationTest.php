<?php

namespace Tests\Feature\Auth;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_student_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login/siswa');

        $response->assertStatus(200);
    }

    public function test_staff_can_authenticate_using_email_and_password(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_staff_cannot_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_student_can_authenticate_using_nisn_and_date_of_birth(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        Student::factory()->create([
            'user_id' => $user->id,
            'nisn' => '0081234567',
            'date_of_birth' => '2008-05-15',
        ]);

        $response = $this->post('/login/siswa', [
            'identifier' => '0081234567',
            'date_of_birth' => '2008-05-15',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_student_cannot_authenticate_with_wrong_nisn(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        Student::factory()->create([
            'user_id' => $user->id,
            'nisn' => '0081234567',
            'date_of_birth' => '2008-05-15',
        ]);

        $this->post('/login/siswa', [
            'identifier' => '9999999999',
            'date_of_birth' => '2008-05-15',
        ]);

        $this->assertGuest();
    }

    public function test_student_cannot_authenticate_with_wrong_date_of_birth(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        Student::factory()->create([
            'user_id' => $user->id,
            'nisn' => '0081234567',
            'date_of_birth' => '2008-05-15',
        ]);

        $this->post('/login/siswa', [
            'identifier' => '0081234567',
            'date_of_birth' => '2000-01-01',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect(route('login', absolute: false));
    }
}
