# Architecture

## Vue d'ensemble

```
Personne ──► Navigateur ──► Interface web ScamShield ──HTTP/JSON──► API REST (Laravel) ──► MySQL
                                                                         ▲
                                              Postman (tests) ───────────┘
```

| Composant | Rôle | État |
|---|---|---|
| Application Laravel (`application/`) | Logique métier, contrôle des accès, API REST | Base de données, modèles et normalisation réalisés ; API à faire |
| MySQL | Stockage des six entités | Réalisé (base `scamshield`) |
| Interface web | Recherche, dépôt, suivi et modération pour les personnes | À faire |
| Postman | Tester et documenter les routes de l'API | À faire |

L'interface web consomme l'API en HTTP/JSON, comme le ferait n'importe quel autre client. Elle n'accède jamais directement à la base de données. Je l'envisage sous la forme de pages dans l'application Laravel elle-même ; la séparation est donc logique : l'interface passe par l'API, même si elle vit dans le même projet.

La recherche publique se fait en une seule requête : `GET /api/reputation?type=…&valeur=…` renvoie directement la synthèse.

## Les niveaux d'accès

| Niveau | Ce qu'il permet |
|---|---|
| Public | Rechercher et lire la synthèse ; créer un compte ; se connecter |
| Connecté | Déposer un signalement ; suivre ses propres signalements |
| Rôle de modérateur | Examiner les signalements des autres et décider |
| Rôle d'administrateur | Gérer les comptes et les rôles |

Les droits sont toujours vérifiés côté serveur, pas seulement dans l'interface. C'est notamment le cas de l'interdiction de modérer son propre signalement.

## Organisation de l'application Laravel

Je suis l'arborescence standard de Laravel :

| Dossier | Contenu |
|---|---|
| `app/Models` | Les modèles Eloquent : `User`, `Role`, `Element`, `Categorie`, `Signalement`, `DecisionModeration` |
| `app/Services` | La logique qui n'appartient ni à un modèle ni à un contrôleur, comme la normalisation des éléments (`NormaliseurElement`) |
| `app/Http/Controllers/Api` | Les contrôleurs de l'API : `AuthController` (comptes), `ReputationController` (recherche), `SignalementController` (dépôt et suivi), `ModerationController` (modération) |
| `routes/api.php` | Les routes de l'API, installées avec `php artisan install:api` |
| `resources/views` | Les pages de l'interface web (vues Blade) : la mise en page commune `layouts/app.blade.php`, puis une vue par écran (recherche, connexion, dépôt, suivi, file de modération, examen) |
| `app/Http/Controllers/PageController.php` | Affiche les pages et leur fournit les listes fixes des formulaires (catégories, canaux, natures de demande) |
| `lang/fr` | Les messages d'erreur de validation en français |
| `database/migrations` | La structure des tables, en PHP |
| `database/seeders` | Les données de référence : rôles et catégories |
| `tests/Unit`, `tests/Feature` | Les tests automatisés |

Le détail des choix (versions, base de données, tests) est dans les [choix techniques](../06_choix_techniques.md), et le schéma des tables dans le [modèle de données](modele_donnees.md).

## Sécurité

- L'authentification utilise **Sanctum**, la solution de Laravel présentée dans le cours : le client se connecte, reçoit un jeton et le présente ensuite à chaque requête. Les routes protégées utilisent le middleware `auth:sanctum`.
- Les droits sont contrôlés côté serveur à chaque requête.
- Le formulaire est validé côté serveur, quoi qu'envoie le client.
- Aucune donnée privée n'apparaît dans les réponses publiques.
- Aucun secret (mot de passe, clé, jeton) n'est versionné : le fichier `.env` est exclu du dépôt.

## Ce qui reste à décider

- la préparation des comptes de démonstration ;
- la consommation éventuelle d'une API externe (par exemple un service de réputation d'URL) ;
- l'hébergement de la démonstration.
