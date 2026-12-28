<?php
header('Content-Type: text/plain; charset=UTF-8');
require_once '../src/router.php';
require_once  '../src/actions.php';
$routes = include '../src/routes.php';


$demandes = [
    'method' => $_SERVER['REQUEST_METHOD'],
    'uri' => $_SERVER['REQUEST_URI'],
    'chemin' => parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH),
    'request' => ($_SERVER['QUERY_STRING'] ?? '')
];
repartir($demandes['method'], $demandes['chemin'] , $routes);
//echo 'Méthode : ' . $_SERVER['REQUEST_METHOD'] . "\n";
//echo 'URI      : ' . $_SERVER['REQUEST_URI'] . "\n";
//echo 'Chemin   : ' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) . "\n";
//echo 'Requête  : ' . ($_SERVER['QUERY_STRING'] ?? '') . "\n";