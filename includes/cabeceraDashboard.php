<header class="headerEdu">
         <div class="logoEdu">
      <span class="logo-negrita">edu</span><span class="logo-cursiva">Flow</span>
    </div>
        <nav class="menu">
            <ul>
                <li><a href="/eduFlow/index.php">Inicio</a></li>
                <li><a href="#">Servicios</a></li>
                <li><a href="#">Contacto</a></li>
            </ul>
          <p class="mensajeUser">  Usuario: "<?php echo $_SESSION['usuario'];?>"&nbsp;&nbsp;&nbsp;&nbsp;Sesion iniciada a las <?php echo date("d/m/Y G:i:s",$_SESSION['tiempo']);?>&nbsp;&nbsp;&nbsp;&nbsp;<a href="/eduFlow/sesiones/controlSesiones/cerrarSesion.php">Cerrar sesión</a>

          <p>
        </nav>
    </header>

