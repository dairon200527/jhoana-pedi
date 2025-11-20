<?php
class Database {
    private static $host = "localhost";
    private static $dbname = "restaurante";
    private static $username = "adminphp";
    private static $password = "1070464999";
    private static $charset = "utf8mb4";
    private static $pdo = null;

    private function __construct() {}

    public static function connect() {
        if (self::$pdo === null) {
            try {
                $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=" . self::$charset;
                self::$pdo = new PDO($dsn, self::$username, self::$password);
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Error de conexión: " . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}
class Conexion {
    public static function getConexion() {
        return Database::connect();
    }
}

