<?php
// ============================================================
// NEPTUNO - CONFIGURACIÓN CENTRALIZADA
// Archivo: config/app.php
// ============================================================

// ── Entorno ────────────────────────────────────────────────
define('APP_ENV',  getenv('APP_ENV')  ?: 'local'); // local | production
define('APP_NAME', 'Sistema Neptuno');
define('APP_VERSION', '1.0.0');

// ── URL base ───────────────────────────────────────────────
// Detecta automáticamente la URL base sin hardcodear localhost
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Detecta la carpeta raíz del proyecto automáticamente
$scriptDir  = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$parts      = explode('/', trim($scriptDir, '/'));

// Busca la carpeta 'neptuno' en la URL y toma hasta ahí
$baseParts = [];
foreach ($parts as $part) {
    $baseParts[] = $part;
    if ($part === 'neptuno') break;
}

$basePath = '/' . implode('/', $baseParts);
define('BASE_URL', $protocol . '://' . $host . $basePath);

// ── Base de datos ───────────────────────────────────────────
define('DB_HOST',    getenv('DB_HOST')    ?: 'localhost');
define('DB_NAME',    getenv('DB_NAME')    ?: 'neptuno');
define('DB_USER',    getenv('DB_USER')    ?: 'root');
define('DB_PASS',    getenv('DB_PASS')    ?: 'sqladmin'); // XAMPP local default
define('DB_PORT',    getenv('DB_PORT')    ?: '3306');
define('DB_CHARSET', 'utf8mb4');

// ── Seguridad ───────────────────────────────────────────────
define('APP_KEY',        'neptuno_secret_key_2026'); // ← cambiar en producción
define('SESSION_NAME',   'neptuno_session');
define('UPLOAD_MAX_MB',  5);
define('UPLOAD_DIR',     __DIR__ . '/../public/assets/uploads/evidencias/');

// ── Zona horaria ────────────────────────────────────────────
date_default_timezone_set('America/Lima');