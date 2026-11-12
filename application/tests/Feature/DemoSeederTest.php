<?php

namespace Tests\Feature;

use App\Models\DecisionModeration;
use App\Models\Signalement;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Le jeu de démonstration doit permettre de montrer chaque fonctionnalité.
 */
class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->seed(DemoSeeder::class);
    }

    public function test_les_trois_comptes_de_demo_ont_les_bons_roles_et_se_connectent(): void
    {
        $this->assertTrue(User::where('email', 'moderateur@demo.ch')->firstOrFail()->hasRole('MODERATEUR'));
        $this->assertTrue(User::where('email', 'admin@demo.ch')->firstOrFail()->hasRole('ADMINISTRATEUR'));
        $this->assertFalse(User::where('email', 'admin@demo.ch')->firstOrFail()->hasRole('MODERATEUR'));
        $this->assertFalse(User::where('email', 'utilisatrice@demo.ch')->firstOrFail()->hasRole('MODERATEUR'));

        $this->postJson('/api/session', ['email' => 'utilisatrice@demo.ch', 'password' => DemoSeeder::MOT_DE_PASSE])->assertOk();
    }

    public function test_tous_les_statuts_sont_representes_et_chaque_decision_est_justifiee(): void
    {
        foreach (Signalement::STATUTS as $statut) {
            $this->assertGreaterThan(0, Signalement::where('statut', $statut)->count(), "Aucun signalement $statut");
        }

        $traites = Signalement::where('statut', '!=', Signalement::EN_ATTENTE)->count();
        $this->assertSame($traites, DecisionModeration::count());
    }

    public function test_la_synthese_du_faux_support_n_est_pas_vide(): void
    {
        $this->getJson('/api/reputation?type=TELEPHONE&valeur=079 555 01 01')
            ->assertOk()
            ->assertJsonPath('nombre_signalements_valides', 3)
            ->assertJsonPath('categories_principales.0.code', 'FAUX_SUPPORT');
    }

    public function test_la_file_du_moderateur_ne_contient_pas_son_propre_signalement(): void
    {
        $moderateur = User::where('email', 'moderateur@demo.ch')->firstOrFail();
        Sanctum::actingAs($moderateur);

        $file = $this->getJson('/api/moderation/signalements')->assertOk()->json('signalements');

        $this->assertNotEmpty($file);
        $this->assertNotContains('+41795550104', array_column(array_column($file, 'element'), 'valeur'));
    }

    public function test_on_peut_relancer_le_seeder_sans_creer_de_doublons(): void
    {
        $avant = Signalement::count();

        $this->seed(DemoSeeder::class);

        $this->assertSame($avant, Signalement::count());
    }
}
