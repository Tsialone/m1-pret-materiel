<?php

namespace App\Models;


use App\Core\Database;
use Exception;
use InvalidArgumentException;
use PDO;

class  Pret
{

    public function __construct()
    {
    }

    public static function dateDiffMoinsDe($dateDebut, $dateFin, $nbrJour = 14): bool
    {
        $dateDebut = parseDate($dateDebut);
        $dateFin = parseDate($dateFin);
        if ($dateDebut->diff($dateFin)->days > $nbrJour) {
            return false;
        }
        return true;
    }

    /**
     * @throws Exception
     */
    public static function rendre($id): int|null
    {
        $con = Database::connexion();
        try {
            $con->beginTransaction();
            if ($id > 0) {
                $stmt = $con->prepare('SELECT * FROM prets WHERE id = ?');
                $stmt->execute([$id]);
                $pret = $stmt->fetch();
                if ($pret) {
                    if ($pret['date_retour_effective'] !== null) erreur(403, "Prêt deja rendu");
                    $stmt = $con->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
                    $stmt->execute([$pret['equipement_id']]);
                    $stmt = $con->prepare("UPDATE prets SET date_retour_effective = datetime('now', 'localtime') WHERE id = ?");
                    $stmt->execute([$id]);
                    $con->commit();
                    return $pret['equipement_id'];
                } else {
                    throw new \InvalidArgumentException("Prêts introuvable.");
                }
            }
        } catch (Exception $e) {
            $con->rollBack();
            throw $e;
        }
        return null;
    }

    /**
     * @throws \Exception
     */
    public static function enregistrer($valeurs): Pret|bool
    {
        $erreurs = self::valider($valeurs);
        $nom = trim((string)($valeurs['nom'] ?? ''));
        $email = trim((string)($valeurs['email'] ?? ''));
        $date_sortie = trim((string)($valeurs['date_sortie'] ?? ''));
        $date_retour = trim((string)($valeurs['date_retour'] ?? ''));
        $equipement_id = (int)($valeurs['equipement_id'] ?? 0);
        $remarques = trim($_POST['remarques'] ?? '');

       $moinsDe14Jour =  self::dateDiffMoinsDe($date_sortie, $date_retour);
        if (!$moinsDe14Jour) throw  new InvalidArgumentException("Moins de 14 jours sont incorrectes.");
        $con = Database::connexion();
        try {
            $con->beginTransaction();
            if (!empty($erreurs)) throw  new \InvalidArgumentException(reset($erreurs));
            $stmt = $con->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $equipement_id,
                $nom,
                $email,
                $date_sortie,
                $date_retour,
                $remarques !== '' ? $remarques : null,
            ]);

            $stmt = $con->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
            $stmt->execute([$equipement_id]);
            $con->commit();
            return $stmt->fetch();
        } catch (\Exception $e) {
            $con->rollBack();

            throw  $e;
        }
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        // Extraction et nettoyage des valeurs du tableau
        $nom = trim((string)($valeurs['nom'] ?? ''));
        $email = trim((string)($valeurs['email'] ?? ''));
        $date_sortie = trim((string)($valeurs['date_sortie'] ?? ''));
        $date_retour = trim((string)($valeurs['date_retour'] ?? ''));
        $equipement_id = (int)($valeurs['equipement_id'] ?? 0);

        if ($nom === '') {
            $erreurs['nom'] = "Le nom de l'emprunteur est obligatoire.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = "L'adresse e-mail n'est pas valide.";
        }

        if ($date_sortie === '') {
            $erreurs['date_sortie'] = "La date de sortie est obligatoire.";
        }

        if ($date_retour === '') {
            $erreurs['date_retour'] = "La date de retour prévue est obligatoire.";
        } elseif ($date_sortie !== '' && $date_retour < $date_sortie) {
            $erreurs['date_retour'] = "La date de retour prévue ne peut pas être avant la date de sortie.";
        }

        if ($equipement_id <= 0) {
            $erreurs['equipement_id'] = "Veuillez choisir un équipement.";
        } else {
            $stmt = Database::connexion()->prepare('SELECT etat FROM equipements WHERE id = ?');
            $stmt->execute([$equipement_id]);
            $eq = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$eq || $eq['etat'] !== 'Disponible') {
                $erreurs['equipement_id'] = "Cet équipement n'est pas disponible.";
            }
        }
        return $erreurs;
    }

    public static function deEquipement($equipementId): array
    {
        $query = "
        SELECT
            *
        FROM 
            prets 
        WHERE equipement_id = :equipement_id 
        ORDER BY date_sortie DESC, id DESC
        ";
        $stmtPrets = Database::connexion()->prepare(Database::cleanQuery($query));
        $stmtPrets->execute([
            'equipement_id' => $equipementId
        ]);
        return $stmtPrets->fetchAll(\PDO::FETCH_ASSOC);
    }
}