<?php
require __DIR__ . '/config.php';

final class Db
{
    private static ?PDO $instance = null;

    static function connecter(): PDO
    {
        if (!(self::$instance instanceof PDO)) {
            $pdo = new PDO('sqlite:' . DB_FILE);
            echo "Ouverture d'une connexion \n";
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::ERRMODE_EXCEPTION);
            $pdo->exec('PRAGMA foreign_keys = ON');
            return $pdo;
        }
        return self::$instance;
    }

    // Échappe un texte avant affichage dans une page HTML
    function e(?string $texte): string
    {
        return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
    }
}

