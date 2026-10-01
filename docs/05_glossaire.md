# Glossaire — ScamShield.ch

Version documentaire C1 — 10.09.2026 — Ana Marmy ; rédaction assistée par Codex. Statut : définitions de travail synchronisées avec le CDC v1.2 livré le 17.09.2026.
Définitions de travail proposées, conformes aux décisions métier. Aucun terme ne vaut engagement d’implémentation.

| Terme | Définition |
|---|---|
| Acteur | Rôle externe au système qui interagit avec lui pour atteindre un objectif. |
| Administrateur | Personne responsable des comptes, rôles, autorisations et supervision ; pas automatiquement modérateur. |
| API | Interface permettant à un logiciel d’utiliser les fonctions d’un autre logiciel. |
| API REST | API organisée autour de ressources et des conventions HTTP ; échanges JSON prévus dans ce projet. |
| Authentification | Vérification de l’identité d’un compte lors de la connexion. |
| Autorisation | Vérification du droit d’un compte à réaliser une action donnée. |
| Cahier des charges fonctionnel | Document décrivant le besoin et les comportements attendus, sans confondre ces attentes avec une réalisation. |
| Cas d’utilisation | Description de l’interaction d’un acteur avec le système pour atteindre un objectif. |
| Catégorie | Classe de tentative d’arnaque suspectée, utilisée pour structurer les déclarations et leur synthèse. |
| Contestation | Demande de réexamen d’un signalement ; parcours futur dont les droits et modalités restent à définir. |
| Donnée personnelle | Information se rapportant à une personne identifiée ou identifiable ; définition de travail, sans analyse juridique du traitement. |
| Élément | Numéro de téléphone, adresse e-mail, nom de domaine ou URL recherchée ou concernée par un signalement. |
| Faux positif | Situation dans laquelle un élément légitime est associé à tort à une suspicion ; risque à prendre en compte, pas mesure calculée ici. |
| Indice de risque | Éventuelle valeur numérique future calculée à partir de signalements validés ; hors noyau, non requise pour démontrer le POC, formule à décider ; différente du simple décompte. |
| Journal d’audit | Historique technique d’événements du système ; distinct de l’historique métier des décisions et non obligatoire dans le noyau. |
| Modérateur | Personne habilitée à examiner les signalements d’autres déclarants et à motiver une décision. |
| Niveau de risque | Catégorie lisible éventuellement dérivée d’un indice futur ; hors noyau et non requise, seuils non validés. |
| POC | Proof of Concept : réalisation limitée destinée à démontrer la faisabilité d’un concept. |
| Preuve | Élément apporté à l’appui d’une affirmation ; une déclaration validée par ScamShield.ch n’est pas une preuve juridique de fraude. |
| Règle métier | Contrainte ou principe fonctionnel qui gouverne le comportement attendu du système. |
| Route API | Point d’entrée défini par une méthode HTTP et une URI, avec paramètres et droits. |
| Signalement | Déclaration d’un utilisateur à propos d’un élément et d’un contact suspect. |
| Statut | État de traitement d’un signalement ; distinct de sa catégorie et d’une notation de risque. |
| Utilisateur authentifié | Personne possédant un compte et connectée. |
| Synthèse agrégée | Résultat regroupant les informations autorisées de plusieurs déclarations, sans publier celles-ci individuellement. |
| Nombre de signalements | Décompte de déclarations selon un ensemble explicitement défini ; ne signifie pas nombre de fraudes. |
| Nombre de signalements validés | Décompte des seules déclarations VALIDE ; ni indice de risque ni preuve de fraude. |
| Décision de modération | Trace métier justifiée d’un traitement, comprenant notamment acteur, ancien/nouveau statut et date/heure. |
| Maquette | Représentation préparatoire d’une interface ; ne prouve pas qu’elle est développée. |
| Critère de succès | Appréciation globale de l’atteinte des objectifs du projet. |
| Critère d’acceptation | Condition observable permettant d’accepter le comportement d’une fonction. |
| Test | Procédure permettant de vérifier un critère ; un test documenté n’est pas un test exécuté. |

Références : [règles](06_Regles_Metier.md), [critères et tests](../01_CONCEPTION/tracabilite_acceptation.md).

