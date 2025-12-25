<?php
require_once __DIR__ . '/Config.php';

class Database {
    public function getConnection() {
        return new PDO(
            "mysql:host=" . Config::$DB_HOST . ";dbname=" . Config::$DB_NAME,
            Config::$DB_USER,
            Config::$DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }
}
