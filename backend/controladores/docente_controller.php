<?php
// backend/controladores/docente_controller.php
header('Content-Type: application/json');
require_once __DIR__ . '/../modelos/docente.php';
require_once __DIR__ . '/../modelos/comentario.php'; // Incluimos el modelo de comentarios

$id_docente = $_GET['id'] ?? 1; 

$docente = obtenerDocentePorId($id_docente);
$comentarios = obtenerComentariosPorDocente($id_docente); // Jalamos las reseñas reales de MySQL

if ($docente) {
    echo json_encode([
        'exito' => true, 
        'docente' => $docente,
        'comentarios' => $comentarios // Enviamos los comentarios al frontend
    ]);
} else {
    echo json_encode(['exito' => false, 'mensaje' => 'No se encontró información del docente.']);
}
?>