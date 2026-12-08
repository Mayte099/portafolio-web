<?php
// Inicia la sesión si aún no está activa para poder acceder a ella y cerrarla
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Obtiene el nombre de la cookie de sesión (por lo general PHPSESSID)
$nombreSesion = session_name();

// Obtiene los parámetros actuales de la cookie (ruta, dominio, seguridad, etc.)
$params = session_get_cookie_params();

// Vacía el arreglo $_SESSION en memoria y limpia las variables registradas
$_SESSION = [];
session_unset();

// Destruye los datos de la sesión almacenados en el servidor
session_destroy();

// Borra la cookie de sesión en el navegador usando los parámetros originales
setcookie(
    $nombreSesion,
    '',
    time() - 42000,
    $params['path'],
    $params['domain'],
    $params['secure'],
    $params['httponly']
);

// Refuerza el borrado de la cookie en la raíz '/' y en '/portafolio/' por si se creó en alguna de esas rutas
setcookie($nombreSesion, '', time() - 42000, '/');
setcookie($nombreSesion, '', time() - 42000, '/portafolio/');

// Evita que el navegador guarde en caché la página anterior tras cerrar sesión
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Redirige al inicio del portafolio y detiene la ejecución del script
header("Location: index.php");
exit();