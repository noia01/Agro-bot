<?php

declare(strict_types=1);

final class Connection
{
    private static ?PDO $pdo = null;

    public static function sqlite(string $databasePath): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO('sqlite:' . $databasePath);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$pdo->exec('PRAGMA foreign_keys = ON');
        }

        return self::$pdo;
    }
}
