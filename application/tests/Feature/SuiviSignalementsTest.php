<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Element;
use App\Models\Role;
use App\Models\Signalement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Suivi de ses signalements (F05, A05, A06) : TA09, TA10, TA11.
 */
class SuiviSignalementsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function signalementDe(User $utilisateur, string $valeur, string $date = '2026-10-20'): Signalement
    {
        $element = Element::firstOrCreate(['type' => Element::EMAIL, 'valeur_normalisee' => $valeur]);

        return Signalement::create([
            'user_id' => $utilisateur->id,
            'element_id' => $element->id,
            'categorie_id' => Categorie::where('code', 'HAMECONNAGE')->value('id'),
            'date_contact' => $date,
            'canal' => 'EMAIL',
            'nature_demande' => 'IDENTIFIANTS',
            'description' => 'Description de '.$utilisateur->email,
        ]);
    }

    public function test_la_liste_ne_contient_que_mes_signalements(): void
    {
        $moi = User::factory()->create();
        $autre = User::factory()->create();
        $this->signalementDe($moi, 'a@faux.ch');
        $this->signalementDe($moi, 'b@faux.ch');
        $this->signalementDe($autre, 'c@faux.ch');

        Sanctum::actingAs($moi);
        $reponse = $this->getJson('/api/mes-signalements')->assertOk()->assertJsonCount(2, 'signalements');

        $this->assertEqualsCanonicalizing(['a@faux.ch', 'b@faux.ch'], array_column(array_column($reponse->json('signalements'), 'element'), 'valeur'));
        $reponse->assertDontSee('c@faux.ch');
    }

    public function test_une_liste_vide_est_renvoyee_si_je_n_ai_rien_signale(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/mes-signalements')->assertOk()->assertJsonCount(0, 'signalements');
    }

    public function test_le_detail_de_mon_signalement_contient_tout_le_formulaire_et_le_statut(): void
    {
        $moi = User::factory()->create();
        $s = $this->signalementDe($moi, 'a@faux.ch');

        Sanctum::actingAs($moi);
        $this->getJson("/api/mes-signalements/{$s->id}")
            ->assertOk()
            ->assertJsonPath('element.valeur', 'a@faux.ch')
            ->assertJsonPath('categorie.code', 'HAMECONNAGE')
            ->assertJsonPath('description', 'Description de '.$moi->email)
            ->assertJsonPath('statut', 'EN_ATTENTE');
    }

    public function test_un_moderateur_suit_ses_propres_signalements_comme_tout_le_monde(): void
    {
        $moderateur = User::factory()->create();
        $moderateur->roles()->attach(Role::where('code', Role::MODERATEUR)->first());
        $s = $this->signalementDe($moderateur, 'a@faux.ch');

        Sanctum::actingAs($moderateur);
        $this->getJson("/api/mes-signalements/{$s->id}")->assertOk();
    }

    public function test_le_signalement_d_un_autre_compte_renvoie_404_sans_aucune_donnee(): void
    {
        $autre = User::factory()->create();
        $s = $this->signalementDe($autre, 'secret@faux.ch');

        Sanctum::actingAs(User::factory()->create());
        $this->getJson("/api/mes-signalements/{$s->id}")
            ->assertNotFound()
            ->assertDontSee('secret@faux.ch')
            ->assertDontSee('Description de');
    }

    public function test_le_suivi_exige_d_etre_connecte(): void
    {
        $this->getJson('/api/mes-signalements')->assertUnauthorized();
        $this->getJson('/api/mes-signalements/1')->assertUnauthorized();
    }
}
