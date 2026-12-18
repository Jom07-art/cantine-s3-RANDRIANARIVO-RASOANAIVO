# Journal IA : ETU1042

> **Exemple fictif.** Chaque usage est déclaré, vérifié, et la décision est justifiée.

- **Nom et prénom** : RANDRIANARIVO Johary
- **Numéro d'étudiant** : ETU4823

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | [DATE] | Claude | Comment on insère dans une base SQLite dans un modèle ? | **Gardée.** J'ai gardé le code d'insertion (requête préparée avec `prepare` et `execute`). | Formulaire rempli avec « Rakoto » : la réservation doit apparaître dans la liste de la page | [HASH] |
| 2 | [DATE] | Claude | J'ai une erreur 500 après `composer start` (mon `index.php` avec la route `POST /reserver` non terminée) | **Gardée.** L'erreur venait de la syntaxe : un `;` oublié et des mots seuls (`menu`, `couverts`…). J'ai retiré ces lignes. | Relance de `composer start` : la page d'accueil s'affiche (GET / répond 200 dans le terminal) | [HASH] |
| 3 | [DATE] | Claude | Compléter `formulaireValide`, l'insertion et les messages de succès ou d'erreur | **Mise de côté.** La réponse couvrait R1 à R4 d'un coup, ce qui dépasse T1 (R1 et R2 sont dans T2, R3 et R4 dans T3). Je n'ai gardé que l'idée d'un tableau `status` / `message` et de l'`INSERT` préparé. | Claude a testé cette version sur N1-01 à N1-24 de son côté. Moi, je passerai les jeux d'essai à la tâche T4. | [HASH] |
| 4 | [DATE] | Claude | Faire seulement T1 : lire le formulaire, enregistrer avec `montant = 0`, afficher un message de résultat | **Gardée.** Code de la route `POST /reserver` sans validation, comme demandé pour T1. | Test à la main : « Rakoto », classique, 20 couverts, 2026-04-10 → message de succès et ligne ajoutée | [HASH] |
| 5 | [DATE] | Claude | Mettre la fonction d'insertion dans le modèle `Formulaire`, qui renvoie un tableau avec `status` et `message` | **Modifiée.** La réponse plaçait le fichier dans `src/Formulaire.php`. Mon projet a un dossier `models/` à la racine : j'ai gardé la méthode `Formulaire::inserer($pdo, $donnees)` mais changé l'emplacement et le namespace (`App\models`). | Même test à la main : le message vient bien de `$resultat['message']` et le type de `$resultat['status']` | [HASH] |
| 6 | [DATE] | Claude | Erreur de l'éditeur : `Use of unassigned variable '$pdo'` | **Gardée.** Explication : une route est une fonction, donc `$pdo = Database::connexion();` doit être écrit dans chaque route, puis passé au modèle en paramètre. | Relecture de mon `index.php` : chaque route crée son propre `$pdo`, l'erreur de l'éditeur disparaît | [HASH] |
| 7 | [DATE] | Claude | `POST /reserver` donne toujours une erreur 500 (mon dossier `models/` à la racine) | **Gardée.** Trois causes repérées : `models/` absent de l'autoload Composer, `namespace App;` au lieu de `App\models;`, `INSERT` en commentaire. Correction : ligne `"App\\models\\": "models/"` dans `composer.json` puis `composer dump-autoload`. | Après `composer dump-autoload` : `POST /reserver` ne donne plus 500 et le message de succès s'affiche | [HASH] |
| 8 | [DATE] | Claude | Comment voir la vraie cause d'un 500 dans Flight ? | **Gardée.** Bloc `Flight::map('error', ...)` qui affiche le message de l'exception dans la page, au lieu de « 500 » seul. | Provoquer une erreur volontaire (nom de classe faux) : le message rouge apparaît dans la page | [HASH] |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : pour l'erreur 500, la première réponse supposait que mon modèle était dans `src/models/` et ne correspondait pas à mon projet, où le dossier `models/` est à la racine. Le 500 est resté, et en envoyant mon vrai code on a vu que l'autoload ne connaissait pas ce dossier (et que l'`INSERT` était en commentaire).