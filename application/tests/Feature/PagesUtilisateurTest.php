<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pages web de l'utilisateur : connexion, dépôt et suivi (M03 à M05).
 * Le contenu dynamique vient de l'API ; ici on vérifie que les pages s'affichent
 * et reçoivent les listes dont elles ont besoin.
 */
class PagesUtilisateurTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_la_page_de_connexion_propose_de_se_connecter_et_de_creer_un_compte(): void
    {
        $this->get('/connexion')->assertOk()->assertSee('Se connecter')->assertSee('Créer mon compte');
    }

    public function test_le_formulaire_de_signalement_liste_les_categories_les_canaux_et_les_natures(): void
    {
        $this->get('/signaler')
            ->assertOk()
            ->assertSee('Faux support technique')
            ->assertSee('value="FAUSSE_AUTORITE"', false)
            ->assertSee('value="SITE_WEB"', false)
            ->assertSee('value="INSTALLATION_LOGICIEL"', false)
            ->assertSee('Envoyer le signalement');
    }

    public function test_la_page_du_suivi_recoit_les_libelles_des_categories(): void
    {
        $this->get('/mes-signalements')->assertOk()->assertSee('Mes signalements')->assertSee('"FAUX_COLIS":', false);
    }

    public function test_le_menu_est_present_sur_toutes_les_pages(): void
    {
        foreach (['/', '/connexion', '/signaler', '/mes-signalements'] as $page) {
            $this->get($page)->assertOk()->assertSee('href="/signaler"', false);
        }
    }

    public function test_la_page_signaler_reste_visible_avec_un_bandeau_pour_les_visiteurs(): void
    {
        $this->get('/signaler')
            ->assertOk()
            ->assertSee('Pour envoyer un signalement, il faut un compte.')
            ->assertSee('href="/connexion?suite=/signaler"', false)
            ->assertSee('id="champs"', false);
    }

    public function test_les_espaces_personnels_renvoient_vers_la_connexion_avant_de_s_afficher(): void
    {
        foreach (['/mes-signalements', '/moderation', '/moderation/3'] as $page) {
            $this->get($page)->assertOk()->assertSee("location.replace('/connexion?suite='", false);
        }
    }
}
