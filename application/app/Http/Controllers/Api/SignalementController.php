<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Element;
use App\Models\Signalement;
use App\Services\NormaliseurElement;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Signalements de l'utilisateur connecté : dépôt (F04, A04) et suivi (F05, A05, A06).
 */
class SignalementController extends Controller
{
    /** Longueur maximale de la description des faits. */
    public const DESCRIPTION_MAX = 2000;

    public const MESSAGE_MEME_INCIDENT = 'Vous avez déjà signalé cet élément pour un contact à cette date.';

    public function __construct(private NormaliseurElement $normaliseur) {}

    /**
     * A04 — POST /api/signalements
     */
    public function deposer(Request $request): JsonResponse
    {
        $donnees = $request->validate([
            'element' => ['required', 'array'],
            'element.type' => ['required', 'string', Rule::in(Element::TYPES)],
            'element.valeur' => ['required', 'string', 'max:2000'],
            'date_contact' => ['required', 'date', 'before_or_equal:today'],
            'canal' => ['required', 'string', Rule::in(Signalement::CANAUX)],
            'categorie' => ['required', 'string', Rule::exists('categories', 'code')],
            'identite_pretendue' => ['nullable', 'string', 'max:150'],
            'nature_demande' => ['required', 'string', Rule::in(Signalement::NATURES_DEMANDE)],
            'description' => ['required', 'string', 'max:'.self::DESCRIPTION_MAX],
        ]);

        $type = $donnees['element']['type'];
        $valeur = $this->normaliseur->normaliserSaisie($type, $donnees['element']['valeur'], 'element.valeur');
        $utilisateur = $request->user();

        try {
            $signalement = DB::transaction(function () use ($donnees, $type, $valeur, $utilisateur) {
                $element = Element::firstOrCreate(['type' => $type, 'valeur_normalisee' => $valeur]);

                $dejaSignale = Signalement::where('user_id', $utilisateur->id)
                    ->where('element_id', $element->id)
                    ->whereDate('date_contact', $donnees['date_contact'])
                    ->exists();

                if ($dejaSignale) {
                    throw ValidationException::withMessages(['date_contact' => self::MESSAGE_MEME_INCIDENT]);
                }

                return Signalement::create([
                    'user_id' => $utilisateur->id,
                    'element_id' => $element->id,
                    'categorie_id' => Categorie::where('code', $donnees['categorie'])->value('id'),
                    'date_contact' => $donnees['date_contact'],
                    'canal' => $donnees['canal'],
                    'identite_pretendue' => $donnees['identite_pretendue'] ?? null,
                    'nature_demande' => $donnees['nature_demande'],
                    'description' => $donnees['description'],
                ]);
            });
        } catch (QueryException $e) {
            // Filet de sécurité : deux dépôts simultanés du même incident (contrainte unique en base).
            if (str_contains($e->getMessage(), 'signalements_meme_incident_unique')) {
                throw ValidationException::withMessages(['date_contact' => self::MESSAGE_MEME_INCIDENT]);
            }
            throw $e;
        }

        return response()->json([
            'id' => $signalement->id,
            'statut' => $signalement->statut,
            'element' => ['type' => $type, 'valeur' => $valeur],
        ], 201);
    }

    /**
     * A05 — GET /api/mes-signalements
     * Uniquement les signalements du compte connecté, du plus récent au plus ancien.
     */
    public function lister(Request $request): JsonResponse
    {
        $signalements = $request->user()->signalements()
            ->with(['element', 'categorie'])
            ->latest('id')
            ->get()
            ->map(fn (Signalement $s) => [
                'id' => $s->id,
                'element' => ['type' => $s->element->type, 'valeur' => $s->element->valeur_normalisee],
                'categorie' => $s->categorie->code,
                'date_contact' => $s->date_contact->toDateString(),
                'statut' => $s->statut,
            ]);

        return response()->json(['signalements' => $signalements]);
    }

    /**
     * A06 — GET /api/mes-signalements/{id}
     * Le signalement d'un autre compte renvoie 404, pour ne pas révéler son existence.
     */
    public function afficher(Request $request, int $id): JsonResponse
    {
        $s = $request->user()->signalements()->with(['element', 'categorie'])->find($id);

        abort_if($s === null, 404, 'Signalement introuvable.');

        return response()->json([
            'id' => $s->id,
            'element' => ['type' => $s->element->type, 'valeur' => $s->element->valeur_normalisee],
            'date_contact' => $s->date_contact->toDateString(),
            'canal' => $s->canal,
            'categorie' => ['code' => $s->categorie->code, 'libelle' => $s->categorie->libelle],
            'identite_pretendue' => $s->identite_pretendue,
            'nature_demande' => $s->nature_demande,
            'description' => $s->description,
            'statut' => $s->statut,
            'depose_le' => $s->created_at->toIso8601String(),
        ]);
    }
}
