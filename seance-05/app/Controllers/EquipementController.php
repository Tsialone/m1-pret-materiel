<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;

class  EquipementController
{
    public function getAll(): void
    {
        $equipements = Equipement::tous();
        $code = 200;
        \Flight::json(
            [
                'data' => $equipements,
                'message' => 'Liste des Equipements',
                "code" =>$code
            ],
            $code,
        );
    }
    public function getById($id): void
    {
        $equipement = Equipement::trouver($id);
        $code = $equipement ? 200 : 404;
        $message = $code === 200 ? "Equipements " . $equipement['designation']  : "Equipement introuvable";
        \Flight::json(
            [
                'data' =>  Equipement::trouver($id),
                'message' => $message,
                "code" =>$code
            ],
            $code,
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