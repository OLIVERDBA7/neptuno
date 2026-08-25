<?php

require_once __DIR__ . "/../../config/database.php";

class Evidencia {

    private $conexion;
    private $uploadDir;

    public function __construct() {
        $this->conexion = Database::getInstance()->conectar();
        $this->uploadDir = __DIR__ . '/../../public/assets/uploads/evidencias/';

        // Crear carpeta si no existe
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    // Subir archivo de evidencia
    public function subir($pedido_id, $archivo): array {
        $permitidos   = ['jpg','jpeg','png','pdf'];
        $maxTamano    = 5 * 1024 * 1024; // 5MB

        // Validaciones
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'msg' => 'Error al subir el archivo.'];
        }

        if ($archivo['size'] > $maxTamano) {
            return ['ok' => false, 'msg' => 'El archivo supera el tamaño máximo de 5MB.'];
        }

        $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $permitidos)) {
            return ['ok' => false, 'msg' => 'Solo se permiten archivos JPG, PNG y PDF.'];
        }

        // Nombre único
        $nombreUnico = 'EV-' . $pedido_id . '-' . date('YmdHis') . '-' . uniqid() . '.' . $ext;
        $rutaFisica  = $this->uploadDir . $nombreUnico;
        $rutaBD      = 'public/assets/uploads/evidencias/' . $nombreUnico;

        if (!move_uploaded_file($archivo['tmp_name'], $rutaFisica)) {
            return ['ok' => false, 'msg' => 'No se pudo guardar el archivo.'];
        }

        // Guardar en BD
        $sql = "INSERT INTO evidencia_entrega
                    (pedido_id, ruta_archivo, tipo_archivo, fecha_entrega)
                VALUES (?, ?, ?, NOW())";
        $stmt = $this->conexion->prepare($sql);
        $ok   = $stmt->execute([$pedido_id, $rutaBD, $ext]);

        if ($ok) {
            return ['ok' => true, 'msg' => 'Evidencia subida correctamente.', 'ruta' => $rutaBD];
        }

        return ['ok' => false, 'msg' => 'Error al guardar en la base de datos.'];
    }

    // Listar evidencias de un pedido
    public function listarPorPedido($pedido_id): array {
        $sql = "SELECT * FROM evidencia_entrega
                WHERE pedido_id = ?
                ORDER BY fecha_registro DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$pedido_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Eliminar evidencia
    public function eliminar($id): bool {
        // Obtener ruta antes de eliminar
        $sql  = "SELECT ruta_archivo FROM evidencia_entrega WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$id]);
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $rutaFisica = __DIR__ . '/../../' . $row['ruta_archivo'];
            if (file_exists($rutaFisica)) {
                unlink($rutaFisica);
            }
        }

        $sql  = "DELETE FROM evidencia_entrega WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$id]);
    }

    // Listar todas las evidencias con info del pedido
    public function listarTodas(): array {
        $sql = "SELECT ev.*, p.numero_pedido, c.nombre AS cliente_nombre
                FROM evidencia_entrega ev
                INNER JOIN pedidos p ON ev.pedido_id = p.id
                INNER JOIN clientes c ON p.cliente_id = c.id
                ORDER BY ev.fecha_registro DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}