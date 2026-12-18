# Maquettes

Je décris ici les écrans de l'interface web : ce qu'ils affichent, ce qu'on peut y faire et les messages à prévoir.

Les maquettes graphiques (fils de fer) sont dans Figma : **[ScamShield.ch — Maquettes](https://www.figma.com/design/bhZxL6ltEvnZQTcFvBWgSb)**. La page « Maquettes » contient les écrans M01 à M07 ; la page « Composants » contient les éléments réutilisés (en-tête, boutons, champ de saisie). Chaque écran indique en haut son code et qui peut y accéder.

**Réalisation.** Les sept écrans existent maintenant en pages Blade, servies par Laravel : `/` (M01, M02), `/connexion` (M03), `/signaler` (M04), `/mes-signalements` (M05), `/moderation` (M06) et `/moderation/{id}` (M07). Elles partagent une même mise en page (`resources/views/layouts/app.blade.php`) avec un menu qui s'adapte : « Mes signalements » n'apparaît qu'une fois connectée, « Modération » seulement pour un compte qui a ce rôle. Les pages ne touchent pas directement aux données : elles appellent l'API en JavaScript, avec le jeton Sanctum reçu à la connexion et gardé dans le navigateur. Les contrôles d'accès restent donc ceux de l'API : une page de modération ouverte par un compte sans le rôle affiche simplement le refus renvoyé par l'API. L'écran d'examen (M07) montre aussi l'historique des décisions prises sur le signalement.

## Principes

- Une action principale par écran, des libellés simples.
- On distingue toujours trois situations : une erreur, une absence de données et un résultat.
- **Jamais de feu vert ni le mot « sûr »** quand un élément n'a aucun signalement.
- Pas de score, ni de jauge de risque.
- Les exemples affichés dans les maquettes sont fictifs.

## Écrans prioritaires

### M01/M02 : Recherche et synthèse *(réalisée)*

Une seule page, avec deux états. Elle est réalisée dans `resources/views/recherche.blade.php` et s'affiche à l'adresse `/` ; elle interroge l'API `A01` en JavaScript, sans recharger la page.

- **Avant la recherche** : choix du type (téléphone, e-mail, domaine, URL), champ de saisie, bouton « Rechercher », et un court rappel de ce que fait le service.
- **Après la recherche** : l'élément normalisé, le nombre de signalements validés, les catégories principales, la date du dernier signalement validé et le message de prudence.
- **Aucun signalement** : zéro, pas de catégorie ni de date, et le rappel que ça ne veut pas dire que l'élément est sûr.
- **Erreurs** : format invalide (avec ce qu'il faut corriger) ; service indisponible, affiché différemment d'un résultat vide.
- **Accès** : public. Fonctionnalités F01, F02 · UC01, UC02.

### M03 : Inscription et connexion

- Deux formulaires sur la même page, ou deux onglets.
- **Erreurs** : champ manquant ou invalide, compte déjà existant, identifiants incorrects.
- **Accès** : public. F03 · UC03, UC04.

### M04 : Formulaire de signalement

- Tous les champs du formulaire, avec une courte aide sous chacun. Pour la nature de la demande, l'aide rappelle de choisir **ce que l'interlocuteur cherchait à obtenir au final**.
- L'identité prétendue est indiquée comme facultative.
- Pas de champ pour joindre un fichier.
- Après le dépôt : une confirmation avec le statut « en attente » et un lien vers « Mes signalements ».
- **Erreurs** : affichées à côté du champ concerné. Le même incident déjà signalé est expliqué clairement.
- **Accès** : connecté. F04 · UC05.

### M05 : Mes signalements

- La liste de mes signalements : élément, date du contact, statut.
- En cliquant, le détail de ce que j'ai déclaré.
- **Aucun signalement** : un message et un lien vers le formulaire.
- **Accès** : connecté, uniquement mes propres signalements. F05 · UC06.

### M06 : File de modération

- La liste des signalements en attente, sans les miens.
- **File vide** : « Aucun signalement à traiter. »
- **Accès** : modérateur. F06 · UC07.

### M07 : Examen et décision

- Le signalement complet, les critères de modération sous forme de liste de contrôle et les décisions éventuelles déjà prises.
- Deux boutons, « Valider » et « Rejeter », et un champ de justification obligatoire.
- **Erreurs** : justification manquante ; signalement dont je suis l'auteur (normalement impossible depuis la file, mais contrôlé quand même).
- **Accès** : modérateur, pas l'auteur du signalement. F06, F07 · UC07, UC09.

## Écrans pour plus tard

- **M08 : Administration des comptes et des rôles** (UC08). Dans le POC, les comptes de démonstration et leurs rôles peuvent être préparés sans cet écran.
- **M09 : Contestation** (UC10).
