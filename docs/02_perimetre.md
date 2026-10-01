# Périmètre du POC — ScamShield.ch

Arbitrages validés le 10.09.2026, deuxième mise à jour documentaire.

## Inclus dans le noyau

1. F01 — Rechercher un élément : téléphone, adresse e-mail, domaine ou URL.
2. F02 — Consulter directement sa synthèse publique agrégée.
3. F03 — Créer un compte et s’authentifier.
4. F04 — Soumettre un formulaire structuré sans fichier joint.
5. F05 — Consulter ses propres signalements.
6. F06 — Modérer un signalement d’un autre déclarant et conserver la décision justifiée.

La synthèse factuelle peut contenir le nombre de signalements validés, les catégories principales, la date du dernier signalement validé et un message de prudence ; la réponse API comprend l’élément normalisé. Aucun signalement individuel, description, identité ou justification de modération n’est public.

Le POC doit implémenter uniquement EN_ATTENTE, VALIDE et REJETE. La traçabilité repose sur Décision de modération ; les six entités du noyau sont Utilisateur, Rôle, Élément, Signalement, Catégorie et Décision de modération.

Le client ScamShield.ch consomme l’API REST du backend prévu. Le rôle minimal de modérateur est nécessaire ; sa préparation peut se faire sans interface administrative complète.

Le POC fonctionne avec cette synthèse factuelle, sans indice numérique ni niveau de risque. Il reste utile et démontrable sans score.

## Hors périmètre du POC

- Signalements individuels et données privées exposés au public.
- Téléversement de justificatifs, captures ou autres fichiers.
- Ouverture de l’API aux applications tierces.
- Intelligence artificielle, analyse automatique complète des messages, OCR.
- Application mobile, extension navigateur, intégrations WhatsApp ou SMS.
- Géolocalisation, connexion directe aux banques ou autorités.
- Identification réelle de l’auteur d’une fraude ou certification juridique.

Le canal SMS du formulaire décrit un contact reçu : il ne constitue pas une intégration SMS.

## Évolutions possibles, hors noyau

- Indice numérique et niveau de risque, uniquement après validation d’une formule.
- Contestation et ses parcours.
- Interface générale de consultation d’historique ; la conservation des décisions reste obligatoire dès le POC.
- Journal d’audit technique général.
- Statuts EN_EXAMEN, A_COMPLETER et RETIRE.
- Interface administrative complète et ouverture contrôlée aux tiers.

Ces éléments ne sont pas des options à implémenter implicitement dans cette version.

## Questions ouvertes

À DÉCIDER pour le POC : longueurs et formats techniques du formulaire, listes définitives, normalisation, détection technique du même incident, authentification, préparation des rôles, agrégation des catégories, sens opérationnel du périmètre suisse, langues et calendrier détaillé. CS01–CS05 sont validés comme critères de succès documentaires ; leurs résultats restent à recueillir.
À DÉCIDER pour les évolutions seulement : formule, seuils et catégories de risque ; modalités des parcours futurs.

## Limitations explicites

### Limites fonctionnelles

ScamShield.ch ne prouve juridiquement aucune fraude. L’absence de signalement n’assure pas l’absence de risque. La qualité de la synthèse dépend des données disponibles et validées ; le futur jeu de démonstration sera limité et fictif.
Pas de fichier justificatif dans le noyau, conformément à DEC-020 ; ce point n’est pas rouvert. Contestation complète non obligatoire. Périmètre linguistique et géographique opérationnel À DÉCIDER.
Aucune détection automatique par IA, connexion automatique aux banques, à la police ou aux messageries.

### Limites techniques prévues

Aucune capacité de charge ni haute disponibilité garantie pour le POC. L’hébergement de démonstration reste à choisir. La sécurité doit être conçue et testée dans un périmètre scolaire explicite, sans prétendre à une certification ou à un niveau bancaire.
Compatibilité limitée aux environnements qui seront effectivement testés ; aucun environnement n’est encore déclaré testé.
Pas d’application mobile native, extension de navigateur, intégration Outlook ou autre messagerie, API B2B ouverte, ni déploiement national en production.

### Restrictions d’accès

Recherche publique agrégée ; dépôt authentifié ; suivi personnel limité au propriétaire ; modération et administration réservées selon rôles distincts ; données sensibles protégées.
L’historique nécessaire peut être consulté par le modérateur habilité dans un contexte privé. L’interface générale F07 est avancée souhaitable ; sa conservation sous-jacente reste obligatoire.

## Recommandation d’implémentation

**Obligatoire :** F01–F06, trois statuts, formulaire structuré, permissions minimales, décision conservée et synthèse agrégée sans score.
**Souhaitable :** interface avancée F07 lorsque les parcours obligatoires sont démontrables.
**Futur :** F08, statuts complémentaires, journal général, administration complète et autres extensions exclues. Aucun ajout implicite.
