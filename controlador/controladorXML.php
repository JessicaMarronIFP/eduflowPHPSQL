<?php
// Incluimos el archivo del modelo que se encarga de trabajar con los datos XML
require_once 'modelo/modeloXML.php';

// Definimos la clase ControladorXML, que actúa como intermediario
// entre la parte lógica (modelo) y la parte visual (vista)
class ControladorXML {
    private $modelo;

    // Constructor: se ejecuta automáticamente al crear un objeto de esta clase
    public function __construct() {
        // Creamos una instancia del modelo para poder acceder a sus métodos
        $this->modelo = new modeloXML();
    }

    // Método que muestra el dashboard correspondiente al tipo de usuario
    // Recibe el ROL del usuario
    public function dashboardUsuario($rol) {
        // Convertimos el rol a minúsculas para evitar problemas de mayúsculas/minúsculas
        $rol = strtolower((string)$rol);

        // Usamos un switch para decidir qué vista cargar según el rol del usuario
        switch ($rol) {
            case 'admin':
                // Si el usuario es administrador, se carga su panel principal
                include 'vista/dashboardAdmin.php';
                break;

            case 'estudiante':
                // Si el usuario es estudiante, obtenemos la lista de clases del modelo
                $clases = $this->modelo->obtenerClases();
                // Luego se carga la vista del dashboard del estudiante
                include 'vista/dashboardEstudiante.php';
                break;

            case 'profesor':
                // Si el usuario es profesor, también se obtienen las clases
                $clases = $this->modelo->obtenerClases();
                // Y se carga la vista correspondiente al profesor
                include 'vista/dashboardProfesor.php';
                break;

            default:
                // Si el rol no coincide con ninguno de los anteriores (por ejemplo, usuario no autorizado),
                // se eliminan los datos de la sesión por seguridad
                session_unset();
                session_destroy();
                // Y se redirige al usuario al index de la aplicación
                header("Location: index.php");
                exit();
        }
    }
}
?>
