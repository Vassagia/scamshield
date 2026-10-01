# Utilisateurs et responsabilités — ScamShield.ch

Deuxième mise à jour du 10.09.2026 après validation humaine.

## Acteurs

- **Visiteur** : recherche et consulte la synthèse publique agrégée sans compte.
- **Utilisateur authentifié** : possède un compte et est connecté ; dépose un formulaire structuré et consulte ses propres signalements.
- **Modérateur** : examine les signalements d’autres utilisateurs, applique les critères communs et enregistre une décision justifiée.
- **Administrateur** : responsabilité de gestion des comptes, rôles et supervision, distincte de la modération. Une interface complète n’est pas obligatoire dans le POC.

## Matrice des droits du noyau

| Action | Visiteur | Utilisateur authentifié | Modérateur | Administrateur |
|---|---|---|---|---|
| Rechercher et consulter la synthèse agrégée | Oui, public | Oui, public | Oui, public | Oui, public |
| Consulter publiquement un signalement individuel ou ses données privées | Non | Non | Non via l’accès public | Non via l’accès public |
| Créer un compte / s’authentifier | Oui | Compte déjà connecté | Compte requis | Compte requis |
| Déposer un signalement structuré | Non sans connexion | Oui | Oui comme utilisateur authentifié | Oui comme utilisateur authentifié |
| Consulter ses propres signalements | Non | Oui | Oui, suivi personnel | Oui, suivi personnel |
| Examiner et décider | Non | Non | Oui, sauf son propre signalement | Pas au titre du seul rôle administrateur |
| Enregistrer une décision justifiée | Non | Non | Obligatoire lors du traitement | Pas au titre du seul rôle administrateur |
| Gérer le rôle de modérateur | Non | Non au titre du seul rôle utilisateur | Non au titre du seul rôle modérateur | Responsabilité de gestion ; préparation des rôles À DÉCIDER |

Les signalements individuels, descriptions, identités et justifications ne sont jamais publics. Le suivi personnel et l’examen de modération sont des accès privés autorisés, distincts de la synthèse publique.
La gestion minimale du rôle de modérateur est nécessaire ; les comptes de démonstration et leurs rôles peuvent être préparés autrement que par une interface administrative complète. Modalités À DÉCIDER.

## Évolutions possibles

Interface générale d’historique, administration avancée, contestation et supervision par journal d’audit technique général : hors noyau. Leurs habilitations restent À DÉCIDER ; aucune exposition publique des justifications n’est autorisée.

## Questions ouvertes

À DÉCIDER : inscription et mécanisme d’authentification, attribution/préparation et cumul des rôles, données d’identité nécessaires à l’examen privé, droits sur l’historique interne, opérations avancées et modalités futures de contestation.

## Personas de conception — validés dans le cadre de C1

Ces profils sont fictifs et servent à concevoir les parcours. Ils ne proviennent pas d’entretiens et ne représentent aucune statistique observée.

| Profil | Contexte | Objectif et besoin | Niveau numérique envisagé | Difficulté | Bénéfice attendu |
|---|---|---|---|---|---|
| P01 — Personne recevant un contact suspect | Un appel ou message inattendu demande une action | Rechercher l’élément et comprendre les informations disponibles avant d’agir | Utilise couramment un navigateur, sans expertise en cybersécurité | Ne sait pas distinguer absence de données et absence de danger | Synthèse courte, prudente, consultable sans compte |
| P02 — Personne souhaitant signaler | Après un contact suspect, souhaite partager des faits | Déposer une déclaration structurée et suivre son examen | Peut créer un compte et remplir un formulaire | Ne sait pas quelles informations sont utiles ; peut confondre impression et faits | Champs guidés, confirmation du dépôt et suivi privé |
| P03 — Modérateur | Examine une file de déclarations | Décider de manière cohérente et justifiée | À l’aise avec une interface de gestion ; formation aux règles à prévoir | Récits incomplets, incohérences, faux positifs, conflits d’intérêts | Informations structurées et historique nécessaire à la décision |

L’administrateur reste un acteur de responsabilité ; aucun persona supplémentaire n’est nécessaire pour décrire la gestion minimale des rôles.

## Quatre parcours principaux validés

### P01-A — Recherche publique

1. Ouvrir l’accueil.
2. Choisir le type et saisir l’élément reçu.
3. Lancer la recherche.
4. Lire la synthèse et son message de prudence.
5. En l’absence de données, comprendre que l’élément n’est pas déclaré sûr.

Références : F01/F02, UC01/UC02, A01, TA01–TA03.

### P02-A — Compte et dépôt

1. Ouvrir la création de compte ou la connexion.
2. Obtenir une connexion autorisée.
3. Renseigner le formulaire métier et les faits.
4. Corriger les champs signalés comme invalides.
5. Confirmer le dépôt et voir EN_ATTENTE, sans effet public immédiat.

Références : F03/F04, UC03–UC05, A02–A04, TA04–TA08.

### P02-B — Suivi personnel

1. Se connecter.
2. Ouvrir « Mes signalements ».
3. Lire la liste ou l’état vide.
4. Ouvrir un de ses signalements et lire son statut.
5. Ne pas accéder au suivi privé d’un autre utilisateur.

Références : F05, UC06, A05/A06, TA09–TA11.

### P03-A — Modération

1. Se connecter avec le rôle requis.
2. Ouvrir la file autorisée.
3. Examiner une déclaration d’un autre utilisateur.
4. Consulter l’historique nécessaire dans le périmètre privé autorisé.
5. Appliquer les critères, saisir une justification et décider.
6. Vérifier que la décision et son changement de statut sont conservés.

Références : F06/F07, UC07/UC09, A07–A09/A12, TA12–TA16/TA18. L’interface générale F07 reste distincte de la trace nécessaire au traitement.

### P02-C — Contestation conceptuelle

1. Une personne habilitée identifie le signalement à contester.
2. Elle expose son motif.
3. Une personne habilitée examine la demande et motive une réponse.
4. Les conséquences éventuelles sont appliquées selon une règle future.

Acteurs, identification d’un signalement non public, recevabilité et effets restent À DÉCIDER. Aucun accès public aux déclarations n’est déduit de ce parcours.
Références : F08, UC10, A13, TA19 — évolution, non implémentée.

Les [maquettes à produire](../01_CONCEPTION/maquettes.md) détaillent les écrans correspondants.
