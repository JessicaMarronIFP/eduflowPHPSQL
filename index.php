<?php 
/* ============================================================
   Controla el inicio de sesión, la carga del dashboard y 
   muestra mensajes flash
   ============================================================ */
   
session_start(); ?> <!-- Inicia la sesión para poder usar variables de sesión -->

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
  <title>EduFlow tu agenda Escolar</title>
  <link rel="stylesheet" href="includes/styles.css">
</head>
<body>

<?php
// Si el usuario no está logeado (no existe la variable de sesión 'usuario')
if (!isset($_SESSION['usuario'])):
    // Se incluyen los archivos del index público
    include 'includes/cabecera.html';
    include 'includes/login.php';
    include 'includes/pie.html';
else:
    // Si está logeado, se carga el controlador principal
    require_once __DIR__ . '/controlador/controladorXML.php';

    // Tiempo máximo de sesión: 30 minutos
    $tiempo_maximo = 30 * 60;

    // Si el tiempo transcurrido supera el máximo permitido
    if (time() - $_SESSION['tiempo'] > $tiempo_maximo) {
        // Se eliminan los datos de sesión
        session_unset();
        session_destroy();
        // Se redirige al index para volver a iniciar sesión
        header("Location: index.php");
        exit();
    }

    // Se actualiza el tiempo de sesión
    $_SESSION['tiempo_inicio'] = time();

    // Se incluye la cabecera del panel
    include_once 'includes/cabeceraDashboard.php';
?>

<!-- FLASH GLOBAL (mensaje temporal que aparece en el centro de la pantalla, por ejemplo éxito o error) -->
<?php if (isset($_SESSION['flash'])): 
      $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div id="toast-flash" style="
      position:fixed; left:50%; top:50%; transform:translate(-50%,-50%);
      z-index:9999; min-width:280px; max-width:480px;
      padding:20px 28px; border-radius:12px;
      text-align:center; font-size:1.1rem; line-height:1.5;
      color:#fff; font-family:system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
      background:<?= ($f['type']==='success' ? '#2e7d32' : '#c62828') ?>;
      box-shadow:0 6px 20px rgba(0,0,0,0.25);
      animation: fadeInOut 3s ease forwards;">
    <!-- Texto del mensaje  -->
    <?= htmlspecialchars($f['text'], ENT_QUOTES, 'UTF-8') ?>
  </div>

  <!-- Animación del mensaje -->
  <style>
    @keyframes fadeInOut {
      0%   {opacity: 0; transform: translate(-50%, -60%);}
      10%  {opacity: 1; transform: translate(-50%, -50%);}
      90%  {opacity: 1; transform: translate(-50%, -50%);}
      100% {opacity: 0; transform: translate(-50%, -40%);}
    }
  </style>
<?php endif; ?>
<!-- FIN DEL MENSAJE FLASH -->

<?php
    // Si el usuario es profesor y ha accedido a la gestión de tareas
    if (($_GET['page'] ?? '') === 'gestion_tareas' && ($_SESSION['rol'] ?? '') === 'profesor') {
        // Se carga el controlador del profesor
        require __DIR__ . '/controlador/controladorProfesor.php';
    } else {
        // En cualquier otro caso, se muestra el dashboard normal según el rol
        $rol = $_SESSION['rol'];  // Se obtiene el rol (alumno o profesor)
        $controlador = new ControladorXML(); // Se crea un objeto del controlador principal
        $controlador->dashboardUsuario($rol); // Se llama al método que genera el dashboard
    }

    // Se incluye el pie de página
    include "includes/pie.html";
endif;
?>
</body>
</html>
