<?php
//incluir el archivo de conexion 
require_once 'conexion.php';

//verificar que el formulario se haya enviado con "registrar"
if (isset($_POST['registrar'])) {
    $tipo_doc = $_POST['tipo_doc'];
    $documento = $_POST['documento'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $email = $_POST['email'];
    $usuario = $_POST['usuario'];
    $passwordA = $_POST['passwordA'];
    $passwordB = $_POST['passwordB'];
    
    // --- VALIDACIONES ---
    if ($passwordA != $passwordB) {
        die("Las contraseñas no coinciden. <a href='registro.html'>Volver a intentar</a>");
    }

    if ($tipo_doc !== 'DNI' && $tipo_doc !== 'PASAPORTE') {
        die("Error: Tipo de documento inválido. <a href='registro.html'>Volver a intentar</a>");
    }
    // Preparar la consulta SQL con "?" en lugar de las variables directas (Seguridad)
    $query = "INSERT INTO usuarios (documento, tipo_doc, nombre, apellido, fecha_nacimiento, email, usuario, password)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    // Preparamos la sentencia
    $stmt = mysqli_prepare($link, $query);

    if ($stmt) {
        // Vinculamos las variables a los "?" 
        mysqli_stmt_bind_param($stmt, "ssssssss", $documento, $tipo_doc, $nombre, $apellido, $fecha_nacimiento, $email, $usuario, $passwordA);
        // Ejecutamos la inserción
        if (mysqli_stmt_execute($stmt)) {
            echo "¡Usuario registrado con éxito! Ya puedes ingresar al sistema.";
            echo "<br><a href='ingreso.html'>Ir a Iniciar Sesión</a>";
        } else {
            // Si hay un error (ej: DNI o Email ya registrados), lo mostramos
            echo "Error al registrar: " . mysqli_error($link);
        }
        //cerrar sentencia
        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparando la consulta: " . mysqli_error($link);
    }
    // Cerramos la conexión a la base de datos
    mysqli_close($link);
} else {
    header("Location: registro.html");
    exit();
}
?>