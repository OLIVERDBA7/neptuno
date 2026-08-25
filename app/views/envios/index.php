<?php
require_once '../../../bootstrap.php';
Auth::check();
require_once "../../models/Envio.php";
require_once "../../models/Transportista.php";

$modelEnvio         = new Envio();
$modelTransportista = new Transportista();
$transportistas     = $modelTransportista->listar();
$pedidosDisp        = $modelEnvio->pedidosDisponibles();

// ── Filtros ──────────────────────────────────
$filtro_guia          = trim($_GET['guia']          ?? '');
$filtro_numero_pedido = trim($_GET['numero_pedido'] ?? '');
$filtro_transportista = trim($_GET['transportista'] ?? '');
$filtro_estado        = trim($_GET['estado']        ?? '');

$hayFiltro = $filtro_guia || $filtro_numero_pedido || $filtro_transportista || $filtro_estado;

$envios = $hayFiltro
    ? $modelEnvio->buscar($filtro_guia, $filtro_numero_pedido, $filtro_transportista, $filtro_estado)
    : $modelEnvio->listar();

$colores = [
    'Pendiente'   => 'secondary',
    'Despachado'  => 'primary',
    'En tránsito' => 'warning',
    'Entregado'   => 'success',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Envíos - Neptuno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../../../public/assets/css/dashboard.css">
    <style>
        .sidebar ul li.active a { background: #1e293b; color: #00c6ff; }
        .sidebar-user {
            position: absolute; bottom: 20px; left: 20px; right: 20px;
            display: flex; align-items: center; gap: 10px;
            background: #1e293b; padding: 12px; border-radius: 10px;
            color: white; font-size: 13px;
        }
        .sidebar-user i { font-size: 28px; color: #00c6ff; }
        .sidebar-user strong { display: block; }
        .sidebar { position: relative; }
        .table th { font-size: 13px; }
        .numero-guia   { font-family: monospace; font-weight: bold; color: #059669; }
        .numero-pedido { font-family: monospace; color: #2563eb; }

        .filtros-box {
            background: white; border-radius: 12px;
            padding: 20px; margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,.06);
            border: 1px solid #e2e8f0;
        }
        .filtros-title {
            font-size: 14px; font-weight: 700;
            color: #1e293b; margin-bottom: 15px;
            display: flex; align-items: center; gap: 8px;
        }
        .filtros-title i { color: #2563eb; }
        .form-label {
            font-size: 12px; font-weight: 600;
            text-transform: uppercase; letter-spacing: .5px;
            color: #64748b; margin-bottom: 6px;
        }
        .resultado-info { font-size: 13px; color: #64748b; margin-bottom: 12px; }
        .resultado-info strong { color: #1e293b; }
    </style>
</head>
<body>
<div class="wrapper">

    <?php require_once "../layouts/sidebar.php"; ?>

    <main class="content">

        <div class="topbar">
            <div>
                <h3>Asignación de Transporte</h3>
                <small>Gestión de envíos y transportistas</small>
            </div>
            <?php if (!empty($pedidosDisp)): ?>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAsignar">
                <i class="fa-solid fa-truck-fast"></i> Asignar Transporte
            </button>
            <?php else: ?>
            <button class="btn btn-secondary" disabled>
                <i class="fa-solid fa-truck-fast"></i> Sin pedidos disponibles
            </button>
            <?php endif; ?>
        </div>

        <!-- ALERTAS -->
        <?php if (isset($_GET['asignado'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fa-solid fa-circle-check me-2"></i> Transporte asignado. Guía generada correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['entregado'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fa-solid fa-box-open me-2"></i> Entrega confirmada correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Ocurrió un error. Intenta nuevamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- FILTROS -->
        <div class="filtros-box">
            <div class="filtros-title">
                <i class="fa-solid fa-filter"></i> Filtros de Búsqueda
            </div>
            <form method="GET" action="">
                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">N° Guía</label>
                        <input type="text" name="guia"
                            class="form-control form-control-sm"
                            placeholder="GU-20260622-0001"
                            value="<?= htmlspecialchars($filtro_guia) ?>">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">N° Pedido</label>
                        <input type="text" name="numero_pedido"
                            class="form-control form-control-sm"
                            placeholder="PED-20260622-0001"
                            value="<?= htmlspecialchars($filtro_numero_pedido) ?>">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Transportista</label>
                        <input type="text" name="transportista"
                            class="form-control form-control-sm"
                            placeholder="Nombre de empresa..."
                            value="<?= htmlspecialchars($filtro_transportista) ?>">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select form-select-sm">
                            <option value="">-- Todos --</option>
                            <option value="Pendiente"   <?= $filtro_estado === 'Pendiente'   ? 'selected' : '' ?>>Pendiente</option>
                            <option value="Despachado"  <?= $filtro_estado === 'Despachado'  ? 'selected' : '' ?>>Despachado</option>
                            <option value="En tránsito" <?= $filtro_estado === 'En tránsito' ? 'selected' : '' ?>>En tránsito</option>
                            <option value="Entregado"   <?= $filtro_estado === 'Entregado'   ? 'selected' : '' ?>>Entregado</option>
                        </select>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Buscar
                    </button>
                    <?php if ($hayFiltro): ?>
                    <a href="index.php" class="btn btn-outline-secondary btn-sm">
                        <i class="fa-solid fa-xmark me-1"></i> Limpiar filtros
                    </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- RESULTADO -->
        <div class="resultado-info">
            <?php if ($hayFiltro): ?>
                <i class="fa-solid fa-circle-info me-1"></i>
                Se encontraron <strong><?= count($envios) ?></strong> envío(s) con los filtros aplicados.
            <?php else: ?>
                <i class="fa-solid fa-list me-1"></i>
                Mostrando <strong><?= count($envios) ?></strong> envío(s) en total.
            <?php endif; ?>
        </div>

        <!-- TABLA -->
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>N° Guía</th>
                            <th>N° Pedido</th>
                            <th>Cliente</th>
                            <th>Transportista</th>
                            <th>F. Despacho</th>
                            <th>F. Entrega</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($envios)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <?php if ($hayFiltro): ?>
                                    <i class="fa-solid fa-magnifying-glass fa-2x mb-2"></i><br>
                                    No se encontraron envíos con esos filtros.
                                <?php else: ?>
                                    <i class="fa-solid fa-truck fa-2x mb-2"></i><br>
                                    No hay envíos registrados aún.
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($envios as $e): ?>
                        <tr>
                            <td><span class="numero-guia"><?= $e['numero_guia'] ?></span></td>
                            <td><span class="numero-pedido"><?= $e['numero_pedido'] ?></span></td>
                            <td><?= htmlspecialchars($e['cliente_nombre']) ?></td>
                            <td>
                                <i class="fa-solid fa-truck me-1 text-primary"></i>
                                <?= htmlspecialchars($e['transportista_nombre']) ?>
                            </td>
                            <td><?= $e['fecha_despacho'] ? date('d/m/Y H:i', strtotime($e['fecha_despacho'])) : '-' ?></td>
                            <td><?= $e['fecha_entrega'] ? date('d/m/Y H:i', strtotime($e['fecha_entrega'])) : '-' ?></td>
                            <td>
                                <span class="badge bg-<?= $colores[$e['estado_envio'] ?? 'Pendiente'] ?? 'secondary' ?>">
                                    <?= $e['estado_envio'] ?? 'Pendiente' ?>
                                </span>
                            </td>
                            <td>
                                <?php if (($e['estado_envio'] ?? 'Pendiente') !== 'Entregado'): ?>
                                <button class="btn btn-success btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#confirmarEntrega<?= $e['id'] ?>"
                                    title="Confirmar entrega">
                                    <i class="fa-solid fa-circle-check"></i>
                                </button>
                                <?php else: ?>
                                <span class="badge bg-success">
                                    <i class="fa-solid fa-check me-1"></i>Completado
                                </span>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- MODAL CONFIRMAR ENTREGA -->
                        <?php if (($e['estado_envio'] ?? 'Pendiente') !== 'Entregado'): ?>
                        <div class="modal fade" id="confirmarEntrega<?= $e['id'] ?>">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="../../controllers/EnvioController.php" method="POST">
                                        <?= Security::csrfField() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title">
                                                <i class="fa-solid fa-circle-check me-2 text-success"></i>
                                                Confirmar Entrega
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="envio_id" value="<?= $e['id'] ?>">
                                            <input type="hidden" name="pedido_id" value="<?= $e['pedido_id'] ?>">
                                            <p>
                                                Confirmar entrega del pedido
                                                <strong><?= $e['numero_pedido'] ?></strong>
                                                al cliente
                                                <strong><?= htmlspecialchars($e['cliente_nombre']) ?></strong>
                                            </p>
                                            <label class="form-label fw-bold">Fecha y hora de entrega</label>
                                            <input type="datetime-local" name="fecha_entrega"
                                                class="form-control"
                                                value="<?= date('Y-m-d\TH:i') ?>"
                                                required>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" name="confirmar_entrega" class="btn btn-success">
                                                <i class="fa-solid fa-circle-check me-1"></i> Confirmar Entrega
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<!-- MODAL ASIGNAR TRANSPORTE -->
<div class="modal fade" id="modalAsignar">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="../../controllers/EnvioController.php" method="POST">
                <?= Security::csrfField() ?>
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa-solid fa-truck-fast me-2"></i> Asignar Transporte
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label fw-bold">Pedido</label>
                    <select name="pedido_id" class="form-select mb-3" required>
                        <option value="">-- Seleccionar pedido --</option>
                        <?php foreach ($pedidosDisp as $pd): ?>
                            <option value="<?= $pd['id'] ?>">
                                <?= $pd['numero_pedido'] ?> - <?= htmlspecialchars($pd['cliente_nombre']) ?>
                                (<?= $pd['estado_actual'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label class="form-label fw-bold">Transportista</label>
                    <select name="transportista_id" class="form-select mb-3" required>
                        <option value="">-- Seleccionar transportista --</option>
                        <?php foreach ($transportistas as $t): ?>
                            <option value="<?= $t['id'] ?>">
                                <?= htmlspecialchars($t['nombre_empresa']) ?>
                                <?= $t['contacto'] ? '- ' . htmlspecialchars($t['contacto']) : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label class="form-label fw-bold">Fecha de despacho</label>
                    <input type="datetime-local" name="fecha_despacho"
                        class="form-control mb-3"
                        value="<?= date('Y-m-d\TH:i') ?>" required>
                    <div class="alert alert-info py-2">
                        <i class="fa-solid fa-circle-info me-2"></i>
                        El número de guía se generará automáticamente.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="asignar" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Asignar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>