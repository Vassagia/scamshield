# Glossaire

| Terme | Ce que j'entends par là |
|---|---|
| Acteur | Rôle extérieur au système qui l'utilise pour atteindre un objectif : visiteur, utilisateur inscrit, modérateur, administrateur. |
| Administrateur | Personne qui gère les comptes et les rôles. Ce rôle ne donne pas, à lui seul, le droit de modérer. |
| API | Interface qui permet à un logiciel d'utiliser les fonctions d'un autre. |
| API REST | API organisée autour de ressources désignées par des URI et manipulées avec les verbes HTTP (GET, POST…). Ici, les échanges se font en JSON. |
| Authentification | Vérifier qu'une personne est bien le titulaire du compte avec lequel elle se connecte. |
| Autorisation | Vérifier qu'un compte a le droit de faire une action donnée. |
| Cas d'utilisation | Description de ce qu'un acteur fait avec le système pour atteindre un objectif. |
| Catégorie | Type d'arnaque suspectée (hameçonnage, faux colis, faux support technique…). Un signalement en a une seule. |
| Contestation | Demande de réexamen d'une décision. C'est une évolution, hors du POC. |
| Décision de modération | Trace d'une décision prise sur un signalement : qui, quand, ancien et nouveau statut, justification. Elle est définitive. |
| Donnée personnelle | Information qui se rapporte à une personne identifiée ou identifiable. |
| Élément | Ce qu'on recherche ou ce qu'on signale : un numéro de téléphone, une adresse e-mail, un nom de domaine ou une URL. |
| Faux positif | Élément légitime associé à tort à une suspicion. C'est le risque principal d'un service comme celui-ci. |
| Indice de risque | Note calculée qui résumerait le risque d'un élément. Il n'y en a pas dans le POC. |
| Migration | Fichier PHP qui décrit la création ou la modification d'une table ; Laravel génère lui-même le SQL correspondant (approche « code first »). |
| Modérateur | Personne qui examine les signalements des autres et décide de les valider ou de les rejeter, avec une justification. |
| Normalisation | Mise sous une forme unique d'un élément, pour que `079 123 45 67` et `+41791234567` désignent le même numéro. |
| POC | Proof of Concept : réalisation limitée qui démontre qu'une idée fonctionne. |
| Règle métier | Principe qui gouverne le comportement attendu du système. |
| Route | Point d'entrée de l'API, défini par un verbe HTTP et une URI. |
| Seeder | Fichier qui remplit la base avec des données de départ, par exemple la liste des catégories. |
| Signalement | Déclaration d'un utilisateur au sujet d'un élément qui l'a contacté de manière suspecte. |
| Statut | État de traitement d'un signalement : en attente, validé ou rejeté. |
| Synthèse | Ce que voit le public quand il recherche un élément : nombre de signalements validés, catégories principales, date du dernier signalement validé et message de prudence. |
| Validation | Décision qui fait compter un signalement dans la synthèse. Elle atteste que le signalement respecte les critères de publication, pas que la fraude est prouvée. |
