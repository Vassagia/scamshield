<?php

namespace App\Services;

use App\Models\Element;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

/**
 * Normalise la valeur d'un élément selon son type, puis contrôle son format.
 *
 * - normaliser() transforme la valeur en sa forme unique ;
 * - erreurDeFormat() vérifie qu'elle ressemble bien à un numéro, un e-mail,
 *   un domaine ou une URL ;
 * - normaliserSaisie() enchaîne les deux pour une saisie de l'API.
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
     * Normalise puis contrôle une saisie ; en cas de problème, lève une erreur
     * de validation rattachée au champ indiqué (réponse 422 dans l'API).
     */
    public function normaliserSaisie(string $type, string $valeur, string $champ): string
    {
        try {
            $normalisee = $this->normaliser($type, $valeur);
        } catch (InvalidArgumentException $e) {
            throw ValidationException::withMessages([$champ => $e->getMessage()]);
        }

        $erreur = $this->erreurDeFormat($type, $normalisee);
        if ($erreur !== null) {
            throw ValidationException::withMessages([$champ => $erreur]);
        }

        return $normalisee;
    }

    /**
     * Contrôle le format d'une valeur déjà normalisée.
     * Renvoie un message d'erreur, ou null si la valeur est acceptable.
     */
    public function erreurDeFormat(string $type, string $valeurNormalisee): ?string
    {
        if ($valeurNormalisee === '') {
            return 'La valeur de l\'élément est obligatoire.';
        }

        if (mb_strlen($valeurNormalisee) > Element::LONGUEUR_MAX) {
            return 'La valeur de l\'élément ne peut pas dépasser '.Element::LONGUEUR_MAX.' caractères.';
        }

        $valide = match ($type) {
            // Format international : + suivi de 7 à 15 chiffres, sans 0 initial.
            Element::TELEPHONE => preg_match('/^\+[1-9]\d{6,14}$/', $valeurNormalisee) === 1,
            Element::EMAIL => filter_var($valeurNormalisee, FILTER_VALIDATE_EMAIL) !== false,
            // Étiquettes de lettres, chiffres et tirets séparées par des points, avec une extension.
            Element::DOMAINE => preg_match('/^(?!-)[a-z0-9-]{1,63}(?<!-)(\.(?!-)[a-z0-9-]{1,63}(?<!-))*\.[a-z]{2,63}$/', $valeurNormalisee) === 1
                && strlen($valeurNormalisee) <= 253,
            Element::URL => filter_var($valeurNormalisee, FILTER_VALIDATE_URL) !== false,
            default => false,
        };

        return $valide ? null : $this->messageDeFormat($type);
    }

    private function messageDeFormat(string $type): string
    {
        return match ($type) {
            Element::TELEPHONE => 'Le numéro de téléphone n\'est pas valide.',
            Element::EMAIL => 'L\'adresse e-mail n\'est pas valide.',
            Element::DOMAINE => 'Le nom de domaine n\'est pas valide.',
            Element::URL => 'L\'URL n\'est pas valide.',
            default => 'La valeur n\'est pas valide.',
        };
    }

    /**
     * Format international : séparateurs retirés ; tout « 00 » initial
     * devient « + » ; numéro suisse commençant par 0 → +41.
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
     * Une URL sans protocole http ou https est refusée.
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
