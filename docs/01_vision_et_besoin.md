# ScamShield.ch

## Vision

ScamShield.ch est un Proof of Concept d'une plateforme suisse de réputation antifraude.

Le système permet à un utilisateur de vérifier si un numéro de téléphone, une adresse e-mail, un nom de domaine ou une URL fait l’objet de signalements validés relatifs à des tentatives d’arnaque présumées.

À partir des signalements validés, ScamShield.ch fournit une synthèse publique agrégée et factuelle : nombre de signalements validés, catégories principales, date du dernier signalement validé et message de prudence. Aucun signalement individuel, description, identité ou justification de modération n’est public.

Le système expose également ces informations via une API REST dont le premier consommateur est le client web PHP ScamShield.ch. Précision du 24.09.2026 (DEC-032) : « distincte » et « indépendante » désignent à ce stade la séparation logique client/API ; ni deux projets ni deux dépôts ne sont décidés. L’architecture physique reste à confirmer avant création de Laravel. L’ouverture aux applications tierces reste hors du POC.

## Objectif principal

Le POC doit démontrer qu'il est possible de :

- centraliser des signalements relatifs à des tentatives d’arnaque présumées ;
- structurer ces signalements ;
- les modérer ;
- restituer une synthèse publique agrégée, sans indice numérique obligatoire ;
- exposer les données via une API REST ;
- consommer cette API depuis une application web indépendante.

## Public cible initial

Le POC vise prioritairement les particuliers souhaitant vérifier rapidement un élément suspect reçu par téléphone, e-mail ou Internet.

À terme, l'API pourrait également être utilisée par des entreprises ou des applications tierces.

## Types d'éléments analysés dans le POC

- numéro de téléphone ;
- adresse e-mail ;
- nom de domaine ;
- URL.

## Positionnement

ScamShield.ch n'a pas pour objectif d'identifier juridiquement un fraudeur.

Le service de réputation restitue des faits agrégés à partir des signalements validés ; il ne nécessite pas une notation automatique. Le POC reste utile et démontrable sans score. Une validation confirme le respect des critères de publication dans cette synthèse ; elle ne certifie pas juridiquement une fraude. L’absence de signalement ne signifie pas absence de risque.

## Hors périmètre initial

- intelligence artificielle ;
- analyse automatique complète du contenu d'un message ;
- OCR ou analyse de captures d'écran ;
- application mobile ;
- intégration WhatsApp ou SMS ;
- géolocalisation ;
- identification réelle de l'auteur d'une fraude ;
- connexion directe aux banques ou autorités ;
- extension navigateur.

## Évolution conditionnelle

L’indice numérique et le niveau de risque sont hors noyau obligatoire. Leur ajout exige une formule validée ; formule, seuils et catégories restent À DÉCIDER. Aucun calcul n’est requis pour démontrer le POC.

## Contexte et ambition documentaire

Projet individuel d’Ana Marmy, ESIG C732 Analyse des besoins et méthodes.
Sujet : gestion de la détection, de la consultation et du signalement des tentatives d’arnaque. Dans ce POC, la détection repose sur les faits déclarés et leur examen, pas sur une intelligence artificielle.
Ambition : documentation maximale, conception ambitieuse, implémentation maîtrisée et démonstration irréprochable, sans accumulation de fonctions non défendables.
Voir [pilotage et couverture](08_Pilotage_Couverture.md).

## Conclusion documentaire proposée

ScamShield.ch cherche à rendre accessibles des informations de réputation dispersées. Le POC devra démontrer recherche et synthèse agrégée, compte/connexion, dépôt structuré, suivi personnel et modération traçable.
Il ne constitue pas une preuve de fraude ; les données seront limitées et le score n’est pas requis. Contestation, interfaces avancées, statuts complémentaires et outils techniques supplémentaires restent des évolutions. Le POC n’existe pas encore : ces phrases décrivent l’objectif de démonstration, pas un résultat obtenu.
