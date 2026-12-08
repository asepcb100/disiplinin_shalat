<?php

namespace Tests\Feature;

use App\Models\ElectionCandidate;
use App\Models\ElectionPeriod;
use App\Models\ElectionVote;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ElectionResultTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::create(['name' => 'admin']);
        $this->admin = User::factory()->create(['role_id' => $this->adminRole->id, 'role' => 'admin']);
    }

    public function test_admin_can_view_results_page()
    {
        $period = ElectionPeriod::factory()->create(['is_active' => true, 'status' => 'ongoing', 'created_by' => $this->admin->id]);

        $this->actingAs($this->admin)->get(route('evote.results'))
            ->assertStatus(200)
            ->assertSee('Rekapitulasi Suara');
    }

    public function test_results_shows_vote_counts_and_percentages()
    {
        $period = ElectionPeriod::factory()->create(['is_active' => true, 'status' => 'closed', 'created_by' => $this->admin->id]);
        $candidateA = ElectionCandidate::factory()->create(['election_period_id' => $period->id, 'candidate_number' => 1]);
        $candidateB = ElectionCandidate::factory()->create(['election_period_id' => $period->id, 'candidate_number' => 2]);

        ElectionVote::create([
            'id' => (string) Str::uuid(),
            'election_period_id' => $period->id,
            'candidate_id' => $candidateA->id,
            'voter_id' => User::factory()->create()->id,
            'voter_role' => 'student',
            'voted_at' => now(),
        ]);
        ElectionVote::create([
            'id' => (string) Str::uuid(),
            'election_period_id' => $period->id,
            'candidate_id' => $candidateA->id,
            'voter_id' => User::factory()->create()->id,
            'voter_role' => 'student',
            'voted_at' => now(),
        ]);
        ElectionVote::create([
            'id' => (string) Str::uuid(),
            'election_period_id' => $period->id,
            'candidate_id' => $candidateB->id,
            'voter_id' => User::factory()->create()->id,
            'voter_role' => 'teacher',
            'voted_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('evote.results', ['period' => $period->id]));

        $response->assertStatus(200);
        $response->assertSee($candidateA->chairman_name);
        $response->assertSee($candidateB->chairman_name);
        $response->assertSee('Pemenang Sementara');
        $response->assertSee('66.7');
    }

    public function test_non_admin_cannot_access_results()
    {
        $teacher = User::factory()->create(['role' => 'teacher']);

        $this->actingAs($teacher)->get(route('evote.results'))->assertStatus(403);
    }
}
