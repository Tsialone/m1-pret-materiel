<?php
$headerTitle = $headerTitle ?? 'Prêt de matériel';
$pageActive = $pageActive ?? '';
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <title><?= e($headerTitle) ?> | Prêt de matériel</title>
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg border-bottom">
    <div class="container-fluid">
        <a class="navbar-brand text-muted" href="/"><h1 class="mb-0">Prêt de matériel</h1></a>
        <div class="d-flex align-items-center gap-2 order-lg-last ms-lg-3">
            <button
                    id="themeToggle"
                    type="button"
                    aria-label="Changer le thème"
                    class="btn border rounded-circle d-flex align-items-center justify-content-center"
                    style="width: 40px; height: 40px">
                <i class="bi bi-sun"></i>
            </button>
            <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarToggleExternalContent"
                    aria-expanded="false"
                    aria-controls="navbarToggleExternalContent"
                    aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="navbarToggleExternalContent">
            <ul class="navbar-nav ms-auto text-center">
                <li class="nav-item">
                    <a class="nav-link<?= $pageActive === 'index' ? ' active" aria-current="page' : '' ?>" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= $pageActive === 'liste' ? ' active" aria-current="page' : '' ?>" href="/equipements">Équipements</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= $pageActive === 'formulaire' ? ' active" aria-current="page' : '' ?>" href="/prets/nouveau">Nouveau prêt</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
