# 🥤 Fancy Italian Soda - Tienda Online & Sistema de Gestión Integral

Aplicación web profesional para la venta, personalización y administración de sodas artesanales italianas. Desarrollada en **PHP nativo (Vanilla PHP)** con arquitectura estricta **Modelo-Vista-Controlador (MVC)**, base de datos **MySQL (MySQLi)** con consultas preparadas, front controller unificado, diseño adaptable fiel a los mockups oficiales y sin dependencias de frameworks externos ni Composer.

---

## 📋 Requisitos del Sistema

* **Entorno de Ejecución Local:** [Laragon](https://laragon.org/) (recomendado en Windows) o cualquier pila WAMP / LAMP / XAMPP.
* **Entorno de Producción:** Servidores Linux / Hostings tipo **InfinityFree** (requiere `mod_rewrite` y respeto estricto de mayúsculas/minúsculas en nombres de carpetas).
* **Servidor Web:** Apache 2.4+ con módulo `mod_rewrite` habilitado.
* **PHP:** Versión 8.1 o superior (con extensión `mysqli` activa).
* **Motor de Base de Datos:** MySQL 8.0+ o MariaDB 10.5+ con soporte UTF-8 (`utf8mb4_unicode_ci`).
* **Navegador Web:** Google Chrome, Firefox, Edge o Safari moderno con JavaScript habilitado.

---

## 🚀 Puesta en Marcha en Laragon

1. **Ubicación del Proyecto:**
   Ubicar o clonar la carpeta del proyecto directamente en el directorio raíz de Laragon:
   ```text
   C:\laragon\www\bebidas
   ```

2. **Iniciar Servicios:**
   Abrir el panel de control de Laragon y hacer clic en **"Start All"** ("Iniciar todo") para levantar los servicios de **Apache** y **MySQL**.

3. **Direcciones de Acceso Web:**
   * URL con Virtual Host de Laragon: [http://bebidas.test/](http://bebidas.test/)
   * URL estándar local: [http://localhost/bebidas/](http://localhost/bebidas/)

---

## 🏛️ Arquitectura MVC del Proyecto

El sistema está estructurado bajo el patrón Modelo-Vista-Controlador puro:

```text
bebidas/
├── .htaccess                     # Enrutamiento central amigable vía mod_rewrite hacia index.php
├── index.php                     # Front Controller único en la raíz (lista blanca y validación HTTP)
├── Config/                       # Configuración y arranque
│   ├── .htaccess                 # Bloqueo web directo (Require all denied)
│   ├── Database.php              # Conexión MySQLi con reconexión automática
│   ├── Security.php              # CSRF, protección de sesión y helpers de escape
│   ├── bootstrap.php             # Autoloader PSR-4 simple y resolución de base_url / base_path
│   ├── contacto.php              # Información comercial de la tienda
│   └── nivel_cliente.php         # Algoritmo de puntos y niveles de clientes
├── Controllers/                  # Controladores (heredan de Controller.php)
│   ├── Controller.php            # Controlador base (render, requireLogin, requireAdmin, requireClient)
│   ├── HomeController.php        # Landing page (index) y página Nosotros
│   ├── AuthController.php        # Login, registro, logout y OAuth Google
│   ├── DashboardController.php   # Dashboards inteligentes por rol (admin y cliente)
│   ├── CatalogoController.php    # Catálogo público y navegación por categorías
│   ├── ProductoController.php    # CRUD de productos y endpoints AJAX
│   ├── PedidoController.php      # Vista de pedidos, emisión de tickets y cambio de estado
│   ├── InventarioController.php  # Control de stock, insumos y auditoría de movimientos
│   ├── FavoritoController.php    # Vista y gestión de favoritos (toggle, agregar, eliminar)
│   ├── PerfilController.php      # Edición de perfil, cambio de contraseña y avatars
│   ├── ClienteController.php     # Directorio y métricas de clientes (solo admin)
│   ├── ReporteController.php     # Métricas financieras y gráficos de ventas (solo admin)
│   ├── ContactoController.php    # Recepción y lectura de mensajes de contacto
│   └── ErrorController.php       # Manejo de error 404 Not Found
├── Models/                       # Modelos con consultas SQL preparadas (sin HTML)
│   ├── .htaccess                 # Bloqueo web directo (Require all denied)
│   ├── Usuario.php               # Búsqueda, conteos y autenticación de usuarios
│   ├── Cliente.php               # Directorio, compras y métricas comparativas
│   ├── Producto.php              # Catálogo, control de stock y filtros
│   ├── Categoria.php             # Categorías activas y conteos
│   ├── Pedido.php                # Transacciones de compra, estados y tickets
│   ├── Inventario.php            # Insumos de bodega y conteo de alertas
│   ├── Favorito.php              # Relación de favoritos por usuario
│   ├── Notificacion.php          # Centro de notificaciones para administrador
│   └── MovimientoInventario.php  # Auditoría de movimientos de stock
├── Views/                        # Vistas puras (solo HTML y variables inyectadas)
│   ├── .htaccess                 # Bloqueo web directo (Require all denied)
│   ├── index.php                 # Landing page oficial
│   ├── login.php                 # Acceso con tarjeta dividida
│   ├── register.php              # Formulario de registro de clientes
│   ├── nosotros.php              # Vista pública de la historia y valores
│   ├── catalogo.php              # Catálogo de sodas italianas
│   ├── pedidos.php               # Personalizador y creador de pedidos
│   ├── dashboard_admin.php       # Panel administrativo (gráficos SVG y pedidos)
│   ├── dashboard_cliente.php     # Panel de cliente (pedidos, puntos y nivel)
│   ├── inventario.php            # Control de stock y movimientos
│   ├── favoritos.php             # Sodas favoritas del cliente
│   ├── perfil.php                # Configuración de cuenta y avatar
│   ├── clientes.php              # Listado y métricas de clientes
│   ├── reportes.php              # Reportes de ingresos y métodos de pago
│   ├── 404.php                   # Página de error no encontrado
│   └── partials/                 # Componentes reusables
│       ├── navbar.php
│       ├── sidebar.php
│       ├── user_menu.php
│       ├── notificaciones.php    # Notificaciones inyectadas desde Controller
│       └── footer.php
├── Public/                       # Recursos estáticos públicos (CSS, JS, imágenes)
│   ├── css/                      # Hojas de estilo modulares
│   ├── js/                       # Scripts JavaScript
│   └── img/                      # Diseños de sodas, vasos y avatares
├── tests/                        # Pruebas automatizadas CLI
│   ├── .htaccess                 # Bloqueo web directo (Require all denied)
│   └── smoke.php                 # Suite de pruebas de humo sin dependencias
└── sql/                          # Scripts de base de datos
    ├── .htaccess                 # Bloqueo web directo (Require all denied)
    └── schema.sql                # Esquema DDL + DML completo
```

---

## ➕ Cómo Agregar una Ruta Nueva

Para agregar una nueva funcionalidad en el sistema, sigue estos 4 pasos:

1. **Crear o editar el Controlador (`Controllers/MiModuloController.php`):**
   ```php
   <?php
   require_once __DIR__ . '/../Config/bootstrap.php';
   require_once __DIR__ . '/Controller.php';

   class MiModuloController extends Controller {
       public function miAccion(): void {
           // Si requiere autenticación:
           $usuario = $this->requireLogin(); // o $this->requireAdmin() / $this->requireClient()

           // Obtener datos del modelo:
           $modelo = $this->model('MiModelo');
           $datos = $modelo->obtenerDatos();

           // Renderizar vista inyectando variables:
           $this->render('mi_vista', [
               'datos' => $datos,
               'usuario' => $usuario
           ]);
       }
   }
   ```

2. **Crear la Vista (`Views/mi_vista.php`):**
   ```php
   <?php
   /**
    * Vista Pura: solo presentación HTML y echo seguro
    */
   $pagina_activa = 'mi_modulo';
   ?>
   <!DOCTYPE html>
   <html lang="es">
   <head>
       <meta charset="UTF-8">
       <title>Mi Módulo - Fancy Italian Soda</title>
   </head>
   <body>
       <h1><?= htmlspecialchars($datos['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?></h1>
   </body>
   </html>
   ```

3. **Registrar la Ruta en la Lista Blanca (`index.php`):**
   Añade la ruta en el array `$rutas` especificando controlador, acción y métodos HTTP permitidos:
   ```php
   'mi-ruta' => ['MiModuloController', 'miAccion', ['GET']],
   'mi-ruta/guardar' => ['MiModuloController', 'guardar', ['POST']],
   ```

4. **Crear Alias Raíz (Opcional, para compatibilidad con URLs directas):**
   Si se requiere acceso como `mi-ruta.php`:
   ```php
   <?php
   $_GET['url'] = 'mi-ruta';
   require __DIR__ . '/index.php';
   ```

---

## 🧪 Pruebas de Humo (`tests/smoke.php`)

El proyecto cuenta con una suite de pruebas CLI sin dependencias externas para verificar la integridad de rutas, permisos y seguridad.

### Ejecución básica en consola:
```bash
php tests/smoke.php
```

### Ejecución con URL base personalizada:
```bash
php tests/smoke.php http://localhost/bebidas
# o
php tests/smoke.php http://bebidas.test
```

### Ejecución con Pruebas de Administrador (Variables de Entorno):
Para validar el flujo completo de login administrativo y páginas protegidas sin dejar contraseñas en código:

**En PowerShell (Windows):**
```powershell
$env:SMOKE_ADMIN_EMAIL="admin@soda.com"
$env:SMOKE_ADMIN_PASS="admin123"
php tests/smoke.php http://localhost/bebidas
```

**En Linux / macOS:**
```bash
SMOKE_ADMIN_EMAIL="admin@soda.com" SMOKE_ADMIN_PASS="admin123" php tests/smoke.php http://localhost/bebidas
```

### Qué valida la suite:
1. **Conectividad:** Verifica que el servidor web responda en la URL base configurada.
2. **Rutas Públicas y Compatibilidad:** Códigos 200/404 y ausencia de errores PHP (*Fatal error, Warning, Notice*), validando tanto URLs limpias como peticiones con extensión `.php`.
3. **Rutas Protegidas:** Comprueba que peticiones sin sesión activa redirijan con código 302 hacia `/login`.
4. **Seguridad de Directorios:** Comprueba que `Config/`, `Models/`, `Views/`, `sql/` y `tests/` devuelvan código **403 Forbidden**.
5. **Endpoints Fetch JSON:** Valida la respuesta estructurada de `Controllers/ProductoController.php?action=listar`.
6. **Validación de Métodos HTTP:** Valida que métodos incorrectos (ej. `POST /catalogo`) devuelvan código **405 Method Not Allowed**.
7. **Recorrido de Admin:** Autentica mediante CSRF y recorre paneles administrativos (`dashboard_admin`, `inventario`, `clientes`, `reportes`).

---

## 🌐 Requisitos para Despliegue en Producción (InfinityFree / Hosting Linux)

Al publicar el proyecto en plataformas de hosting como **InfinityFree** o cualquier servidor Linux:

1. **Sensibilidad a Mayúsculas y Minúsculas (Case Sensitivity):**
   Linux distingue mayúsculas y minúsculas en el sistema de archivos (`Views/` ≠ `views/`). Todas las carpetas están normalizadas en PascalCase (`Config/`, `Controllers/`, `Models/`, `Views/`, `Public/`). Asegúrate de que los archivos mantengan su nomenclatura exacta al transferir por FTP.

2. **Módulo `mod_rewrite` y `.htaccess`:**
   InfinityFree incluye Apache con `mod_rewrite` activado. El archivo [.htaccess](file:///c:/laragon/www/bebidas/.htaccess) en la raíz redirige automáticamente las URLs limpias y las peticiones legadas `.php` hacia el front controller `index.php?url=$1`, preservando archivos y directorios estáticos existentes (`-f` y `-d`). La raíz no requiere archivos alias adicionales.

3. **Permisos de Archivos y Carpetas:**
   * Carpetas: permisos estándar `755`.
   * Archivos PHP / estáticos: permisos `644`.
   * Carpeta de subida de imágenes (`Public/img/productos/` y `Public/img/avatars/`): debe contar con permisos de escritura para el usuario de Apache.

4. **Configuración de Conexión a Base de Datos:**
   Actualizar credenciales en `Config/Database.php` con los datos provistos por el panel de InfinityFree (host `sqlXXX.infinityfree.com`, usuario `if0_XXXXX`, contraseña y nombre de base de datos).

---

## 👥 Usuarios de Prueba y Credenciales Oficiales

Todas las contraseñas están encriptadas en la base de datos utilizando el algoritmo seguro **BCrypt** (`password_hash`).

| Rol | Nombre Completo | Correo Electrónico | Contraseña | Panel Asignado |
| :--- | :--- | :--- | :--- | :--- |
| **Administrador** | Administrador General | `admin@soda.com` | `admin123` | `dashboard_admin` / `inventario` |
| **Administradora** | Karen Galeano | `karen@sodaitaliana.com` | `admin123` | `dashboard_admin` / `inventario` |
| **Cliente** | Cliente de Prueba | `cliente@soda.com` | `cliente123` | `dashboard_cliente` / `favoritos` |
| **Cliente** | Karen Galeano | `karengaleano933@gmail.com` | `123456` | `dashboard_cliente` / `favoritos` |

---

*Proyecto desarrollado con arquitectura MVC sólida para "Fancy Italian Soda".* 🍓🇮🇹
