<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * Décision de modération : historique métier du POC (DEC-056 à DEC-058).
 *
 * Une décision est définitive : elle ne peut être ni modifiée ni supprimée
 * par l'application. Une erreur se corrige par une nouvelle décision.
 */
#[Fillable(['signalement_id', 'moderateur_id', 'ancien_statut', 'nouveau_statut', 'justification'])]
class DecisionModeration extends Model
{
    /** Nom de table explicite (pluriel français). */
    protected $table = 'decisions_moderation';

    /** Pas de date de mise à jour : une décision n'est jamais modifiée. */
    public const UPDATED_AT = null;

    protected static function booted(): void
    {
        static::updating(function () {
            throw new LogicException('Une décision de modération est définitive : elle ne peut pas être modifiée.');
        });

        static::deleting(function () {
            throw new LogicException('Une décision de modération est définitive : elle ne peut pas être supprimée.');
        });
    }

    public function signalement(): BelongsTo
    {
        return $this->belongsTo(Signalement::class);
    }

    public function moderateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderateur_id');
    }
}
