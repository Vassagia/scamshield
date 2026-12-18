# Routes de l'API

L'API échange du JSON. Les routes suivent les conventions REST : l'URI désigne la ressource et le verbe HTTP l'opération. Les routes protégées demandent d'être connecté et, pour la modération, d'avoir le rôle de modérateur.

**État :** les routes du POC sont réalisées et testées : A01 à A09, puis A10 et A11 pour la gestion des rôles. L'historique prévu en A12 est intégré à l'examen d'un signalement (A08), qui renvoie toutes les décisions prises. Ce document sert de documentation des routes, avec la collection Postman.

## Les routes du POC

| Réf. | Verbe et URI | Accès | Ce qu'elle fait | Réponses |
|---|---|---|---|---|
| A01 | `GET /api/reputation?type=…&valeur=…` | Public | Recherche un élément et renvoie sa synthèse | 200 synthèse (même vide) · 422 saisie invalide |
| A02 | `POST /api/comptes` | Public | Crée un compte | 201 créé · 422 données invalides ou compte existant |
| A03 | `POST /api/session` | Public | Se connecter | 200 jeton · 401 identifiants incorrects · 422 |
| — | `DELETE /api/session` | Connecté | Se déconnecter | 204 · 401 |
| A04 | `POST /api/signalements` | Connecté | Dépose un signalement | 201 en attente · 401 · 422 (y compris même incident) |
| A05 | `GET /api/mes-signalements` | Connecté | Liste mes signalements | 200 · 401 |
| A06 | `GET /api/mes-signalements/{id}` | Connecté, propriétaire | Détail d'un de mes signalements | 200 · 401 · 404 |
| A07 | `GET /api/moderation/signalements` | Modérateur | File des signalements en attente, sans les miens | 200 · 401 · 403 |
| A08 | `GET /api/moderation/signalements/{id}` | Modérateur, pas l'auteur | Détail d'un signalement à examiner | 200 · 401 · 403 · 404 |
| A09 | `POST /api/moderation/signalements/{id}/decisions` | Modérateur, pas l'auteur | Enregistre une décision | 201 · 401 · 403 · 404 · 422 |
| A10 | `GET /api/administration/utilisateurs` | Administrateur | Liste les comptes et leurs rôles | 200 · 401 · 403 |
| A11 | `PATCH /api/administration/utilisateurs/{id}/roles` | Administrateur | Attribue ou retire des rôles | 200 · 401 · 403 · 404 · 422 |

Il n'existe **aucune route publique** qui renvoie des signalements individuels.

Le déclarant d'un signalement et l'auteur d'une décision ne sont jamais envoyés par le client : le serveur les déduit du compte connecté.

## A01 — Rechercher un élément *(réalisée)*

`GET /api/reputation?type=TELEPHONE&valeur=079 123 45 67`

La valeur est normalisée, puis son format est contrôlé : un numéro au format international (7 à 15 chiffres), une adresse e-mail, un nom de domaine ou une URL commençant par `http://` ou `https://`. Une saisie invalide renvoie `422` avec un message en français. Si l'élément a des signalements validés :

```json
{
  "element": { "type": "TELEPHONE", "valeur": "+41791234567" },
  "nombre_signalements_valides": 3,
  "categories_principales": [
    { "code": "FAUX_SUPPORT", "libelle": "Faux support technique", "nombre": 2 },
    { "code": "HAMECONNAGE", "libelle": "Hameçonnage (phishing)", "nombre": 1 }
  ],
  "dernier_signalement_valide": "2026-09-08",
  "message": "Cet élément fait l'objet de signalements validés. Cette information ne constitue pas une preuve de fraude."
}
```

Sans signalement validé :

```json
{
  "element": { "type": "TELEPHONE", "valeur": "+41791234567" },
  "nombre_signalements_valides": 0,
  "categories_principales": [],
  "dernier_signalement_valide": null,
  "message": "Aucun signalement validé connu. L'absence de signalement ne signifie pas l'absence de risque."
}
```

- **Catégories principales** : les trois catégories les plus fréquentes parmi les signalements validés, avec leur nombre ; à égalité, dans l'ordre alphabétique du code.
- **Dernier signalement validé** : la date du contact la plus récente parmi les signalements validés.

La réponse ne contient jamais d'identifiant de signalement, de description, d'identité ou de justification. La recherche ne crée pas d'élément en base.

**Donnée externe (RDAP).** Pour un domaine, une URL ou une adresse e-mail, la réponse contient aussi un champ `domaine` : `{ "nom": "exemple.info", "date_creation": "2026-11-02", "age_jours": 10, "source": "RDAP" }`. La date vient du service public RDAP ; elle vaut `null` si le registre ne la publie pas (c'est le cas du registre suisse `.ch`), si le domaine est inconnu ou si le service ne répond pas. Pour un numéro de téléphone, `domaine` vaut `null`.

## A02 et A03 — Compte et connexion *(réalisées)*

**A02 — Créer un compte**

`POST /api/comptes`

```json
{ "name": "Léa Exemple", "email": "lea@exemple.ch", "password": "MotDePasse2026", "password_confirmation": "MotDePasse2026" }
```

Le nom est obligatoire (100 caractères au plus). L'e-mail doit être valide et pas encore utilisé ; il est enregistré en minuscules. Le mot de passe compte au moins 8 caractères, doit être confirmé et est stocké chiffré. Réponse `201` :

```json
{ "utilisateur": { "id": 1, "name": "Léa Exemple", "email": "lea@exemple.ch", "roles": [] } }
```

**A03 — Se connecter**

`POST /api/session` avec `email` et `password`. Réponse `200` :

```json
{ "jeton": "1|Xy…", "utilisateur": { "id": 1, "name": "Léa Exemple", "email": "lea@exemple.ch", "roles": ["MODERATEUR"] } }
```

Le client présente ensuite ce jeton dans l'en-tête `Authorization: Bearer <jeton>` de chaque requête protégée. Des identifiants incorrects renvoient `401` avec le message « Identifiants incorrects. », sans préciser lequel des deux est faux.

**Se déconnecter**

`DELETE /api/session` (connecté) invalide le jeton utilisé et renvoie `204`.

## A04 — Déposer un signalement *(réalisée)*

```json
{
  "element": { "type": "TELEPHONE", "valeur": "079 123 45 67" },
  "date_contact": "2026-09-08",
  "canal": "APPEL",
  "categorie": "FAUX_SUPPORT",
  "identite_pretendue": "Support informatique d'une grande entreprise",
  "nature_demande": "INSTALLATION_LOGICIEL",
  "description": "L'interlocuteur m'a demandé d'installer un logiciel de prise en main à distance."
}
```

Réponse :

```json
{ "id": 42, "statut": "EN_ATTENTE", "element": { "type": "TELEPHONE", "valeur": "+41791234567" } }
```

Valeurs acceptées :
- `type` : `TELEPHONE`, `EMAIL`, `DOMAINE`, `URL` ;
- `canal` : `APPEL`, `SMS`, `EMAIL`, `SITE_WEB` ;
- `nature_demande` : `ARGENT`, `IDENTIFIANTS`, `CODE_SECURITE`, `DONNEES_PERSONNELLES`, `CLIC_LIEN`, `INSTALLATION_LOGICIEL`, `AUTRE` ;
- `categorie` : l'un des onze codes de catégorie.

`identite_pretendue` est facultatif (150 caractères au plus) ; tous les autres champs sont obligatoires. La description compte 2 000 caractères au plus. La date du contact ne peut pas être dans le futur ; elle est différente de la date de dépôt, enregistrée automatiquement. Il n'y a aucun fichier.

La valeur est normalisée et son format contrôlé ; l'élément est créé s'il n'existe pas encore, sinon le signalement est rattaché à l'élément existant. Le déclarant est toujours le compte connecté, et le statut toujours `EN_ATTENTE`, même si le client en envoie un autre. Le même incident (même élément, même date de contact, même compte) renvoie `422` avec le message « Vous avez déjà signalé cet élément pour un contact à cette date. »

## A05 et A06 — Mes signalements *(réalisées)*

```json
{
  "signalements": [
    { "id": 42, "element": { "type": "TELEPHONE", "valeur": "+41791234567" }, "date_contact": "2026-09-08", "statut": "EN_ATTENTE" }
  ]
}
```

La liste (A05) est triée du plus récent au plus ancien. Le détail (A06) reprend tous les champs du formulaire, le statut et la date de dépôt (`depose_le`). Un signalement qui appartient à quelqu'un d'autre renvoie 404, comme s'il n'existait pas : on ne révèle pas son existence.

## A07 et A08 — Examiner *(réalisées)*

La file (A07) a la même forme que la liste personnelle, limitée aux signalements en attente et sans ceux du modérateur connecté. Le détail (A08) reprend tous les champs et les décisions déjà prises. Si le modérateur est l'auteur du signalement, la réponse est 403.

## A09 — Décider *(réalisée)*

```json
{ "nouveau_statut": "VALIDE", "justification": "Récit cohérent, demande d'installation d'un logiciel de prise en main à distance." }
```

`nouveau_statut` vaut `VALIDE` ou `REJETE` ; la justification est obligatoire (2 000 caractères au plus). Une décision qui ne change pas le statut est refusée (`422`). Pour corriger une erreur, on envoie une nouvelle décision : par exemple `REJETE` sur un signalement `VALIDE`. Les trois routes de modération exigent le rôle de modérateur, sinon `403` ; le rôle d'administrateur seul ne suffit pas. Un modérateur reçoit `403` sur son propre signalement.

Le serveur complète la décision avec le modérateur connecté, l'ancien statut, la date et l'heure :

```json
{
  "id": 7,
  "signalement_id": 42,
  "moderateur_id": 3,
  "ancien_statut": "EN_ATTENTE",
  "nouveau_statut": "VALIDE",
  "justification": "Récit cohérent, demande d'installation d'un logiciel de prise en main à distance.",
  "created_at": "2026-09-10T10:00:00+02:00"
}
```

## Format des erreurs

```json
{ "message": "La justification est obligatoire.", "errors": { "justification": ["La justification est obligatoire."] } }
```

C'est le format que Laravel produit par défaut pour les erreurs de validation (code 422).

## Routes pour plus tard

| Réf. | Verbe et URI | Pour |
|---|---|---|
| A12 | `GET /api/signalements/{id}/historique-moderation` | Historique des décisions : finalement intégré à A08, qui renvoie toutes les décisions |
| A13 | `POST /api/signalements/{id}/contestations` | Contester une décision (futur) |

## Correspondances

| Route | Fonctionnalité | Cas d'utilisation | Règles | Tests |
|---|---|---|---|---|
| A01 | F01, F02 | UC01, UC02 | RM03, RM07, RM14–RM16, RM21, RM25 | TA01–TA03 |
| A02 | F03 | UC03 | RM04 | TA04 |
| A03 | F03 | UC04 | RM04, RM11 | TA05 |
| A04 | F04 | UC05 | RM01, RM02, RM04, RM05, RM13, RM19, RM25 | TA06–TA08, TA21 |
| A05 | F05 | UC06 | RM12, RM21 | TA09 |
| A06 | F05 | UC06 | RM12, RM21 | TA10, TA11 |
| A07 | F06 | UC07 | RM06, RM10, RM11 | TA12 |
| A08 | F06 | UC07 | RM08, RM10, RM11, RM24 | TA12, TA15, TA22 |
| A09 | F06 | UC07 | RM07–RM11, RM13, RM22 | TA13–TA16, TA20 |
| A10, A11 | soutien F03/F06 | UC08 | RM11, RM23 | TA17 |
| A12 | F07 | UC09 | RM09, RM21, RM22, RM24 | TA18 |
| A13 | F08 | UC10 | RM21 | TA19 |

## A10 et A11 — Gérer les rôles *(réalisées)*

`GET /api/administration/utilisateurs` renvoie tous les comptes, triés par nom, avec leurs rôles et sans mot de passe. `PATCH /api/administration/utilisateurs/{id}/roles` reçoit la liste complète des rôles du compte, par exemple `{ "roles": ["MODERATEUR"] }` ; une liste vide retire tous les rôles. Les deux routes exigent le rôle d'administrateur, sinon `403` : le rôle de modérateur ne suffit pas. Un administrateur peut se donner le rôle de modérateur (le cumul est autorisé), mais il ne peut pas retirer son propre rôle d'administrateur (`422`), pour qu'il reste toujours quelqu'un capable de gérer les rôles. Un rôle inconnu renvoie `422`, un compte inconnu `404`.

## Collection Postman

Toutes les routes se testent dans Postman (28 requêtes, 49 vérifications) avec la collection `docs/postman/ScamShield.postman_collection.json`. Elle suit le fil d'une démonstration : on recherche un numéro, on se connecte, l'utilisatrice dépose un signalement, le modérateur le valide, et la synthèse publique passe de 0 à 1. Elle montre aussi les refus : une URL mal saisie, un mauvais mot de passe, un dépôt sans être connectée, une décision sans justification, une administratrice sans rôle de modérateur, et un jeton qui ne sert plus après la déconnexion.

Chaque requête porte ses propres tests (onglet Tests) : le code de réponse et le contenu attendu. On la lance en entier avec le Collection Runner. Elle se rejoue sans conflit, car chaque lancement utilise une adresse e-mail et un numéro différents.

Pour qu'elle fonctionne, il faut que l'application soit servie (Apache via Laragon sur `http://scamshield.test`, ou `php artisan serve` en changeant la variable `baseUrl`) et que les données de démonstration soient chargées.

Un piège rencontré en la construisant : dans une adresse, le signe `+` veut dire « espace ». Chercher `+41791234567` dans l'URL envoie en réalité ` 41791234567`, que l'API refuse. Il faut soit écrire le numéro comme on le saisirait (`079 123 45 67`), soit encoder le `+` en `%2B`.
