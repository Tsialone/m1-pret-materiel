<?php

namespace App\Controllers;


use App\Models\Equipement;
use App\Models\Pret;

class  PretController
{
//    public function __construct()
//    {
//    }

    public function retour($id): void
    {
        try {
            $equipementId = Pret::rendre($id);
            rediriger(
                '/equipements/' . $equipementId,
            );
        } catch (\Exception $e) {
            flash_message($e->getMessage());
        }
    }

    public function formulaire(): void
    {
        $data = [
            'nom' => 'test',
            'email' => 'test@gmail.com',
            'equipement_id' => 0,
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
        ];
        vue(
            'formulaire',
            [
                'equipements' => Equipement::disponibles(),
                ...$data
            ]
        );
    }

    public function enregistrer(): void
    {
        try {
            $post = Flight::request()->data;
            $data = [
                'nom' => trim($post['nom_emprunteur'] ?? ''),
                'email' => trim($post['email'] ?? ''),
                'equipement_id' => (int)($post['equipement'] ?? 0),
                'date_sortie' => trim($post['date_sortie'] ?? ''),
                'date_retour' => trim($post['date_retour'] ?? ''),
                'remarques' => trim($post['remarques'] ?? ''),
            ];
            Pret::enregistrer($data);
            rediriger('/equipements/' . $data['equipement_id']);
        } catch (\Exception $e) {
//            erreur(500, $e->getMessage());
            print ($e->getTraceAsString());
            flash_message($e->getMessage());
            rediriger('/prets/nouveau');

        }
    }
}