<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Rôle attribuable à un utilisateur (DEC-043).
 * Le code est la valeur stable testée par l'application ; le libellé est affiché.
 */
#[Fillable(['code', 'libelle', 'description'])]
class Role extends Model
{
    public const MODERATEUR = 'MODERATEUR';

    public const ADMINISTRATEUR = 'ADMINISTRATEUR';

    /**
     * Utilisateurs détenant ce rôle (table d'association role_user).
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
}
