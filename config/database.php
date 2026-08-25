<?php
// ============================================================
// NEPTUNO - CONEXIÓN A BASE DE DATOS
// Archivo: config/database.php
// ============================================================

// Carga configuración si no está cargada aún
if (!defined('DB_HOST')) {
    require_once __DIR__ . '/app.php';
}

class Database {

    private static ?Database $instance = null;
    private PDO $connection;

    private function __construct() {
        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
            );

            $this->connection = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);

        } catch (PDOException $e) {
            // En producción nunca mostrar el error real
            if (APP_ENV === 'local') {
                die('<b>Error de conexión:</b> ' . $e->getMessage());
            }
            die('Error de conexión a la base de datos. Contacte al administrador.');
        }
    }

    // Singleton: una sola conexión por request
    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function conectar(): PDO {
        return $this->connection;
    }

    // Previene clonar la instancia
    private function __clone() {}
}