# Planification

Je planifie le POC avec deux outils complémentaires :
- **le Gantt** (GanttProject, `docs/livrables/C732_ScamShield_Planification.gan`) donne la **prévision** : le découpage en phases, l'ordre des tâches, leurs dépendances et le chemin critique ;
- **le tableau kanban** du dépôt (GitHub Projects) donne le **suivi réel** : chaque tâche est une issue, qui passe de « Todo » à « In Progress » puis « Done ».

L'écart entre les deux montre ce qui a glissé ou changé en cours de route.

## Découpage du travail (WBS)

Le travail est découpé en cinq phases, de la conception à la présentation. Chaque tâche est formulée par un verbe d'action et correspond à une issue du dépôt.

| N° | Tâche | Jalon visé |
|---|---|---|
| **1** | **Initialisation** | |
| 1.1 | Analyser le besoin et rédiger le cahier des charges | J1 – 17.09 |
| **2** | **Conception** | |
| 2.1 | Modéliser les données | |
| 2.2 | Décrire les cas d'utilisation, les règles et les routes | |
| 2.3 | Dessiner les maquettes des écrans | S10 |
| 2.4 | Planifier le projet (WBS, Gantt, kanban) | |
| **3** | **Réalisation** | |
| 3.1 | Mettre en place l'environnement et le dépôt | |
| 3.2 | Créer la base de données en code first | |
| 3.3 | Automatiser les tests (intégration continue) | |
| 3.4 | Mettre en place l'authentification | S9 |
| 3.5 | Développer la recherche et la synthèse publique | S9 |
| 3.6 | Développer le dépôt d'un signalement | S9 |
| 3.7 | Développer le suivi de ses signalements | S10 |
| 3.8 | Développer la modération | S10 |
| 3.9 | Développer l'historique de modération *(souhaitable)* | S11 |
| 3.10 | Intégrer une API externe | S11 |
| 3.11 | Construire les pages publiques et utilisateur | S11 |
| 3.12 | Construire les pages de modération | S11 |
| 3.13 | Générer le jeu de données de démonstration | S12 |
| **4** | **Tests et documentation** | |
| 4.1 | Constituer la collection Postman | |
| 4.2 | Rédiger le rapport de tests | |
| 4.3 | Documenter les routes de l'API | |
| 4.4 | Finaliser la documentation technique | J2 – 19.11 |
| **5** | **Analyse et présentation** | |
| 5.1 | Analyser les offres concurrentes (SWOT) | J3 – 26.11 |
| 5.2 | Préparer la présentation et la démonstration | |
| 5.3 | Répéter l'oral | J4 – 17.12 |

## Jalons

Les jalons suivent le calendrier du cours :

| Jalon | Date | Ce qui doit être prêt |
|---|---|---|
| J1 | 17.09.2026 | Cahier des charges remis |
| J2 | 19.11.2026 (S12) | Démonstration technique ; dépôt des sources, du cahier des charges et des documents techniques |
| J3 | 26.11.2026 (S13) | Analyse des offres concurrentes et synthèse SWOT |
| J4 | 17.12.2026 (S14) | Présentation de 15 minutes |

Dans le dépôt, chaque séance correspond à un *milestone* qui regroupe ses issues.

## Dépendances et chemin critique

Je travaille seule : les tâches s'enchaînent donc pour la plupart les unes après les autres. Les dépendances suivent aussi la logique du produit. On ne peut pas déposer un signalement sans être connecté, ni modérer sans signalement, ni construire les pages de modération avant la modération.

**Le chemin critique** est la chaîne qui fixe la date de fin :

```
3.3 Tests automatisés → 3.4 Authentification → 3.5 Recherche → 3.6 Dépôt → 3.7 Suivi → 3.8 Modération
→ 2.3 Maquettes → 3.11 Pages publiques → 3.12 Pages de modération → 3.13 Données de démonstration
→ 4.1 Postman → 4.3 Routes → 4.2 Rapport de tests → 4.4 Documentation → J2
→ 5.1 SWOT → J3 → 5.2 Présentation → 5.3 Répétition → J4
```

**Hors du chemin critique**, deux tâches ont une marge : l'historique de modération (3.9) et l'intégration d'une API externe (3.10). Elles peuvent glisser sans retarder la démonstration. C'est voulu : l'historique est une fonctionnalité souhaitable, et l'API externe un enrichissement. Le noyau du produit n'en dépend pas.

## Calendrier

Le Gantt compte les jours ouvrés, du lundi au vendredi, selon le calendrier du canton du Jura. Aucun jour férié ne tombe entre fin octobre et la présentation. La période sans tâche planifiée, entre le 1er et le 22 octobre, correspond à l'interruption des cours entre S7 (30.09) et S8 (22.10).

## Comment je travaille

Pour chaque tâche :

1. je passe l'issue en « In Progress » ;
2. je crée une branche depuis `main` (`feat/…` pour une fonctionnalité, `fix/…` pour une correction, `chore/…` ou `docs/…` pour le reste) ;
3. je développe par petites étapes, chacune avec son commit, qui renvoie à l'issue (`refs #N`) ;
4. j'ouvre une pull request qui ferme l'issue (`Closes #N`) ;
5. **les tests automatisés tournent sur la pull request** : je ne fusionne que si tout est vert ;
6. après la fusion, l'issue est fermée et la carte passe en « Done ».

Je ne travaille jamais directement sur `main`. Comme je n'ai pas de binôme pour relire mes pull requests, ce sont les tests automatiques qui jouent le rôle de garde-fou : une modification qui casse une règle déjà testée ne peut pas être fusionnée sans que je le voie.
