# Journal de travail : ETU5081

> **Exemple fictif**, rempli pour montrer le niveau attendu. Les noms, les numéros et les hash sont inventés.

- **Nom et prénom** : Rasoanaivo Radonirina Parfait
- **Numéro d'étudiant** : ETU5081
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/Jom07-art/cantine-s3-RANDRIANARIVO-RASOANAIVO
- **Binôme** : Randrianarivo Johary (ETU5081)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-21 13:40 | Clone du dépôt, `composer install`, `php bin/init-db.php`, page affichée | 3e7a1b0 | Page d'accueil affichée | Lecture du premier commit « Projet de départ » |
| 2026-12-24 13:48 | Finition de calcul de prix | 43209cb | 1 - 2 - 3 - 9 | 
| 2026-12-24 14:39 | Finition annulation | 1d48e1d | | |
## Difficultés rencontrées

- **Push refusé.** Tahina avait poussé avant moi : message « rejected ... fetch first ». Solution : `git pull`, puis `git push` (étape « push refusé » de `AIDE-GIT.md`).
- **Réservations annulées dans R4.** Ma requête additionnait toutes les lignes. Il fallait ajouter `statut = 'confirmee'`. Le cas N1-22 (80 + 40 = 120) l'a montré.
- **Arrondi.** J'avais fait un arrondi vers le bas : 4 950 Ar devenait 4 900 Ar au lieu de 5 000 Ar (cas N2-05).

## Apprentissages

J'ai compris l'ordre de calcul : base, majoration, remise, puis arrondi. Si on arrondit avant la remise, le montant final change. J'ai aussi compris que le travail en binôme sert surtout à tester le code de l'autre : mes erreurs, c'est Tahina qui les a trouvées.
