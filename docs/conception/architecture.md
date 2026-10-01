# Architecture prévue — ScamShield.ch

Deuxième mise à jour du 10.09.2026. Les arbitrages fonctionnels sont validés ; les détails techniques restent à préciser. Rien n’est implémenté dans le projet.

## Prévu et réalisé

| Composant | Prévu | Réalisé |
|---|---|---|
| Backend Laravel | Logique métier, modération, contrôle des accès et API REST | Aucun code |
| API REST | Recherche/synthèse publique, compte/connexion, dépôt, suivi privé, modération | Aucune route implémentée |
| MySQL | Les six entités du modèle conceptuel du noyau | Aucun schéma ni migration |
| Client PHP distinct | Premier consommateur de l’API, formulaire et affichage | Aucun code |
| HTTP/JSON | Échanges entre client et API | Aucun échange testé |

Personne → client PHP → API REST Laravel → MySQL.
Recherche publique en une requête : GET /api/reputation?type={type}&valeur={valeur} → synthèse agrégée.
Aucun signalement individuel, description, identité ou justification de modération n’est public. Aucun score n’est requis.

## Trois niveaux d’accès

| Niveau | Périmètre |
|---|---|
| Public | Inscription/connexion proposées comme points d’entrée ; recherche et synthèse agrégée |
| Authentifié | Dépôt du formulaire structuré sans téléversement et suivi de ses propres signalements |
| Protégé par permission | Modération : examen et décision réservés au modérateur habilité (A07–A09). Administration : comptes et rôles, responsabilité distincte (A10/A11 futures). |

Le modérateur examine les signalements ; l’administrateur gère les comptes et rôles. Le rôle administrateur seul n’autorise pas la modération. Interdire l’examen de son propre signalement côté backend.
La gestion minimale du rôle de modérateur est nécessaire. Les comptes de démonstration et rôles peuvent être préparés sans interface administrative complète ; méthode À DÉCIDER.

## Traitement et stockage

Trois statuts : EN_ATTENTE, VALIDE, REJETE. Le backend contrôle le formulaire structuré et les critères de modération, conserve chaque décision justifiée et calcule les agrégats des seuls VALIDE.
Le modèle du noyau contient Utilisateur, Rôle, Élément, Signalement, Catégorie, Décision de modération.
L’historique de Décision de modération assure la traçabilité ; aucun journal d’audit technique général obligatoire.
L’interface de modération et son articulation au client restent techniquement À DÉCIDER.

## Évolutions possibles

Indice numérique et niveau de risque après formule validée ; contestation ; EN_EXAMEN, A_COMPLETER, RETIRE ; journal d’audit technique général ; interface générale d’historique ; administration avancée ; ouverture API tierce. Tous restent hors noyau.

## Prérequis futurs et choix ouverts

État actualisé le 24.09.2026 : Laragon et les outils PHP/Composer/MySQL ont été vérifiés selon la transmission d’Ana ; leurs versions et la différence entre terminal Laragon et PowerShell Windows sont consignées dans la mémoire commune. Ce constat ne vaut ni création de Laravel ScamShield ni test du POC. Version Laravel de c132 et version cible ScamShield restent à vérifier/décider.

À DÉCIDER : versions, exécution locale et hébergement, mécanisme d’authentification sans le fixer ici, données d’inscription et cycle du compte, préparation/cumul des rôles, sécurité des échanges, origines si applicable, secrets, concurrence, conservation, protections de l’historique, agrégation et stratégie de tests.
Aucun secret à enregistrer dans les documents.

Aucune dépendance installée, base créée, application démarrée ni route testée par cette intervention documentaire.

## Outils et maturité — état documentaire

| Élément | Prévu | Configuré | Développé | Testé | Démontré |
|---|---|---|---|---|---|
| Laravel/PHP, MySQL, serveur web local | Oui | Environnement Laragon validé selon Ana au 24.09 ; projet ScamShield non créé | Aucun code du projet | POC non testé | Non |
| Client web PHP distinct et HTTP/JSON | Oui | Non attesté | Non | Non | Non |
| Postman | Test/documentation API prévus | Non attesté | Collection non créée | Non | Non |
| GitHub | Gestion des versions prévue | Dépôt distant non créé par cette tâche | Sans objet | Non attesté | Non |
| Jeu de démonstration, Mockaroo éventuel | Jeu fictif proposé | Non | Non produit | Non | Non |
| Hébergement externe | Éventuel | À DÉCIDER | Non | Non | Non |

Le contenu du disque ne prouve pas l’absence de logiciels installés sur l’ordinateur ; « non attesté » signifie que leur configuration pour le projet n’a pas été vérifiée.
Avant usage futur : ouvrir/configurer les outils sur l’appareil de développement, disposer des comptes et accès nécessaires pour les services distants, puis documenter les versions. Aucune installation ni création distante n’est faite ici.

## Schéma d’architecture à produire

Vue proposée : utilisateur → navigateur/client PHP → API REST Laravel → MySQL. Interfaces privées de modération/gestion distinguées de l’accès public ; trois niveaux d’accès annotés ; aucune connexion client directe à MySQL.
Montrer les frontières de responsabilité, la circulation HTTP/JSON et les données privées qui restent côté serveur. Annoter « prévu » ; aucune preuve de déploiement.
Postman est un outil de test et GitHub un outil de versionnement, pas des composants métier du parcours public.

## Sécurité, données et documentation futures

Vérifier l’isolation des comptes, les permissions côté serveur, la validation du formulaire, l’interdiction d’auto-examen et la non-divulgation publique. La méthode d’authentification, le chiffrement/configuration, les origines autorisées et les secrets restent à définir avant développement.
Le [jeu de données et les tests](tracabilite_acceptation.md) sont proposés, non exécutés.
Le guide d’installation devra décrire prérequis, versions, configuration sans secrets, base, démarrage et vérification ; le guide d’utilisation devra couvrir recherche, dépôt, suivi et modération. Aucun guide ne doit prétendre à des commandes fonctionnelles avant réalisation.

## Répartition technique — consigne du 17.09.2026

Consigne pédagogique officielle communiquée par Ana : « Modéliser sa base de données — Ne pas implémenter en SQL. » Voir DEC-029.

La base de données MySQL sera implémentée au moyen des migrations Laravel et manipulée principalement avec Eloquent, sans script SQL manuel.

| Technologie / mécanisme | Responsabilité prévue |
|---|---|
| Laravel/PHP | Logique applicative et API REST |
| MySQL | Stockage relationnel ; technologie conservée |
| Migrations Laravel écrites en PHP | Création et évolution du schéma physique |
| Eloquent | Modèles représentant les entités, accès aux données et définition des relations |
| Postman | Tests de l’API |

La modélisation conceptuelle reste nécessaire et le modèle existant est conservé. Sa traduction physique interviendra ultérieurement dans les migrations Laravel. Les données de démonstration pourront être préparées avec des factories et seeders Laravel. Aucun script SQL manuel ne sera créé pour construire la base ; les requêtes SQL brutes devront être évitées, sauf instruction pédagogique ultérieure explicite. Laravel produira et exécutera lui-même les instructions nécessaires vers MySQL. Aucun de ces mécanismes n’est implémenté ou exécuté par cette mise à jour documentaire.
## Précision d’architecture du 24.09.2026 — DEC-032

La séparation du client PHP et de l’API Laravel est **logique** à ce stade : le client consomme l’API en HTTP/JSON ; cela ne décide pas de deux projets, deux installations ou deux dépôts. Les expressions « distinct » ou « indépendant » des documents de cadrage doivent être lues dans ce sens tant que l’architecture physique n’est pas confirmée. Aucun accès direct du client à MySQL n’est ajouté.

Les dossiers préparatoires de 02_DEV ne valent pas décision d’emplacement définitif. Vérifier l’arborescence complète et Git du projet officiel, relever la version Laravel de c132, puis arbitrer avec Ana avant création. Ne pas réutiliser les exercices c132/C132demo1 pour ScamShield.

commencer par la table principale ; `signalements` est pressentie. L’ordre et la méthode de création des dépendances restent **À DÉCIDER**, sans supprimer les six entités métier ni produire de SQL manuel.

[Mémoire commune et handoff Claude dans Obsidian](obsidian://open?vault=AMM&file=800_PROJECT%2FESIG%2FESIG_2%2FDC7%2FC732%2F00_Memoire_Commune_ScamShield.md) : environnement, provenance des supports, commandes prévues et points ouverts. Cette précision ne modifie ni le CDC ni le contrat fonctionnel.
