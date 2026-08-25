<?php
// ============================================================
// NEPTUNO - BOOTSTRAP
// Archivo: bootstrap.php (raíz del proyecto)
// Incluir este archivo al inicio de cada controlador y vista
// ============================================================

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/App.php';
require_once __DIR__ . '/core/Security.php';
require_once __DIR__ . '/core/Flash.php';

// Aplica headers de seguridad en todas las páginas
Security::setSecureHeaders();