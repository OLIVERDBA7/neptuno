<?php
// BASE_URL ya viene de bootstrap.php
$carpeta = basename(dirname($_SERVER['PHP_SELF']));
function activo(string $modulo, string $carpeta): string {
    return $carpeta === $modulo ? 'active' : '';
}
?>
<aside class="sidebar">
    <div class="logo">
        <i class="fa-solid fa-ship"></i>
        <span>Neptuno</span>
    </div>
    <ul>
        <li class="<?= activo('dashboard', $carpeta) ?>">
            <a href="<?= BASE_URL ?>/app/views/dashboard/index.php">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>
        </li>
        <li class="<?= activo('clientes', $carpeta) ?>">
            <a href="<?= BASE_URL ?>/app/views/clientes/index.php">
                <i class="fa-solid fa-users"></i> Clientes
            </a>
        </li>
        <li class="<?= activo('transportistas', $carpeta) ?>">
            <a href="<?= BASE_URL ?>/app/views/transportistas/index.php">
                <i class="fa-solid fa-truck"></i> Transportistas
            </a>
        </li>
        <li class="<?= activo('pedidos', $carpeta) ?>">
            <a href="<?= BASE_URL ?>/app/views/pedidos/index.php">
                <i class="fa-solid fa-box"></i> Pedidos
            </a>
        </li>
        <li class="<?= activo('envios', $carpeta) ?>">
            <a href="<?= BASE_URL ?>/app/views/envios/index.php">
                <i class="fa-solid fa-truck-fast"></i> Envíos
            </a>
        </li>
        <li class="<?= activo('evidencias', $carpeta) ?>">
            <a href="<?= BASE_URL ?>/app/views/evidencias/index.php">
                <i class="fa-solid fa-camera"></i> Evidencias
            </a>
        </li>
        <li class="<?= activo('seguimiento', $carpeta) ?>">
            <a href="<?= BASE_URL ?>/app/views/seguimiento/index.php">
                <i class="fa-solid fa-route"></i> Seguimiento
            </a>
        </li>
        <li class="<?= activo('reportes', $carpeta) ?>">
            <a href="<?= BASE_URL ?>/app/views/reportes/index.php">
                <i class="fa-solid fa-chart-column"></i> Reportes
            </a>
        </li>
        <li class="<?= activo('soporte', $carpeta) ?>">
            <a href="<?= BASE_URL ?>/app/views/soporte/admin.php">
                <i class="fa-solid fa-headset"></i> Soporte
            </a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/app/controllers/logout.php">
                <i class="fa-solid fa-right-from-bracket"></i> Salir
            </a>
        </li>
    </ul>
    <div class="sidebar-user">
        <i class="fa-solid fa-circle-user"></i>
        <div>
            <small>Sesión activa</small>
            <strong><?= htmlspecialchars(Auth::name()) ?></strong>
        </div>
    </div>
</aside>