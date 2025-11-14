<!-- 
Este archivo muestra la parte del panel del estudiante donde puede acceder 
a la gestión de calendario o de tareas. 
También muestra una lista con sus clases (asignatura, día, hora y aula).
Los botones de arriba redirigen a las secciones correspondientes.
-->

<div class="topbar-profesor">
  <!-- Calendario activo -->
  <button class="gcalendario active"
          onclick="window.location.href='/eduFlow/index.php'">
    Gestión de calendario
  </button>

  <!-- Tareas inactivo -->
  <button class="gtareas"
          onclick="window.location.href='/eduFlow/index.php?page=gestion_tareas'">
    Gestión de tareas
  </button>
</div>


<script>
// Esta función se asegura de que el botón de "Gestión de tareas" funcione bien
function activarBotonTareas() {
  const boton = document.querySelector('.gtareas');
  if (!boton) return; // Si no encuentra el botón, no hace nada

  // Eliminamos el evento anterior (por si se vuelve a cargar la página desde caché)
  boton.removeEventListener('click', irAGestionTareas);

  // Le añadimos el evento para ir a la página de gestión de tareas
  boton.addEventListener('click', irAGestionTareas);
}

// Esta función redirige al usuario a la página de gestión de tareas
function irAGestionTareas() {
  window.location.href = '/eduFlow/index.php?page=gestion_tareas';
}

// Cuando el documento esté completamente cargado, activamos el botón
document.addEventListener('DOMContentLoaded', activarBotonTareas);

// También se vuelve a activar cuando el usuario vuelve atrás con el navegador (por caché)
window.addEventListener('pageshow', () => {
  activarBotonTareas();
});
</script>

<!-- 
A continuación se muestran todas las clases del estudiante.
Por cada clase se enseña la asignatura, el día, la hora y el aula donde se imparte.
-->
<div class="grid_estudiante">
<?php foreach ($clases as $clase): ?> 
    <section class="section_estudiante">
        <h3><?php echo $clase['asignatura'] ?></h3>
        <p><?php echo $clase['dia'] ?> - <?php echo $clase['hora'] ?> - Aula <?php echo $clase['aula'] ?></p>
    </section>
<?php endforeach; ?>
</div>
