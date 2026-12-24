<?php

namespace App\models;

use PDO;
use DateTime;

class Reservation
{
    public static function getReservations(PDO $pdo): array
    {
        $stmt = $pdo->query("SELECT * FROM reservations ORDER BY date_reservation DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function annulerReservation(PDO $pdo, int $id, array $donnees): array
    {
        $reservation = self::getReservationById($pdo, $id);
        if (!$reservation) {
            return [
                'status' => 'erreur',
                'message' => 'La réservation n\'existe pas',
            ];
        }

        if ($reservation['statut'] == 'annulee') {
            return [
                'status' => 'erreur',
                'message' => 'La réservation est déjà annulée',
            ];
        }

        if (empty($donnees['date_jour']) || !is_string($donnees['date_jour'])) {
            return [
                'status' => 'erreur',
                'message' => 'La date du jour est manquante ou invalide',
            ];
        }

        try {
            $dateJour = new DateTime($donnees['date_jour']);
            $dateDebut = new DateTime($reservation['date_debut']);
        } catch (\Throwable $e) {
            return [
                'status' => 'erreur',
                'message' => 'Format de date invalide',
            ];
        }

        $ecart = (int) $dateJour->diff($dateDebut)->format('%r%a');

        if ($ecart >= 7) {
            $remboursement = (int) $reservation['montant'];
        } elseif ($ecart >= 2) {
            $remboursement = intdiv((int) $reservation['montant'], 2);
        } elseif ($ecart >= 0) {
            $remboursement = 0;
        } else {
            return [
                'status' => 'erreur',
                'message' => 'La date de début est déjà passée, annulation impossible',
            ];
        }

        $sql = 'UPDATE reservations
                SET statut = :statut, date_annulation = :date_annulation, remboursement = :remboursement
                WHERE id = :id';

        $stmt = $pdo->prepare($sql);
        $ok = $stmt->execute([
            ':statut' => 'annulee',
            ':id' => $id,
            ':date_annulation' => $dateJour->format('Y-m-d'),
            ':remboursement' => $remboursement,
        ]);

        if (!$ok) {
            return [
                'status' => 'erreur',
                'message' => 'Impossible d\'enregistrer l\'annulation',
            ];
        }

        return [
            'status' => 'succes',
            'message' => 'Réservation annulée avec succès',
            'remboursement' => $remboursement,
        ];
    }

    public static function getReservationById(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare("SELECT * FROM reservations WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
        return $reservation ?: null;
    }
}
