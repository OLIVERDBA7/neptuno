<?php
require_once '../../../bootstrap.php';

$exito = false;
$error = '';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soporte - Neptuno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root { --primary:#0072ff; --accent:#00c6ff; --dark:#050d1a; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { min-height:100vh; background:var(--dark); font-family:'Segoe UI',sans-serif; }
        .bg-hero {
            position:fixed; inset:0; z-index:0;
            background:url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1600&auto=format&fit=crop') center/cover;
            filter:brightness(0.2);
        }
        .page-wrap {
            position:relative; z-index:1; min-height:100vh;
            display:flex; flex-direction:column; align-items:center; padding:40px 16px 60px;
        }
        .brand { display:flex; align-items:center; gap:12px; margin-bottom:24px; }
        .brand-icon {
            width:48px; height:48px;
            background:linear-gradient(135deg,var(--accent),var(--primary));
            border-radius:12px; display:flex; align-items:center;
            justify-content:center; font-size:22px; color:#fff;
            box-shadow:0 0 20px rgba(0,198,255,.4);
        }
        .brand-name { font-size:26px; font-weight:800; color:#fff; letter-spacing:3px; text-transform:uppercase; }
        .brand-name span { color:var(--accent); }
        .nav-links { display:flex; gap:20px; margin-bottom:28px; flex-wrap:wrap; justify-content:center; }
        .nav-links a { color:#64748b; text-decoration:none; font-size:13px; transition:.2s; }
        .nav-links a:hover { color:var(--accent); }
        .nav-links a.active { color:var(--accent); font-weight:600; }
        .support-card {
            background:rgba(255,255,255,.07); backdrop-filter:blur(20px);
            border:1px solid rgba(255,255,255,.12); border-radius:20px;
            padding:36px 40px; width:100%; max-width:620px;
        }
        .support-title { color:#fff; font-size:22px; font-weight:700; margin-bottom:6px; }
        .support-sub { color:#94a3b8; font-size:14px; margin-bottom:28px; }
        .tipo-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:10px; margin-bottom:20px; }
        .tipo-btn {
            padding:12px; border:2px solid rgba(255,255,255,.1);
            border-radius:10px; text-align:center; cursor:pointer;
            transition:.2s; color:#94a3b8; font-size:13px; font-weight:600;
        }
        .tipo-btn:hover { border-color:var(--accent); color:var(--accent); }
        .tipo-btn.active { border-color:var(--accent); background:rgba(0,198,255,.1); color:var(--accent); }
        .tipo-btn i { display:block; font-size:20px; margin-bottom:6px; }
        .tipo-btn input { display:none; }
        .form-label-dark {
            font-size:12px; font-weight:600; text-transform:uppercase;
            letter-spacing:.5px; color:#64748b; margin-bottom:6px; display:block;
        }
        .input-dark {
            background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.12);
            border-radius:10px; color:#fff; padding:12px 16px;
            font-size:14px; width:100%; transition:.3s; outline:none;
        }
        .input-dark::placeholder { color:rgba(255,255,255,.3); }
        .input-dark:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(0,198,255,.12); }
        .btn-enviar {
            width:100%; padding:14px;
            background:linear-gradient(90deg,var(--primary),var(--accent));
            border:none; border-radius:10px; color:#fff;
            font-size:15px; font-weight:700; cursor:pointer; transition:.3s; margin-top:8px;
        }
        .btn-enviar:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(0,198,255,.3); }
        .alert-dark-success {
            background:rgba(22,163,74,.15); border:1px solid rgba(22,163,74,.3);
            border-radius:10px; padding:14px 18px; color:#86efac;
            margin-bottom:20px; display:flex; align-items:center; gap:10px;
        }
        .alert-dark-error {
            background:rgba(220,38,38,.15); border:1px solid rgba(220,38,38,.3);
            border-radius:10px; padding:14px 18px; color:#fca5a5;
            margin-bottom:20px; display:flex; align-items:center; gap:10px;
        }
        .page-footer { margin-top:32px; text-align:center; color:rgba(255,255,255,.25); font-size:13px; }
        .page-footer a { color:var(--accent); text-decoration:none; }
        @media(max-width:480px) { .support-card { padding:24px 20px; } }
    </style>
</head>
<body>
<div class="bg-hero"></div>
<div class="page-wrap">

    <div class="brand">
        <div class="brand-icon"><i class="fa-solid fa-ship"></i></div>
        <div class="brand-name">NEP<span>TUNO</span></div>
    </div>

    <div class="nav-links">
        <a href="../auth/login.php">
            <i class="fa-solid fa-right-to-bracket me-1"></i>Iniciar sesión
        </a>
        <a href="../seguimiento/index.php">
            <i class="fa-solid fa-route me-1"></i>Rastrear pedido
        </a>
        <a href="index.php" class="active">
            <i class="fa-solid fa-headset me-1"></i>Soporte
        </a>
    </div>

    <?php
    $exito = false;
    $error = '';

   if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar'])) {
    // ✅ Sin require_once database - ya viene de bootstrap.php
    $db = Database::getInstance()->conectar();

    $nombre  = trim($_POST['nombre']  ?? '');
    $email   = trim($_POST['email']   ?? '');
    $pedido  = trim($_POST['pedido']  ?? '');
    $tipo    = trim($_POST['tipo']    ?? 'Consulta');
    $mensaje = trim($_POST['mensaje'] ?? '');

    if (empty($nombre) || empty($email) || empty($mensaje)) {
        $error = 'Por favor completa todos los campos obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo electrónico no es válido.';
    } else {
        $sql  = "INSERT INTO soporte_mensajes (nombre, email, numero_pedido, tipo, mensaje)
                 VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $ok   = $stmt->execute([$nombre, $email, $pedido ?: null, $tipo, $mensaje]);
        if ($ok) $exito = true;
        else $error = 'Error al enviar el mensaje. Intenta nuevamente.';
    }
}
    ?>

    <div class="support-card">
        <div class="support-title">
            <i class="fa-solid fa-headset me-2"></i>Centro de Soporte
        </div>
        <div class="support-sub">
            ¿Tienes alguna consulta, reclamo o sugerencia? Escríbenos y te responderemos a la brevedad.
        </div>

        <?php if ($exito): ?>
        <div class="alert-dark-success">
            <i class="fa-solid fa-circle-check fa-lg"></i>
            <div>
                <strong>¡Mensaje enviado correctamente!</strong><br>
                <span style="font-size:13px">Te responderemos al correo proporcionado en las próximas 24 horas.</span>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="alert-dark-error">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
             <?= Security::csrfField() ?> 

            <label class="form-label-dark mb-2">Tipo de solicitud</label>
            <div class="tipo-grid mb-3">
                <label class="tipo-btn active" onclick="selTipo(this)">
                    <input type="radio" name="tipo" value="Consulta" checked>
                    <i class="fa-solid fa-circle-question"></i> Consulta
                </label>
                <label class="tipo-btn" onclick="selTipo(this)">
                    <input type="radio" name="tipo" value="Reclamo">
                    <i class="fa-solid fa-triangle-exclamation"></i> Reclamo
                </label>
                <label class="tipo-btn" onclick="selTipo(this)">
                    <input type="radio" name="tipo" value="Sugerencia">
                    <i class="fa-solid fa-lightbulb"></i> Sugerencia
                </label>
                <label class="tipo-btn" onclick="selTipo(this)">
                    <input type="radio" name="tipo" value="Otro">
                    <i class="fa-solid fa-ellipsis"></i> Otro
                </label>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label-dark">Nombre completo *</label>
                    <input type="text" name="nombre" class="input-dark"
                           placeholder="Tu nombre" required
                           value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label-dark">Correo electrónico *</label>
                    <input type="email" name="email" class="input-dark"
                           placeholder="tu@email.com" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label-dark">N° de Pedido (opcional)</label>
                <input type="text" name="pedido" class="input-dark"
                       placeholder="PED-20260622-0001"
                       value="<?= htmlspecialchars($_POST['pedido'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label-dark">Mensaje *</label>
                <textarea name="mensaje" class="input-dark" rows="5"
                    placeholder="Describe tu consulta, reclamo o sugerencia..." required
                    style="resize:vertical"><?= htmlspecialchars($_POST['mensaje'] ?? '') ?></textarea>
            </div>

            <button type="submit" name="enviar" class="btn-enviar">
                <i class="fa-solid fa-paper-plane me-2"></i>Enviar Mensaje
            </button>

        </form>
    </div>

    <div class="page-footer">
        © <?= date('Y') ?> Sistema Neptuno ·
        <a href="../auth/login.php">Acceso al sistema</a> ·
        <a href="../seguimiento/index.php">Rastrear pedido</a>
    </div>

</div>
<script>
function selTipo(el) {
    document.querySelectorAll('.tipo-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    el.querySelector('input').checked = true;
}
</script>
</body>
</html>