<?php

$archivo = __DIR__ . '/tareas.json';

function obtenerTareas() {
    global $archivo;
    if (!file_exists($archivo)) file_put_contents($archivo, json_encode([]));
    $contenido = file_get_contents($archivo);
    return $contenido ? json_decode($contenido, true) : [];
}

function agregarTarea($tarea) {
    global $archivo;
    $tareas = obtenerTareas();
    $tareas[] = $tarea;
    file_put_contents($archivo, json_encode($tareas));
}

function eliminarTarea($id) {
    global $archivo;
    $tareas = obtenerTareas();
    if (isset($tareas[$id])) {
        unset($tareas[$id]);
        $tareas = array_values($tareas);
        file_put_contents($archivo, json_encode($tareas));
    }
}
?>
