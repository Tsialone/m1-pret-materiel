<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Equipement
{
    public static final array $EQUIPEMENTS_STATUS = [
        'Disponible',
    ];

    public function decompte(): array
    {
        $query = "
            SELECT
                eq.etat,
                count(eq.id)
            FROM 
                equipements as eq
            GROUP BY eq.etat
        ";
        $stmt = Database::connexion()->prepare(Database::cleanQuery($query));
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function estDisponible(int $id): bool
    {
        $query = "
         SELECT
                * 
            FROM 
                equipements as eq
            WHERE 
                (eq.etat = :etat AND eq.id = :id)
            ORDER BY eq.reference asc
        ";
        $stmt = Database::connexion()->prepare(Database::cleanQuery($query));
        $stmt->execute([
            ':etat' => self::$EQUIPEMENTS_STATUS [0],
            ':id' => $id
        ]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return is_array($result);
    }

    public static function disponibles(): array
    {
        $query = "
         SELECT
                * 
            FROM 
                equipements as eq
            WHERE 
                (eq.etat = :etat)
            ORDER BY eq.reference asc
        ";
        $stmt = Database::connexion()->prepare(Database::cleanQuery($query));
        $stmt->execute([':etat' => self::$EQUIPEMENTS_STATUS [0]]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function tous(string $recherche = "" , string $status = ""): array
    {
        $recherche = trim($recherche);
        $status = trim($status);
        $query = "
         SELECT
                * 
            FROM 
                equipements as eq
            WHERE 
                ( :recherche IS  NULL OR eq.designation LIKE :recherche)
            AND
                ( :status IS  NULL OR eq.etat LIKE :status)
            ORDER BY eq.reference asc
        ";
        $stmt = Database::connexion()->prepare(Database::cleanQuery($query));
        $stmt->execute([
            ':recherche' => $recherche !== "" ? "%$recherche%" : null,
            ':status' => $status !== "" ? "%$status%" : null
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
}