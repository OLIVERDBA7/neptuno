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
    <title>Neptuno | Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../../../public/assets/css/login.css">
    <style>
        .form-select {
            background: rgba(255,255,255,0.08);
            border: none; color: white; height: 52px;
            border-radius: 0 12px 12px 0;
        }
        .form-select option { background: #0f172a; color: white; }
        .form-select:focus {
            box-shadow: none; background: rgba(255,255,255,0.08);
            color: white; border-color: #00c6ff;
        }
    </style>
</head>
<body>

<div class="overlay"></div>

<div class="container-fluid vh-100">
    <div class="row h-100">

        <!-- INFO -->
        <div class="col-lg-7 d-none d-lg-flex info-section">
            <div class="content">
                <div class="logo">
                    <i class="fa-solid fa-ship"></i>
                </div>
                <h1>ÚNETE AL<br>SISTEMA</h1>
                <p>
                    Crea tu cuenta y accede al sistema de gestión
                    logística de Neptuno. Administra pedidos,
                    transportistas y entregas desde un solo lugar.
                </p>
                <div class="features">
                    <span><i class="fa-solid fa-circle-check"></i> Gestión completa de pedidos</span>
                    <span><i class="fa-solid fa-circle-check"></i> Seguimiento en tiempo real</span>
                    <span><i class="fa-solid fa-circle-check"></i> Reportes automáticos</span>
                </div>
            </div>
        </div>

        <!-- REGISTRO -->
        <div class="col-lg-5 d-flex justify-content-center align-items-center">
            <div class="login-card" style="max-width:460px">

                <h2>Crear Cuenta</h2>
                <p class="subtitle">Completa los datos para registrarte</p>

                <?php if (isset($_SESSION['error_registro'])): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($_SESSION['error_registro'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <?php unset($_SESSION['error_registro']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['success_registro'])): ?>
                    <div class="alert alert-success">
                        <?= htmlspecialchars($_SESSION['success_registro'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <?php unset($_SESSION['success_registro']); ?>
                <?php endif; ?>

                <form action="../../controllers/AuthController.php?action=registro" method="POST">
                     <?= Security::csrfField() ?>  

                    <!-- NOMBRE -->
                    <div class="mb-3">
                        <label class="form-label">Nombre completo</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-user"></i>
                            </span>
                            <input type="text" class="form-control"
                                name="nombre" placeholder="Tu nombre completo" required>
                        </div>
                    </div>

                    <!-- EMAIL -->
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <input type="email" class="form-control"
                                name="email" placeholder="correo@neptuno.com" required>
                        </div>
                    </div>

                    <!-- ROL -->
                    <div class="mb-3">
                        <label class="form-label">Rol</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-id-badge"></i>
                            </span>
                            <select name="rol_id" class="form-select" required>
                                <option value="">-- Seleccionar rol --</option>
                                <option value="2">Operador</option>
                                <option value="3">Transportista</option>
                            </select>
                        </div>
                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" class="form-control"
                                id="password" name="password"
                                placeholder="Mínimo 6 caracteres" required>
                            <button class="btn btn-show" type="button" id="togglePassword">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- CONFIRMAR PASSWORD -->
                    <div class="mb-4">
                        <label class="form-label">Confirmar contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" class="form-control"
                                id="password2" name="password2"
                                placeholder="Repite tu contraseña" required>
                        </div>
                        <div id="passMsg" class="mt-1" style="font-size:12px"></div>
                    </div>

                    <button type="submit" name="registrar" class="btn-login">
                        <i class="fa-solid fa-user-plus me-2"></i>Crear Cuenta
                    </button>

                </form>

                <div class="footer-text mt-3">
                    ¿Ya tienes cuenta?
                    <a href="login.php" style="color:#00c6ff">Inicia sesión aquí</a>
                </div>

            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Toggle password
document.getElementById('togglePassword').addEventListener('click', function() {
    const input = document.getElementById('password');
    const icon  = this.querySelector('i');
    input.type  = input.type === 'password' ? 'text' : 'password';
    icon.className = input.type === 'password' ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash';
});

// Validar contraseñas iguales
document.getElementById('password2').addEventListener('input', function() {
    const p1  = document.getElementById('password').value;
    const msg = document.getElementById('passMsg');
    if (this.value && this.value !== p1) {
        msg.innerHTML = '<span style="color:#f87171"><i class="fa-solid fa-xmark me-1"></i>Las contraseñas no coinciden</span>';
    } else if (this.value && this.value === p1) {
        msg.innerHTML = '<span style="color:#4ade80"><i class="fa-solid fa-check me-1"></i>Las contraseñas coinciden</span>';
    } else {
        msg.innerHTML = '';
    }
});
</script>
</body>
</html>