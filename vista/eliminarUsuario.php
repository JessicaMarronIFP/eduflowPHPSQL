<?php
// ------------------------------------------------------
// Esta página sirve solo como "puente" para eliminar un usuario
// usando el UsuarioControlador real.
// ------------------------------------------------------

if (!isset($_GET['id'])) {
    // Si no hay ID, volvemos al listado
    header('Location: gestionarUsuarios.php');
    exit;
}

// Indicamos al controlador qué acción ejecutar
$_GET['accion'] = 'eliminar';

// Cargamos el controlador (usa el id pasado por GET)
require_once __DIR__ . '/../controlador/UsuarioControlador.php';

// Después de ejecutar, redirigimos de nuevo al listado
header('Location: gestionarUsuarios.php');
exit;

