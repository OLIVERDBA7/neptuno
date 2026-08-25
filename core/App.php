<?php
// ============================================================
// NEPTUNO - APP HELPERS
// Centraliza helpers de navegación y bootstrapping para mantener
// el proyecto más consistente y fácil de mantener.
// ============================================================

class App {
    public static function redirect(string $path, array $params = []): void {
        $url = rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');

        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        header('Location: ' . $url);
        exit();
    }

    public static function redirectBack(string $path, array $params = []): void {
        self::redirect($path, $params);
    }
}
