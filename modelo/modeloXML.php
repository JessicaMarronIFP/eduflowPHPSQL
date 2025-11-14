<?php
/*
 * Modelo que carga un fichero XML y expone métodos para:
 *  - Obtener el listado de clases.
 *  - Obtener las tareas de una asignatura concreta.
 *  - Obtener una clase por id, incluyendo sus tareas asociadas.
 *  - Lanza Exception si el fichero no existe.
 */

class modeloXML {
    // Referencia al árbol XML cargado con SimpleXML
    private $xml;

    // Constructor: carga el XML desde ruta
    public function __construct($rutaXML = 'modelo/eduFlow.xml') {
        // Comprobamos que el fichero XML exista
        if (!file_exists($rutaXML)) {
            throw new Exception("Error: no se encuentra el fichero XML en $rutaXML");
        }
        // Cargamos el XML en memoria como objeto SimpleXMLElement
        $this->xml = simplexml_load_file($rutaXML);
    }

    // Devuelve todas las clases en forma de array asociativo
    public function obtenerClases() {
        $clases = [];
        // Recorremos <clases><clase ...> del XML y construimos el array
        foreach ($this->xml->clases->clase as $clase) {
            $clases[] = [
                'id'         => (string)$clase['id'],
                'asignatura' => (string)$clase->asignatura,
                'profesor'   => (string)$clase->profesor,
                'dia'        => (string)$clase->dia,
                'hora'       => (string)$clase->hora,
                'aula'       => (string)$clase->aula
            ];
        }
        // Devolvemos solo las clases (sin anidar tareas)
        return $clases;
    }

    // Devuelve todas las tareas asociadas a una asignatura concreta
    public function obtenerTareasPorClase($asignatura) {
        $tareas = [];
        // Recorremos <tareas><tarea ...> y filtramos por nombre de asignatura
        foreach ($this->xml->tareas->tarea as $tarea) {
            if ((string)$tarea->asignatura === $asignatura) {
                $tareas[] = [
                    'id'            => (string)$tarea['id'],
                    'titulo'        => (string)$tarea->titulo,
                    'descripcion'   => (string)$tarea->descripcion,
                    'fecha_entrega' => (string)$tarea->fecha_entrega,
                    'profesor'      => (string)$tarea->profesor,
                    'imagen'        => (string)$tarea->imagen,
                    'urgente'       => (string)$tarea->urgente,
                    'asignatura'    => (string)$tarea->asignatura
                ];
            }
        }
        return $tareas;
    }

    // Devuelve una clase (por id) incluyendo sus tareas
    public function obtenerClaseConTareas($idClase) {
        // Buscamos la <clase> cuyo atributo id coincida
        foreach ($this->xml->clases->clase as $clase) {
            if ((string)$clase['id'] === (string)$idClase) {
                // Tomamos la asignatura de la clase encontrada
                $asignatura = (string)$clase->asignatura;
                // Reutilizamos el método anterior para traer sus tareas
                $tareas = $this->obtenerTareasPorClase($asignatura);

                // Devolvemos la clase con todos sus datos + tareas
                return [
                    'id'         => (string)$clase['id'],
                    'asignatura' => $asignatura,
                    'profesor'   => (string)$clase->profesor,
                    'dia'        => (string)$clase->dia,
                    'hora'       => (string)$clase->hora,
                    'aula'       => (string)$clase->aula,
                    'tareas'     => $tareas
                ];
            }
        }
        // Si no se encontró la clase, devolvemos null
        return null;
    }
}
?>
