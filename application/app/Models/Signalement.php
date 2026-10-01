<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Signalement déposé par un utilisateur sur un élément (DEC-053 à DEC-055).
 * Créé au statut EN_ATTENTE ; seuls les VALIDE alimentent la synthèse publique.
 */
#[Fillable([
    'user_id', 'element_id', 'categorie_id', 'date_contact', 'canal',
    'identite_pretendue', 'nature_demande', 'description',
])]
class Signalement extends Model
{
    public const EN_ATTENTE = 'EN_ATTENTE';

    public const VALIDE = 'VALIDE';

    public const REJETE = 'REJETE';

    public const STATUTS = [self::EN_ATTENTE, self::VALIDE, self::REJETE];

    public const CANAUX = ['APPEL', 'SMS', 'EMAIL', 'SITE_WEB'];

    /** Une seule nature par signalement : l'objectif final de l'interlocuteur (DEC-042). */
    public const NATURES_DEMANDE = [
        'ARGENT', 'IDENTIFIANTS', 'CODE_SECURITE', 'DONNEES_PERSONNELLES',
        'CLIC_LIEN', 'INSTALLATION_LOGICIEL', 'AUTRE',
    ];

    /** Valeur par défaut, identique à celle de la base. */
    protected $attributes = [
        'statut' => self::EN_ATTENTE,
    ];

    protected function casts(): array
    {
        return [
            'date_contact' => 'date',
        ];
    }

    /** Utilisateur déclarant. */
    public function declarant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function element(): BelongsTo
    {
        return $this->belongsTo(Element::class);
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    /** Décisions de modération prises sur ce signalement. */
    public function decisions(): HasMany
    {
        return $this->hasMany(DecisionModeration::class);
    }
}
