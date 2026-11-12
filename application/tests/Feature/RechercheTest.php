<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Element;
use App\Models\Signalement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Recherche et synthèse publique (F01, F02) : TA01, TA02, TA03.
 */
class RechercheTest extends TestCase
{
    use RefreshDatabase;

    private Element $element;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->element = Element::create(['type' => Element::TELEPHONE, 'valeur_normalisee' => '+41791234567']);
    }

    /** Crée un signalement avec le statut voulu (le statut n'est pas remplissable au dépôt). */
    private function signalement(string $statut, string $categorie, string $dateContact): Signalement
    {
        $signalement = new Signalement([
            'user_id' => User::factory()->create()->id,
            'element_id' => $this->element->id,
            'categorie_id' => Categorie::where('code', $categorie)->firstOrFail()->id,
            'date_contact' => $dateContact,
            'canal' => 'APPEL',
            'identite_pretendue' => 'Support Microsoft',
            'nature_demande' => 'INSTALLATION_LOGICIEL',
            'description' => 'Description privée qui ne doit jamais être publique.',
        ]);
        $signalement->statut = $statut;
        $signalement->save();

        return $signalement;
    }

    private function rechercher(string $type, string $valeur)
    {
        return $this->getJson('/api/reputation?'.http_build_query(['type' => $type, 'valeur' => $valeur]));
    }

    public function test_la_synthese_ne_compte_que_les_signalements_valides(): void
    {
        $this->signalement(Signalement::VALIDE, 'FAUX_SUPPORT', '2026-09-01');
        $this->signalement(Signalement::VALIDE, 'FAUX_SUPPORT', '2026-09-08');
        $this->signalement(Signalement::EN_ATTENTE, 'HAMECONNAGE', '2026-10-01');
        $this->signalement(Signalement::REJETE, 'HAMECONNAGE', '2026-10-02');

        $this->rechercher('TELEPHONE', '+41791234567')
            ->assertOk()
            ->assertJsonPath('nombre_signalements_valides', 2)
            ->assertJsonPath('dernier_signalement_valide', '2026-09-08')
            ->assertJsonPath('categories_principales.0.code', 'FAUX_SUPPORT')
            ->assertJsonCount(1, 'categories_principales')
            ->assertJsonPath('message', 'Cet élément fait l\'objet de signalements validés. Cette information ne constitue pas une preuve de fraude.');
    }

    public function test_la_recherche_retrouve_l_element_quelle_que_soit_son_ecriture(): void
    {
        $this->signalement(Signalement::VALIDE, 'FAUX_SUPPORT', '2026-09-01');

        foreach (['079 123 45 67', '0041 79 123 45 67', '+41 (79) 123-45-67'] as $ecriture) {
            $this->rechercher('TELEPHONE', $ecriture)
                ->assertOk()
                ->assertJsonPath('element.valeur', '+41791234567')
                ->assertJsonPath('nombre_signalements_valides', 1);
        }
    }

    public function test_les_categories_principales_sont_triees_et_limitees_a_trois(): void
    {
        foreach (['FAUX_SUPPORT', 'FAUX_SUPPORT', 'FAUX_SUPPORT', 'HAMECONNAGE', 'HAMECONNAGE', 'EXTORSION', 'AUTRE'] as $i => $code) {
            $this->signalement(Signalement::VALIDE, $code, '2026-09-'.str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT));
        }

        $categories = $this->rechercher('TELEPHONE', '+41791234567')->json('categories_principales');

        $this->assertSame(['FAUX_SUPPORT', 'HAMECONNAGE', 'AUTRE'], array_column($categories, 'code'));
        $this->assertSame([3, 2, 1], array_column($categories, 'nombre'));
    }

    public function test_un_element_sans_signalement_valide_donne_une_synthese_vide_avec_message_de_prudence(): void
    {
        $this->signalement(Signalement::EN_ATTENTE, 'FAUX_SUPPORT', '2026-09-01');

        $this->rechercher('TELEPHONE', '+41791234567')
            ->assertOk()
            ->assertJsonPath('nombre_signalements_valides', 0)
            ->assertJsonPath('categories_principales', [])
            ->assertJsonPath('dernier_signalement_valide', null)
            ->assertJsonPath('message', 'Aucun signalement validé connu. L\'absence de signalement ne signifie pas l\'absence de risque.');
    }

    public function test_un_element_inconnu_donne_une_synthese_vide_sans_rien_creer(): void
    {
        $this->rechercher('EMAIL', 'Inconnu@Exemple.CH')
            ->assertOk()
            ->assertJsonPath('element.valeur', 'inconnu@exemple.ch')
            ->assertJsonPath('nombre_signalements_valides', 0);

        $this->assertDatabaseCount('elements', 1);
    }

    public function test_la_reponse_publique_ne_contient_aucune_donnee_privee(): void
    {
        $signalement = $this->signalement(Signalement::VALIDE, 'FAUX_SUPPORT', '2026-09-01');

        $reponse = $this->rechercher('TELEPHONE', '+41791234567')->assertOk();

        $reponse->assertJsonMissingPath('signalements')
            ->assertDontSee('Description privée')
            ->assertDontSee('Support Microsoft')
            ->assertDontSee($signalement->declarant->email);
        $this->assertSame(
            ['element', 'nombre_signalements_valides', 'categories_principales', 'dernier_signalement_valide', 'message', 'domaine'],
            array_keys($reponse->json()),
        );
    }

    public function test_la_recherche_est_accessible_sans_compte(): void
    {
        $this->rechercher('DOMAINE', 'exemple.ch')->assertOk();
    }

    public function test_une_saisie_invalide_est_refusee(): void
    {
        $this->rechercher('FAX', '0123')->assertUnprocessable()->assertJsonValidationErrors('type');
        $this->rechercher('URL', 'site.ch/login')->assertUnprocessable()->assertJsonValidationErrors('valeur');
        $this->rechercher('EMAIL', 'pas-une-adresse')->assertUnprocessable()->assertJsonValidationErrors('valeur');
        $this->rechercher('TELEPHONE', 'abc')->assertUnprocessable()->assertJsonValidationErrors('valeur');
        $this->getJson('/api/reputation?type=EMAIL')->assertUnprocessable()->assertJsonValidationErrors('valeur');
    }
}
