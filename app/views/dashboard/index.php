<?php
require_once '../../../bootstrap.php';
Auth::check(); // ← solo esta línea es suficiente

require_once "../../models/Pedido.php";
require_once "../../models/Cliente.php";
require_once "../../models/Transportista.php";

$modelPedido        = new Pedido();
$modelCliente       = new Cliente();
$modelTransportista = new Transportista();

// Stats reales desde BD
$stats       = $modelPedido->statsDashboard();
$clientes    = $modelCliente->listar();
$transportistas = $modelTransportista->listar();
$pedidosRecientes = $modelPedido->listar();
$pedidosRecientes = array_slice($pedidosRecientes, 0, 5); // últimos 5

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Neptuno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../../../public/assets/css/dashboard.css">
    <style>
        .sidebar ul li.active a { background: rgba(59,130,246,.15); color: #7dd3fc; }
        .sidebar-user {
            position: absolute; bottom: 20px; left: 20px; right: 20px;
            display: flex; align-items: center; gap: 10px;
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(148,163,184,.15);
            padding: 12px; border-radius: 12px;
            color: white; font-size: 13px;
        }
        .sidebar-user i { font-size: 28px; color: #7dd3fc; }
        .sidebar-user strong { display: block; }
        .sidebar { position: relative; }

        .card-box {
            background: white;
            padding: 22px 20px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.07);
            display: flex;
            align-items: center;
            gap: 18px;
            transition: .25s ease;
            border-left: 4px solid transparent;
        }
        .card-box:hover { transform: translateY(-4px); box-shadow: 0 16px 30px rgba(15, 23, 42, 0.12); }
        .card-box.blue  { border-left-color: #2563eb; }
        .card-box.green { border-left-color: #16a34a; }
        .card-box.yellow{ border-left-color: #d97706; }
        .card-box.red   { border-left-color: #dc2626; }
        .card-box.purple{ border-left-color: #7c3aed; }
        .card-box.cyan  { border-left-color: #0891b2; }

        .card-icon {
            width: 58px; height: 58px;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; color: white; flex-shrink: 0;
            box-shadow: inset 0 1px 0 rgba(255,255,255,.25);
        }
        .card-icon.blue   { background: linear-gradient(135deg,#2563eb,#60a5fa); }
        .card-icon.green  { background: linear-gradient(135deg,#16a34a,#4ade80); }
        .card-icon.yellow { background: linear-gradient(135deg,#d97706,#fbbf24); }
        .card-icon.red    { background: linear-gradient(135deg,#dc2626,#f87171); }
        .card-icon.purple { background: linear-gradient(135deg,#7c3aed,#a78bfa); }
        .card-icon.cyan   { background: linear-gradient(135deg,#0891b2,#22d3ee); }

        .card-info h4 { font-size: 28px; font-weight: 700; margin: 0; line-height: 1; color: #0f172a; }
        .card-info p  { font-size: 13px; color: #64748b; margin: 6px 0 0; }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }

        .quick-access {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
            margin-bottom: 30px;
        }
        .quick-btn {
            padding: 16px 18px;
            border-radius: 12px;
            border: none;
            color: white;
            font-weight: 600;
            font-size: 14px;
            display: flex; align-items: center; gap: 10px;
            text-decoration: none;
            transition: .3s;
            box-shadow: 0 10px 18px rgba(37,99,235,.15);
        }
        .quick-btn:hover { transform: translateY(-2px); color: white; opacity: 0.95; }
        .quick-btn.blue   { background: linear-gradient(135deg,#2563eb,#60a5fa); }
        .quick-btn.green  { background: linear-gradient(135deg,#16a34a,#4ade80); }
        .quick-btn.orange { background: linear-gradient(135deg,#ea580c,#fb923c); }
        .quick-btn.purple { background: linear-gradient(135deg,#7c3aed,#a78bfa); }

        .utility-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }
        .utility-card {
            background: linear-gradient(180deg, #ffffff, #f8fbff);
            border: 1px solid rgba(148,163,184,.2);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.04);
        }
        .utility-header {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;
        }
        .chip {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 12px; font-weight: 700; border-radius: 999px;
            padding: 7px 11px;
        }
        .chip.success { background: rgba(22,163,74,.12); color: #15803d; }
        .chip.info { background: rgba(37,99,235,.10); color: #1d4ed8; }
        .utility-card h5 {
            margin: 0 0 12px; font-size: 16px; font-weight: 700; color: #0f172a;
        }
        .status-list {
            list-style: none; padding: 0; margin: 0;
            display: grid; gap: 10px;
        }
        .status-list li {
            display: flex; justify-content: space-between; align-items: center;
            padding: 10px 12px; background: rgba(148,163,184,.05); border-radius: 10px; font-size: 14px; color: #334155;
        }
        .status-list strong { color: #0f172a; }
        .mini-progress { display: grid; gap: 12px; }
        .mini-row { display: grid; gap: 6px; }
        .mini-row label { display: flex; justify-content: space-between; font-size: 13px; color: #475569; }
        .progress-track {
            width: 100%; height: 9px; border-radius: 999px; background: #e2e8f0; overflow: hidden;
        }
        .progress-bar {
            display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg,#2563eb,#22d3ee);
        }
        .progress-bar.success { background: linear-gradient(90deg,#16a34a,#4ade80); }
        .progress-bar.warning { background: linear-gradient(90deg,#d97706,#fbbf24); }

        .section-title {
            font-size: 16px; font-weight: 700;
            color: #1e293b; margin-bottom: 15px;
            display: flex; align-items: center; gap: 8px;
        }
        .section-title i { color: #2563eb; }

        .topbar h3 { font-size: 22px; font-weight: 700; color: #0f172a; }
        .topbar small { color: #64748b; }
    </style>
</head>
<body>
<div class="wrapper">

    <?php require_once "../layouts/sidebar.php"; ?>

    <main class="content">

        <!-- TOPBAR -->
        <div class="topbar">
            <div>
                <h3>👋 Bienvenido, <?= htmlspecialchars($_SESSION["usuario"]) ?></h3>
                <small>Sistema de Seguimiento de Pedidos - Neptuno · <?= date('d/m/Y H:i') ?></small>
            </div>
            <div>
                <span class="badge bg-success px-3 py-2">
                    <i class="fa-solid fa-circle me-1" style="font-size:8px"></i> En línea
                </span>
            </div>
        </div>

        <!-- TARJETAS ESTADÍSTICAS -->
        <div class="cards">

            <div class="card-box blue">
                <div class="card-icon blue">
                    <i class="fa-solid fa-box"></i>
                </div>
                <div class="card-info">
                    <h4><?= $stats['total'] ?? 0 ?></h4>
                    <p>Pedidos Totales</p>
                </div>
            </div>

            <div class="card-box yellow">
                <div class="card-icon yellow">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <div class="card-info">
                    <h4><?= $stats['en_transito'] ?? 0 ?></h4>
                    <p>En Tránsito</p>
                </div>
            </div>

            <div class="card-box green">
                <div class="card-icon green">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="card-info">
                    <h4><?= $stats['entregados_hoy'] ?? 0 ?></h4>
                    <p>Entregados Hoy</p>
                </div>
            </div>

            <div class="card-box red">
                <div class="card-icon red">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="card-info">
                    <h4><?= $stats['pendientes'] ?? 0 ?></h4>
                    <p>Pendientes</p>
                </div>
            </div>

            <div class="card-box purple">
                <div class="card-icon purple">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="card-info">
                    <h4><?= count($clientes) ?></h4>
                    <p>Clientes Activos</p>
                </div>
            </div>

            <div class="card-box cyan">
                <div class="card-icon cyan">
                    <i class="fa-solid fa-truck"></i>
                </div>
                <div class="card-info">
                    <h4><?= count($transportistas) ?></h4>
                    <p>Transportistas</p>
                </div>
            </div>

        </div>

        <!-- ACCESOS RÁPIDOS -->
        <p class="section-title">
            <i class="fa-solid fa-bolt"></i> Accesos Rápidos
        </p>
        <div class="quick-access">
            <a href="../clientes/index.php" class="quick-btn blue">
                <i class="fa-solid fa-user-plus"></i> Nuevo Cliente
            </a>
            <a href="../pedidos/index.php" class="quick-btn green">
                <i class="fa-solid fa-box"></i> Nuevo Pedido
            </a>
            <a href="../transportistas/index.php" class="quick-btn orange">
                <i class="fa-solid fa-truck"></i> Transportistas
            </a>
            <a href="../envios/index.php" class="quick-btn purple">
                <i class="fa-solid fa-truck-fast"></i> Asignar Envío
            </a>
        </div>

        <div class="utility-grid">
            <div class="utility-card">
                <div class="utility-header">
                    <h5>Estado operativo</h5>
                    <span class="chip success"><i class="fa-solid fa-circle"></i> En línea</span>
                </div>
                <ul class="status-list">
                    <li><span>Pedidos activos</span><strong><?= $stats['total'] ?? 0 ?></strong></li>
                    <li><span>Entregados hoy</span><strong><?= $stats['entregados_hoy'] ?? 0 ?></strong></li>
                    <li><span>Transportistas</span><strong><?= count($transportistas) ?></strong></li>
                </ul>
            </div>

            <div class="utility-card">
                <div class="utility-header">
                    <h5>Resumen del día</h5>
                    <span class="chip info"><i class="fa-solid fa-chart-line"></i> KPI</span>
                </div>
                <div class="mini-progress">
                    <div class="mini-row">
                        <label><span>Entregas</span><strong><?= min(100, intval(($stats['entregados_hoy'] ?? 0) * 10)) ?>%</strong></label>
                        <div class="progress-track"><span class="progress-bar success" style="width: <?= min(100, intval(($stats['entregados_hoy'] ?? 0) * 10)) ?>%"></span></div>
                    </div>
                    <div class="mini-row">
                        <label><span>En tránsito</span><strong><?= min(100, intval(($stats['en_transito'] ?? 0) * 12)) ?>%</strong></label>
                        <div class="progress-track"><span class="progress-bar" style="width: <?= min(100, intval(($stats['en_transito'] ?? 0) * 12)) ?>%"></span></div>
                    </div>
                    <div class="mini-row">
                        <label><span>Pendientes</span><strong><?= min(100, intval(($stats['pendientes'] ?? 0) * 15)) ?>%</strong></label>
                        <div class="progress-track"><span class="progress-bar warning" style="width: <?= min(100, intval(($stats['pendientes'] ?? 0) * 15)) ?>%"></span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PEDIDOS RECIENTES -->
        <p class="section-title">
            <i class="fa-solid fa-clock-rotate-left"></i> Últimos Pedidos
        </p>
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
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($pedidosRecientes)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">
                                No hay pedidos registrados aún.
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($pedidosRecientes as $p): ?>
                        <tr>
                            <td>
                                <span style="font-family:monospace;font-weight:bold;color:#2563eb">
                                    <?= $p['numero_pedido'] ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($p['cliente_nombre']) ?></td>
                            <td><?= htmlspecialchars($p['direccion_entrega']) ?></td>
                            <td>S/ <?= number_format($p['monto'], 2) ?></td>
                            <td>
                                <span class="badge bg-<?= $colores[$p['estado_actual']] ?? 'secondary' ?>">
                                    <?= $p['estado_actual'] ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($p['fecha_registro'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if (!empty($pedidosRecientes)): ?>
        <div class="text-end mt-2">
            <a href="../pedidos/index.php" class="btn btn-sm btn-outline-primary">
                Ver todos los pedidos <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
        <?php endif; ?>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>