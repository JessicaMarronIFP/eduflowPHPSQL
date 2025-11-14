<?php
/*
 * Este archivo se encarga de mostrar el formulario de edición de un usuario (GET)
 * y también de procesar la actualización cuando viene por POST.
 * Si es POST, redirige la lógica al controlador y no imprime HTML.
 * Si es GET, carga la cabecera, llama al controlador para traer los datos
 * y luego incluye el pie de página.
 */

// Si llega una petición POST, significa que estamos guardando cambios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Si no viene el id por GET pero sí por POST, lo copiamos para que el controlador lo tenga
    if (!isset($_GET['id']) && isset($_POST['id_usuario'])) {
        $_GET['id'] = (int) $_POST['id_usuario'];
    }
    // Indicamos la acción que debe ejecutar el controlador
    $_GET['accion'] = 'editar';

    // Enviamos el flujo al controlador
    require_once __DIR__ . '/../controlador/UsuarioControlador.php';
    exit; // Importante: no seguir imprimiendo nada después
}

// Si es GET, queremos mostrar el formulario de edición
// Comprobamos que exista un id en la URL; si no, volvemos al listado
if (!isset($_GET['id'])) {
    header('Location: gestionarUsuarios.php');
    exit;
}

// Aseguramos que la sesión esté iniciada (por si la cabecera lo necesita)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!-- Cargamos los estilos del dashboard -->
<link rel="stylesheet" href="/eduFlow/includes/styles.css">

<?php
// Cabecera con el menú y la info de la sesión
include __DIR__ . '/../includes/cabeceraDashboard.php';

// Pedimos al controlador que cargue los datos del usuario a editar
$_GET['accion'] = 'editar';
require_once __DIR__ . '/../controlador/UsuarioControlador.php';

// Pie de página del dashboard
include __DIR__ . '/../includes/pie.html';
