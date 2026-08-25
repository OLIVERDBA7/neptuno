<?php
require_once '../../../bootstrap.php';
Auth::check();
require_once "../../models/Evidencia.php";
require_once "../../models/Pedido.php";

$modelEvidencia = new Evidencia();
$modelPedido    = new Pedido();
$todosPedidos   = $modelPedido->listar();
$pedidosEv      = array_filter($todosPedidos, fn($p) =>
    in_array($p['estado_actual'], ['En tránsito','En reparto','Entregado','Despachado'])
);

// Filtros
$filtro_pedido = trim($_GET['pedido']    ?? '');
$filtro_tipo   = trim($_GET['tipo']      ?? '');
$filtro_ini    = trim($_GET['fecha_ini'] ?? '');
$filtro_fin    = trim($_GET['fecha_fin'] ?? '');
$hayFiltro = $filtro_pedido || $filtro_tipo || $filtro_ini || $filtro_fin;

$db = Database::getInstance()->conectar();

$sql = "SELECT ev.*, p.numero_pedido, c.nombre AS cliente_nombre
        FROM evidencia_entrega ev
        INNER JOIN pedidos p ON ev.pedido_id = p.id
        INNER JOIN clientes c ON p.cliente_id = c.id
        WHERE 1=1";
$params = [];
if ($filtro_pedido) { $sql .= " AND p.numero_pedido LIKE ?"; $params[] = '%'.$filtro_pedido.'%'; }
if ($filtro_tipo)   { $sql .= " AND ev.tipo_archivo = ?";    $params[] = $filtro_tipo; }
if ($filtro_ini)    { $sql .= " AND DATE(ev.fecha_registro) >= ?"; $params[] = $filtro_ini; }
if ($filtro_fin)    { $sql .= " AND DATE(ev.fecha_registro) <= ?"; $params[] = $filtro_fin; }
$sql .= " ORDER BY ev.fecha_registro DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$evidencias = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Evidencias - Neptuno</title>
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
        .filtros-title { font-size:14px; font-weight:700; color:#1e293b; margin-bottom:15px; display:flex; align-items:center; gap:8px; }
        .filtros-title i { color:#2563eb; }
        .form-label { font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:.5px; color:#64748b; margin-bottom:6px; }
        .resultado-info { font-size:13px; color:#64748b; margin-bottom:12px; }
        .resultado-info strong { color:#1e293b; }
        .upload-box { background:white; border-radius:12px; padding:24px; margin-bottom:24px; box-shadow:0 2px 10px rgba(0,0,0,.06); border:1px solid #e2e8f0; }
        .upload-title { font-size:15px; font-weight:700; color:#1e293b; margin-bottom:16px; display:flex; align-items:center; gap:8px; }
        .upload-title i { color:#2563eb; }
        .drop-zone { border:2px dashed #cbd5e1; border-radius:10px; padding:24px; text-align:center; cursor:pointer; transition:.3s; background:#f8fafc; }
        .drop-zone:hover { border-color:#2563eb; background:#eff6ff; }
        .drop-zone i { font-size:32px; color:#94a3b8; margin-bottom:8px; display:block; }
        .drop-zone p { color:#64748b; margin:0; font-size:13px; }
        .ev-card { background:white; border-radius:12px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,.07); transition:.3s; height:100%; }
        .ev-card:hover { transform:translateY(-3px); box-shadow:0 8px 20px rgba(0,0,0,.12); }
        .ev-img { width:100%; height:160px; object-fit:cover; }
        .ev-pdf { width:100%; height:160px; background:linear-gradient(135deg,#fee2e2,#fecaca); display:flex; flex-direction:column; align-items:center; justify-content:center; color:#dc2626; }
        .ev-pdf i { font-size:40px; margin-bottom:6px; }
        .ev-body { padding:12px; }
        .ev-body .numero { font-family:monospace; font-weight:bold; color:#2563eb; font-size:12px; }
        .ev-body .cliente { font-size:12px; color:#64748b; }
        .ev-body .fecha { font-size:11px; color:#94a3b8; margin-top:4px; }
        .ev-actions { padding:8px 12px; border-top:1px solid #f1f5f9; display:flex; gap:6px; }
    </style>
</head>
<body>
<div class="wrapper">
    <?php require_once "../layouts/sidebar.php"; ?>
    <main class="content">

        <div class="topbar">
            <div><h3>Evidencias de Entrega</h3><small>Gestión de fotos y documentos</small></div>
        </div>

        <?php if (isset($_GET['subido'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fa-solid fa-circle-check me-2"></i> Evidencia subida correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['eliminado'])): ?>
            <div class="alert alert-warning alert-dismissible fade show">
                <i class="fa-solid fa-trash me-2"></i> Evidencia eliminada.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                <?= htmlspecialchars($_GET['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- SUBIR EVIDENCIA -->
        <div class="upload-box">
            <div class="upload-title"><i class="fa-solid fa-cloud-arrow-up"></i> Subir Evidencia</div>
            <form action="../../controllers/EvidenciaController.php" method="POST" enctype="multipart/form-data" id="formEv">
                <?= Security::csrfField() ?>
                <div class="row g-3 mb-3">
                    <div class="col-md-5">
                        <label class="form-label">Pedido</label>
                        <select name="pedido_id" class="form-select" required>
                            <option value="">-- Seleccionar pedido --</option>
                            <?php foreach ($pedidosEv as $p): ?>
                                <option value="<?= $p['id'] ?>">
                                    <?= $p['numero_pedido'] ?> - <?= htmlspecialchars($p['cliente_nombre']) ?>
                                    (<?= $p['estado_actual'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label">Archivo (JPG, PNG, PDF · máx. 5MB)</label>
                        <div class="drop-zone" id="dropZone">
                            <i class="fa-solid fa-image"></i>
                            <p>Arrastra o haz clic para seleccionar</p>
                            <small style="color:#94a3b8">JPG, PNG, PDF · máx. 5MB</small>
                            <input type="file" name="archivo" id="archivoInput"
                                   accept=".jpg,.jpeg,.png,.pdf" style="display:none" required>
                        </div>
                        <div id="previewBox" class="mt-2" style="display:none">
                            <div class="d-flex align-items-center gap-2 p-2 bg-light rounded">
                                <i class="fa-solid fa-file text-primary"></i>
                                <span id="fileName" class="small"></span>
                                <button type="button" class="btn btn-sm btn-outline-danger ms-auto"
                                        onclick="limpiarArchivo()">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" name="subir" class="btn btn-primary">
                    <i class="fa-solid fa-cloud-arrow-up me-1"></i> Subir Evidencia
                </button>
            </form>
        </div>

        <!-- FILTROS -->
        <div class="filtros-box">
            <div class="filtros-title"><i class="fa-solid fa-filter"></i> Filtros de Búsqueda</div>
            <form method="GET" action="">
                <div class="row g-3">
                    <div class="col-md-3">  
                        <label class="form-label">N° Pedido</label>
                        <input type="text" name="pedido" class="form-control form-control-sm"
                               placeholder="PED-20260622-0001"
                               value="<?= htmlspecialchars($filtro_pedido) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tipo de archivo</label>
                        <select name="tipo" class="form-select form-select-sm">
                            <option value="">-- Todos --</option>
                            <option value="jpg"  <?= $filtro_tipo==='jpg'  ? 'selected':'' ?>>JPG</option>
                            <option value="jpeg" <?= $filtro_tipo==='jpeg' ? 'selected':'' ?>>JPEG</option>
                            <option value="png"  <?= $filtro_tipo==='png'  ? 'selected':'' ?>>PNG</option>
                            <option value="pdf"  <?= $filtro_tipo==='pdf'  ? 'selected':'' ?>>PDF</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Fecha desde</label>
                        <input type="date" name="fecha_ini" class="form-control form-control-sm"
                               value="<?= htmlspecialchars($filtro_ini) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Fecha hasta</label>
                        <input type="date" name="fecha_fin" class="form-control form-control-sm"
                               value="<?= htmlspecialchars($filtro_fin) ?>">
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Buscar
                    </button>
                    <?php if ($hayFiltro): ?>
                    <a href="index.php" class="btn btn-outline-secondary btn-sm">
                        <i class="fa-solid fa-xmark me-1"></i> Limpiar
                    </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="resultado-info">
            <i class="fa-solid fa-images me-1"></i>
            <?= $hayFiltro ? 'Se encontraron' : 'Mostrando' ?>
            <strong><?= count($evidencias) ?></strong>
            evidencia(s)<?= $hayFiltro ? ' con los filtros aplicados.' : ' en total.' ?>
        </div>

        <!-- GALERÍA -->
        <?php if (empty($evidencias)): ?>
            <div class="text-center text-muted py-5">
                <i class="fa-solid fa-image fa-3x mb-3"></i>
                <p><?= $hayFiltro ? 'No se encontraron evidencias con esos filtros.' : 'No hay evidencias registradas aún.' ?></p>
            </div>
        <?php else: ?>
        <div class="row g-3">
            <?php foreach ($evidencias as $ev): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="ev-card">
                    <?php if (in_array($ev['tipo_archivo'], ['jpg','jpeg','png'])): ?>
                        <img src="<?= BASE_URL.'/'.$ev['ruta_archivo'] ?>" class="ev-img" alt="Evidencia"
                             onerror="this.src='https://placehold.co/300x160?text=Sin+imagen'">
                    <?php else: ?>
                        <div class="ev-pdf">
                            <i class="fa-solid fa-file-pdf"></i>
                            <span class="fw-bold">PDF</span>
                        </div>
                    <?php endif; ?>
                    <div class="ev-body">
                        <div class="numero"><?= $ev['numero_pedido'] ?></div>
                        <div class="cliente">
                            <i class="fa-solid fa-user me-1"></i>
                            <?= htmlspecialchars($ev['cliente_nombre']) ?>
                        </div>
                        <div class="fecha">
                            <i class="fa-solid fa-calendar me-1"></i>
                            <?= date('d/m/Y H:i', strtotime($ev['fecha_registro'])) ?>
                        </div>
                    </div>
                    <div class="ev-actions">
                        <a href="<?= BASE_URL.'/'.$ev['ruta_archivo'] ?>" target="_blank"
                           class="btn btn-sm btn-outline-primary flex-grow-1">
                            <i class="fa-solid fa-eye me-1"></i> Ver
                        </a>
                        <a href="<?= BASE_URL.'/'.$ev['ruta_archivo'] ?>" download
                           class="btn btn-sm btn-outline-success">
                            <i class="fa-solid fa-download"></i>
                        </a>
                        <form action="../../controllers/EvidenciaController.php" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar evidencia?')">
                            <?= Security::csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int)$ev['id'] ?>">
                            <button type="submit" name="eliminar" class="btn btn-sm btn-outline-danger">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const dropZone     = document.getElementById('dropZone');
const archivoInput = document.getElementById('archivoInput');
const previewBox   = document.getElementById('previewBox');
const fileName     = document.getElementById('fileName');

dropZone.addEventListener('click', () => archivoInput.click());
archivoInput.addEventListener('change', () => {
    if (archivoInput.files.length) mostrarPreview(archivoInput.files[0]);
});
dropZone.addEventListener('dragover', e => {
    e.preventDefault(); dropZone.style.borderColor = '#2563eb';
});
dropZone.addEventListener('dragleave', () => dropZone.style.borderColor = '');
dropZone.addEventListener('drop', e => {
    e.preventDefault(); dropZone.style.borderColor = '';
    const f = e.dataTransfer.files[0];
    if (f) {
        const dt = new DataTransfer();
        dt.items.add(f);
        archivoInput.files = dt.files;
        mostrarPreview(f);
    }
});
function mostrarPreview(f) {
    fileName.textContent = f.name + ' (' + (f.size / 1024).toFixed(1) + ' KB)';
    previewBox.style.display = 'block';
}
function limpiarArchivo() {
    archivoInput.value = '';
    previewBox.style.display = 'none';
}
</script>
</body>
</html>