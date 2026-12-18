# Traçabilité et tests

Ce document relie chaque besoin à sa fonctionnalité, à ses cas d'utilisation, à ses règles, à ses routes et à ses tests. Il sert aussi de base au rapport de tests : une exigence n'est **terminée** que lorsqu'un test réel la vérifie.

## Matrice de traçabilité

| Besoin | Fonction | Acteur | UC | Règles | Entités | Routes | Tests | Priorité |
|---|---|---|---|---|---|---|---|---|
| B01 Comprendre un contact suspect | F01, F02 | Visiteur | UC01, UC02 | RM03, RM07, RM14–RM16, RM21, RM25 | Élément, Signalement, Catégorie | A01 | TA01–TA03 | Obligatoire |
| B02 Créer un compte, se connecter | F03 | Visiteur | UC03, UC04 | RM04 | Utilisateur, Rôle | A02, A03 | TA04, TA05 | Obligatoire |
| B03 Déclarer des faits structurés | F04 | Inscrit | UC05 | RM01, RM02, RM04, RM05, RM13, RM19, RM25 | Élément, Signalement, Catégorie, Utilisateur | A04 | TA06–TA08, TA21 | Obligatoire |
| B04 Suivre ses déclarations | F05 | Inscrit | UC06 | RM12, RM21 | Signalement, Utilisateur | A05, A06 | TA09–TA11 | Obligatoire |
| B05 Examiner et tracer une décision | F06 | Modérateur | UC07 | RM06–RM11, RM13, RM22, RM24, RM27 | Signalement, Décision, Utilisateur, Rôle | A07–A09 | TA12–TA16, TA20, TA22 | Obligatoire |
| B06 Maîtriser les autorisations | (soutien) | Administrateur | UC08 | RM11, RM23 | Utilisateur, Rôle | A10, A11 | TA17 | Minimum obligatoire |
| B07 Relire un historique | F07 | Modérateur | UC09 | RM09, RM21, RM22, RM24 | Décision, Signalement | A12 | TA18 | Souhaitable |
| B08 Demander un réexamen | F08 | à définir | UC10 | RM21 | (contestation future) | A13 | TA19 | Futur |

## Critères d'acceptation et tests

Chaque test TAxx vérifie le critère d'acceptation CAxx du cahier des charges. Les données de test sont fictives.

| N° | Objet | Situation | Action | Résultat attendu |
|---|---|---|---|---|
| TA01 | Rechercher | Élément avec des signalements validés | Rechercher sans être connecté | La synthèse est renvoyée en une requête |
| TA02 | Résultat vide | Élément sans signalement validé | Rechercher | Zéro, pas de catégorie ni de date, message de prudence |
| TA03 | Confidentialité | Signalements avec données privées et statuts variés | Lire la réponse publique | Seuls les agrégats des validés ; aucune donnée individuelle |
| TA04 | Inscription | Données valides, puis invalides | Créer un compte | Compte créé, ou erreur claire |
| TA05 | Connexion | Bons, puis mauvais identifiants | Se connecter | Accès accordé, puis refusé |
| TA06 | Dépôt sans compte | Non connecté | Envoyer un signalement | Refusé, rien n'est créé |
| TA07 | Formulaire incomplet | Connecté | Omettre tour à tour chaque champ obligatoire | Erreur claire, rien n'est créé ; l'identité prétendue peut manquer |
| TA08 | Création en attente | Connecté, formulaire complet | Déposer, puis rechercher l'élément | Statut en attente, synthèse inchangée ; un statut imposé est ignoré |
| TA09 | Liste personnelle | Un compte avec signalements, un compte sans | Ouvrir « Mes signalements » | Seulement ses propres signalements, ou un message si aucun |
| TA10 | Détail personnel | Propriétaire, y compris un modérateur qui a signalé | Ouvrir son signalement | Formulaire et statut visibles |
| TA11 | Isolation | Deux comptes | Demander le signalement de l'autre | Refusé (404), aucune donnée |
| TA12 | File de modération | Modérateur ; signalements d'autres et un des siens | Ouvrir la file | Signalements en attente des autres seulement |
| TA13 | Validation | Signalement conforme, autre modérateur | Valider avec justification | Validé, décision conservée, compté dans la synthèse |
| TA14 | Rejet | Signalement non conforme | Rejeter avec justification, puis rechercher | Rejeté, visible dans le suivi, pas dans la synthèse |
| TA15 | Pas d'auto-examen | Modérateur auteur du signalement | Ouvrir puis décider directement par l'URL | Refusé (403) ; son suivi personnel reste accessible |
| TA16 | Trace de la décision | Décision prise | Vérifier ce qui est enregistré | Signalement, modérateur, statuts, justification, date et heure ; décision non modifiable |
| TA17 | Rôles | Comptes avec et sans rôle de modérateur, un administrateur seul | Tenter de modérer | Seul le modérateur peut ; l'administrateur seul est refusé |
| TA18 | Historique | F07 réalisée | Consulter l'historique, puis tenter un accès public | Accès privé autorisé, public refusé |
| TA19 | Contestation | Fonction future | — | Non exécutable dans le POC |
| TA20 | Justification obligatoire | Modérateur | Décider sans justification | Refusé, statut inchangé |
| TA21 | Même incident | Même utilisateur, élément et date ; autre date ; autre utilisateur | Déposer | Le même incident est refusé ; les deux autres cas sont acceptés |
| TA22 | Critères de modération | Cas fictifs : complet, incohérent, hors sujet, abusif, faux positif possible | Examiner chaque cas | Décision justifiée et cohérente avec les critères |
| TA23 | Conformité d'ensemble | Documentation, modèle, API et démonstration | Comparer | Trois statuts, aucun fichier joint, six entités, routes A01–A09, pas de score, rien de futur présenté comme fait |
| TA24 | Normalisation | Différentes écritures d'un même élément | Normaliser | Même valeur normalisée ; URL sans `http(s)://` refusée ; casse du chemin d'URL conservée |

## Tests automatisés réalisés

Les tests se lancent depuis `application/` avec `php artisan test`. Ils tournent sur MySQL, dans la base `scamshield_test`.

| Fichier | Ce qui est vérifié | Lien |
|---|---|---|
| `tests/Unit/NormaliseurElementTest.php` | Les règles de normalisation des quatre types d'éléments et le contrôle de leur format (36 cas) | TA24, RM25 |
| `tests/Feature/RechercheTest.php` | Seuls les validés comptent ; même résultat quelle que soit l'écriture ; trois catégories principales triées ; synthèse vide avec message de prudence ; aucun élément créé par une recherche ; aucune donnée privée dans la réponse ; accès sans compte ; saisies invalides refusées | TA01, TA02, TA03 |
| `tests/Feature/BaseDeTestTest.php` | Les tests utilisent bien MySQL et `scamshield_test` ; les seeders créent 2 rôles et 11 catégories | — |
| `tests/Feature/SignalementTableTest.php` | Création en attente ; statut non imposable ; même incident refusé ; autre date ou autre utilisateur acceptés ; suppressions liées bloquées ; canal inconnu refusé | TA08, TA21 (au niveau de la base), RM05, RM13, RM27 |
| `tests/Feature/DepotSignalementTest.php` | Dépôt complet en attente avec élément normalisé ; refus sans compte ; chaque champ obligatoire ; identité prétendue facultative ; valeurs hors liste, date future, URL et description trop longue refusées ; statut imposé ignoré ; même incident refusé avec message ; autre date ou autre compte acceptés, élément réutilisé ; synthèse publique inchangée | TA06, TA07, TA08, TA21 |
| `tests/Feature/SuiviSignalementsTest.php` | Liste limitée à mes signalements ; liste vide ; détail complet avec statut ; un modérateur suit ses propres signalements ; signalement d'autrui en 404 sans aucune donnée ; accès refusé sans compte | TA09, TA10, TA11 |
| `tests/Feature/ModerationTest.php` | File limitée aux signalements en attente des autres ; validation comptée dans la synthèse ; rejet hors synthèse mais visible dans le suivi ; auto-examen refusé (403) ; accès refusé sans rôle de modérateur, même pour un administrateur ; cumul administrateur et modérateur accepté ; justification obligatoire ; correction par nouvelle décision et historique ; 404 ; accès refusé sans compte | TA12–TA17, TA20 |
| `docs/postman/ScamShield.postman_collection.json` | 28 requêtes et 49 vérifications sur l'application servie par Apache : recherche, normalisation, refus de saisie, création de compte, connexion et refus, dépôt et refus sans jeton, suivi, file de modération sans auto-examen, décision refusée sans justification puis validation, synthèse qui passe de 0 à 1, signalement d'autrui en 404, administratrice refusée (403), déconnexion | Tests d'utilisation de bout en bout |
| `tests/Feature/AdministrationTest.php` | Liste des comptes sans mot de passe ; nommer un modérateur lui ouvre la modération ; retirer le rôle la ferme ; cumul administrateur et modérateur ; impossible de retirer son propre rôle d'administrateur ; accès refusé sans le rôle d'administrateur, même pour un modérateur ; rôle ou compte inconnus refusés ; accès refusé sans compte | TA17 |
| `tests/Feature/RdapTest.php` | Date de création d'un domaine ; domaine enregistré retrouvé depuis une URL ou un e-mail ; pas d'appel pour un téléphone ; registre sans date et domaine inconnu ; service injoignable sans blocage ; réponse et absence de date gardées en cache (réponses RDAP simulées) | API externe |
| `tests/Feature/DemoSeederTest.php` | Les trois comptes de démo ont les bons rôles et se connectent ; tous les statuts sont présents et chaque décision est justifiée ; la synthèse du faux support n'est pas vide ; le modérateur ne voit pas son propre signalement ; le seeder se relance sans doublon | Données de démonstration |
| `tests/Feature/AuthTest.php` | Création de compte, refus d'un e-mail déjà utilisé et des données invalides (messages en français), mot de passe chiffré, connexion avec jeton et rôles, refus de mauvais identifiants, accès refusé sans jeton, déconnexion | TA04, TA05 |
| `tests/Feature/DecisionModerationTableTest.php` | Décision datée ; ni modification ni suppression ; correction par nouvelle décision ; justification obligatoire ; suppressions liées bloquées | TA16, TA20 (au niveau de la base), RM09, RM22, RM27 |

Pour m'assurer que ces tests vérifient vraiment quelque chose, j'ai cassé volontairement plusieurs règles (le préfixe suisse, la contrainte du même incident, l'interdiction de modifier une décision, l'unicité de l'e-mail, le filtre des signalements validés dans la synthèse) : à chaque fois, le test correspondant a échoué. J'ai ensuite restauré le code.

## État des exigences

| Exigence | Réalisation | Tests | État |
|---|---|---|---|
| Modèle de données (six entités) | Migrations, modèles et relations | 16 tests sur la base | Réalisé |
| Normalisation des éléments | `NormaliseurElement` (normalisation et contrôle du format) | 36 cas | Réalisé |
| F01/F02 Recherche et synthèse | `SyntheseElement` et route A01 | 8 tests | Réalisé |
| F03 Compte et connexion | Routes A02, A03 et déconnexion (Sanctum) | 8 tests | Réalisé |
| F04 Dépôt | Route A04 (`SignalementController`), normalisation, refus du même incident | 10 tests | Réalisé |
| F05 Suivi | Routes A05, A06 (`SignalementController`) ; 404 pour le signalement d'autrui | 6 tests | Réalisé |
| F06 Modération | Routes A07–A09 (`ModerationController`) : rôle de modérateur, interdiction de l'auto-examen, décision justifiée et définitive, correction par nouvelle décision | 10 tests | Réalisé |
| Rôles minimaux | Routes A10, A11 (`AdministrationController`) et page « Rôles » : liste des comptes, attribution et retrait du rôle de modérateur, protection de son propre rôle d'administrateur | 8 tests + Postman | Réalisé |

À chaque exécution, je note la date, le commit, le résultat obtenu et les anomalies éventuelles.
