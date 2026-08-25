<?php
// ============================================================
// NEPTUNO - logout.php REFACTORIZADO
// ============================================================

require_once __DIR__ . '/../../bootstrap.php';

Auth::logout();
header('Location: ' . BASE_URL . '/app/views/auth/login.php');
exit();