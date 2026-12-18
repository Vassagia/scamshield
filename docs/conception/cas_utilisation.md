# Cas d'utilisation

Le système est ScamShield.ch. Quatre acteurs l'utilisent : le visiteur, l'utilisateur inscrit, le modérateur et l'administrateur.

| UC | Nom | Acteur principal | Fonctionnalité | Priorité |
|---|---|---|---|---|
| UC01 | Rechercher un élément | Visiteur | F01 | Obligatoire |
| UC02 | Consulter la synthèse | Visiteur | F02 | Obligatoire |
| UC03 | Créer un compte | Visiteur | F03 | Obligatoire |
| UC04 | Se connecter | Utilisateur inscrit | F03 | Obligatoire |
| UC05 | Déposer un signalement | Utilisateur inscrit | F04 | Obligatoire |
| UC06 | Consulter ses signalements | Utilisateur inscrit | F05 | Obligatoire |
| UC07 | Modérer un signalement | Modérateur | F06 | Obligatoire |
| UC08 | Gérer les rôles | Administrateur | soutien à F03/F06 | Minimum obligatoire |
| UC09 | Consulter l'historique de modération | Modérateur | F07 | Souhaitable |
| UC10 | Contester une décision | à définir | F08 | Évolution future |

UC01 et UC02 forment un seul parcours : une recherche renvoie directement la synthèse.

Les diagrammes et les descriptions textuelles des cas principaux sont rassemblés dans `livrables/ScamShield_CH_Cas_Utilisation_v1.0.pdf`. J'ai réparti les cas sur deux diagrammes, comme le recommande le cours C332 au-delà de six à huit cas : le premier pour le visiteur et l'utilisateur inscrit (UC01 à UC06), le second pour le modérateur et l'administrateur (UC07 à UC09). La recherche inclut toujours la synthèse, les fonctions réservées aux comptes incluent la connexion, et la consultation de l'historique étend la modération. La contestation (UC10) n'est pas dessinée : c'est une évolution future.

---

## UC01 : Rechercher un élément

- **Acteur :** visiteur (ou toute personne, connectée ou non).
- **Déclencheur :** la personne veut vérifier un contact suspect.
- **Avant :** le service est accessible.
- **Scénario :**
  1. Le visiteur choisit le type d'élément et saisit la valeur.
  2. Il lance la recherche.
  3. Le système contrôle la valeur et la normalise.
  4. Le système renvoie la synthèse (UC02).
- **Variante :** aucun signalement validé : le système renvoie une synthèse vide avec le message de prudence.
- **Erreurs :** format invalide (par exemple une URL sans `http://`) ou service indisponible : le système l'indique sans inventer de résultat.
- **Après :** la synthèse est affichée ; la recherche ne crée aucune donnée.
- **Règles :** RM03, RM07, RM14, RM16, RM25 · **Route :** A01 · **Tests :** TA01–TA03.

## UC02 : Consulter la synthèse

- **Acteur :** visiteur.
- **Déclencheur :** le résultat de la recherche.
- **Scénario :**
  1. Le système calcule la synthèse à partir des seuls signalements validés.
  2. Il affiche l'élément normalisé, le nombre de signalements validés, les catégories principales et la date du dernier.
  3. Il affiche le message de prudence.
  4. Le visiteur peut lancer une nouvelle recherche.
- **Variante :** zéro signalement validé : nombre à zéro, pas de catégorie ni de date.
- **Erreur :** si la réponse n'arrive pas, on n'affiche pas « zéro », comme si on savait qu'il n'y avait rien.
- **Règles :** RM07, RM14–RM16, RM21 · **Route :** A01 · **Tests :** TA02, TA03.

## UC03 : Créer un compte

- **Acteur :** visiteur.
- **Déclencheur :** la personne veut signaler.
- **Scénario :**
  1. Le visiteur ouvre l'inscription et fournit les informations demandées.
  2. Le système les contrôle.
  3. Le système crée le compte et le confirme.
- **Erreurs :** données invalides ou compte déjà existant : la création est refusée avec un message clair.
- **Règles :** RM04 · **Route :** A02 · **Test :** TA04.

## UC04 : Se connecter

- **Acteur :** personne ayant un compte.
- **Scénario :**
  1. Elle saisit ses identifiants.
  2. Le système les vérifie et ouvre l'accès selon ses rôles.
  3. Elle accède à la fonction souhaitée.
- **Erreur :** identifiants incorrects : accès refusé.
- **Règles :** RM04, RM11 · **Route :** A03 · **Tests :** TA05, TA17.

## UC05 : Déposer un signalement

- **Acteur :** utilisateur inscrit et connecté.
- **Scénario :**
  1. Il ouvre le formulaire.
  2. Il choisit le type d'élément, saisit sa valeur et choisit la catégorie.
  3. Il indique la date du contact, le canal, la nature de la demande, éventuellement l'identité prétendue de l'interlocuteur, puis décrit les faits.
  4. Le système vérifie la connexion et les champs.
  5. Le système normalise l'élément, le crée s'il n'existe pas encore, et enregistre le signalement **en attente**.
  6. Le système confirme le dépôt et propose le suivi.
- **Variante :** sans identité prétendue, le dépôt reste possible.
- **Erreurs :** champ manquant ou invalide, utilisateur non connecté, même incident déjà signalé (même élément, même date) : dépôt refusé.
- **Après :** le signalement est lié au déclarant et à l'élément ; il ne compte pas dans la synthèse.
- **Règles :** RM01, RM02, RM04, RM05, RM13, RM19, RM25 · **Route :** A04 · **Tests :** TA06–TA08, TA21.

## UC06 : Consulter ses signalements

- **Acteur :** utilisateur connecté.
- **Scénario :**
  1. Il ouvre « Mes signalements ».
  2. Le système charge uniquement les signalements de ce compte.
  3. Il ouvre un signalement et voit ce qu'il a déclaré et son statut.
- **Variante :** aucun signalement : le système l'indique.
- **Erreur :** tentative d'ouvrir le signalement de quelqu'un d'autre : refusé.
- **Remarque :** un modérateur ou un administrateur suit ses propres signalements de la même façon. Ça ne lui donne pas le droit de les modérer.
- **Règles :** RM12, RM21 · **Routes :** A05, A06 · **Tests :** TA09–TA11.

## UC07 : Modérer un signalement

- **Acteur :** modérateur.
- **Avant :** il est connecté, il a le rôle de modérateur, et le signalement n'est pas le sien.
- **Scénario :**
  1. Il ouvre la file des signalements en attente, dont les siens sont exclus.
  2. Il choisit un signalement.
  3. Le système vérifie qu'il n'en est pas l'auteur.
  4. Il lit le formulaire et les décisions éventuelles déjà prises.
  5. Il applique les critères de modération.
  6. Il choisit valider ou rejeter et écrit sa justification.
  7. Le système enregistre la décision : ancien et nouveau statut, modérateur, date et heure.
  8. Si le signalement est validé, il compte dans la synthèse.
- **Variante :** les critères ne sont pas remplis : rejet motivé.
- **Erreurs :** signalement personnel, justification absente ou rôle insuffisant : refusé.
- **Règles :** RM06–RM11, RM13, RM15, RM22, RM24 · **Routes :** A07–A09 · **Tests :** TA12–TA16, TA20, TA22.

## UC08 : Gérer les rôles *(réalisé)*

Réalisé par les routes A10 et A11 et la page « Rôles », visible seulement pour un compte qui a le rôle d'administrateur.

- **Acteur :** administrateur.
- **Scénario :**
  1. Il choisit un compte.
  2. Le système vérifie son droit de gestion.
  3. Il attribue ou retire un rôle.
  4. Le système confirme le changement.
- **Remarque :** dans le POC, les comptes de démonstration et leurs rôles peuvent être préparés autrement que par une interface d'administration. Attribuer un rôle d'administrateur ne donne jamais automatiquement le droit de modérer.
- **Erreurs :** compte inexistant ou droit insuffisant : refusé.
- **Règles :** RM11, RM23 · **Routes :** A10, A11 · **Test :** TA17.

## UC09 : Consulter l'historique de modération *(souhaitable)*

- **Acteur :** modérateur.
- **Scénario :**
  1. Il choisit un signalement qu'il est autorisé à examiner.
  2. Le système affiche les décisions : statuts, justifications, auteurs, dates.
  3. Il revient au traitement. L'historique n'est jamais modifié.
- **Variante :** aucune décision encore : le système l'indique.
- **Erreur :** accès public ou non autorisé : refusé.
- **Règles :** RM09, RM21, RM22, RM24 · **Route :** A12 · **Test :** TA18.

## UC10 : Contester une décision *(évolution future)*

Une personne concernée exposerait le motif de son désaccord, et une personne habilitée instruirait la demande avant de motiver une réponse. Il faudrait d'abord définir qui peut contester, comment désigner un signalement qui n'est pas public et ce qu'entraîne une contestation acceptée. Rien de cela n'est réalisé dans le POC.

- **Règles :** RM21 · **Route :** A13 · **Test :** TA19.
