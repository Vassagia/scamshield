# ScamShield.ch

## Projet et objectif

ScamShield.ch est un POC de service suisse de réputation exposé par API REST. Il permet de rechercher un élément — numéro de téléphone, adresse e-mail, nom de domaine ou URL — et d’obtenir une synthèse publique agrégée des signalements validés.

Le service de réputation est une restitution factuelle, pas une notation automatique nécessaire. La synthèse comprend, selon les données disponibles, l’élément normalisé, le nombre de signalements validés, les catégories principales, la date du dernier signalement validé et un message de prudence. Aucun signalement individuel, description, identité ni justification de modération n’est public.

Le POC reste utile et démontrable sans score. L’indice numérique et le niveau de risque sont des évolutions conditionnées à une formule validée, hors noyau obligatoire.

## État documentaire au 17.09.2026 — complété par la reprise du 24.09 ci-dessous

Le [CDC fonctionnel v1.2](04_DOC/ScamShield_ch_Cahier_des_charges_v1_2.docx) a été relu, corrigé, validé humainement et livré le 17.09.2026, selon confirmation d’Ana. Il devient la référence fonctionnelle officielle figée. Aucune modification sans nouvelle consigne pédagogique ou incohérence formellement confirmée. Les formats et mécanismes techniques non arbitrés restent À DÉCIDER.

Aucun code n’est encore présent dans `02_DEV`. Aucune application ni route n’est implémentée ou testée. Aucune dépendance n’est installée par cette intervention.

## Organisation et référence documentaire

| Emplacement | Rôle |
|---|---|
| AGENTS.md | Consignes, terminologie et invariants validés |
| 00_STRATEGIE | Vision, besoin, utilisateurs, périmètre, fonctionnalités, règles et décisions |
| 01_CONCEPTION | Cas d’utilisation, workflow, modèle, architecture et contrat API provisoire |
| 02_DEV/backend et 02_DEV/frontend | Emplacements préparatoires vides ; ne constituent pas un choix définitif de racine Laravel ou Git |
| 03_TESTS | Emplacement des tests, vide |
| 04_DOC | Documents Word et PDF de remise |
| 04_DOC/Livrable_S3_03-09-2026 | État historique à ne plus modifier |
| 04_DOC/OLD_Versions | Archives à préserver |
| 05_PRESENTATION | Emplacement de présentation, vide |

Les Markdown actifs restent la documentation de travail évolutive. Les anciens documents, dont le rapport v0.2, restent conservés comme antécédents. Le futur rapport de projet est distinct du CDC : il décrira la démarche, la conception, les diagrammes UML, la réalisation, les tests, les résultats et les écarts éventuels. Le CDC ne doit pas être transformé rétroactivement en rapport technique.

## Noyau obligatoire

Recherche publique et synthèse agrégée, création de compte, authentification, formulaire structuré sans fichier joint, dépôt, suivi personnel et modération avec décision justifiée conservée.

Trois statuts uniquement : `EN_ATTENTE`, `VALIDE`, `REJETE`.
Six entités : Utilisateur, Rôle, Élément, Signalement, Catégorie et Décision de modération.
Le modérateur ne traite pas son propre signalement. Une validation confirme seulement le respect des critères de publication dans la synthèse ; elle ne certifie pas une fraude.

La gestion minimale du rôle de modérateur est nécessaire. Une interface administrative complète n’est pas obligatoire si les comptes de démonstration et leurs rôles sont préparés autrement ; méthode À DÉCIDER.

Architecture prévue : Laravel, API REST, MySQL, client PHP consommant l’API, HTTP/JSON. La séparation client/API est logique à ce stade ; deux projets ou deux dépôts distincts ne sont pas décidés (précision DEC-032 du 24.09.2026). Le client ScamShield.ch est le premier consommateur ; l’ouverture aux tiers reste hors POC.

## Évolutions possibles

Indice numérique et niveau de risque après validation d’une formule ; contestation ; journal d’audit technique général ; interface générale d’historique avancée souhaitable ; administration avancée ; statuts EN_EXAMEN, A_COMPLETER et RETIRE. Aucun de ces parcours ne conditionne le fonctionnement du noyau.

## Prochaines étapes

1. Lire [le journal](00_STRATEGIE/07_Decisions.md), [le périmètre](00_STRATEGIE/04_Perimetre_POC.md) et [les règles](00_STRATEGIE/06_Regles_Metier.md).
2. Arbitrer les détails techniques du [modèle](01_CONCEPTION/modele_donnees.md) et de l’[API](01_CONCEPTION/api.md), notamment l’authentification, sans redécider les informations métier validées.
3. Compléter la validation du besoin à partir de résultats réels ; préserver les hypothèses non vérifiées.
4. Préparer les tests d’acceptation et l’environnement avant une implémentation autorisée.
5. Préparer le rapport de projet distinct et la présentation ; conserver le CDC livré inchangé.

Aucun dépôt Git ni commit n’est créé par cette mise à jour.

## Dossier de travail enrichi

- **Niveau 1 :** cahier des charges fonctionnel, constitué des fichiers de stratégie, des scénarios et des maquettes à produire.
- **Niveau 2 :** [mandat, pilotage, planning et couverture pédagogique](00_STRATEGIE/08_Pilotage_Couverture.md).
- **Niveau 3 :** conception technique dans 01_CONCEPTION, avec [traçabilité, acceptation et futurs tests](01_CONCEPTION/tracabilite_acceptation.md).

[Personas et parcours](00_STRATEGIE/03_Utilisateurs.md), [huit fonctions détaillées](00_STRATEGIE/05_Fonctionnalites.md), [dix UC](01_CONCEPTION/use_cases.md), [neuf maquettes à produire](01_CONCEPTION/maquettes.md), [glossaire](00_STRATEGIE/09_Glossaire.md).
F07 est avancée souhaitable, hors noyau obligatoire ; le modérateur consulte l’historique nécessaire dans un contexte privé. F08 reste conceptuelle/future.

Livraison du CDC v1.2 le **17.09.2026**, confirmée par Ana. La copie locale de référence est dans 04_DOC/ScamShield_ch_Cahier_des_charges_v1_2.docx. Aucun nouveau dépôt distant n’est effectué par Codex ; le chemin du dépôt distant n’a pas été vérifié. Supports pédagogiques : voir le pilotage.
Statut fonctionnel courant : **CDC v1.2 validé, livré et figé** ; historique des versions dans le pilotage. La validation du CDC ne constitue pas une validation des diagrammes ni une exécution des tests.

## Précisions actées le 17.09.2026

Selon DEC-029, la modélisation conceptuelle reste nécessaire et MySQL est conservé. La base de données MySQL sera implémentée au moyen des migrations Laravel et manipulée principalement avec Eloquent, sans script SQL manuel.

Selon DEC-030, le registre détaillé reste un outil interne dans 00_STRATEGIE/07_Decisions.md. Le tableau synthétique des décisions ne fait pas partie du CDC remis. Le CDC v1.2 ne contient plus cette annexe de décisions : son annexe A est intitulée « Routes API proposées ». Codex n’a effectué aucune suppression dans le Word. Les décisions fonctionnelles utiles restent exprimées dans les rubriques concernées du CDC et du futur rapport. Aucun Word/PDF ni code n’est modifié par cette mise à jour.
## Reprise du 24.09.2026 — mémoire commune et début technique

[Mémoire commune et handoff Claude dans Obsidian](obsidian://open?vault=AMM&file=800_PROJECT%2FESIG%2FESIG_2%2FDC7%2FC732%2F00_Memoire_Commune_ScamShield.md). Cette note rassemble l’état transmis par Ana, les prérequis, le retour C822, la méthode commune et la prochaine action, sans remplacer les descriptions détaillées locales.

Le CDC v1.2 reste livré et figé. Aucun projet Laravel ScamShield, migration ou fichier SQL n’est présent dans l’inventaire officiel examiné. L’absence de table générée est confirmée par Ana, sans interrogation de MySQL ici. Les outils de génération UML préexistants ne sont pas du code du POC et sont préservés.

Laragon est validé selon les vérifications transmises par Ana ; les versions et la distinction terminal Laragon/PowerShell Windows sont consignées dans la mémoire commune avec cette provenance. La version Laravel de l’exercice c132 n’est pas encore relevée. Les exercices c132 et C132demo1 doivent rester distincts de ScamShield.

**Prochaine action avant toute création :** inspection complète de l’arborescence officielle, éléments cachés compris, contrôle Git en lecture seule, puis dans le terminal Laragon : `php C:\laragon\www\c132\artisan --version`. Décider ensuite seulement de l’emplacement du code et de la racine Git. Aucune création de projet, migration, base ou dépôt n’est autorisée par cette mise à jour documentaire.

Objectif adopté : **obtenir 6 avec un projet maîtrisé, utile, cohérent, démontrable et documenté, sans gonfler le périmètre**. Voir [DEC-032 à DEC-034 et journal de session](00_STRATEGIE/07_Decisions.md), [garde-fous du pilotage](00_STRATEGIE/08_Pilotage_Couverture.md) et [matrice de preuves](01_CONCEPTION/tracabilite_acceptation.md).
