<?php
// backend/modelos/usuario.php
require_once __DIR__ . '/../conexion.php';

// Función para registrar un nuevo estudiante
function registrarEstudiante($correo, $usuario, $password) {
    global $conexion;
    // Ciframos la contraseña por seguridad (¡Nunca se guardan en texto plano!)
    $passCifrada = password_hash($password, PASSWORD_DEFAULT);
    
    // Preparamos la consulta para evitar inyecciones SQL
    $stmt = $conexion->prepare("INSERT INTO Estudiante (correoElectronico, nombreUsuario, contrasenaCifrada) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $correo, $usuario, $passCifrada);
    
    if($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// Función para verificar el login
function verificarLogin($correo, $password) {
    global $conexion;
    
    $stmt = $conexion->prepare("SELECT id_estudiante, contrasenaCifrada FROM Estudiante WHERE correoElectronico = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($fila = $resultado->fetch_assoc()) {
        // Comparamos la contraseña ingresada con la cifrada en la BD
        if (password_verify($password, $fila['contrasenaCifrada'])) {
            return $fila['id_estudiante']; // Retorna el ID si es correcto
        }
    }
    return false; // Retorna falso si falla
}
?>