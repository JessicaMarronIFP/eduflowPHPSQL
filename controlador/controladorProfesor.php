<?php

/*
 * Este script gestiona la parte del sistema donde los profesores pueden ver 
 * las tareas entregadas por los alumnos y añadirles mensajes de retroalimentación.
 * 
 * Funcionalidad general:
 * - Verifica que el usuario tenga la sesión iniciada y que sea un profesor.
 * - Si se envía un formulario por POST, guarda el mensaje del profesor en la base de datos.
 * - Si no hay envío, muestra la lista de tareas entregadas.
 * - Usa la clase BaseDatos para hacer las consultas.
 * - Finalmente, carga la vista correspondiente (gestionTareasProfesor.php).
 * 
 * Acceso: Solo usuarios con rol "profesor".
 */



// Verifica si la sesión ya está iniciada, si no, la inicia
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Incluye el archivo que contiene la clase BaseDatos (para hacer consultas a la base de datos)
require_once __DIR__ . '/../modelo/BaseDatos.php';

// Comprobamos que el usuario tenga un rol asignado
if (!isset($_SESSION['rol'])) {
    // Si no tiene rol, lo redirigimos al inicio
    header('Location: ../index.php');
    exit;
}

// Si el rol del usuario no es "profesor", también lo redirigimos al inicio
if ($_SESSION['rol'] !== 'profesor') {
    header('Location: ../index.php');
    exit;
}

// Si el método de la solicitud es POST, significa que el profesor está intentando guardar un mensaje
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mensaje_profesor'])) {
    // Obtenemos el ID de la tarea y el mensaje enviado desde el formulario
    $id  = (int)($_POST['id_tarea'] ?? 0);
    $msg = trim($_POST['mensaje_profesor'] ?? '');

    // Validamos que los datos no estén vacíos o incorrectos
    if ($id <= 0 || $msg === '') {
        // Guardamos un mensaje temporal en la sesión (flash) para mostrar error en la siguiente página
        $_SESSION['flash'] = ['type' => 'error', 'text' => 'Datos incompletos.'];
        header('Location: ../index.php?page=gestion_tareas');
        exit;
    }

    // Preparamos la consulta para actualizar el mensaje del profesor en la tarea correspondiente
    $sql = "UPDATE tareas SET mensaje_profesor = ? WHERE id_tarea = ?";
    $ok  = BaseDatos::consultaInsercion($sql, $msg, $id);

    // Guardamos un mensaje flash según si la operación fue exitosa o no
    $_SESSION['flash'] = $ok
        ? ['type' => 'success', 'text' => 'Mensaje guardado correctamente.']
        : ['type' => 'error', 'text' => 'No se pudo guardar el mensaje.'];

    // Redirigimos al profesor de nuevo a la página de gestión de tareas
    header('Location: /eduFlow/index.php?page=gestion_tareas');
    exit;
}

// Si no hay POST, simplemente se obtiene la lista de tareas entregadas
// Obtenemos la lista de tareas entregadas directamente desde la base de datos
    $tareasEntregadas = BaseDatos::obtenerTareasEntregadas() ?? [];


// Finalmente, se carga la vista del profesor para gestionar las tareas
include __DIR__ . '/../vista/gestionTareasProfesor.php';
