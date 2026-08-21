<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'school_name',
                'value' => 'JadwalPintar High School',
                'type' => 'string',
                'group' => 'general',
            ],
            [
                'key' => 'school_address',
                'value' => 'Jl. Pendidikan No. 1, Jakarta',
                'type' => 'text',
                'group' => 'general',
            ],
            [
                'key' => 'app_name',
                'value' => 'JadwalPintar',
                'type' => 'string',
                'group' => 'general',
            ],
        ];

        foreach ($settings as $setting) {
            \App\Models\Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
