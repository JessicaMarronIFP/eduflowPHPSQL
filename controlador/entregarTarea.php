<?php

/*
 * Este script procesa el formulario de entrega de tareas por parte del alumno.
 * 
 * Funcionalidad general:
 *  - Comprueba que la petición sea POST (para evitar accesos directos por URL).
 *  - Obtiene los datos del formulario y del usuario autenticado.
 *  - Valida que todos los campos requeridos estén completos.
 *  - Inserta la entrega en la base de datos (tabla 'tareas') con la fecha actual.
 *  - Usa mensajes flash en la sesión para mostrar el resultado (éxito o error).
 *  - Redirige siempre de vuelta a index.php tras procesar la acción.
 * 
 * Acceso:
 *  Solo debe ejecutarse por usuarios autenticados (normalmente alumnos).
 */


// Inicia o reanuda la sesión actual (necesario para acceder a $_SESSION)
session_start();

// Incluimos el archivo de la clase BaseDatos, que permite ejecutar consultas SQL
require_once __DIR__ . '/../modelo/BaseDatos.php';

// Función auxiliar para crear mensajes flash
function flash($type, $text) {
    // Guarda el tipo y el texto del mensaje dentro de la sesión
    $_SESSION['flash'] = ['type' => $type, 'text' => $text];
}

// Verificamos que el método de la petición sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Si no es POST, mostramos un mensaje de error y redirigimos al inicio
    flash('error', 'Petición no válida.');
    header('Location: ../index.php');
    exit;
}

// Obtenemos los datos del formulario y de la sesión
$nombreAlumno   = $_SESSION['nombre_completo'] ?? $_SESSION['nombre'] ?? $_SESSION['usuario'] ?? '';
$nombre_tarea   = trim($_POST['nombre_tarea']    ?? '');
$asignatura     = trim($_POST['asignatura']      ?? '');
$nombreProfesor = trim($_POST['nombre_profesor'] ?? '');

// Validamos que no falte ningún campo obligatorio
$errores = [];
if ($nombre_tarea   === '') $errores[] = 'Falta el nombre de la tarea.';
if ($asignatura     === '') $errores[] = 'Falta la asignatura.';
if ($nombreProfesor === '') $errores[] = 'Falta el nombre del profesor.';
if ($nombreAlumno   === '') $errores[] = 'No se pudo determinar el alumno.';

// Si hay errores, los mostramos con un mensaje flash y redirigimos al inicio
if ($errores) {
    flash('error', implode(' ', $errores)); // Junta los errores en una sola cadena
    header('Location: ../index.php');
    exit;
}

// Si todo está correcto, preparamos la consulta para insertar la nueva tarea
$sql = "INSERT INTO tareas
        (nombre_tarea, asignatura, nombre_profesor, nombre_alumno, fecha_entrega, mensaje_profesor, archivo_entrega)
        VALUES (?,?,?,?, NOW(), NULL, NULL)";

// Ejecutamos la inserción con los valores del formulario
$ok = BaseDatos::consultaInsercion($sql, $nombre_tarea, $asignatura, $nombreProfesor, $nombreAlumno);

// Si la inserción fue exitosa, mostramos un mensaje de confirmación
if ($ok) {
    flash('success', 'Entrega registrada correctamente.');
} else {
    // Si algo falla, mostramos un mensaje de error
    flash('error', 'No se pudo guardar la entrega en la base de datos.');
}

// En ambos casos, redirigimos al usuario de nuevo al inicio
header('Location: ../index.php');
exit;
