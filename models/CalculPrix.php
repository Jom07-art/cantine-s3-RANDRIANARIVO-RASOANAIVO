<?php

namespace App\models;

use DateTime;
use PDO;

class CalculPrix
{
    public function __construct(private PDO $pdo) {}

    public function calculerPrixTotal(array $data): int
    {
        $menu = $data['menu'] ?? '';
        $couverts = (int) ($data['couverts'] ?? 0);
        $dateDebut = new DateTime($data['date_debut'] ?? '');
        $dateFin = new DateTime($data['date_fin'] ?? '');
        $dateJour = new DateTime($data['date_jour'] ?? '2026-03-02');

        $ecart = $dateJour->diff($dateDebut)->format('%r%a');
        $nbJour = (int) $dateDebut->diff($dateFin)->format('%r%a') + 1;

        $repas = $couverts * $nbJour;
        $prix = $this->prixDeBase($repas, $menu);

        if ($ecart >= 2 && $ecart <= 4) {
            $prix = $this->majorerPrix($prix);
        }

        if ($repas >= 100) {
            $prix = $this->remiserPrix($prix);
        }

        return $this->arrondirPrix($prix);
    }

    public function arrondirPrix(int $prix): int
    {
        $quotient = intdiv($prix, 100);
        $reste = $prix % 100;

        if ($reste > 0) {
            $quotient++;
        }

        return $quotient * 100;
    }

    public function prixDeBase(int $repas, string $menu): int
    {
        return $repas * $this->getPrixMenu($menu);
    }

    public function getPrixMenu(string $menu): int
    {
        $sql = "SELECT prix FROM menus WHERE code = :menu";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['menu' => $menu]);

        return (int) $stmt->fetchColumn();
    }

    public function majorerPrix(int $prix): int
    {
        $dixPourCent = intdiv($prix * 10, 100);
        return $prix + $dixPourCent;
    }

    public function remiserPrix(int $prix): int
    {
        $dixPourCent = intdiv($prix * 10, 100);
        return $prix - $dixPourCent;
    }
}
