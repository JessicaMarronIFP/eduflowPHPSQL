<?php session_start();
//Fichero para las cabeceras despues del LOGIN
?>
<?php
//sin  logear
if (!isset($_SESSION['usuario'])){
 header("location:index.php;");
 exit();
}
$tiempo_maximo = 30 * 60; // 30 minutos
// Comprobar si la sesión ha caducado
if (time() - $_SESSION['tiempo'] > $tiempo_maximo) {
    // Destruir la sesión si ha pasado más de 30 minutos
    session_unset(); // Eliminar todas las variables de sesión
    session_destroy(); // Destruir la sesión
    header("Location:index.php"); // Redirigir al usuario al login o página que elijas
    exit();
}
// Actualizar el tiempo de inicio en cada actividad si la sesión sigue activa
$_SESSION['tiempo_inicio'] = time();
?>
