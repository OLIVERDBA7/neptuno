-- ============================================================
-- NEPTUNO - DATOS DE PRUEBA (SEED)
-- Ejecutar DESPUÉS de neptuno.sql
-- ============================================================

USE neptuno;

-- ── Usuarios de prueba ──────────────────────────────────────
-- Contraseña para todos: Demo123!
INSERT IGNORE INTO usuarios (nombre, email, password, rol_id) VALUES
('Administrador', 'admin@neptuno.com',
 '$2y$10$MU37MgwKbjW9Xy8vrTVknudbxUHp1jGoPHkE6u2MW2j57V1anpDwC', 1),
('Carlos Operador', 'operador@neptuno.com',
 '$2y$10$MU37MgwKbjW9Xy8vrTVknudbxUHp1jGoPHkE6u2MW2j57V1anpDwC', 2),
('María Transportista', 'transportista@neptuno.com',
 '$2y$10$MU37MgwKbjW9Xy8vrTVknudbxUHp1jGoPHkE6u2MW2j57V1anpDwC', 3);

-- ── Clientes de prueba ──────────────────────────────────────
INSERT IGNORE INTO clientes (nombre, documento, direccion, telefono, email) VALUES
('Empresa ABC SAC',       '20123456789', 'Av. Industrial 123, Lima',     '01-234-5678', 'compras@abc.com'),
('Distribuidora XYZ',    '20987654321', 'Jr. Comercio 456, Callao',     '01-876-5432', 'logistica@xyz.com'),
('Juan Pérez García',    '73456789',    'Calle Los Pinos 789, Miraflores','999-111-222', 'juan.perez@gmail.com'),
('María López Torres',   '45678901',    'Av. Arequipa 321, San Isidro', '999-333-444', 'maria.lopez@gmail.com'),
('Comercial Norte EIRL', '20456789123', 'Jr. Ica 567, Breña',           '01-543-2109', 'ventas@cnorte.com');

-- ── Transportistas de prueba ────────────────────────────────
INSERT IGNORE INTO transportistas (nombre_empresa, contacto, telefono, email) VALUES
('Transportes Rápidos SA', 'Luis Mendoza',  '999-555-666', 'ops@rapidos.com'),
('Express Cargo Perú',     'Ana Gutiérrez', '999-777-888', 'despacho@expresscargo.com'),
('Shalom Courier',         'Pedro Ríos',    '999-999-000', 'logistica@shalom.pe');

-- ── Pedidos de prueba ───────────────────────────────────────
INSERT IGNORE INTO pedidos
    (numero_pedido, cliente_id, direccion_entrega, monto, estado_actual, observaciones)
VALUES
('PED-DEMO-0001', 1, 'Av. Industrial 123, Lima',     1500.00, 'Entregado',    'Entrega urgente'),
('PED-DEMO-0002', 2, 'Jr. Comercio 456, Callao',      800.00, 'En tránsito',  'Carga frágil'),
('PED-DEMO-0003', 3, 'Calle Los Pinos 789, Miraflores',250.00, 'Preparando',  NULL),
('PED-DEMO-0004', 4, 'Av. Arequipa 321, San Isidro', 3200.00, 'Despachado',  'Requiere firma'),
('PED-DEMO-0005', 5, 'Jr. Ica 567, Breña',            950.00, 'Registrado',   NULL);

-- ── Historial de estados ─────────────────────────────────────
INSERT IGNORE INTO historial_estados (pedido_id, estado, usuario_id, observacion) VALUES
(1, 'Registrado',  1, 'Pedido creado en el sistema'),
(1, 'Preparando',  1, 'Preparando para despacho'),
(1, 'Despachado',  1, 'Enviado con transportista'),
(1, 'En tránsito', 1, 'En camino al destino'),
(1, 'Entregado',   1, 'Entregado correctamente'),
(2, 'Registrado',  2, 'Pedido creado en el sistema'),
(2, 'Despachado',  2, 'Asignado a Express Cargo'),
(2, 'En tránsito', 2, 'En ruta'),
(3, 'Registrado',  2, 'Pedido creado en el sistema'),
(3, 'Preparando',  2, 'En proceso de empaque'),
(4, 'Registrado',  1, 'Pedido creado en el sistema'),
(4, 'Despachado',  1, 'Despachado con Shalom'),
(5, 'Registrado',  2, 'Pedido creado en el sistema');

-- ── Envíos de prueba ─────────────────────────────────────────
INSERT IGNORE INTO envios
    (pedido_id, transportista_id, numero_guia, fecha_despacho, fecha_entrega, estado_envio)
VALUES
(1, 1, 'GU-DEMO-0001', '2026-08-01 09:00:00', '2026-08-01 16:30:00', 'Entregado'),
(2, 2, 'GU-DEMO-0002', '2026-08-03 10:00:00', NULL,                   'Pendiente'),
(4, 3, 'GU-DEMO-0003', '2026-08-04 08:00:00', NULL,                   'Despachado');