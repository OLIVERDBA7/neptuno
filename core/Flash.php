<?php
// ============================================================
// NEPTUNO - FLASH MESSAGES (helper para vistas)
// Archivo: core/Flash.php
// ============================================================

class Flash {

    private static array $tipos = [
        'success' => ['bg-success', 'fa-circle-check'],
        'error'   => ['bg-danger',  'fa-triangle-exclamation'],
        'warning' => ['bg-warning text-dark', 'fa-triangle-exclamation'],
        'info'    => ['bg-info text-dark',    'fa-circle-info'],
    ];

    // Renderiza un alert Bootstrap si existe el flash
    public static function render(string $key): string {
        if (!Auth::hasFlash($key)) return '';

        $msg   = Auth::getFlash($key);
        $tipo  = self::tipoDesdeKey($key);
        [$bg, $icon] = self::$tipos[$tipo];

        return <<<HTML
        <div class="alert {$bg} alert-dismissible fade show" role="alert">
            <i class="fa-solid {$icon} me-2"></i> {$msg}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        HTML;
    }

    // Renderiza todos los flashes de una vez
    public static function renderAll(): string {
        $html = '';
        foreach (['success','error','warning','info'] as $key) {
            $html .= self::render($key);
        }
        return $html;
    }

    private static function tipoDesdeKey(string $key): string {
        foreach (array_keys(self::$tipos) as $tipo) {
            if (str_contains($key, $tipo)) return $tipo;
        }
        return 'info';
    }
}