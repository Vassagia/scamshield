<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Page publique de recherche (M01/M02).
 */
class PageRechercheTest extends TestCase
{
    public function test_la_page_d_accueil_affiche_le_formulaire_de_recherche(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('ScamShield.ch')
            ->assertSee('Vérifier un contact suspect')
            ->assertSee("api('/reputation?'", false);
    }

    public function test_la_page_ne_presente_jamais_un_element_comme_sur(): void
    {
        $page = $this->get('/')->getContent();

        $this->assertStringNotContainsStringIgnoringCase('est sûr', $page);
        $this->assertStringNotContainsStringIgnoringCase('aucun risque', $page);
    }
}