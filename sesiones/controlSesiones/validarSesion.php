<?php
/*
 * Valida los datos enviados desde el formulario de login.
 * Comprueba el usuario y la contraseña contra la base de datos.
 * Si son correctos, crea la sesión con la información del usuario.
 * Si no, redirige de nuevo al login con un mensaje de error.
 */

session_start();
require_once __DIR__ . "/../../modelo/BaseDatos.php";

// Verifica que se haya enviado el formulario correctamente (por POST)
// Si no hay usuario o contraseña, vuelve al index.
if (!isset($_POST['usuario'], $_POST['passw'])) {
    header("Location: ../../index.php");
    exit();
}

// Guardamos lo que el usuario escribió en el formulario, quitando espacios sobrantes
$login = trim((string)$_POST['usuario']);
$pass  = (string)$_POST['passw'];

// Consulta a la base de datos: buscamos el usuario por nombre de usuario.
// Solo recuperamos un registro (LIMIT 1).
$rows = BaseDatos::consultaLectura(
    "SELECT id_usuario, nombre_usuario, contrasena_hash, perfil
     FROM usuarios
     WHERE nombre_usuario = ?
     LIMIT 1",
    $login
);

// Si no se encuentra ningún usuario, redirige con error (login=false)
if (!$rows) {
    header("Location: ../../index.php?login=false");
    exit();
}

// Guardamos el resultado de la consulta (la primera fila)
$u = $rows[0];

// Comprobamos que la contraseña ingresada coincida con el hash almacenado
// en la base de datos usando password_verify().
if (!password_verify($pass, $u['contrasena_hash'])) {
    header("Location: ../../index.php?login=false");
    exit();
}

// Si todo está correcto, regeneramos el ID de sesión por seguridad
session_regenerate_id(true);

// Guardamos los datos del usuario en la sesión
$_SESSION['usuario_id'] = (int)$u['id_usuario'];
$_SESSION['usuario']    = $u['nombre_usuario'];
$_SESSION['rol']        = $u['perfil'];     // El resto del código usa 'rol'
$_SESSION['tiempo']     = time();           // Guarda el momento del login

// Creamos un mensaje flash de bienvenida
$_SESSION['flash'] = [
  'type' => 'success',
  'text' => "¡Bienvenido, {$u['nombre_usuario']}!"
];

// Redirige al index principal. Según el rol, allí se mostrará el dashboard
// correspondiente (admin, profesor o estudiante).
header("Location: ../../index.php");
exit();
?>
