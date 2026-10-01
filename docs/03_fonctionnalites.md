# Fonctionnalités — ScamShield.ch

Deuxième mise à jour du 10.09.2026. F01 à F06 constituent le noyau ; F03 regroupe création de compte et connexion. F07 est une fonction avancée souhaitable ; F08 reste conçue pour une évolution potentiellement future. Aucune des deux n’est obligatoire dans le noyau.
La numérotation historique reste traçable : ancienne F01 → F01/F02 ; ancienne F02 → F04 ; ancienne F03 → F05 ; ancienne F04 → F06.

## Formulaire structuré commun à F04 et F06

| Information métier | Obligation / valeurs validées |
|---|---|
| Type de l’élément | Obligatoire : numéro de téléphone, adresse e-mail, nom de domaine ou URL |
| Valeur de l’élément | Obligatoire |
| Date du contact | Obligatoire |
| Canal | Obligatoire : appel, SMS, e-mail ou site web |
| Catégorie de l’arnaque suspectée | Obligatoire ; liste définitive À DÉCIDER |
| Identité prétendue de l’interlocuteur | Facultative ; identité déclarée, non vérifiée |
| Nature de la demande suspecte | Obligatoire : argent, identifiants, code de sécurité, données personnelles, clic sur un lien, installation d’un logiciel ou autre |
| Description factuelle | Obligatoire |

Aucun champ de téléversement : ni fichier justificatif ni capture dans le POC.
Les informations métier ci-dessus sont validées. Longueurs, formats techniques, libellés/listes définitifs et choix simple ou multiple pour la nature de la demande restent À DÉCIDER ; les valeurs validées ci-dessus constituent la base commune.

## F01 — Rechercher un élément

### Compléments de description F01

- **Nom :** F01, selon l’intitulé de la fiche.
- **Catégorie fonctionnelle :** Consultation publique.
- **Valeur ajoutée :** Réduire le nombre d’étapes pour obtenir une information structurée.
- **Acteurs secondaires :** Aucun autre acteur humain nécessaire.
- **Droits d’accès :** Accès public.
- **Étapes d’utilisation :**

1. Ouvrir l’accueil.
2. Choisir téléphone, e-mail, domaine ou URL.
3. Saisir la valeur et demander la recherche.
4. Corriger un format refusé si nécessaire.
5. Lire directement la synthèse F02.

- **Exemple d’utilisation fictif :** Une personne reçoit un appel inattendu et recherche l’élément affiché avant de rappeler.
- **Limites propres à la fonction :** La recherche ne détermine ni l’identité réelle de l’appelant ni la réalité juridique d’une fraude.
- **Références :** [UC01, UC02](../01_CONCEPTION/use_cases.md), [RM03, RM07, RM14–RM16, RM21](06_Regles_Metier.md), [A01](../01_CONCEPTION/api.md), [CA01–CA03 / TA01–TA03](../01_CONCEPTION/tracabilite_acceptation.md).

Les préconditions, données, objectif, acteur principal, résultat, erreurs et priorité ci-dessous complètent cette fiche. Aucun exemple ne provient d’un entretien réel.

- **Acteur principal :** visiteur et acteurs connectés via l’accès public.
- **Objectif :** rechercher un élément et obtenir directement sa synthèse F02, en une seule requête publique.
- **Préconditions :** service accessible.
- **Données nécessaires :** type et valeur.
- **Résultat attendu :** synthèse agrégée de l’élément normalisé.
- **Erreurs / cas particuliers :** format invalide, indisponibilité, aucun signalement validé ; normalisation À DÉCIDER.
- **Priorité :** obligatoire.

## F02 — Consulter la réputation d’un élément (synthèse publique)

### Compléments de description F02

- **Nom :** F02, selon l’intitulé de la fiche.
- **Catégorie fonctionnelle :** Consultation publique.
- **Valeur ajoutée :** Rendre les informations disponibles compréhensibles sans exposer les déclarants.
- **Acteurs secondaires :** Aucun autre acteur humain nécessaire.
- **Droits d’accès :** Public, agrégats seulement.
- **Étapes d’utilisation :**

1. Lire le nombre de signalements validés.
2. Lire les catégories principales et la date disponible.
3. Lire le message de prudence.
4. Si aucune donnée n’existe, ne pas conclure que l’élément est sûr.

- **Exemple d’utilisation fictif :** La réponse contient zéro signalement validé : la personne voit explicitement que cela ne garantit pas l’absence de risque.
- **Limites propres à la fonction :** Qualité dépendante des données validées ; aucune notation obligatoire ni contenu individuel public.
- **Références :** [UC02](../01_CONCEPTION/use_cases.md), [RM07, RM14–RM16, RM21](06_Regles_Metier.md), [A01](../01_CONCEPTION/api.md), [CA02, CA03 / TA02, TA03](../01_CONCEPTION/tracabilite_acceptation.md).

Les préconditions, données, objectif, acteur principal, résultat, erreurs et priorité ci-dessous complètent cette fiche. Aucun exemple ne provient d’un entretien réel.

- **Acteur principal :** visiteur et acteurs connectés via l’accès public.
- **Objectif :** consulter une restitution factuelle, sans notation obligatoire.
- **Préconditions :** recherche F01 ; aucune deuxième recherche par identifiant nécessaire.
- **Données nécessaires :** uniquement agrégats de signalements VALIDE.
- **Résultat attendu :** nombre de signalements validés, catégories principales, date du dernier signalement validé et message de prudence selon les données disponibles. Aucun signalement individuel, description, identité ni justification public.
- **Erreurs / cas particuliers :** absence de données → zéro signalement validé, catégories vides, date absente et réserve explicite ; cela ne signifie pas absence de risque.
- **Priorité :** obligatoire ; fonctionne sans indice numérique ni niveau de risque.

## F03 — Créer un compte et s’authentifier

### Compléments de description F03

- **Nom :** F03, selon l’intitulé de la fiche.
- **Catégorie fonctionnelle :** Comptes et authentification.
- **Valeur ajoutée :** Rattacher les contributions à un compte et permettre un suivi privé.
- **Acteurs secondaires :** Aucun acteur secondaire nécessaire au parcours standard.
- **Droits d’accès :** Inscription/connexion publiques ; contribution réservée après connexion.
- **Étapes d’utilisation :**

1. Ouvrir inscription ou connexion.
2. Fournir les informations requises par le futur contrat.
3. Corriger les erreurs éventuelles.
4. Créer le compte si nécessaire.
5. Se connecter et accéder à ses fonctions autorisées.

- **Exemple d’utilisation fictif :** Une personne souhaite signaler un faux support et crée un compte avant de remplir la déclaration.
- **Limites propres à la fonction :** Mécanisme technique, récupération et confirmation du compte non arrêtés ; pas de garantie d’identité réelle.
- **Références :** [UC03, UC04](../01_CONCEPTION/use_cases.md), [RM04, RM11, RM23](06_Regles_Metier.md), [A02, A03](../01_CONCEPTION/api.md), [CA04, CA05 / TA04, TA05](../01_CONCEPTION/tracabilite_acceptation.md).

Les préconditions, données, objectif, acteur principal, résultat, erreurs et priorité ci-dessous complètent cette fiche. Aucun exemple ne provient d’un entretien réel.

- **Acteur principal :** visiteur ou personne possédant un compte.
- **Objectif :** devenir utilisateur authentifié pour contribuer et suivre ses déclarations.
- **Préconditions :** compte existant pour la connexion.
- **Données nécessaires :** informations d’inscription et d’authentification, détails À DÉCIDER.
- **Résultat attendu :** compte créé, puis connexion permettant les actions autorisées.
- **Erreurs / cas particuliers :** données invalides, compte existant, échec de connexion ; validation de compte, récupération et fin de session À DÉCIDER.
- **Priorité :** obligatoire ; aucun mécanisme technique d’authentification choisi ici.

## F04 — Soumettre un signalement

### Compléments de description F04

- **Nom :** F04, selon l’intitulé de la fiche.
- **Catégorie fonctionnelle :** Gestion des signalements.
- **Valeur ajoutée :** Transformer un récit en informations métier évaluables.
- **Acteurs secondaires :** Modérateur, lors du traitement ultérieur.
- **Droits d’accès :** Utilisateur authentifié ; déclarant lié à la connexion.
- **Étapes d’utilisation :**

1. Ouvrir le formulaire après connexion.
2. Choisir type et valeur de l’élément puis catégorie.
3. Saisir date de contact, canal et nature de la demande.
4. Indiquer facultativement l’identité prétendue.
5. Décrire factuellement le contact.
6. Corriger les erreurs puis confirmer.
7. Lire la confirmation EN_ATTENTE.

- **Exemple d’utilisation fictif :** Une personne décrit qu’un interlocuteur prétendant représenter un support lui a demandé un code de sécurité.
- **Limites propres à la fonction :** Déclaration non vérifiée au dépôt ; pas de pièce jointe ; ne contribue pas avant validation.
- **Références :** [UC05](../01_CONCEPTION/use_cases.md), [RM01, RM02, RM04, RM05, RM13, RM19](06_Regles_Metier.md), [A04](../01_CONCEPTION/api.md), [CA06–CA08 / TA06–TA08](../01_CONCEPTION/tracabilite_acceptation.md).

Les préconditions, données, objectif, acteur principal, résultat, erreurs et priorité ci-dessous complètent cette fiche. Aucun exemple ne provient d’un entretien réel.

- **Acteur principal :** utilisateur authentifié.
- **Objectif :** déposer une déclaration structurée sur un contact suspect.
- **Préconditions :** compte connecté.
- **Données nécessaires :** tous les champs obligatoires du formulaire commun ; identité prétendue facultative. Aucun fichier.
- **Résultat attendu :** déclaration distincte de l’élément, liée au déclarant, au statut EN_ATTENTE ; aucune contribution publique avant validation.
- **Erreurs / cas particuliers :** données manquantes/invalides ou connexion absente → refuser le dépôt. Un doublon du même incident concernant le même élément par le même utilisateur doit être rejeté en modération ; détection technique À DÉCIDER. Plusieurs incidents ou déclarants pour un élément ne sont pas interdits.
- **Priorité :** obligatoire.

## F05 — Consulter ses signalements

### Compléments de description F05

- **Nom :** F05, selon l’intitulé de la fiche.
- **Catégorie fonctionnelle :** Gestion des signalements.
- **Valeur ajoutée :** Donner de la visibilité sur le traitement sans publier la déclaration.
- **Acteurs secondaires :** Aucun autre acteur nécessaire.
- **Droits d’accès :** Utilisateur authentifié, propriétaire uniquement.
- **Étapes d’utilisation :**

1. Se connecter.
2. Ouvrir Mes signalements.
3. Consulter la liste ou l’état vide.
4. Ouvrir une déclaration personnelle.
5. Lire les faits déposés et le statut.

- **Exemple d’utilisation fictif :** Après son dépôt, une personne revient voir si sa déclaration est encore EN_ATTENTE ou a été traitée.
- **Limites propres à la fonction :** Accès aux justifications privées à préciser ; aucun accès au suivi d’autrui.
- **Références :** [UC06](../01_CONCEPTION/use_cases.md), [RM12, RM21](06_Regles_Metier.md), [A05, A06](../01_CONCEPTION/api.md), [CA09–CA11 / TA09–TA11](../01_CONCEPTION/tracabilite_acceptation.md).

Les préconditions, données, objectif, acteur principal, résultat, erreurs et priorité ci-dessous complètent cette fiche. Aucun exemple ne provient d’un entretien réel.

- **Acteur principal :** utilisateur authentifié.
- **Objectif :** consulter son suivi personnel privé.
- **Préconditions :** connexion ; aucun dépôt préalable requis.
- **Données nécessaires :** signalements appartenant au compte, formulaire et statut.
- **Résultat attendu :** liste et détail personnels, statuts EN_ATTENTE, VALIDE ou REJETE.
- **Erreurs / cas particuliers :** liste vide explicitée ; accès au détail personnel d’un autre déclarant refusé. Accès privé aux justifications À DÉCIDER ; aucune publicité.
- **Priorité :** obligatoire.

## F06 — Modérer un signalement

### Compléments de description F06

- **Nom :** F06, selon l’intitulé de la fiche.
- **Catégorie fonctionnelle :** Modération et traçabilité.
- **Valeur ajoutée :** Appliquer une base commune et rendre les décisions explicables.
- **Acteurs secondaires :** Déclarant concerné, sans participation directe obligatoire.
- **Droits d’accès :** Modérateur habilité, distinct du déclarant.
- **Étapes d’utilisation :**

1. Ouvrir la file autorisée.
2. Sélectionner une déclaration autre que la sienne.
3. Examiner formulaire et historique nécessaire.
4. Appliquer les critères minimaux actés et les trois critères complémentaires de vigilance de DEC-028.
5. Choisir VALIDE ou REJETE.
6. Saisir une justification.
7. Enregistrer et vérifier la trace du changement.

- **Exemple d’utilisation fictif :** Le modérateur constate que deux déclarations du même utilisateur décrivent le même incident concernant le même élément et rejette le doublon en le motivant.
- **Limites propres à la fonction :** La validation ne certifie pas une fraude ; critères complémentaires de vigilance validés selon DEC-028 ; modalités de révision À DÉCIDER.
- **Références :** [UC07](../01_CONCEPTION/use_cases.md), [RM06–RM11, RM13, RM15, RM22](06_Regles_Metier.md), [A07, A08, A09](../01_CONCEPTION/api.md), [CA12–CA16, CA20–CA23 / TA12–TA16, TA20–TA23](../01_CONCEPTION/tracabilite_acceptation.md).

Les préconditions, données, objectif, acteur principal, résultat, erreurs et priorité ci-dessous complètent cette fiche. Aucun exemple ne provient d’un entretien réel.

- **Acteur principal :** modérateur authentifié.
- **Objectif :** appliquer les critères communs et conserver une décision motivée.
- **Préconditions :** permission de modération, signalement à traiter et déclarant différent du modérateur.
- **Données nécessaires :** formulaire structuré, critères ci-dessous, ancien et nouveau statuts, justification, modérateur, identifiant et date/heure de décision.
- **Résultat attendu :** VALIDE ou REJETE, décision enregistrée dans l’historique. Seuls les VALIDE contribuent à la synthèse.
- **Erreurs / cas particuliers :** auto-examen, justification absente, droit insuffisant → refus ; conflit de traitement ou révision → modalités À DÉCIDER.
- **Priorité :** obligatoire, conservation de l’historique comprise.

### Critères communs de modération

Pour valider, le modérateur vérifie :
1. la complétude des champs obligatoires ;
2. la cohérence des informations entre elles ;
3. la description d’un comportement objectivement suspect ;
4. la correspondance entre l’élément signalé et le contact décrit ;
5. l’absence de doublon du même incident concernant le même élément déposé par le même utilisateur ;
6. l’absence d’indice manifeste d’utilisation abusive.

Un comportement suspect peut notamment comprendre une demande d’argent, d’identifiants ou de codes, de données personnelles, une invitation à cliquer sur un lien, une demande d’installation de logiciel ou une usurpation apparente d’identité ou d’organisation. Le contexte factuel doit être examiné : cocher une nature de demande ne suffit pas à valider automatiquement.

Rejeter un signalement incomplet au point de ne pas être évaluable, incohérent, sans rapport avec une tentative d’arnaque, manifestement abusif ou malveillant, ou doublon du même incident concernant le même élément par le même utilisateur.

La validation confirme seulement le respect des critères de publication de ScamShield.ch ; elle ne certifie pas la fraude. « Publication » désigne la contribution à la synthèse agrégée, jamais la publication de la déclaration individuelle.

## Fonction avancée souhaitable et évolution future

### F07 — Consulter une interface générale d’historique

### Compléments de description F07

- **Nom :** F07, selon l’intitulé de la fiche.
- **Catégorie fonctionnelle :** Modération et traçabilité.
- **Valeur ajoutée :** Comprendre les décisions antérieures et faciliter une revue cohérente.
- **Acteurs secondaires :** Administrateur seulement selon habilitations futures à définir.
- **Droits d’accès :** Modérateur : historique nécessaire ; autres habilitations À DÉCIDER ; jamais public.
- **Étapes d’utilisation :**

1. Sélectionner le signalement dans un contexte privé autorisé.
2. Ouvrir son historique.
3. Lire ancien/nouveau statut, justification, auteur et date.
4. Revenir au traitement ; aucune modification d’historique implicite.

- **Exemple d’utilisation fictif :** Avant un réexamen futur, le modérateur consulte la justification précédente.
- **Limites propres à la fonction :** Interface générale avancée souhaitable ; conservation obligatoire même sans cette interface ; pas d’accès public.
- **Références :** [UC09](../01_CONCEPTION/use_cases.md), [RM09, RM21, RM22](06_Regles_Metier.md), [A12 (secondaire)](../01_CONCEPTION/api.md), [CA18 / TA18](../01_CONCEPTION/tracabilite_acceptation.md).

Les préconditions, données, objectif, acteur principal, résultat, erreurs et priorité ci-dessous complètent cette fiche. Aucun exemple ne provient d’un entretien réel.

- **Acteur principal :** personne habilitée, droits À DÉCIDER.
- **Objectif :** consulter une interface générale des décisions.
- **Préconditions :** habilitation et réalisation future.
- **Données nécessaires :** historique des décisions, déjà conservé dans le noyau.
- **Résultat attendu :** consultation privée autorisée.
- **Erreurs / cas particuliers :** accès refusé, historique vide.
- **Priorité :** avancée souhaitable, hors noyau obligatoire ; ne conditionne pas la conservation de la trace.

### F08 — Contester un signalement

### Compléments de description F08

- **Nom :** F08, selon l’intitulé de la fiche.
- **Catégorie fonctionnelle :** Contestation.
- **Valeur ajoutée :** Prévoir une voie de remise en question sans la confondre avec un retrait automatique.
- **Acteurs secondaires :** Responsable du réexamen À DÉCIDER.
- **Droits d’accès :** Demandeur et conditions À DÉCIDER.
- **Étapes d’utilisation :**

1. Identifier la déclaration selon un mécanisme privé futur.
2. Présenter un motif.
3. Vérifier la recevabilité.
4. Faire instruire par une personne habilitée.
5. Notifier une réponse selon la procédure à valider.

- **Exemple d’utilisation fictif :** Une personne estime qu’un contact légitime a été mal interprété ; ce scénario reste conceptuel.
- **Limites propres à la fonction :** Aucun droit ni délai inventé ; accès à une déclaration non publique à résoudre ; implémentation complète future.
- **Références :** [UC10](../01_CONCEPTION/use_cases.md), [RM17, RM21](06_Regles_Metier.md), [A13 (futur)](../01_CONCEPTION/api.md), [CA19 / TA19 — À VALIDER](../01_CONCEPTION/tracabilite_acceptation.md).

Les préconditions, données, objectif, acteur principal, résultat, erreurs et priorité ci-dessous complètent cette fiche. Aucun exemple ne provient d’un entretien réel.

- **Acteur principal :** demandeur habilité, À DÉCIDER.
- **Objectif :** demander un réexamen.
- **Préconditions :** recevabilité et procédure futures À DÉCIDER.
- **Données nécessaires :** signalement et motif ; identité du demandeur et autres informations À DÉCIDER.
- **Résultat attendu :** instruction et réponse selon une procédure future.
- **Erreurs / cas particuliers :** signalement absent, demande irrecevable ; aucun retrait automatique décidé.
- **Priorité :** évolution prévue, hors implémentation obligatoire.

EN_EXAMEN, A_COMPLETER, RETIRE et le journal d’audit technique général sont également hors noyau.
L’indice numérique et le niveau de risque exigeraient une formule validée ; ils ne sont pas requis.

La préparation minimale du rôle de modérateur est nécessaire. Une interface administrative complète n’est pas obligatoire ; méthode de préparation des comptes de démonstration et rôles À DÉCIDER.

Précisions de validation C1 : voir [les règles](06_Regles_Metier.md) pour DEC-028 et les évolutions non actées. Dans les références CA/TA de F06, TA21 reste conditionnel avant décision du mécanisme de détection ; TA23 est un contrôle de conformité documentaire et technique transversal du noyau, pas un test utilisateur propre à F06.
