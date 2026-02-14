<?php
class Db {
    private static $pdo = null;

    public static function getPdo() {
        if (self::$pdo === null) {
            self::$pdo = new PDO(
                "mysql:host=localhost;dbname=restocampus;charset=utf8",
                "root",
                "root"
            );
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return self::$pdo;
    }
}
