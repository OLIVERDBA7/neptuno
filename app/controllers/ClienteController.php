<?php
// ============================================================
// NEPTUNO - ClienteController.php REFACTORIZADO
// ============================================================

require_once __DIR__ . '/../../bootstrap.php';

// Protege el controlador
Auth::check();

require_once __DIR__ . '/../models/Cliente.php';

$model = new Cliente();

// ── REGISTRAR ──────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
    Security::requireCsrf();

    $ok = $model->registrar(
        Security::clean($_POST['nombre']    ?? ''),
        Security::clean($_POST['documento'] ?? ''),
        Security::clean($_POST['direccion'] ?? ''),
        Security::clean($_POST['telefono']  ?? ''),
        Security::clean($_POST['email']     ?? '')
    );

    Auth::setFlash($ok ? 'success' : 'error',
        $ok ? 'Cliente registrado correctamente.' : 'Error al registrar cliente.');

    header('Location: ' . BASE_URL . '/app/views/clientes/index.php');
    exit();
}

// ── EDITAR ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar'])) {
    Security::requireCsrf();

    if (!Security::isPositiveInt($_POST['id'] ?? '')) {
        Auth::setFlash('error', 'ID inválido.');
        header('Location: ' . BASE_URL . '/app/views/clientes/index.php');
        exit();
    }

    $ok = $model->actualizar(
        (int)$_POST['id'],
        Security::clean($_POST['nombre']    ?? ''),
        Security::clean($_POST['documento'] ?? ''),
        Security::clean($_POST['direccion'] ?? ''),
        Security::clean($_POST['telefono']  ?? ''),
        Security::clean($_POST['email']     ?? '')
    );

    Auth::setFlash($ok ? 'success' : 'error',
        $ok ? 'Cliente actualizado correctamente.' : 'Error al actualizar cliente.');

    header('Location: ' . BASE_URL . '/app/views/clientes/index.php');
    exit();
}

// ── ELIMINAR (ahora POST, no GET) ──────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar'])) {
    Security::requireCsrf();

    if (!Security::isPositiveInt($_POST['id'] ?? '')) {
        Auth::setFlash('error', 'ID inválido.');
        header('Location: ' . BASE_URL . '/app/views/clientes/index.php');
        exit();
    }

    $ok = $model->eliminar((int)$_POST['id']);

    Auth::setFlash($ok ? 'success' : 'error',
        $ok ? 'Cliente eliminado correctamente.' : 'Error al eliminar cliente.');

    header('Location: ' . BASE_URL . '/app/views/clientes/index.php');
    exit();
}

// Si llegan sin acción válida
header('Location: ' . BASE_URL . '/app/views/clientes/index.php');
exit();