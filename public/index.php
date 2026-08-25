<?php

require_once __DIR__ . '/../bootstrap.php';

if (isset($_SESSION['usuario'])) {
    header('Location: ' . BASE_URL . '/app/views/dashboard/index.php');
    exit;
}

header('Location: ' . BASE_URL . '/app/views/auth/login.php');
exit;
