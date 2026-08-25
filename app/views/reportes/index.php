<?php
require_once '../../../bootstrap.php';
Auth::check();
require_once "../../models/Pedido.php";

$model               = new Pedido();
$porEstado           = $model->reportePorEstado();
$porMes              = $model->reportePorMes();
$porTransportista    = $model->reportePorTransportista();
$entregados          = $model->reporteEntregados();
$pendientes          = $model->reportePendientes();
$stats               = $model->statsDashboard();

// Preparar datos para Chart.js
$estadoLabels  = json_encode(array_column($porEstado, 'estado'));
$estadoData    = json_encode(array_column($porEstado, 'total'));

$mesLabels     = json_encode(array_column($porMes, 'mes'));
$mesData       = json_encode(array_column($porMes, 'total'));

$transLabels   = json_encode(array_column($porTransportista, 'transportista'));
$transData     = json_encode(array_column($porTransportista, 'total_envios'));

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

// Tab activo
$tab = $_GET['tab'] ?? 'resumen';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes - Neptuno</title>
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

        .chart-box {
            background: white;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 2px 12px rgba(0,0,0,.07);
            margin-bottom: 24px;
        }
        .chart-title {
            font-size: 15px; font-weight: 700;
            color: #1e293b; margin-bottom: 20px;
            display: flex; align-items: center; gap: 8px;
        }
        .chart-title i { color: #2563eb; }

        .stat-mini {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,.06);
            text-align: center;
            border-top: 4px solid;
        }
        .stat-mini h3 { font-size: 32px; font-weight: 800; margin: 0; }
        .stat-mini p  { font-size: 13px; color: #64748b; margin: 6px 0 0; }

        .nav-tabs .nav-link { font-weight: 600; color: #64748b; }
        .nav-tabs .nav-link.active { color: #2563eb; }

        .dias-badge {
            font-size: 11px; padding: 3px 8px;
            border-radius: 20px;
        }
        .dias-ok     { background: #dcfce7; color: #16a34a; }
        .dias-alerta { background: #fef9c3; color: #854d0e; }
        .dias-peligro{ background: #fee2e2; color: #dc2626; }

        @media print {
            .sidebar, .topbar, .nav-tabs, .no-print { display: none !important; }
            .content { margin: 0 !important; padding: 0 !important; }
            .chart-box { box-shadow: none; border: 1px solid #e2e8f0; }
        }
    </style>
</head>
<body>
<div class="wrapper">

    <?php require_once "../layouts/sidebar.php"; ?>

    <main class="content">

        <div class="topbar">
            <div>
                <h3>Reportes</h3>
                <small>Análisis y estadísticas del sistema</small>
            </div>
            <button class="btn btn-outline-secondary no-print" onclick="window.print()">
                <i class="fa-solid fa-print me-1"></i> Imprimir
            </button>
        </div>

        <!-- MINI STATS -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="stat-mini" style="border-color:#2563eb">
                    <h3 class="text-primary"><?= $stats['total'] ?? 0 ?></h3>
                    <p>Total Pedidos</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-mini" style="border-color:#16a34a">
                    <h3 class="text-success"><?= $stats['entregados_hoy'] ?? 0 ?></h3>
                    <p>Entregados Hoy</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-mini" style="border-color:#d97706">
                    <h3 class="text-warning"><?= $stats['en_transito'] ?? 0 ?></h3>
                    <p>En Tránsito</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-mini" style="border-color:#dc2626">
                    <h3 class="text-danger"><?= $stats['pendientes'] ?? 0 ?></h3>
                    <p>Pendientes</p>
                </div>
            </div>
        </div>

        <!-- TABS -->
        <ul class="nav nav-tabs mb-4 no-print">
            <li class="nav-item">
                <a class="nav-link <?= $tab === 'resumen' ? 'active' : '' ?>"
                   href="?tab=resumen">
                    <i class="fa-solid fa-chart-pie me-1"></i> Resumen
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tab === 'entregados' ? 'active' : '' ?>"
                   href="?tab=entregados">
                    <i class="fa-solid fa-circle-check me-1"></i> Entregados
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tab === 'pendientes' ? 'active' : '' ?>"
                   href="?tab=pendientes">
                    <i class="fa-solid fa-clock me-1"></i> Pendientes
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tab === 'transportistas' ? 'active' : '' ?>"
                   href="?tab=transportistas">
                    <i class="fa-solid fa-truck me-1"></i> Transportistas
                </a>
            </li>
        </ul>

        <!-- TAB: RESUMEN -->
        <?php if ($tab === 'resumen'): ?>
        <div class="row g-4">

            <!-- Gráfico dona: por estado -->
            <div class="col-md-5">
                <div class="chart-box">
                    <div class="chart-title">
                        <i class="fa-solid fa-chart-pie"></i> Pedidos por Estado
                    </div>
                    <canvas id="chartEstado" height="260"></canvas>
                </div>
            </div>

            <!-- Gráfico barras: por mes -->
            <div class="col-md-7">
                <div class="chart-box">
                    <div class="chart-title">
                        <i class="fa-solid fa-chart-bar"></i> Pedidos por Mes (<?= date('Y') ?>)
                    </div>
                    <canvas id="chartMes" height="260"></canvas>
                </div>
            </div>

            <!-- Gráfico barras: por transportista -->
            <div class="col-12">
                <div class="chart-box">
                    <div class="chart-title">
                        <i class="fa-solid fa-truck"></i> Envíos por Transportista
                    </div>
                    <canvas id="chartTransportista" height="120"></canvas>
                </div>
            </div>

        </div>

        <!-- TAB: ENTREGADOS -->
        <?php elseif ($tab === 'entregados'): ?>
        <div class="chart-box">
            <div class="chart-title">
                <i class="fa-solid fa-circle-check"></i>
                Pedidos Entregados
                <span class="badge bg-success ms-2"><?= count($entregados) ?></span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>N° Pedido</th>
                            <th>Cliente</th>
                            <th>Transportista</th>
                            <th>N° Guía</th>
                            <th>F. Despacho</th>
                            <th>F. Entrega</th>
                            <th>Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($entregados)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No hay pedidos entregados aún.
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($entregados as $e): ?>
                        <tr>
                            <td><span style="font-family:monospace;color:#2563eb;font-weight:bold"><?= $e['numero_pedido'] ?></span></td>
                            <td><?= htmlspecialchars($e['cliente']) ?></td>
                            <td><?= htmlspecialchars($e['transportista'] ?? '-') ?></td>
                            <td><span style="font-family:monospace;color:#059669"><?= $e['numero_guia'] ?? '-' ?></span></td>
                            <td><?= $e['fecha_despacho'] ? date('d/m/Y', strtotime($e['fecha_despacho'])) : '-' ?></td>
                            <td><?= $e['fecha_entrega'] ? date('d/m/Y', strtotime($e['fecha_entrega'])) : '-' ?></td>
                            <td>S/ <?= number_format($e['monto'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <?php if (!empty($entregados)): ?>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="6" class="text-end fw-bold">Total:</td>
                            <td class="fw-bold">
                                S/ <?= number_format(array_sum(array_column($entregados, 'monto')), 2) ?>
                            </td>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>

        <!-- TAB: PENDIENTES -->
        <?php elseif ($tab === 'pendientes'): ?>
        <div class="chart-box">
            <div class="chart-title">
                <i class="fa-solid fa-clock"></i>
                Pedidos Pendientes
                <span class="badge bg-warning text-dark ms-2"><?= count($pendientes) ?></span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>N° Pedido</th>
                            <th>Cliente</th>
                            <th>Dirección</th>
                            <th>Estado</th>
                            <th>F. Registro</th>
                            <th>Días</th>
                            <th>Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($pendientes)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No hay pedidos pendientes. ¡Todo al día!
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($pendientes as $p): ?>
                        <?php
                        $dias = $p['dias_transcurridos'];
                        $diasClass = $dias <= 2 ? 'dias-ok' : ($dias <= 5 ? 'dias-alerta' : 'dias-peligro');
                        ?>
                        <tr>
                            <td><span style="font-family:monospace;color:#2563eb;font-weight:bold"><?= $p['numero_pedido'] ?></span></td>
                            <td><?= htmlspecialchars($p['cliente']) ?></td>
                            <td><?= htmlspecialchars($p['direccion_entrega']) ?></td>
                            <td>
                                <span class="badge bg-<?= $colores[$p['estado_actual']] ?? 'secondary' ?>">
                                    <?= $p['estado_actual'] ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($p['fecha_registro'])) ?></td>
                            <td>
                                <span class="dias-badge <?= $diasClass ?>">
                                    <?= $dias ?> día<?= $dias !== 1 ? 's' : '' ?>
                                </span>
                            </td>
                            <td>S/ <?= number_format($p['monto'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB: TRANSPORTISTAS -->
        <?php elseif ($tab === 'transportistas'): ?>
        <div class="chart-box">
            <div class="chart-title">
                <i class="fa-solid fa-truck"></i> Rendimiento por Transportista
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Transportista</th>
                            <th>Total Envíos</th>
                            <th>Entregados</th>
                            <th>No Entregados</th>
                            <th>Efectividad</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($porTransportista)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No hay datos de transportistas aún.
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($porTransportista as $t): ?>
                        <?php
                        $efectividad = $t['total_envios'] > 0
                            ? round($t['entregados'] / $t['total_envios'] * 100)
                            : 0;
                        $colorBarra = $efectividad >= 80 ? 'success' : ($efectividad >= 50 ? 'warning' : 'danger');
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($t['transportista']) ?></strong></td>
                            <td><?= $t['total_envios'] ?></td>
                            <td><span class="badge bg-success"><?= $t['entregados'] ?></span></td>
                            <td><span class="badge bg-danger"><?= $t['no_entregados'] ?></span></td>
                            <td style="min-width:150px">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:8px">
                                        <div class="progress-bar bg-<?= $colorBarra ?>"
                                             style="width:<?= $efectividad ?>%"></div>
                                    </div>
                                    <small class="fw-bold"><?= $efectividad ?>%</small>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

    </main>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if ($tab === 'resumen'): ?>

// ── Gráfico dona: por estado ──────────────────
const ctxEstado = document.getElementById('chartEstado');
new Chart(ctxEstado, {
    type: 'doughnut',
    data: {
        labels: <?= $estadoLabels ?>,
        datasets: [{
            data: <?= $estadoData ?>,
            backgroundColor: [
                '#6b7280','#06b6d4','#3b82f6','#f59e0b',
                '#f59e0b','#22c55e','#ef4444','#1f2937','#ef4444'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 12 } } }
        }
    }
});

// ── Gráfico barras: por mes ───────────────────
const ctxMes = document.getElementById('chartMes');
new Chart(ctxMes, {
    type: 'bar',
    data: {
        labels: <?= $mesLabels ?>,
        datasets: [{
            label: 'Pedidos',
            data: <?= $mesData ?>,
            backgroundColor: 'rgba(37,99,235,0.8)',
            borderColor: '#2563eb',
            borderWidth: 1,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 } }
        }
    }
});

// ── Gráfico barras: por transportista ────────
const ctxTrans = document.getElementById('chartTransportista');
new Chart(ctxTrans, {
    type: 'bar',
    data: {
        labels: <?= $transLabels ?>,
        datasets: [{
            label: 'Total Envíos',
            data: <?= $transData ?>,
            backgroundColor: 'rgba(5,150,105,0.8)',
            borderColor: '#059669',
            borderWidth: 1,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        indexAxis: 'y',
        plugins: { legend: { display: false } },
        scales: {
            x: { beginAtZero: true, ticks: { stepSize: 1 } }
        }
    }
});

<?php endif; ?>
</script>
</body>
</html>