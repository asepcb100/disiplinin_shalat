<?php

namespace Tests\Feature;

use App\Models\ElectionCandidate;
use App\Models\ElectionPeriod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ElectionVoteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->student = User::factory()->create(['role' => 'student']);
    }

    public function test_student_requires_authentication_to_vote()
    {
        $this->get(route('evote.index'))->assertRedirect(route('login'));
    }

    public function test_voting_page_shows_active_ongoing_period_and_candidates()
    {
        $period = ElectionPeriod::factory()->create(['is_active' => true, 'status' => 'ongoing', 'created_by' => $this->student->id]);
        $candidate = ElectionCandidate::factory()->create(['election_period_id' => $period->id]);

        $response = $this->actingAs($this->student)->get(route('evote.index'));

        $response->assertStatus(200);
        $response->assertSee($period->title);
        $response->assertSee($candidate->chairman_name);
    }

    public function test_student_can_cast_a_vote()
    {
        $period = ElectionPeriod::factory()->create(['is_active' => true, 'status' => 'ongoing', 'created_by' => $this->student->id]);
        $candidate = ElectionCandidate::factory()->create(['election_period_id' => $period->id]);

        $response = $this->actingAs($this->student)->post(route('evote.store'), [
            'period_id' => $period->id,
            'candidate_id' => $candidate->id,
        ]);

        $response->assertRedirect(route('evote.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('election_votes', [
            'election_period_id' => $period->id,
            'candidate_id' => $candidate->id,
            'voter_id' => $this->student->id,
            'voter_role' => 'student',
        ]);
    }

    public function test_student_cannot_vote_twice_in_same_period()
    {
        $period = ElectionPeriod::factory()->create(['is_active' => true, 'status' => 'ongoing', 'created_by' => $this->student->id]);
        $candidate = ElectionCandidate::factory()->create(['election_period_id' => $period->id]);

        $this->actingAs($this->student)->post(route('evote.store'), [
            'period_id' => $period->id,
            'candidate_id' => $candidate->id,
        ]);

        $this->actingAs($this->student)->post(route('evote.store'), [
            'period_id' => $period->id,
            'candidate_id' => $candidate->id,
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('election_votes', 1);
    }

    public function test_cannot_vote_when_period_is_not_ongoing()
    {
        $period = ElectionPeriod::factory()->create(['is_active' => true, 'status' => 'draft', 'created_by' => $this->student->id]);
        $candidate = ElectionCandidate::factory()->create(['election_period_id' => $period->id]);

        $this->actingAs($this->student)->post(route('evote.store'), [
            'period_id' => $period->id,
            'candidate_id' => $candidate->id,
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('election_votes', 0);
    }

    public function test_cannot_vote_in_inactive_period()
    {
        $period = ElectionPeriod::factory()->create(['is_active' => false, 'status' => 'ongoing', 'created_by' => $this->student->id]);
        $candidate = ElectionCandidate::factory()->create(['election_period_id' => $period->id]);

        $this->actingAs($this->student)->post(route('evote.store'), [
            'period_id' => $period->id,
            'candidate_id' => $candidate->id,
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('election_votes', 0);
    }

    public function test_voting_page_shows_success_state_after_voting()
    {
        $period = ElectionPeriod::factory()->create(['is_active' => true, 'status' => 'ongoing', 'created_by' => $this->student->id]);
        $candidate = ElectionCandidate::factory()->create(['election_period_id' => $period->id]);

        $this->actingAs($this->student)->post(route('evote.store'), [
            'period_id' => $period->id,
            'candidate_id' => $candidate->id,
        ]);

        $this->actingAs($this->student)->get(route('evote.index'))
            ->assertStatus(200)
            ->assertSee('Suara Anda sudah tercatat');
    }
}
