<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Page « J'ai été victime », conseils après une recherche et ressources locales.
 */
class PageAideTest extends TestCase
{
    public function test_la_page_d_aide_donne_les_etapes_et_les_adresses_officielles(): void
    {
        $this->get('/aide')
            ->assertOk()
            ->assertSee('J\'ai été victime d\'une arnaque')
            ->assertSee('href="tel:117"', false)
            ->assertSee('https://www.jura.ch/police', false)
            ->assertSee('https://www.report.ncsc.admin.ch/', false)
            ->assertSee('https://antiphishing.ch/', false);
    }

    public function test_l_aide_est_accessible_depuis_le_menu_de_toutes_les_pages(): void
    {
        foreach (['/', '/aide', '/signaler', '/connexion'] as $page) {
            $this->get($page)->assertOk()->assertSee('href="/aide"', false);
        }
    }

    public function test_la_recherche_propose_que_faire_maintenant(): void
    {
        $this->get('/')->assertOk()->assertSee('Que faire maintenant ?')->assertSee('const CONSEILS', false);
    }

    public function test_la_police_et_le_filigrane_viennent_du_projet_et_pas_d_internet(): void
    {
        $page = $this->get('/')->assertOk();

        $page->assertSee('/fonts/atkinson-hyperlegible-400-normal.woff2', false)
            ->assertSee('/images/filigrane-bouclier.svg', false)
            ->assertDontSee('fonts.googleapis.com', false);

        $this->assertFileExists(public_path('fonts/atkinson-hyperlegible-700-normal.woff2'));
        $this->assertFileExists(public_path('fonts/OFL.txt'));
        $this->assertFileExists(public_path('images/filigrane-bouclier.svg'));
    }
}