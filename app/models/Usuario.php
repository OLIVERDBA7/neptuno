<?php

require_once __DIR__ . "/../../config/database.php";

class Usuario {

    private $conexion;

    public function __construct() {
       $this->conexion = Database::getInstance()->conectar();
    }

    public function login($email) {
        $sql = "SELECT u.*, u.rol_id
                FROM usuarios u
                WHERE u.email = ? AND u.estado = 1";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function registrar($nombre, $email, $password, $rol_id): bool {
        // Verificar si el email ya existe
        $sqlCheck = "SELECT id FROM usuarios WHERE email = ?";
        $stmtCheck = $this->conexion->prepare($sqlCheck);
        $stmtCheck->execute([$email]);
        if ($stmtCheck->fetch()) return false;

        // Hash de contraseña
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $sql = "INSERT INTO usuarios (nombre, email, password, rol_id)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$nombre, $email, $hash, $rol_id]);
    }

    public function listar(): array {
        $sql = "SELECT u.*, r.nombre AS rol_nombre
                FROM usuarios u
                LEFT JOIN roles r ON u.rol_id = r.id
                WHERE u.estado = 1
                ORDER BY u.id DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cambiarEstado($id, $estado): bool {
        $sql = "UPDATE usuarios SET estado = ? WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$estado, $id]);
    }
}