<?php

require_once __DIR__ . "/../../config/database.php";

class Pedido {

    private $conexion;

    public function __construct() {
        $this->conexion = Database::getInstance()->conectar();
    }

    // Generar número de pedido único: PED-YYYYMMDD-XXXX
    public function generarNumero(): string {
        $prefix = 'PED-' . date('Ymd') . '-';
        $sql = "SELECT COUNT(*) as total FROM pedidos WHERE numero_pedido LIKE ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$prefix . '%']);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $seq = str_pad($row['total'] + 1, 4, '0', STR_PAD_LEFT);
        return $prefix . $seq;
    }

    public function listar(): array {
        $sql = "SELECT p.*, c.nombre AS cliente_nombre
                FROM pedidos p
                INNER JOIN clientes c ON p.cliente_id = c.id
                ORDER BY p.id DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ============================================
    // BÚSQUEDA CON FILTROS DINÁMICOS
    // ============================================
    public function buscar(
        string $numero    = '',
        string $cliente   = '',
        string $estado    = '',
        string $fecha_ini = '',
        string $fecha_fin = ''
    ): array {
        $sql    = "SELECT p.*, c.nombre AS cliente_nombre
                   FROM pedidos p
                   INNER JOIN clientes c ON p.cliente_id = c.id
                   WHERE 1=1";
        $params = [];

        if (!empty($numero)) {
            $sql     .= " AND p.numero_pedido LIKE ?";
            $params[] = '%' . $numero . '%';
        }
        if (!empty($cliente)) {
            $sql     .= " AND c.nombre LIKE ?";
            $params[] = '%' . $cliente . '%';
        }
        if (!empty($estado)) {
            $sql     .= " AND p.estado_actual = ?";
            $params[] = $estado;
        }
        if (!empty($fecha_ini)) {
            $sql     .= " AND DATE(p.fecha_registro) >= ?";
            $params[] = $fecha_ini;
        }
        if (!empty($fecha_fin)) {
            $sql     .= " AND DATE(p.fecha_registro) <= ?";
            $params[] = $fecha_fin;
        }

        $sql .= " ORDER BY p.id DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrar(
        $numero, $cliente_id, $direccion, $monto, $observaciones, $usuario_id
    ): bool {
        $sql = "INSERT INTO pedidos
                    (numero_pedido, cliente_id, direccion_entrega, monto, observaciones, estado_actual)
                VALUES (?, ?, ?, ?, ?, 'Registrado')";
        $stmt = $this->conexion->prepare($sql);
        $ok = $stmt->execute([$numero, $cliente_id, $direccion, $monto, $observaciones]);

        if ($ok) {
            $pedido_id = $this->conexion->lastInsertId();
            $this->registrarHistorial($pedido_id, 'Registrado', $usuario_id, 'Pedido creado en el sistema');
        }
        return $ok;
    }

    public function cambiarEstado($pedido_id, $estado, $usuario_id, $observacion): bool {
        $pedido = $this->obtener($pedido_id);
        if (!$pedido) return false;
        if ($pedido['estado_actual'] === 'Cancelado') return false;
        if ($estado === 'Entregado' && !in_array($pedido['estado_actual'], ['En tránsito', 'En reparto'])) return false;

        $sql = "UPDATE pedidos SET estado_actual = ? WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $ok = $stmt->execute([$estado, $pedido_id]);

        if ($ok) {
            $this->registrarHistorial($pedido_id, $estado, $usuario_id, $observacion);
        }
        return $ok;
    }

    public function obtener($id): array|false {
        $sql = "SELECT p.*, c.nombre AS cliente_nombre
                FROM pedidos p
                INNER JOIN clientes c ON p.cliente_id = c.id
                WHERE p.id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function historial($pedido_id): array {
        $sql = "SELECT h.*, u.nombre AS usuario_nombre
                FROM historial_estados h
                LEFT JOIN usuarios u ON h.usuario_id = u.id
                WHERE h.pedido_id = ?
                ORDER BY h.fecha_cambio ASC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$pedido_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function eliminar($id): bool {
        $pedido = $this->obtener($id);
        if ($pedido && $pedido['estado_actual'] === 'Entregado') return false;
        $sql = "DELETE FROM pedidos WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function statsDashboard(): array {
        $sql = "SELECT
            COUNT(*) AS total,
            SUM(CASE WHEN estado_actual IN ('En tránsito','En reparto') THEN 1 ELSE 0 END) AS en_transito,
            SUM(CASE WHEN estado_actual IN ('Registrado','Preparando') THEN 1 ELSE 0 END) AS pendientes,
            SUM(CASE WHEN estado_actual = 'Entregado' AND DATE(fecha_registro) = CURDATE() THEN 1 ELSE 0 END) AS entregados_hoy,
            SUM(CASE WHEN estado_actual = 'No entregado' THEN 1 ELSE 0 END) AS no_entregados
            FROM pedidos";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ============================================
    // REPORTES
    // ============================================

    // Reporte 1: Pedidos agrupados por estado
    public function reportePorEstado(): array {
        $sql = "SELECT estado_actual AS estado, COUNT(*) AS total
                FROM pedidos
                GROUP BY estado_actual
                ORDER BY total DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Reporte 2: Pedidos por mes del año actual
    public function reportePorMes(): array {
        $sql = "SELECT
                    DATE_FORMAT(fecha_registro, '%m') AS mes_num,
                    DATE_FORMAT(fecha_registro, '%b')  AS mes,
                    COUNT(*) AS total
                FROM pedidos
                WHERE YEAR(fecha_registro) = YEAR(CURDATE())
                GROUP BY mes_num, mes
                ORDER BY mes_num ASC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Reporte 3: Pedidos por transportista
    public function reportePorTransportista(): array {
        $sql = "SELECT
                    t.nombre_empresa AS transportista,
                    COUNT(e.id) AS total_envios,
                    SUM(CASE WHEN p.estado_actual = 'Entregado' THEN 1 ELSE 0 END) AS entregados,
                    SUM(CASE WHEN p.estado_actual = 'No entregado' THEN 1 ELSE 0 END) AS no_entregados
                FROM transportistas t
                LEFT JOIN envios e ON t.id = e.transportista_id
                LEFT JOIN pedidos p ON e.pedido_id = p.id
                WHERE t.estado = 1
                GROUP BY t.id, t.nombre_empresa
                ORDER BY total_envios DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Reporte 4: Pedidos entregados con detalle
    public function reporteEntregados(): array {
        $sql = "SELECT
                    p.numero_pedido,
                    c.nombre AS cliente,
                    p.direccion_entrega,
                    p.monto,
                    t.nombre_empresa AS transportista,
                    e.numero_guia,
                    e.fecha_despacho,
                    e.fecha_entrega
                FROM pedidos p
                INNER JOIN clientes c ON p.cliente_id = c.id
                LEFT JOIN envios e ON p.id = e.pedido_id
                LEFT JOIN transportistas t ON e.transportista_id = t.id
                WHERE p.estado_actual = 'Entregado'
                ORDER BY e.fecha_entrega DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Reporte 5: Pedidos pendientes
    public function reportePendientes(): array {
        $sql = "SELECT
                    p.numero_pedido,
                    c.nombre AS cliente,
                    p.direccion_entrega,
                    p.monto,
                    p.estado_actual,
                    p.fecha_registro,
                    DATEDIFF(CURDATE(), DATE(p.fecha_registro)) AS dias_transcurridos
                FROM pedidos p
                INNER JOIN clientes c ON p.cliente_id = c.id
                WHERE p.estado_actual IN ('Registrado','Preparando','Despachado','En tránsito','En reparto')
                ORDER BY p.fecha_registro ASC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function registrarHistorial($pedido_id, $estado, $usuario_id, $observacion): void {
        $sql = "INSERT INTO historial_estados (pedido_id, estado, usuario_id, observacion)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$pedido_id, $estado, $usuario_id, $observacion]);
    }
}