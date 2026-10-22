<?php

namespace Tests\Unit;

use App\Models\Element;
use App\Services\NormaliseurElement;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests des règles de normalisation.
 * Chaque cas compare la sortie réelle de la classe à une valeur attendue
 * précise : si une règle est modifiée ou cassée, le test échoue.
 */
class NormaliseurElementTest extends TestCase
{
    private NormaliseurElement $normaliseur;

    protected function setUp(): void
    {
        parent::setUp();
        $this->normaliseur = new NormaliseurElement;
    }

    public static function telephones(): array
    {
        return [
            'suisse avec espaces' => ['079 123 45 67', '+41791234567'],
            'suisse avec points' => ['079.123.45.67', '+41791234567'],
            'suisse avec tirets et parenthèses' => ['(079) 123-45-67', '+41791234567'],
            'préfixe 0041' => ['0041 79 123 45 67', '+41791234567'],
            'déjà international' => ['+41 79 123 45 67', '+41791234567'],
            'international étranger' => ['+33 6 12 34 56 78', '+33612345678'],
            'étranger saisi avec 00' => ['0033 6 12 34 56 78', '+33612345678'],
        ];
    }

    #[DataProvider('telephones')]
    public function test_normalise_les_telephones(string $saisie, string $attendu): void
    {
        $this->assertSame($attendu, $this->normaliseur->normaliser(Element::TELEPHONE, $saisie));
    }

    public static function emails(): array
    {
        return [
            'majuscules et espaces' => ['  Info@Banque.CH ', 'info@banque.ch'],
            'déjà normalisé' => ['alerte@exemple.ch', 'alerte@exemple.ch'],
        ];
    }

    #[DataProvider('emails')]
    public function test_normalise_les_emails(string $saisie, string $attendu): void
    {
        $this->assertSame($attendu, $this->normaliseur->normaliser(Element::EMAIL, $saisie));
    }

    public static function domaines(): array
    {
        return [
            'www et majuscules' => ['WWW.Banque-Securite.ch', 'banque-securite.ch'],
            'point final' => ['banque-securite.ch.', 'banque-securite.ch'],
            'espaces' => ['  exemple.ch  ', 'exemple.ch'],
            'sous-domaine conservé' => ['login.exemple.ch', 'login.exemple.ch'],
        ];
    }

    #[DataProvider('domaines')]
    public function test_normalise_les_domaines(string $saisie, string $attendu): void
    {
        $this->assertSame($attendu, $this->normaliseur->normaliser(Element::DOMAINE, $saisie));
    }

    public static function urls(): array
    {
        return [
            'protocole et hôte en minuscules, chemin conservé' => ['HTTPS://Site.ch/Login/', 'https://site.ch/Login'],
            'ancre retirée' => ['https://site.ch/page#section', 'https://site.ch/page'],
            'barre finale de la racine retirée' => ['https://site.ch/', 'https://site.ch'],
            'paramètres conservés tels quels' => ['https://Site.ch/a?Id=AB12', 'https://site.ch/a?Id=AB12'],
            'port conservé' => ['http://site.ch:8080/x', 'http://site.ch:8080/x'],
        ];
    }

    #[DataProvider('urls')]
    public function test_normalise_les_urls(string $saisie, string $attendu): void
    {
        $this->assertSame($attendu, $this->normaliseur->normaliser(Element::URL, $saisie));
    }

    public function test_deux_ecritures_du_meme_numero_donnent_la_meme_valeur(): void
    {
        $a = $this->normaliseur->normaliser(Element::TELEPHONE, '079 123 45 67');
        $b = $this->normaliseur->normaliser(Element::TELEPHONE, '+41791234567');

        $this->assertSame($a, $b);
    }

    public function test_la_casse_du_chemin_d_une_url_est_distinguee(): void
    {
        $a = $this->normaliseur->normaliser(Element::URL, 'https://site.ch/Login');
        $b = $this->normaliseur->normaliser(Element::URL, 'https://site.ch/login');

        $this->assertNotSame($a, $b);
    }

    public static function urlsRefusees(): array
    {
        return [
            'sans protocole' => ['site.ch/login'],
            'protocole non web' => ['ftp://site.ch/fichier'],
        ];
    }

    #[DataProvider('urlsRefusees')]
    public function test_une_url_sans_protocole_web_est_refusee(string $saisie): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->normaliseur->normaliser(Element::URL, $saisie);
    }

    public static function formatsValides(): array
    {
        return [
            'téléphone' => [Element::TELEPHONE, '+41791234567'],
            'e-mail' => [Element::EMAIL, 'info@banque.ch'],
            'domaine' => [Element::DOMAINE, 'banque-securite.ch'],
            'sous-domaine' => [Element::DOMAINE, 'login.banque-securite.ch'],
            'URL' => [Element::URL, 'https://site.ch/Login?id=1'],
        ];
    }

    #[DataProvider('formatsValides')]
    public function test_un_format_valide_est_accepte(string $type, string $valeur): void
    {
        $this->assertNull($this->normaliseur->erreurDeFormat($type, $valeur));
    }

    public static function formatsInvalides(): array
    {
        return [
            'téléphone avec lettres' => [Element::TELEPHONE, 'abc'],
            'téléphone trop court' => [Element::TELEPHONE, '+4112'],
            'e-mail sans arobase' => [Element::EMAIL, 'info.banque.ch'],
            'domaine sans extension' => [Element::DOMAINE, 'banque'],
            'domaine avec espace' => [Element::DOMAINE, 'ma banque.ch'],
            'domaine commençant par un tiret' => [Element::DOMAINE, '-banque.ch'],
            'valeur vide' => [Element::EMAIL, ''],
            'valeur trop longue' => [Element::URL, 'https://site.ch/'.str_repeat('a', 500)],
        ];
    }

    #[DataProvider('formatsInvalides')]
    public function test_un_format_invalide_est_signale(string $type, string $valeur): void
    {
        $this->assertNotNull($this->normaliseur->erreurDeFormat($type, $valeur));
    }

    public function test_un_type_inconnu_est_refuse(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->normaliseur->normaliser('FAX', '012 345 67 89');
    }
}
