# Processus de signalement

## Le parcours d'un signalement

```
Utilisateur connecté → formulaire → contrôles → EN ATTENTE → examen par un modérateur → VALIDÉ ou REJETÉ (décision justifiée)
```

1. L'utilisateur doit être connecté.
2. Il remplit le formulaire, sans joindre de fichier.
3. Le système contrôle les champs et normalise l'élément. Il refuse le dépôt si un champ manque, si une valeur est invalide ou si le même incident a déjà été signalé.
4. Le signalement est enregistré **en attente**, lié à son élément et à son déclarant. Le dépôt est confirmé.
5. Un modérateur ouvre la file des signalements en attente. Ses propres signalements n'y figurent pas, et il ne peut pas non plus y accéder directement.
6. Il examine le signalement selon les [critères de modération](../04_regles_metier.md#critères-de-modération).
7. Il valide ou rejette, avec une justification obligatoire.
8. La décision est conservée : signalement, modérateur, ancien et nouveau statut, justification, date et heure.
9. Le déclarant voit le nouveau statut dans son suivi. Si le signalement est validé, il compte désormais dans la synthèse publique.

## Les statuts

| Statut | Ce que ça veut dire |
|---|---|
| EN_ATTENTE | Le signalement est déposé et attend d'être examiné. Il ne compte pas dans la synthèse. |
| VALIDE | Il respecte les critères de publication et compte dans la synthèse. Ça ne prouve pas la fraude. |
| REJETE | Il a été rejeté avec une justification. Il ne compte pas dans la synthèse. |

```
           ┌──────────► VALIDE
EN_ATTENTE ┤
           └──────────► REJETE
```

Le parcours normal ne demande qu'une décision. Comme une décision ne se modifie pas, une erreur se corrige en ajoutant une nouvelle décision ; un signalement peut donc en avoir plusieurs dans son historique.

## Ce qui est public, ce qui ne l'est pas

La synthèse publique contient l'élément normalisé, le nombre de signalements validés, les catégories principales, la date du dernier signalement validé et un message de prudence. Le reste (les signalements eux-mêmes, les descriptions, les identités, les justifications) reste privé.

L'historique des décisions sert de trace. Je n'ai pas prévu de journal technique de tous les événements du système ; ce serait une évolution.

## Diagrammes à produire

- **Diagramme d'activité** du parcours ci-dessus, avec trois couloirs : utilisateur, système et modérateur. On y voit la branche « refus » au dépôt et l'interdiction d'examiner ses propres signalements.
- **Diagramme d'états** du signalement : création en attente, puis transition vers validé ou rejeté, chaque fois avec la conservation d'une décision.

## Pour plus tard

Des statuts intermédiaires (« en cours d'examen », « à compléter », « retiré »), la contestation et un journal technique général. Je ne les dessinerai que dans une vue séparée, clairement marquée comme future.
