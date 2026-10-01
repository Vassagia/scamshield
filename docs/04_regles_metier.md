# Règles métier

Ces règles décrivent le comportement attendu du système. Chacune porte un numéro (RM) pour pouvoir la relier aux fonctionnalités et aux tests.

## Éléments et signalements

| N° | Règle |
|---|---|
| RM01 | Un élément (téléphone, e-mail, domaine ou URL) et un signalement sont deux choses distinctes : un élément peut recevoir plusieurs signalements. |
| RM02 | Plusieurs utilisateurs peuvent signaler le même élément, et un même utilisateur peut le signaler pour des incidents différents. |
| RM13 | Un utilisateur ne peut pas déposer deux fois le même incident. Je considère qu'il s'agit du même incident quand l'utilisateur, l'élément et la date du contact sont les mêmes. |
| RM25 | Chaque élément est enregistré sous une forme normalisée, pour qu'une recherche retrouve les signalements quelle que soit la façon dont l'élément a été écrit (voir les [choix techniques](06_choix_techniques.md)). |
| RM26 | Un domaine et une URL sont deux éléments indépendants : un signalement d'URL ne compte pas pour le domaine qui l'héberge. |

## Dépôt

| N° | Règle |
|---|---|
| RM04 | Il faut un compte pour déposer un signalement, au moyen du formulaire structuré ci-dessous. |
| RM05 | Tout nouveau signalement est créé « en attente ». Le déclarant ne peut pas choisir son statut. |
| RM19 | On ne joint aucun fichier ni capture d'écran. |

## Statuts et publication

| N° | Règle |
|---|---|
| RM06 | Trois statuts seulement : en attente, validé, rejeté. |
| RM07 | Seuls les signalements validés comptent dans la synthèse publique. |
| RM14 | La synthèse publique contient uniquement l'élément normalisé, le nombre de signalements validés, les catégories principales, la date du dernier signalement validé et un message de prudence. |
| RM15 | Valider un signalement signifie qu'il respecte mes critères de publication, pas que la fraude est prouvée. |
| RM16 | L'absence de signalement validé ne signifie pas l'absence de risque, et le message de la synthèse le dit. |
| RM21 | Les signalements individuels, leurs descriptions, l'identité des déclarants et les justifications des modérateurs ne sont jamais publics. |
| RM18 | Il n'y a pas de score dans le POC. |

## Modération

| N° | Règle |
|---|---|
| RM08 | Un signalement n'est validé que s'il remplit les critères ci-dessous. |
| RM09 | Chaque décision est justifiée et conservée avec le signalement, le modérateur, l'ancien et le nouveau statut, la date et l'heure. |
| RM22 | Une décision est définitive : on ne la modifie pas et on ne la supprime pas. Pour corriger une erreur, on ajoute une nouvelle décision. |
| RM10 | Un modérateur ne peut ni examiner ni décider sur son propre signalement. |
| RM11 | Gérer les comptes et modérer sont deux responsabilités distinctes : le rôle d'administrateur seul ne permet pas de modérer. Une même personne peut cumuler les deux rôles. |
| RM24 | Le modérateur peut consulter l'historique des décisions d'un signalement qu'il examine. Cet historique n'est jamais public. |
| RM27 | Un signalement qui a reçu une décision ne peut plus être supprimé, et un utilisateur lié à des signalements ou à des décisions non plus. |

## Accès

| N° | Règle |
|---|---|
| RM03 | La recherche est publique et ne donne accès qu'à la synthèse. |
| RM12 | Le suivi est privé : chacun ne voit que ses propres signalements. C'est vrai aussi pour un modérateur ou un administrateur qui signale lui-même quelque chose, et ça ne lui permet pas de modérer ses propres signalements. |
| RM23 | Il faut au minimum pouvoir attribuer le rôle de modérateur. Une interface d'administration complète n'est pas nécessaire si les comptes de démonstration sont préparés autrement. |
| RM20 | L'interface web de ScamShield.ch est le premier consommateur de l'API ; l'ouverture à d'autres applications n'est pas prévue dans le POC. |

## Le formulaire de signalement

| Information | Règle |
|---|---|
| Type de l'élément | Obligatoire : téléphone, e-mail, domaine ou URL |
| Valeur de l'élément | Obligatoire ; 500 caractères au maximum après normalisation ; une URL doit commencer par `http://` ou `https://` |
| Date du contact | Obligatoire |
| Canal | Obligatoire : appel, SMS, e-mail ou site web |
| Catégorie de l'arnaque | Obligatoire, une seule, parmi les onze catégories ci-dessous |
| Identité prétendue de l'interlocuteur | Facultative (150 caractères au maximum) ; c'est ce que l'interlocuteur a prétendu être, rien n'est vérifié |
| Nature de la demande | Obligatoire, une seule : argent, identifiants, code de sécurité, données personnelles, clic sur un lien, installation d'un logiciel ou autre |
| Description des faits | Obligatoire |

**Nature de la demande : une seule valeur.** Dans la réalité, les demandes se combinent souvent. Par exemple, un SMS demande de cliquer sur un lien pour obtenir ensuite des identifiants. La règle est de choisir **ce que l'interlocuteur cherche à obtenir au final** : ici, « identifiants ».

**Les onze catégories :** hameçonnage (phishing), faux colis ou livraison, faux support technique, faux policier ou fausse autorité, faux proche en détresse, investissement frauduleux, arnaque aux petites annonces, arnaque sentimentale, faux gain ou loterie, chantage ou extorsion, autre.

## Critères de modération

Pour valider un signalement, le modérateur vérifie :

1. que les champs obligatoires sont remplis ;
2. que les informations sont cohérentes entre elles ;
3. que les faits décrivent un comportement objectivement suspect ;
4. que l'élément signalé correspond bien au contact décrit ;
5. qu'il ne s'agit pas d'un doublon du même incident ;
6. qu'il n'y a pas d'indice d'utilisation abusive.

Un comportement suspect, c'est par exemple une demande d'argent, d'identifiants, de codes ou de données personnelles, une invitation à cliquer sur un lien ou à installer un logiciel, ou l'usurpation apparente d'une personne ou d'une organisation. Mais cocher une nature de demande ne suffit pas : c'est le récit des faits qui compte.

Le modérateur reste aussi attentif au risque d'accuser à tort un élément légitime (faux positif), aux conflits d'intérêts et à la précision des faits rapportés. Aucun de ces points ne suffit seul à valider ou à rejeter : il apprécie l'ensemble.

Un signalement est **rejeté** s'il est trop incomplet pour être évalué, incohérent, sans rapport avec une tentative d'arnaque, manifestement abusif, ou s'il s'agit d'un doublon. Il n'y a pas de demande de complément dans le POC : un signalement inexploitable est rejeté.

## Ce que j'ai volontairement écarté

J'ai réfléchi à d'autres mécanismes, comme un score de crédibilité du déclarant, un nombre minimal de signalements concordants avant publication ou un historique automatique du comportement des comptes. Je les ai écartés pour le POC. Ils demandent beaucoup plus de données, et ils risquent d'introduire des biais ou une fausse impression d'objectivité.
