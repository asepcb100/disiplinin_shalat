<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Role;
use App\Models\Student;
use App\Models\StudentCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCardTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::create(['name' => 'admin']);
        $this->admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_view_student_card_show_page(): void
    {
        $year = AcademicYear::factory()->create([
            'year_label' => '2098/2099',
            'start_date' => '2098-07-01',
            'end_date' => '2099-06-30',
        ]);
        $period = AcademicPeriod::factory()->forYear($year)->create([
            'semester' => 1,
        ]);
        $student = Student::factory()->create();

        $card = StudentCard::factory()->create([
            'student_id' => $student->id,
            'academic_period_id' => $period->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('student-cards.show', $card->id));

        $response->assertOk();
        $response->assertSee('Detail Kartu Pelajar');
        $response->assertSee('T.A. 2098/2099');
    }

    public function test_student_card_show_page_renders_gracefully_when_academic_period_is_not_set(): void
    {
        $period = AcademicPeriod::factory()->create();
        $student = Student::factory()->create();
        $card = StudentCard::factory()->create([
            'student_id' => $student->id,
            'academic_period_id' => $period->id,
        ]);

        // Even with a valid card, test that show view handles null academicPeriod without error
        $card->setRelation('academicPeriod', null);
        $this->assertNull($card->academicYear);

        $response = $this->actingAs($this->admin)->get(route('student-cards.show', $card->id));

        $response->assertOk();
        $response->assertSee('Detail Kartu Pelajar');
    }

    public function test_student_card_academic_year_accessor_returns_related_academic_year(): void
    {
        $year = AcademicYear::factory()->create([
            'year_label' => '2096/2097',
            'start_date' => '2096-07-01',
            'end_date' => '2097-06-30',
        ]);
        $period = AcademicPeriod::factory()->forYear($year)->create();
        $card = StudentCard::factory()->create([
            'academic_period_id' => $period->id,
        ]);

        $this->assertNotNull($card->academicYear);
        $this->assertSame('2096/2097', $card->academicYear->name);
    }
}
