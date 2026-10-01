# Règles métier — ScamShield.ch

État applicable après validation humaine du 10.09.2026. Les nouvelles décisions DEC-018 à DEC-024 précisent les règles antérieures ; leur historique demeure dans le journal.

| ID | Règle actuelle |
|---|---|
| RM01 | Élément et Signalement sont distincts. Un élément est un téléphone, une adresse e-mail, un domaine ou une URL. |
| RM02 | Plusieurs signalements peuvent concerner un même élément. Le doublon interdit est le même incident concernant le même élément déclaré par le même utilisateur. |
| RM03 | Recherche publique et restitution directe d’une synthèse agrégée, sans accès aux déclarations individuelles. |
| RM04 | Le dépôt nécessite un compte authentifié et le formulaire structuré obligatoire ci-dessous. |
| RM05 | Tout nouveau signalement reçoit EN_ATTENTE. |
| RM06 | Le POC doit implémenter uniquement EN_ATTENTE, VALIDE et REJETE. |
| RM07 | Seuls les VALIDE contribuent au résultat public agrégé ; les EN_ATTENTE et REJETE n’y contribuent pas. |
| RM08 | La validation exige les critères minimaux ci-dessous. |
| RM09 | Chaque décision est justifiée et conservée avec identifiant, signalement, modérateur, ancien statut, nouveau statut, date et heure. |
| RM10 | Le modérateur ne peut pas examiner ni décider sur son propre signalement. |
| RM11 | Gestion des comptes/rôles et modération sont distinctes ; le rôle administrateur seul n’autorise pas à modérer. |
| RM12 | Le suivi personnel est privé et limité aux signalements de l’utilisateur connecté, y compris lorsqu’un modérateur ou administrateur agit comme déclarant. Cet accès ne permet pas l’auto-modération. |
| RM13 | Rejeter le doublon du même incident concernant le même élément par le même utilisateur. La méthode de détection technique reste À DÉCIDER, pas le principe. |
| RM14 | Le résultat public ne comporte que la synthèse : nombre de signalements validés, catégories principales, date du dernier signalement validé et message de prudence ; l’API restitue aussi l’élément normalisé. |
| RM15 | Une validation confirme le respect des critères de publication dans la synthèse ; elle ne certifie pas la fraude. |
| RM16 | L’absence de signalement validé ne signifie pas absence de risque ; le message public doit le préciser. |
| RM17 | La contestation reste une évolution prévue, hors implémentation obligatoire du POC. |
| RM18 | Indice numérique et niveau de risque sont hors noyau et nécessitent une formule validée. La synthèse fonctionne sans score. |
| RM19 | Aucun fichier justificatif ni capture n’est téléversé dans le POC ; aucun champ de téléversement. |
| RM20 | Le client ScamShield.ch est le premier consommateur ; ouverture API aux tiers hors POC. |
| RM21 | Signalements individuels, descriptions, identités et justifications de modération ne sont pas publics. |
| RM22 | La traçabilité du POC repose sur Décision de modération. Plusieurs décisions peuvent être conservées par signalement ; le parcours minimal n’en nécessite normalement qu’une. |
| RM23 | Une gestion minimale du rôle de modérateur est nécessaire. Une interface administrative complète n’est pas obligatoire si les comptes de démonstration et rôles sont préparés autrement. |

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

## Critères de validation et de rejet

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

L’incomplétude est contrôlée au dépôt ; si une déclaration néanmoins présente est incomplète au point de ne pas être évaluable, elle doit être rejetée en modération. Aucun parcours A_COMPLETER n’est nécessaire au POC.

## Évolutions possibles

EN_EXAMEN, A_COMPLETER, RETIRE, interface générale d’historique, journal d’audit technique général et contestation restent hors noyau. Leurs procédures ne sont pas définies comme règles actuelles.

## Modalités encore ouvertes

À DÉCIDER : longueurs et formats techniques, listes définitives, choix simple/multiple de nature de demande, normalisation et détection technique du même incident, agrégation des catégories principales, préparation/cumul des rôles, autorisations privées d’historique, conservation et protection des données, concurrence et révision.
Pour les évolutions seulement : formule, seuils et catégories de risque ; procédures de contestation et statuts futurs.

## Précisions de consolidation confirmées par Ana

Le 10.09.2026, Ana a confirmé la conservation des arbitrages validés : DEC-018 à DEC-024 demeurent applicables. Les champs métier du formulaire et les critères minimaux ne redeviennent pas des propositions.

RM24 — Le modérateur peut consulter l’historique nécessaire à la modération dans un contexte privé autorisé. La forme complète de l’interface F07 est avancée souhaitable ; autres habilitations et limites précises restent À DÉCIDER. Cette règle ne rend aucune justification publique.

## Critères complémentaires de vigilance — validés

Le risque de faux positif, le conflit d’intérêts et la présence d’éléments factuels suffisamment précis ou potentiellement vérifiables sont des critères complémentaires de vigilance validés (DEC-028). Ils complètent les critères minimaux DEC-024/RM08 sans les remplacer. Aucun ne suffit isolément à valider une déclaration : le modérateur apprécie l’ensemble du contexte. « Vérifiable » n’exige aucune preuve téléversée ; aucun fichier justificatif n’est ajouté au POC. Le conflit d’intérêts inclut au minimum l’auto-examen déjà interdit.

## Évolutions de l’évaluation non actées

Le score ou la réputation du compte déclarant, l’utilisation automatique du comportement historique du compte, un nombre minimal de signalements concordants, un seuil de corroboration et un score de crédibilité restent des évolutions non actées. Ils demanderaient davantage de données et risqueraient d’introduire des biais ou une fausse objectivité.

Les demandes d’argent, de données confidentielles et l’usurpation apparente restent des comportements à examiner, pas des preuves suffisantes isolément.

La « demande éventuelle de complément » relève du parcours avancé A_COMPLETER, hors noyau. Un signalement non évaluable reste rejeté dans le parcours minimal selon les critères actés.

Références : [scénarios](../01_CONCEPTION/use_cases.md), [tests](../01_CONCEPTION/tracabilite_acceptation.md).

RM02/RM13 restent validées : le même utilisateur ne peut pas déposer plusieurs fois le même incident concernant le même élément. Les critères techniques permettant d’identifier ce même incident restent À DÉCIDER ; TA21 est conditionnel avant cette décision. Aucune comparaison naïve du texte libre n’est imposée. Plusieurs incidents concernant le même élément ou les déclarations de plusieurs utilisateurs sur ce même élément ne constituent pas, à eux seuls, un doublon.
