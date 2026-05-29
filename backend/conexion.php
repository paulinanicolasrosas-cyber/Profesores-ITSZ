<?php
// Configuración por defecto de XAMPP
$servidor = "localhost";
$usuario = "root";       // XAMPP usa 'root' por defecto
$contrasena = "";        // XAMPP no tiene contraseña por defecto
$base_datos = "profesores_itsz"; // El nombre de la BD que creamos en phpMyAdmin

// Crear la conexión usando la clase mysqli
$conexion = new mysqli($servidor, $usuario, $contrasena, $base_datos);

// Verificar si hay errores en la conexión
if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}

// Establecer el conjunto de caracteres a UTF-8 para evitar problemas con acentos y la 'ñ'
$conexion->set_charset("utf8");

// Nota: No cerramos la conexión aquí porque este archivo será "incluido" por otros archivos PHP que necesiten hacer consultas.
?>