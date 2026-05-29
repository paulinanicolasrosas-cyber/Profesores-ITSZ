<?php
session_start();
require_once __DIR__ . '/../conexion.php';

$json = file_get_contents('php://input');
$datos = json_decode($json, true);

if ($datos['accion'] == 'login') {
    $correo = $datos['correo'];
    $password_ingresado = $datos['password'];

    // 1. Buscamos usando el nombre real de la columna: 'correoElectronico'
    $stmt = $conexion->prepare("SELECT id_estudiante, contrasenaCifrada FROM Estudiante WHERE correoElectronico = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($usuario = $resultado->fetch_assoc()) {
        // 2. Usamos password_verify porque en tu tabla los datos están cifrados con hash
        if (password_verify($password_ingresado, $usuario['contrasenaCifrada'])) {
            $_SESSION['usuario_id'] = $usuario['id_estudiante'];
            echo json_encode(['exito' => true]);
        } else {
            echo json_encode(['exito' => false, 'mensaje' => 'Contraseña incorrecta']);
        }
    } else {
        echo json_encode(['exito' => false, 'mensaje' => 'El correo no existe']);
    }
}
?>