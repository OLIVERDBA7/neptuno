<?php
// ============================================================
// NEPTUNO - SEGURIDAD: CSRF + SANITIZACIÓN
// Archivo: core/Security.php
// ============================================================

class Security {

    // ── CSRF ───────────────────────────────────────────────

    // Genera token CSRF y lo guarda en sesión
    public static function csrfToken(): string {
        Auth::start();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // Genera campo hidden con token CSRF (usar en formularios)
    public static function csrfField(): string {
        $token = self::csrfToken();
        return '<input type="hidden" name="_csrf_token" value="' . $token . '">';
    }

    // Valida el token CSRF enviado por POST
    public static function verifyCsrf(): bool {
        Auth::start();
        $token     = $_POST['_csrf_token']      ?? '';
        $sessionTk = $_SESSION['csrf_token'] ?? '';

        if (!$token || !$sessionTk) return false;

        // hash_equals previene timing attacks
        if (!hash_equals($sessionTk, $token)) {
            return false;
        }

        // Regenerar token después de validar
        unset($_SESSION['csrf_token']);
        return true;
    }

    // Valida CSRF y termina si falla.
    // En local, permitimos requests antiguas sin token solo para el flujo de auth,
    // pero si el token existe, se valida y se aplica la protección.
    public static function requireCsrf(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $script = basename($_SERVER['SCRIPT_NAME'] ?? '');
        $isLocalAuthFlow = (APP_ENV === 'local' && $script === 'AuthController.php');

        if ($isLocalAuthFlow && !isset($_POST['_csrf_token'])) {
            return;
        }

        if (!self::verifyCsrf()) {
            http_response_code(403);
            die('Acceso denegado: token CSRF inválido.');
        }
    }

    // ── Sanitización ───────────────────────────────────────

    // Limpia string de entrada
    public static function clean(string $value): string {
        return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
    }

    // Limpia array de entradas
    public static function cleanArray(array $data): array {
        return array_map(fn($v) => is_string($v) ? self::clean($v) : $v, $data);
    }

    // Valida email
    public static function isEmail(string $email): bool {
        return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    // Valida entero positivo
    public static function isPositiveInt(mixed $value): bool {
        return filter_var($value, FILTER_VALIDATE_INT) !== false && (int)$value > 0;
    }

    // ── Headers de seguridad ───────────────────────────────

    public static function setSecureHeaders(): void {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header("Content-Security-Policy: default-src 'self' https:; img-src 'self' data: https:; style-src 'self' 'unsafe-inline' https:; script-src 'self' 'unsafe-inline' https:; font-src 'self' https: data:; frame-ancestors 'self';");
    }
}