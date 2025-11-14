<!-- 
Este bloque muestra todas las clases que tiene el estudiante con sus tareas.
Por cada clase, se enseñan los datos (asignatura, profesor, horario y aula)
y debajo aparecen las tareas correspondientes. 
Si no hay tareas, se muestra un mensaje diciendo que no hay ninguna.
Cada tarea tiene un botón para que el alumno pueda hacer la entrega.
-->

<div class="grid_estudiante">
<?php foreach ($clases as $clase): ?>
    <!-- Sección que representa una clase concreta -->
    <section class="section_estudiante">
        <!-- Nombre de la asignatura y del profesor -->
        <h3><?php echo $clase['asignatura'] ?> (<?php echo $clase['profesor'] ?>)</h3>

        <!-- Día, hora y aula donde se da la clase -->
        <p><?php echo $clase['dia'] ?> - <?php echo $clase['hora'] ?> - Aula <?php echo $clase['aula'] ?></p>

        <h4>Tareas:</h4>

        <?php
        // Usamos el modelo para obtener las tareas que tiene esa asignatura
        $tareas = $this->modelo->obtenerTareasPorClase($clase['asignatura']);

        // Si no hay tareas, mostramos un mensaje
        if (empty($tareas)) {
            echo "<p>Sin tareas asignadas.</p>";
        } else {
            // Si hay tareas, las recorremos una por una
            foreach ($tareas as $tarea) {

                // Si la tarea está marcada como urgente, se muestra en rojo
                $urgente = ($tarea['urgente'] === 'si') ? "<b style='color:#ff6347;'>(Urgente)</b>" : "";
                ?>
                
                <!-- Muestra los datos de cada tarea -->
                <div class='estudiante_tarea'>
                    <!-- Título de la tarea -->
                    <p><strong><?= htmlspecialchars($tarea['titulo']) ?></strong> <?= $urgente ?></p>

                    <!-- Descripción de lo que hay que hacer -->
                    <p><?= htmlspecialchars($tarea['descripcion']) ?></p>

                    <!-- Fecha límite de entrega -->
                    <p>Entrega: <?= htmlspecialchars($tarea['fecha_entrega']) ?></p>

                    <!-- Enlace a una imagen o información extra -->
                    <a href='assets/img/<?= rawurlencode($tarea['imagen']) ?>' target='_blank'>Información adicional</a> |

                    <!-- Formulario para entregar la tarea -->
                    <form action="controlador/entregarTarea.php" method="post" style="display:inline;">
                        <!-- Campos ocultos con la información de la tarea y la clase -->
                        <input type="hidden" name="nombre_tarea"    value="<?= htmlspecialchars($tarea['titulo'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="asignatura"      value="<?= htmlspecialchars($clase['asignatura'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="nombre_profesor" value="<?= htmlspecialchars($clase['profesor'], ENT_QUOTES, 'UTF-8') ?>">

                        <!-- Botón para enviar la tarea -->
                        <button type="submit">Entregar tarea</button>
                    </form>
                </div>
                <?php
            }
        }
        ?>
    </section>
<?php endforeach; ?>
</div>
