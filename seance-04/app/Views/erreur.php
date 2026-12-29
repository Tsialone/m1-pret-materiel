<?php
require_once __DIR__  . "/../helpers.php";
$code = isset($data['code']) ? (int) $data['code'] : 500;
$message = isset($data['message']) && $data['message'] !== ''
    ? (string) $data['message']
    : 'Une erreur inattendue est survenue.';

$titreErreur = match ($code) {
    404 => 'Page introuvable',
    405 => 'Méthode non autorisée',
    default => 'Erreur serveur',
};
?>
<main class="container py-5 text-center my-auto">
    <h1 class="display-1 fw-bold mb-2"><?= $code ?></h1>
    <h2 class="h4 mb-3"><?= e($titreErreur) ?></h2>
    <p class="text-body-secondary mb-4"><?= e($message) ?></p>
    <a href="/" class="btn btn-primary">Retour à l'accueil</a>
</main>
