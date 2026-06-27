<?php
session_start();
session_unset(); // Borra todas las variables de sesión
session_destroy(); // Destruye la sesión
header("Location: ingreso.html"); // Redirige al login
exit();
?>