# Contrat API provisoire — ScamShield.ch

**Contrat provisoire repris dans l’annexe A « Routes API proposées » du CDC v1.2 livré le 17.09.2026. Il s’agit d’une proposition de conception, pas d’une preuve d’implémentation ; détails techniques à valider.**
Les arbitrages métier sont validés ; URI, formats, codes d’erreur et paramètres techniques ci-dessous restent des propositions. Aucun mécanisme d’authentification n’est défini et aucune route n’est implémentée.

## Neuf routes A01 à A09 du noyau documentaire proposé

| Réf. | Méthode et route proposées | Niveau / permission | Paramètres proposés | Résultats et erreurs possibles |
|---|---|---|---|---|
| A01 | GET /api/reputation?type={type}&valeur={valeur} | Public | type, valeur en query | 200 synthèse, y compris sans signalement ; 422 saisie ; 503 indisponibilité |
| A02 | POST /api/comptes | Public | Données d’inscription, structure À DÉCIDER | 201 création ; 422 données ; réponse compte existant À DÉCIDER |
| A03 | POST /api/session | Public | Données d’authentification, structure À DÉCIDER | 200 connexion ; 401 refus ; 422 données |
| A04 | POST /api/signalements | Authentifié | Formulaire structuré ci-dessous ; déclarant issu de la connexion | 201 EN_ATTENTE ; 401 ; 422 |
| A05 | GET /api/mes-signalements | Authentifié | Compte connecté ; pas de déclarant tiers fourni | 200 liste personnelle ; 401 |
| A06 | GET /api/mes-signalements/{id} | Authentifié, propriétaire | id du signalement | 200 détail privé ; 401 ; 403/404 selon politique À DÉCIDER |
| A07 | GET /api/moderation/signalements | Accès protégé — permission modérateur | Liste à traiter EN_ATTENTE ; pagination À DÉCIDER | 200 liste hors propres signalements ; 401 ; 403 |
| A08 | GET /api/moderation/signalements/{id} | Accès protégé — permission modérateur, autre que déclarant | id du signalement | 200 détail d’examen privé ; 401 ; 403 auto-examen compris ; 404 |
| A09 | POST /api/moderation/signalements/{id}/decisions | Accès protégé — permission modérateur, autre que déclarant | id ; statut_cible VALIDE ou REJETE ; justification | 201 décision conservée ; 401 ; 403 ; 404 ; 422 ; 409 conflit proposé |

A01 remplace les deux étapes de recherche puis réputation. L’ancienne route publique des signalements individuels est supprimée de la proposition : aucun endpoint public de liste ou détail de signalement.
Le modérateur examine les signalements ; l’administrateur gère les comptes et les rôles. Le rôle administrateur seul n’autorise pas la modération. Le terme administratif concerne A10/A11.
Premier consommateur : client ScamShield.ch ; ouverture tierce hors POC.

## A01 — Synthèse publique en une requête

Exemple conceptuel fictif, conforme au format fourni lors de la validation. Les nombres sont des décomptes d’exemple, pas des seuils ou un score. Les codes de catégorie sont illustratifs ; liste définitive À DÉCIDER.

```json
{
  "element": {"type": "telephone", "valeur": "+41791234567"},
  "nombre_signalements_valides": 3,
  "categories_principales": ["faux_support", "demande_paiement"],
  "dernier_signalement_valide": "2026-09-08",
  "message": "Cet élément fait l’objet de signalements validés. Cette information ne constitue pas une preuve juridique de fraude."
}
```

Sans signalement validé :

```json
{
  "element": {"type": "telephone", "valeur": "+41791234567"},
  "nombre_signalements_valides": 0,
  "categories_principales": [],
  "dernier_signalement_valide": null,
  "message": "Aucun signalement validé connu. L’absence de signalement ne signifie pas absence de risque."
}
```

Ne jamais ajouter identifiant de signalement, description libre, identité de déclarant ou justification à ces réponses publiques. Aucun indice numérique ni niveau de risque n’est requis ni retourné dans cette proposition du noyau.
Normalisation, sélection des catégories principales et précision de la date du dernier signalement validé restent À DÉCIDER. La recherche ne crée pas implicitement un élément stocké.

## A02 et A03 — Compte et connexion

Réponse d’inscription proposée :

```json
{"compte_id":"usr-exemple","message":"Compte créé."}
```

Réponse de connexion proposée :

```json
{"authentifie":true,"utilisateur_id":"usr-exemple"}
```

Champs d’inscription, validation du compte et contrat d’authentification restent À DÉCIDER. Aucun cookie, jeton ou protocole de connexion n’est choisi par ces exemples.

## A04 — Formulaire structuré validé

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

Corps JSON conceptuel ; libellés techniques proposés, nature représentée ici par une valeur simple sans trancher définitivement sa cardinalité :

```json
{
  "element": {"type":"telephone","valeur":"+41791234567"},
  "date_contact":"2026-09-08",
  "canal":"appel",
  "categorie_id":"cat-exemple",
  "identite_pretendue":"Support prétendu d’une organisation fictive",
  "nature_demande":"code_securite",
  "description_factuelle":"L’interlocuteur a demandé de lui transmettre un code reçu lors du contact."
}
```

La date de contact est distincte de la date de dépôt. L’identité prétendue est facultative et ne doit pas être présentée comme vérifiée. L’identité du déclarant provient de la connexion ; aucun champ de fichier.
Réponse :

```json
{"signalement_id":"sig-exemple","element_id":"elt-exemple","statut":"EN_ATTENTE"}
```

Rejeter les saisies obligatoires absentes ou invalides. Un doublon même incident/même élément/même utilisateur est rejeté en modération ; détection technique au dépôt éventuelle À DÉCIDER, sans nouvelle règle de quota.

## A05 et A06 — Suivi privé

Liste personnelle proposée :

```json
{"signalements":[{"id":"sig-exemple","statut":"EN_ATTENTE"}]}
```

Liste vide : `{"signalements":[]}`.
Détail personnel proposé :

```json
{
  "id":"sig-exemple",
  "statut":"EN_ATTENTE",
  "element":{"type":"telephone","valeur":"+41791234567"},
  "date_contact":"2026-09-08",
  "canal":"appel",
  "categorie_id":"cat-exemple",
  "nature_demande":"code_securite",
  "description_factuelle":"Description fictive du contact."
}
```

Données privées : accès réservé au déclarant. Le caractère privé permet le suivi, sans rendre ces champs publics. Accès privé à la justification À DÉCIDER.

## A07 et A08 — Examen privé

Liste à traiter :

```json
{"signalements":[{"id":"sig-a-examiner","statut":"EN_ATTENTE"}]}
```

Détail proposé :

```json
{
  "id":"sig-a-examiner",
  "statut":"EN_ATTENTE",
  "element":{"type":"telephone","valeur":"+41791234567"},
  "date_contact":"2026-09-08",
  "canal":"appel",
  "categorie_id":"cat-exemple",
  "identite_pretendue":"Organisation fictive",
  "nature_demande":"code_securite",
  "description_factuelle":"L’interlocuteur a demandé un code de sécurité."
}
```

Contrôler le rôle et interdire l’auto-examen aussi sur l’accès direct. Les informations privées nécessaires à la détection du même incident restent accessibles selon les habilitations à préciser ; aucune exposition publique.

Critères de validation : champs complets, cohérence, comportement objectivement suspect, correspondance élément/contact, absence de doublon même incident/même élément/même utilisateur et absence d’indice manifeste d’abus. Rejeter les déclarations non évaluables car incomplètes, incohérentes, sans rapport avec une tentative d’arnaque, abusives/malveillantes ou doublons. Voir [les règles](../00_STRATEGIE/06_Regles_Metier.md).
Une validation confirme les critères de publication agrégée, pas la fraude.

## A09 — Décision et trace obligatoires

Le corps apporte statut_cible et justification ; le serveur détermine le modérateur connecté, le signalement, l’ancien statut, l’identifiant et la date/heure.

```json
{
  "decision_id":"dec-exemple",
  "signalement_id":"sig-a-examiner",
  "moderateur_id":"usr-moderateur-exemple",
  "ancien_statut":"EN_ATTENTE",
  "nouveau_statut":"VALIDE",
  "justification":"Motivation fictive de conformité aux critères de publication agrégée.",
  "date_heure":"2026-09-10T10:00:00+02:00"
}
```

Le format temporel est proposé. La décision doit être conservée dans l’historique ; aucun journal d’audit général n’est requis. Plusieurs décisions par signalement sont possibles conceptuellement ; modalités de révision et concurrence À DÉCIDER.
Aucune transition du noyau n’utilise d’autre statut que EN_ATTENTE, VALIDE ou REJETE.

## Erreur proposée

```json
{"erreur":{"code":"JUSTIFICATION_REQUISE","message":"Une justification de modération est nécessaire."}}
```

## Routes secondaires et évolutions possibles — hors noyau

| Route envisagée ultérieurement | Accès à définir |
|---|---|
| GET /api/administration/utilisateurs | Administrateur ; interface complète non obligatoire |
| PATCH /api/administration/utilisateurs/{id}/roles | Administrateur ; attribution/cumul À DÉCIDER |
| GET /api/signalements/{id}/historique-moderation | Accès privé habilité À DÉCIDER, jamais public |
| POST /api/signalements/{id}/contestations | Demandeur et procédure À DÉCIDER |

Ces routes ne sont pas nécessaires au POC. La préparation minimale du rôle de modérateur doit être assurée autrement si l’interface administrative n’existe pas.
EN_EXAMEN, A_COMPLETER, RETIRE, journal d’audit technique général et score éventuel sont uniquement des évolutions. Aucun contrat de téléversement.

## Questions techniques ouvertes

À DÉCIDER : mécanisme d’authentification, cycle de compte, données d’inscription, libellés/longueurs/formats et listes définitives, normalisation, cardinalité de nature de demande, agrégation des catégories, sémantique précise de date, pagination, erreurs 403/404 et compte existant, détection technique des doublons, concurrence, cohérence transactionnelle, accès privés à l’historique et conservation. Les arbitrages métier de cette version ne sont plus à décider.

## Catalogue enrichi et traçabilité

Le fichier actuel contient neuf routes du noyau et quatre pistes hors noyau, pas quinze routes actives. L’ancienne recherche à deux étapes et l’exposition publique des signalements ne sont pas réintroduites.
Les identifiants A10–A13 nomment ici les quatre pistes existantes, sans ajouter une fonction au noyau. A12 est secondaire souhaitable ; A10, A11 et A13 sont futures.

### Fiche A01

- **Identifiant :** A01.
- **Méthode HTTP :** GET.
- **URI :** `/api/reputation?type={type}&valeur={valeur}`.
- **Acteur / accès :** Visiteur ; contrôle côté backend.
- **Paramètres :** type et valeur.
- **Corps attendu :** Aucun corps.
- **Exemple JSON :** réponse dans la section A01 du présent document.
- **Codes HTTP et erreurs :** voir ligne A01 du tableau du noyau ; contrat non implémenté.
- **Fonctionnalité :** F01, F02.
- **Cas d’utilisation :** UC01, UC02.
- **Règles métier :** RM03, RM07, RM14–RM16, RM21.
- **Tests proposés :** TA01–TA03.
- **Statut :** Obligatoire ; non développée, non testée, non démontrée.

### Fiche A02

- **Identifiant :** A02.
- **Méthode HTTP :** POST.
- **URI :** `/api/comptes`.
- **Acteur / accès :** Visiteur ; contrôle côté backend.
- **Paramètres :** Données d’inscription À DÉCIDER.
- **Corps attendu :** Objet de données d’inscription, champs À DÉCIDER.
- **Exemple JSON :** réponse dans la section A02 et A03 du présent document.
- **Codes HTTP et erreurs :** voir ligne A02 du tableau du noyau ; contrat non implémenté.
- **Fonctionnalité :** F03.
- **Cas d’utilisation :** UC03.
- **Règles métier :** RM04.
- **Tests proposés :** TA04.
- **Statut :** Obligatoire ; non développée, non testée, non démontrée.

### Fiche A03

- **Identifiant :** A03.
- **Méthode HTTP :** POST.
- **URI :** `/api/session`.
- **Acteur / accès :** Personne possédant un compte ; contrôle côté backend.
- **Paramètres :** Données d’authentification À DÉCIDER.
- **Corps attendu :** Objet d’authentification sans mécanisme fixé.
- **Exemple JSON :** réponse dans la section A02 et A03 du présent document.
- **Codes HTTP et erreurs :** voir ligne A03 du tableau du noyau ; contrat non implémenté.
- **Fonctionnalité :** F03.
- **Cas d’utilisation :** UC04.
- **Règles métier :** RM04, RM11.
- **Tests proposés :** TA05.
- **Statut :** Obligatoire ; non développée, non testée, non démontrée.

### Fiche A04

- **Identifiant :** A04.
- **Méthode HTTP :** POST.
- **URI :** `/api/signalements`.
- **Acteur / accès :** Utilisateur authentifié ; contrôle côté backend.
- **Paramètres :** Formulaire métier validé.
- **Corps attendu :** Objet structuré de A04 ci-dessus ; aucun fichier.
- **Exemple JSON :** réponse dans la section A04 du présent document.
- **Codes HTTP et erreurs :** voir ligne A04 du tableau du noyau ; contrat non implémenté.
- **Fonctionnalité :** F04.
- **Cas d’utilisation :** UC05.
- **Règles métier :** RM01, RM02, RM04, RM05, RM13, RM19.
- **Tests proposés :** TA06–TA08.
- **Statut :** Obligatoire ; non développée, non testée, non démontrée.

### Fiche A05

- **Identifiant :** A05.
- **Méthode HTTP :** GET.
- **URI :** `/api/mes-signalements`.
- **Acteur / accès :** Utilisateur authentifié ; contrôle côté backend.
- **Paramètres :** Compte connecté ; pagination À DÉCIDER.
- **Corps attendu :** Aucun corps.
- **Exemple JSON :** réponse dans la section A05 et A06 du présent document.
- **Codes HTTP et erreurs :** voir ligne A05 du tableau du noyau ; contrat non implémenté.
- **Fonctionnalité :** F05.
- **Cas d’utilisation :** UC06.
- **Règles métier :** RM12, RM21.
- **Tests proposés :** TA09.
- **Statut :** Obligatoire ; non développée, non testée, non démontrée.

### Fiche A06

- **Identifiant :** A06.
- **Méthode HTTP :** GET.
- **URI :** `/api/mes-signalements/{id}`.
- **Acteur / accès :** Propriétaire authentifié ; contrôle côté backend.
- **Paramètres :** id personnel.
- **Corps attendu :** Aucun corps.
- **Exemple JSON :** réponse dans la section A05 et A06 du présent document.
- **Codes HTTP et erreurs :** voir ligne A06 du tableau du noyau ; contrat non implémenté.
- **Fonctionnalité :** F05.
- **Cas d’utilisation :** UC06.
- **Règles métier :** RM12, RM21.
- **Tests proposés :** TA10, TA11.
- **Statut :** Obligatoire ; non développée, non testée, non démontrée.

### Fiche A07

- **Identifiant :** A07.
- **Méthode HTTP :** GET.
- **URI :** `/api/moderation/signalements`.
- **Acteur / accès :** Modérateur ; contrôle côté backend.
- **Paramètres :** File EN_ATTENTE ; pagination À DÉCIDER.
- **Corps attendu :** Aucun corps.
- **Exemple JSON :** réponse dans la section A07 et A08 du présent document.
- **Codes HTTP et erreurs :** voir ligne A07 du tableau du noyau ; contrat non implémenté.
- **Fonctionnalité :** F06.
- **Cas d’utilisation :** UC07.
- **Règles métier :** RM06, RM10, RM11.
- **Tests proposés :** TA12.
- **Statut :** Obligatoire ; non développée, non testée, non démontrée.

### Fiche A08

- **Identifiant :** A08.
- **Méthode HTTP :** GET.
- **URI :** `/api/moderation/signalements/{id}`.
- **Acteur / accès :** Modérateur autre que déclarant ; contrôle côté backend.
- **Paramètres :** id.
- **Corps attendu :** Aucun corps.
- **Exemple JSON :** réponse dans la section A07 et A08 du présent document.
- **Codes HTTP et erreurs :** voir ligne A08 du tableau du noyau ; contrat non implémenté.
- **Fonctionnalité :** F06.
- **Cas d’utilisation :** UC07.
- **Règles métier :** RM08, RM10, RM11.
- **Tests proposés :** TA12, TA15, TA22.
- **Statut :** Obligatoire ; non développée, non testée, non démontrée.

### Fiche A09

- **Identifiant :** A09.
- **Méthode HTTP :** POST.
- **URI :** `/api/moderation/signalements/{id}/decisions`.
- **Acteur / accès :** Modérateur autre que déclarant ; contrôle côté backend.
- **Paramètres :** id.
- **Corps attendu :** statut_cible (VALIDE ou REJETE), justification.
- **Exemple JSON :** réponse dans la section A09 du présent document.
- **Codes HTTP et erreurs :** voir ligne A09 du tableau du noyau ; contrat non implémenté.
- **Fonctionnalité :** F06.
- **Cas d’utilisation :** UC07.
- **Règles métier :** RM07–RM11, RM13, RM22.
- **Tests proposés :** TA13–TA16, TA20–TA23.
- **Statut :** Obligatoire ; non développée, non testée, non démontrée.

### Fiche A10

- **Identifiant :** A10.
- **Méthode HTTP :** GET.
- **URI :** `/api/administration/utilisateurs`.
- **Acteur / accès :** Administrateur ; contrôle côté backend.
- **Paramètres :** Filtres/pagination À DÉCIDER.
- **Corps attendu :** Aucun corps.
- **Exemple JSON :** exemple futur ci-dessous.
- **Codes HTTP et erreurs :** 200 pour consultation/mise à jour ou 201 pour création envisagés ; 401/403 selon accès, 404 ressource absente, 422 données invalides ; choix exacts À VALIDER.
- **Fonctionnalité :** Soutien à F03/F06.
- **Cas d’utilisation :** UC08.
- **Règles métier :** RM11, RM23.
- **Tests proposés :** TA17.
- **Statut :** Futur ; non développée, non testée, non démontrée.

### Fiche A11

- **Identifiant :** A11.
- **Méthode HTTP :** PATCH.
- **URI :** `/api/administration/utilisateurs/{id}/roles`.
- **Acteur / accès :** Administrateur ; contrôle côté backend.
- **Paramètres :** id.
- **Corps attendu :** Attribution de rôles : structure et opérations À DÉCIDER.
- **Exemple JSON :** exemple futur ci-dessous.
- **Codes HTTP et erreurs :** 200 pour consultation/mise à jour ou 201 pour création envisagés ; 401/403 selon accès, 404 ressource absente, 422 données invalides ; choix exacts À VALIDER.
- **Fonctionnalité :** Soutien à F03/F06.
- **Cas d’utilisation :** UC08.
- **Règles métier :** RM11, RM23.
- **Tests proposés :** TA17.
- **Statut :** Futur ; non développée, non testée, non démontrée.

### Fiche A12

- **Identifiant :** A12.
- **Méthode HTTP :** GET.
- **URI :** `/api/signalements/{id}/historique-moderation`.
- **Acteur / accès :** Modérateur habilité ; contrôle côté backend.
- **Paramètres :** id dans le contexte privé autorisé.
- **Corps attendu :** Aucun corps.
- **Exemple JSON :** exemple futur ci-dessous.
- **Codes HTTP et erreurs :** 200 pour consultation/mise à jour ou 201 pour création envisagés ; 401/403 selon accès, 404 ressource absente, 422 données invalides ; choix exacts À VALIDER.
- **Fonctionnalité :** F07.
- **Cas d’utilisation :** UC09.
- **Règles métier :** RM09, RM21, RM22, RM24.
- **Tests proposés :** TA18.
- **Statut :** Secondaire souhaitable ; non développée, non testée, non démontrée.

### Fiche A13

- **Identifiant :** A13.
- **Méthode HTTP :** POST.
- **URI :** `/api/signalements/{id}/contestations`.
- **Acteur / accès :** Demandeur À DÉCIDER ; contrôle côté backend.
- **Paramètres :** id obtenu selon mécanisme futur privé.
- **Corps attendu :** Motif et identité/recevabilité À DÉCIDER.
- **Exemple JSON :** exemple futur ci-dessous.
- **Codes HTTP et erreurs :** 200 pour consultation/mise à jour ou 201 pour création envisagés ; 401/403 selon accès, 404 ressource absente, 422 données invalides ; choix exacts À VALIDER.
- **Fonctionnalité :** F08.
- **Cas d’utilisation :** UC10.
- **Règles métier :** RM17, RM21.
- **Tests proposés :** TA19.
- **Statut :** Futur ; non développée, non testée, non démontrée.


### Exemples des routes hors noyau

A10, liste privée administrative, champs à valider :
```json
{"utilisateurs":[{"id":"usr-exemple"}]}
```

A11, forme indicative seulement, attribution non décidée :
```json
{"utilisateur_id":"usr-exemple","roles":["moderateur"]}
```

A12, historique strictement privé :
```json
{"signalement_id":"sig-exemple","decisions":[{"id":"dec-exemple","ancien_statut":"EN_ATTENTE","nouveau_statut":"VALIDE","justification":"Motivation fictive.","moderateur_id":"usr-exemple","date_heure":"2026-09-10T10:00:00+02:00"}]}
```

A13, réponse conceptuelle sans effet implicite sur le signalement :
```json
{"contestation_id":"cont-exemple","message":"Demande enregistrée selon la procédure future."}
```

## Revue de périmètre

- A01 sert F01/F02 sans doublon réseau imposé.
- A05/A06 et A07/A08 sont des couples liste/détail à objectifs distincts, non des routes publiques supplémentaires.
- A12 peut être différée ou intégrée au contexte privé de modération : mécanisme À VALIDER, conservation obligatoire indépendante.
- A10/A11 dépendent des opérations et du cumul des rôles ; A13 dépend de la recevabilité et du demandeur.
- Aucune route publique de signalements individuels ni divulgation de texte libre. Tout futur champ public supplémentaire exige un arbitrage explicite.
- Aucun téléversement. Aucun endpoint de score autonome. Aucun mécanisme d’authentification choisi.

Références : [fonctions](../00_STRATEGIE/05_Fonctionnalites.md), [UC](use_cases.md), [règles](../00_STRATEGIE/06_Regles_Metier.md), [matrice et tests](tracabilite_acceptation.md).

## Précisions de validation C1

A01 : recherche et synthèse publique ; A02 : création de compte ; A03 : connexion ; A04 : dépôt ; A05 : liste personnelle ; A06 : détail personnel ; A07 : liste de modération ; A08 : détail privé de modération ; A09 : décision. Ces neuf routes constituent le noyau documentaire proposé. A10/A11 sont des routes d’administration futures, A12 un historique avancé souhaitable et A13 une contestation future, tous hors noyau. Aucune nouvelle route n’est créée.

Les critères complémentaires DEC-028 complètent les critères minimaux selon [les règles](../00_STRATEGIE/06_Regles_Metier.md), sans modifier le contrat technique. TA21 reste conditionnel avant décision du mécanisme de détection ; TA23, cité avec A09, contrôle la conformité de l’ensemble du noyau, pas uniquement cette route.

Le suivi personnel A05/A06 reste accessible au modérateur ou à l’administrateur connecté lorsqu’il agit comme déclarant. L’interdiction d’auto-examen concerne A08/A09 et ne supprime pas cet accès propriétaire.
