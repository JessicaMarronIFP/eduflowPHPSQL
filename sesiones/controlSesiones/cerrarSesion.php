<?php
// Iniciamos la sesión para poder acceder a las variables que están guardadas en ella
session_start();
?>
<head>
    <title>WEBSITE INSTITUCIÓN PAU CASALS (Versión 6) - Gestión de preinscripciones - Cerrando sesión de usuario</title>
    <meta charset="UTF-8">
</head>
<body>
<?php
// Elimina todas las variables de sesión actuales
session_unset();

// Destruye completamente la sesión (borra el identificador y los datos)
session_destroy();

// Redirige al usuario al archivo index.php
header("Location: ../../index.php");

// Finaliza el script para asegurarse de que no se ejecuta nada más después de la redirección
exit();
?>
</body>
</html>
