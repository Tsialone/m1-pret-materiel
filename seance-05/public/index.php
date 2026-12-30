<?php
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';
require RACINE . '/vendor/autoload.php';

use App\Core\Request;
use App\Core\Router;
Flight::set('flight.views.path', RACINE . '/app/Views');
require RACINE . '/config/routes.php';
Flight::start();