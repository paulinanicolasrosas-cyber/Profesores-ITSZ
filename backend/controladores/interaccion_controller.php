<?php
// backend/controladores/interaccion_controller.php
header('Content-Type: application/json');
require_once __DIR__ . '/../conexion.php';

$datos = json_decode(file_get_contents("php://input"), true);
$accion = $datos['accion']; // 'like' o 'reportar'
$id_comentario = $datos['id_comentario'];

if ($accion == 'like') {
    // Incrementamos el contador de likes en la tabla comentario
    $sql = "UPDATE comentario SET cantidadLikes = cantidadLikes + 1 WHERE id_comentario = ?";
} else if ($accion == 'reportar') {
    // Marcamos como reportado cambiando el estado a 0 (ejemplo)
    $sql = "UPDATE comentario SET estado = 0 WHERE id_comentario = ?";
}

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_comentario);

if ($stmt->execute()) {
    echo json_encode(['exito' => true]);
} else {
    echo json_encode(['exito' => false, 'mensaje' => 'Error en la actualización']);
}
?>