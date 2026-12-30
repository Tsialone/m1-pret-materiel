<?php
$titreAccueil = is_string($data ?? null) && $data !== '' ? $data : 'Bienvenue';
?>
<main class="container py-5 text-center my-auto">
    <h1 class="display-5 fw-bold mb-3"><?= e($titreAccueil) ?></h1>
    <p class="text-body-secondary mb-4">
        Consultez le matériel disponible, suivez l'historique et enregistrez vos prêts simplement.
    </p>
    <div class="d-flex justify-content-center gap-2">
        <a href="/equipements" class="btn btn-primary">Voir les équipements</a>
        <a href="/prets/nouveau" class="btn btn-outline-secondary">Nouveau prêt</a>
    </div>
</main>
