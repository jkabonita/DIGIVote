<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Candidate;
use App\Models\College;
use App\Models\Election;
use App\Models\PartyList;
use App\Models\Position;
use App\Models\User;
use App\Models\Vote;
use Tests\TestCase;

class VotingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_review_and_cast_a_ballot_with_confirmation_text(): void
    {
        $college = College::query()->create(['name' => 'C1']);
        $user = User::query()->create([
            'username' => 'u1',
            'email' => 'u1@example.com',
            'student_id' => 'S1',
            'role' => 'voter',
            'college_id' => $college->id,
            'password' => 'secret123',
        ]);

        $election = Election::query()->create([
            'title' => 'E1',
            'description' => 'd',
            'start_date' => now()->subDay(),
            'end_date' => now()->addDay(),
            'is_active' => true,
        ]);

        $position = Position::query()->create([
            'title' => 'President',
            'description' => null,
            'election_id' => $election->id,
        ]);

        $party = PartyList::query()->create(['name' => 'P1']);
        $candidate = Candidate::query()->create([
            'name' => 'Cand1',
            'position_id' => $position->id,
            'party_list_id' => $party->id,
        ]);

        $this->actingAs($user);

        $resp = $this->post(route('elections.confirm', $election), [
            'votes' => [
                $position->id => (string)$candidate->id,
            ],
        ]);
        $resp->assertStatus(200);

        $code = session()->get("vote_confirmation_code_{$election->id}");
        $this->assertNotEmpty($code);

        // Refreshing the confirm page should be allowed (GET) and show the same confirmation screen.
        $respConfirm = $this->get(route('elections.confirm.show', $election));
        $respConfirm->assertStatus(200);

        $resp2 = $this->post(route('elections.cast', $election), [
            'confirmation_text' => 'CONFIRM',
        ]);
        $resp2->assertRedirect(route('elections.complete', $election));

        $this->assertSame(1, Vote::query()->where('election_id', $election->id)->where('user_id', $user->id)->count());
    }
}
