# Journal IA : ETU1042

> **Exemple fictif.** Chaque usage est déclaré, vérifié, et la décision est justifiée.

- **Nom et prénom** : RANDRIANARIVO Johary
- **Numéro d'étudiant** : ETU4823

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | [DATE] | Claude | Insertion SQLite dans un modèle | **Gardée.** Requête préparée avec `prepare` et `execute`. | Réservation visible dans la liste | [HASH] |
| 2 | [DATE] | Claude | Erreur 500 après `composer start` | **Gardée.** Cause : `;` oublié et mots seuls dans `index.php`, lignes retirées. | Page d'accueil en 200 | [HASH] |
| 3 | [DATE] | Claude | Validation et insertion complètes du formulaire | **Mise de côté.** Va plus loin que T1 (R1 à R4 d'un coup). | Cas testés par Claude de son côté ; les miens viendront en T4 | [HASH] |
| 4 | [DATE] | Claude | T1 : route `POST /reserver` et modèle `Formulaire` | **Modifiée.** Fichier placé dans `models/` avec le namespace `App\models`, au lieu de `src/`. | Test « Rakoto » : message de succès | [HASH] |
| 5 | [DATE] | Claude | Erreurs `$pdo` non assigné et 500 sur `POST /reserver` | **Gardée.** `$pdo` créé dans chaque route ; mapping `App\models\` dans `composer.json` puis `composer dump-autoload`. | `POST /reserver` ne donne plus 500 | [HASH] |
| 6 | [DATE] | Claude | T3 : R3 et R4 dans `Formulaire` | **Gardée.** Fonctions `verifierDelai` et `verifierDisponibilite`, appelées dans `inserer`. | N1-15 à N1-24 | [HASH] |

## Bilan personnel

- Une réponse de l'IA incomplète : la première réponse sur le 500 supposait un dossier `src/models/`, alors que mon dossier `models/` est à la racine. Le 500 est resté, et mon vrai code a montré la cause (autoload).
- Une partie que je sais expliquer sans l'IA : la requête préparée de `inserer` (`:client`, `:menu`… puis `lastInsertId()`) et pourquoi `$pdo` est créé dans chaque route.