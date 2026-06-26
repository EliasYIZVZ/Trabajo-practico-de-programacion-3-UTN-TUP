<?php
// conexion.php

$user = 'root';
$password = 'root'; 
$db = 'mi_banco_db'; 
$host = 'localhost';
$port = 3306;

$link = mysqli_init();
$success = mysqli_real_connect(
   $link,
   $host,
   $user,
   $password,
   $db,
   $port
);

//validacion para ver si hay fallo de conexion
if (!$success) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>