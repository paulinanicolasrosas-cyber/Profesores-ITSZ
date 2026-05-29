<?php
// backend/modelos/docente.php
require_once __DIR__ . '/../conexion.php'; 

function obtenerDocentePorId($id) {
    global $conexion;
    
    $stmt = $conexion->prepare("SELECT * FROM Docente WHERE id_docente = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($fila = $resultado->fetch_assoc()) {
        return $fila;
    }
    return false;
}
?>