<?php

require_once __DIR__ . '/../../bootstrap.php';
require_once __DIR__ . '/../models/Transportista.php';

Auth::check();

$model = new Transportista();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
    Security::requireCsrf();

    $model->registrar(
        Security::clean($_POST['empresa'] ?? ''),
        Security::clean($_POST['contacto'] ?? ''),
        Security::clean($_POST['telefono'] ?? ''),
        Security::clean($_POST['email'] ?? '')
    );

    App::redirect('/app/views/transportistas/index.php', ['registro' => 1]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar'])) {
    Security::requireCsrf();

    $id = (int)($_POST['id'] ?? 0);
    $model->actualizar(
        $id,
        Security::clean($_POST['empresa'] ?? ''),
        Security::clean($_POST['contacto'] ?? ''),
        Security::clean($_POST['telefono'] ?? ''),
        Security::clean($_POST['email'] ?? '')
    );

    App::redirect('/app/views/transportistas/index.php', ['actualizado' => 1]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar'])) {
    Security::requireCsrf();

    $id = $_POST['id'] ?? 0;
    if (!Security::isPositiveInt($id)) {
        App::redirect('/app/views/transportistas/index.php', ['error' => 1]);
    }

    $ok = $model->eliminar((int)$id);
    App::redirect('/app/views/transportistas/index.php', $ok ? ['eliminado' => 1] : ['error' => 1]);
}

App::redirect('/app/views/transportistas/index.php');