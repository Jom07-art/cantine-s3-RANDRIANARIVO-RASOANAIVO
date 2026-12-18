<?php

namespace models\formulaire;

use Flight;
use DateTime;

class Formulaire
{

    function __construct() {}

    function verif_nom($nom)
    {
        if (!is_string($nom)) {
            return false;
        }

        $nom = trim($nom);
        $longueur = function_exists('mb_strlen')
            ? mb_strlen($nom, 'UTF-8')
            : strlen($nom);

        return $longueur >= 1 && $longueur <= 40;
    }

    function verif_couvert($nbCouvert)
    {
        if (is_numeric($nbCouvert) && $nbCouvert >= 1 && $nbCouvert <= 50 && is_int(0 + $nbCouvert)) {
            return true;
        }
        return false;
    }

    function verif_disponibilite(string $dateDebut, string $dateFin, int $nbCouvert): bool
    {


        $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
        $fin   = DateTime::createFromFormat('!Y-m-d', $dateFin);

        if ($debut === false || $fin === false || $debut > $fin) {
            return false;
        }

        $sql = "
        SELECT COALESCE(SUM(nb_couverts), 0) AS total
        FROM reservations
        WHERE statut = 'confirmee'
          AND date_debut <= :jour
          AND date_fin >= :jour
        ";
        $stmt = Flight::db()->prepare($sql);

        $jour = clone $debut;
        while ($jour <= $fin) {
            $cleJour = $jour->format('Y-m-d');
            $stmt->execute(['jour' => $cleJour]);
            $dejaReserves = (int) $stmt->fetchColumn();

            if ($dejaReserves + $nbCouvert > 120) {
                return false;
            }

            $jour->modify('+1 day');
        }

        return true;
    }

    function verif_menu($menu)
    {
        $sql = "SELECT COUNT(*) FROM menus WHERE code = ?";
        $st = Flight::db()->prepare($sql);
        $st->execute([$menu]);
        $count = $st->fetchColumn();
        return $count > 0;
    }

    function verif_date($dateDebut, $dateFin, $dateJour)
    {
        $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
        $fin = DateTime::createFromFormat('!Y-m-d', $dateFin);

        $valide = ($debut !== false && $debut->format('Y-m-d') === $dateDebut)
            && ($fin !== false && $fin->format('Y-m-d') === $dateFin);

        if (!$valide) {
            return false;
        }

        $ecartPeriode = (int) $debut->diff($fin)->format('%r%a');
        if ($ecartPeriode < 0) {
            return false;
        }

        $jours = $ecartPeriode + 1;
        if ($jours > 5) {
            return false;
        }

        $aujourdHui = ($dateJour === null)
            ? new DateTime('today')
            : DateTime::createFromFormat('!Y-m-d', $dateJour);

        if ($aujourdHui === false) {
            return false;
        }

        $ecartDebut = (int) $aujourdHui->diff($debut)->format('%r%a');
        if ($ecartDebut < 2) {
            return false;
        }

        return true;
    }
    public static function formulaireValide($donnees)
    {
        $dateJour = $donnees['date_jour'] ?? null;

        return self::verif_couvert($donnees['couverts'] ?? null)
            && self::verif_nom($donnees['client'] ?? null)
            && self::verif_menu($donnees['menu'] ?? null)
            && self::verif_date($donnees['date_debut'] ?? '', $donnees['date_fin'] ?? '', $dateJour)
            && self::verif_disponibilite($donnees['date_debut'], $donnees['date_fin'], (int) $donnees['couverts']);
    }
}
