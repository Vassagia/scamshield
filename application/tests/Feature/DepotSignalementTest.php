<?php

namespace Tests\Feature;

use App\Models\Element;
use App\Models\Signalement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Dépôt d'un signalement (F04, A04) : TA06, TA07, TA08, TA21.
 */
class DepotSignalementTest extends TestCase
{
    use RefreshDatabase;

    private User $utilisateur;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->utilisateur = User::factory()->create();
    }

    private function formulaire(array $modifications = []): array
    {
        return array_replace_recursive([
            'element' => ['type' => 'TELEPHONE', 'valeur' => '079 123 45 67'],
            'date_contact' => '2026-10-20',
            'canal' => 'APPEL',
            'categorie' => 'FAUX_SUPPORT',
            'identite_pretendue' => 'Support informatique',
            'nature_demande' => 'INSTALLATION_LOGICIEL',
            'description' => 'Appel me demandant d\'installer un logiciel de prise en main à distance.',
        ], $modifications);
    }

    private function deposer(array $donnees)
    {
        Sanctum::actingAs($this->utilisateur);

        return $this->postJson('/api/signalements', $donnees);
    }

    public function test_un_signalement_complet_est_cree_en_attente_avec_l_element_normalise(): void
    {
        $this->deposer($this->formulaire())
            ->assertCreated()
            ->assertJsonPath('statut', 'EN_ATTENTE')
            ->assertJsonPath('element.valeur', '+41791234567');

        $signalement = Signalement::firstOrFail();
        $this->assertTrue($signalement->declarant->is($this->utilisateur));
        $this->assertSame('+41791234567', $signalement->element->valeur_normalisee);
        $this->assertSame('FAUX_SUPPORT', $signalement->categorie->code);
    }

    public function test_le_depot_est_refuse_sans_compte(): void
    {
        $this->postJson('/api/signalements', $this->formulaire())->assertUnauthorized();
        $this->assertDatabaseCount('signalements', 0);
    }

    public function test_chaque_champ_obligatoire_manquant_est_refuse(): void
    {
        Sanctum::actingAs($this->utilisateur);

        foreach (['date_contact', 'canal', 'categorie', 'nature_demande', 'description'] as $champ) {
            $donnees = $this->formulaire();
            unset($donnees[$champ]);
            $this->postJson('/api/signalements', $donnees)->assertUnprocessable()->assertJsonValidationErrors($champ);
        }
        $this->postJson('/api/signalements', $this->formulaire(['element' => ['valeur' => '']]))
            ->assertUnprocessable()->assertJsonValidationErrors('element.valeur');

        $this->assertDatabaseCount('signalements', 0);
        $this->assertDatabaseCount('elements', 0);
    }

    public function test_l_identite_pretendue_est_facultative(): void
    {
        $donnees = $this->formulaire();
        unset($donnees['identite_pretendue']);

        $this->deposer($donnees)->assertCreated();
    }

    public function test_les_valeurs_hors_liste_et_les_formats_invalides_sont_refuses(): void
    {
        Sanctum::actingAs($this->utilisateur);

        $this->postJson('/api/signalements', $this->formulaire(['canal' => 'FAX']))->assertJsonValidationErrors('canal');
        $this->postJson('/api/signalements', $this->formulaire(['categorie' => 'INCONNUE']))->assertJsonValidationErrors('categorie');
        $this->postJson('/api/signalements', $this->formulaire(['nature_demande' => 'X']))->assertJsonValidationErrors('nature_demande');
        $this->postJson('/api/signalements', $this->formulaire(['date_contact' => '2099-01-01']))->assertJsonValidationErrors('date_contact');
        $this->postJson('/api/signalements', $this->formulaire(['element' => ['type' => 'URL', 'valeur' => 'site.ch/login']]))->assertJsonValidationErrors('element.valeur');
        $this->postJson('/api/signalements', $this->formulaire(['description' => str_repeat('a', 2001)]))->assertJsonValidationErrors('description');

        $this->assertDatabaseCount('signalements', 0);
    }

    public function test_le_statut_envoye_par_le_client_est_ignore(): void
    {
        $this->deposer($this->formulaire(['statut' => 'VALIDE']))->assertCreated()->assertJsonPath('statut', 'EN_ATTENTE');
        $this->assertSame('EN_ATTENTE', Signalement::firstOrFail()->statut);
    }

    public function test_le_meme_incident_est_refuse_avec_un_message_clair(): void
    {
        $this->deposer($this->formulaire())->assertCreated();

        $this->deposer($this->formulaire(['element' => ['valeur' => '+41 79 123 45 67']]))
            ->assertUnprocessable()
            ->assertJsonPath('errors.date_contact.0', 'Vous avez déjà signalé cet élément pour un contact à cette date.');
        $this->assertDatabaseCount('signalements', 1);
    }

    public function test_une_autre_date_ou_un_autre_utilisateur_sont_acceptes_et_reutilisent_l_element(): void
    {
        $this->deposer($this->formulaire())->assertCreated();
        $this->deposer($this->formulaire(['date_contact' => '2026-10-21']))->assertCreated();

        $this->utilisateur = User::factory()->create();
        $this->deposer($this->formulaire())->assertCreated();

        $this->assertDatabaseCount('signalements', 3);
        $this->assertDatabaseCount('elements', 1);
    }

    public function test_un_signalement_en_attente_ne_change_pas_la_synthese_publique(): void
    {
        $this->deposer($this->formulaire())->assertCreated();

        $this->getJson('/api/reputation?type=TELEPHONE&valeur=0791234567')
            ->assertOk()
            ->assertJsonPath('nombre_signalements_valides', 0);
    }

    public function test_un_depot_refuse_ne_laisse_pas_d_element_orphelin(): void
    {
        $this->deposer($this->formulaire())->assertCreated();
        $this->deposer($this->formulaire(['element' => ['type' => 'EMAIL', 'valeur' => 'x@exemple.ch'], 'canal' => 'FAX']))->assertUnprocessable();

        $this->assertSame(0, Element::where('type', 'EMAIL')->count());
    }
}
