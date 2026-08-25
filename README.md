# 🚢 Sistema Neptuno — Gestión Logística de Pedidos

![PHP](https://img.shields.io/badge/PHP-8.0-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat&logo=bootstrap&logoColor=white)

Sistema web de gestión logística y seguimiento de envíos desarrollado con PHP, MySQL y Bootstrap. El proyecto tiene enfoque de portafolio y está pensado para demostración en XAMPP local con un flujo claro de autenticación, pedidos, clientes, transportistas y seguimiento público.

---

## ✨ Funcionalidades principales

- 🔐 Autenticación con login y registro
- 📦 Administración de pedidos y estados
- 👥 Gestión de clientes
- 🚚 Registro de transportistas
- 📬 Manejo de envíos y guías
- 📸 Subida de evidencias por entrega
- 🌐 Portal público de seguimiento sin login
- 💬 Soporte y atención al cliente
- 📊 Dashboard con métricas operativas
- 🛡️ Seguridad básica con sesión, sanitización y CSRF

---

## 🛠️ Stack tecnológico

| Capa | Tecnología |
|------|-----------|
| Backend | PHP 8 |
| Base de datos | MySQL |
| Frontend | HTML5, CSS3, Bootstrap 5 |
| Arquitectura | MVC simple + POO |
| Servidor local | XAMPP |
| Seguridad | CSRF, sanitización, sesiones, headers |

---

## 📁 Estructura del proyecto

```text
neptuno/
├── app/
│   ├── controllers/
│   ├── models/
│   └── views/
│       ├── auth/
│       ├── clientes/
│       ├── dashboard/
│       ├── envios/
│       ├── evidencias/
│       ├── pedidos/
│       ├── reportes/
│       ├── seguimiento/
│       ├── soporte/
│       ├── transportistas/
│       └── layouts/
├── config/
│   ├── app.php
│   └── database.php
├── core/
│   ├── Auth.php
│   ├── Flash.php
│   ├── Security.php
│   └── App.php
├── database/
│   └── seed.sql
├── public/
│   ├── assets/
│   ├── hash.php
│   └── index.php
├── bootstrap.php
├── .env.example
├── .gitignore
├── README.md
└── ...
```

---

## 🚀 Instalación local (XAMPP)

### Requisitos

- XAMPP con Apache y MySQL activos
- PHP 8+
- Navegador moderno

### Pasos

1. Coloca la carpeta en:
   ```text
   C:\xampp\htdocs\neptuno
   ```

2. Crea la base de datos en phpMyAdmin (`http://localhost/phpmyadmin`):
   - Nombre recomendado: `neptuno`

3. Importa el contenido del archivo:
   ```text
   neptuno/database/seed.sql
   ```

4. Verifica la configuración de conexión en `config/app.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'neptuno');
   define('DB_USER', 'root');
   define('DB_PASS', 'sqladmin');
   ```

5. Abre la app en:
   ```text
   http://localhost/neptuno/public/index.php
   ```

---

## 👤 Credenciales de prueba

| Rol | Email | Contraseña |
|-----|-------|-----------|
| Administrador | admin@neptuno.com | Demo123! |
| Operador | operador@neptuno.com | Demo123! |
| Transportista | transportista@neptuno.com | Demo123! |

---

## 🧭 Mapa de rutas del proyecto

### Rutas públicas

- `http://localhost/neptuno/public/index.php`  → Redirección principal a login
- `http://localhost/neptuno/app/views/auth/login.php`  → Inicio de sesión
- `http://localhost/neptuno/app/views/auth/registro.php`  → Registro de usuarios
- `http://localhost/neptuno/app/views/seguimiento/index.php`  → Portal público de rastreo
- `http://localhost/neptuno/app/views/soporte/index.php`  → Soporte y contacto

### Rutas internas / protegidas

- `http://localhost/neptuno/app/views/dashboard/index.php`  → Dashboard principal
- `http://localhost/neptuno/app/views/pedidos/index.php`  → Gestión de pedidos
- `http://localhost/neptuno/app/views/clientes/index.php`  → Gestión de clientes
- `http://localhost/neptuno/app/views/envios/index.php`  → Gestión de envíos
- `http://localhost/neptuno/app/views/transportistas/index.php`  → Gestión de transportistas
- `http://localhost/neptuno/app/views/evidencias/index.php`  → Evidencias de entregas
- `http://localhost/neptuno/app/views/reportes/index.php`  → Reportes del sistema
- `http://localhost/neptuno/app/views/soporte/admin.php`  → Panel de soporte administrativo

### Controladores relevantes

- `app/controllers/AuthController.php` → Login, registro y logout
- `app/controllers/PedidoController.php` → CRUD de pedidos
- `app/controllers/ClienteController.php` → CRUD de clientes
- `app/controllers/EnvioController.php` → CRUD de envíos
- `app/controllers/TransportistaController.php` → CRUD de transportistas
- `app/controllers/EvidenciaController.php` → Subida y gestión de evidencia

---

## 🔐 Seguridad básica implementada

- ✅ CSRF en formularios principales
- ✅ Sanitización con `htmlspecialchars`
- ✅ Hash bcrypt para contraseñas
- ✅ Inicio de sesión seguro con `session_regenerate_id()`
- ✅ Headers HTTP de seguridad
- ✅ Redirecciones por sesión y permisos
- ✅ Evita acciones críticas por GET

---

## 📌 Estado para portafolio

Este proyecto está en una etapa sólida para ser presentado como demo de portafolio porque ya cuenta con:

- flujo real de autenticación
- dashboard funcional
- módulos de negocio completos
- estructura ordenada por carpetas
- configuración centralizada
- documentación básica para ejecución local

Lo que aún puede mejorarse para dejarlo más premium es:

- pulido visual extra en módulos no prioritarios
- validaciones más estrictas por formulario
- más consistencia en rutas y nombres
- refinamiento de reportes y UX
- preparación de capturas finales para GitHub

---

## 👨‍💻 Autor

Proyecto desarrollado como demo de aplicación logística con enfoque de portafolio profesional.

---

## 📄 Licencia

MIT License — libre para usar y modificar.
