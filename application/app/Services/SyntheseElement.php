<?php

namespace App\Services;

use App\Models\Element;
use App\Models\Signalement;
use Illuminate\Support\Facades\DB;

/**
 * Calcule la synthèse publique d'un élément (F02, RM07, RM14–RM16, RM21).
 *
 * Seuls les signalements VALIDE sont pris en compte. La synthèse ne contient
 * que des agrégats : aucun signalement individuel, aucune description,
 * aucune identité, aucune justification.
 */
class SyntheseElement
{
    /** Nombre de catégories affichées comme « principales ». */
    public const NOMBRE_CATEGORIES = 3;

    public const MESSAGE_AVEC_SIGNALEMENTS = 'Cet élément fait l\'objet de signalements validés. Cette information ne constitue pas une preuve de fraude.';

    public const MESSAGE_SANS_SIGNALEMENT = 'Aucun signalement validé connu. L\'absence de signalement ne signifie pas l\'absence de risque.';

    public function pour(string $type, string $valeurNormalisee): array
    {
        $element = Element::where('type', $type)
            ->where('valeur_normalisee', $valeurNormalisee)
            ->first();

        $valides = $element
            ? $element->signalements()->where('statut', Signalement::VALIDE)
            : null;

        $nombre = $valides ? (clone $valides)->count() : 0;

        return [
            'element' => ['type' => $type, 'valeur' => $valeurNormalisee],
            'nombre_signalements_valides' => $nombre,
            'categories_principales' => $nombre > 0 ? $this->categoriesPrincipales($element) : [],
            'dernier_signalement_valide' => $nombre > 0 ? (clone $valides)->max('date_contact') : null,
            'message' => $nombre > 0 ? self::MESSAGE_AVEC_SIGNALEMENTS : self::MESSAGE_SANS_SIGNALEMENT,
        ];
    }

    /**
     * Les catégories les plus fréquentes parmi les signalements validés,
     * de la plus fréquente à la moins fréquente ; à égalité, par ordre alphabétique du code.
     */
    private function categoriesPrincipales(Element $element): array
    {
        return DB::table('signalements')
            ->join('categories', 'categories.id', '=', 'signalements.categorie_id')
            ->where('signalements.element_id', $element->id)
            ->where('signalements.statut', Signalement::VALIDE)
            ->groupBy('categories.code', 'categories.libelle')
            ->orderByDesc('nombre')
            ->orderBy('categories.code')
            ->limit(self::NOMBRE_CATEGORIES)
            ->get([
                'categories.code',
                'categories.libelle',
                DB::raw('COUNT(*) as nombre'),
            ])
            ->map(fn ($ligne) => [
                'code' => $ligne->code,
                'libelle' => $ligne->libelle,
                'nombre' => (int) $ligne->nombre,
            ])
            ->all();
    }
}
