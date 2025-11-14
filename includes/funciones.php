<?php
/*
 * Contiene funciones auxiliares que se utilizan en diferentes partes del proyecto.
 * En este caso, se incluye una función para comprobar si las variables enviadas
 * por formulario (POST) existen y devolverlas de forma organizada.
 */

// -----------------------------------------------------------
// Comprueba si las variables principales del formulario existen.
// Devuelve un array con los valores si todo está completo
// o false si falta alguna variable.
// -----------------------------------------------------------

function comprobarVariables() {
    // Verifica si todas las variables esperadas vienen por POST
    if (isset($_POST['nombre']) && isset($_POST['user']) && isset($_POST['perfil']) && isset($_POST['contrasena'])) {

        // Si existen, las guardamos en variables locales
        $nombre = $_POST['nombre'];
        $user = $_POST['user'];
        $perfil = $_POST['perfil'];
        $contrasena = $_POST['contrasena'];

        // Indicamos que el formulario tiene contenido válido
        $contenido = true;

        // Retornamos los valores en el mismo orden que se espera en otros archivos del proyecto
        return [$nombre, $user, $perfil, $contrasena, $contenido];

    } else {
        // Si falta alguna variable, devolvemos false
        $contenido = false;
        return $contenido;
    }
}
?>
