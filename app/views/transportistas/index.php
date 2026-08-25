<?php
require_once '../../../bootstrap.php';
Auth::check();
require_once "../../models/Transportista.php";

$model = new Transportista();

// ── Filtros ──────────────────────────────────
$filtro_empresa  = trim($_GET['empresa']  ?? '');
$filtro_contacto = trim($_GET['contacto'] ?? '');
$filtro_estado   = $_GET['estado'] ?? '';

$hayFiltro = $filtro_empresa || $filtro_contacto || $filtro_estado !== '';

$transportistas = $hayFiltro
    ? $model->buscar($filtro_empresa, $filtro_contacto, $filtro_estado)
    : $model->listar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Transportistas - Neptuno</title>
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
                <h3>Transportistas</h3>
                <small>Gestión de empresas transportistas</small>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTransportista">
                <i class="fa-solid fa-plus"></i> Nuevo Transportista
            </button>
        </div>

        <!-- ALERTAS -->
        <?php if (isset($_GET['registro'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fa-solid fa-circle-check me-2"></i> Transportista registrado correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['eliminado'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fa-solid fa-trash me-2"></i> Transportista eliminado correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['actualizado'])): ?>
            <div class="alert alert-info alert-dismissible fade show">
                <i class="fa-solid fa-pen me-2"></i> Transportista actualizado correctamente.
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

                    <div class="col-md-4">
                        <label class="form-label">Empresa</label>
                        <input type="text" name="empresa"
                            class="form-control form-control-sm"
                            placeholder="Buscar por empresa..."
                            value="<?= htmlspecialchars($filtro_empresa) ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Contacto</label>
                        <input type="text" name="contacto"
                            class="form-control form-control-sm"
                            placeholder="Buscar por contacto..."
                            value="<?= htmlspecialchars($filtro_contacto) ?>">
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

        <!-- RESULTADO -->
        <div class="resultado-info">
            <?php if ($hayFiltro): ?>
                <i class="fa-solid fa-circle-info me-1"></i>
                Se encontraron <strong><?= count($transportistas) ?></strong> transportista(s) con los filtros aplicados.
            <?php else: ?>
                <i class="fa-solid fa-list me-1"></i>
                Mostrando <strong><?= count($transportistas) ?></strong> transportista(s) en total.
            <?php endif; ?>
        </div>

        <!-- TABLA -->
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Empresa</th>
                            <th>Contacto</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($transportistas)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <?php if ($hayFiltro): ?>
                                    <i class="fa-solid fa-magnifying-glass fa-2x mb-2"></i><br>
                                    No se encontraron transportistas con esos filtros.
                                <?php else: ?>
                                    <i class="fa-solid fa-truck fa-2x mb-2"></i><br>
                                    No hay transportistas registrados aún.
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($transportistas as $t): ?>
                        <tr>
                            <td><?= $t['id'] ?></td>
                            <td><strong><?= htmlspecialchars($t['nombre_empresa']) ?></strong></td>
                            <td><?= htmlspecialchars($t['contacto']) ?></td>
                            <td><?= htmlspecialchars($t['telefono']) ?></td>
                            <td><?= htmlspecialchars($t['email']) ?></td>
                            <td>
                                <?php if ($t['estado'] == 1): ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editarTransportista<?= $t['id'] ?>"
                                    title="Editar">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <form action="../../controllers/TransportistaController.php" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar transportista?')">
                                   <?= Security::csrfField() ?>
                                   <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                                   <button type="submit" name="eliminar" class="btn btn-danger btn-sm" title="Eliminar">
                                       <i class="fa-solid fa-trash"></i>
                                   </button>
                                </form>
                            </td>
                        </tr>

                        <!-- MODAL EDITAR -->
                        <div class="modal fade" id="editarTransportista<?= $t['id'] ?>">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="../../controllers/TransportistaController.php" method="POST">
                                        <?= Security::csrfField() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title">
                                                <i class="fa-solid fa-pen me-2"></i> Editar Transportista
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                            <label class="form-label">Empresa</label>
                                            <input type="text" name="empresa" class="form-control mb-2"
                                                value="<?= htmlspecialchars($t['nombre_empresa']) ?>" required>
                                            <label class="form-label">Contacto</label>
                                            <input type="text" name="contacto" class="form-control mb-2"
                                                value="<?= htmlspecialchars($t['contacto']) ?>" required>
                                            <label class="form-label">Teléfono</label>
                                            <input type="text" name="telefono" class="form-control mb-2"
                                                value="<?= htmlspecialchars($t['telefono']) ?>">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control"
                                                value="<?= htmlspecialchars($t['email']) ?>">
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

<!-- MODAL REGISTRAR -->
<div class="modal fade" id="modalTransportista">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="../../controllers/TransportistaController.php" method="POST">
                <?= Security::csrfField() ?>
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa-solid fa-truck me-2"></i> Registrar Transportista
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Empresa</label>
                    <input type="text" name="empresa" class="form-control mb-2"
                        placeholder="Nombre de empresa" required>
                    <label class="form-label">Contacto</label>
                    <input type="text" name="contacto" class="form-control mb-2"
                        placeholder="Persona de contacto" required>
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control mb-2"
                        placeholder="Teléfono">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                        placeholder="Correo electrónico">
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
</body>
</html>