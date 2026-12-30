<?php
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';
require RACINE . '/vendor/autoload.php';

use App\Core\Request;
use App\Core\Router;

Flight::set('flight.views.path', RACINE . '/app/Views');
Flight::set('flight.handle_errors', false);
Flight::map('notFound', function (): void {
    Flight::response()->status(404);
    vue('erreurs/404', [
        'message' => 'La page demandée est introuvable.',
    ], 'Page introuvable');
});


ini_set('display_errors', '1');
error_reporting(E_ALL);
require RACINE . '/config/routes.php';
Flight::start();