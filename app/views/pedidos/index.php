<?php
require_once '../../../bootstrap.php';
Auth::check();

require_once "../../models/Pedido.php";
require_once "../../models/Cliente.php";

$modelPedido  = new Pedido();
$modelCliente = new Cliente();
$clientes     = $modelCliente->listar();

// ── Filtros ──────────────────────────────────
$filtro_numero  = trim($_GET['numero']    ?? '');
$filtro_cliente = trim($_GET['cliente']   ?? '');
$filtro_estado  = trim($_GET['estado']    ?? '');
$filtro_ini     = trim($_GET['fecha_ini'] ?? '');
$filtro_fin     = trim($_GET['fecha_fin'] ?? '');

$hayFiltro = $filtro_numero || $filtro_cliente || $filtro_estado || $filtro_ini || $filtro_fin;

$pedidos = $hayFiltro
    ? $modelPedido->buscar($filtro_numero, $filtro_cliente, $filtro_estado, $filtro_ini, $filtro_fin)
    : $modelPedido->listar();

$estados = [
    'Registrado','Preparando','Despachado',
    'En tránsito','En reparto','Entregado',
    'No entregado','Devuelto','Cancelado'
];

$colores = [
    'Registrado'   => 'secondary',
    'Preparando'   => 'info',
    'Despachado'   => 'primary',
    'En tránsito'  => 'warning',
    'En reparto'   => 'warning',
    'Entregado'    => 'success',
    'No entregado' => 'danger',
    'Devuelto'     => 'dark',
    'Cancelado'    => 'danger',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pedidos - Neptuno</title>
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
        .badge-estado { font-size: 12px; padding: 6px 10px; }
        .numero-pedido { font-family: monospace; font-weight: bold; color: #2563eb; }
        .filtros-box {
            background: white; border-radius: 12px; padding: 20px;
            margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,.06);
            border: 1px solid #e2e8f0;
        }
        .filtros-title {
            font-size: 14px; font-weight: 700; color: #1e293b;
            margin-bottom: 15px; display: flex; align-items: center; gap: 8px;
        }
        .filtros-title i { color: #2563eb; }
        .form-label {
            font-size: 12px; font-weight: 600; text-transform: uppercase;
            letter-spacing: .5px; color: #64748b; margin-bottom: 6px;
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
                <h3>Pedidos</h3>
                <small>Registro y seguimiento de pedidos</small>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPedido">
                <i class="fa-solid fa-plus"></i> Nuevo Pedido
            </button>
        </div>

        <!-- ✅ ALERTAS CORREGIDAS -->
        <?php if (isset($_GET['registro'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fa-solid fa-circle-check me-2"></i> Pedido registrado correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error_registro'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Error al registrar el pedido.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['actualizado'])): ?>
            <div class="alert alert-info alert-dismissible fade show">
                <i class="fa-solid fa-rotate me-2"></i> Estado actualizado correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['cancelado'])): ?>
            <div class="alert alert-warning alert-dismissible fade show">
                <i class="fa-solid fa-ban me-2"></i> Pedido cancelado correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error_estado'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> No se pudo cambiar el estado. Verifica las reglas del pedido.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- FILTROS -->
        <div class="filtros-box">
            <div class="filtros-title"><i class="fa-solid fa-filter"></i> Filtros de Búsqueda</div>
            <form method="GET" action="">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">N° Pedido</label>
                        <input type="text" name="numero" class="form-control form-control-sm"
                            placeholder="PED-20260622-0001" value="<?= htmlspecialchars($filtro_numero) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Cliente</label>
                        <input type="text" name="cliente" class="form-control form-control-sm"
                            placeholder="Nombre del cliente" value="<?= htmlspecialchars($filtro_cliente) ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select form-select-sm">
                            <option value="">-- Todos --</option>
                            <?php foreach ($estados as $e): ?>
                                <option value="<?= $e ?>" <?= $filtro_estado === $e ? 'selected' : '' ?>><?= $e ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Fecha desde</label>
                        <input type="date" name="fecha_ini" class="form-control form-control-sm" value="<?= htmlspecialchars($filtro_ini) ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Fecha hasta</label>
                        <input type="date" name="fecha_fin" class="form-control form-control-sm" value="<?= htmlspecialchars($filtro_fin) ?>">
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

        <div class="resultado-info">
            <?php if ($hayFiltro): ?>
                <i class="fa-solid fa-circle-info me-1"></i>
                Se encontraron <strong><?= count($pedidos) ?></strong> pedido(s) con los filtros aplicados.
            <?php else: ?>
                <i class="fa-solid fa-list me-1"></i>
                Mostrando <strong><?= count($pedidos) ?></strong> pedido(s) en total.
            <?php endif; ?>
        </div>

        <!-- TABLA -->
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>N° Pedido</th>
                            <th>Cliente</th>
                            <th>Dirección</th>
                            <th>Monto</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($pedidos)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <?php if ($hayFiltro): ?>
                                    <i class="fa-solid fa-magnifying-glass fa-2x mb-2"></i><br>No se encontraron pedidos con esos filtros.
                                <?php else: ?>
                                    <i class="fa-solid fa-box-open fa-2x mb-2"></i><br>No hay pedidos registrados aún.
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($pedidos as $p): ?>
                        <tr>
                            <td><span class="numero-pedido"><?= $p['numero_pedido'] ?></span></td>
                            <td><?= htmlspecialchars($p['cliente_nombre']) ?></td>
                            <td><?= htmlspecialchars($p['direccion_entrega']) ?></td>
                            <td>S/ <?= number_format($p['monto'], 2) ?></td>
                            <td>
                                <span class="badge bg-<?= $colores[$p['estado_actual']] ?? 'secondary' ?> badge-estado">
                                    <?= $p['estado_actual'] ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($p['fecha_registro'])) ?></td>
                            <td>
                                <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#cambiarEstado<?= $p['id'] ?>" title="Cambiar estado">
                                    <i class="fa-solid fa-rotate"></i>
                                </button>
                                <button class="btn btn-secondary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#historial<?= $p['id'] ?>" title="Ver historial">
                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                </button>
                                <?php if (!in_array($p['estado_actual'], ['Entregado','Cancelado'])): ?>
                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#cancelar<?= $p['id'] ?>" title="Cancelar">
                                    <i class="fa-solid fa-ban"></i>
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- MODAL CAMBIAR ESTADO -->
                        <div class="modal fade" id="cambiarEstado<?= $p['id'] ?>">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="../../controllers/PedidoController.php" method="POST">
                                        <?= Security::csrfField() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title"><i class="fa-solid fa-rotate me-2"></i>Cambiar Estado - <?= $p['numero_pedido'] ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="pedido_id" value="<?= $p['id'] ?>">
                                            <label class="form-label fw-bold">Estado actual</label>
                                            <div class="mb-3">
                                                <span class="badge bg-<?= $colores[$p['estado_actual']] ?? 'secondary' ?> fs-6">
                                                    <?= $p['estado_actual'] ?>
                                                </span>
                                            </div>
                                            <label class="form-label fw-bold">Nuevo estado</label>
                                            <select name="nuevo_estado" class="form-select mb-3" required>
                                                <option value="">-- Seleccionar --</option>
                                                <?php foreach ($estados as $e): ?>
                                                    <?php if ($e !== $p['estado_actual']): ?>
                                                        <option value="<?= $e ?>"><?= $e ?></option>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </select>
                                            <label class="form-label fw-bold">Observación</label>
                                            <textarea name="observacion" class="form-control" rows="2" placeholder="Detalle..."></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" name="cambiar_estado" class="btn btn-info text-white">
                                                <i class="fa-solid fa-floppy-disk me-1"></i> Guardar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- MODAL HISTORIAL -->
                        <?php $modelH = new Pedido(); $historial = $modelH->historial($p['id']); ?>
                        <div class="modal fade" id="historial<?= $p['id'] ?>">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><i class="fa-solid fa-clock-rotate-left me-2"></i>Historial - <?= $p['numero_pedido'] ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <?php foreach ($historial as $i => $h): ?>
                                        <div class="d-flex gap-3 mb-3">
                                            <div class="text-center" style="min-width:40px">
                                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white" style="width:36px;height:36px;font-size:14px">
                                                    <i class="fa-solid fa-circle-dot"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 border rounded p-3 bg-light">
                                                <div class="d-flex justify-content-between">
                                                    <strong><span class="badge bg-<?= $colores[$h['estado']] ?? 'secondary' ?>"><?= $h['estado'] ?></span></strong>
                                                    <small class="text-muted"><?= date('d/m/Y H:i', strtotime($h['fecha_cambio'])) ?></small>
                                                </div>
                                                <?php if ($h['observacion']): ?>
                                                    <p class="mb-0 mt-2 text-muted small"><i class="fa-solid fa-comment me-1"></i><?= htmlspecialchars($h['observacion']) ?></p>
                                                <?php endif; ?>
                                                <?php if (!empty($h['usuario_nombre'])): ?>
                                                    <small class="text-muted"><i class="fa-solid fa-user me-1"></i><?= htmlspecialchars($h['usuario_nombre']) ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- MODAL CANCELAR -->
                        <div class="modal fade" id="cancelar<?= $p['id'] ?>">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="../../controllers/PedidoController.php" method="POST">
                                        <?= Security::csrfField() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title text-danger"><i class="fa-solid fa-ban me-2"></i>Cancelar Pedido</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="pedido_id" value="<?= $p['id'] ?>">
                                            <input type="hidden" name="nuevo_estado" value="Cancelado">
                                            <p>¿Estás seguro de cancelar el pedido <strong><?= $p['numero_pedido'] ?></strong>?</p>
                                            <label class="form-label fw-bold">Motivo</label>
                                            <textarea name="observacion" class="form-control" rows="2" placeholder="Motivo..." required></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, volver</button>
                                            <button type="submit" name="cambiar_estado" class="btn btn-danger">
                                                <i class="fa-solid fa-ban me-1"></i> Sí, cancelar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- MODAL REGISTRAR PEDIDO -->
<div class="modal fade" id="modalPedido">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="../../controllers/PedidoController.php" method="POST">
                <?= Security::csrfField() ?>
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa-solid fa-box me-2"></i>Registrar Pedido</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label fw-bold">Cliente</label>
                    <select name="cliente_id" class="form-select mb-3" required>
                        <option value="">-- Seleccionar cliente --</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label class="form-label fw-bold">Dirección de entrega</label>
                    <input type="text" name="direccion_entrega" class="form-control mb-3" placeholder="Dirección de entrega" required>
                    <label class="form-label fw-bold">Monto (S/)</label>
                    <input type="number" name="monto" class="form-control mb-3" placeholder="0.00" step="0.01" min="0" value="0">
                    <label class="form-label fw-bold">Observaciones</label>
                    <textarea name="observaciones" class="form-control" rows="2" placeholder="Observaciones..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="registrar" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Guardar Pedido
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>