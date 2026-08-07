<?php

class Database {
    private static $host = 'localhost';
    private static $db_name = 'sistemas_tickets';
    private static $username = 'root';
    private static $password = '12345';
    private static $conn = null;

    public static function connect() {
        if (self::$conn === null) {
            try {
                self::$conn = new PDO(
                    "mysql:host=" . self::$host . ";dbname=" . self::$db_name . ";charset=utf8mb4",
                    self::$username,
                    self::$password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
                // Configurar zona horaria de MySQL a GMT-6 (Centroamérica)
                self::$conn->exec("SET time_zone = '-06:00'");
            } catch(PDOException $exception) {
                die("Error de conexión a la base de datos: " . $exception->getMessage());
            }
        }
        return self::$conn;
    }
}
