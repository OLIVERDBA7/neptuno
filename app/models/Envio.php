<?php

require_once __DIR__ . "/../../config/database.php";

class Envio {

    private $conexion;

    public function __construct() {
        $this->conexion = Database::getInstance()->conectar();
    }

    // Generar número de guía único: GU-YYYYMMDD-XXXX
    public function generarGuia(): string {
        $prefix = 'GU-' . date('Ymd') . '-';
        $sql = "SELECT COUNT(*) as total FROM envios WHERE numero_guia LIKE ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$prefix . '%']);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $seq = str_pad($row['total'] + 1, 4, '0', STR_PAD_LEFT);
        return $prefix . $seq;
    }

    public function listar(): array {
        $sql = "SELECT e.*,
                    p.numero_pedido,
                    p.estado_actual,
                    p.direccion_entrega,
                    c.nombre AS cliente_nombre,
                    t.nombre_empresa AS transportista_nombre
                FROM envios e
                INNER JOIN pedidos p ON e.pedido_id = p.id
                INNER JOIN clientes c ON p.cliente_id = c.id
                INNER JOIN transportistas t ON e.transportista_id = t.id
                ORDER BY e.id DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ============================================
    // BÚSQUEDA CON FILTROS
    // ============================================
    public function buscar(
        string $guia          = '',
        string $numero_pedido = '',
        string $transportista = '',
        string $estado        = ''
    ): array {
        $sql = "SELECT e.*,
                    p.numero_pedido,
                    p.estado_actual,
                    p.direccion_entrega,
                    c.nombre AS cliente_nombre,
                    t.nombre_empresa AS transportista_nombre
                FROM envios e
                INNER JOIN pedidos p ON e.pedido_id = p.id
                INNER JOIN clientes c ON p.cliente_id = c.id
                INNER JOIN transportistas t ON e.transportista_id = t.id
                WHERE 1=1";
        $params = [];

        if (!empty($guia)) {
            $sql     .= " AND e.numero_guia LIKE ?";
            $params[] = '%' . $guia . '%';
        }

        if (!empty($numero_pedido)) {
            $sql     .= " AND p.numero_pedido LIKE ?";
            $params[] = '%' . $numero_pedido . '%';
        }

        if (!empty($transportista)) {
            $sql     .= " AND t.nombre_empresa LIKE ?";
            $params[] = '%' . $transportista . '%';
        }

        if (!empty($estado)) {
            $sql     .= " AND e.estado_envio = ?";
            $params[] = $estado;
        }

        $sql .= " ORDER BY e.id DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Pedidos disponibles para asignar transporte
    public function pedidosDisponibles(): array {
        $sql = "SELECT p.id, p.numero_pedido, c.nombre AS cliente_nombre,
                    p.direccion_entrega, p.estado_actual
                FROM pedidos p
                INNER JOIN clientes c ON p.cliente_id = c.id
                WHERE p.estado_actual IN ('Registrado','Preparando')
                AND p.id NOT IN (SELECT pedido_id FROM envios)
                ORDER BY p.id DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrar(
        $pedido_id,
        $transportista_id,
        $numero_guia,
        $fecha_despacho,
        $usuario_id
    ): bool {
        try {
            $this->conexion->beginTransaction();

            $sql = "INSERT INTO envios
                        (pedido_id, transportista_id, numero_guia, fecha_despacho)
                    VALUES (?, ?, ?, ?)";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute([$pedido_id, $transportista_id, $numero_guia, $fecha_despacho]);

            $sql2 = "UPDATE pedidos SET estado_actual = 'Despachado' WHERE id = ?";
            $stmt2 = $this->conexion->prepare($sql2);
            $stmt2->execute([$pedido_id]);

            $sql3 = "INSERT INTO historial_estados (pedido_id, estado, usuario_id, observacion)
                     VALUES (?, 'Despachado', ?, ?)";
            $stmt3 = $this->conexion->prepare($sql3);
            $obs = "Asignado a transportista. Guía: $numero_guia";
            $stmt3->execute([$pedido_id, $usuario_id, $obs]);

            $this->conexion->commit();
            return true;

        } catch (Exception $e) {
            $this->conexion->rollBack();
            return false;
        }
    }

    public function registrarEntrega($envio_id, $fecha_entrega, $pedido_id, $usuario_id): bool {
        try {
            $this->conexion->beginTransaction();

            $sql = "UPDATE envios SET fecha_entrega = ?, estado_envio = 'Entregado' WHERE id = ?";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute([$fecha_entrega, $envio_id]);

            $sql2 = "UPDATE pedidos SET estado_actual = 'Entregado' WHERE id = ?";
            $stmt2 = $this->conexion->prepare($sql2);
            $stmt2->execute([$pedido_id]);

            $sql3 = "INSERT INTO historial_estados (pedido_id, estado, usuario_id, observacion)
                     VALUES (?, 'Entregado', ?, 'Entrega confirmada por el sistema')";
            $stmt3 = $this->conexion->prepare($sql3);
            $stmt3->execute([$pedido_id, $usuario_id]);

            $this->conexion->commit();
            return true;

        } catch (Exception $e) {
            $this->conexion->rollBack();
            return false;
        }
    }
}