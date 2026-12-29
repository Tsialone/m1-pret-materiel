<?php
    extract($data);
?>
<main class="container w-100">
        <div class="d-flex">
            <h2 class="h1 p-2"><?= $titre ?: '' ?></h2>
            <form method="get" action="equipements" class="ms-auto p-4">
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
                            <td><a href="/equipements/<?= (int)$eq['id'] ?>" class="btn border-primary">Voir</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

