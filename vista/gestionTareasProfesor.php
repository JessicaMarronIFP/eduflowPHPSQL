<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de tareas entregadas</title>
  <link rel="stylesheet" href="/eduFlow/includes/styles.css">

  <style>
    /* Estilos generales del cuerpo de la página */
    body {font-family: Arial, sans-serif; background-color: #f8f9fa; margin: 0; padding: 0;}
    header h1 {margin: 0; font-size: 1.5rem;}
    main {max-width: 900px; margin: 30px auto; background: white; padding: 25px 35px; border-radius: 12px; box-shadow: 0 0 10px rgba(0,0,0,0.1);}
    h2 {text-align: center; color: #333; margin-bottom: 20px;}
    .tarea-box {border: 1px solid #ddd; border-radius: 10px; padding: 15px 20px; margin-bottom: 20px; background: #fdfdfd; transition: box-shadow 0.3s ease;}
    .tarea-box:hover {box-shadow: 0 2px 10px rgba(0,0,0,0.08);}
    textarea {width: 100%; resize: vertical; margin-top: 6px; font-family: inherit; font-size: 0.95rem; padding: 6px;}
    button {background-color: #1e88e5; color: white; border: none; border-radius: 6px; padding: 6px 14px; cursor: pointer; font-size: 0.9rem; margin-top: 8px;}
    button:hover {background-color: #1565c0;}
    footer {text-align: center; color: #666; font-size: 0.85rem; padding: 15px 0; margin-top: 40px; border-top: 1px solid #ddd;}
    .volver {display: inline-block; margin-top: 20px; color: #1e88e5; text-decoration: none;}
    .volver:hover {text-decoration: underline;}

  </style>
</head>
<body>

<div class="topbar-profesor">
  <!-- Calendario inactivo -->
  <button class="gcalendario"
          onclick="window.location.href='/eduFlow/index.php'">
    Gestión de calendario
  </button>

  <!-- Tareas activa -->
  <button class="gtareas active"
          onclick="window.location.href='/eduFlow/index.php?page=gestion_tareas'">
    Gestión de tareas
  </button>
</div>




  <!-- Contenido principal -->
  <main>
    <section class="section_profesor">
      <h2>Gestión de tareas entregadas</h2>

      <!-- Comprobamos si hay tareas entregadas -->
      <?php if (empty($tareasEntregadas)): ?>
        <p style="text-align:center;color:#777;">No hay tareas entregadas todavía.</p>
      <?php else: ?>

        <!-- Recorremos cada tarea entregada -->
        <?php foreach ($tareasEntregadas as $t): ?>
  <div class="tarea-box">
    <!-- Nombre de la tarea y asignatura -->
    <p><strong><?= htmlspecialchars($t['nombre_tarea']) ?></strong> — <?= htmlspecialchars($t['asignatura']) ?></p>
    <!-- Nombre del alumno -->
    <p>Alumno: <strong><?= htmlspecialchars($t['nombre_alumno']) ?></strong></p>
    <!-- Fecha en que fue entregada -->
    <p>Entregada: <?= htmlspecialchars($t['fecha_entrega']) ?></p>

    <!-- Formulario para que el profesor deje un mensaje de corrección -->
    <!-- acción correcta: ruta absoluta -->
    <form action="/eduFlow/controlador/controladorProfesor.php" method="post">            
      <!-- ID oculto de la tarea -->
      <input type="hidden" name="id_tarea" value="<?= (int)$t['id_tarea'] ?>">

      <!-- Campo de texto para escribir el mensaje -->
      <label for="m_<?= (int)$t['id_tarea'] ?>">Mensaje de corrección:</label><br>

      <textarea id="m_<?= (int)$t['id_tarea'] ?>"
                name="mensaje_profesor"
                rows="3"><?= isset($t['mensaje_profesor']) ? htmlspecialchars($t['mensaje_profesor']) : '' ?></textarea><br>

      <!-- Botón para guardar el mensaje -->
      <button type="submit">Guardar mensaje</button>
    </form>
  </div>
<?php endforeach; ?>

      <?php endif; ?>

      <!-- Enlace para regresar al panel principal -->
      <div style="text-align:center;">
        <a href="index.php" class="volver">← Volver al panel</a>
      </div>
    </section>
  </main>

  <!-- Pie de página -->
  <footer>
    &copy; <?= date('Y') ?> Plataforma de Gestión Académica · Profesor
  </footer>

</body>
</html>
