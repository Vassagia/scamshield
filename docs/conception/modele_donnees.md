# Modèle de données

Le modèle compte six entités. Elles sont réalisées en MySQL au moyen de migrations Laravel, et manipulées avec des modèles Eloquent.


Le diagramme de classes UML est modélisé dans Astah : `docs/conception/ScamShield_CH_Modele_Classes_v1.0.asta` (image dans `livrables/`). Il reprend les six entités avec leurs attributs, les quatre énumérations (statut, type d'élément, canal, nature de la demande) et les six associations avec leurs multiplicités et le nom des rôles, tels qu'ils sont codés dans les modèles Laravel.
## Vue d'ensemble

```
users ──< role_user >── roles

users ──< signalements >── elements
               │
               ├──── categories
               │
               └──< decisions_moderation >── users (le modérateur)
```

`──<` se lit « un vers plusieurs ». Un utilisateur dépose plusieurs signalements, un élément en reçoit plusieurs, une catégorie en classe plusieurs, et un signalement peut recevoir plusieurs décisions. Un utilisateur peut avoir plusieurs rôles, et un rôle être attribué à plusieurs utilisateurs.


Le diagramme de classes UML est modélisé dans Astah : `docs/conception/ScamShield_CH_Modele_Classes_v1.0.asta` (image dans `livrables/`). Il reprend les six entités avec leurs attributs, les quatre énumérations (statut, type d'élément, canal, nature de la demande) et les six associations avec leurs multiplicités et le nom des rôles, tels qu'ils sont codés dans les modèles Laravel.
## Les tables

### `users` : Utilisateur

C'est la table fournie par Laravel : `id`, `name`, `email` (unique), `password` (chiffré), dates. Je l'adapterai quand les données demandées à l'inscription seront fixées.

### `roles` : Rôle

| Colonne | Type | Remarque |
|---|---|---|
| `id` | entier | clé primaire |
| `code` | texte (50), unique | `MODERATEUR` ou `ADMINISTRATEUR`, utilisé par le programme |
| `libelle` | texte (100) | affiché |
| `description` | texte, facultatif | |
| `created_at`, `updated_at` | date et heure | |

### `role_user` : Attribution des rôles

| Colonne | Type | Remarque |
|---|---|---|
| `user_id` | lien vers `users` | suppression en cascade |
| `role_id` | lien vers `roles` | suppression en cascade |
| `created_at`, `updated_at` | date et heure | date d'attribution |

Clé primaire sur le couple (`user_id`, `role_id`) : un même rôle ne peut pas être attribué deux fois à la même personne.

### `elements` : Élément

| Colonne | Type | Remarque |
|---|---|---|
| `id` | entier | clé primaire |
| `type` | liste : `TELEPHONE`, `EMAIL`, `DOMAINE`, `URL` | |
| `valeur_normalisee` | texte (500), comparaison exacte (`utf8mb4_bin`) | voir la [normalisation](../06_choix_techniques.md#les-éléments-et-leur-normalisation) |
| `created_at`, `updated_at` | date et heure | |

Le couple (`type`, `valeur_normalisee`) est unique : chaque élément n'existe qu'une fois.

### `categories` : Catégorie

| Colonne | Type | Remarque |
|---|---|---|
| `id` | entier | clé primaire |
| `code` | texte (50), unique | par exemple `HAMECONNAGE` |
| `libelle` | texte (100) | par exemple « Hameçonnage (phishing) » |
| `description` | texte, facultatif | |
| `created_at`, `updated_at` | date et heure | |

Les onze catégories sont insérées par un seeder.

### `signalements` : Signalement

| Colonne | Type | Remarque |
|---|---|---|
| `id` | entier | clé primaire |
| `user_id` | lien vers `users` | le déclarant |
| `element_id` | lien vers `elements` | |
| `categorie_id` | lien vers `categories` | une seule catégorie |
| `date_contact` | date | |
| `canal` | liste : `APPEL`, `SMS`, `EMAIL`, `SITE_WEB` | |
| `identite_pretendue` | texte (150), facultatif | ce que l'interlocuteur a prétendu être |
| `nature_demande` | liste : `ARGENT`, `IDENTIFIANTS`, `CODE_SECURITE`, `DONNEES_PERSONNELLES`, `CLIC_LIEN`, `INSTALLATION_LOGICIEL`, `AUTRE` | une seule valeur |
| `description` | texte | |
| `statut` | liste : `EN_ATTENTE`, `VALIDE`, `REJETE` | `EN_ATTENTE` par défaut |
| `created_at`, `updated_at` | date et heure | `created_at` est la date de dépôt |

- **Même incident interdit** : le triplet (`user_id`, `element_id`, `date_contact`) est unique.
- **Suppression bloquée** : impossible de supprimer un utilisateur, un élément ou une catégorie auquel un signalement est rattaché.
- **Index** sur (`element_id`, `statut`), pour la recherche publique.

### `decisions_moderation` : Décision de modération

| Colonne | Type | Remarque |
|---|---|---|
| `id` | entier | clé primaire |
| `signalement_id` | lien vers `signalements` | suppression bloquée |
| `moderateur_id` | lien vers `users` | suppression bloquée |
| `ancien_statut` | liste des trois statuts | |
| `nouveau_statut` | liste des trois statuts | |
| `justification` | texte | obligatoire |
| `created_at` | date et heure | obligatoire, rempli automatiquement |

Pas de colonne `updated_at` : une décision ne se modifie pas. Le modèle `DecisionModeration` refuse aussi toute modification ou suppression.


Le diagramme de classes UML est modélisé dans Astah : `docs/conception/ScamShield_CH_Modele_Classes_v1.0.asta` (image dans `livrables/`). Il reprend les six entités avec leurs attributs, les quatre énumérations (statut, type d'élément, canal, nature de la demande) et les six associations avec leurs multiplicités et le nom des rôles, tels qu'ils sont codés dans les modèles Laravel.
## Ce que la base ne contrôle pas elle-même

Deux règles sont contrôlées par le code de l'application, et prouvées par des tests :
- **un modérateur ne peut pas décider sur son propre signalement** : il faudrait sinon comparer deux tables dans un déclencheur SQL ;
- **le statut d'un signalement ne peut pas être choisi au dépôt** : le champ n'est pas remplissable depuis le formulaire.


Le diagramme de classes UML est modélisé dans Astah : `docs/conception/ScamShield_CH_Modele_Classes_v1.0.asta` (image dans `livrables/`). Il reprend les six entités avec leurs attributs, les quatre énumérations (statut, type d'élément, canal, nature de la demande) et les six associations avec leurs multiplicités et le nom des rôles, tels qu'ils sont codés dans les modèles Laravel.
## Tables techniques de Laravel

Laravel ajoute ses propres tables : `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` et `migrations`. Elles ne font pas partie du modèle métier.


Le diagramme de classes UML est modélisé dans Astah : `docs/conception/ScamShield_CH_Modele_Classes_v1.0.asta` (image dans `livrables/`). Il reprend les six entités avec leurs attributs, les quatre énumérations (statut, type d'élément, canal, nature de la demande) et les six associations avec leurs multiplicités et le nom des rôles, tels qu'ils sont codés dans les modèles Laravel.
## Pour plus tard

Une table de contestations et un journal technique général pourraient s'ajouter sans modifier les six tables existantes.
