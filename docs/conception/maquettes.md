# Spécifications des maquettes à produire — ScamShield.ch

Version C1 — 10.09.2026 — Ana Marmy, assistance Codex — spécifications de travail synchronisées avec le CDC v1.2 livré le 17.09.2026 ; validation visuelle à réaliser.
Il s’agit de **spécifications de maquettes**, pas d’interfaces existantes, de captures d’écran ou de maquettes graphiques définitives. Tous les écrans sont à produire.

## M01 — Accueil et recherche

- **Utilisateur :** Visiteur.
- **Objectif :** Saisir un élément.
- **Informations affichées :** Types d’éléments, champ valeur, message de prudence.
- **Actions possibles :** Choisir, saisir, rechercher.
- **États vides :** Champ vide : expliquer la saisie attendue.
- **Messages d’erreur à prévoir :** Format invalide ; service indisponible.
- **Restrictions d’accès :** Public.
- **Fonctionnalité et cas d’utilisation :** F01 / UC01.
- **État :** spécification de travail conforme au périmètre du CDC v1.2, non dessinée et non développée.

## M02 — Résultat et synthèse

- **Utilisateur :** Visiteur.
- **Objectif :** Comprendre les agrégats.
- **Informations affichées :** Élément normalisé, nombre VALIDE, catégories, date et prudence ; aucun détail individuel.
- **Actions possibles :** Nouvelle recherche.
- **États vides :** Zéro validé, aucune date, réserve explicite.
- **Messages d’erreur à prévoir :** Indisponibilité distincte d’un résultat vide.
- **Restrictions d’accès :** Public agrégé seulement.
- **Fonctionnalité et cas d’utilisation :** F02 / UC02.
- **État :** spécification de travail conforme au périmètre du CDC v1.2, non dessinée et non développée.

## M03 — Création de compte et connexion

- **Utilisateur :** Visiteur.
- **Objectif :** Accéder aux fonctions privées.
- **Informations affichées :** Champs du contrat futur ; aucune donnée secrète préremplie.
- **Actions possibles :** Créer le compte, se connecter.
- **États vides :** Champs à renseigner.
- **Messages d’erreur à prévoir :** Saisie invalide ou connexion refusée.
- **Restrictions d’accès :** Public avant connexion ; mécanisme À DÉCIDER.
- **Fonctionnalité et cas d’utilisation :** F03 / UC03, UC04.
- **État :** spécification de travail conforme au périmètre du CDC v1.2, non dessinée et non développée.

## M04 — Formulaire de signalement

- **Utilisateur :** Utilisateur authentifié.
- **Objectif :** Déposer des faits structurés.
- **Informations affichées :** Tous les champs métier de RM04 et formulaire commun ; identité prétendue facultative.
- **Actions possibles :** Saisir, corriger, déposer.
- **États vides :** Aide par champ obligatoire.
- **Messages d’erreur à prévoir :** Champ absent/invalide ; connexion perdue.
- **Restrictions d’accès :** Authentifié ; aucun téléversement.
- **Fonctionnalité et cas d’utilisation :** F04 / UC05.
- **État :** spécification de travail conforme au périmètre du CDC v1.2, non dessinée et non développée.

## M05 — Mes signalements

- **Utilisateur :** Utilisateur authentifié.
- **Objectif :** Suivre ses déclarations.
- **Informations affichées :** Liste personnelle, détail, EN_ATTENTE/VALIDE/REJETE.
- **Actions possibles :** Ouvrir son détail, revenir.
- **États vides :** Aucun signalement déposé.
- **Messages d’erreur à prévoir :** Accès refusé au détail d’autrui.
- **Restrictions d’accès :** Propriétaire ; justification privée selon arbitrage.
- **Fonctionnalité et cas d’utilisation :** F05 / UC06.
- **État :** spécification de travail conforme au périmètre du CDC v1.2, non dessinée et non développée.

## M06 — File de modération

- **Utilisateur :** Modérateur.
- **Objectif :** Sélectionner une déclaration traitable.
- **Informations affichées :** Liste EN_ATTENTE autorisée, hors propres déclarations.
- **Actions possibles :** Ouvrir le détail privé.
- **États vides :** Aucun dossier à traiter.
- **Messages d’erreur à prévoir :** Permission refusée, indisponibilité.
- **Restrictions d’accès :** Modérateur.
- **Fonctionnalité et cas d’utilisation :** F06 / UC07.
- **État :** spécification de travail conforme au périmètre du CDC v1.2, non dessinée et non développée.

## M07 — Examen et décision

- **Utilisateur :** Modérateur.
- **Objectif :** Décider selon les critères et conserver la trace.
- **Informations affichées :** Formulaire, critères, historique nécessaire, justification.
- **Actions possibles :** Valider ou rejeter, saisir motivation.
- **États vides :** Aucun historique antérieur.
- **Messages d’erreur à prévoir :** Auto-examen, justification absente, conflit de traitement.
- **Restrictions d’accès :** Modérateur distinct du déclarant ; pas d’édition libre de l’historique.
- **Fonctionnalité et cas d’utilisation :** F06, F07 / UC07, UC09.
- **État :** spécification de travail conforme au périmètre du CDC v1.2, non dessinée et non développée.

## M08 — Administration des comptes et rôles

- **Utilisateur :** Administrateur.
- **Objectif :** Gérer les habilitations.
- **Informations affichées :** Données nécessaires des comptes, rôles et autorisations à définir.
- **Actions possibles :** Opérations autorisées à préciser.
- **États vides :** Liste vide.
- **Messages d’erreur à prévoir :** Permission ou attribution refusée.
- **Restrictions d’accès :** Interface future ; préparation minimale possible autrement.
- **Fonctionnalité et cas d’utilisation :** Soutien / UC08.
- **État :** spécification de travail conforme au périmètre du CDC v1.2, non dessinée et non développée.

## M09 — Contestation conceptuelle

- **Utilisateur :** Demandeur À DÉCIDER.
- **Objectif :** Demander un réexamen.
- **Informations affichées :** Signalement identifié par mécanisme privé futur, motif, réponse éventuelle.
- **Actions possibles :** Soumettre selon future recevabilité.
- **États vides :** Aucune demande.
- **Messages d’erreur à prévoir :** Non-recevabilité ou accès refusé.
- **Restrictions d’accès :** Futur ; pas de publication implicite de déclaration.
- **Fonctionnalité et cas d’utilisation :** F08 / UC10.
- **État :** spécification de travail conforme au périmètre du CDC v1.2, non dessinée et non développée.


## Principes de représentation proposés

Une hiérarchie lisible, une action principale par étape, des libellés compréhensibles et une distinction claire entre erreur, absence de données et résultat disponible.
Ne pas afficher un feu vert ou le mot « sûr » pour une absence de signalements. Aucun indice numérique nécessaire.
Le canal SMS du formulaire ne correspond pas à une intégration de messagerie.
Tout exemple utilisé dans une future maquette doit être identifié comme fictif et cohérent avec le [jeu de démonstration proposé](tracabilite_acceptation.md).

Les écrans M01/M02 peuvent être deux états d’une même page : aucune deuxième requête artificielle n’est imposée. M03 peut comporter deux formulaires. M07 peut donner accès à l’historique nécessaire sans imposer une interface générale F07 complète.

## Maquettes prioritaires à dessiner

- M01 et M02 : deux états d’une même page de recherche.
- M03 : création de compte et connexion.
- M04 : formulaire de signalement.
- M05 : mes signalements.
- M06 : file de modération.
- M07 : examen et décision.

En pratique, ces priorités peuvent représenter environ six écrans ou vues fortes, M01/M02 partageant la même interface avec deux états. M03 peut regrouper inscription et connexion. Il s’agit d’une recommandation de production, pas de maquettes déjà dessinées.

## Maquettes conceptuelles ou futures

- M08 : administration des comptes et rôles.
- M09 : contestation.

Les neuf spécifications M01–M09 sont conservées ; aucune maquette n’est dessinée pendant cette correction.
