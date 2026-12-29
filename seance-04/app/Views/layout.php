<?php
require_once  __DIR__ . "/../helpers.php";
display_flash_message ();
require __DIR__ . '/../../inc/header.php';
echo isset($contenu)  ? $contenu  : 'tss';
require __DIR__ . '/../../inc/footer.php';


