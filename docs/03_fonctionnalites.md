# Fonctionnalités

Pour chaque fonctionnalité, je décris à quoi elle sert, qui l'utilise, comment elle se déroule et ce qu'on obtient. Les exemples sont inventés pour illustrer ; les références renvoient aux [cas d'utilisation](conception/cas_utilisation.md), aux [règles métier](04_regles_metier.md), aux [routes de l'API](conception/api.md) et à la [traçabilité](conception/tracabilite.md).

Les fonctionnalités sont regroupées en quatre catégories :

| Catégorie | Fonctionnalités | Priorité |
|---|---|---|
| Consultation publique | F01 Rechercher, F02 Consulter la synthèse | Obligatoire |
| Comptes | F03 Créer un compte et se connecter | Obligatoire |
| Signalements | F04 Déposer, F05 Suivre ses signalements | Obligatoire |
| Modération | F06 Modérer | Obligatoire |
| | F07 Consulter l'historique de modération | Souhaitable |
| | F08 Contester une décision | Évolution future |

---

## F01 — Rechercher un élément

**À quoi ça sert.** Savoir en une seule recherche ce qu'on sait d'un numéro, d'une adresse e-mail, d'un domaine ou d'une URL.

**Qui.** Tout le monde, sans compte.

**Déroulement.**
1. Sur la page d'accueil, je choisis le type d'élément.
2. Je saisis la valeur et je lance la recherche.
3. Si le format n'est pas valable (par exemple une URL sans `http://`), un message me l'indique et je corrige.
4. La synthèse s'affiche directement (F02).

L'élément est normalisé avant la recherche : `079 123 45 67`, `0041 79 123 45 67` et `+41791234567` donnent le même résultat.

**Exemple.** Je reçois un appel inattendu d'un numéro que je ne connais pas. Avant de rappeler, je le recherche.

**Limites.** La recherche ne dit pas qui appelle ni si une fraude est établie.

**Références.** UC01, UC02 · RM03, RM07, RM14–RM16, RM21, RM25 · A01 · TA01–TA03.

---

## F02 — Consulter la synthèse

**À quoi ça sert.** Rendre l'information compréhensible sans exposer les personnes qui ont signalé.

**Qui.** Tout le monde, sans compte.

**Ce qu'on obtient.**
- l'élément sous sa forme normalisée ;
- le nombre de signalements validés ;
- les catégories d'arnaque principales ;
- la date du dernier signalement validé ;
- un message de prudence.

Seuls les signalements validés sont comptés. Aucune description, aucune identité, aucune justification de modération n'apparaît.

**Quand il n'y a rien.** La synthèse affiche zéro signalement, pas de catégorie ni de date, et rappelle que **l'absence de signalement ne signifie pas l'absence de risque**.

**Exemple.** Le numéro recherché a trois signalements validés, surtout pour « faux support technique », le dernier datant de la semaine passée. Je raccroche si on me rappelle.

**Références.** UC02 · RM07, RM14–RM16, RM18, RM21 · A01 · TA02, TA03.

---

## F03 — Créer un compte et se connecter

**À quoi ça sert.** Rattacher chaque signalement à un compte, et permettre à chacun de suivre les siens.

**Qui.** Toute personne qui veut signaler.

**Déroulement.**
1. Je crée un compte avec les informations demandées, ou je me connecte si j'en ai déjà un.
2. En cas d'erreur (champ manquant, compte déjà existant, identifiants incorrects), un message m'indique quoi corriger.
3. Une fois connectée, j'accède au dépôt et à mon suivi.

**Exemple.** Je veux signaler un faux support technique : je crée d'abord un compte.

**Limites.** Le compte ne garantit pas l'identité réelle de la personne. Les données exactes demandées à l'inscription restent à fixer.

**Références.** UC03, UC04 · RM04, RM11, RM23 · A02, A03 · TA04, TA05.

---

## F04 — Déposer un signalement

**À quoi ça sert.** Transformer un récit en informations structurées, que le modérateur peut évaluer.

**Qui.** Un utilisateur connecté.

**Déroulement.**
1. J'ouvre le formulaire.
2. Je choisis le type d'élément, je saisis sa valeur et je choisis la catégorie d'arnaque.
3. J'indique la date du contact, le canal (appel, SMS, e-mail, site web) et ce que l'interlocuteur demandait.
4. Si l'interlocuteur s'est présenté (« je suis de la police », « service client Swisscom »), je peux le noter.
5. Je décris les faits.
6. Je corrige les erreurs signalées, puis je confirme.
7. Mon signalement est enregistré **en attente**. Il ne compte pas encore dans la synthèse.

Le [formulaire complet](04_regles_metier.md#le-formulaire-de-signalement) est décrit avec les règles métier. Il n'y a aucun fichier à joindre.

**Doublons.** Si j'ai déjà signalé cet élément pour un contact à la même date, mon dépôt est refusé. Je peux en revanche signaler le même élément pour un autre jour, et d'autres personnes peuvent le signaler aussi.

**Exemple.** Un interlocuteur se présentant comme le support de ma banque m'a demandé le code reçu par SMS. Je choisis « fausse autorité », « code de sécurité », et je décris l'appel.

**Limites.** Rien n'est vérifié au moment du dépôt ; c'est le rôle de la modération.

**Références.** UC05 · RM01, RM02, RM04, RM05, RM13, RM19, RM25 · A04 · TA06–TA08, TA21.

---

## F05 — Suivre ses signalements

**À quoi ça sert.** Savoir ce que devient ma déclaration, sans qu'elle soit publiée.

**Qui.** Un utilisateur connecté, pour ses propres signalements uniquement.

**Déroulement.**
1. J'ouvre « Mes signalements ».
2. Je vois la liste, ou un message si je n'en ai encore aucun.
3. J'ouvre un signalement pour relire ce que j'ai déclaré et voir son statut : en attente, validé ou rejeté.

Je ne peux pas accéder aux signalements des autres.

**Références.** UC06 · RM12, RM21 · A05, A06 · TA09–TA11.

---

## F06 — Modérer un signalement

**À quoi ça sert.** Appliquer des critères communs et garder une trace de chaque décision, pour qu'elle reste explicable.

**Qui.** Un modérateur, sur les signalements des autres uniquement.

**Déroulement.**
1. J'ouvre la file des signalements en attente. Les miens n'y figurent pas.
2. J'en choisis un et j'examine le formulaire et, s'il y en a, les décisions précédentes.
3. J'applique les [critères de modération](04_regles_metier.md#critères-de-modération).
4. Je choisis **valider** ou **rejeter** et j'écris une justification. Elle est obligatoire.
5. La décision est enregistrée avec l'ancien et le nouveau statut, mon nom, la date et l'heure. Elle ne peut plus être modifiée.

Si le signalement est validé, il compte désormais dans la synthèse.

**Refus.** L'action est refusée si j'essaie de traiter mon propre signalement, si la justification manque ou si je n'ai pas le rôle de modérateur. Avoir seulement le rôle d'administrateur ne suffit pas.

**Exemple.** Un signalement décrit un appel mais l'élément signalé est une adresse e-mail, sans rapport avec le récit. Je le rejette en expliquant l'incohérence.

**Limites.** Valider ne prouve pas la fraude.

**Références.** UC07 · RM06–RM11, RM13, RM15, RM22, RM24 · A07–A09 · TA12–TA16, TA20, TA22.

---

## F07 — Consulter l'historique de modération *(souhaitable)*

**À quoi ça sert.** Comprendre les décisions déjà prises sur un signalement, par exemple avant d'en corriger une.

**Qui.** Le modérateur qui examine le signalement. Jamais le public.

**Ce qu'on obtient.** La liste des décisions : ancien et nouveau statut, justification, auteur, date.

Les décisions sont conservées dès le départ. Ce qui est optionnel ici, c'est un écran dédié pour les consulter.

**Références.** UC09 · RM09, RM21, RM22, RM24 · A12 · TA18.

---

## F08 — Contester une décision *(évolution future)*

**L'idée.** Permettre à quelqu'un qui estime qu'un signalement a été mal jugé (par exemple le titulaire légitime d'un numéro) de demander un réexamen. Une personne habilitée instruirait la demande et motiverait sa réponse.

Je ne la réalise pas dans le POC : il faudrait d'abord définir qui peut contester, comment identifier un signalement qui n'est pas public, et quels effets aurait une contestation acceptée.

**Références.** UC10 · RM21 · A13 · TA19.
