<?php
require_once __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = (int) ($_GET['id'] ?? 0);
$equipement = null;
$prets = [];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if ($equipement) {
        $stmtPrets = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
        $stmtPrets->execute([$id]);
        $prets = $stmtPrets->fetchAll();
    }
}

if (!$equipement) {
    http_response_code(404);
}

$badgesEtat = [
    'Disponible' => 'bg-success',
    'Prêté'      => 'bg-warning',
    'En panne'   => 'bg-danger',
];
$titre = 'Détail équipement';
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>

<main class="container">
    <div class="d-flex align-items-center">
        <a href="liste.php">
        <span
                class="badge bg-primary rounded-circle col-1  text d-flex align-items-center justify-content-center"
                style="width: 30px; height: 30px"
        >

           <i class="bi bi-arrow-left m-0 fs-5"></i>

        </span>
        </a>
        <h2 class="h1 p-2">Retour à la liste</h2>
    </div>
    <?php if (!$equipement): ?>
        <div class="alert alert-danger mt-3">
            Équipement introuvable ou identifiant invalide.
        </div>
    <?php else: ?>
        <?php $badgeClass = $badgesEtat[$equipement['etat']] ?? 'bg-secondary'; ?>
        <div class="card">
            <div class="card-body border border-1 mb-3 w-100">
                <p class="w-100">
                    <b><?= e($equipement['reference']) ?></b> · <?= e($equipement['designation']) ?>
                    <span class="badge <?= e($badgeClass) ?>"><?= e($equipement['etat']) ?></span>
                </p>
                <?php if ($equipement['etat'] === 'Disponible'): ?>
                    <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-success ms-auto">Emprunter</a>
                <?php endif; ?>
            </div>
            <div class="card-body pt-0 mb-3">
                <h5>Historique des prêts</h5>
                <?php if (empty($prets)): ?>
                    <p class="text-muted mb-0">Aucun prêt enregistré.</p>
                <?php else: ?>
                    <ul class="mb-0">
                        <?php foreach ($prets as $pret): ?>
                            <li>
                                <b><?= e($pret['emprunteur']) ?></b> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
                                <?php if (!empty($pret['date_retour_effective'])): ?>
                                    <span class="text-success">(retourné le <?= e($pret['date_retour_effective']) ?>)</span>
                                <?php else: ?>
                                    <span class="text-warning">(en cours)</span>
                                <?php endif; ?>
                                <?php if (!empty($pret['remarques'])): ?>
                                    — <?=   e($pret['remarques']) ?>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>


</main>


<?php require __DIR__ . '/inc/footer.php'; ?>