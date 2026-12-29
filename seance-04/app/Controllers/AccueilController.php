<?php

namespace App\Controllers;
class AccueilController extends Contoller
{
    public function index(): void
    {
        $this->vue(
            'accueil'
        );
    }
}