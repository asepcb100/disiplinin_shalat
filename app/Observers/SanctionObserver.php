<?php

namespace App\Observers;

use App\Models\Notification;
use App\Models\Sanction;

class SanctionObserver
{
    /**
     * Handle the Sanction "created" event.
     */
    public function created(Sanction $sanction): void
    {
        $student = $sanction->student;
        if (! $student) {
            return;
        }

        // Notify parents
        $parentUsers = $student->parents;

        foreach ($parentUsers as $parent) {
            Notification::create([
                'user_id' => $parent->id,
                'title' => 'Sanksi Baru: '.$student->full_name,
                'body' => 'Telah dikeluarkan sanksi berupa '.str_replace('_', ' ', $sanction->sanction_type).' untuk anak Anda.',
                'type' => 'sanction_issued',
                'reference_id' => $sanction->id,
            ]);
        }
    }
}
