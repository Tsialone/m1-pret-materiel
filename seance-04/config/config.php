<?php
$racine = realpath(__DIR__ . '/..');
if ($racine === false) {
    throw new RuntimeException('Dossier racine introuvable.');
}
define('RACINE' , $racine);
//define('DB_FILE'  , $racine . '/data/pret.sqlite');
define('DB_FILE'  , $racine . '/data/pret.test.sqlite');


const NOM_APPLICATION = "Prêt";

