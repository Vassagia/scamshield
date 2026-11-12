<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * API externe RDAP : date de création du domaine dans la recherche publique.
 * Les réponses de RDAP sont simulées ; aucun test n'appelle le vrai service.
 */
class RdapTest extends TestCase
{
    use RefreshDatabase;

    private function reponseRdap(string $dateEnregistrement): array
    {
        return ['events' => [
            ['eventAction' => 'last changed', 'eventDate' => '2026-11-01T10:00:00Z'],
            ['eventAction' => 'registration', 'eventDate' => $dateEnregistrement],
        ]];
    }

    private function rechercher(string $type, string $valeur)
    {
        return $this->getJson('/api/reputation?'.http_build_query(['type' => $type, 'valeur' => $valeur]));
    }

    public function test_la_recherche_d_un_domaine_donne_sa_date_de_creation(): void
    {
        $this->travelTo('2026-11-12');
        Http::fake(['rdap.org/domain/arnaque-exemple.info' => Http::response($this->reponseRdap('2026-11-02T08:30:00Z'))]);

        $this->rechercher('DOMAINE', 'www.arnaque-exemple.info')
            ->assertOk()
            ->assertJsonPath('domaine.nom', 'arnaque-exemple.info')
            ->assertJsonPath('domaine.date_creation', '2026-11-02')
            ->assertJsonPath('domaine.age_jours', 10)
            ->assertJsonPath('domaine.source', 'RDAP');
    }

    public function test_pour_une_url_et_un_e_mail_on_interroge_le_domaine_enregistre(): void
    {
        Http::fake(['rdap.org/*' => Http::response($this->reponseRdap('2020-01-15T00:00:00Z'))]);

        $this->rechercher('URL', 'https://login.banque-exemple.info/connexion')->assertJsonPath('domaine.nom', 'banque-exemple.info');
        $this->rechercher('EMAIL', 'securite@service.banque-exemple.info')->assertJsonPath('domaine.nom', 'banque-exemple.info');

        Http::assertSent(fn ($requete) => str_ends_with($requete->url(), '/domain/banque-exemple.info'));
    }

    public function test_un_telephone_n_a_pas_de_domaine_et_rdap_n_est_pas_appele(): void
    {
        Http::fake();

        $this->rechercher('TELEPHONE', '079 123 45 67')->assertOk()->assertJsonPath('domaine', null);

        Http::assertNothingSent();
    }

    public function test_un_registre_sans_date_ou_un_domaine_inconnu_n_empechent_pas_la_recherche(): void
    {
        Http::fake([
            'rdap.org/domain/exemple.ch' => Http::response(['events' => []]),
            'rdap.org/domain/inconnu.info' => Http::response(null, 404),
        ]);

        $this->rechercher('DOMAINE', 'exemple.ch')->assertOk()
            ->assertJsonPath('domaine.nom', 'exemple.ch')
            ->assertJsonPath('domaine.date_creation', null);
        $this->rechercher('DOMAINE', 'inconnu.info')->assertOk()->assertJsonPath('domaine.date_creation', null);
    }

    public function test_si_rdap_est_injoignable_la_recherche_fonctionne_quand_meme(): void
    {
        Http::fake(fn () => throw new \Illuminate\Http\Client\ConnectionException('Délai dépassé'));

        $this->rechercher('DOMAINE', 'exemple.info')
            ->assertOk()
            ->assertJsonPath('nombre_signalements_valides', 0)
            ->assertJsonPath('domaine.date_creation', null);
    }

    public function test_la_reponse_est_gardee_en_cache_pour_ne_pas_interroger_rdap_a_chaque_recherche(): void
    {
        Http::fake(['rdap.org/*' => Http::response($this->reponseRdap('2024-05-01T00:00:00Z'))]);

        $this->rechercher('DOMAINE', 'exemple.info');
        $this->rechercher('DOMAINE', 'www.exemple.info');
        $this->rechercher('URL', 'https://exemple.info/page');

        Http::assertSentCount(1);
    }

    public function test_l_absence_de_date_est_aussi_gardee_en_cache(): void
    {
        Http::fake(['rdap.org/*' => Http::response(['events' => []])]);

        $this->rechercher('DOMAINE', 'exemple.ch');
        $this->rechercher('DOMAINE', 'exemple.ch');

        Http::assertSentCount(1);
    }
}
