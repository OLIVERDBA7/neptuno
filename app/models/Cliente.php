<?php

require_once __DIR__ . "/../../config/database.php";

class Cliente {

    private $conexion;

    public function __construct() {
        $this->conexion = Database::getInstance()->conectar();
    }

    public function listar() {
        $sql = "SELECT * FROM clientes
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
        string $nombre    = '',
        string $documento = '',
        string $estado    = ''
    ): array {
        $sql    = "SELECT * FROM clientes WHERE 1=1";
        $params = [];

        if (!empty($nombre)) {
            $sql     .= " AND nombre LIKE ?";
            $params[] = '%' . $nombre . '%';
        }

        if (!empty($documento)) {
            $sql     .= " AND documento LIKE ?";
            $params[] = '%' . $documento . '%';
        }

        if ($estado !== '') {
            $sql     .= " AND estado = ?";
            $params[] = $estado;
        } else {
            // Por defecto solo activos
            $sql .= " AND estado = 1";
        }

        $sql .= " ORDER BY id DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrar($nombre, $documento, $direccion, $telefono, $email) {
        $sql = "INSERT INTO clientes
                    (nombre, documento, direccion, telefono, email)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$nombre, $documento, $direccion, $telefono, $email]);
    }

    public function eliminar($id) {
        $sql = "UPDATE clientes SET estado = 0 WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function actualizar($id, $nombre, $documento, $direccion, $telefono, $email) {
        $sql = "UPDATE clientes
                SET nombre=?, documento=?, direccion=?, telefono=?, email=?
                WHERE id=?";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$nombre, $documento, $direccion, $telefono, $email, $id]);
    }
}