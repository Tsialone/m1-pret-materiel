<?php
if (isset($data)) {
    extract($data);
} else {
    return;
}
?>

<main class="container">
    <div class="d-flex align-items-center">
        <a href="/prets/nouveau">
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
                    <a href="/prets/nouveau?equipement=<?= (int)$equipement['id'] ?>" class="btn btn-success ms-auto">Emprunter</a>
                <?php endif; ?>
                <?php if ($equipement['etat'] === 'Prêté'): ?>
                <form  method="post"  action="/prets/<?= (int)$equipement['id'] ?>/retour"  >
                    <button class="btn btn-primary ms-auto" type="submit" >Retourner</button>
                </form>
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
                                <b><?= e($pret['emprunteur']) ?></b> · <?= e($pret['date_sortie']) ?>
                                → <?= e($pret['date_retour_prevue']) ?>
                                <?php if (!empty($pret['date_retour_effective'])): ?>
                                    <span class="text-success">(retourné le <?= e($pret['date_retour_effective']) ?>)</span>
                                <?php else: ?>
                                    <span class="text-warning">(en cours)</span>
                                <?php endif; ?>
                                <?php if (!empty($pret['remarques'])): ?>
                                    — <?= e($pret['remarques']) ?>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>


</main>


