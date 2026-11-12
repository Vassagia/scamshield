# Choix techniques

Ce document rassemble les choix que j'ai faits pour réaliser le POC et la raison de chacun. Il décrit l'état actuel du projet.

## Environnement

| Élément | Choix |
|---|---|
| Framework | **Laravel 13** (13.34.0), la version actuelle, la même que pour les exercices du cours C132 |
| PHP | **8.3.30**, fourni par Laragon |
| Base de données | **MySQL 8.4.3**, fourni par Laragon |
| Dépendances | Composer 2.10.2 |
| Versions | Git, dépôt privé `esig-jura/2026-c732-groupe8-scamshield` sur GitHub |
| Lancement local | `php artisan serve`, depuis le dossier `application` |

**Pourquoi Laravel 13 et pas Laravel 10 comme dans les supports.** Laravel 10 ne reçoit plus de correctifs de sécurité. Laravel 13 est la version que j'ai pratiquée en C132. Les différences avec les supports sont connues et faciles à suivre :
- depuis Laravel 11, les routes d'API s'installent avec `php artisan install:api` ;
- les middlewares se configurent dans `bootstrap/app.php` ;
- la base par défaut est SQLite, que j'ai remplacée par MySQL dans le `.env`.

**Pourquoi un seul dépôt pour le code et la documentation.** La documentation doit décrire ce que fait réellement le code. En les gardant ensemble, je peux les comparer à chaque étape. Le dépôt ne contient que le code et les fichiers Markdown ; les documents Word et PDF restent en local.

## Base de données

**Code first, sans SQL écrit à la main.** Les tables sont décrites par des migrations Laravel en PHP, et Laravel génère lui-même le SQL. Les données sont manipulées avec Eloquent.

**Ordre de création.** Une table ne peut faire référence qu'à une table qui existe déjà. J'ai donc créé les tables dans l'ordre de leurs dépendances :

```
users → roles → role_user → elements → categories → signalements → decisions_moderation
```

Le signalement est la table centrale du modèle, mais il dépend de l'utilisateur, de l'élément et de la catégorie : il vient donc après eux.

**Migrations de Laravel conservées.** J'ai gardé les tables fournies par Laravel (`users`, `sessions`, `cache`, `jobs`…). Laravel 13 range les sessions et le cache en base ; les retirer m'aurait obligée à modifier sa configuration sans rien y gagner.

### Les rôles

- Une table `roles` avec deux rôles : `MODERATEUR` et `ADMINISTRATEUR`.
- Une table d'association `role_user`, parce qu'un utilisateur peut **cumuler** plusieurs rôles. C'est nécessaire : je veux que le rôle d'administrateur seul ne donne pas le droit de modérer, ce qui suppose qu'une personne puisse avoir les deux.
- Chaque rôle a un **code** stable, que le programme teste, et un **libellé** affiché, que je peux reformuler sans rien casser.
- Il n'y a pas de rôle « utilisateur » : avoir un compte suffit pour signaler.

### Les éléments et leur normalisation

Chaque élément est enregistré **une seule fois**, sous une forme normalisée. Tous les signalements qui le concernent pointent vers lui, et c'est ce qui permet de les compter dans la synthèse. La normalisation est faite par la classe `App\Services\NormaliseurElement` :

| Type | Règle | Exemple |
|---|---|---|
| Téléphone | Format international : on retire les espaces, points, tirets et parenthèses ; un `00` initial devient `+` ; un numéro commençant par un seul `0` est considéré comme suisse et devient `+41…` | `079 123 45 67` → `+41791234567` ; `0033 6 12…` → `+33612…` |
| E-mail | Espaces retirés, tout en minuscules | ` Info@Banque.CH` → `info@banque.ch` |
| Domaine | Minuscules ; on retire le `www.` initial et le point final | `WWW.Banque-Securite.ch` → `banque-securite.ch` |
| URL | Protocole et domaine en minuscules ; on retire l'ancre (`#…`) et le `/` final ; le chemin et les paramètres restent tels quels, majuscules comprises. Une URL doit commencer par `http://` ou `https://`, sinon elle est refusée | `HTTPS://Site.ch/Login/` → `https://site.ch/Login` |

J'ai écrit ces règles moi-même plutôt que d'utiliser une bibliothèque spécialisée : elles sont courtes, je peux les tester une à une et les expliquer.

Je refuse une URL sans protocole plutôt que d'ajouter `https://` à la place de l'utilisateur, parce que ce serait deviner. Quelqu'un qui veut signaler un site sans adresse précise peut choisir le type « domaine ».

**Domaine et URL restent indépendants.** Beaucoup d'arnaques sont hébergées sur des plateformes légitimes : un faux formulaire sur un service de documents partagés, une page sur un hébergeur gratuit, un lien raccourci. Si chaque URL signalée comptait aussi pour son domaine, ces plateformes finiraient par apparaître comme signalées, ce qui serait faux. Relier les deux pourrait être une évolution, mais il faudrait d'abord traiter ce problème.

**Longueur maximale : 500 caractères.** C'est largement suffisant pour un e-mail (254 caractères au plus) ou un domaine (253), et pour presque toutes les URL. Cette limite me permet de garantir l'unicité directement sur la colonne, dans les limites d'index de MySQL. Une valeur plus longue est refusée.

**Comparaison exacte.** La colonne de la valeur normalisée utilise une collation binaire (`utf8mb4_bin`). Par défaut, MySQL compare sans tenir compte des majuscules, si bien que `/Login` et `/login` auraient été considérées comme identiques. Or ce sont souvent deux pages différentes.

### Les catégories

Une table `categories` avec onze catégories, insérées par un seeder. Le choix d'une table plutôt que d'une liste figée dans le code me permet d'en ajouter une sans migration. Chaque signalement a **une seule** catégorie : la synthèse compte les signalements par catégorie, et une seule catégorie rend ce comptage simple et sans ambiguïté.

### Les signalements

- Les liens vers l'utilisateur, l'élément et la catégorie sont des clés étrangères.
- Le canal, la nature de la demande et le statut sont des listes fermées (`enum`) : la base refuse toute autre valeur.
- **Une seule nature de demande**, celle que l'interlocuteur cherchait à obtenir au final. La synthèse n'utilise pas ce champ, et une seule valeur évite une table supplémentaire.
- **Le statut ne peut pas être choisi au dépôt.** Un signalement est toujours créé « en attente » ; seule la modération peut changer son statut.
- **Même incident** : même utilisateur, même élément, même date de contact. C'est la base de données elle-même qui l'interdit, par une contrainte d'unicité. La limite est assumée : quelqu'un contacté deux fois le même jour par le même numéro ne signale qu'une fois.
- **Suppression bloquée** : on ne peut pas supprimer un utilisateur, un élément ou une catégorie auquel un signalement est rattaché. Un signalement fait partie de l'historique de modération, et je ne veux pas qu'il disparaisse par accident en cascade.
- Un index sur (élément, statut) accélère la recherche publique, qui cherche sans cesse « les signalements validés de tel élément ».

### Les décisions de modération

- Tous les champs sont obligatoires, y compris la justification, la date et l'heure.
- **Une décision est définitive** : l'application refuse de la modifier ou de la supprimer, et la table n'a pas de colonne de mise à jour. Une erreur se corrige par une nouvelle décision, et les deux restent visibles. C'est le principe d'un historique fiable : on ajoute, on n'efface pas.
- Un signalement qui a reçu une décision ne peut plus être supprimé, ni le modérateur qui l'a prise.
- **Un modérateur ne peut pas traiter son propre signalement.** MySQL ne peut imposer cette règle qu'avec un déclencheur SQL, ce que je ne veux pas écrire à la main. Elle sera donc contrôlée dans le code de la modération, et prouvée par un test.

## Recherche et synthèse publique

La recherche normalise la saisie, contrôle son format, puis calcule la synthèse à partir des seuls signalements validés (classe `App\Services\SyntheseElement`). Deux points n'étaient pas définis dans le cahier des charges, je les ai fixés ainsi :

- **les catégories principales** sont les trois plus fréquentes, avec leur nombre de signalements. Trois suffisent à donner une tendance sans transformer la synthèse en statistique détaillée ;
- **la date du dernier signalement validé** est la date du contact la plus récente, pas la date de dépôt ni de validation. C'est l'information utile pour le public : quand cet élément a-t-il été utilisé pour la dernière fois ?

Le contrôle du format reste volontairement simple : un numéro au format international de 7 à 15 chiffres, une adresse e-mail valide, un nom de domaine avec une extension, une URL complète. Il écarte les fautes de frappe évidentes sans prétendre vérifier que l'élément existe.

## API externe : la date de création du domaine (RDAP)

Pour enrichir la recherche avec une donnée qui ne vient pas de ma base, j'interroge le service public **RDAP**, le successeur de WHOIS : chaque registre de noms de domaine y publie en JSON les informations d'enregistrement. Je passe par `rdap.org`, qui transmet la demande au bon registre. Le service est gratuit et ne demande aucune clé.

J'ai choisi la date de création parce qu'un site d'arnaque est souvent un domaine enregistré quelques jours plus tôt. C'est un fait vérifiable que j'affiche tel quel, sans en tirer de note ni de score, ce qui reste cohérent avec le reste de l'application.

- Le domaine interrogé est le domaine enregistré : celui de l'adresse e-mail, l'hôte de l'URL, en gardant les deux dernières parties (`login.banque.ch` devient `banque.ch`). Cette règle simple ne gère pas les extensions comme `.co.uk` ; je l'assume pour le POC.
- Je garde chaque réponse en cache pendant une journée, pour ne pas interroger RDAP à chaque recherche. L'absence de date est gardée aussi.
- Si RDAP ne répond pas, la recherche fonctionne quand même, sans cette information. Une panne extérieure ne doit pas bloquer mon application.
- En le testant, j'ai découvert que le registre suisse `.ch` ne publie pas la date de création : pour ces domaines, la page l'indique simplement.
- Dans les tests automatiques, les réponses de RDAP sont simulées, et tout appel réel à Internet est bloqué : un test ne doit jamais dépendre d'un service extérieur.

## Ressources locales et aide aux victimes

**Tout est dans le projet.** La police de caractères (Atkinson Hyperlegible, sous licence libre SIL OFL, licence jointe dans `public/fonts/OFL.txt`) et les images (le filigrane du bouclier, `public/images/`) sont servies par l'application elle-même, sans passer par Google Fonts ni par un autre site. C'est la bonne pratique vue en première année : le site s'affiche pareil sans connexion Internet, ce qui compte pour une démonstration en classe, et aucune donnée des visiteurs n'est transmise à un tiers.

**J'ai choisi Atkinson Hyperlegible** parce qu'elle a été dessinée pour un institut pour malvoyants, de façon que chaque caractère soit impossible à confondre (le zéro et la lettre O, le chiffre un et le l minuscule). Sur un site où l'on lit des numéros de téléphone et des adresses, chaque caractère compte, et mon public comprend des personnes âgées.

**Aider après la recherche.** Une base de signalements dit si un contact est connu ; elle ne dit pas quoi faire. J'ai donc ajouté deux choses :

- sous chaque résultat, un encadré « Que faire maintenant ? » donne un conseil de prévention adapté au type d'arnaque le plus signalé pour cet élément (faux support, faux policier, hameçonnage…) ;
- une page « J'ai été victime », accessible à tous depuis le menu, reprend les étapes dans l'ordre où il faut les faire (couper le contact, appeler sa banque, garder les preuves, porter plainte, signaler) avec le 117 en évidence et les adresses officielles utiles.

**Des adresses vérifiées une par une.** Avant de les publier, j'ai contrôlé que chaque adresse répond (le 12 novembre 2026) : police cantonale jurassienne, formulaire d'annonce de l'Office fédéral de la cybersécurité, antiphishing.ch, site de l'office et Prévention Suisse de la Criminalité. Cette vérification a été utile : les anciennes pages de conseils de l'office, encore citées dans ses rapports, n'existent plus depuis son déménagement sur `bacs.admin.ch`. Un site contre les arnaques ne peut pas renvoyer vers des liens morts.

## Ergonomie : les pages qui demandent un compte

**Le souci de départ.** En testant l'application le 12 novembre 2026, j'ai remarqué qu'en cliquant sur « Signaler » sans être connectée, la page s'affichait une fraction de seconde puis me renvoyait aussitôt vers la connexion. La règle métier était respectée (déposer un signalement demande un compte), mais l'effet ressemblait à un bug, et rien n'expliquait pourquoi on changeait de page.

**La question.** Fallait-il cacher l'onglet « Signaler » aux visiteurs, ou le laisser visible avec une explication ? J'ai cherché ce que recommandent les spécialistes de l'ergonomie et ce que font des services comparables.

- Le Nielsen Norman Group, référence en ergonomie web, déconseille les « murs de connexion » : exiger un compte avant de laisser voir ou faire quoi que ce soit fait fuir les gens, et ne se justifie que rarement [1].
- La pratique recommandée est la connexion différée : on laisse les personnes utiliser librement le service, et on ne demande la connexion qu'au moment précis où une action en a besoin [2].
- Signal-Arnaques.com, le service français le plus proche du mien, affiche « Signaler une arnaque » dans son menu principal pour tout le monde [3].

**La décision.** J'ai gardé l'onglet « Signaler » visible pour tout le monde. Un visiteur qui l'ouvre voit le formulaire, ce qui lui montre ce qu'on lui demandera, mais les champs sont grisés et un bandeau en haut explique qu'il faut un compte pour envoyer un signalement, avec deux boutons : se connecter ou créer un compte. Après la connexion, il revient directement sur le formulaire, qui s'active.

**Ce qui ne change pas.** La règle métier reste la même : l'API refuse toujours un dépôt sans compte (réponse 401). Le bandeau sert à expliquer, pas à protéger.

**Ce que j'ai écarté.**

- Cacher l'onglet aux visiteurs : plus simple, mais un nouveau venu ne découvrirait pas qu'il peut signaler, alors que c'est ce qui fait vivre le service.
- Permettre de signaler sans compte, comme Signal-Arnaques : mon cahier des charges demande un compte, pour que chacun suive ses signalements et pour limiter les abus. Je garde cette règle.

**Les espaces personnels** (« Mes signalements », « Modération ») restent cachés aux visiteurs : ils n'ont de sens qu'une fois connecté. Si quelqu'un y arrive par un lien, il part vers la connexion avant que la page ne s'affiche, donc sans clignotement, puis revient à la page demandée.

Sources :

[1] Nielsen Norman Group, *Login Walls*, https://www.nngroup.com/articles/login-walls/

[2] DZone, *9 ways to make login walls suck less* (connexion différée), https://dzone.com/articles/9-ways-to-make-login-walls-suck-less

[3] Signal-Arnaques.com, menu principal et forum, https://www.signal-arnaques.com

## Authentification

J'utilise **Sanctum**, la solution de Laravel présentée dans le cours pour les API. À la connexion, le client reçoit un jeton qu'il présente ensuite dans l'en-tête `Authorization: Bearer` de chaque requête protégée ; à la déconnexion, ce jeton est supprimé. Les routes protégées passent par le middleware `auth:sanctum`.

- L'inscription demande un nom, une adresse e-mail et un mot de passe confirmé d'au moins 8 caractères. Je ne demande rien de plus : le POC n'a pas besoin d'autres données personnelles.
- L'e-mail est enregistré en minuscules, pour qu'on ne puisse pas créer deux comptes avec la même adresse écrite différemment.
- Le mot de passe est stocké chiffré, jamais en clair, et n'apparaît dans aucune réponse.
- En cas d'échec de connexion, le message ne dit pas si c'est l'e-mail ou le mot de passe qui est faux, pour ne pas révéler quels comptes existent.
- Les messages d'erreur de validation sont en français (`lang/fr/validation.php`).

## Tests

- Les tests tournent sur **MySQL**, dans une base dédiée `scamshield_test`, et jamais sur la base de travail. Je n'ai pas gardé SQLite, prévu par défaut, parce qu'il ne se comporte pas exactement comme MySQL : la comparaison exacte des URL, par exemple, n'y fonctionne pas de la même façon. Un test qui passerait en SQLite ne prouverait rien pour MySQL.
- Chaque règle importante a un test qui **échoue si la règle est cassée**. Pour m'en assurer, je casse volontairement la règle, je vérifie que le test échoue, puis je restaure le code.
- Un test de contrôle vérifie que les tests utilisent bien la base `scamshield_test`.

Les tests se lancent depuis le dossier `application` avec `php artisan test`. Laragon doit être démarré pour que MySQL réponde.
