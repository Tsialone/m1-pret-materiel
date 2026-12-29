<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../src/router.php';
require_once  '../src/actions.php';
require_once  '../src/helpers.php';

$routes = include '../src/routes.php';
$demandes = [
    'method' => $_SERVER['REQUEST_METHOD'],
    'uri' => $_SERVER['REQUEST_URI'],
    'chemin' => parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH),
    'request' => ($_SERVER['QUERY_STRING'] ?? '')
];
repartir($demandes['method'], $demandes['chemin'] , $routes);
