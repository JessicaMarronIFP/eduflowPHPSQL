<?php 
/*

 * Esta página muestra el formulario para editar los datos de un usuario.
 * Recibe la variable $usuario desde el método UsuarioControlador::cargarUsuario().
 * Permite cambiar el nombre de usuario, nombre completo, perfil y contraseña (opcional).
 * Si la contraseña se deja vacía, el sistema mantiene la anterior.
 */
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Editar Usuario</title>

<!-- Estilos sencillos para el formulario -->
<style>
body{
    font-family:sans-serif;
    margin:20px;
    background:#fafafa;
}
form{
    max-width:420px;
    margin:auto;
    background:white;
    padding:20px;
    border:1px solid #ccc;
    border-radius:8px;
}
label{
    display:block;
    margin-top:10px;
    font-weight:bold;
}
input,select{
    width:100%;
    padding:8px;
    margin-top:4px;
    border:1px solid #ccc;
    border-radius:5px;
}
small{
    color:#666;
}
.btn{
    margin-top:15px;
    padding:8px 12px;
    border:1px solid #444;
    border-radius:5px;
    text-decoration:none;
    color:black;
}
.btn:hover{
    background:#eee;
}
h2{
    text-align:center;
}
</style>
</head>
<body>


<!-- Enlace para volver al listado general -->
<a class="btn" href="../vista/gestionarUsuarios.php">⬅ Volver</a>

<!-- Formulario con los datos del usuario -->
<form method="post" action="../vista/editarUsuario.php?id=<?= urlencode($usuario['id_usuario'] ?? '') ?>">
  
  <!-- ID del usuario, oculto para el envío -->
  <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($usuario['id_usuario'] ?? '') ?>">

  <!-- Campo: nombre de usuario -->
  <label>Nombre de usuario</label>
  <input name="nombre_usuario" required value="<?= htmlspecialchars($usuario['nombre_usuario'] ?? '') ?>">

  <!-- Campo: nombre completo -->
  <label>Nombre completo</label>
  <input name="nombre_completo" required value="<?= htmlspecialchars($usuario['nombre_completo'] ?? '') ?>">

  <!-- Desplegable con el perfil del usuario -->
  <label>Perfil</label>
  <select name="perfil" required>
    <?php
      // Array con los posibles perfiles del sistema
      $perfiles = ['admin','profesor','alumno'];
      $valor = $usuario['perfil'] ?? '';

      // Recorremos los perfiles y marcamos como seleccionado el actual
      foreach ($perfiles as $p) {
        $sel = ($p === $valor) ? 'selected' : '';
        echo "<option value=\"".htmlspecialchars($p)."\" $sel>".htmlspecialchars(ucfirst($p))."</option>";
      }
    ?>
  </select>

  <!-- Campo: nueva contraseña (opcional) -->
  <label>Nueva contraseña (opcional)</label>
  <input type="password" name="contrasena" placeholder="Deja vacío para no cambiar">
  <small>Si la dejas vacía, se mantiene el hash actual.</small>

  <!-- Botón para enviar los cambios -->
  <button class="btn" type="submit">Guardar cambios</button>
</form>

</body>
</html>
