<?php
require __DIR__ . '/config.php';

final class Db
{
    private static ?PDO $instance = null;
    private  static $count = 0;

    static function connecter(): PDO
    {
        if (!(self::$instance instanceof PDO)) {
            $pdo = new PDO('sqlite:' . DB_FILE);
//            echo "Ouverture d'une connexion " . self::$count . "\n";
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::ERRMODE_EXCEPTION);
            $pdo->exec('PRAGMA foreign_keys = ON');
            self::$count++;
            return $pdo;
        }
        return self::$instance;
    }


}

