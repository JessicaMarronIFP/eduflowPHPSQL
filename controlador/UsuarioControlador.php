<?php
/*
 * Controlador sencillo para gestionar usuarios (listar, crear, editar y eliminar).
 * Orquesta las llamadas al modelo BaseDatos y carga las vistas correspondientes.
 * Incluye un "router" básico por parámetro GET (?accion=...).
 * Flujo:
 *   - listar: lee usuarios y carga la vista de listado.
 *   - crear: valida POST, crea usuario con hash de contraseña y redirige con JS.
 *   - editar: carga datos para edición o aplica actualización según el método.
 *   - eliminar: borra por id y redirige con mensaje.
 */


    // Incluimos el archivo de la clase BaseDatos, que permite ejecutar consultas SQL
require_once(__DIR__.'/../modelo/BaseDatos.php');

class UsuarioControlador {
    // Método estático: obtiene usuarios y carga la vista de listado
    public static function listarUsuarios(){
        // Consulta básica de lectura: trae campos principales y ordena por id descendente
        $consulta = "SELECT id_usuario, nombre_usuario, nombre_completo, perfil, fecha_alta
                     FROM usuarios
                     ORDER BY id_usuario DESC";
        // Se ejecuta la consulta
        $usuarios = BaseDatos::consultaLectura($consulta);
        // Carga la vista que mostrará la tabla/listado de usuarios
        include __DIR__.'/../vista/listarUsuarios.php';
    }

    // Carga un usuario por id para presentar el formulario de edición
    public static function cargarUsuario($id){
        $consulta = "SELECT id_usuario, nombre_usuario, nombre_completo, perfil, fecha_alta
                     FROM usuarios
                     WHERE id_usuario = ?";
        // Se pasa el id como parámetro; se castea a int por seguridad
        $resultado = BaseDatos::consultaLectura($consulta, (int)$id);
        // Si hay resultado, tomamos la primera fila; si no, null
        $usuario = $resultado ? $resultado[0] : null;
        // Carga la vista del formulario de edición (usará $usuario)
        include __DIR__.'/../vista/formularioEditarUsuario.php';
    }

    // Crear usuario: genera hash de contraseña y guarda en la BBDD
    public static function crearUsuario($nombre_usuario, $nombre_completo, $contrasena_plana, $perfil){
        // Se usa password_hash con el algoritmo por defecto (actualmente bcrypt)
        $hash = password_hash($contrasena_plana, PASSWORD_DEFAULT);

        // Inserta el nuevo usuario con su hash
        $consulta = "INSERT INTO usuarios (nombre_usuario, contrasena_hash, nombre_completo, perfil)
                     VALUES (?,?,?,?)";
        // Devuelve true/false según éxito de la inserción
        return BaseDatos::consultaInsercion($consulta, $nombre_usuario, $hash, $nombre_completo, $perfil);
    }

    // Actualizar usuario
    public static function actualizarUsuario($id, $nombre_usuario, $nombre_completo, $perfil, $contrasena_plana = ''){
        // Si viene una contraseña no vacía, se regenera el hash y se actualiza también ese campo
        if (isset($contrasena_plana) && $contrasena_plana !== '') {
            $hash = password_hash($contrasena_plana, PASSWORD_DEFAULT);
            $consulta = "UPDATE usuarios
                            SET nombre_usuario = ?, nombre_completo = ?, perfil = ?, contrasena_hash = ?
                         WHERE id_usuario = ?";
            return BaseDatos::consultaInsercion($consulta, $nombre_usuario, $nombre_completo, $perfil, $hash, (int)$id);
        } else {
            // Si la contraseña llega vacía, se actualizan solo los datos de perfil y nombres
            $consulta = "UPDATE usuarios
                            SET nombre_usuario = ?, nombre_completo = ?, perfil = ?
                         WHERE id_usuario = ?";
            return BaseDatos::consultaInsercion($consulta, $nombre_usuario, $nombre_completo, $perfil, (int)$id);
        }
    }

    // Elimina un usuario por id
    public static function eliminarUsuario($id){
        $consulta = "DELETE FROM usuarios WHERE id_usuario = ?";
        return BaseDatos::consultaInsercion($consulta, (int)$id);
    }
}

// ----- Router simple por parámetro GET -----
$accion = $_GET['accion'] ?? null;

switch ($accion){
    case 'listar':
        // Lista todos los usuarios
        UsuarioControlador::listarUsuarios();
        break;

    case 'crear':
        // Comprueba que la sesión/permiso esté correcto antes de crear
        include_once(__DIR__.'/../includes/comprobarSesion.php');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Recoge y limpia los datos del formulario de creación
            $nombre = trim($_POST['nombre'] ?? '');
            $user   = trim($_POST['user'] ?? '');
            $perfil = trim($_POST['perfil'] ?? '');
            $pass   = $_POST['contrasena'] ?? '';

            // Validaciones mínimas del lado servidor
            $errores = [];
            if ($nombre === '') $errores[] = 'El nombre es obligatorio.';
            if ($user   === '') $errores[] = 'El usuario es obligatorio.';
            if ($perfil === '') $errores[] = 'El perfil es obligatorio.';
            if ($pass   === '') $errores[] = 'La contraseña es obligatoria.';

            if (!$errores) {
                // Intenta crear el usuario; si todo va bien, muestra mensaje y redirige
                $ok = UsuarioControlador::crearUsuario($user, $nombre, $pass, $perfil);
                if ($ok) {
                    echo "<script>
                            alert('✅ Usuario creado correctamente');
                            window.location.href = '../vista/gestionarUsuarios.php';
                          </script>";
                    exit;
                } else {
                    // Si falla la inserción, añadimos un error general
                    $errores[] = 'Error al guardar en la base de datos.';
                }
            }

            // Si hay errores o es la primera carga tras fallo, volvemos a mostrar el formulario
            include __DIR__.'/../vista/crearUsuario.php';
            exit;

        } else {
            // Método GET: simplemente mostramos el formulario de creación
            include __DIR__.'/../vista/crearUsuario.php';
            exit;
        }
        break;

    case 'editar':
        // Debe existir un id para editar
        $id = $_GET['id'] ?? null;
        if (!$id) { 
            // Si no hay id, regresamos a la pantalla de gestión
            header("Location: ../vista/gestionarUsuarios.php");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Aplica los cambios con los datos recibidos del formulario
            UsuarioControlador::actualizarUsuario(
                $id,
                $_POST['nombre_usuario'] ?? '',
                $_POST['nombre_completo'] ?? '',
                $_POST['perfil'] ?? '',
                $_POST['contrasena'] ?? '' // si viene vacía, no actualiza el hash
            );

            // Muestra confirmación y redirige
            echo "<script>
                alert('Usuario actualizado correctamente');
                window.location.href = '../vista/gestionarUsuarios.php';
            </script>";
            exit;

        } else {
            // Si es GET, cargamos los datos para rellenar el formulario de edición
            UsuarioControlador::cargarUsuario($id);
        }
        break;

    case 'eliminar':
        // Se espera un id para borrar
        $id = $_GET['id'] ?? null;
        if ($id) {
            // Ejecuta el borrado y redirige con mensaje
            UsuarioControlador::eliminarUsuario($id);
            echo "<script>
                alert('Usuario eliminado correctamente');
                window.location.href = '../vista/gestionarUsuarios.php';
            </script>";
            exit;
        } else {
            // Si no hay id, no se puede eliminar
            echo "<script>
                alert('No se pudo eliminar el usuario');
                window.location.href = '../vista/gestionarUsuarios.php';
            </script>";
            exit;
        }

    default:
        // Acción por defecto: mostrar el listado
        UsuarioControlador::listarUsuarios();
        break;
}
