<?php
session_start();

// Limpiar las variables de sesion
$_SESSION = [];

// Eliminar la cookie de sesion
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 3600,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Destruir la sesion
session_destroy();

// Volver a la pagina de acceso
header('Location: login.php');
exit;
