<?php

namespace Tests\Feature\Api;

use App\Models\SchoolProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolInfoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_school_info_exposes_public_profile_fields(): void
    {
        SchoolProfile::create([
            'npsn' => '20222175',
            'name' => 'SMK Negeri 2 Cirebon',
            'logo_path' => 'uploads/profiles/logo_test.png',
            'image_background' => 'uploads/profiles/bg_test.webp',
            'address' => 'Jl. Dr. Cipto Mangunkusumo No. 202',
            'city' => 'Kota Cirebon',
            'phone' => '0231-204681',
            'email' => 'info@smkn2cirebon.sch.id',
            'website' => 'https://smkn2cirebon.sch.id',
            'accreditation_level' => 'A',
            'principal_name' => 'Budi Santoso, M.Pd.',
        ]);

        $response = $this->getJson('/api/v1/parent/school-info');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'SMK Negeri 2 Cirebon')
            ->assertJsonPath('data.address', 'Jl. Dr. Cipto Mangunkusumo No. 202, Kota Cirebon')
            ->assertJsonPath('data.npsn', '20222175')
            ->assertJsonPath('data.accreditation_level', 'A')
            ->assertJsonPath('data.phone', '0231-204681')
            ->assertJsonPath('data.email', 'info@smkn2cirebon.sch.id')
            ->assertJsonPath('data.website', 'https://smkn2cirebon.sch.id')
            ->assertJsonPath('data.principal_name', 'Budi Santoso, M.Pd.');

        $this->assertStringContainsString('uploads/profiles/logo_test.png', (string) $response->json('data.logo_url'));
        $this->assertStringContainsString('uploads/profiles/bg_test.webp', (string) $response->json('data.background_url'));
    }

    public function test_school_info_falls_back_to_default_background_when_unset(): void
    {
        $response = $this->getJson('/api/v1/parent/school-info');

        $response->assertOk()
            ->assertJsonPath('success', true);

        $this->assertStringContainsString('images/bg_sekolah.png', (string) $response->json('data.background_url'));
    }
}
