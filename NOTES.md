# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | | ETU | |
| Étudiant B | Rasoanaivo Radonirina Parfait | ETU5081 | parfaitsoanaivo |

Adresse du dépôt public : https://github.com/Jom07-art/cantine-s3-RANDRIANARIVO-RASOANAIVO

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Déjà parce que côté client on peut tout bypasser : inspecteur/DevTools, curl, modifier le HTML ou envoyer un POST direct, et hop, le type="number" ou date ne sert plus à rien. En plus, selon le navigateur ou la locale, les formats/arrondis font parfois n'importe quoi. Du coup on est obligé de re-vérifier côté serveur (même si bon, des fois on a un peu la flemme de tout refaire).
2. Dans mon code, je le mettrais surtout dans la requête SQL de calcul de dispo / Formulaire.php (genre filtrer sur statut = 'confirmee' ou statut != 'annulee', vu le CHECK dans reservations), et éventuellement un petit garde-fou avant l'insertion.
Si on l'oublie, Mme Hanta verrait une dispo fausse : des couverts qui paraissent encore pris alors que les gens ont annulé, donc des refus de réservation alors qu'il reste de la place (ou des chiffres qui collent pas avec la réalité).
3. Un ordre fixe évite de planter ou d'afficher un message bizarre, genre tester date_fin < date_debut alors que les dates sont vides ou mal écrites, ou faire un calcul avec un truc pas numérique.

### Niveau 2

1. 
2. 
3. 
