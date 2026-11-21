<?php
class Database
{
    private static ?PDO $pdo = null;
    public static function pdo(): PDO
    {
        if (!self::$pdo) {
            $c = $GLOBALS['config']['db'];
            self::$pdo = new PDO(
                "mysql:host={$c['host']};
                dbname={$c['name']};
                charset=utf8mb4",
                $c['user'],
                $c['pass'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        }
        return self::$pdo;
    }
}
