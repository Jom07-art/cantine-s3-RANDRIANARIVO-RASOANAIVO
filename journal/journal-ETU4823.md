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
| 2026-12-18 14:15 | Mise en route effectuée | 8da70ff | Page d'accueil affichée | Relu par Parfait |
| 2026-12-18 14:41 | T1 (début) : route `POST /reserver` | | Aucun (montant = 0, sans contrôle) | Parfait : relecture de la route |
| 2026-12-18 15:33 | T1 (fin) : modèle `Formulaire::inserer`, message de résultat | 9b024e7 | Test à la main : « Rakoto », classique, 20 couverts, 2026-04-10 | Parfait : relecture du modèle |
| 2026-12-18 15:45 | T3 : R3 (délai) et R4 (disponibilité) dans `Formulaire` | c92c4e6 | N1-15 à N1-24 | Parfait : relecture de `verifierDelai` et `verifierDisponibilite` |
| 2026-12-18 16:46 | Débogage 500 : `Flight` namespace, `db` dans `public/index.php`, `nb_couverts` -> `couverts` + réponses questions | [HASH] | Vérification `localhost:8000`, `sqlite3 data/cantine.db ".schema"` | À relire par Parfait |

## Difficultés rencontrées

- **Erreur 500** : un `;` oublié et des mots seuls dans `index.php`. Lignes corrigées.
- **`$pdo` non assigné** : chaque route crée son `$pdo` et le passe au modèle en paramètre.
- **Classe `App\models\Formulaire` introuvable** : le dossier `models/` n'était pas dans l'autoload. Ajout de `"App\\models\\": "models/"` dans `composer.json` puis `composer dump-autoload`.

## Apprentissages

Le namespace d'une classe doit correspondre à son dossier. Quand Flight affiche « 500 », il faut lire le message de l'erreur pour trouver la cause.