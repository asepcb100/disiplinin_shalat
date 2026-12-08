<?php

namespace Tests\Feature;

use App\Models\ElectionCandidate;
use App\Models\ElectionPeriod;
use App\Models\ElectionVote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ElectionHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_history_requires_authentication()
    {
        $this->get(route('evote.history'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_history_page()
    {
        $student = User::factory()->create(['role' => 'student']);
        ElectionPeriod::factory()->create(['is_active' => true, 'status' => 'closed', 'created_by' => $student->id]);

        $this->actingAs($student)->get(route('evote.history'))
            ->assertStatus(200)
            ->assertSee('Riwayat Pemilihan');
    }

    public function test_history_lists_periods_with_winners_and_vote_counts()
    {
        $student = User::factory()->create(['role' => 'student']);
        $period = ElectionPeriod::factory()->create(['is_active' => true, 'status' => 'closed', 'created_by' => $student->id]);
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
            'voter_role' => 'teacher',
            'voted_at' => now(),
        ]);

        $this->actingAs($student)->get(route('evote.history'))
            ->assertStatus(200)
            ->assertSee($period->title)
            ->assertSee($candidateA->chairman_name)
            ->assertSee($candidateB->chairman_name)
            ->assertSee('Pemenang');
    }

    public function test_history_shows_no_votes_message()
    {
        $student = User::factory()->create(['role' => 'student']);
        $period = ElectionPeriod::factory()->create(['is_active' => true, 'status' => 'closed', 'created_by' => $student->id]);
        ElectionCandidate::factory()->create(['election_period_id' => $period->id]);

        $this->actingAs($student)->get(route('evote.history'))
            ->assertStatus(200)
            ->assertSee('Belum ada suara yang masuk');
    }

    public function test_history_shows_empty_state_when_no_periods()
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)->get(route('evote.history'))
            ->assertStatus(200)
            ->assertSee('Belum ada riwayat pemilihan');
    }
}
