<?php
require_once __DIR__ . '/../../../bootstrap.php';
Auth::guest();
Auth::start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neptuno | Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../../../public/assets/css/login.css">
</head>
<body>

<div class="overlay"></div>

<div class="container-fluid vh-100">
    <div class="row h-100">

        <!-- INFO -->
        <div class="col-lg-7 d-none d-lg-flex info-section">
            <div class="content">
                <div class="logo"><i class="fa-solid fa-ship"></i></div>
                <h1 class="hero-title">BIENVENIDO</h1>
                <p class="hero-subtitle">
                    Sistema web de seguimiento de pedidos y logística empresarial para la gestión de clientes,
                    transportistas y entregas en tiempo real.
                </p>

                <div class="feature-list">
                    <div class="feature-item"><i class="fa-solid fa-circle-check"></i> Seguimiento en tiempo real</div>
                    <div class="feature-item"><i class="fa-solid fa-circle-check"></i> Seguridad empresarial</div>
                    <div class="feature-item"><i class="fa-solid fa-circle-check"></i> Gestión logística completa</div>
                    <div class="feature-item"><i class="fa-solid fa-circle-check"></i> Reportes automáticos</div>
                </div>

                <div class="about-box">
                    <div class="about-title">
                        <i class="fa-solid fa-building"></i> ¿Quiénes somos?
                    </div>
                    <p class="about-copy">
                        Neptuno es un sistema integral de gestión logística diseñado para empresas que necesitan control total sobre sus pedidos y entregas.
                    </p>
                    <div class="stat-grid">
                        <div class="stat-card">
                            <div class="value"><i class="fa-solid fa-truck-fast"></i> +500</div>
                            <small>Envíos gestionados mensualmente</small>
                        </div>
                        <div class="stat-card">
                            <div class="value"><i class="fa-solid fa-users"></i> +100</div>
                            <small>Clientes satisfechos en todo el país</small>
                        </div>
                        <div class="stat-card">
                            <div class="value"><i class="fa-solid fa-clock"></i> 24/7</div>
                            <small>Disponibilidad del sistema</small>
                        </div>
                        <div class="stat-card">
                            <div class="value"><i class="fa-solid fa-shield-halved"></i> 100%</div>
                            <small>Datos protegidos y cifrados</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- LOGIN -->
        <div class="col-lg-5 login-wrap">
            <div class="login-card">

                <h2 class="login-title">Iniciar Sesión</h2>
                <p class="login-subtitle">Ingresa tus credenciales para continuar</p>

                <div class="tracking-bar">
                    <i class="fa-solid fa-satellite-dish"></i>
                    <span>¿Quieres rastrear tu pedido?</span>
                    <a href="../seguimiento/index.php">
                        <i class="fa-solid fa-arrow-right me-1"></i>Rastrear aquí
                    </a>
                </div>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['success_registro'])): ?>
                    <div class="alert alert-success">
                        <?= htmlspecialchars($_SESSION['success_registro'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <?php unset($_SESSION['success_registro']); ?>
                <?php endif; ?>

                <form action="../../controllers/AuthController.php" method="POST">
                   <?= Security::csrfField() ?>  

                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <input type="email" class="form-control"
                                   name="email" placeholder="admin@neptuno.com" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" class="form-control"
                                   id="password" name="password" placeholder="••••••••" required>
                            <button class="btn btn-show" type="button" id="togglePassword">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="options">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox">
                            <label class="form-check-label">Recordarme</label>
                        </div>
                        <a href="#">¿Olvidaste tu contraseña?</a>
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="fa-solid fa-right-to-bracket me-2"></i>Iniciar Sesión
                    </button>

                </form>

                <div class="footer-text">
                    ¿No tienes cuenta?
                    <a href="registro.php">Regístrate aquí</a>
                </div>

                <div class="footer-links">
                    <a href="../seguimiento/index.php"><i class="fa-solid fa-route me-1"></i>Rastrear pedido</a>
                    <a href="../soporte/index.php"><i class="fa-solid fa-headset me-1"></i>Soporte</a>
                </div>

                <div class="footer-text">© 2026 Sistema Neptuno</div>

            </div>
        </div>

    </div>
</div>

<!-- COOKIES -->
<div class="cookie-bar" id="cookieBar">
    <p>
        <i class="fa-solid fa-cookie-bite me-2" style="color:#00c6ff"></i>
        Usamos cookies para mejorar tu experiencia. Al continuar aceptas nuestra
        <a href="#">política de cookies</a>.
    </p>
    <div class="d-flex gap-2">
        <button class="btn-reject" onclick="rechazarCookies()">Rechazar</button>
        <button class="btn-accept" onclick="aceptarCookies()">
            <i class="fa-solid fa-check me-1"></i>Aceptar
        </button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../../public/assets/js/login.js"></script>
<script>
window.addEventListener('DOMContentLoaded', () => {
    if (localStorage.getItem('cookiesAceptadas')) {
        document.getElementById('cookieBar').style.display = 'none';
    }
});
function aceptarCookies() {
    localStorage.setItem('cookiesAceptadas', 'true');
    document.getElementById('cookieBar').style.display = 'none';
}
function rechazarCookies() {
    document.getElementById('cookieBar').style.display = 'none';
}
</script>
</body>
</html>