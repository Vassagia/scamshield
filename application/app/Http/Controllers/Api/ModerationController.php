<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DecisionModeration;
use App\Models\Role;
use App\Models\Signalement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Modération (F06) : A07 file d'attente, A08 examen, A09 décision.
 *
 * Trois contrôles s'appliquent à chaque requête :
 * - il faut le rôle de modérateur (l'administrateur seul ne suffit pas) → 403 ;
 * - un modérateur ne traite jamais son propre signalement → 403 ;
 * - un signalement inconnu → 404.
 */
class ModerationController extends Controller
{
    public const JUSTIFICATION_MAX = 2000;

    /**
     * A07 — GET /api/moderation/signalements
     * Les signalements en attente des autres utilisateurs, du plus ancien au plus récent.
     */
    public function file(Request $request): JsonResponse
    {
        $moderateur = $this->moderateur($request);

        $signalements = Signalement::with(['element', 'categorie'])
            ->where('statut', Signalement::EN_ATTENTE)
            ->where('user_id', '!=', $moderateur->id)
            ->oldest('id')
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
     * A08 — GET /api/moderation/signalements/{id}
     */
    public function examiner(Request $request, int $id): JsonResponse
    {
        $signalement = $this->signalementAExaminer($request, $id);
        $signalement->load(['element', 'categorie', 'decisions']);

        return response()->json([
            'id' => $signalement->id,
            'element' => ['type' => $signalement->element->type, 'valeur' => $signalement->element->valeur_normalisee],
            'date_contact' => $signalement->date_contact->toDateString(),
            'canal' => $signalement->canal,
            'categorie' => ['code' => $signalement->categorie->code, 'libelle' => $signalement->categorie->libelle],
            'identite_pretendue' => $signalement->identite_pretendue,
            'nature_demande' => $signalement->nature_demande,
            'description' => $signalement->description,
            'statut' => $signalement->statut,
            'depose_le' => $signalement->created_at->toIso8601String(),
            'decisions' => $signalement->decisions->sortBy('id')->values()->map(fn (DecisionModeration $d) => $this->decision($d)),
        ]);
    }

    /**
     * A09 — POST /api/moderation/signalements/{id}/decisions
     * La décision est définitive ; une erreur se corrige par une nouvelle décision.
     */
    public function decider(Request $request, int $id): JsonResponse
    {
        $moderateur = $this->moderateur($request);
        $this->signalementAExaminer($request, $id);

        $donnees = $request->validate([
            'nouveau_statut' => ['required', 'string', Rule::in([Signalement::VALIDE, Signalement::REJETE])],
            'justification' => ['required', 'string', 'max:'.self::JUSTIFICATION_MAX],
        ]);

        $decision = DB::transaction(function () use ($id, $donnees, $moderateur) {
            // Verrouille la ligne pour éviter deux décisions simultanées sur le même signalement.
            $signalement = Signalement::lockForUpdate()->findOrFail($id);

            if ($signalement->statut === $donnees['nouveau_statut']) {
                throw ValidationException::withMessages(['nouveau_statut' => 'Le signalement a déjà ce statut.']);
            }

            $decision = DecisionModeration::create([
                'signalement_id' => $signalement->id,
                'moderateur_id' => $moderateur->id,
                'ancien_statut' => $signalement->statut,
                'nouveau_statut' => $donnees['nouveau_statut'],
                'justification' => $donnees['justification'],
            ]);

            // Le statut n'est pas remplissable : seule la modération le change, ici.
            $signalement->statut = $donnees['nouveau_statut'];
            $signalement->save();

            return $decision;
        });

        return response()->json($this->decision($decision->fresh()), 201);
    }

    /** Vérifie le rôle de modérateur ; l'administrateur seul ne suffit pas (RM11). */
    private function moderateur(Request $request)
    {
        $utilisateur = $request->user();
        abort_unless($utilisateur->hasRole(Role::MODERATEUR), 403, 'Le rôle de modérateur est requis.');

        return $utilisateur;
    }

    /** Renvoie le signalement s'il existe et n'appartient pas au modérateur (RM10). */
    private function signalementAExaminer(Request $request, int $id): Signalement
    {
        $moderateur = $this->moderateur($request);
        $signalement = Signalement::find($id);

        abort_if($signalement === null, 404, 'Signalement introuvable.');
        abort_if((int) $signalement->user_id === (int) $moderateur->id, 403, 'Vous ne pouvez pas modérer votre propre signalement.');

        return $signalement;
    }

    private function decision(DecisionModeration $d): array
    {
        return [
            'id' => $d->id,
            'signalement_id' => $d->signalement_id,
            'moderateur_id' => $d->moderateur_id,
            'ancien_statut' => $d->ancien_statut,
            'nouveau_statut' => $d->nouveau_statut,
            'justification' => $d->justification,
            'created_at' => $d->created_at->toIso8601String(),
        ];
    }
}
