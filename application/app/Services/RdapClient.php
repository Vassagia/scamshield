<?php

namespace App\Services;

use App\Models\Element;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Interroge le service public RDAP pour connaître la date de création d'un nom de domaine.
 *
 * RDAP (Registration Data Access Protocol) est le successeur de WHOIS : chaque registre
 * publie en JSON les informations d'enregistrement de ses domaines. On passe par rdap.org,
 * qui renvoie la demande vers le bon registre.
 *
 * Un domaine tout récent est un indice fréquent d'arnaque. C'est un fait, pas un score.
 * Si RDAP ne répond pas ou ne publie pas la date (c'est le cas du registre suisse .ch),
 * la recherche continue normalement, simplement sans cette information.
 */
class RdapClient
{
    /** Durée pendant laquelle on garde une réponse, pour ne pas interroger RDAP à chaque recherche. */
    public const DUREE_CACHE_SECONDES = 86400;

    /**
     * Renvoie les informations du domaine lié à l'élément, ou null pour un téléphone.
     */
    public function pourElement(string $type, string $valeurNormalisee): ?array
    {
        $domaine = $this->domaineDe($type, $valeurNormalisee);

        if ($domaine === null) {
            return null;
        }

        $dateCreation = $this->dateCreation($domaine);

        return [
            'nom' => $domaine,
            'date_creation' => $dateCreation?->toDateString(),
            'age_jours' => $dateCreation ? (int) $dateCreation->diffInDays(CarbonImmutable::today()) : null,
            'source' => 'RDAP',
        ];
    }

    /**
     * Trouve le domaine à interroger : celui d'un e-mail (après l'arobase), d'une URL (son hôte)
     * ou le domaine lui-même. On garde les deux dernières étiquettes (« login.banque.ch » devient
     * « banque.ch »), car c'est le domaine enregistré auprès du registre qui nous intéresse.
     */
    public function domaineDe(string $type, string $valeur): ?string
    {
        $hote = match ($type) {
            Element::EMAIL => substr(strrchr($valeur, '@') ?: '', 1),
            Element::URL => (string) parse_url($valeur, PHP_URL_HOST),
            Element::DOMAINE => $valeur,
            default => null,
        };

        if (! $hote) {
            return null;
        }

        $etiquettes = explode('.', strtolower($hote));

        return count($etiquettes) >= 2 ? implode('.', array_slice($etiquettes, -2)) : null;
    }

    private function dateCreation(string $domaine): ?CarbonImmutable
    {
        $cle = 'rdap:'.$domaine;

        if (Cache::has($cle)) {
            $date = Cache::get($cle);

            return $date !== '' ? CarbonImmutable::parse($date) : null;
        }

        try {
            $reponse = Http::timeout(5)
                ->acceptJson()
                ->get(rtrim(config('services.rdap.url'), '/').'/domain/'.$domaine);
        } catch (Throwable) {
            // Service injoignable : on ne garde rien en cache, on réessaiera à la prochaine recherche.
            return null;
        }

        $date = null;
        if ($reponse->successful()) {
            foreach ($reponse->json('events', []) as $evenement) {
                if (($evenement['eventAction'] ?? null) === 'registration' && ! empty($evenement['eventDate'])) {
                    $date = CarbonImmutable::parse($evenement['eventDate'])->startOfDay();
                    break;
                }
            }
        }

        // On garde aussi l'absence de date (registre qui ne la publie pas, domaine inconnu),
        // sous forme de chaîne vide : le cache de Laravel traite null comme « rien en cache ».
        if ($reponse->successful() || $reponse->status() === 404) {
            Cache::put($cle, $date?->toDateString() ?? '', self::DUREE_CACHE_SECONDES);
        }

        return $date;
    }
}
