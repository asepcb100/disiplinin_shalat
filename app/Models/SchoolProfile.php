<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'npsn',
        'name',
        'logo_path',
        'address',
        'village',
        'district',
        'city',
        'province',
        'postal_code',
        'phone',
        'email',
        'website',
        'accreditation_level',
        'accreditation_number',
        'accreditation_valid_until',
        'school_stamp_path',
        'principal_name',
        'principal_nip',
        'principal_signature_path',
        'card_template',
        'image_background', // <-- Tambahkan di sini
    ];

    protected $casts = [
        'accreditation_valid_until' => 'date',
        'card_template' => 'integer',
    ];

    /**
     * Get the singleton instance of SchoolProfile.
     * If it doesn't exist, it creates a default one.
     */
    public static function current(): self
    {
        $profile = self::first();

        if (! $profile) {
            $profile = self::create([
                'name' => 'Nama Sekolah (Ubah di Pengaturan)',
            ]);
        }

        return $profile;
    }
}
