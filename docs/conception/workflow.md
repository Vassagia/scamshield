# Processus de signalement — ScamShield.ch

Deuxième mise à jour du 10.09.2026. Parcours du noyau validé :
Utilisateur authentifié → formulaire structuré → contrôles → EN_ATTENTE → examen du modérateur → VALIDE ou REJETE avec décision justifiée.

## Informations du formulaire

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

## Parcours du POC

1. Vérifier le compte connecté.
2. Saisir le formulaire structuré, sans téléversement.
3. Contrôler présence et validité des champs. Formats et normalisation techniques À DÉCIDER.
4. Enregistrer le signalement lié à son élément et au déclarant, en EN_ATTENTE, puis confirmer le dépôt.
5. Le modérateur consulte les signalements à traiter ; exclure l’examen de ses propres déclarations, y compris par accès direct.
6. Examiner les informations selon les critères communs ci-dessous. L’examen ne crée aucun statut supplémentaire.
7. Décider VALIDE ou REJETE avec justification obligatoire.
8. Enregistrer l’historique : identifiant de décision, signalement, modérateur, ancien statut, nouveau statut, justification, date et heure.
9. Rendre le statut accessible dans le suivi personnel privé. Seuls les VALIDE contribuent à la synthèse agrégée publique.
10. La recherche publique retourne directement les agrégats et la prudence requise ; aucun score n’est nécessaire.

## Trois statuts du POC

| Statut | Sens |
|---|---|
| EN_ATTENTE | Déclaration déposée, sans contribution publique |
| VALIDE | Critères de publication respectés ; contribution à la synthèse, sans certification de fraude |
| REJETE | Déclaration rejetée avec justification, sans contribution publique |

Transitions minimales : EN_ATTENTE → VALIDE ou EN_ATTENTE → REJETE.
Un signalement peut avoir plusieurs décisions dans son historique, même si ce parcours n’en nécessite normalement qu’une. Révision, droits associés et concurrence restent À DÉCIDER ; cette cardinalité n’autorise pas une transition supplémentaire par elle-même.

## Critères communs de modération

Pour valider, le modérateur vérifie :
1. la complétude des champs obligatoires ;
2. la cohérence des informations entre elles ;
3. la description d’un comportement objectivement suspect ;
4. la correspondance entre l’élément signalé et le contact décrit ;
5. l’absence de doublon du même incident concernant le même élément déposé par le même utilisateur ;
6. l’absence d’indice manifeste d’utilisation abusive.

Un comportement suspect peut notamment comprendre une demande d’argent, d’identifiants ou de codes, de données personnelles, une invitation à cliquer sur un lien, une demande d’installation de logiciel ou une usurpation apparente d’identité ou d’organisation. Le contexte factuel doit être examiné : cocher une nature de demande ne suffit pas à valider automatiquement.

Rejeter un signalement incomplet au point de ne pas être évaluable, incohérent, sans rapport avec une tentative d’arnaque, manifestement abusif ou malveillant, ou doublon du même incident concernant le même élément par le même utilisateur.

La validation confirme seulement le respect des critères de publication de ScamShield.ch ; elle ne certifie pas la fraude. « Publication » désigne la contribution à la synthèse agrégée, jamais la publication de la déclaration individuelle.

## Restitution et traçabilité

Nombre de signalements validés, catégories principales, date du dernier signalement validé, élément normalisé et message de prudence forment la synthèse. Aucun signalement individuel, description, identité ou justification n’est public.
La trace métier est assurée par Décision de modération, sans journal d’audit technique général obligatoire. Accès privé à l’historique, durée de conservation et protections À DÉCIDER.

## Évolutions possibles

EN_EXAMEN, A_COMPLETER et RETIRE sont retirés du POC. Les parcours correspondants, la contestation, une interface générale d’historique et le journal d’audit technique général restent des évolutions.
Indice numérique et niveau de risque ne pourront être ajoutés qu’après validation d’une formule.
Pour ces évolutions, acteurs, transitions, délais, notifications et effets restent À DÉCIDER ; aucune suspension ou retrait automatique lié à une contestation n’est décidé.

## Modèles d’activité et d’états à produire dans Astah

**Activité du noyau — contenu attendu, non réalisé :** partitions Utilisateur authentifié, Système et Modérateur ; début, formulaire, contrôle de connexion/données, branche erreur ou enregistrement EN_ATTENTE, examen interdit si propre déclaration, application des critères, décision justifiée VALIDE/REJETE, conservation de la trace, suivi privé et synthèse. Les gardes doivent être lisibles ; aucun téléversement ni calcul de score requis.

**États du noyau — contenu attendu, non réalisé :** création → EN_ATTENTE ; transitions motivées vers VALIDE et REJETE. Étiqueter l’événement, la garde et l’action de conservation. Ne pas assimiler un écran d’examen à un état EN_EXAMEN persisté.
**Vue avancée séparée :** EN_EXAMEN, A_COMPLETER et RETIRE documentés comme futurs. Reprise après complément, acteur de retrait et réouverture À DÉCIDER ; ne pas dessiner ces transitions comme déjà autorisées.

Conventions proposées : noms cohérents avec RM06, sens de lecture simple, légende distinguant noyau et futur, renvois UC05/UC07 et TA08/TA13–TA16/TA23. Aucun fichier Astah n’est créé ici.

## Précisions de validation C1

Le risque de faux positif, le conflit d’intérêts et la présence d’éléments factuels suffisamment précis ou potentiellement vérifiables sont des critères complémentaires de vigilance validés (DEC-028). Ils complètent les critères minimaux DEC-024/RM08 sans les remplacer. Aucun ne suffit isolément à valider une déclaration : le modérateur apprécie l’ensemble du contexte. « Vérifiable » n’exige aucune preuve téléversée ; aucun fichier justificatif n’est ajouté au POC. Le conflit d’intérêts inclut au minimum l’auto-examen déjà interdit.

RM02/RM13 restent validées : le même utilisateur ne peut pas déposer plusieurs fois le même incident concernant le même élément. Les critères techniques permettant d’identifier ce même incident restent À DÉCIDER ; TA21 est conditionnel avant cette décision. Aucune comparaison naïve du texte libre n’est imposée. Plusieurs incidents concernant le même élément ou les déclarations de plusieurs utilisateurs sur ce même élément ne constituent pas, à eux seuls, un doublon.

Le score ou la réputation du compte déclarant, l’utilisation automatique du comportement historique du compte, un nombre minimal de signalements concordants, un seuil de corroboration et un score de crédibilité restent des évolutions non actées. Ils demanderaient davantage de données et risqueraient d’introduire des biais ou une fausse objectivité.

TA23 est un contrôle de conformité documentaire et technique du noyau à comparer à la documentation validée, au modèle, au contrat API, au comportement du POC et à la démonstration finale ; il n’est pas exécuté ici.
