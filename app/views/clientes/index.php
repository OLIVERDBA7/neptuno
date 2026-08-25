<?php
require_once '../../../bootstrap.php';
Auth::check();
require_once "../../models/Cliente.php";

$model = new Cliente();
$filtro_nombre    = trim($_GET['nombre']    ?? '');
$filtro_documento = trim($_GET['documento'] ?? '');
$filtro_estado    = $_GET['estado'] ?? '';
$hayFiltro = $filtro_nombre || $filtro_documento || $filtro_estado !== '';
$clientes = $hayFiltro
    ? $model->buscar($filtro_nombre, $filtro_documento, $filtro_estado)
    : $model->listar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes - Neptuno</title>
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

        /* ── Selector DNI/RUC ── */
        .doc-selector {
            display: flex; gap: 12px; margin-bottom: 10px;
        }
        .doc-option {
            display: flex; align-items: center; gap: 8px;
            padding: 8px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 30px; cursor: pointer;
            transition: .2s; font-size: 14px; font-weight: 600;
            color: #64748b; user-select: none;
        }
        .doc-option:hover { border-color: #2563eb; color: #2563eb; }
        .doc-option input[type="radio"] { display: none; }
        .doc-option.selected {
            border-color: #2563eb; background: #eff6ff; color: #2563eb;
        }
        .doc-option .dot {
            width: 16px; height: 16px; border-radius: 50%;
            border: 2px solid currentColor;
            display: flex; align-items: center; justify-content: center;
        }
        .doc-option.selected .dot::after {
            content: ''; width: 8px; height: 8px;
            border-radius: 50%; background: #2563eb; display: block;
        }
        .doc-maxlen { font-size: 11px; color: #94a3b8; margin-top: 4px; }
    </style>
</head>
<body>
<div class="wrapper">
    <?php require_once "../layouts/sidebar.php"; ?>
    <main class="content">

        <div class="topbar">
            <div><h3>Clientes</h3><small>Gestión de clientes del sistema</small></div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCliente">
                <i class="fa-solid fa-plus"></i> Nuevo Cliente
            </button>
        </div>

        <?php if (isset($_GET['registro'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fa-solid fa-circle-check me-2"></i> Cliente registrado correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['eliminado'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fa-solid fa-trash me-2"></i> Cliente eliminado correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['actualizado'])): ?>
            <div class="alert alert-info alert-dismissible fade show">
                <i class="fa-solid fa-pen me-2"></i> Cliente actualizado correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- FILTROS -->
        <div class="filtros-box">
            <div class="filtros-title"><i class="fa-solid fa-filter"></i> Filtros de Búsqueda</div>
            <form method="GET" action="">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control form-control-sm"
                            placeholder="Buscar por nombre..." value="<?= htmlspecialchars($filtro_nombre) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Documento (DNI/RUC)</label>
                        <input type="text" name="documento" class="form-control form-control-sm"
                            placeholder="Buscar por documento..." value="<?= htmlspecialchars($filtro_documento) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select form-select-sm">
                            <option value="">-- Todos --</option>
                            <option value="1" <?= $filtro_estado === '1' ? 'selected' : '' ?>>Activo</option>
                            <option value="0" <?= $filtro_estado === '0' ? 'selected' : '' ?>>Inactivo</option>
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

        <div class="resultado-info">
            <?php if ($hayFiltro): ?>
                <i class="fa-solid fa-circle-info me-1"></i>
                Se encontraron <strong><?= count($clientes) ?></strong> cliente(s) con los filtros aplicados.
            <?php else: ?>
                <i class="fa-solid fa-list me-1"></i>
                Mostrando <strong><?= count($clientes) ?></strong> cliente(s) en total.
            <?php endif; ?>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th><th>Nombre</th><th>Tipo Doc.</th><th>Documento</th>
                            <th>Dirección</th><th>Teléfono</th><th>Email</th><th>Estado</th><th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($clientes)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <?php if ($hayFiltro): ?>
                                    <i class="fa-solid fa-magnifying-glass fa-2x mb-2"></i><br>No se encontraron clientes con esos filtros.
                                <?php else: ?>
                                    <i class="fa-solid fa-users fa-2x mb-2"></i><br>No hay clientes registrados aún.
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($clientes as $cliente): ?>
                        <tr>
                            <td><?= $cliente['id'] ?></td>
                            <td><strong><?= htmlspecialchars($cliente['nombre']) ?></strong></td>
                            <td>
                                <span class="badge bg-<?= strlen($cliente['documento']) <= 8 ? 'primary' : 'success' ?>">
                                    <?= strlen($cliente['documento']) <= 8 ? 'DNI' : 'RUC' ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($cliente['documento']) ?></td>
                            <td><?= htmlspecialchars($cliente['direccion']) ?></td>
                            <td><?= htmlspecialchars($cliente['telefono']) ?></td>
                            <td><?= htmlspecialchars($cliente['email']) ?></td>
                            <td>
                                <?php if ($cliente['estado'] == 1): ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#editarCliente<?= $cliente['id'] ?>">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <form action="../../controllers/ClienteController.php" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar cliente?')">
                                   <?= Security::csrfField() ?>
                                   <input type="hidden" name="id" value="<?= (int)$cliente['id'] ?>">
                                   <button type="submit" name="eliminar" class="btn btn-danger btn-sm" title="Eliminar">
                                       <i class="fa-solid fa-trash"></i>
                                   </button>
                                </form>
                            </td>
                        </tr>

                        <!-- MODAL EDITAR -->
                        <div class="modal fade" id="editarCliente<?= $cliente['id'] ?>">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="../../controllers/ClienteController.php" method="POST">
                                        <?= Security::csrfField() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title"><i class="fa-solid fa-pen me-2"></i>Editar Cliente</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?= $cliente['id'] ?>">
                                            <label class="form-label">Nombre</label>
                                            <input type="text" name="nombre" class="form-control mb-2" value="<?= htmlspecialchars($cliente['nombre']) ?>" required>
                                            <label class="form-label">Documento</label>
                                            <input type="text" name="documento" class="form-control mb-2" value="<?= htmlspecialchars($cliente['documento']) ?>" required>
                                            <label class="form-label">Dirección</label>
                                            <input type="text" name="direccion" class="form-control mb-2" value="<?= htmlspecialchars($cliente['direccion']) ?>" required>
                                            <label class="form-label">Teléfono</label>
                                            <input type="text" name="telefono" class="form-control mb-2" value="<?= htmlspecialchars($cliente['telefono']) ?>">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($cliente['email']) ?>">
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" name="editar" class="btn btn-warning">
                                                <i class="fa-solid fa-floppy-disk me-1"></i> Actualizar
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

<!-- MODAL REGISTRAR CON DNI/RUC -->
<div class="modal fade" id="modalCliente">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="../../controllers/ClienteController.php" method="POST" id="formCliente">
                <?= Security::csrfField() ?>
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa-solid fa-user-plus me-2"></i>Registrar Cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Nombre completo o razón social</label>
                    <input type="text" name="nombre" class="form-control mb-3" placeholder="Nombre o razón social" required>

                    <!-- SELECTOR DNI/RUC -->
                    <label class="form-label">Tipo de documento</label>
                    <div class="doc-selector mb-2">
                        <label class="doc-option selected" id="optDNI">
                            <input type="radio" name="tipo_doc" value="DNI" checked>
                            <span class="dot"></span> DNI
                        </label>
                        <label class="doc-option" id="optRUC">
                            <input type="radio" name="tipo_doc" value="RUC">
                            <span class="dot"></span> RUC
                        </label>
                    </div>
                    <input type="text" name="documento" id="inputDocumento"
                        class="form-control mb-1"
                        placeholder="Ingresa tu DNI (8 dígitos)"
                        maxlength="8" inputmode="numeric"
                        pattern="[0-9]*" required>
                    <div class="doc-maxlen" id="docHint">DNI: 8 dígitos numéricos</div>

                    <label class="form-label mt-2">Dirección</label>
                    <input type="text" name="direccion" class="form-control mb-3" placeholder="Dirección" required>

                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control mb-3"
                        placeholder="Teléfono" inputmode="numeric" pattern="[0-9]*">

                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Correo electrónico">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="registrar" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ── Selector DNI/RUC ──────────────────────────────
const optDNI      = document.getElementById('optDNI');
const optRUC      = document.getElementById('optRUC');
const inputDoc    = document.getElementById('inputDocumento');
const docHint     = document.getElementById('docHint');

optDNI.addEventListener('click', () => {
    optDNI.classList.add('selected');
    optRUC.classList.remove('selected');
    inputDoc.maxLength = 8;
    inputDoc.placeholder = 'Ingresa tu DNI (8 dígitos)';
    docHint.textContent = 'DNI: 8 dígitos numéricos';
    inputDoc.value = '';
});

optRUC.addEventListener('click', () => {
    optRUC.classList.add('selected');
    optDNI.classList.remove('selected');
    inputDoc.maxLength = 11;
    inputDoc.placeholder = 'Ingresa tu RUC (11 dígitos)';
    docHint.textContent = 'RUC: 11 dígitos numéricos';
    inputDoc.value = '';
});

// Solo números en documento y teléfono
document.querySelectorAll('[inputmode="numeric"]').forEach(input => {
    input.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
    input.addEventListener('keypress', function(e) {
        if (!/[0-9]/.test(e.key)) e.preventDefault();
    });
});

// Validar longitud antes de enviar
document.getElementById('formCliente').addEventListener('submit', function(e) {
    const doc = inputDoc.value;
    const esDNI = optDNI.classList.contains('selected');
    if (esDNI && doc.length !== 8) {
        e.preventDefault();
        alert('El DNI debe tener exactamente 8 dígitos.');
        return;
    }
    if (!esDNI && doc.length !== 11) {
        e.preventDefault();
        alert('El RUC debe tener exactamente 11 dígitos.');
        return;
    }
});
</script>
</body>
</html>