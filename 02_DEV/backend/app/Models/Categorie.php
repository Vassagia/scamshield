<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Catégorie d'arnaque suspectée (DEC-050). Chaque signalement en porte
 * une seule (DEC-051). La relation vers les signalements sera ajoutée
 * avec la table des signalements.
 */
#[Fillable(['code', 'libelle', 'description'])]
class Categorie extends Model
{
    /** Nom de table explicite (pluriel français). */
    protected $table = 'categories';

    public const AUTRE = 'AUTRE';
}
