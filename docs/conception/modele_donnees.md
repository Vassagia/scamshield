# Modèle conceptuel — ScamShield.ch

Deuxième mise à jour après validation du 10.09.2026. Le noyau métier comprend exactement six entités. Les types, clés techniques et cardinalités signalées comme propositions restent à valider ; aucun SQL ni code n’est créé.

## Traduction physique future — 17.09.2026

Selon la consigne pédagogique officielle consignée dans DEC-029, la modélisation conceptuelle reste nécessaire et le modèle existant est conservé. La base de données MySQL sera implémentée au moyen des migrations Laravel et manipulée principalement avec Eloquent, sans script SQL manuel. Sa traduction physique sera effectuée ultérieurement avec des migrations Laravel écrites en PHP ; les entités seront représentées par des modèles Eloquent et les relations définies avec Eloquent. Aucun script SQL manuel ne sera produit pour construire la base. Cette précision ne change aucune entité, aucun attribut métier ni aucune cardinalité du modèle conceptuel.

## Noyau du POC : six entités

| Entité | Attributs métier / techniques proposés | Relations et cardinalités |
|---|---|---|
| Utilisateur | Identifiant ; données de compte et d’authentification dont la structure reste À DÉCIDER ; date de création et état proposés | Dépose 0..N Signalements ; chaque signalement a 1 déclarant. Prend 0..N Décisions lorsqu’il est habilité comme modérateur. |
| Rôle | Identifiant, libellé et description proposés | Rôle associé à 0..N Utilisateurs ; nombre de rôles par utilisateur et cumul À DÉCIDER. Le rôle minimal de modérateur est nécessaire ; le visiteur n’exige pas de compte stocké. |
| Élément | Identifiant proposé ; type et valeur validés ; valeur normalisée nécessaire à la synthèse, méthode À DÉCIDER | Un Élément reçoit 0..N Signalements ; chaque Signalement concerne 1 Élément. Conservation d’un élément sans signalement À DÉCIDER. |
| Signalement | Identifiant ; date du contact, canal, catégorie, identité prétendue facultative, nature de la demande suspecte, description factuelle ; statut ; date de dépôt proposée | 1 Utilisateur déclarant, 1 Élément ; 1 Catégorie proposée ; 0..N Décisions de modération. Catégories multiples éventuelles À DÉCIDER. |
| Catégorie | Identifiant, libellé de l’arnaque suspectée, description proposée | Classe 0..N Signalements ; liste définitive et cardinalité finale À DÉCIDER. |
| Décision de modération | Identifiant ; signalement concerné ; modérateur ; ancien statut ; nouveau statut ; justification ; date et heure — tous requis | Chaque décision concerne 1 Signalement et 1 modérateur Utilisateur habilité. Un signalement peut recevoir 0..N décisions, normalement une seule dans le parcours minimal. |

Les informations du formulaire se répartissent entre Élément (type, valeur), Signalement (contact et description) et Catégorie. Cette séparation ne supprime aucun champ obligatoire à la saisie.

## Formulaire structuré validé

| Information métier | Obligation / valeurs validées |
|---|---|
| Type de l’élément | Obligatoire : numéro de téléphone, adresse e-mail, nom de domaine ou URL |
| Valeur de l’élément | Obligatoire |
| Date du contact | Obligatoire |
| Canal | Obligatoire : appel, SMS, e-mail ou site web |
| Catégorie de l’arnaque suspectée | Obligatoire ; liste définitive À DÉCIDER |
| Identité prétendue de l’interlocuteur | Facultative ; identité déclarée, non vérifiée |
| Nature de la demande suspecte | Obligatoire : argent, identifiants, code de sécurité, données personnelles, clic sur un lien, installation d’un logiciel ou autre |
| Description factuelle | Obligatoire |

Aucun champ de téléversement : ni fichier justificatif ni capture dans le POC.
Les informations métier ci-dessus sont validées. Longueurs, formats techniques, libellés/listes définitifs et choix simple ou multiple pour la nature de la demande restent À DÉCIDER ; les valeurs validées ci-dessus constituent la base commune.

## Contraintes métier

- Statuts du POC exclusivement EN_ATTENTE, VALIDE et REJETE ; création en EN_ATTENTE.
- Seuls les VALIDE contribuent à la synthèse publique agrégée.
- Ne pas exposer publiquement les entités Signalement ou Décision de modération : ni description, identité ni justification.
- Déclarant et modérateur doivent être différents pour chaque décision.
- Rejeter un doublon du même incident concernant le même élément par le même utilisateur ; plusieurs signalements sur un élément restent possibles.
- Les critères communs de complétude, cohérence, comportement suspect, correspondance élément/contact, absence de doublon et absence d’abus s’appliquent avant validation ; voir [les règles métier](../00_STRATEGIE/06_Regles_Metier.md).
- La validation atteste les critères de publication dans la synthèse, jamais une fraude certaine.
- Plusieurs décisions peuvent exister sans imposer de parcours de révision au noyau ; modalités de révision À DÉCIDER.

## Traçabilité du noyau

Décision de modération conserve au minimum tous les champs obligatoires du tableau. Elle constitue l’historique métier du POC. Aucun Journal d’audit technique général n’est nécessaire à cette traçabilité.
Accès privé à l’historique, conservation, protection contre l’altération et cohérence de l’enregistrement avec le statut restent À DÉCIDER. L’interface générale de consultation n’est pas obligatoire.

## Évolutions possibles

- **Contestation** : entité future, hors noyau ; identifiant, signalement, demandeur, motif, date et réponse envisageables. Cardinalités, droits, état et procédure À DÉCIDER. Aucun lien obligatoire de contestation dans le schéma du noyau.
- **Journal d’audit technique général** : entité future, hors noyau ; événements, acteurs, objets, date/heure et contexte envisageables. Couverture, relations, accès et conservation À DÉCIDER. Ne remplace pas Décision de modération.
- **Statuts EN_EXAMEN, A_COMPLETER et RETIRE** : seulement futurs.
- **Indice numérique et niveau de risque** : résultats futurs soumis à une formule validée ; aucun stockage ni calcul requis dans le noyau.

## Questions techniques ouvertes

À DÉCIDER : champs du compte et authentification, préparation/cumul des rôles, types et contraintes physiques futurs à définir dans les migrations Laravel, formats/longueurs, normalisation et unicité, rapport domaine/URL, listes définitives, choix simple/multiple de nature de demande, détection du même incident, modalités d’agrégation des catégories et sens exact de la date du dernier signalement validé, droits privés, conservation/suppression, concurrence et révision.

## Comparaison Décision de modération / Journal d’audit

| Option | Intérêt | Coût et limite |
|---|---|---|
| Séparation future | Décision porte la justification métier ; journal peut suivre connexion, erreurs ou autres opérations transversales | Entité, volume, droits, conservation et corrélation supplémentaires ; risque de duplication |
| Option minimale du POC | Conserver la décision avec tous les champs actés et ses liens | Ne documente pas tous les événements techniques ; suffit à la traçabilité métier décidée |
| Recommandation | Conserver six entités du noyau et le journal comme évolution distincte | Conforme à DEC-022 ; aucune fusion automatique et aucune nouvelle entité obligatoire |

Un journal technique éventuel référencerait la décision sans dupliquer sa justification comme seconde vérité.

## Modèle conceptuel à produire dans Astah

Six classes du noyau selon le tableau ; distinguer attributs métier validés et détails techniques proposés. Montrer Utilisateur–Signalement, Élément–Signalement, Catégorie–Signalement et Signalement–Décision avec les cardinalités indiquées. Relation Utilisateur–Rôle annotée À VALIDER pour le cumul.
Contestation et Journal d’audit uniquement dans une vue d’évolution distincte. Aucune classe Preuve ou stockage de fichier dans le noyau.
Aucun modèle physique ni migration généré ; vérifier types, clés, contraintes, cardinalités et conservation avant toute traduction physique au moyen des migrations Laravel écrites en PHP.
