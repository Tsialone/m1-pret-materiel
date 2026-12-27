<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = trim($_GET['q'] ?? '') ;
$status = $_GET['status'] ?? '';
//$stringQuery = "SELECT * FROM equipements as eq WHERE eq.designation = $q OR eq.reference = $q ORDER BY eq.reference";
$stringQuery =
        "SELECT * FROM equipements as eq 
         WHERE  
        ( ( eq.designation = :q OR eq.reference = :q OR :q = '') AND   ( eq.etat = :status OR :status = '')    )
         ORDER BY eq.reference";

$stmt = $pdo->prepare($stringQuery);
$query = $stmt->execute([
        'q' => $q,
        'status' => $status
]);

$equipements = $stmt->fetchAll();
echo $stringQuery;
$badgesEtat = [
        'Disponible' => 'bg-success',
        'Prêté' => 'bg-warning',
        'En panne' => 'bg-danger',
];
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <title>Équipements | Prêt de matériel</title>
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg border-bottom">
    <div class="container-fluid">
        <a class="navbar-brand text-muted" href="index.php"><h1 class="mb-0">Prêt de matériel</h1></a>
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
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container w-100">
    <div class="d-flex">
        <h2 class="h1 p-2">Équipements</h2>
        <form method="get" action="liste.php" class="ms-auto p-4">
            <div class="form-group mb-3  d-flex gap-1">
                <input type="text" class="form-control" placeholder="Rechercher" id="recherche" value="<?= $q ?>"
                       name="q">
                <select class="form-select"  name="status">
                    <option value="" >Tout les états</option>
                    <?php foreach ($badgesEtat as $key => $value) { ?>
                        <option  <?= $key == $status ? 'selected' : '' ?> value="<?= $key ?>"><?= $key ?></option>
                    <?php } ?>
                </select>
                <button type="submit" class="btn btn-primary">Rechercher</button>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
            <tr>
                <th scope="col">Référence</th>
                <th scope="col">Désignation</th>
                <th scope="col">État</th>
                <th scope="col">Action</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($equipements)): ?>
                <tr>
                    <td colspan="4" class="text-center">Aucun équipement</td>
                </tr>
            <?php else: ?>
                <?php foreach ($equipements as $eq): ?>
                    <?php $badgeClass = $badgesEtat[$eq['etat']] ?? 'bg-secondary'; ?>
                    <tr>
                        <td><?= e($eq['reference']) ?></td>
                        <td><?= e($eq['designation']) ?></td>
                        <td><span class="badge <?= e($badgeClass) ?>"><?= e($eq['etat']) ?></span></td>
                        <td><a href="detail.php?id=<?= (int)$eq['id'] ?>" class="btn border-primary">Voir</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
<footer class="blockquote-footer mt-auto text-center">
    <p>© 2026 ITUniversity</p>
</footer>
</body>

</html>
<!-- Bouton de bascule -->
<script>
    const html = document.documentElement;
    const toggleBtn = document.getElementById('themeToggle');

    toggleBtn.addEventListener('click', () => {
        const currentTheme = html.getAttribute('data-bs-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-bs-theme', newTheme);
    });
</script>