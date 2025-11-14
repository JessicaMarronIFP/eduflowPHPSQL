<!-- 
  En caso de no tener una sesión iniciada o que haya caducado,
  se muestra este formulario de acceso (login).
-->

<div class="acceso">
  
  <h2>ACCESO</h2>

  <!-- 
    Formulario que envía los datos al archivo 
    sesiones/controlSesiones/validarSesion.php 
    mediante el método POST.
    Ese archivo será el encargado de comprobar 
    si el usuario y la contraseña son correctos.
  -->
    
  <form action="sesiones/controlSesiones/validarSesion.php" method="post">

    <?php 
      // Si en la URL viene el parámetro "login=false",
      // significa que el intento de inicio de sesión anterior falló.
      // En ese caso, se muestra un mensaje de error en rojo.
      if(isset($_GET['login'])){
        if($_GET['login']=='false'){
          echo '<div style="color:red;">¡Usuario o contraseña incorrectos!</div>';
        }
      }
    ?>

    <!-- Campo para introducir el nombre de usuario -->
    <div class="campo">
      <label for="usuario">Usuario</label>
      <input type="text" id="usuario" name="usuario">
    </div>

    <!-- Campo para introducir la contraseña -->
    <div class="campo">
      <label for="contrasena">Contraseña</label>
      <input type="password" id="contrasena" name="passw">
    </div>

    <!-- Botón para enviar el formulario -->
    <div class="campo-boton">
      <button type="submit">Enviar</button>
    </div>
  </form>
</div>
