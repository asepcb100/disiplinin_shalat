<?php

namespace Database\Seeders;

use App\Models\SchoolProfile;
use Illuminate\Database\Seeder;

class SchoolProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SchoolProfile::firstOrCreate([
            'name' => 'SMK Negeri 1 Contoh',
            'npsn' => '12345678',
            'address' => 'Jl. Pendidikan No. 1',
            'village' => 'Desa Cerdas',
            'district' => 'Kecamatan Pintar',
            'city' => 'Kota Prestasi',
            'province' => 'Provinsi Teladan',
            'postal_code' => '12345',
            'phone' => '021-1234567',
            'email' => 'info@smkn1contoh.sch.id',
            'website' => 'https://smkn1contoh.sch.id',
            'accreditation_level' => 'A',
            'principal_name' => 'Budi Santoso, M.Pd.',
            'principal_nip' => '19700101 199501 1 001',
        ]);
    }
}
