# Vision et besoin

## D'où vient l'idée

Quand on reçoit un appel d'un numéro inconnu, un SMS qui annonce un colis bloqué ou un e-mail de sa « banque », la même question revient : est-ce que c'est une arnaque ? On peut chercher le numéro sur Internet, mais l'information est éparpillée entre des forums, des sites de réputation de numéros, les mises en garde de la police et les témoignages de chacun. Il faut du temps pour s'y retrouver, et c'est souvent justement ce qu'on n'a pas quand quelqu'un nous presse de payer ou de cliquer.

Le problème n'est donc pas seulement le manque d'information. C'est qu'elle est dispersée, peu structurée et difficile à réutiliser.

## Ce que je veux construire

ScamShield.ch est le prototype (POC) d'un service suisse de réputation antifraude. Il permet de vérifier si un **numéro de téléphone**, une **adresse e-mail**, un **nom de domaine** ou une **URL** a déjà fait l'objet de signalements.

Le principe :

1. Des utilisateurs inscrits déclarent les tentatives d'arnaque qu'ils ont reçues, au moyen d'un formulaire structuré.
2. Un modérateur examine chaque déclaration et décide si elle peut être prise en compte.
3. N'importe qui peut ensuite rechercher un élément et obtenir une **synthèse** : nombre de signalements validés, catégories d'arnaque principales, date du dernier signalement validé et un message de prudence.

Les signalements individuels ne sont jamais publics. Ni la description des faits, ni l'identité du déclarant, ni la justification du modérateur ne sont visibles par le public.

Le cœur du projet est une **API REST** : c'est elle qui fournit la synthèse et reçoit les signalements. L'interface web de ScamShield.ch en est le premier consommateur. On pourrait imaginer plus tard que d'autres applications l'utilisent, mais ce n'est pas l'objet du POC.

## Ce que le POC doit démontrer

- centraliser des signalements de tentatives d'arnaque et les structurer ;
- les modérer, en gardant la trace de chaque décision ;
- restituer une synthèse publique agrégée, sans score ;
- exposer ces données par une API REST et les consommer depuis une interface web.

## Ce que ScamShield.ch n'est pas

Je tiens à ce point, parce qu'un service de ce type pourrait vite faire plus de mal que de bien.

- **Ce n'est pas une preuve de fraude.** Valider un signalement veut dire qu'il respecte mes critères de publication (il est complet, cohérent, il décrit un comportement suspect), pas que la fraude est établie.
- **L'absence de signalement ne veut pas dire que l'élément est sûr.** La synthèse le rappelle à chaque recherche.
- **Ce n'est pas un outil pour identifier un fraudeur.** On parle de numéros et d'adresses, pas de personnes.
- **Il n'y a pas de score.** J'ai préféré restituer des faits (combien de signalements, de quel type, quand) plutôt qu'une note qui donnerait une fausse impression de certitude. Un indice de risque pourrait venir plus tard, mais seulement avec une formule réfléchie et justifiée.

## Pour qui

Le POC vise d'abord les **particuliers** qui veulent vérifier rapidement un élément suspect. Plus tard, l'API pourrait intéresser des entreprises ou d'autres applications.

### Les acteurs

- **Visiteur** : recherche un élément et lit la synthèse, sans compte.
- **Utilisateur inscrit** : dépose des signalements et suit les siens.
- **Modérateur** : examine les signalements des autres et décide de les valider ou de les rejeter, avec une justification.
- **Administrateur** : gère les comptes et les rôles.

Administrer et modérer sont deux responsabilités différentes : le rôle d'administrateur ne donne pas, à lui seul, le droit de modérer. Une même personne peut avoir les deux rôles. Et un modérateur ne traite jamais ses propres signalements.

| Action | Visiteur | Inscrit | Modérateur | Administrateur |
|---|---|---|---|---|
| Rechercher et lire la synthèse | Oui | Oui | Oui | Oui |
| Voir un signalement individuel d'autrui en public | Non | Non | Non | Non |
| Créer un compte, se connecter | Oui | — | — | — |
| Déposer un signalement | Non | Oui | Oui | Oui |
| Suivre ses propres signalements | Non | Oui | Oui | Oui |
| Examiner et décider | Non | Non | Oui, sauf les siens | Non, pas avec ce seul rôle |
| Gérer les rôles | Non | Non | Non | Oui |

### Trois profils types

Ces profils sont fictifs. Ils m'ont servi à imaginer les parcours, ils ne viennent pas d'une enquête.

- **La personne qui reçoit un contact suspect.** Elle utilise un navigateur sans être experte en sécurité. Elle veut savoir rapidement à quoi s'en tenir, sans créer de compte. Sa difficulté : ne pas confondre « aucun signalement » et « aucun danger ».
- **La personne qui veut signaler.** Elle vient de recevoir une tentative et veut avertir les autres. Elle a besoin d'être guidée pour donner des faits plutôt que des impressions, et de savoir ce que devient sa déclaration.
- **Le modérateur.** Il examine une file de déclarations, parfois incomplètes ou incohérentes. Il a besoin d'informations structurées et de critères clairs pour décider de manière cohérente.

### Les parcours principaux

- **Rechercher** : choisir le type d'élément, le saisir, lire la synthèse et son message de prudence.
- **Signaler** : créer un compte ou se connecter, remplir le formulaire, corriger les erreurs éventuelles, puis voir le signalement « en attente ». Il ne compte pas encore dans la synthèse.
- **Suivre** : retrouver la liste de ses signalements et leur statut, sans jamais accéder à ceux des autres.
- **Modérer** : ouvrir la file des signalements en attente, examiner un signalement d'un autre utilisateur, appliquer les critères, justifier puis décider. La décision est conservée.

## Les besoins

| N° | Besoin |
|---|---|
| B01 | Comprendre ce qu'on sait d'un contact suspect |
| B02 | Créer un compte et se connecter pour accéder aux fonctions privées |
| B03 | Déclarer des faits de manière structurée |
| B04 | Suivre ses propres déclarations |
| B05 | Examiner une déclaration et garder la trace de la décision |
| B06 | Maîtriser qui a le droit de faire quoi |
| B07 | Relire l'historique de modération d'un signalement |
| B08 | Demander le réexamen d'une décision (évolution, hors POC) |

Pour B02, « identifié » veut dire rattaché à un compte. Je ne vérifie pas l'identité civile des personnes.

## Ce qui reste hors du POC

Analyse automatique du contenu d'un message, intelligence artificielle, analyse de captures d'écran, application mobile, intégration WhatsApp ou SMS, géolocalisation, connexion aux banques ou aux autorités, extension de navigateur, identification de l'auteur d'une fraude.

## Ce que je dois encore vérifier

Je n'ai pas encore confronté le besoin au marché. Il me reste à regarder :

- les services existants en Suisse et ailleurs (sites de réputation de numéros, bases de sites de phishing, informations des autorités) ;
- s'il existe des API comparables, et ce qu'elles couvrent ou non ;
- ce qu'une approche centrée sur la Suisse peut apporter de plus.

Ce travail servira à l'analyse des solutions alternatives et à la comparaison des offres demandées dans le cours.
