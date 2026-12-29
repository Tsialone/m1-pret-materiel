<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;

class  EquipementController extends \App\Controllers\Contoller
{
    public function getAll(): void
    {
        echo $this->json("Liste des Equipements"  , Equipement::tous());
    }
    public function detail($id)
    {
        if ($id > 0) {
            $equipement = Equipement::trouver($id);
            if ($equipement == null) {
                $this->erreur(404, "Équipement introuvable");
            }
            $prets = Pret::deEquipement($id);
            $badgesEtat = [
                'Disponible' => 'bg-success',
                'Prêté' => 'bg-warning',
                'En panne' => 'bg-danger',
            ];
            $this->vue(
                'detail',
                [
                    'equipement' => $equipement,
                    'badgesEtat' => $badgesEtat,
                    'last_pret_id' => empty($prets) ? null : $prets[0]['id'],
                    'prets' =>  $prets,

                ]

            );
        }
    }

    public function liste(): void
    {
        $q = trim($_GET['q'] ?? '');
        $status = $_GET['status'] ?? '';

        $badgesEtat = [
            'Disponible' => 'bg-success',
            'Prêté' => 'bg-warning',
            'En panne' => 'bg-danger',
        ];
        $pageActive = 'liste';

        $this->vue(
            'liste',
            [
                'equipements' => Equipement::tous($q, $status),
                'badgesEtat' => $badgesEtat,
                'pageActive' => $pageActive,
                'q' => $q,
                'status' => $status,
            ],
            "Équipements"
        );
    }
}