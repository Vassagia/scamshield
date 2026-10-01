<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Élément signalé : téléphone, e-mail, domaine ou URL, sous forme normalisée.
 */
#[Fillable(['type', 'valeur_normalisee'])]
class Element extends Model
{
    public const TELEPHONE = 'TELEPHONE';

    public const EMAIL = 'EMAIL';

    public const DOMAINE = 'DOMAINE';

    public const URL = 'URL';

    /** Types acceptés, dans l'ordre du formulaire. */
    public const TYPES = [self::TELEPHONE, self::EMAIL, self::DOMAINE, self::URL];

    /** Longueur maximale de la valeur normalisée. */
    public const LONGUEUR_MAX = 500;

    /** Signalements portant sur cet élément. */
    public function signalements(): HasMany
    {
        return $this->hasMany(Signalement::class);
    }
}
