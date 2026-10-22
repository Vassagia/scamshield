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
 * Modération (F06, A07–A09) : TA12 à TA17, TA20.
 */
class ModerationTest extends TestCase
{
    use RefreshDatabase;

    private User $moderateur;

    private User $declarant;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->moderateur = $this->compteAvecRoles([Role::MODERATEUR]);
        $this->declarant = User::factory()->create();
    }

    private function compteAvecRoles(array $codes): User
    {
        $u = User::factory()->create();
        $u->roles()->attach(Role::whereIn('code', $codes)->pluck('id'));

        return $u;
    }

    private function signalementDe(User $u, string $valeur = '+41791234567', string $statut = Signalement::EN_ATTENTE): Signalement
    {
        $s = new Signalement([
            'user_id' => $u->id,
            'element_id' => Element::firstOrCreate(['type' => Element::TELEPHONE, 'valeur_normalisee' => $valeur])->id,
            'categorie_id' => Categorie::where('code', 'FAUX_SUPPORT')->value('id'),
            'date_contact' => '2026-10-20',
            'canal' => 'APPEL',
            'nature_demande' => 'INSTALLATION_LOGICIEL',
            'description' => 'Faux technicien.',
        ]);
        $s->statut = $statut;
        $s->save();

        return $s;
    }

    private function decider(User $qui, Signalement $s, array $donnees)
    {
        Sanctum::actingAs($qui);

        return $this->postJson("/api/moderation/signalements/{$s->id}/decisions", $donnees);
    }

    public function test_la_file_ne_contient_que_les_signalements_en_attente_des_autres(): void
    {
        $attente = $this->signalementDe($this->declarant, '+41791111111');
        $this->signalementDe($this->declarant, '+41792222222', Signalement::VALIDE);
        $this->signalementDe($this->moderateur, '+41793333333');

        Sanctum::actingAs($this->moderateur);
        $this->getJson('/api/moderation/signalements')
            ->assertOk()
            ->assertJsonCount(1, 'signalements')
            ->assertJsonPath('signalements.0.id', $attente->id);
    }

    public function test_valider_enregistre_la_decision_et_fait_compter_le_signalement_dans_la_synthese(): void
    {
        $s = $this->signalementDe($this->declarant);

        $this->decider($this->moderateur, $s, ['nouveau_statut' => 'VALIDE', 'justification' => 'Récit cohérent, comportement suspect.'])
            ->assertCreated()
            ->assertJsonPath('ancien_statut', 'EN_ATTENTE')
            ->assertJsonPath('nouveau_statut', 'VALIDE')
            ->assertJsonPath('moderateur_id', $this->moderateur->id);

        $this->assertSame('VALIDE', $s->fresh()->statut);
        $this->getJson('/api/reputation?type=TELEPHONE&valeur=0791234567')->assertJsonPath('nombre_signalements_valides', 1);
    }

    public function test_rejeter_le_signalement_le_laisse_hors_de_la_synthese_mais_visible_dans_le_suivi(): void
    {
        $s = $this->signalementDe($this->declarant);

        $this->decider($this->moderateur, $s, ['nouveau_statut' => 'REJETE', 'justification' => 'Incohérent.'])->assertCreated();

        $this->getJson('/api/reputation?type=TELEPHONE&valeur=0791234567')->assertJsonPath('nombre_signalements_valides', 0);
        Sanctum::actingAs($this->declarant);
        $this->getJson("/api/mes-signalements/{$s->id}")->assertJsonPath('statut', 'REJETE');
    }

    public function test_un_moderateur_ne_peut_ni_examiner_ni_decider_sur_son_propre_signalement(): void
    {
        $s = $this->signalementDe($this->moderateur);

        Sanctum::actingAs($this->moderateur);
        $this->getJson("/api/moderation/signalements/{$s->id}")->assertForbidden();
        $this->decider($this->moderateur, $s, ['nouveau_statut' => 'VALIDE', 'justification' => 'Auto-validation.'])->assertForbidden();

        $this->assertSame('EN_ATTENTE', $s->fresh()->statut);
        $this->assertDatabaseCount('decisions_moderation', 0);
        $this->getJson("/api/mes-signalements/{$s->id}")->assertOk();
    }

    public function test_sans_le_role_de_moderateur_l_acces_est_refuse_meme_pour_un_administrateur(): void
    {
        $s = $this->signalementDe($this->declarant);

        foreach ([User::factory()->create(), $this->compteAvecRoles([Role::ADMINISTRATEUR])] as $compte) {
            Sanctum::actingAs($compte);
            $this->getJson('/api/moderation/signalements')->assertForbidden();
            $this->getJson("/api/moderation/signalements/{$s->id}")->assertForbidden();
            $this->decider($compte, $s, ['nouveau_statut' => 'VALIDE', 'justification' => 'x'])->assertForbidden();
        }

        $this->assertDatabaseCount('decisions_moderation', 0);
    }

    public function test_un_administrateur_qui_est_aussi_moderateur_peut_moderer(): void
    {
        $s = $this->signalementDe($this->declarant);
        $cumul = $this->compteAvecRoles([Role::ADMINISTRATEUR, Role::MODERATEUR]);

        $this->decider($cumul, $s, ['nouveau_statut' => 'VALIDE', 'justification' => 'Conforme.'])->assertCreated();
    }

    public function test_la_justification_est_obligatoire_et_le_statut_reste_inchange(): void
    {
        $s = $this->signalementDe($this->declarant);

        $this->decider($this->moderateur, $s, ['nouveau_statut' => 'VALIDE'])
            ->assertUnprocessable()->assertJsonValidationErrors('justification');
        $this->decider($this->moderateur, $s, ['nouveau_statut' => 'EN_ATTENTE', 'justification' => 'x'])
            ->assertUnprocessable()->assertJsonValidationErrors('nouveau_statut');

        $this->assertSame('EN_ATTENTE', $s->fresh()->statut);
        $this->assertDatabaseCount('decisions_moderation', 0);
    }

    public function test_une_correction_ajoute_une_nouvelle_decision_et_l_examen_montre_l_historique(): void
    {
        $s = $this->signalementDe($this->declarant);
        $this->decider($this->moderateur, $s, ['nouveau_statut' => 'VALIDE', 'justification' => 'Premier avis.'])->assertCreated();
        $this->decider($this->moderateur, $s, ['nouveau_statut' => 'VALIDE', 'justification' => 'Encore.'])->assertUnprocessable();
        $this->decider($this->moderateur, $s, ['nouveau_statut' => 'REJETE', 'justification' => 'Erreur corrigée.'])->assertCreated();

        $this->getJson("/api/moderation/signalements/{$s->id}")
            ->assertOk()
            ->assertJsonPath('statut', 'REJETE')
            ->assertJsonCount(2, 'decisions')
            ->assertJsonPath('decisions.1.ancien_statut', 'VALIDE');
    }

    public function test_un_signalement_inconnu_renvoie_404(): void
    {
        Sanctum::actingAs($this->moderateur);
        $this->getJson('/api/moderation/signalements/9999')->assertNotFound();
    }

    public function test_la_moderation_exige_d_etre_connecte(): void
    {
        $this->getJson('/api/moderation/signalements')->assertUnauthorized();
    }
}
