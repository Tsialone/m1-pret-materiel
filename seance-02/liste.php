<?php
require_once __DIR__ . '/inc/db.php';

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
$badgesEtat = [
        'Disponible' => 'bg-success',
        'Prêté' => 'bg-warning',
        'En panne' => 'bg-danger',
];
$titre = 'Équipements';
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>

<main class="container w-100">
    <div class="d-flex">
        <h2 class="h1 p-2">Équipements</h2>
        <form method="get" action="liste.php" class="ms-auto p-4">
            <div class="form-group mb-3  d-flex gap-1">
                <input type="text" class="form-control" placeholder="Rechercher" id="recherche" value="<?= e($q) ?>"
                       name="q">
                <select class="form-select"  name="status">
                    <option value="" >Tout les états</option>
                    <?php foreach ($badgesEtat as $key => $value) { ?>
                        <option  <?= $key == $status ? 'selected' : '' ?> value="<?= e($key) ?>"><?= e($key) ?></option>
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


<?php require __DIR__ . '/inc/footer.php'; ?>