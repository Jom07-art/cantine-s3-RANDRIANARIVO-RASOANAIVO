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
}