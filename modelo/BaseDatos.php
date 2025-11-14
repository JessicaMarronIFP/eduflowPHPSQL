<?php
/*
 * Clase estática de ayuda para gestionar la conexión a MySQL (mysqli)
 * y ejecutar consultas preparadas de inserción/actualización y de lectura.
 *
 * Funcionalidad:
 *  - Abre una única conexión usando datos de config.ini.
 *  - Ejecuta consultas preparadas con bind_param.
 *  - Devuelve true/false en inserciones/actualizaciones y arrays asociativos en lecturas.
 */

class BaseDatos{
    // Conexión compartida para toda la clase (una sola instancia)
    private static $conexion = null;

    // Crea/recupera la conexión mysqli usando config.ini
    private static function conexionBD() {
        // Lee configuración: servidor, usuario, pasw, baseDatos, (opcional) puerto
        $config = parse_ini_file(__DIR__."/../config.ini");

        // Si aún no hay conexión, la creamos
        if(self::$conexion === null){
            self::$conexion = new mysqli(
                $config['servidor'],
                $config['usuario'],
                $config['pasw'],
                $config['baseDatos'],
                isset($config['puerto']) ? (int)$config['puerto'] : 3306
            );

            // Si falla la conexión, detenemos la ejecución con un mensaje
            if(self::$conexion->connect_error){
                die("Error en la conexion: " . self::$conexion->connect_error);
            }

            // Aseguramos codificación correcta para texto y emojis
            self::$conexion->set_charset('utf8mb4');
        }

        return self::$conexion;
    }

    // Prepara una sentencia y, si hay parámetros, los bindea
    private static function preparar($conexion, $consulta, ...$parametros) {
        $preparacion = $conexion->prepare($consulta);

        if ($parametros) {
            // Solo usamos dos tipos:
            //  - 'i' para enteros
            //  - 's' para todo lo demás (incluye null y texto para evitar errores)
            $tipos = '';
            $valores = [];

            foreach ($parametros as $p) {
                if (is_int($p)) {
                    $tipos .= 'i';
                    $valores[] = $p;
                } else {
                    // Todo lo demás (strings, null, etc.)
                    $tipos .= 's';
                    $valores[] = $p;
                }
            }

            // Enlazamos los parámetros con sus tipos detectados
            $preparacion->bind_param($tipos, ...$valores);
        }



        return $preparacion;
    }

    // Ejecuta INSERT/UPDATE/DELETE (o cualquier no-SELECT)
    public static function consultaInsercion($consulta, ...$parametros){
        $conexion    = self::conexionBD();
        $preparacion = self::preparar($conexion, $consulta, ...$parametros);

        // Si la ejecución va bien devolvemos true, si no, false
        if ($preparacion->execute()){
            return true;
        } else {
            return false;
        }
    }

    // Ejecuta SELECT y devuelve todas las filas como array asociativo (o null si no hay)
    public static function consultaLectura($consulta, ...$parametros){
        $conexion    = self::conexionBD();
        $preparacion = self::preparar($conexion, $consulta, ...$parametros);

        $preparacion->execute();
        $resultado = $preparacion->get_result(); // requiere mysqlnd

        if ($resultado->num_rows > 0){
            return $resultado->fetch_all(MYSQLI_ASSOC);
        } else {
            return null;
        }
    }

    // Cierra la conexión compartida
    public static function cerrarConexion(){
        if(self::$conexion != null){
            self::$conexion->close();
            self::$conexion = null;
        }
    }

    // Devuelve tareas ordenadas por fecha de entrega descendente
    public static function obtenerTareasEntregadas() {
        $sql = "SELECT * FROM tareas ORDER BY fecha_entrega DESC";
        return self::consultaLectura($sql);
    }
}
?>
