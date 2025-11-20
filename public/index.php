<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Obtiene la ruta solicitada
$ruta = $_GET['url'] ?? '';
$publicas = ['Login', 'Login/crear', 'Login/crearPrivado'];

//Si NO hay sesión y NO estamos en login, redirigir a login
if (!isset($_SESSION['usuario']) && !in_array($ruta, $publicas)) {
    header("Location: index.php?url=Login");
    exit();
}
// Incluimos el archivo de configuración
require_once '../app/config/config.php';
// Incluimos el archivo de BD
require_once '../app/core/Database.php';
// Incluimos el archivo del controlador base
require_once '../app/core/Controller.php';
// Incluimos el archivo de la app
require_once '../app/core/App.php';

// Creamos un objeto de la clase App y lo ejecutamos
$app = new App();