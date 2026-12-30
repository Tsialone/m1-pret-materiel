<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;

class  EquipementController
{
    public function getAll(): void
    {
        echo $this->json("Liste des Equipements"  , Equipement::tous());
        \Flight::json(
            [
                'data' =>  Equipement::tous(),
                'code' => 200,
                'message' => 'Liste des Equipements'
            ]
        );
    }
    public function getById($id): void
    {
        echo $this->json("Liste des Equipements"  , Equipement::tous());
        \Flight::json(
            [
                'data' =>  Equipement::trouver($id),
                'code' => 200,
                'message' => 'Equipement'
            ]
        );
    }
    public function detail($id)
    {
        if ( (int) $id > 0) {
            $equipement = Equipement::trouver($id);
            if ($equipement == null) {
                erreur(404, "Équipement introuvable");
            }
            $prets = Pret::deEquipement($id);
            $badgesEtat = [
                'Disponible' => 'bg-success',
                'Prêté' => 'bg-warning',
                'En panne' => 'bg-danger',
            ];
            vue(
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
        $query = \Flight::request()->query;
        $q = trim($query['q'] ?? '');
        $status = $query['status'] ?? '';

        $badgesEtat = [
            'Disponible' => 'bg-success',
            'Prêté' => 'bg-warning',
            'En panne' => 'bg-danger',
        ];
        $pageActive = 'liste';

        vue(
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