<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento de Pedido - Neptuno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root { --primary: #0072ff; --accent: #00c6ff; --dark: #050d1a; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { min-height: 100vh; background: var(--dark); font-family: 'Segoe UI', sans-serif; }
        .bg-hero {
            position: fixed; inset: 0; z-index: 0;
            background: url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1600&auto=format&fit=crop') center/cover no-repeat;
            filter: brightness(0.25);
        }
        .page-wrap {
            position: relative; z-index: 1; min-height: 100vh;
            display: flex; flex-direction: column;
            align-items: center; justify-content: flex-start;
            padding: 40px 16px 60px;
        }
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 40px; }
        .brand-icon {
            width: 48px; height: 48px;
            background: linear-gradient(135deg, var(--accent), var(--primary));
            border-radius: 12px; display: flex; align-items: center;
            justify-content: center; font-size: 22px; color: #fff;
            box-shadow: 0 0 20px rgba(0,198,255,.4);
        }
        .brand-name { font-size: 26px; font-weight: 800; color: #fff; letter-spacing: 3px; text-transform: uppercase; }
        .brand-name span { color: var(--accent); }
        .search-box {
            background: rgba(255,255,255,.07); backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,.12); border-radius: 20px;
            padding: 36px 40px; width: 100%; max-width: 560px; margin-bottom: 32px;
        }
        .search-box h2 { color: #fff; font-size: 24px; font-weight: 700; margin-bottom: 6px; }
        .search-box p { color: #94a3b8; font-size: 14px; margin-bottom: 24px; }
        .input-search {
            background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.15);
            border-radius: 10px; color: #fff; padding: 14px 16px;
            font-size: 15px; width: 100%; transition: .3s; outline: none;
        }
        .input-search::placeholder { color: rgba(255,255,255,.35); }
        .input-search:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(0,198,255,.15); }
        .btn-buscar {
            width: 100%; padding: 14px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border: none; border-radius: 10px; color: #fff;
            font-size: 15px; font-weight: 700; cursor: pointer; transition: .3s; margin-top: 12px;
        }
        .btn-buscar:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,198,255,.3); }
        .divider {
            display: flex; align-items: center; gap: 12px;
            margin: 16px 0; color: #64748b; font-size: 13px;
        }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: rgba(255,255,255,.1); }
        .result-card {
            background: rgba(255,255,255,.07); backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,.12); border-radius: 20px;
            padding: 32px 36px; width: 100%; max-width: 700px;
        }
        .result-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
        .result-numero { font-family: monospace; font-size: 20px; font-weight: 800; color: var(--accent); }
        .result-cliente { color: #fff; font-size: 18px; font-weight: 600; margin-top: 4px; }
        .result-dir { color: #94a3b8; font-size: 13px; margin-top: 4px; }
        .badge-estado { padding: 10px 18px; border-radius: 30px; font-size: 14px; font-weight: 700; white-space: nowrap; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 28px; }
        @media (max-width: 500px) { .info-grid { grid-template-columns: 1fr; } }
        .info-item { background: rgba(255,255,255,.05); border-radius: 10px; padding: 14px 16px; }
        .info-item label { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; display: block; margin-bottom: 4px; }
        .info-item span { color: #fff; font-size: 14px; font-weight: 600; }
        .timeline-title { color: #fff; font-size: 15px; font-weight: 700; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        .timeline-title i { color: var(--accent); }
        .tl-item { display: flex; gap: 14px; margin-bottom: 14px; }
        .tl-dot {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 13px; flex-shrink: 0;
            box-shadow: 0 0 12px rgba(0,198,255,.3);
        }
        .tl-dot.last { background: linear-gradient(135deg,#16a34a,#4ade80); box-shadow: 0 0 12px rgba(22,163,74,.3); }
        .tl-body { background: rgba(255,255,255,.05); border-radius: 10px; padding: 12px 16px; flex-grow: 1; }
        .tl-estado { font-weight: 700; color: #fff; font-size: 14px; }
        .tl-obs { color: #94a3b8; font-size: 13px; margin-top: 4px; }
        .tl-fecha { color: #64748b; font-size: 12px; margin-top: 4px; }
        .error-box {
            background: rgba(220,38,38,.15); border: 1px solid rgba(220,38,38,.3);
            border-radius: 12px; padding: 20px 24px; color: #fca5a5;
            text-align: center; width: 100%; max-width: 560px;
        }
        .page-footer { margin-top: 40px; text-align: center; color: rgba(255,255,255,.25); font-size: 13px; }
        .page-footer a { color: var(--accent); text-decoration: none; }
    </style>
</head>
<body>

<div class="bg-hero"></div>

<div class="page-wrap">

    <div class="brand">
        <div class="brand-icon"><i class="fa-solid fa-ship"></i></div>
        <div class="brand-name">NEP<span>TUNO</span></div>
    </div>

    <div class="search-box">
        <h2><i class="fa-solid fa-magnifying-glass me-2"></i>Rastrear Pedido</h2>
        <p>Ingresa tu número de pedido o número de guía para conocer el estado de tu envío.</p>
        <form method="GET" action="">
            <input type="text" name="q" class="input-search"
                placeholder="N° Pedido: PED-20260622-0001"
                value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
                autocomplete="off">
            <div class="divider">o</div>
            <input type="text" name="guia" class="input-search"
                placeholder="N° Guía: GU-20260622-0001"
                value="<?= htmlspecialchars($_GET['guia'] ?? '') ?>"
                autocomplete="off">
            <button type="submit" class="btn-buscar">
                <i class="fa-solid fa-satellite-dish me-2"></i>Rastrear Ahora
            </button>
        </form>
    </div>

    <?php
    $busqueda = trim($_GET['q']    ?? '');
    $guia     = trim($_GET['guia'] ?? '');

    if ($busqueda || $guia):
       
      
        require_once "../../../config/database.php";
        $db = Database::getInstance()->conectar();

        $pedido    = null;
        $envio     = null;
        $historial = [];

        if ($busqueda) {
            $sql  = "SELECT p.*, c.nombre AS cliente_nombre
                     FROM pedidos p
                     INNER JOIN clientes c ON p.cliente_id = c.id
                     WHERE p.numero_pedido = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$busqueda]);
            $pedido = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        if (!$pedido && $guia) {
            $sql  = "SELECT p.*, c.nombre AS cliente_nombre,
                            e.numero_guia, e.fecha_despacho, e.fecha_entrega
                     FROM envios e
                     INNER JOIN pedidos p ON e.pedido_id = p.id
                     INNER JOIN clientes c ON p.cliente_id = c.id
                     WHERE e.numero_guia = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$guia]);
            $pedido = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        if ($pedido):
            $sqlE  = "SELECT e.*, t.nombre_empresa AS transportista
                      FROM envios e
                      INNER JOIN transportistas t ON e.transportista_id = t.id
                      WHERE e.pedido_id = ?";
            $stmtE = $db->prepare($sqlE);
            $stmtE->execute([$pedido['id']]);
            $envio = $stmtE->fetch(PDO::FETCH_ASSOC);

            $sqlH  = "SELECT * FROM historial_estados
                      WHERE pedido_id = ?
                      ORDER BY fecha_cambio ASC";
            $stmtH = $db->prepare($sqlH);
            $stmtH->execute([$pedido['id']]);
            $historial = $stmtH->fetchAll(PDO::FETCH_ASSOC);

            $coloresBadge = [
                'Registrado'   => 'secondary',
                'Preparando'   => 'info',
                'Despachado'   => 'primary',
                'En tránsito'  => 'warning',
                'En reparto'   => 'warning',
                'Entregado'    => 'success',
                'No entregado' => 'danger',
                'Devuelto'     => 'dark',
                'Cancelado'    => 'danger',
            ];
            $estado = $pedido['estado_actual'];
            $color  = $coloresBadge[$estado] ?? 'secondary';
    ?>

    <div class="result-card">
        <div class="result-header">
            <div>
                <div class="result-numero"><?= $pedido['numero_pedido'] ?></div>
                <div class="result-cliente">
                    <i class="fa-solid fa-user me-1" style="color:var(--accent)"></i>
                    <?= htmlspecialchars($pedido['cliente_nombre']) ?>
                </div>
                <div class="result-dir">
                    <i class="fa-solid fa-location-dot me-1"></i>
                    <?= htmlspecialchars($pedido['direccion_entrega']) ?>
                </div>
            </div>
            <span class="badge bg-<?= $color ?> badge-estado"><?= $estado ?></span>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <label><i class="fa-solid fa-calendar me-1"></i>Fecha Registro</label>
                <span><?= date('d/m/Y H:i', strtotime($pedido['fecha_registro'])) ?></span>
            </div>
            <div class="info-item">
                <label><i class="fa-solid fa-money-bill me-1"></i>Monto</label>
                <span>S/ <?= number_format($pedido['monto'], 2) ?></span>
            </div>
            <?php if ($envio): ?>
            <div class="info-item">
                <label><i class="fa-solid fa-barcode me-1"></i>N° Guía</label>
                <span style="color:var(--accent)"><?= $envio['numero_guia'] ?></span>
            </div>
            <div class="info-item">
                <label><i class="fa-solid fa-truck me-1"></i>Transportista</label>
                <span><?= htmlspecialchars($envio['transportista']) ?></span>
            </div>
            <?php if ($envio['fecha_despacho']): ?>
            <div class="info-item">
                <label><i class="fa-solid fa-paper-plane me-1"></i>F. Despacho</label>
                <span><?= date('d/m/Y H:i', strtotime($envio['fecha_despacho'])) ?></span>
            </div>
            <?php endif; ?>
            <?php if ($envio['fecha_entrega']): ?>
            <div class="info-item">
                <label><i class="fa-solid fa-circle-check me-1"></i>F. Entrega</label>
                <span style="color:#4ade80"><?= date('d/m/Y H:i', strtotime($envio['fecha_entrega'])) ?></span>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>

        <?php if (!empty($historial)): ?>
        <div class="timeline-title">
            <i class="fa-solid fa-clock-rotate-left"></i> Historial de Estados
        </div>
        <?php foreach ($historial as $i => $h): ?>
        <div class="tl-item">
            <div class="tl-dot <?= $i === count($historial)-1 ? 'last' : '' ?>">
                <i class="fa-solid fa-circle-dot"></i>
            </div>
            <div class="tl-body">
                <div class="tl-estado"><?= $h['estado'] ?></div>
                <?php if ($h['observacion']): ?>
                <div class="tl-obs">
                    <i class="fa-solid fa-comment me-1"></i>
                    <?= htmlspecialchars($h['observacion']) ?>
                </div>
                <?php endif; ?>
                <div class="tl-fecha">
                    <i class="fa-regular fa-clock me-1"></i>
                    <?= date('d/m/Y H:i', strtotime($h['fecha_cambio'])) ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>

    </div>

    <?php else: ?>
    <div class="error-box">
        <i class="fa-solid fa-circle-xmark fa-2x mb-3"></i>
        <p class="fw-bold mb-1">Pedido no encontrado</p>
        <p class="mb-0 small">Verifica el número ingresado e intenta nuevamente.</p>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <div class="page-footer">
        © <?= date('Y') ?> Sistema Neptuno ·
        <a href="http://localhost/TPWEB/neptuno/app/views/auth/login.php">
            Acceso al sistema
        </a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>