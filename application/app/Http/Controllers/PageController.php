<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\View\View;

/**
 * Pages web de l'application (vues Blade).
 *
 * Ces pages ne lisent ni n'écrivent les signalements elles-mêmes : elles appellent l'API
 * en JavaScript, comme n'importe quel autre client. Le contrôleur leur fournit seulement
 * les listes fixes dont les formulaires ont besoin (catégories, canaux, natures de demande).
 */
class PageController extends Controller
{
    public const CANAUX = ['APPEL' => 'Appel', 'SMS' => 'SMS', 'EMAIL' => 'E-mail', 'SITE_WEB' => 'Site web'];

    public const NATURES = [
        'ARGENT' => 'De l\'argent',
        'IDENTIFIANTS' => 'Des identifiants de connexion',
        'CODE_SECURITE' => 'Un code de sécurité',
        'DONNEES_PERSONNELLES' => 'Des données personnelles',
        'CLIC_LIEN' => 'Que je clique sur un lien',
        'INSTALLATION_LOGICIEL' => 'Que j\'installe un logiciel',
        'AUTRE' => 'Autre chose',
    ];

    public function signaler(): View
    {
        return view('signaler', [
            'categories' => Categorie::orderBy('libelle')->get(),
            'canaux' => self::CANAUX,
            'natures' => self::NATURES,
        ]);
    }

    public function mesSignalements(): View
    {
        return view('mes-signalements', ['libellesCategories' => Categorie::pluck('libelle', 'code')]);
    }

    public function moderation(): View
    {
        return view('moderation', ['libellesCategories' => Categorie::pluck('libelle', 'code')]);
    }

    /** L'identifiant vient de l'adresse ; le contrôle d'accès (rôle, auto-examen) est fait par l'API. */
    public function examiner(int $id): View
    {
        return view('moderation-examen', ['id' => $id]);
    }
}