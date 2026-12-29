<?php
$racine = realpath(__DIR__ . '/..');
if ($racine === false) {
    throw new RuntimeException('Dossier racine introuvable.');
}
define('RACINE' , $racine);
define('DB_FILE'  , $racine . '/database.sqlite');
const NOM_APPLICATION = "Prêt";

