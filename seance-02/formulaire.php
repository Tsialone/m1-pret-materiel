<?php
require_once __DIR__ . '/inc/db.php';

$pdo = connecter();

$erreurs = [];
$nom = '';
$email = '';
$equipement_id = (int) ($_GET['equipement'] ?? 0);
$date_sortie = '';
$date_retour = '';
$remarques = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom_emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipement_id = (int) ($_POST['equipement'] ?? 0);
    $date_sortie = trim($_POST['date_sortie'] ?? '');
    $date_retour = trim($_POST['date_retour'] ?? '');
    $remarques = trim($_POST['remarques'] ?? '');

    if ($nom === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($date_sortie === '') {
        $erreurs[] = "La date de sortie est obligatoire.";
    }
    if ($date_retour === '') {
        $erreurs[] = "La date de retour prévue est obligatoire.";
    }
    if ($date_sortie !== '' && $date_retour !== '' && $date_retour < $date_sortie) {
        $erreurs[] = "La date de retour prévue ne peut pas être avant la date de sortie.";
    }

    if ($equipement_id <= 0) {
        $erreurs[] = "Veuillez choisir un équipement.";
    } else {
        $stmt = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
        $stmt->execute([$equipement_id]);
        $eq = $stmt->fetch();

        if (!$eq || $eq['etat'] !== 'Disponible') {
            $erreurs[] = "Cet équipement n'est pas disponible.";
        }
    }

    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $equipement_id,
                $nom,
                $email,
                $date_sortie,
                $date_retour,
                $remarques !== '' ? $remarques : null,
            ]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
            $stmt->execute([$equipement_id]);

            $pdo->commit();
            header('Location: detail.php?id=' . $equipement_id);
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            $erreurs[] = "Erreur lors de l'enregistrement du prêt.";
        }
    }
}

$equipements = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
$titre = 'Nouveau prêt';
$pageActive = 'formulaire';
require __DIR__ . '/inc/header.php';
?>

<main class="container">
    <h2 class="h1 p-2">Nouveau prêt</h2>

    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($erreurs as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="formulaire.php" method="post" class="">
        <div class="form-group mb-3">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" class="form-control" id="emprunteur" name="nom_emprunteur" value="<?= e($nom) ?>" required>
        </div>
        <div class="form-group mb-3">
            <label class="form-label" for="email">E-mail</label>
            <input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>" required>
        </div>
        <div class="form-group mb-3">
            <label class="form-label" for="equipement">Équipement</label>
            <select id="equipement" class="form-control" name="equipement">
                <?php foreach ($equipements as $eq): ?>
                    <option value="<?= (int) $eq['id'] ?>" <?= $equipement_id === (int) $eq['id'] ? 'selected' : '' ?>>
                        <?= e($eq['reference'] . ' - ' . $eq['designation']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="row row-cols-md-2 mb-3">
            <div class="form-group">
                <label class="form-label" for="date_sortie">Date de sortie</label>
                <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($date_sortie) ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="date_retour">Retour prévu</label>
                <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($date_retour) ?>" required>
            </div>
        </div>

        <div class="form-group mb-3">
            <label class="form-label" for="remarques">Remarques</label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
        </div>
        <div  class="form-group mb-3 text-end">
            <button type="submit" class="btn bg-success text-white w-100">Enregistrer le prêt</button>
        </div>
    </form>
</main>


<?php require __DIR__ . '/inc/footer.php'; ?>