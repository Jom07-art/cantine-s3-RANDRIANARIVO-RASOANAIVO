<?php

namespace App\models;

use PDO;
use PDOException;
use DateTime;
use Flight;

class Formulaire
{
    public static function inserer(PDO $pdo, array $donnees): array
    {
        $client = trim($donnees['client'] ?? '');
        $menu = $donnees['menu'] ?? '';
        $couverts = (int) ($donnees['couverts'] ?? 0);
        $dateDebut = $donnees['date_debut'] ?? '';
        $dateFin = $donnees['date_fin'] ?? '';
        $dateJour = $donnees['date_jour'] ?? '2026-03-02';

        if (!self::formulaireValide($donnees, $pdo)) {
            return [
                'status' => 'erreur',
                'message' => "Erreur : le formulaire contient des données invalides.",
            ];
        }

        $calculPrix = new CalculPrix($pdo);
        $montant = $calculPrix->calculerPrixTotal($donnees);

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO reservations
                    (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
                 VALUES
                    (:client, :menu, :couverts, :date_debut, :date_fin, :montant, 'confirmee', :date_reservation)"
            );
            $stmt->execute([
                ':client' => $client,
                ':menu' => $menu,
                ':couverts' => $couverts,
                ':date_debut' => $dateDebut,
                ':date_fin' => $dateFin,
                ':montant' => $montant,
                ':date_reservation' => $dateJour,
            ]);
            $id = $pdo->lastInsertId();
        } catch (PDOException $e) {
            return [
                'status' => 'erreur',
                'message' => "Erreur : la réservation n'a pas pu être enregistrée.",
            ];
        }

        return [
            'status' => 'succes',
            'message' => "Réservation n°$id enregistrée pour $client "
                . "($couverts couverts par jour, du $dateDebut au $dateFin) de montant total de : $montant Ar.",
        ];
    }

    static function verif_nom($nom)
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

    static function verif_couvert($nbCouvert)
    {
        if (is_numeric($nbCouvert) && $nbCouvert >= 1 && $nbCouvert <= 50 && is_int(0 + $nbCouvert)) {
            return true;
        }
        return false;
    }

    public static function verif_disponibilite(PDO $pdo, string $dateDebut, string $dateFin, int $nbCouvert, $client): bool
    {
        $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
        $fin   = DateTime::createFromFormat('!Y-m-d', $dateFin);

        if ($debut === false || $fin === false || $debut > $fin) {
            return false;
        }

        $sql = "SELECT COALESCE(SUM(couverts), 0) AS total
        FROM reservations
        WHERE statut = 'confirmee'
          AND date_debut <= :jour
          AND date_fin >= :jour
        ";
        $stmt = $pdo->prepare($sql);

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

        $sql = "SELECT client
        FROM reservations
        WHERE statut = 'confirmee'
          AND date_debut <= :fin
          AND date_fin >= :debut";

        $st = $pdo->prepare($sql);
        $st->execute([
            ':fin'   => $dateFin,
            ':debut' => $dateDebut,
        ]);

        $cible = mb_strtolower(trim($client ?? ''), 'UTF-8');
        $chevauchements = 0;

        foreach ($st->fetchAll(PDO::FETCH_COLUMN) as $clientExistant) {
            if (mb_strtolower(trim((string) $clientExistant), 'UTF-8') === $cible) {
                $chevauchements++;
            }
        }

        if ($chevauchements > 0) {
            return false;
        }

        return true;
    }

    static function verif_menu(PDO $pdo, $menu)
    {
        $sql = "SELECT COUNT(*) FROM menus WHERE code = ?";
        $st = $pdo->prepare($sql);
        $st->execute([$menu]);
        $count = $st->fetchColumn();
        return $count > 0;
    }

    static function verif_date($dateDebut, $dateFin, $dateJour)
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

    public static function formulaireValide(array $donnees, PDO $pdo): bool
    {
        $dateJour = $donnees['date_jour'] ?? null;

        return self::verif_couvert($donnees['couverts'] ?? null)
            && self::verif_nom($donnees['client'] ?? null)
            && self::verif_menu($pdo, $donnees['menu'] ?? null)
            && self::verif_date($donnees['date_debut'] ?? '', $donnees['date_fin'] ?? '', $dateJour)
            && self::verif_disponibilite(
                $pdo,
                $donnees['date_debut'],
                $donnees['date_fin'],
                (int) $donnees['couverts'],
                $donnees['client']
            );
    }
}
