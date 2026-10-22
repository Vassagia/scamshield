<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * Comptes et sessions (F03) : A02 création de compte, A03 connexion,
 * et déconnexion. La connexion remet un jeton Sanctum que le client
 * présente ensuite dans l'en-tête Authorization: Bearer <jeton>.
 */
class AuthController extends Controller
{
    /**
     * A02 — POST /api/comptes
     */
    public function inscrire(Request $request): JsonResponse
    {
        $donnees = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ]);

        $utilisateur = User::create([
            'name' => $donnees['name'],
            'email' => mb_strtolower($donnees['email']),
            'password' => $donnees['password'],
        ]);

        return response()->json([
            'utilisateur' => $this->profil($utilisateur),
        ], 201);
    }

    /**
     * A03 — POST /api/session
     */
    public function connecter(Request $request): JsonResponse
    {
        $donnees = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $utilisateur = User::where('email', mb_strtolower($donnees['email']))->first();

        if (! $utilisateur || ! Hash::check($donnees['password'], $utilisateur->password)) {
            return response()->json(['message' => 'Identifiants incorrects.'], 401);
        }

        $jeton = $utilisateur->createToken('scamshield')->plainTextToken;

        return response()->json([
            'jeton' => $jeton,
            'utilisateur' => $this->profil($utilisateur),
        ]);
    }

    /**
     * DELETE /api/session — invalide le jeton utilisé pour la requête.
     */
    public function deconnecter(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(null, 204);
    }

    /**
     * Informations renvoyées au client : jamais le mot de passe.
     */
    private function profil(User $utilisateur): array
    {
        return [
            'id' => $utilisateur->id,
            'name' => $utilisateur->name,
            'email' => $utilisateur->email,
            'roles' => $utilisateur->roles()->pluck('code')->values()->all(),
        ];
    }
}
