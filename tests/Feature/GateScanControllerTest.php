<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\AttendanceRule;
use App\Models\ClassRoom;
use App\Models\Student;
use App\Models\StudentCard;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GateScanControllerTest extends TestCase
{
    use RefreshDatabase;

    private AcademicYear $year;

    private ClassRoom $classFull;

    private ClassRoom $classPagi;

    private ClassRoom $classSore;

    private Student $studentFull;

    private Student $studentPagi;

    private Student $studentSore;

    private StudentCard $cardFull;

    private StudentCard $cardPagi;

    private StudentCard $cardSore;

    protected function setUp(): void
    {
        parent::setUp();

        $this->year = AcademicYear::factory()->create(['is_active' => true]);
        $period = AcademicPeriod::factory()->forYear($this->year)->current()->create();

        $this->classFull = ClassRoom::factory()->create([
            'academic_period_id' => $period->id,
            'shift' => 'full',
        ]);
        $this->classPagi = ClassRoom::factory()->create([
            'academic_period_id' => $period->id,
            'shift' => 'pagi',
        ]);
        $this->classSore = ClassRoom::factory()->create([
            'academic_period_id' => $period->id,
            'shift' => 'sore',
        ]);

        $this->studentFull = Student::factory()->create([
            'class_id' => $this->classFull->id,
        ]);
        $this->studentPagi = Student::factory()->create([
            'class_id' => $this->classPagi->id,
        ]);
        $this->studentSore = Student::factory()->create([
            'class_id' => $this->classSore->id,
        ]);

        $this->cardFull = StudentCard::factory()->create([
            'student_id' => $this->studentFull->id,
            'academic_period_id' => $period->id,
            'rfid_uid' => 'FULL0001',
            'status' => 'aktif',
        ]);
        $this->cardPagi = StudentCard::factory()->create([
            'student_id' => $this->studentPagi->id,
            'academic_period_id' => $period->id,
            'rfid_uid' => 'PAGI0001',
            'status' => 'aktif',
        ]);
        $this->cardSore = StudentCard::factory()->create([
            'student_id' => $this->studentSore->id,
            'academic_period_id' => $period->id,
            'rfid_uid' => 'SORE0001',
            'status' => 'aktif',
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function createFullDayRule(?string $dayName = null): AttendanceRule
    {
        return AttendanceRule::create([
            'day_name' => $dayName ?? Carbon::now()->locale('id')->translatedFormat('l'),
            'shift' => 'full',
            'checkin_start_time' => '05:30:00',
            'late_threshold_time' => '07:15:00',
            'late_tolerance_minutes' => 0,
            'checkout_start_time' => '14:00:00',
            'checkout_end_time' => '18:00:00',
            'is_active' => true,
        ]);
    }

    private function createPagiRule(?string $dayName = null): AttendanceRule
    {
        return AttendanceRule::create([
            'day_name' => $dayName ?? Carbon::now()->locale('id')->translatedFormat('l'),
            'shift' => 'pagi',
            'checkin_start_time' => '06:00:00',
            'late_threshold_time' => '07:00:00',
            'late_tolerance_minutes' => 5,
            'checkout_start_time' => '11:30:00',
            'checkout_end_time' => '13:00:00',
            'is_active' => true,
        ]);
    }

    private function createSoreRule(?string $dayName = null): AttendanceRule
    {
        return AttendanceRule::create([
            'day_name' => $dayName ?? Carbon::now()->locale('id')->translatedFormat('l'),
            'shift' => 'sore',
            'checkin_start_time' => '12:00:00',
            'late_threshold_time' => '13:15:00',
            'late_tolerance_minutes' => 0,
            'checkout_start_time' => '17:30:00',
            'checkout_end_time' => '20:00:00',
            'is_active' => true,
        ]);
    }

    private function setTime(int $hour, int $minute = 0): void
    {
        Carbon::setTestNow(Carbon::today()->setTime($hour, $minute));
    }

    private function scan(string $uid, string $source = 'rfid')
    {
        return $this->postJson('/gate-scan/process', [
            'uid' => $uid,
            'source' => $source,
        ]);
    }

    // ─── Unknown / inactive card ─────────────────────────────

    public function test_returns_404_for_unknown_card(): void
    {
        $response = $this->scan('NONEXISTENT');

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'status' => 'error',
            ])
            ->assertJsonFragment([
                'message' => 'Kartu / NIS tidak dikenali di sistem. Pastikan NIS yang dimasukkan benar.',
            ]);
    }

    public function test_returns_403_for_inactive_card(): void
    {
        $this->cardFull->update(['status' => 'hilang']);

        $response = $this->scan('FULL0001');

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'status' => 'error',
            ])
            ->assertJsonFragment([
                'student_name' => $this->studentFull->full_name,
            ]);
    }

    // ─── No attendance rule for today ─────────────────────────

    public function test_returns_400_when_no_rule_for_today_shift(): void
    {
        $this->setTime(10, 0);

        $response = $this->scan('FULL0001');

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'status' => 'warning',
            ])
            ->assertJsonFragment([
                'class_name' => $this->classFull->name,
            ]);

        $message = $response->json('message');
        $this->assertStringContainsString('Full Day', $message);
    }

    public function test_returns_400_when_no_rule_for_pagi_shift(): void
    {
        $this->setTime(10, 0);

        $response = $this->scan('PAGI0001');

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'status' => 'warning',
            ]);

        $message = $response->json('message');
        $this->assertStringContainsString('Shift Pagi', $message);
    }

    public function test_returns_400_when_no_rule_for_sore_shift(): void
    {
        $this->setTime(10, 0);

        $response = $this->scan('SORE0001');

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'status' => 'warning',
            ]);

        $message = $response->json('message');
        $this->assertStringContainsString('Shift Sore', $message);
    }

    // ─── Too early for check-in ───────────────────────────────

    public function test_returns_400_when_too_early_for_checkin(): void
    {
        $this->createFullDayRule();
        $this->setTime(5, 0);

        $response = $this->scan('FULL0001');

        $response->assertStatus(400)
            ->assertJsonFragment([
                'status' => 'warning',
            ]);

        $message = $response->json('message');
        $this->assertStringContainsString('belum bisa absen masuk', $message);
        $this->assertStringContainsString('05:30', $message);
    }

    public function test_returns_400_when_too_early_for_pagi_checkin(): void
    {
        $this->createPagiRule();
        $this->setTime(5, 30);

        $response = $this->scan('PAGI0001');

        $response->assertStatus(400);
        $message = $response->json('message');
        $this->assertStringContainsString('Shift Pagi', $message);
        $this->assertStringContainsString('06:00', $message);
    }

    // ─── Too late for check-in (past checkout start) ──────────

    public function test_returns_400_when_past_checkout_start_for_checkin(): void
    {
        $this->createFullDayRule();
        $this->setTime(14, 0);

        $response = $this->scan('FULL0001');

        $response->assertStatus(400)
            ->assertJsonFragment([
                'status' => 'error',
            ]);

        $message = $response->json('message');
        $this->assertStringContainsString('melewati waktu check in', $message);
    }

    // ─── Successful check-in ──────────────────────────────────

    public function test_successful_checkin(): void
    {
        $this->createFullDayRule();
        $this->setTime(7, 0);

        $response = $this->scan('FULL0001');

        $response->assertOk()
            ->assertJsonFragment([
                'success' => true,
                'type' => 'in',
                'status' => 'present',
            ])
            ->assertJsonFragment([
                'student_name' => $this->studentFull->full_name,
                'class_name' => $this->classFull->name,
            ]);

        $this->assertDatabaseHas('attendances', [
            'student_id' => $this->studentFull->id,
            'status' => 'hadir',
            'source' => 'rfid',
        ]);

        $attendance = Attendance::where('student_id', $this->studentFull->id)->first();
        $this->assertNotNull($attendance);
        $this->assertEquals('07:00:00', $attendance->check_in_time->format('H:i:s'));
    }

    public function test_successful_checkin_pagi_shift(): void
    {
        $this->createPagiRule();
        $this->setTime(6, 30);

        $response = $this->scan('PAGI0001');

        $response->assertOk()
            ->assertJsonFragment([
                'success' => true,
                'type' => 'in',
            ]);

        $this->assertDatabaseHas('attendances', [
            'student_id' => $this->studentPagi->id,
            'status' => 'hadir',
        ]);
    }

    public function test_successful_checkin_sore_shift(): void
    {
        $this->createSoreRule();
        $this->setTime(12, 30);

        $response = $this->scan('SORE0001');

        $response->assertOk()
            ->assertJsonFragment([
                'success' => true,
                'type' => 'in',
            ]);

        $this->assertDatabaseHas('attendances', [
            'student_id' => $this->studentSore->id,
            'status' => 'hadir',
        ]);
    }

    // ─── Late check-in ────────────────────────────────────────

    public function test_late_checkin_detected(): void
    {
        $this->createFullDayRule();
        $this->setTime(7, 30);

        $response = $this->scan('FULL0001');

        $response->assertOk()
            ->assertJsonFragment([
                'type' => 'in',
                'status' => 'late',
            ]);

        $this->assertDatabaseHas('attendances', [
            'student_id' => $this->studentFull->id,
            'status' => 'terlambat',
        ]);
    }

    // ─── Already checked out ──────────────────────────────────

    public function test_returns_400_when_already_checked_out(): void
    {
        $this->createFullDayRule();

        $this->setTime(10, 0);
        $this->scan('FULL0001');

        $this->setTime(15, 0);
        $this->scan('FULL0001');

        $this->setTime(16, 0);
        $response = $this->scan('FULL0001');

        $response->assertStatus(400)
            ->assertJsonFragment([
                'status' => 'warning',
            ]);

        $message = $response->json('message');
        $this->assertStringContainsString('sudah melakukan check out', $message);
    }

    // ─── Too early for check-out ──────────────────────────────

    public function test_returns_400_when_too_early_for_checkout(): void
    {
        $this->createFullDayRule();

        $this->setTime(10, 0);
        $this->scan('FULL0001');

        $this->setTime(13, 0);
        $response = $this->scan('FULL0001');

        $response->assertStatus(400)
            ->assertJsonFragment([
                'status' => 'warning',
            ]);

        $message = $response->json('message');
        $this->assertStringContainsString('belum bisa check out', $message);
        $this->assertStringContainsString('14:00', $message);
    }

    // ─── Too late for check-out ───────────────────────────────

    public function test_returns_400_when_past_checkout_end(): void
    {
        $this->createFullDayRule();

        $this->setTime(10, 0);
        $this->scan('FULL0001');

        $this->setTime(18, 30);
        $response = $this->scan('FULL0001');

        $response->assertStatus(400)
            ->assertJsonFragment([
                'status' => 'error',
            ]);

        $message = $response->json('message');
        $this->assertStringContainsString('waktu check out', $message);
        $this->assertStringContainsString('Full Day', $message);
    }

    // ─── Successful check-out ─────────────────────────────────

    public function test_successful_checkout(): void
    {
        $this->createFullDayRule();

        $this->setTime(10, 0);
        $checkin = $this->scan('FULL0001');

        file_put_contents('C:\Users\ASUS\AppData\Local\Temp\scan_debug.json', json_encode([
            'status' => $checkin->status(),
            'body' => $checkin->json(),
            'time' => now()->format('Y-m-d H:i:s'),
        ], JSON_PRETTY_PRINT));

        $checkin->assertOk();

        $this->setTime(15, 0);
        $response = $this->scan('FULL0001');

        $response->assertOk()
            ->assertJsonFragment([
                'success' => true,
                'type' => 'out',
                'status' => 'success',
            ]);

        $attendance = Attendance::where('student_id', $this->studentFull->id)->first();
        $this->assertNotNull($attendance);
        $this->assertEquals('15:00:00', $attendance->check_out_time->format('H:i:s'));
    }

    public function test_successful_checkout_pagi_shift(): void
    {
        $this->createPagiRule();

        $this->setTime(7, 0);
        $this->scan('PAGI0001');

        $this->setTime(12, 0);
        $response = $this->scan('PAGI0001');

        $response->assertOk()
            ->assertJsonFragment([
                'success' => true,
                'type' => 'out',
            ]);

        $attendance = Attendance::where('student_id', $this->studentPagi->id)->first();
        $this->assertNotNull($attendance);
        $this->assertEquals('12:00:00', $attendance->check_out_time->format('H:i:s'));
    }

    // ─── QR source is recorded ────────────────────────────────

    public function test_qr_source_recorded_in_attendance(): void
    {
        $this->createFullDayRule();
        $this->setTime(7, 0);

        $this->scan('FULL0001', 'qr');

        $this->assertDatabaseHas('attendances', [
            'student_id' => $this->studentFull->id,
            'source' => 'qr',
            'notes' => 'Scan QR Code',
        ]);
    }

    // ─── Shift mismatch: pagi student scans at sore hours ─────

    public function test_pagi_student_rejected_during_sore_hours(): void
    {
        $this->createPagiRule();
        $this->setTime(18, 0);

        $response = $this->scan('PAGI0001');

        $response->assertStatus(400);
        $message = $response->json('message');
        $this->assertStringContainsString('Shift Pagi', $message);
    }

    // ─── Shift mismatch: sore student scans during pagi hours ─

    public function test_sore_student_rejected_during_pagi_hours(): void
    {
        $this->createSoreRule();
        $this->setTime(8, 0);

        $response = $this->scan('SORE0001');

        $response->assertStatus(400);
        $message = $response->json('message');
        $this->assertStringContainsString('Shift Sore', $message);
    }
}
