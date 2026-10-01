# Cas d’utilisation et scénarios — ScamShield.ch

Spécifications issues de C1, synchronisées le 17.09.2026 avec le CDC v1.2 validé, livré et figé. Les scénarios détaillés sont validés comme spécifications documentaires, sans attester leur réalisation. Dix UC conservés pour huit fonctionnalités, avec UC08 comme capacité de soutien.
UC01 et UC02 forment un seul parcours public et une seule requête. Le calcul de risque, éventuel et futur, reste interne ; aucun cas autonome de calcul.

## UC01 — Rechercher un élément

- **Identifiant et nom :** UC01 — Rechercher un élément.
- **Objectif :** Rechercher un élément dans le périmètre autorisé.
- **Acteur principal :** Visiteur.
- **Acteurs secondaires :** Aucun.
- **Déclencheur :** Une personne souhaite vérifier un contact.
- **Préconditions :** Service accessible ; type et valeur disponibles.
- **Postconditions :** Synthèse obtenue ou erreur compréhensible ; aucune création implicite de données.
- **Scénario nominal proposé :**

1. Ouvrir la recherche.
2. Choisir le type et saisir la valeur.
3. Demander la recherche.
4. Contrôler et normaliser la valeur.
5. Retourner directement la synthèse UC02.

- **Scénarios alternatifs :** Aucun signalement validé : résultat vide prudent.
- **Scénarios d’erreur :** Format invalide ou service indisponible : informer sans inventer un résultat.
- **Règles métier associées :** [RM03, RM07, RM14, RM16](../00_STRATEGIE/06_Regles_Metier.md).
- **Fonctionnalités associées :** [F01](../00_STRATEGIE/05_Fonctionnalites.md).
- **Données manipulées :** Type et valeur, agrégats.
- **Priorité d’implémentation :** Obligatoire.
- **Traçabilité :** [A01](api.md), [TA01–TA03](tracabilite_acceptation.md).

## UC02 — Consulter la réputation d’un élément

- **Identifiant et nom :** UC02 — Consulter la réputation d’un élément.
- **Objectif :** Consulter la réputation d’un élément dans le périmètre autorisé.
- **Acteur principal :** Visiteur.
- **Acteurs secondaires :** Aucun.
- **Déclencheur :** Retour de la recherche UC01.
- **Préconditions :** Type/valeur recherchés ; accès public.
- **Postconditions :** Synthèse factuelle comprise, sans données individuelles.
- **Scénario nominal proposé :**

1. Recevoir les seuls agrégats de VALIDE.
2. Afficher nombre, catégories et date disponibles.
3. Afficher le message de prudence.
4. Permettre une nouvelle recherche sans étape d’identifiant.

- **Scénarios alternatifs :** Zéro validé : nombre zéro, catégories vides et date absente.
- **Scénarios d’erreur :** Réponse indisponible : ne pas présenter un zéro comme résultat connu.
- **Règles métier associées :** [RM07, RM14–RM16, RM21](../00_STRATEGIE/06_Regles_Metier.md).
- **Fonctionnalités associées :** [F02](../00_STRATEGIE/05_Fonctionnalites.md).
- **Données manipulées :** Élément normalisé et agrégats.
- **Priorité d’implémentation :** Obligatoire.
- **Traçabilité :** [A01](api.md), [TA02, TA03](tracabilite_acceptation.md).

## UC03 — Créer un compte

- **Identifiant et nom :** UC03 — Créer un compte.
- **Objectif :** Créer un compte dans le périmètre autorisé.
- **Acteur principal :** Visiteur.
- **Acteurs secondaires :** Aucun.
- **Déclencheur :** Souhait de contribuer.
- **Préconditions :** Service accessible ; contrat d’inscription à préciser.
- **Postconditions :** Compte créé ou refus explicite.
- **Scénario nominal proposé :**

1. Ouvrir inscription.
2. Fournir les données requises.
3. Contrôler les informations.
4. Créer le compte conforme.
5. Confirmer les suites prévues au contrat.

- **Scénarios alternatifs :** Compte existant : réponse selon politique À DÉCIDER.
- **Scénarios d’erreur :** Données invalides : erreur compréhensible ; création refusée.
- **Règles métier associées :** [RM04](../00_STRATEGIE/06_Regles_Metier.md).
- **Fonctionnalités associées :** [F03](../00_STRATEGIE/05_Fonctionnalites.md).
- **Données manipulées :** Données de compte À DÉCIDER.
- **Priorité d’implémentation :** Obligatoire.
- **Traçabilité :** [A02](api.md), [TA04](tracabilite_acceptation.md).

## UC04 — S’authentifier

- **Identifiant et nom :** UC04 — S’authentifier.
- **Objectif :** S’authentifier dans le périmètre autorisé.
- **Acteur principal :** Personne possédant un compte.
- **Acteurs secondaires :** Aucun.
- **Déclencheur :** Souhait d’accéder aux fonctions privées.
- **Préconditions :** Compte existant.
- **Postconditions :** Connexion et droits établis ou accès refusé.
- **Scénario nominal proposé :**

1. Ouvrir la connexion.
2. Fournir les données d’authentification.
3. Vérifier ces données.
4. Établir l’accès selon les permissions.
5. Ouvrir la fonction souhaitée.

- **Scénarios alternatifs :** Compte déjà connecté : conserver les droits autorisés.
- **Scénarios d’erreur :** Connexion refusée ; récupération/expiration À DÉCIDER.
- **Règles métier associées :** [RM04, RM11](../00_STRATEGIE/06_Regles_Metier.md).
- **Fonctionnalités associées :** [F03](../00_STRATEGIE/05_Fonctionnalites.md).
- **Données manipulées :** Identité du compte et droits.
- **Priorité d’implémentation :** Obligatoire.
- **Traçabilité :** [A03](api.md), [TA05, TA17](tracabilite_acceptation.md).

## UC05 — Soumettre un signalement

- **Identifiant et nom :** UC05 — Soumettre un signalement.
- **Objectif :** Soumettre un signalement dans le périmètre autorisé.
- **Acteur principal :** Utilisateur authentifié.
- **Acteurs secondaires :** Modérateur ultérieurement.
- **Déclencheur :** Demande de dépôt.
- **Préconditions :** Connexion valide.
- **Postconditions :** Signalement EN_ATTENTE lié au déclarant et à l’élément, sans contribution publique.
- **Scénario nominal proposé :**

1. Ouvrir le formulaire structuré.
2. Choisir type, valeur et catégorie.
3. Renseigner date, canal, nature, identité prétendue facultative et faits.
4. Contrôler connexion et champs requis.
5. Enregistrer EN_ATTENTE.
6. Confirmer et proposer le suivi.

- **Scénarios alternatifs :** Identité prétendue omise : dépôt possible si tous les champs obligatoires sont valides.
- **Scénarios d’erreur :** Données manquantes ou connexion absente : refuser ; doublon traité selon RM13.
- **Règles métier associées :** [RM01, RM02, RM04, RM05, RM13, RM19](../00_STRATEGIE/06_Regles_Metier.md).
- **Fonctionnalités associées :** [F04](../00_STRATEGIE/05_Fonctionnalites.md).
- **Données manipulées :** Formulaire métier complet sans fichier.
- **Priorité d’implémentation :** Obligatoire.
- **Traçabilité :** [A04](api.md), [TA06–TA08](tracabilite_acceptation.md).

## UC06 — Consulter ses signalements

- **Identifiant et nom :** UC06 — Consulter ses signalements.
- **Objectif :** Consulter ses signalements dans le périmètre autorisé.
- **Acteur principal :** Utilisateur authentifié.
- **Acteurs secondaires :** Aucun.
- **Déclencheur :** Ouverture du suivi personnel.
- **Préconditions :** Connexion valide.
- **Postconditions :** Liste/détail personnels consultés, sans accès à autrui.
- **Scénario nominal proposé :**

1. Ouvrir Mes signalements.
2. Identifier le compte connecté.
3. Charger uniquement ses déclarations.
4. Lire la liste et ouvrir un détail.
5. Afficher formulaire et statut.

- **Scénarios alternatifs :** Liste vide : expliquer l’absence de dépôt.
- **Scénarios d’erreur :** Accès à la déclaration d’autrui : refuser selon politique 403/404 à valider.
- **Règles métier associées :** [RM12, RM21](../00_STRATEGIE/06_Regles_Metier.md).
- **Fonctionnalités associées :** [F05](../00_STRATEGIE/05_Fonctionnalites.md).
- **Données manipulées :** Signalements personnels et états.
- **Priorité d’implémentation :** Obligatoire.
- **Traçabilité :** [A05, A06](api.md), [TA09–TA11](tracabilite_acceptation.md).

## UC07 — Modérer un signalement

- **Identifiant et nom :** UC07 — Modérer un signalement.
- **Objectif :** Modérer un signalement dans le périmètre autorisé.
- **Acteur principal :** Modérateur.
- **Acteurs secondaires :** Déclarant concerné, hors interaction nominale.
- **Déclencheur :** Sélection d’un signalement à traiter.
- **Préconditions :** Connexion, rôle et déclarant différent.
- **Postconditions :** Décision motivée conservée, VALIDE ou REJETE ; agrégats conformes.
- **Scénario nominal proposé :**

1. Ouvrir la file autorisée.
2. Sélectionner une déclaration.
3. Contrôler l’absence d’auto-examen.
4. Lire formulaire et historique nécessaire.
5. Appliquer les critères minimaux actés et les trois critères complémentaires de vigilance de DEC-028.
6. Décider et justifier.
7. Enregistrer ancien/nouveau statut, modérateur, identifiant et date/heure.
8. Actualiser la contribution à la synthèse.

- **Scénarios alternatifs :** Rejet motivé si critères non satisfaits ; demande de complément seulement dans le parcours avancé non décidé.
- **Scénarios d’erreur :** Auto-examen, justification absente, permission insuffisante : refus ; conflit concurrent À DÉCIDER.
- **Règles métier associées :** [RM06–RM11, RM13, RM15, RM22](../00_STRATEGIE/06_Regles_Metier.md).
- **Fonctionnalités associées :** [F06](../00_STRATEGIE/05_Fonctionnalites.md).
- **Données manipulées :** Signalement, critères, Décision de modération.
- **Priorité d’implémentation :** Obligatoire.
- **Traçabilité :** [A07–A09](api.md), [TA12–TA16, TA20–TA23](tracabilite_acceptation.md).

## UC08 — Gérer les utilisateurs et rôles

- **Identifiant et nom :** UC08 — Gérer les utilisateurs et rôles.
- **Objectif :** Gérer les utilisateurs et rôles dans le périmètre autorisé.
- **Acteur principal :** Administrateur.
- **Acteurs secondaires :** Utilisateur concerné selon opération.
- **Déclencheur :** Besoin de préparer/gérer une habilitation.
- **Préconditions :** Responsabilité d’administration ; mécanisme à définir.
- **Postconditions :** Habilitation conforme ; pas de droit automatique de modération.
- **Scénario nominal proposé :**

1. Identifier le compte.
2. Vérifier l’autorisation de gestion.
3. Consulter les données nécessaires.
4. Appliquer une opération autorisée.
5. Confirmer et contrôler les droits résultants.

- **Scénarios alternatifs :** Préparation des comptes de démonstration autrement que via interface complète.
- **Scénarios d’erreur :** Compte absent, droit insuffisant ou attribution interdite : refuser ; détails À DÉCIDER.
- **Règles métier associées :** [RM11, RM23](../00_STRATEGIE/06_Regles_Metier.md).
- **Fonctionnalités associées :** [Soutien transversal à F03/F06 ; aucune neuvième fonction ajoutée](../00_STRATEGIE/05_Fonctionnalites.md).
- **Données manipulées :** Utilisateur et Rôle.
- **Priorité d’implémentation :** Préparation minimale obligatoire ; interface future.
- **Traçabilité :** [A10, A11](api.md), [TA17](tracabilite_acceptation.md).

## UC09 — Consulter l’historique de modération

- **Identifiant et nom :** UC09 — Consulter l’historique de modération.
- **Objectif :** Consulter l’historique de modération dans le périmètre autorisé.
- **Acteur principal :** Modérateur habilité.
- **Acteurs secondaires :** Autres habilitations À DÉCIDER.
- **Déclencheur :** Besoin de comprendre une décision antérieure.
- **Préconditions :** Contexte privé autorisé ; historique disponible.
- **Postconditions :** Historique nécessaire consulté sans exposition publique.
- **Scénario nominal proposé :**

1. Sélectionner le signalement autorisé.
2. Demander son historique.
3. Contrôler l’habilitation.
4. Afficher les décisions et justifications nécessaires.
5. Revenir au traitement sans modifier l’historique.

- **Scénarios alternatifs :** Historique vide : l’indiquer ; conservation indépendante de l’interface générale.
- **Scénarios d’erreur :** Accès public ou non habilité : refuser.
- **Règles métier associées :** [RM09, RM21, RM22](../00_STRATEGIE/06_Regles_Metier.md).
- **Fonctionnalités associées :** [F07](../00_STRATEGIE/05_Fonctionnalites.md).
- **Données manipulées :** Décisions, statuts, justification et date/heure.
- **Priorité d’implémentation :** Interface avancée souhaitable ; trace obligatoire.
- **Traçabilité :** [A12](api.md), [TA18](tracabilite_acceptation.md).

## UC10 — Contester un signalement

- **Identifiant et nom :** UC10 — Contester un signalement.
- **Objectif :** Contester un signalement dans le périmètre autorisé.
- **Acteur principal :** Demandeur À DÉCIDER.
- **Acteurs secondaires :** Responsable du réexamen À DÉCIDER.
- **Déclencheur :** Désaccord sur un signalement.
- **Préconditions :** Procédure future et mécanisme privé d’identification à valider.
- **Postconditions :** Réponse selon procédure future, aucun retrait automatique présumé.
- **Scénario nominal proposé :**

1. Identifier la déclaration selon un mécanisme futur autorisé.
2. Présenter un motif.
3. Contrôler la recevabilité.
4. Faire instruire la demande.
5. Motiver une réponse et appliquer les effets décidés.

- **Scénarios alternatifs :** Irrecevabilité ou complément selon règles futures À DÉCIDER.
- **Scénarios d’erreur :** Signalement absent ou accès non autorisé : comportement à spécifier sans rendre la déclaration publique.
- **Règles métier associées :** [RM17, RM21](../00_STRATEGIE/06_Regles_Metier.md).
- **Fonctionnalités associées :** [F08](../00_STRATEGIE/05_Fonctionnalites.md).
- **Données manipulées :** Contestation conceptuelle et Signalement.
- **Priorité d’implémentation :** Futur, non obligatoire.
- **Traçabilité :** [A13](api.md), [TA19](tracabilite_acceptation.md).


## Données et critères communs

Le [formulaire et les critères actés](../00_STRATEGIE/06_Regles_Metier.md) sont la référence : type/valeur, date du contact, canal, catégorie, identité prétendue facultative, nature de demande et description factuelle, sans fichier joint.
Les trois critères complémentaires de vigilance validés par DEC-028 ne remplacent pas les critères minimaux. Les trois statuts du noyau demeurent EN_ATTENTE, VALIDE et REJETE.

## Diagrammes Astah à finaliser et valider

Une première génération native v0.1 existe dans ScamShield_CH_Use_Cases_v0.1.asta ; elle n’atteste pas de validation visuelle ou UML par Ana. Frontières à ajouter et revue à mener selon conventions_uml.md. Cible de conception : frontière ScamShield.ch, acteurs externes Visiteur, Utilisateur authentifié, Modérateur, Administrateur ; UC01–UC07 dans la vue du noyau. UC08, UC09 et UC10 dans une vue complémentaire ou une zone clairement annotée « soutien », « souhaitable » ou « futur ».
Associations selon les acteurs ci-dessus ; ne pas utiliser le backend ou MySQL comme acteurs humains. Ne pas supposer une généralisation de rôles tant que leur cumul n’est pas décidé.
Limiter les relations include/extend à des dépendances justifiées ; ne pas dessiner de cas autonome pour calculer le risque. Les scénarios documentent le comportement détaillé.

Traçabilité historique : ancienne recherche UC01 → UC01/UC02 ; ancien dépôt UC02 → UC05 ; ancien suivi UC03 → UC06 ; ancienne modération UC04 → UC07. Les livrables historiques restent inchangés.

Le risque de faux positif, le conflit d’intérêts et la présence d’éléments factuels suffisamment précis ou potentiellement vérifiables sont des critères complémentaires de vigilance validés (DEC-028). Ils complètent les critères minimaux DEC-024/RM08 sans les remplacer. Aucun ne suffit isolément à valider une déclaration : le modérateur apprécie l’ensemble du contexte. « Vérifiable » n’exige aucune preuve téléversée ; aucun fichier justificatif n’est ajouté au POC. Le conflit d’intérêts inclut au minimum l’auto-examen déjà interdit.

RM02/RM13 restent validées : le même utilisateur ne peut pas déposer plusieurs fois le même incident concernant le même élément. Les critères techniques permettant d’identifier ce même incident restent À DÉCIDER ; TA21 est conditionnel avant cette décision. Aucune comparaison naïve du texte libre n’est imposée. Plusieurs incidents concernant le même élément ou les déclarations de plusieurs utilisateurs sur ce même élément ne constituent pas, à eux seuls, un doublon.

Le score ou la réputation du compte déclarant, l’utilisation automatique du comportement historique du compte, un nombre minimal de signalements concordants, un seuil de corroboration et un score de crédibilité restent des évolutions non actées. Ils demanderaient davantage de données et risqueraient d’introduire des biais ou une fausse objectivité.

Les références TA23 d’UC07 renvoient au contrôle de conformité documentaire et technique transversal du noyau, associé à CA23 ; aucun test utilisateur supplémentaire n’est créé.


## Conventions UML

Les conventions de représentation et les limites de la génération Astah sont précisées dans [Conventions UML](conventions_uml.md).

Précision UC06 : un modérateur ou administrateur connecté peut consulter ses propres signalements comme déclarant. UC07 lui interdit en revanche l’auto-examen et la décision sur son propre dépôt.
