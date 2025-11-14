<?php
// Este archivo muestra el formulario para crear un nuevo usuario.
// Solo pueden acceder los usuarios con sesión iniciada (por ejemplo, un admin).
// Desde aquí se envían los datos al controlador para guardarlos en la base de datos.

include_once __DIR__ . '/../includes/comprobarSesion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Enlazamos la hoja de estilos del panel -->
    <link rel="stylesheet" href="../includes/styles.css">
    <title>Registro usuario</title>
</head>
<body>

<?php
// Incluye la cabecera del dashboard
include __DIR__ . '/../includes/cabeceraDashboard.php'; 

// Si venimos de un intento anterior con errores, guardamos los datos para no perderlos
$nombre      = $_POST['nombre']     ?? '';
$user        = $_POST['user']       ?? '';
$perfil      = $_POST['perfil']     ?? '';
$contrasena  = $_POST['contrasena'] ?? '';
?>

<section class="section_admin">
    <!-- Formulario para crear un usuario nuevo -->
    <form action="../controlador/UsuarioControlador.php?accion=crear" method="post">

        <h2>Formulario de Registro</h2>

        <!-- Campo para escribir el nombre completo -->
        <div class="campo">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre"
                   value="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <!-- Campo para el nombre de usuario (login) -->
        <div class="campo">
            <label for="user">Usuario:</label>
            <input type="text" id="user" name="user"
                   value="<?= htmlspecialchars($user, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <!-- Desplegable para seleccionar el tipo de usuario -->
        <div class="campo">
            <label for="perfil">Perfil</label>
            <select id="perfil" name="perfil" required>
                <option value="" <?= $perfil==='' ? 'selected disabled' : '' ?>>Seleccione un perfil</option>
                <option value="Admin"       <?= $perfil==='Administrador' ? 'selected' : '' ?>>Administrador</option>
                <option value="Profesor"    <?= $perfil==='Profesor' ? 'selected' : '' ?>>Profesor</option>
                <option value="Estudiante"  <?= $perfil==='Estudiante' ? 'selected' : '' ?>>Estudiante</option>
            </select>
        </div>

        <!-- Campo para escribir la contraseña -->
        <div class="campo">
            <label for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena"
                   value="<?= htmlspecialchars($contrasena, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <!-- Botón para enviar el formulario -->
        <div class="campo-boton">
            <button type="submit">Enviar</button>
            <button type="button" class="btn-cancelar" onclick="window.location.href='../index.php'">Cancelar</button>
        </div>


    </form>
</section>

<!-- Pie de página del panel -->
<?php include __DIR__ . '/../includes/pie.html'; ?>

</body>
</html>
