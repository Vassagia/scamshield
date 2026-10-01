<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Element;
use App\Models\Signalement;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Règles de la table signalements, vérifiées dans MySQL (DEC-053 à DEC-055).
 */
class SignalementTableTest extends TestCase
{
    use RefreshDatabase;

    private User $declarant;

    private Element $element;

    private Categorie $categorie;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->declarant = User::factory()->create();
        $this->element = Element::create(['type' => Element::TELEPHONE, 'valeur_normalisee' => '+41791234567']);
        $this->categorie = Categorie::where('code', 'FAUX_SUPPORT')->firstOrFail();
    }

    private function deposer(array $modifications = []): Signalement
    {
        return Signalement::create(array_merge([
            'user_id' => $this->declarant->id,
            'element_id' => $this->element->id,
            'categorie_id' => $this->categorie->id,
            'date_contact' => '2026-09-30',
            'canal' => 'APPEL',
            'nature_demande' => 'INSTALLATION_LOGICIEL',
            'description' => 'Appel d\'un faux technicien demandant d\'installer un logiciel.',
        ], $modifications));
    }

    public function test_un_signalement_est_cree_en_attente(): void
    {
        $signalement = $this->deposer();

        $this->assertSame(Signalement::EN_ATTENTE, $signalement->fresh()->statut);
    }

    public function test_le_statut_ne_peut_pas_etre_impose_au_depot(): void
    {
        $signalement = $this->deposer(['statut' => Signalement::VALIDE]);

        $this->assertSame(Signalement::EN_ATTENTE, $signalement->fresh()->statut);
    }

    public function test_le_meme_incident_est_refuse_par_la_base(): void
    {
        $this->deposer();

        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('signalements_meme_incident_unique');
        $this->deposer(['description' => 'Même appel, autre description.']);
    }

    public function test_une_autre_date_de_contact_est_un_autre_incident(): void
    {
        $this->deposer();
        $this->deposer(['date_contact' => '2026-09-29']);

        $this->assertSame(2, $this->element->signalements()->count());
    }

    public function test_un_autre_utilisateur_peut_signaler_le_meme_element(): void
    {
        $this->deposer();
        $this->deposer(['user_id' => User::factory()->create()->id]);

        $this->assertSame(2, $this->element->signalements()->count());
    }

    public function test_un_element_signale_ne_peut_pas_etre_supprime(): void
    {
        $this->deposer();

        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('signalements_element_id_foreign');
        $this->element->delete();
    }

    public function test_un_declarant_ne_peut_pas_etre_supprime(): void
    {
        $this->deposer();

        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('signalements_user_id_foreign');
        $this->declarant->delete();
    }

    public function test_une_categorie_utilisee_ne_peut_pas_etre_supprimee(): void
    {
        $this->deposer();

        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('signalements_categorie_id_foreign');
        $this->categorie->delete();
    }

    public function test_un_canal_inconnu_est_refuse_par_la_base(): void
    {
        $this->expectException(QueryException::class);
        $this->expectExceptionMessage("column 'canal'");
        $this->deposer(['canal' => 'FAX']);
    }
}
