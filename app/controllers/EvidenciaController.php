<?php

require_once __DIR__ . '/../../bootstrap.php';
require_once __DIR__ . '/../models/Evidencia.php';

Auth::check();

$model = new Evidencia();
$usuario_id = Auth::id() ?: 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subir']) && isset($_FILES['archivo'])) {
    Security::requireCsrf();

    $pedido_id = (int)($_POST['pedido_id'] ?? 0);
    $resultado = $model->subir($pedido_id, $_FILES['archivo']);

    if ($resultado['ok']) {
        App::redirect('/app/views/evidencias/index.php', ['subido' => 1]);
    }

    App::redirect('/app/views/evidencias/index.php', ['error' => urlencode($resultado['msg'] ?? 'Error al subir evidencia')]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar'])) {
    Security::requireCsrf();

    $id = $_POST['id'] ?? 0;
    if (!Security::isPositiveInt($id)) {
        App::redirect('/app/views/evidencias/index.php', ['error' => 'ID inválido']);
    }

    $ok = $model->eliminar((int)$id);
    App::redirect('/app/views/evidencias/index.php', $ok ? ['eliminado' => 1] : ['error' => 1]);
}

App::redirect('/app/views/evidencias/index.php');