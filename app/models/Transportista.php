<?php

require_once __DIR__ . "/../../config/database.php";

class Transportista {

    private $conexion;

    public function __construct() {
        $this->conexion = Database::getInstance()->conectar();
    }

    public function listar() {
        $sql = "SELECT * FROM transportistas
                WHERE estado = 1
                ORDER BY id DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ============================================
    // BÚSQUEDA CON FILTROS
    // ============================================
    public function buscar(
        string $empresa  = '',
        string $contacto = '',
        string $estado   = ''
    ): array {
        $sql    = "SELECT * FROM transportistas WHERE 1=1";
        $params = [];

        if (!empty($empresa)) {
            $sql     .= " AND nombre_empresa LIKE ?";
            $params[] = '%' . $empresa . '%';
        }

        if (!empty($contacto)) {
            $sql     .= " AND contacto LIKE ?";
            $params[] = '%' . $contacto . '%';
        }

        if ($estado !== '') {
            $sql     .= " AND estado = ?";
            $params[] = $estado;
        } else {
            $sql .= " AND estado = 1";
        }

        $sql .= " ORDER BY id DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrar($empresa, $contacto, $telefono, $email) {
        $sql = "INSERT INTO transportistas
                    (nombre_empresa, contacto, telefono, email)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$empresa, $contacto, $telefono, $email]);
    }

    public function actualizar($id, $empresa, $contacto, $telefono, $email) {
        $sql = "UPDATE transportistas
                SET nombre_empresa = ?,
                    contacto       = ?,
                    telefono       = ?,
                    email          = ?
                WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$empresa, $contacto, $telefono, $email, $id]);
    }

    public function eliminar($id) {
        $sql = "UPDATE transportistas SET estado = 0 WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$id]);
    }
}