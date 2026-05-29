<?php
// backend/controladores/catalogo_controller.php
header('Content-Type: application/json');
require_once __DIR__ . '/../conexion.php';

// Traemos a todos los docentes
$sql = "SELECT id_docente, nombreCompleto, departamentoAcademico FROM Docente";
$resultado = $conexion->query($sql);

$docentes = [];
while ($fila = $resultado->fetch_assoc()) {
    $docentes[] = $fila;
}

echo json_encode(['exito' => true, 'docentes' => $docentes]);
?>