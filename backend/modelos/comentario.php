<?php
// backend/modelos/comentario.php
require_once __DIR__ . '/../conexion.php';

function guardarComentario($id_docente, $id_estudiante, $calidad, $claridad, $dificultad, $texto) {
    global $conexion;
    
    $stmt = $conexion->prepare("INSERT INTO comentario (id_docente, id_estudiante, calidadEnsenanza, claridadExplicaciones, nivelDificultad, contenido) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiiis", $id_docente, $id_estudiante, $calidad, $claridad, $dificultad, $texto);
    
    if($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

function obtenerComentariosPorDocente($id_docente) {
    global $conexion;
    
    // Traemos todos los comentarios de este docente ordenados del más reciente al más viejo
    $stmt = $conexion->prepare("SELECT * FROM comentario WHERE id_docente = ? ORDER BY id_comentario DESC");
    $stmt->bind_param("i", $id_docente);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    $comentarios = [];
    while ($fila = $resultado->fetch_assoc()) {
        $comentarios[] = $fila;
    }
    return $comentarios;
}
?>