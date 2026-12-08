<?php

namespace App\Jobs;

use App\Models\Attendance;
use App\Models\Setting;
use App\Services\FonnteService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendAttendanceWhatsAppNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $attendance;

    protected $type; // 'in' or 'out'

    /**
     * Create a new job instance.
     *
     * @param  string  $type  'in' or 'out'
     */
    public function __construct(Attendance $attendance, string $type = 'in')
    {
        $this->attendance = $attendance;
        $this->type = $type;
    }

    /**
     * Execute the job.
     */
    public function handle(FonnteService $fonnteService): void
    {
        // 1. Check if WA Gateway is enabled
        $isEnabled = Setting::where('group', 'whatsapp_gateway')
            ->where('key', 'wa_gateway_enabled')
            ->value('value');

        if ($isEnabled !== '1') {
            return;
        }

        // 2. Fetch templates and flags
        $settings = Setting::where('group', 'whatsapp_gateway')
            ->whereIn('key', ['wa_template_in', 'wa_template_out', 'wa_template_late', 'wa_in_enabled', 'wa_out_enabled', 'wa_late_enabled'])
            ->pluck('value', 'key');

        // 3. Get Student
        $student = $this->attendance->student;

        if (! $student || empty($student->parent_phone)) {
            return; // No phone number
        }

        $targetNumber = $student->parent_phone;

        // 4. Determine which template applies based on type and status
        if ($this->type === 'in' && $this->attendance->status === 'terlambat') {
            // Late attendance uses the late template only if late notifications are enabled
            if (($settings['wa_late_enabled'] ?? '0') !== '1') {
                return;
            }
            $templateKey = 'wa_template_late';
        } elseif ($this->type === 'in') {
            // Normal check-in
            if (($settings['wa_in_enabled'] ?? '0') !== '1') {
                return;
            }
            $templateKey = 'wa_template_in';
        } else {
            // Check-out
            if (($settings['wa_out_enabled'] ?? '0') !== '1') {
                return;
            }
            $templateKey = 'wa_template_out';
        }

        $template = $settings[$templateKey] ?? '';
        $timeStr = $this->type === 'in'
            ? Carbon::parse($this->attendance->check_in_time)->format('H:i')
            : Carbon::parse($this->attendance->check_out_time)->format('H:i');

        if (empty($template)) {
            return; // Template is empty, cannot send
        }

        // Replace placeholders
        $message = str_replace(
            ['[NAMA]', '[KELAS]', '[WAKTU]', '[STATUS]'],
            [
                $student->full_name,
                $student->classRoom ? $student->classRoom->name : '-',
                $timeStr,
                strtoupper($this->attendance->status),
            ],
            $template
        );

        // 5. Send message via Fonnte Service
        $fonnteService->sendMessage($targetNumber, $message);
    }
}
