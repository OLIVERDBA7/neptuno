<?php
// ============================================================
// NEPTUNO - HELPER DE AUTENTICACIÓN
// Archivo: core/Auth.php
// ============================================================

class Auth {

    // Inicia sesión de forma segura (llamar UNA sola vez)
    public static function start(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);

            $cookieParams = session_get_cookie_params();
            session_set_cookie_params([
                'lifetime' => $cookieParams['lifetime'],
                'path'     => $cookieParams['path'],
                'domain'   => $cookieParams['domain'],
                'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);

            session_start();
        }
    }

    // Verifica si hay sesión activa, redirige si no
    public static function check(string $redirectTo = null): void {
        self::start();
        if (!isset($_SESSION['usuario'])) {
            $redirect = $redirectTo ?? self::loginUrl();
            header('Location: ' . $redirect);
            exit();
        }
    }

    // Redirige si YA está logueado (para login/registro)
    public static function guest(): void {
        self::start();
        if (isset($_SESSION['usuario'])) {
            header('Location: ' . BASE_URL . '/app/views/dashboard/index.php');
            exit();
        }
    }

    // Obtener datos del usuario actual
    public static function user(): array {
        return $_SESSION['usuario_data'] ?? [];
    }

    public static function id(): int {
        return $_SESSION['id_usuario'] ?? 0;
    }

    public static function name(): string {
        return $_SESSION['usuario'] ?? 'Usuario';
    }

    public static function rol(): int {
        return $_SESSION['rol'] ?? 0;
    }

    // Verificar si tiene un rol específico
    public static function esAdmin(): bool {
        return self::rol() === 1;
    }

    // Crear sesión al hacer login
    public static function login(array $usuario): void {
        self::start();
        session_regenerate_id(true); // previene session fixation
        $_SESSION['usuario']      = $usuario['nombre'];
        $_SESSION['rol']          = $usuario['rol_id'];
        $_SESSION['id_usuario']   = $usuario['id'];
        $_SESSION['usuario_data'] = $usuario;
    }

    // Destruir sesión
    public static function logout(): void {
        self::start();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
    }

    // Flash messages
    public static function setFlash(string $key, string $message): void {
        self::start();
        $_SESSION['flash'][$key] = $message;
    }

    public static function getFlash(string $key): ?string {
        self::start();
        $msg = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $msg;
    }

    public static function hasFlash(string $key): bool {
        return isset($_SESSION['flash'][$key]);
    }

    // URL de login
    private static function loginUrl(): string {
        return BASE_URL . '/app/views/auth/login.php';
    }
}