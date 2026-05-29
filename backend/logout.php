<?php
// backend/logout.php
session_start();
session_unset(); // Borra todas las variables de sesión
session_destroy(); // Destruye la sesión en el servidor
header("Location: ../frontend/index.html"); // Redirige al login
exit();
?>