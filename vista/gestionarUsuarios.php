<?php
// Comprobamos si no hay una sesión activa
if (session_status() === PHP_SESSION_NONE) {
    // Si no existe una sesión iniciada, la iniciamos
    session_start();
}
?>
<!-- Enlazamos la hoja de estilos CSS para darle formato a la página -->
<link rel="stylesheet" href="/eduFlow/includes/styles.css">

<?php
// Incluimos la cabecera del dashboard
include __DIR__ . '/../includes/cabeceraDashboard.php';

// Definimos la acción que se va a realizar, en este caso "listar"
$_GET['accion'] = 'listar';

// Cargamos el controlador de usuarios, que se encargará de ejecutar la acción anterior
require_once __DIR__ . '/../controlador/UsuarioControlador.php';

// Incluimos el pie de página (footer) del sitio
include __DIR__ . '/../includes/pie.html';
?>
