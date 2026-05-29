<?php
// backend/controladores/comentario_controller.php
header('Content-Type: application/json');
require_once __DIR__ . '/../modelos/comentario.php';

// Iniciamos sesión para saber qué estudiante está comentando
session_start();

// Si por alguna razón la sesión se pierde en las pruebas, usamos el estudiante 1 por defecto
$id_estudiante = $_SESSION['id_estudiante'] ?? 1;

// Recibimos los datos enviados desde la ventana modal en app.js
$datos = json_decode(file_get_contents("php://input"), true);

if ($datos) {
    $id_docente = $datos['id_docente'];
    $calidad = $datos['calidad'];
    $claridad = $datos['claridad'];
    $dificultad = $datos['dificultad'];
    $texto = $datos['texto'];

    // Llamamos a la función de nuestro modelo
    if (guardarComentario($id_docente, $id_estudiante, $calidad, $claridad, $dificultad, $texto)) {
        echo json_encode(['exito' => true, 'mensaje' => '¡Tu reseña ha sido publicada exitosamente!']);
    } else {
        echo json_encode(['exito' => false, 'mensaje' => 'Hubo un error al guardar tu calificación.']);
    }
} else {
    echo json_encode(['exito' => false, 'mensaje' => 'No se recibieron datos válidos.']);
}
?>