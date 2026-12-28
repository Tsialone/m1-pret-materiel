<?php
require_once 'helpers.php';
require_once 'db.php';
function action_liste()
{
    $pdo = Db::connecter();
    $q = trim($_GET['q'] ?? '');
    $status = $_GET['status'] ?? '';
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
    $pageActive = 'liste';
    vue('liste', [
        'equipements' => $equipements,
        'badgesEtat' => $badgesEtat,
        'pageActive' => $pageActive,
        'q' => $q,
        'status' => $status,
    ], "Équipements");
}

function action_accueil()
{
    vue('accueil', 'Bienvenue');
}

function action_detail($id)
{
    $pdo = Db::connecter();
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
        erreur(404, "Équipement introuvable");
    }
    $badgesEtat = [
        'Disponible' => 'bg-success',
        'Prêté' => 'bg-warning',
        'En panne' => 'bg-danger',
    ];
    $titre = 'Détail équipement';
    $pageActive = 'liste';
    vue('detail', [
        'equipement' => $equipement,
        'prets' => $prets,
        'last_pret_id' => empty($prets) ? null : $prets[0]['id'],
        'badgesEtat' => $badgesEtat,
        'pageActive' => $pageActive,
    ], $titre);
}

function action_formulaire()
{

    $pdo = Db::connecter();

    $erreurs = [];
    $nom = '';
    $email = '';
    $equipement_id = (int)($_GET['equipement'] ?? 0);
    $date_sortie = '';
    $date_retour = '';
    $remarques = '';

    $equipements = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
    $titre = 'Nouveau prêt';
    $pageActive = 'formulaire';
    vue(
        'formulaire',
        [
            'equipements' => $equipements,
            'pageActive' => $pageActive,
            'erreurs' => $erreurs,
            'equipement_id' => $equipement_id,
            'nom' => $nom,
            'email' => $email,
            'date_sortie' => $date_sortie,
            'date_retour' => $date_retour,
            'remarques' => $remarques,
        ],
        $titre
    );
}

function action_enregistrer()
{
    $pdo = Db::connecter();
    $erreurs = [];
    $nom = '';
    $email = '';
    $equipement_id = (int)($_GET['equipement'] ?? 0);
    $date_sortie = '';
    $date_retour = '';
    $remarques = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = trim($_POST['nom_emprunteur'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $equipement_id = (int)($_POST['equipement'] ?? 0);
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
                flash_message('Votre demande de prêt a bien été enregistrée !', 'success');

                rediriger('action_detail.php?id=' . $equipement_id);
                exit;
            } catch (PDOException $e) {
                $pdo->rollBack();
                $erreurs[] = "Erreur lors de l'enregistrement du prêt.";
                flash_message('Votre demande de prêt n\'a pas pu être enregistrée.', 'error');
            }
        }
    }
}

function action_retour($id)
{
    $pdo = Db::connecter();
    try {
        $pdo->beginTransaction();
        if ($id > 0) {
            $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
            $stmt->execute([$id]);
            $pret = $stmt->fetch();
//        var_dump($pret);
            if ($pret) {
                if ($pret['date_retour_effective'] !== null) erreur(403, "Prêt deja rendu");
                $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
                $stmt->execute([$pret['equipement_id']]);
                $stmt = $pdo->prepare("UPDATE prets SET date_retour_effective = datetime('now', 'localtime') WHERE id = ?");
                $stmt->execute([$id]);
//                var_dump($pret);
                $pdo->commit();
                rediriger('/equipements/' . $pret['equipement_id']);
            } else {
                erreur(404, "Prêts introuvable.");
            }
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        $erreurs[] = "Erreur lors de l'enregistrement du retour.";
        erreur(500, $e->getMessage());
    }

}