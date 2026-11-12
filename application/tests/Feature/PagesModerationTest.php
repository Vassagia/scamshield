<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pages de modération (M06, M07), avec l'historique des décisions.
 * Le contrôle d'accès est fait par l'API ; la page affiche ce que l'API autorise.
 */
class PagesModerationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_la_file_de_moderation_s_affiche(): void
    {
        $this->get('/moderation')->assertOk()->assertSee('Signalements à examiner')->assertSee("api('/moderation/signalements')", false);
    }

    public function test_l_ecran_d_examen_propose_la_decision_et_l_historique(): void
    {
        $this->get('/moderation/12')
            ->assertOk()
            ->assertSee('Examiner le signalement n° 12')
            ->assertSee('data-statut="VALIDE"', false)
            ->assertSee('data-statut="REJETE"', false)
            ->assertSee('Historique des décisions');
    }

    public function test_un_identifiant_qui_n_est_pas_un_nombre_est_refuse(): void
    {
        $this->get('/moderation/abc')->assertNotFound();
    }
}