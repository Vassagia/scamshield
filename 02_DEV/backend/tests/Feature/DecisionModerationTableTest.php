<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\DecisionModeration;
use App\Models\Element;
use App\Models\Signalement;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

/**
 * Règles de la table decisions_moderation, vérifiées dans MySQL (DEC-056, DEC-057).
 * La règle « pas d'auto-examen » (DEC-058) sera testée avec le service de modération.
 */
class DecisionModerationTableTest extends TestCase
{
    use RefreshDatabase;

    private Signalement $signalement;

    private User $moderateur;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $declarant = User::factory()->create();
        $this->moderateur = User::factory()->create();
        $element = Element::create(['type' => Element::EMAIL, 'valeur_normalisee' => 'alerte@faux-site.ch']);

        $this->signalement = Signalement::create([
            'user_id' => $declarant->id,
            'element_id' => $element->id,
            'categorie_id' => Categorie::where('code', 'HAMECONNAGE')->firstOrFail()->id,
            'date_contact' => '2026-09-30',
            'canal' => 'EMAIL',
            'nature_demande' => 'IDENTIFIANTS',
            'description' => 'Faux message de banque demandant de confirmer ses identifiants.',
        ]);
    }

    private function decider(array $modifications = []): DecisionModeration
    {
        return DecisionModeration::create(array_merge([
            'signalement_id' => $this->signalement->id,
            'moderateur_id' => $this->moderateur->id,
            'ancien_statut' => 'EN_ATTENTE',
            'nouveau_statut' => 'VALIDE',
            'justification' => 'Message cohérent, comportement suspect caractérisé.',
        ], $modifications));
    }

    public function test_une_decision_est_enregistree_avec_sa_date(): void
    {
        $decision = $this->decider()->fresh();

        $this->assertNotNull($decision->created_at);
        $this->assertSame(1, $this->signalement->decisions()->count());
        $this->assertTrue($decision->moderateur->is($this->moderateur));
    }

    public function test_une_decision_ne_peut_pas_etre_modifiee(): void
    {
        $decision = $this->decider();

        $this->expectException(LogicException::class);
        $decision->update(['justification' => 'Justification réécrite.']);
    }

    public function test_une_decision_ne_peut_pas_etre_supprimee(): void
    {
        $decision = $this->decider();

        $this->expectException(LogicException::class);
        $decision->delete();
    }

    public function test_une_correction_ajoute_une_nouvelle_decision(): void
    {
        $this->decider();
        $this->decider(['ancien_statut' => 'VALIDE', 'nouveau_statut' => 'REJETE', 'justification' => 'Erreur corrigée.']);

        $this->assertSame(2, $this->signalement->decisions()->count());
    }

    public function test_la_justification_est_obligatoire(): void
    {
        $this->expectException(QueryException::class);
        $this->expectExceptionMessage("'justification'");
        DecisionModeration::create([
            'signalement_id' => $this->signalement->id,
            'moderateur_id' => $this->moderateur->id,
            'ancien_statut' => 'EN_ATTENTE',
            'nouveau_statut' => 'VALIDE',
        ]);
    }

    public function test_un_signalement_modere_ne_peut_pas_etre_supprime(): void
    {
        $this->decider();

        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('decisions_moderation_signalement_id_foreign');
        $this->signalement->delete();
    }

    public function test_un_moderateur_ayant_decide_ne_peut_pas_etre_supprime(): void
    {
        $this->decider();

        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('decisions_moderation_moderateur_id_foreign');
        $this->moderateur->delete();
    }
}
