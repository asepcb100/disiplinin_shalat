<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_student_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $student = Student::factory()->create([
            'user_id' => $user->id,
            'nis' => '100234',
            'nisn' => '0061234567',
            'gender' => 'male',
        ]);

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Siswa Baru',
                'email' => $user->email,
                'nis' => '100999',
                'nisn' => '0067654321',
                'birthplace' => 'Cirebon',
                'date_of_birth' => '2008-05-10',
                'gender' => 'female',
                'parent_name' => 'Budi Santoso',
                'parent_phone' => '081234567890',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $student->refresh();

        $this->assertSame('100999', $student->nis);
        $this->assertSame('0067654321', $student->nisn);
        $this->assertSame('Cirebon', $student->birthplace);
        $this->assertSame('2008-05-10', $student->date_of_birth->format('Y-m-d'));
        $this->assertSame('female', $student->gender);
        $this->assertSame('Budi Santoso', $student->parent_name);
        $this->assertSame('081234567890', $student->parent_phone);
    }

    public function test_teacher_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create(['role' => 'teacher']);
        $teacher = Teacher::factory()->create([
            'user_id' => $user->id,
            'employee_number' => '19800101',
        ]);

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Guru Baru',
                'email' => $user->email,
                'employee_number' => '19900101',
                'specialization' => 'Matematika',
                'max_hours_per_week' => 24,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $teacher->refresh();

        $this->assertSame('19900101', $teacher->employee_number);
        $this->assertSame('Matematika', $teacher->specialization);
        $this->assertSame(24, $teacher->max_hours_per_week);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
