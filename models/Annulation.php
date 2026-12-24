<?php

namespace App\models;

use PDO;

class Annulation
{
    

    public static function annulerReservation(PDO $pdo, int $id): bool
    {
        $stmt = $pdo->prepare("UPDATE reservations SET statut = 'annulee' WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}