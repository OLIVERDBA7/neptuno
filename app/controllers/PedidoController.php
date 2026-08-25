<?php

require_once __DIR__ . '/../../bootstrap.php';
require_once __DIR__ . '/../models/Pedido.php';

Auth::check();

$model = new Pedido();
$usuario_id = Auth::id() ?: 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
    Security::requireCsrf();

    $cliente_id = (int)($_POST['cliente_id'] ?? 0);
    $direccion = Security::clean($_POST['direccion_entrega'] ?? '');
    $monto = (float)($_POST['monto'] ?? 0);
    $observaciones = Security::clean($_POST['observaciones'] ?? '');

    $numero = $model->generarNumero();
    $ok = $model->registrar(
        $numero,
        $cliente_id,
        $direccion,
        $monto,
        $observaciones,
        $usuario_id
    );

    App::redirect('/app/views/pedidos/index.php', $ok ? ['registro' => 1] : ['error_registro' => 1]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_estado'])) {
    Security::requireCsrf();

    $pedido_id = (int)($_POST['pedido_id'] ?? 0);
    $nuevo_estado = Security::clean($_POST['nuevo_estado'] ?? '');
    $observacion = Security::clean($_POST['observacion'] ?? '');

    $ok = $model->cambiarEstado(
        $pedido_id,
        $nuevo_estado,
        $usuario_id,
        $observacion
    );

    if ($nuevo_estado === 'Cancelado') {
        App::redirect('/app/views/pedidos/index.php', ['cancelado' => 1]);
    }

    App::redirect('/app/views/pedidos/index.php', $ok ? ['actualizado' => 1] : ['error_estado' => 1]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar'])) {
    Security::requireCsrf();

    $id = $_POST['id'] ?? 0;
    if (!Security::isPositiveInt($id)) {
        App::redirect('/app/views/pedidos/index.php', ['no_eliminar' => 1]);
    }

    $ok = $model->eliminar((int)$id);
    App::redirect('/app/views/pedidos/index.php', $ok ? ['eliminado' => 1] : ['no_eliminar' => 1]);
}

App::redirect('/app/views/pedidos/index.php');