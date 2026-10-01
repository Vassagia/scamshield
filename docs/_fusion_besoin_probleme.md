# Besoin et problème

## Problème identifié

Lorsqu'une personne reçoit un appel, un e-mail ou une communication suspecte, il peut être difficile de déterminer rapidement si l'élément utilisé pour la contacter fait l’objet de signalements relatifs à des tentatives d’arnaque présumées.

Les informations permettant d'évaluer ce risque peuvent être dispersées entre différentes plateformes, moteurs de recherche, organismes officiels et témoignages d'utilisateurs.

Le problème n'est donc pas uniquement l'absence d'information, mais également son accessibilité, sa structuration et sa réutilisation.

## Besoin

Le besoin identifié est de disposer d'un service permettant de vérifier rapidement la réputation d'un élément potentiellement suspect.

Dans le cadre du POC, les éléments pris en charge sont :

- les numéros de téléphone ;
- les adresses e-mail ;
- les noms de domaine ;
- les URL.

## Réponse proposée

ScamShield.ch centralise des signalements structurés, les soumet à modération et expose uniquement une synthèse publique agrégée par l’intermédiaire d’une API REST. Les signalements individuels, descriptions, identités et justifications de modération ne sont pas publics.

L’application cliente interroge cette API pour obtenir une synthèse factuelle de l’élément recherché : nombre de signalements validés, catégories principales, date du dernier signalement validé et message de prudence. Le POC fonctionne sans score ; indice numérique et niveau de risque sont des évolutions soumises à une formule validée.

## Valeur ajoutée recherchée

ScamShield.ch n'est pas conçu uniquement comme un site de consultation.

Le cœur du projet est un service de réputation antifraude réutilisable grâce à son API. Le client ScamShield.ch est son premier consommateur ; l’ouverture aux applications tierces reste hors du POC.

## Hypothèses à vérifier

Les points suivants devront être vérifiés par une recherche de marché et de solutions existantes :

- importance réelle du besoin en Suisse ;
- solutions similaires existantes ;
- informations déjà fournies par les autorités suisses ;
- plateformes de réputation de numéros, e-mails ou domaines existantes ;
- existence d'API similaires ;
- lacunes des solutions actuellement disponibles ;
- pertinence d'une approche spécifique au contexte suisse.

## Registre des besoins de conception

Les identifiants suivants structurent la traçabilité ; ils ne constituent pas des résultats d’enquête.

| ID | Besoin | Provenance / état |
|---|---|---|
| B01 | Comprendre un contact suspect | Déduit des objectifs documentés ; correspondance documentaire validée sous réserve des corrections C1 |
| B02 | Créer un compte et accéder aux fonctions nécessitant une authentification | Déduit des objectifs documentés ; correspondance documentaire validée sous réserve des corrections C1 |
| B03 | Déclarer des faits structurés | Déduit des objectifs documentés ; correspondance documentaire validée sous réserve des corrections C1 |
| B04 | Suivre ses propres déclarations | Déduit des objectifs documentés ; correspondance documentaire validée sous réserve des corrections C1 |
| B05 | Examiner et tracer une décision | Déduit des objectifs documentés ; correspondance documentaire validée sous réserve des corrections C1 |
| B06 | Maîtriser les autorisations | Déduit des objectifs documentés ; correspondance documentaire validée sous réserve des corrections C1 |
| B07 | Relire un historique de modération | Déduit des objectifs documentés ; correspondance documentaire validée sous réserve des corrections C1 |
| B08 | Demander un réexamen | Déduit des objectifs documentés ; correspondance documentaire validée sous réserve des corrections C1 |

Voir [la matrice de traçabilité](../01_CONCEPTION/tracabilite_acceptation.md). Les hypothèses de marché et de besoin suisse restent à vérifier par des sources et entretiens réels.

B02 couvre la création du compte, l’authentification, l’accès aux fonctions privées et le rattachement des signalements à un utilisateur identifié par le système. Cette identification porte sur le compte ; elle ne signifie pas que l’identité civile réelle de la personne est vérifiée.
