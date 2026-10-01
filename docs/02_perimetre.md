# Périmètre du POC

Un prototype n'a de valeur que s'il est maîtrisé. J'ai donc choisi un noyau limité, que je peux réaliser, tester et démontrer entièrement, plutôt qu'une longue liste de fonctions à moitié faites.

## Ce que le POC fait

| N° | Fonctionnalité |
|---|---|
| F01 | Rechercher un élément : téléphone, e-mail, domaine ou URL |
| F02 | Consulter sa synthèse publique |
| F03 | Créer un compte et se connecter |
| F04 | Déposer un signalement au moyen d'un formulaire structuré, sans fichier joint |
| F05 | Consulter ses propres signalements |
| F06 | Modérer le signalement d'un autre utilisateur et conserver la décision justifiée |

La synthèse contient l'élément normalisé, le nombre de signalements validés, les catégories principales, la date du dernier signalement validé et un message de prudence. Rien d'autre n'est public.

Un signalement passe par trois statuts seulement : **en attente**, **validé** ou **rejeté**. Seuls les signalements validés comptent dans la synthèse.

Les données reposent sur six entités : utilisateur, rôle, élément, catégorie, signalement et décision de modération.

## Ce que j'ajouterai si le temps le permet

**F07 – Consulter l'historique de modération** d'un signalement dans une interface dédiée. Les décisions sont de toute façon conservées dès le départ ; ce qui est optionnel, c'est l'écran qui les présente.

## Ce que je laisse pour plus tard

- **F08 – Contester une décision**, avec son propre parcours.
- Un indice ou niveau de risque, seulement avec une formule réfléchie.
- Des statuts supplémentaires (« en cours d'examen », « à compléter », « retiré »).
- Un journal technique de tous les événements du système.
- Une interface d'administration complète et l'ouverture de l'API à d'autres applications.

## Ce qui est exclu

- Rendre publics les signalements individuels ou des données privées.
- Joindre des fichiers ou des captures d'écran.
- Analyser automatiquement des messages, faire de l'OCR ou utiliser de l'intelligence artificielle.
- Application mobile, extension de navigateur, intégration WhatsApp ou SMS.
- Géolocalisation, connexion aux banques ou aux autorités.
- Identifier l'auteur d'une fraude ou certifier juridiquement quoi que ce soit.

Le canal « SMS » du formulaire indique simplement comment la personne a été contactée. Ce n'est pas une intégration avec les SMS.

## Les limites que j'assume

**Côté fonctionnel.** ScamShield.ch ne prouve aucune fraude, et une recherche sans résultat ne garantit pas qu'un élément est sûr. La synthèse ne vaut que ce que valent les signalements validés ; pour la démonstration, les données seront fictives et en nombre limité.

**Côté technique.** C'est un prototype scolaire : pas de garantie de charge ni de disponibilité, pas de prétention à un niveau de sécurité bancaire. La sécurité est pensée et testée dans ce cadre-là. Je ne déclarerai compatibles que les environnements que j'aurai réellement testés.

**Côté accès.** La recherche est publique. Le dépôt demande un compte. Chacun ne voit que ses propres signalements. La modération et l'administration sont réservées à leurs rôles respectifs.

## Ce qui reste ouvert

- le mécanisme d'authentification et les données demandées à l'inscription ;
- la préparation des comptes de démonstration ;
- la longueur maximale de la description ;
- la façon de calculer les « catégories principales » de la synthèse ;
- la conservation et la suppression des données ;
- l'hébergement de la démonstration.
