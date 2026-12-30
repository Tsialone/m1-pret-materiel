<?php
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';
require RACINE . '/vendor/autoload.php';


use App\Core\Request;
use App\Core\Router;

$routeur = new Router(RACINE . '/config/routes.php');
$routeur->repartir(new Request());