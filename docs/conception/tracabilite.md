# Traçabilité, acceptation et futurs tests — ScamShield.ch

Synchronisation du 17.09.2026 — **Référence fonctionnelle : CDC v1.2 validé, livré et figé**. Les protocoles restent des descriptions de tests futurs.
Les critères CA01–CA23 sont repris dans le CDC v1.2 ; la matrice et les protocoles TA restent la documentation de travail détaillée, avec les conditions d’exécution ci-dessous. Aucune exécution, aucun résultat obtenu ni test automatisé n’existe. Les prérequis techniques encore ouverts doivent être décidés avant les vérifications concernées.

## Matrice de traçabilité

Les besoins B sont des identifiants de conception, pas des conclusions d’entretien. Leur registre est dans [le besoin](../00_STRATEGIE/02_Besoin_Probleme.md).
Toutes les lignes ont le statut d’implémentation **Non développé / non testé / non démontré**.

| Besoin | Fonction | Acteur | UC | RM | Entité | API | Acceptation | Test ou contrôle | Priorité |
|---|---|---|---|---|---|---|---|---|---|
| B01 — Comprendre un contact suspect | F01, F02 | Visiteur | UC01, UC02 | RM03, RM07, RM14, RM15, RM16, RM21 | Élément, Signalement, Catégorie | A01 | CA01–CA03 | TA01–TA03 | Obligatoire |
| B02 — Créer un compte et accéder aux fonctions nécessitant une authentification | F03 | Visiteur / utilisateur authentifié | UC03, UC04 | RM04 | Utilisateur, Rôle | A02, A03 | CA04, CA05 | TA04, TA05 | Obligatoire |
| B03 — Déclarer des faits structurés | F04 | Utilisateur authentifié | UC05 | RM01, RM02, RM04, RM05, RM13, RM19 | Élément, Signalement, Catégorie, Utilisateur | A04 | CA06–CA08 | TA06–TA08 | Obligatoire |
| B04 — Suivre ses propres déclarations | F05 | Utilisateur authentifié | UC06 | RM12, RM21 | Signalement, Élément, Utilisateur | A05, A06 | CA09–CA11 | TA09–TA11 | Obligatoire |
| B05 — Examiner et tracer une décision | F06 | Modérateur | UC07 | RM06–RM11, RM13, RM22 | Signalement, Décision de modération, Utilisateur, Rôle | A07, A08, A09 | CA12–CA16, CA20–CA23 | TA12–TA16, TA20–TA23 | Obligatoire |
| B06 — Maîtriser les autorisations | Aucune F dédiée ; capacité de soutien | Administrateur | UC08 | RM11, RM23 | Utilisateur, Rôle | A10, A11 (interface future) | CA17 | TA17 | Préparation minimale obligatoire ; interface future |
| B07 — Relire un historique de modération | F07 | Modérateur habilité | UC09 | RM09, RM21, RM22 | Décision de modération, Signalement | A12 | CA18 | TA18 | Souhaitable ; conservation obligatoire via F06 |
| B08 — Demander un réexamen | F08 | Demandeur À DÉCIDER | UC10 | RM17, RM21 | Contestation future, Signalement | A13 | CA19 — À VALIDER | TA19 — conditionnel | Futur |

## Critères d’acceptation du CDC et protocoles de travail

Chaque CAxx correspond au résultat attendu de TAxx. Résultat obtenu pour tous : **Non exécuté**. Les préconditions seront matérialisées dans un jeu fictif, sans données de victimes réelles.

| CA / TA | Objet | Préconditions / données | Action | Résultat attendu vérifiable |
|---|---|---|---|---|
| CA01 / TA01 | Rechercher | Sans connexion, jeu fictif avec VALIDE | Saisir type et valeur puis rechercher | Une synthèse agrégée est retournée en une requête ; aucun identifiant intermédiaire à rechercher. |
| CA02 / TA02 | Résultat vide | Aucun VALIDE pour l’élément | Rechercher l’élément | Nombre validé zéro, catégories vides, date absente et réserve sur l’absence de risque. |
| CA03 / TA03 | Confidentialité et prudence | Signalements avec champs privés et différents statuts | Lire réponse publique et écran | Aucun signalement individuel, description, identité, justification ni certification de fraude ; seuls agrégats VALIDE. |
| CA04 / TA04 | Inscription | Données de compte conformes au contrat futur | Créer un compte ; essayer aussi des données invalides | Création conforme ou erreur compréhensible ; détails d’authentification À VALIDER avant exécution. |
| CA05 / TA05 | Connexion | Compte de démonstration valide et données invalides | Essayer une connexion valide puis invalide | Accès autorisé après succès ; connexion refusée en cas d’échec. |
| CA06 / TA06 | Dépôt anonyme interdit | Aucune connexion | Envoyer le formulaire de signalement | Dépôt refusé et aucune déclaration créée. |
| CA07 / TA07 | Formulaire incomplet | Utilisateur connecté | Omettre successivement un champ métier obligatoire | Erreur compréhensible et aucun dépôt invalide ; identité prétendue peut être omise. |
| CA08 / TA08 | Création en attente | Formulaire structuré complet, compte connecté | Déposer puis rechercher publiquement l’élément | Création EN_ATTENTE ; aucune influence sur la synthèse. |
| CA09 / TA09 | Liste personnelle | Compte avec déclarations puis compte sans déclaration | Ouvrir Mes signalements | Uniquement ses déclarations ; état vide explicite lorsque nécessaire. |
| CA10 / TA10 | Détail personnel | Compte propriétaire d’une déclaration, y compris modérateur ou administrateur agissant comme déclarant | Ouvrir son détail | Formulaire et statut personnels consultables dans l’accès privé. |
| CA11 / TA11 | Isolation des comptes | Deux comptes distincts | Demander le détail personnel de l’autre compte | Accès refusé, sans contenu privé ; politique 403/404 À VALIDER. |
| CA12 / TA12 | File de modération | Modérateur connecté avec signalements d’autres personnes et un propre | Ouvrir file et détail autorisé | File traitable EN_ATTENTE ; propres signalements non examinables. |
| CA13 / TA13 | Validation motivée | Signalement répondant aux critères, modérateur différent | Valider avec justification | VALIDE, trace complète conservée et contribution à la synthèse. |
| CA14 / TA14 | Rejet motivé | Signalement ne répondant pas aux critères | Rejeter avec justification puis rechercher | REJETE conservé dans le suivi privé ; aucune contribution publique. |
| CA15 / TA15 | Interdiction d’auto-examen | Compte modérateur également déclarant | Demander directement le détail de modération A08 et la décision A09 sur son signalement | Examen et décision interdits, sans contournement par URL ; le détail personnel A06 reste autorisé au déclarant connecté. |
| CA16 / TA16 | Historique obligatoire | Décision réalisée | Vérifier les données persistées de la décision | Identifiant, signalement, modérateur, ancien/nouveau statuts, justification et date/heure conservés ; pas de journal général requis. |
| CA17 / TA17 | Rôles minimaux | Comptes de démonstration avec habilitations distinctes | Essayer la modération sans rôle puis avec rôle | Refus sans habilitation ; rôle administrateur seul ne donne pas le droit de modérer. Préparation technique À VALIDER. |
| CA18 / TA18 | Consultation d’historique | F07 réalisée, modérateur habilité | Consulter l’historique nécessaire puis tenter un accès public | Consultation privée autorisée et aucun accès public ; interface générale conditionnelle. |
| CA19 / TA19 | Contestation conceptuelle | Procédure et acteur futurs validés | Déposer et instruire une contestation selon ce futur contrat | Résultat conforme à la procédure validée ; aucun retrait automatique présumé. Test non exécutable avant arbitrage. |
| CA20 / TA20 | Justification obligatoire | Modérateur habilité | Valider ou rejeter sans justification | Décision refusée ; état et historique non faussement actualisés. |
| CA21 / TA21 | Doublon — Conditionnel avant décision du mécanisme de détection | Critères techniques du même incident définis ; même incident/même élément/même utilisateur, incidents distincts et utilisateurs distincts | Examiner ces situations après définition du mécanisme | Doublon du même incident concernant le même élément par le même utilisateur rejeté ; incidents distincts ou utilisateurs distincts sur le même élément non assimilés à un doublon. |
| CA22 / TA22 | Critères de modération | Cas fictifs complet, incohérent, hors sujet, abusif, non évaluable, risque de faux positif, conflit d’intérêts et faits précis ou potentiellement vérifiables | Examiner chaque cas selon DEC-024/RM08 et les trois critères complémentaires DEC-028 | Décision justifiée appréciant tout le contexte ; aucun critère complémentaire ne suffit isolément, aucun fichier exigé, aucune certification de fraude. |
| CA23 / TA23 | Contrôle de conformité documentaire et technique du noyau | Documentation validée, modèle de données, contrat API, POC et démonstration finale disponibles | Comparer ces cinq éléments | Trois statuts seulement ; aucun téléversement ; six entités obligatoires ; neuf routes A01–A09 du noyau ; synthèse utilisable sans score ; aucune fonctionnalité future présentée comme réalisée. |

## Jeu de démonstration proposé

Prévoir un compte déclarant, un second compte, un modérateur habilité, des éléments sans signalement et des déclarations EN_ATTENTE, VALIDE et REJETE. Utiliser plusieurs catégories, un cas de doublon même incident/même élément/même utilisateur, un propre signalement du modérateur et des récits fictifs cohérents ou invalides.
Les identifiants et volumes restent À DÉCIDER. Des numéros ou adresses d’exemple ne doivent pas conduire à contacter des personnes réelles. Mockaroo est une possibilité, pas un outil déjà utilisé.

## Exécution future

1. Stabiliser les formats, l’authentification, les jeux et les résultats attendus.
2. Préparer un environnement de test isolé.
3. Exécuter les cas applicables via interface et API ; Postman prévu, non configuré.
4. Noter environnement, date, exécutant, résultat obtenu, statut et preuve.
5. Comparer aux critères ; documenter les anomalies et corrections.
6. Ne marquer réussi qu’après constat, et ne pas compter TA18/TA19 comme réalisés si leurs fonctions restent différées.

Ces étapes ne sont pas exécutées par cette consolidation. Aucun objectif de charge ou durée chiffrée n’est inventé. Tests de performance, compatibilité, sauvegarde et sécurité complémentaire : périmètre À DÉCIDER.

B02 couvre la création du compte, l’authentification, l’accès aux fonctions privées et le rattachement des signalements à un utilisateur identifié par le système. Cette identification porte sur le compte ; elle ne signifie pas que l’identité civile réelle de la personne est vérifiée.

## Reclassements et conditions d’exécution

**TA21 — Conditionnel avant décision du mécanisme de détection.** CA21 conserve la règle validée RM02/RM13. TA21 ne sera exécutable qu’après définition des critères techniques permettant d’identifier un même incident. Aucune comparaison naïve du texte libre n’est imposée. Plusieurs incidents concernant le même élément ou les signalements de plusieurs utilisateurs concernant cet élément ne sont pas assimilés à un doublon.

**TA23 — Contrôle de conformité documentaire et technique du noyau.** CA23 exprime la conformité attendue ; TA23 décrit sa vérification transversale, conservée sous le même identifiant. Il ne constitue pas principalement un test fonctionnel réalisé par un utilisateur. La référence depuis B05/F06/UC07/A09 est conservée comme point de rattachement, mais le contrôle porte sur tout le noyau. Il sera réalisé par comparaison entre documentation validée, modèle de données, contrat API, comportement du POC et démonstration finale. La présente correction documentaire ne vaut pas exécution de TA23 : le POC et la démonstration n’existent pas encore.

Le risque de faux positif, le conflit d’intérêts et la présence d’éléments factuels suffisamment précis ou potentiellement vérifiables sont des critères complémentaires de vigilance validés (DEC-028). Ils complètent les critères minimaux DEC-024/RM08 sans les remplacer. Aucun ne suffit isolément à valider une déclaration : le modérateur apprécie l’ensemble du contexte. « Vérifiable » n’exige aucune preuve téléversée ; aucun fichier justificatif n’est ajouté au POC. Le conflit d’intérêts inclut au minimum l’auto-examen déjà interdit.

Le score ou la réputation du compte déclarant, l’utilisation automatique du comportement historique du compte, un nombre minimal de signalements concordants, un seuil de corroboration et un score de crédibilité restent des évolutions non actées. Ils demanderaient davantage de données et risqueraient d’introduire des biais ou une fausse objectivité.

## Matrice de principe exigence-preuve — 24.09.2026

Adoptée par Ana selon DEC-033. Cette vue prolonge la matrice existante ; elle ne remplace ni les besoins, fonctions, UC, règles, CA ni protocoles TA.

**Exigence → Réalisation → Test réel → Preuve → Documentation → Statut**

| Exigence existante | Réalisation | Test réel | Preuve | Documentation | Statut au 24.09.2026 |
|---|---|---|---|---|---|
| F01/F02 — recherche et synthèse publique | Non développée | TA01–TA03 prévus, non exécutés | Aucune preuve d’exécution | F01/F02, UC01/UC02, A01, CA01–CA03 | Spécifié ; non réalisé/non testé |
| F03 — compte et authentification | Non développée | TA04/TA05 prévus, non exécutés | Aucune preuve d’exécution | F03, UC03/UC04, A02/A03 | Spécifié ; mécanisme technique à décider |
| F04 — dépôt structuré | Non développée | TA06–TA08 prévus, non exécutés | Aucune preuve d’exécution | F04, UC05, A04 | Spécifié ; non réalisé/non testé |
| F05 — suivi personnel privé | Non développée | TA09–TA11 prévus, non exécutés | Aucune preuve d’exécution | F05, UC06, A05/A06 | Spécifié ; non réalisé/non testé |
| F06 — modération et trace | Non développée | TA12–TA16, TA20–TA22 prévus ; TA21 conditionnel | Aucune preuve d’exécution | F06, UC07, A07–A09, RM | Spécifié ; non réalisé/non testé |
| Préparation des rôles minimaux | Non réalisée | TA17 prévu, non exécuté | Aucune preuve d’exécution | RM11/RM23, UC08 ; interface A10/A11 future | Méthode à décider |
| Conformité transversale au noyau | Aucun POC à comparer | TA23 prévu, non exécuté | Aucune preuve d’exécution | CDC v1.2, modèle, API et futur rapport | En attente du POC et de sa démonstration |

F07/A12 restent souhaitables et F08/A13, A10/A11 futurs ; ne pas leur attribuer artificiellement un statut terminé. Les contraintes d’exécution déjà décrites pour TA18/TA19/TA21 sont conservées.

À chaque exécution future, ajouter la date, l’environnement, la version/commit lorsqu’il existe, l’exécutant, le résultat attendu/obtenu, la preuve et les anomalies. Un test critique doit solliciter le code réel ; il devra échouer si la règle correspondante est rompue. Automatiser les tests disponibles, sans annoncer une CI active avant sa réalisation.

Une case « réussi » exige une observation ; une capture, un protocole écrit ou une réponse d’IA ne suffit pas à prouver une exécution future. La documentation sera confrontée au code. Voir [les dix garde-fous](../00_STRATEGIE/08_Pilotage_Couverture.md) et [Mémoire commune et handoff Claude dans Obsidian](obsidian://open?vault=AMM&file=800_PROJECT%2FESIG%2FESIG_2%2FDC7%2FC732%2F00_Memoire_Commune_ScamShield.md).
