# Portafolio Web Dinámico — MGMayte

Aplicación web de portafolio personal desarrollada con arquitectura cliente-servidor en **PHP (PDO)**, **MySQL**, **HTML5**, **CSS3** y **JavaScript**. Incluye sistema de registro e inicio de sesión, control de acceso basado en roles (administrador y usuario estándar), gestión de usuarios en tiempo real y protección de descarga de archivos según el estado de sesión.

## Despliegue en Producción

* **URL Pública:** [https://portafoliomayte.infinityfree.me](https://portafoliomayte.infinityfree.me)
* **Alojamiento:** InfinityFree (con certificado SSL/TLS activo mediante HTTPS)
* **Repositorio:** [https://github.com/Mayte099/portafolio-web](https://github.com/Mayte099/portafolio-web)

---

## Características Principales

* **Diseño Responsivo:** Interfaz adaptable a escritorio y dispositivos móviles mediante CSS3 y menú de navegación interactivo.
* **Autenticación y Sesiones:** Registro de usuarios nuevos (`id_rol = 2`, `estado = 1`), inicio de sesión con validación de estado activo/inactivo y cierre seguro de sesión con limpieza de cookies (`destruirsesion.php`).
* **Control de Acceso Basado en Roles (RBAC):**
  * **Administrador (`id_rol = 1`):** Acceso al panel administrativo (`admin.php`) para visualizar usuarios paginados, editar datos y activar o desactivar cuentas (`cambiar_estado.php`).
  * **Usuario Estándar (`id_rol = 2`):** Acceso a las secciones del portafolio y habilitación de descarga de recursos (CV y actividades).
  * **Visitante sin sesión:** Bloqueo preventivo de descargas directas mediante validación en el DOM y ventana modal de advertencia.
* **Seguridad en Base de Datos:** Conexión mediante **PDO (PHP Data Objects)** con consultas preparadas (`prepare` / `execute`) y cifrado de contraseñas (`password_hash` / `password_verify`).

---

## Stack Tecnológico

* **Frontend:** HTML5, CSS3, JavaScript (Vanilla JS)
* **Backend:** PHP 8+ con extensión `pdo_mysql`
* **Base de Datos:** MySQL / MariaDB (`utf8mb4`)
* **Entorno Local:** Laragon (Windows)
* **Producción:** InfinityFree (Linux / Apache)

---

## Estructura del Proyecto

```text
portafolio-web/
├── actividades/          # Archivos y evidencias descargables (requieren sesión)
├── css/                  # Hojas de estilo principales y diseño responsivo
├── imagenes/             # Recursos gráficos del portafolio
├── js/                   # Lógica de menú móvil, modales y bloqueo de descargas
├── admin.php             # Panel de administración de usuarios (solo rol 1)
├── cambiar_estado.php    # Controlador para activar/desactivar cuentas
├── conexion.php          # Configuración de conexión PDO a MySQL
├── destruirsesion.php    # Cierre de sesión y expiración de cookie
├── index.php             # Vista principal del portafolio
├── login.php             # Formulario y procesamiento de login y registro
└── README.md             # Documentación del proyecto
