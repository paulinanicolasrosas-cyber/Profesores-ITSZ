<?php
// Incluimos nuestro archivo de conexión
require_once 'conexion.php';

// Si llegamos a esta línea sin errores, significa que la conexión fue exitosa
echo "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; padding: 20px; border: 1px solid #4CAF50; border-radius: 8px; background-color: #f1f8e9;'>";
echo "<h1 style='color: #2E7D32;'>¡Conexión Exitosa! 🚀</h1>";
echo "<p>PHP se ha comunicado perfectamente con MySQL.</p>";

// Vamos a pedirle a MySQL que nos muestre qué tablas existen en la base de datos
$resultado = $conexion->query("SHOW TABLES");

if ($resultado && $resultado->num_rows > 0) {
    echo "<h3 style='color: #333;'>Tablas encontradas en 'profesores_itsz':</h3>";
    echo "<ul>";
    // Recorremos los resultados y los imprimimos en una lista
    while ($fila = $resultado->fetch_array()) {
        echo "<li><strong>" . $fila[0] . "</strong></li>";
    }
    echo "</ul>";
    echo "<p style='color: #555; font-size: 0.9em;'>Todo está listo para empezar a registrar usuarios y profesores.</p>";
} else {
    echo "<p style='color: #d32f2f;'>La conexión funciona, pero no se encontraron tablas. Verifica haber ejecutado el código SQL en phpMyAdmin.</p>";
}

echo "</div>";
?>