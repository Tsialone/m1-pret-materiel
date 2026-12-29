<?php
if (isset($data)) {
    extract($data);
} else {
    return;
}
?>
<main class="container">
    <h2 class="h1 p-2"><?= $titre ?: "Nouveau prêt" ?></h2>

    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($erreurs as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/prets/nouveau" method="post" class="">
        <div class="form-group mb-3">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" class="form-control" id="emprunteur" name="nom_emprunteur" value="<?= e($nom) ?>"
                   required>
        </div>
        <div class="form-group mb-3">
            <label class="form-label" for="email">E-mail</label>
            <input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>" required>
        </div>
        <div class="form-group mb-3">
            <label class="form-label" for="equipement">Équipement</label>
            <select id="equipement" class="form-control" name="equipement">
                <?php foreach ($equipements as $eq): ?>
                    <option value="<?= (int)$eq['id'] ?>" <?= $equipement_id === (int)$eq['id'] ? 'selected' : '' ?>>
                        <?= e($eq['reference'] . ' - ' . $eq['designation']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="row row-cols-md-2 mb-3">
            <div class="form-group">
                <label class="form-label" for="date_sortie">Date de sortie</label>
                <input class="form-control" type="date" id="date_sortie" name="date_sortie"
                       value="<?= e($date_sortie) ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="date_retour">Retour prévu</label>
                <input class="form-control" type="date" id="date_retour" name="date_retour"
                       value="<?= e($date_retour) ?>" required>
            </div>
        </div>

        <div class="form-group mb-3">
            <label class="form-label" for="remarques">Remarques</label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
        </div>
        <div class="form-group mb-3 text-end">
            <button type="submit" class="btn bg-success text-white w-100">Enregistrer le prêt</button>
        </div>
    </form>
</main>


