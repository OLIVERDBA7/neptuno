<?php
require_once '../../../bootstrap.php';
Auth::check();
// ✅ RUTA CORREGIDA: 3 niveles desde app/views/soporte/
require_once "../../../config/database.php";

$db = Database::getInstance()->conectar();

// Responder mensaje
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['responder'])) {
    $sql = "UPDATE soporte_mensajes
            SET estado = 'Resuelto', respuesta = ?, fecha_respuesta = NOW()
            WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$_POST['respuesta'], $_POST['mensaje_id']]);
    header("Location: admin.php?respondido=1");
    exit();
}

// Filtros
$filtro_tipo   = trim($_GET['tipo']   ?? '');
$filtro_estado = trim($_GET['estado'] ?? '');
$hayFiltro = $filtro_tipo || $filtro_estado;

$sql = "SELECT * FROM soporte_mensajes WHERE 1=1";
$params = [];
if ($filtro_tipo)   { $sql .= " AND tipo = ?";   $params[] = $filtro_tipo; }
if ($filtro_estado) { $sql .= " AND estado = ?"; $params[] = $filtro_estado; }
$sql .= " ORDER BY fecha_registro DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$mensajes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$coloresTipo = ['Consulta'=>'info','Reclamo'=>'danger','Sugerencia'=>'warning','Otro'=>'secondary'];
$coloresEst  = ['Pendiente'=>'warning','Revisado'=>'primary','Resuelto'=>'success'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Soporte Admin - Neptuno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../../../public/assets/css/dashboard.css">
    <style>
        .sidebar ul li.active a { background:#1e293b; color:#00c6ff; }
        .sidebar-user {
            position:absolute; bottom:20px; left:20px; right:20px;
            display:flex; align-items:center; gap:10px;
            background:#1e293b; padding:12px; border-radius:10px;
            color:white; font-size:13px;
        }
        .sidebar-user i { font-size:28px; color:#00c6ff; }
        .sidebar-user strong { display:block; }
        .sidebar { position:relative; }
        .filtros-box {
            background:white; border-radius:12px; padding:20px;
            margin-bottom:20px; box-shadow:0 2px 10px rgba(0,0,0,.06);
            border:1px solid #e2e8f0;
        }
        .filtros-title {
            font-size:14px; font-weight:700; color:#1e293b;
            margin-bottom:15px; display:flex; align-items:center; gap:8px;
        }
        .filtros-title i { color:#2563eb; }
        .form-label {
            font-size:12px; font-weight:600; text-transform:uppercase;
            letter-spacing:.5px; color:#64748b; margin-bottom:6px;
        }
        .msg-texto { font-size:13px; color:#475569; max-width:280px;
            white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    </style>
</head>
<body>
<div class="wrapper">
    <?php require_once "../layouts/sidebar.php"; ?>
    <main class="content">

        <div class="topbar">
            <div><h3>Soporte</h3><small>Mensajes y solicitudes de usuarios</small></div>
            <a href="index.php" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Ver portal público
            </a>
        </div>

        <?php if (isset($_GET['respondido'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fa-solid fa-circle-check me-2"></i> Mensaje respondido correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- FILTROS -->
        <div class="filtros-box">
            <div class="filtros-title"><i class="fa-solid fa-filter"></i> Filtros</div>
            <form method="GET" action="">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select form-select-sm">
                            <option value="">-- Todos --</option>
                            <option value="Consulta"   <?= $filtro_tipo==='Consulta'   ? 'selected':'' ?>>Consulta</option>
                            <option value="Reclamo"    <?= $filtro_tipo==='Reclamo'    ? 'selected':'' ?>>Reclamo</option>
                            <option value="Sugerencia" <?= $filtro_tipo==='Sugerencia' ? 'selected':'' ?>>Sugerencia</option>
                            <option value="Otro"       <?= $filtro_tipo==='Otro'       ? 'selected':'' ?>>Otro</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select form-select-sm">
                            <option value="">-- Todos --</option>
                            <option value="Pendiente" <?= $filtro_estado==='Pendiente' ? 'selected':'' ?>>Pendiente</option>
                            <option value="Revisado"  <?= $filtro_estado==='Revisado'  ? 'selected':'' ?>>Revisado</option>
                            <option value="Resuelto"  <?= $filtro_estado==='Resuelto'  ? 'selected':'' ?>>Resuelto</option>
                        </select>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Filtrar
                    </button>
                    <?php if ($hayFiltro): ?>
                    <a href="admin.php" class="btn btn-outline-secondary btn-sm">
                        <i class="fa-solid fa-xmark me-1"></i> Limpiar
                    </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- TABLA -->
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th><th>Nombre</th><th>Email</th><th>N° Pedido</th>
                            <th>Tipo</th><th>Mensaje</th><th>Estado</th><th>Fecha</th><th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($mensajes)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="fa-solid fa-inbox fa-2x mb-2"></i><br>No hay mensajes aún.
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($mensajes as $m): ?>
                        <tr>
                            <td><?= $m['id'] ?></td>
                            <td><strong><?= htmlspecialchars($m['nombre']) ?></strong></td>
                            <td><?= htmlspecialchars($m['email']) ?></td>
                            <td>
                                <?php if ($m['numero_pedido']): ?>
                                    <span style="font-family:monospace;color:#2563eb"><?= $m['numero_pedido'] ?></span>
                                <?php else: ?>-<?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?= $coloresTipo[$m['tipo']] ?? 'secondary' ?>">
                                    <?= $m['tipo'] ?>
                                </span>
                            </td>
                            <td>
                                <div class="msg-texto"><?= htmlspecialchars($m['mensaje']) ?></div>
                            </td>
                            <td>
                                <span class="badge bg-<?= $coloresEst[$m['estado']] ?? 'secondary' ?>">
                                    <?= $m['estado'] ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($m['fecha_registro'])) ?></td>
                            <td>
                                <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#verMsg<?= $m['id'] ?>" title="Ver y responder">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- MODAL VER Y RESPONDER -->
                        <div class="modal fade" id="verMsg<?= $m['id'] ?>">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">
                                            <span class="badge bg-<?= $coloresTipo[$m['tipo']] ?? 'secondary' ?> me-2">
                                                <?= $m['tipo'] ?>
                                            </span>
                                            Mensaje de <?= htmlspecialchars($m['nombre']) ?>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row g-3 mb-3">
                                            <div class="col-md-6">
                                                <strong>Email:</strong> <?= htmlspecialchars($m['email']) ?>
                                            </div>
                                            <div class="col-md-6">
                                                <strong>N° Pedido:</strong>
                                                <?= $m['numero_pedido'] ?? 'No indicado' ?>
                                            </div>
                                        </div>
                                        <div class="bg-light rounded p-3 mb-3">
                                            <strong>Mensaje:</strong><br>
                                            <p class="mb-0 mt-2"><?= nl2br(htmlspecialchars($m['mensaje'])) ?></p>
                                        </div>
                                        <?php if ($m['respuesta']): ?>
                                        <div class="bg-success bg-opacity-10 border border-success rounded p-3 mb-3">
                                            <strong class="text-success">Respuesta enviada:</strong><br>
                                            <p class="mb-0 mt-2"><?= nl2br(htmlspecialchars($m['respuesta'])) ?></p>
                                            <small class="text-muted">
                                                <?= date('d/m/Y H:i', strtotime($m['fecha_respuesta'])) ?>
                                            </small>
                                        </div>
                                        <?php endif; ?>
                                        <?php if ($m['estado'] !== 'Resuelto'): ?>
                                        <form action="" method="POST">
                                            <input type="hidden" name="mensaje_id" value="<?= $m['id'] ?>">
                                            <label class="form-label fw-bold">Responder al usuario</label>
                                            <textarea name="respuesta" class="form-control mb-2" rows="3"
                                                placeholder="Escribe tu respuesta..." required></textarea>
                                            <button type="submit" name="responder" class="btn btn-success btn-sm">
                                                <i class="fa-solid fa-paper-plane me-1"></i> Enviar respuesta
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    </div>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>