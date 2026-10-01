<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Élément signalé : téléphone, e-mail, domaine ou URL, sous forme normalisée
 * (DEC-045 à DEC-047). La relation vers les signalements sera ajoutée
 * avec la table des signalements.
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

    /** Longueur maximale de la valeur normalisée (DEC-047). */
    public const LONGUEUR_MAX = 500;
}
