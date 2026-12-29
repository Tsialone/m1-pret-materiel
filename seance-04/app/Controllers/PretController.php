<?php

namespace App\Controllers;


use App\Models\Equipement;
use App\Models\Pret;

class  PretController extends \App\Controllers\Contoller
{
    public function __construct()
    {
    }

    public function retour($id): void
    {
        try {
            Pret::rendre($id);
            $this->rediriger(
                '/equipements/'.$id,
            );
        } catch (\Exception $e) {
            flash_message($e->getMessage());
        }
    }

    public function formulaire(): void
    {
        $this->vue(
            'formulaire',
            [
                'equipements' => Equipement::disponibles(),
            ]
        );
    }

    public function enregistrer(): void
    {
        try {
            $data = [
                'nom' => trim($_POST['nom_emprunteur'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'equipement_id' => (int)($_POST['equipement'] ?? 0),
                'date_sortie' => trim($_POST['date_sortie'] ?? ''),
                'date_retour' => trim($_POST['date_retour'] ?? ''),
                'remarques' => trim($_POST['remarques'] ?? ''),
            ];
            Pret::enregistrer($data);
            $this->rediriger('/equipements/' . $data['equipement_id']);
        } catch (\Exception $e) {
//            $this->erreur(500, $e->getMessage());
            print ($e->getTraceAsString());
            flash_message($e->getMessage());
            $this->rediriger('/prets/nouveau');

        }
    }
}