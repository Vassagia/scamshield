<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Catégorie d'arnaque suspectée. Chaque signalement en porte
 * une seule.
 */
#[Fillable(['code', 'libelle', 'description'])]
class Categorie extends Model
{
    /** Nom de table explicite (pluriel français). */
    protected $table = 'categories';

    public const AUTRE = 'AUTRE';

    /** Signalements classés dans cette catégorie. */
    public function signalements(): HasMany
    {
        return $this->hasMany(Signalement::class);
    }
}
