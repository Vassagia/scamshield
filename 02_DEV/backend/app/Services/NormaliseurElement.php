<?php

namespace App\Services;

use App\Models\Element;
use InvalidArgumentException;

/**
 * Normalise la valeur d'un élément selon son type (DEC-045).
 *
 * Cette classe transforme uniquement : elle ne juge pas si la valeur
 * est valide (format d'e-mail, numéro plausible…). Ce contrôle relève
 * de la validation du formulaire.
 */
class NormaliseurElement
{
    public function normaliser(string $type, string $valeur): string
    {
        return match ($type) {
            Element::TELEPHONE => $this->telephone($valeur),
            Element::EMAIL => $this->email($valeur),
            Element::DOMAINE => $this->domaine($valeur),
            Element::URL => $this->url($valeur),
            default => throw new InvalidArgumentException("Type d'élément inconnu : {$type}"),
        };
    }

    /**
     * Format international : séparateurs retirés ; tout « 00 » initial
     * devient « + » (DEC-048) ; numéro suisse commençant par 0 → +41.
     */
    private function telephone(string $valeur): string
    {
        $numero = preg_replace('/[\s.\-()]/u', '', $valeur);

        if (str_starts_with($numero, '00')) {
            return '+'.substr($numero, 2);
        }

        if (str_starts_with($numero, '0')) {
            return '+41'.substr($numero, 1);
        }

        return $numero;
    }

    /**
     * Espaces de début et de fin retirés, tout en minuscules.
     */
    private function email(string $valeur): string
    {
        return mb_strtolower(trim($valeur));
    }

    /**
     * Minuscules, sans « www. » initial ni point final.
     */
    private function domaine(string $valeur): string
    {
        $domaine = mb_strtolower(trim($valeur));

        if (str_starts_with($domaine, 'www.')) {
            $domaine = substr($domaine, 4);
        }

        return rtrim($domaine, '.');
    }

    /**
     * Protocole et hôte en minuscules, sans ancre ni « / » final ;
     * chemin et paramètres conservés tels quels.
     * Une URL sans protocole http ou https est refusée (DEC-049).
     */
    private function url(string $valeur): string
    {
        $url = trim($valeur);
        $parties = parse_url($url);

        if ($parties === false
            || ! isset($parties['scheme'], $parties['host'])
            || ! in_array(strtolower($parties['scheme']), ['http', 'https'], true)) {
            throw new InvalidArgumentException("L'URL doit commencer par http:// ou https://");
        }

        $resultat = strtolower($parties['scheme']).'://';

        if (isset($parties['user'])) {
            $resultat .= $parties['user'];
            $resultat .= isset($parties['pass']) ? ':'.$parties['pass'] : '';
            $resultat .= '@';
        }

        $resultat .= mb_strtolower($parties['host']);
        $resultat .= isset($parties['port']) ? ':'.$parties['port'] : '';
        $resultat .= rtrim($parties['path'] ?? '', '/');
        $resultat .= isset($parties['query']) ? '?'.$parties['query'] : '';

        return $resultat;
    }
}
