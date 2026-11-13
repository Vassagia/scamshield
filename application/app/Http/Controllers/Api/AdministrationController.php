<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Gestion des rôles (UC08) : A10 liste des comptes, A11 modification des rôles.
 *
 * Réservé au rôle d'administrateur (403 sinon). Un administrateur peut se donner
 * le rôle de modérateur (le cumul est autorisé), mais il ne peut pas retirer son
 * propre rôle d'administrateur : il doit toujours rester quelqu'un pour gérer les rôles.
 */
class AdministrationController extends Controller
{
    /**
     * A10 — GET /api/administration/utilisateurs
     */
    public function lister(Request $request): JsonResponse
    {
        $this->administrateur($request);

        $comptes = User::with('roles')->orderBy('name')->get()->map(fn (User $u) => $this->compte($u));

        return response()->json(['utilisateurs' => $comptes]);
    }

    /**
     * A11 — PATCH /api/administration/utilisateurs/{id}/roles
     * Le corps donne la liste complète des rôles du compte : { "roles": ["MODERATEUR"] }.
     */
    public function modifierRoles(Request $request, int $id): JsonResponse
    {
        $administrateur = $this->administrateur($request);

        $compte = User::find($id);
        abort_if($compte === null, 404, 'Compte introuvable.');

        $donnees = $request->validate([
            'roles' => ['present', 'array'],
            'roles.*' => ['string', 'distinct', Rule::exists('roles', 'code')],
        ]);

        $retireSonPropreRole = (int) $compte->id === (int) $administrateur->id
            && ! in_array(Role::ADMINISTRATEUR, $donnees['roles'], true);

        if ($retireSonPropreRole) {
            throw ValidationException::withMessages([
                'roles' => 'Vous ne pouvez pas retirer votre propre rôle d\'administratrice ou d\'administrateur.',
            ]);
        }

        // sync() remplace les rôles du compte par exactement cette liste (table role_user).
        $compte->roles()->sync(Role::whereIn('code', $donnees['roles'])->pluck('id'));

        return response()->json($this->compte($compte->load('roles')));
    }

    /** Vérifie le rôle d'administrateur ; le rôle de modérateur seul ne suffit pas. */
    private function administrateur(Request $request): User
    {
        $utilisateur = $request->user();
        abort_unless($utilisateur->hasRole(Role::ADMINISTRATEUR), 403, 'Le rôle d\'administrateur est requis.');

        return $utilisateur;
    }

    private function compte(User $u): array
    {
        return [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'roles' => $u->roles->pluck('code')->sort()->values()->all(),
        ];
    }
}
