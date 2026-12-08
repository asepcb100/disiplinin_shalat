<?php

namespace Tests\Feature;

use App\Models\DocArticle;
use App\Models\DocCategory;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DocumentationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class DocumentationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $studentUser;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRoleId = Str::uuid()->toString();
        Role::create([
            'id' => $adminRoleId,
            'name' => 'admin',
            'display_name' => 'Administrator',
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'role_id' => $adminRoleId,
        ]);
        $this->admin->roles()->sync([$adminRoleId]);

        $studentRoleId = Str::uuid()->toString();
        Role::create([
            'id' => $studentRoleId,
            'name' => 'student',
            'display_name' => 'Siswa',
        ]);

        $this->studentUser = User::factory()->create([
            'role' => 'student',
            'role_id' => $studentRoleId,
        ]);
        $this->studentUser->roles()->sync([$studentRoleId]);

        $this->seed(DocumentationSeeder::class);
    }

    public function test_public_can_view_documentation_homepage(): void
    {
        $response = $this->get(route('public.docs'));

        $response->assertOk();
        $response->assertSee('Disiplin.in');
        $response->assertSee('Pengenalan Sistem');
        $response->assertSee('PROLOGUE');
        $response->assertSee('CORE FEATURES');
        $response->assertSee('BEASISWA &amp; BANTUAN', false);
    }

    public function test_public_can_view_scholarship_documentation_page(): void
    {
        $response = $this->get(route('public.docs', 'scholarships'));

        $response->assertOk();
        $response->assertSee('Modul Beasiswa &amp; Bantuan Siswa', false);
        $response->assertSee('Konsep Dua Tabel Beasiswa');
        $response->assertSee('Murni Simpan Data');
        $response->assertSee('scholarships');
        $response->assertSee('student_scholarships');
    }

    public function test_admin_can_access_documentation_management_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.docs.index'));

        $response->assertOk();
        $response->assertSee('Manajemen Dokumentasi Fitur');
        $response->assertSee('Pengenalan Sistem');
        $response->assertSee('Modul Beasiswa & Bantuan Siswa');
    }

    public function test_admin_can_store_new_documentation_article(): void
    {
        $cat = DocCategory::first();

        $payload = [
            'category_id' => $cat->id,
            'title' => 'Panduan Integrasi Mesin Fingerprint',
            'slug' => 'integrasi-fingerprint',
            'summary' => 'Langkah-langkah menyambungkan mesin biometrik ke server Disiplin.in.',
            'content' => "## Setup IP Address\n\nPastikan IP mesin berada pada subnet yang sama.",
            'target_role' => 'admin',
            'badge' => 'Baru',
            'order' => 10,
            'is_published' => 1,
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.docs.store'), $payload);

        $response->assertRedirect(route('admin.docs.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('doc_articles', [
            'slug' => 'integrasi-fingerprint',
            'title' => 'Panduan Integrasi Mesin Fingerprint',
        ]);

        // Verifikasi langsung bisa dibaca di public docs
        $publicRes = $this->get(route('public.docs', 'integrasi-fingerprint'));
        $publicRes->assertOk();
        $publicRes->assertSee('Panduan Integrasi Mesin Fingerprint');
        $publicRes->assertSee('Setup IP Address');
    }

    public function test_admin_can_update_documentation_article(): void
    {
        $article = DocArticle::where('slug', 'scholarships')->first();

        $payload = [
            'category_id' => $article->category_id,
            'title' => 'Modul Beasiswa & Rekap Bantuan Siswa (Revisi)',
            'slug' => 'scholarships',
            'summary' => 'Panduan lengkap versi revisi.',
            'content' => "## Pembaruan Sistem\n\nSekarang mendukung ekspor PDF.",
            'target_role' => 'semua',
            'badge' => 'Update',
            'order' => 1,
            'is_published' => 1,
        ];

        $response = $this->actingAs($this->admin)->put(route('admin.docs.update', $article->id), $payload);

        $response->assertRedirect(route('admin.docs.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('doc_articles', [
            'id' => $article->id,
            'title' => 'Modul Beasiswa & Rekap Bantuan Siswa (Revisi)',
        ]);
    }

    public function test_admin_can_delete_documentation_article(): void
    {
        $article = DocArticle::create([
            'category_id' => DocCategory::first()->id,
            'title' => 'Artikel Uji Coba Hapus',
            'slug' => 'artikel-uji-hapus',
            'content' => 'Konten uji coba.',
            'is_published' => 1,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.docs.destroy', $article->id));

        $response->assertRedirect(route('admin.docs.index'));
        $this->assertDatabaseMissing('doc_articles', [
            'id' => $article->id,
        ]);
    }

    public function test_non_admin_cannot_access_documentation_management(): void
    {
        $response = $this->actingAs($this->studentUser)->get(route('admin.docs.index'));
        $response->assertForbidden();
    }
}
