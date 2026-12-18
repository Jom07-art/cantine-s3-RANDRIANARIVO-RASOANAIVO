# Journal de travail : ETU4823

> **Exemple fictif**, rempli pour montrer le niveau attendu. Les noms, les numéros et les hash sont inventés.

- **Nom et prénom** : RANDRIANARIVO Johary
- **Numéro d'étudiant** : ETU4823
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/Jom07-art/cantine-s3-RANDRIANARIVO-RASOANAIVO
- **Binôme** : RASOANAIVO Parfait (ETU5081)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 13:52 | Dépôt public créé, premier commit « Projet de départ » | 49d572c | 1er push vers GitHub | Parfait a cloné le dépôt et lancé la page : elle voit la même liste de 10 réservations |
| 2026-12-18 14:15 | Mise en route effectuée (`composer install`, `php bin/init-db.php`, `composer start`) | 8da70ff | Page d'accueil affichée | Relu par Parfait |
| 2026-12-18 14:41 | T1 (début) : route `POST /reserver` créée dans `public/index.php` ; journaux rangés dans `journal/` | 9f7042f | Aucun jeu d'essai (T1 enregistre avec `montant = 0`, sans contrôle) | Parfait : relecture de la route |
| 2026-12-18 15:33 | T1 (fin) : modèle `Formulaire::inserer` dans `models/` (renvoie `status` et `message`), autoload Composer, message de résultat affiché | [HASH] | Test à la main : client « Rakoto », menu classique, 20 couverts, du 2026-04-10 au 2026-04-10. Résultat attendu : message « Réservation n°11 enregistrée… » et nouvelle ligne dans la liste | Parfait : relecture du modèle `Formulaire` et de la route |

## Difficultés rencontrées

- **Erreur 500 après `composer start`.** Cause : erreur de syntaxe PHP dans `public/index.php`. Il manquait un `;` après `$validite = formulaireValide($donnees)` et j'avais laissé des mots seuls (`menu`, `couverts`, `date_debut`…) qui ne sont pas des instructions. Solution : retirer ces lignes et faire la tâche T1 seule, sans validation.
- **`Use of unassigned variable '$pdo'`.** Chaque route Flight est une fonction : elle ne voit pas les variables d'une autre route. Solution : écrire `$pdo = Database::connexion();` au début de chaque route et passer `$pdo` en paramètre à `Formulaire::inserer($pdo, $donnees)`.
- **500 sur `POST /reserver` : classe `App\models\Formulaire` introuvable.** Causes : le dossier `models/` est à la racine alors que Composer ne cherche `App\` que dans `src/` ; le fichier avait `namespace App;` au lieu de `namespace App\models;` ; l'`INSERT` était en commentaire (`$id` n'existait donc pas). Solution : `namespace App\models;`, ajout de `"App\\models\\": "models/"` dans `composer.json`, puis `composer dump-autoload`, et `INSERT` décommenté.

## Apprentissages

Avec l'autoload PSR-4, le namespace d'une classe doit correspondre au dossier où se trouve le fichier. Quand Flight affiche seulement « 500 », la vraie cause est dans le message de l'erreur, pas dans le code 500 lui-même : il faut l'afficher (ou lire le terminal) avant de chercher.