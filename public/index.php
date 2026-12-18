<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\models\Formulaire;

Flight::set('flight.views.path', __DIR__ . '/../views');
Flight::map('error', function (Throwable $e) {
    $details = $e->getMessage()
        . "\n\nFichier : " . $e->getFile() . ' ligne ' . $e->getLine()
        . "\n\nStack trace :\n" . $e->getTraceAsString();

    echo '<pre style="color:red">'
        . htmlspecialchars($details, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
        . '</pre>';
});
// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});
function formulaireValide($donnees){}
Flight::route('POST /reserver',function(){
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();
    $resultat = Formulaire::inserer($pdo, $donnees);
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $resultat['message'],
        'type' => $resultat['status'],
        'saisie' => $resultat['status'] === 'erreur' ? $donnees : [],
        'dateJour' => $donnees['date_jour'] ?? '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

$dbPath = dirname(__DIR__) . '/data/cantine.db';

Flight::register('db', PDO::class, ['sqlite:' . $dbPath], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

Flight::set('flight.debug', true); // Affiche les erreurs de Flight (utile pour le développement).
Flight::start();
