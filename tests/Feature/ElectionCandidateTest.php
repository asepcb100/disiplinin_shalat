<?php

namespace Tests\Feature;

use App\Models\ElectionCandidate;
use App\Models\ElectionPeriod;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ElectionCandidateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::create(['name' => 'admin']);
        $this->admin = User::factory()->create(['role_id' => $this->adminRole->id, 'role' => 'admin']);
        $this->period = ElectionPeriod::factory()->create(['created_by' => $this->admin->id]);
    }

    public function test_admin_can_view_candidate_create_page()
    {
        $response = $this->actingAs($this->admin)->get(route('election-candidates.create', $this->period));

        $response->assertStatus(200);
        $response->assertSee('Tambah Paslon');
    }

    public function test_admin_can_store_candidate_with_programs()
    {
        $chairman = Student::factory()->create();

        $this->actingAs($this->admin)->post(route('election-candidates.store', $this->period), [
            'candidate_number' => 1,
            'chairman_name' => $chairman->full_name,
            'chairman_student_id' => $chairman->id,
            'vice_chairman_name' => 'Wakil Satu',
            'vision' => 'Visi paslon',
            'mission' => 'Misi paslon',
            'programs' => [
                ['title' => 'Program Satu', 'description' => 'Deskripsi satu'],
                ['title' => 'Program Dua', 'description' => 'Deskripsi dua'],
            ],
        ])->assertRedirect(route('election-periods.show', $this->period));

        $this->assertDatabaseHas('election_candidates', [
            'election_period_id' => $this->period->id,
            'candidate_number' => 1,
            'chairman_name' => $chairman->full_name,
        ]);

        $candidate = ElectionCandidate::where('election_period_id', $this->period->id)->first();
        $this->assertCount(2, $candidate->programs);
    }

    public function test_admin_can_store_candidate_with_photo_and_document()
    {
        Storage::fake('public');

        $this->actingAs($this->admin)->post(route('election-candidates.store', $this->period), [
            'candidate_number' => 1,
            'chairman_name' => 'Ketua Satu',
            'vice_chairman_name' => 'Wakil Satu',
            'vision' => 'Visi',
            'mission' => 'Misi',
            'chairman_photo' => UploadedFile::fake()->image('ketua.jpg'),
            'document' => UploadedFile::fake()->create('visi.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('election-periods.show', $this->period));

        $candidate = ElectionCandidate::where('election_period_id', $this->period->id)->first();
        $this->assertNotNull($candidate->chairman_photo_path);
        $this->assertNotNull($candidate->document_path);
        Storage::disk('public')->assertExists($candidate->chairman_photo_path);
        Storage::disk('public')->assertExists($candidate->document_path);
    }

    public function test_admin_can_update_candidate()
    {
        $candidate = ElectionCandidate::factory()->create(['election_period_id' => $this->period->id]);

        $this->actingAs($this->admin)->put(route('election-candidates.update', [$this->period, $candidate]), [
            'candidate_number' => $candidate->candidate_number,
            'chairman_name' => 'Nama Baru',
            'vice_chairman_name' => $candidate->vice_chairman_name,
            'vision' => $candidate->vision,
            'mission' => $candidate->mission,
            'programs' => [
                ['title' => 'Program Diperbarui', 'description' => 'Deskripsi baru'],
            ],
        ])->assertRedirect(route('election-periods.show', $this->period));

        $candidate->refresh();
        $this->assertEquals('Nama Baru', $candidate->chairman_name);
        $this->assertCount(1, $candidate->programs);
        $this->assertEquals('Program Diperbarui', $candidate->programs->first()->title);
    }

    public function test_admin_can_delete_candidate()
    {
        $candidate = ElectionCandidate::factory()->create(['election_period_id' => $this->period->id]);

        $this->actingAs($this->admin)->delete(route('election-candidates.destroy', [$this->period, $candidate]))
            ->assertRedirect(route('election-periods.show', $this->period));

        $this->assertDatabaseMissing('election_candidates', ['id' => $candidate->id]);
    }

    public function test_non_admin_cannot_access_candidates()
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $candidate = ElectionCandidate::factory()->create(['election_period_id' => $this->period->id]);

        $this->actingAs($teacher)->get(route('election-candidates.create', $this->period))
            ->assertStatus(403);
        $this->actingAs($teacher)->delete(route('election-candidates.destroy', [$this->period, $candidate]))
            ->assertStatus(403);
    }
}
