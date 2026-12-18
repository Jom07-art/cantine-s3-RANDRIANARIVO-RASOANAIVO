<?php

declare(strict_types=1);

namespace App\models;

use PDO;
use PDOException;

/**
 * Modèle Formulaire : tout ce qui touche à l'enregistrement d'une réservation.
 */
final class Formulaire
{
    public static function inserer(PDO $pdo, array $donnees): array
    {
        // Lecture des champs du formulaire
        $client = trim($donnees['client'] ?? '');
        $menu = $donnees['menu'] ?? '';
        $couverts = (int) ($donnees['couverts'] ?? 0);
        $dateDebut = $donnees['date_debut'] ?? '';
        $dateFin = $donnees['date_fin'] ?? '';
        $dateJour = $donnees['date_jour'] ?? '2026-03-02';

        $erreur = self::verifierDelai($dateJour, $dateDebut)
            ?? self::verifierDisponibilite($pdo, $dateDebut, $dateFin, $couverts);
        if ($erreur !== null) {
            return ['status' => 'erreur', 'message' => $erreur];
        }
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO reservations
                    (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
                 VALUES
                    (:client, :menu, :couverts, :date_debut, :date_fin, 0, 'confirmee', :date_reservation)"
            );
            $stmt->execute([
                ':client' => $client,
                ':menu' => $menu,
                ':couverts' => $couverts,
                ':date_debut' => $dateDebut,
                ':date_fin' => $dateFin,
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
                . "($couverts couverts par jour, du $dateDebut au $dateFin).",
        ];
    }
    //R3
    public static function verifierDelai(string $dateJour, string $dateDebut): ?string
    {
        if (self::ecartJours($dateJour, $dateDebut) < 2) {
            return "R3 : le premier jour doit être au moins 2 jours après la date du jour ($dateJour).";
        }

        return null;
    }
    //R4
    public static function verifierDisponibilite(PDO $pdo, string $dateDebut, string $dateFin, int $couverts): ?string
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0) FROM reservations
             WHERE statut = 'confirmee' AND date_debut <= :jour AND date_fin >= :jour"
        );

        $jour = new DateTime($dateDebut);
        while ($jour->format('Y-m-d') <= $dateFin) {
            $texteJour = $jour->format('Y-m-d');
            $stmt->execute([':jour' => $texteJour]);
            $dejaReserves = (int) $stmt->fetchColumn();

            if ($dejaReserves + $couverts > self::COUVERTS_MAX_PAR_JOUR) {
                $reste = self::COUVERTS_MAX_PAR_JOUR - $dejaReserves;
                return "R4 : le $texteJour, il ne reste que $reste couverts "
                    . "(maximum " . self::COUVERTS_MAX_PAR_JOUR . " par jour).";
            }

            $jour->modify('+1 day');
        }

        return null;
    }
    private static function ecartJours(string $a, string $b): int
    {
        return (int) (new DateTime($a))->diff(new DateTime($b))->format('%r%a');
    }
}