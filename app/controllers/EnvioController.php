<?php

require_once __DIR__ . '/../../bootstrap.php';
require_once __DIR__ . '/../models/Envio.php';

Auth::check();

$model = new Envio();
$usuario_id = Auth::id() ?: 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['asignar'])) {
    Security::requireCsrf();

    $numero_guia = $model->generarGuia();
    $pedido_id = (int)($_POST['pedido_id'] ?? 0);
    $transportista_id = (int)($_POST['transportista_id'] ?? 0);
    $fecha_despacho = Security::clean($_POST['fecha_despacho'] ?? date('Y-m-d H:i:s'));

    $ok = $model->registrar(
        $pedido_id,
        $transportista_id,
        $numero_guia,
        $fecha_despacho,
        $usuario_id
    );

    App::redirect('/app/views/envios/index.php', $ok ? ['asignado' => 1] : ['error' => 1]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar_entrega'])) {
    Security::requireCsrf();

    $envio_id = (int)($_POST['envio_id'] ?? 0);
    $pedido_id = (int)($_POST['pedido_id'] ?? 0);
    $fecha_entrega = Security::clean($_POST['fecha_entrega'] ?? date('Y-m-d H:i:s'));

    $ok = $model->registrarEntrega(
        $envio_id,
        $fecha_entrega,
        $pedido_id,
        $usuario_id
    );

    App::redirect('/app/views/envios/index.php', $ok ? ['entregado' => 1] : ['error' => 1]);
}

App::redirect('/app/views/envios/index.php');