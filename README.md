# ScamShield.ch

Projet réalisé dans le cadre du cours C732 *Analyse des besoins et méthode* à l'ESIG (Groupe 8).

ScamShield.ch est le prototype d'un service suisse de réputation antifraude. On y recherche un **numéro de téléphone**, une **adresse e-mail**, un **nom de domaine** ou une **URL**, et on obtient une synthèse des signalements validés : combien, de quel type, à quand remonte le dernier. Les utilisateurs inscrits déposent des signalements, qu'un modérateur examine avant qu'ils comptent dans la synthèse.

Les signalements individuels ne sont jamais publics, et une recherche sans résultat ne veut pas dire que l'élément est sûr.

## Contenu du dépôt

```
├── application/   l'application Laravel (API REST, base de données, tests)
└── docs/          la documentation du projet
```

| Document | Contenu |
|---|---|
| [Vision et besoin](docs/01_vision_et_besoin.md) | L'idée, le besoin, les utilisateurs |
| [Périmètre](docs/02_perimetre.md) | Ce que le POC fait et ne fait pas |
| [Fonctionnalités](docs/03_fonctionnalites.md) | F01 à F08 |
| [Règles métier](docs/04_regles_metier.md) | Les règles, le formulaire, les critères de modération |
| [Glossaire](docs/05_glossaire.md) | Le vocabulaire du projet |
| [Choix techniques](docs/06_choix_techniques.md) | Mes choix de réalisation et leurs raisons |
| [Planification](docs/07_planification.md) | Découpage du travail, jalons, chemin critique et façon de travailler |
| [Cas d'utilisation](docs/conception/cas_utilisation.md) | UC01 à UC10 |
| [Processus de signalement](docs/conception/workflow.md) | Le parcours d'un signalement et ses statuts |
| [Modèle de données](docs/conception/modele_donnees.md) | Les tables |
| [Routes de l'API](docs/conception/api.md) | A01 à A13 |
| [Architecture](docs/conception/architecture.md) | Les composants et la sécurité |
| [Maquettes](docs/conception/maquettes.md) | Les écrans |
| [Traçabilité et tests](docs/conception/tracabilite.md) | Des besoins aux tests, et l'état d'avancement |

Le cahier des charges (version 1.3) et la documentation technique ne sont pas dans le dépôt : ce sont des documents Word et PDF, remis avec les autres livrables.

## Installer et lancer le projet

**Prérequis** : Laragon (PHP 8.3, MySQL 8.4, Composer) et Git.

1. Démarrer Laragon (« Start All ») pour lancer MySQL.
2. Cloner le dépôt ou décompresser le zip, puis dans le dossier `application` :
   ```
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
3. Dans `.env`, configurer la connexion MySQL :
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=scamshield
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Créer les tables et les données de référence (Laravel propose de créer la base si elle n'existe pas) :
   ```
   php artisan migrate
   php artisan db:seed
   php artisan db:seed --class=DemoSeeder
   ```
   La dernière commande charge les données de démonstration (voir plus bas).
5. Lancer l'application :
   ```
   php artisan serve
   ```
   Elle répond sur http://127.0.0.1:8000.

## Lancer les tests

Les tests utilisent une base MySQL séparée, `scamshield_test`. Il faut la créer une première fois :

```
set DB_DATABASE=scamshield_test
php artisan migrate
```

Ensuite, depuis `application` :

```
php artisan test
```

## Où en est le projet

Le POC est terminé :

- les fonctions F01 à F06 sont réalisées : recherche et synthèse, compte, dépôt et suivi des signalements, modération avec historique ;
- la gestion des rôles (UC08) est réalisée ;
- l'API expose 12 routes, l'interface web les utilise toutes ;
- 134 tests automatisés tournent à chaque pull request, et la collection Postman compte 28 requêtes et 49 vérifications ;
- la contestation d'une décision (F08) reste une évolution future.

## Données de démonstration

Pour montrer l'application avec des données parlantes, je charge un petit jeu d'exemple : trois comptes, quatre déclarants et une vingtaine de signalements dans tous les statuts. Tout est inventé, aucun numéro ni site n'appartient à quelqu'un.

```text
php artisan db:seed --class=DemoSeeder
```

On peut relancer la commande sans créer de doublons. Pour repartir d'une base propre avant une démonstration : `php artisan migrate:fresh --seed` puis la commande ci-dessus.

| Compte | Rôle | Mot de passe |
|---|---|---|
| `utilisatrice@demo.ch` | utilisatrice inscrite | `Demo2026!` |
| `moderateur@demo.ch` | modérateur | `Demo2026!` |
| `admin@demo.ch` | administratrice, sans le rôle de modérateur | `Demo2026!` |

Quelques recherches à essayer : le téléphone `079 555 01 01` (faux support, trois signalements validés), l'e-mail `securite@banque-alerte-ch.info` (hameçonnage) ou le domaine `invest-crypto-suisse.info` (faux investissement). Le modérateur a lui-même un signalement en attente : il n'apparaît pas dans sa file de modération.
