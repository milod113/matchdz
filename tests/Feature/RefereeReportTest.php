<?php

namespace Tests\Feature;

use App\Models\Matche;
use App\Models\MatchReport;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RefereeReportTest extends TestCase
{
    use RefreshDatabase;

    private User $referee;
    private User $capitaine;
    private Team $teamDomicile;
    private Team $teamExterieur;
    private Matche $match;

    protected function setUp(): void
    {
        parent::setUp();

        $this->referee = User::factory()->create(['type' => 'arbitre']);
        $this->capitaine = User::factory()->create(['type' => 'capitaine']);
        
        $this->teamDomicile = Team::factory()->create(['capitaine_id' => $this->capitaine->id]);
        $this->teamExterieur = Team::factory()->create();
        
        $this->match = Matche::factory()->create([
            'equipe_domicile_id' => $this->teamDomicile->id,
            'equipe_exterieur_id' => $this->teamExterieur->id,
            'arbitre_id' => $this->referee->id,
            'score_domicile' => 2,
            'score_exterieur' => 1,
            'statut' => 'played',
            'valide_arbitre' => true,
            'valide_capitaine_domicile' => true,
            'valide_capitaine_exterieur' => true,
        ]);
    }

    public function test_referee_can_submit_report(): void
    {
        $response = $this->actingAs($this->referee)
            ->postJson("/api/matches/{$this->match->id}/reports", [
                'team_id' => $this->teamDomicile->id,
                'fair_play' => 4,
                'respect_horaires' => 5,
                'langage' => 4,
                'absence_agressivite' => 5,
                'commentaire' => 'Très bon comportement',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'report' => ['id', 'note_moyenne', 'ratings'],
                    'match' => ['rapport_arbitrage_complet'],
                    'team_reputation' => ['reputation_score'],
                ],
            ]);

        $this->assertDatabaseHas('match_reports', [
            'match_id' => $this->match->id,
            'team_id' => $this->teamDomicile->id,
            'fair_play' => 4,
        ]);
    }

    public function test_non_referee_cannot_submit_report(): void
    {
        $response = $this->actingAs($this->capitaine)
            ->postJson("/api/matches/{$this->match->id}/reports", [
                'team_id' => $this->teamDomicile->id,
                'fair_play' => 4,
                'respect_horaires' => 5,
                'langage' => 4,
                'absence_agressivite' => 5,
            ]);

        $response->assertStatus(403);
    }

    public function test_cannot_submit_duplicate_report(): void
    {
        MatchReport::create([
            'match_id' => $this->match->id,
            'team_id' => $this->teamDomicile->id,
            'referee_id' => $this->referee->id,
            'fair_play' => 4,
            'respect_horaires' => 5,
            'langage' => 4,
            'absence_agressivite' => 5,
            'note_moyenne' => 4.5,
        ]);

        $response = $this->actingAs($this->referee)
            ->postJson("/api/matches/{$this->match->id}/reports", [
                'team_id' => $this->teamDomicile->id,
                'fair_play' => 3,
                'respect_horaires' => 3,
                'langage' => 3,
                'absence_agressivite' => 3,
            ]);

        $response->assertStatus(409);
    }

    public function test_match_completed_after_both_reports(): void
    {
        $this->actingAs($this->referee)
            ->postJson("/api/matches/{$this->match->id}/reports", [
                'team_id' => $this->teamDomicile->id,
                'fair_play' => 4,
                'respect_horaires' => 5,
                'langage' => 4,
                'absence_agressivite' => 5,
            ]);

        $this->match->refresh();
        $this->assertFalse($this->match->rapport_arbitrage_complet);
        $this->assertEquals('validated', $this->match->statut);

        $this->actingAs($this->referee)
            ->postJson("/api/matches/{$this->match->id}/reports", [
                'team_id' => $this->teamExterieur->id,
                'fair_play' => 3,
                'respect_horaires' => 4,
                'langage' => 3,
                'absence_agressivite' => 4,
            ]);

        $this->match->refresh();
        $this->assertTrue($this->match->rapport_arbitrage_complet);
        $this->assertEquals('completed', $this->match->statut);
    }

    public function test_team_reputation_updated_after_report(): void
    {
        $this->assertEquals(0, $this->teamDomicile->fresh()->reputation_score);

        $this->actingAs($this->referee)
            ->postJson("/api/matches/{$this->match->id}/reports", [
                'team_id' => $this->teamDomicile->id,
                'fair_play' => 4,
                'respect_horaires' => 4,
                'langage' => 4,
                'absence_agressivite' => 4,
            ]);

        $this->teamDomicile->refresh();
        $this->assertEquals(4.00, (float) $this->teamDomicile->reputation_score);
        $this->assertEquals(1, $this->teamDomicile->reputation_count);
    }

    public function test_can_get_match_reports_status(): void
    {
        $response = $this->actingAs($this->referee)
            ->getJson("/api/matches/{$this->match->id}/reports/status");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'match_id',
                    'statut',
                    'rapport_arbitrage_complet',
                    'reports_submitted',
                    'missing_reports',
                ],
            ]);
    }

    public function test_can_get_team_reputation(): void
    {
        MatchReport::create([
            'match_id' => $this->match->id,
            'team_id' => $this->teamDomicile->id,
            'referee_id' => $this->referee->id,
            'fair_play' => 4,
            'respect_horaires' => 5,
            'langage' => 4,
            'absence_agressivite' => 5,
            'note_moyenne' => 4.5,
        ]);

        $this->teamDomicile->update([
            'reputation_score' => 4.5,
            'reputation_count' => 1,
        ]);

        $response = $this->actingAs($this->referee)
            ->getJson("/api/teams/{$this->teamDomicile->id}/reputation");

        $response->assertStatus(200)
            ->assertJsonFragment([
                'reputation_score' => '4.50',
                'reputation_count' => 1,
            ]);
    }
}
