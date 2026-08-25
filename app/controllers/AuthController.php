<?php
// ============================================================
// NEPTUNO - AuthController.php REFACTORIZADO
// ============================================================

require_once __DIR__ . '/../../bootstrap.php';
require_once __DIR__ . '/../models/Usuario.php';

$action = $_GET['action'] ?? 'login';

// ── LOGIN ──────────────────────────────────────────────────
if ($action === 'login') {
    Auth::guest(); // Redirige al dashboard si ya está logueado

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        Security::requireCsrf();

        $email    = Security::clean($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            Auth::setFlash('error', 'Completa todos los campos.');
            header('Location: ' . BASE_URL . '/app/views/auth/login.php');
            exit();
        }

        $usuarioModel = new Usuario();
        $usuario      = $usuarioModel->login($email);

        if ($usuario && password_verify($password, $usuario['password'])) {
            Auth::login($usuario);
            header('Location: ' . BASE_URL . '/app/views/dashboard/index.php');
        } else {
            Auth::setFlash('error', 'Correo o contraseña incorrectos.');
            header('Location: ' . BASE_URL . '/app/views/auth/login.php');
        }
        exit();
    }
}

// ── REGISTRO ───────────────────────────────────────────────
if ($action === 'registro') {
    Auth::guest();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
        Security::requireCsrf();

        $nombre    = Security::clean($_POST['nombre']    ?? '');
        $email     = Security::clean($_POST['email']     ?? '');
        $password  = trim($_POST['password']  ?? '');
        $password2 = trim($_POST['password2'] ?? '');
        $rol_id    = (int)($_POST['rol_id']   ?? 2);

        if (empty($nombre) || empty($email) || empty($password)) {
            Auth::setFlash('error', 'Todos los campos son obligatorios.');
        } elseif (!Security::isEmail($email)) {
            Auth::setFlash('error', 'El correo electrónico no es válido.');
        } elseif (strlen($password) < 6) {
            Auth::setFlash('error', 'La contraseña debe tener al menos 6 caracteres.');
        } elseif ($password !== $password2) {
            Auth::setFlash('error', 'Las contraseñas no coinciden.');
        } else {
            $usuarioModel = new Usuario();
            $ok = $usuarioModel->registrar($nombre, $email, $password, $rol_id);

            if ($ok) {
                Auth::setFlash('success', '¡Cuenta creada! Ya puedes iniciar sesión.');
                header('Location: ' . BASE_URL . '/app/views/auth/login.php');
            } else {
                Auth::setFlash('error', 'El correo ya está registrado o ocurrió un error.');
                header('Location: ' . BASE_URL . '/app/views/auth/registro.php');
            }
            exit();
        }

        header('Location: ' . BASE_URL . '/app/views/auth/registro.php');
        exit();
    }
}

// ── LOGOUT ─────────────────────────────────────────────────
if ($action === 'logout') {
    Auth::logout();
    header('Location: ' . BASE_URL . '/app/views/auth/login.php');
    exit();
}

header('Location: ' . BASE_URL . '/app/views/auth/login.php');
exit();