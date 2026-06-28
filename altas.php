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
    try {
        // Preparar la consulta SQL con "?" en lugar de las variables directas (Seguridad)
        $query = "INSERT INTO usuarios (documento, tipo_doc, nombre, apellido, fecha_nacimiento, email, usuario, password)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        // Preparamos la sentencia
        $stmt = mysqli_prepare($link, $query);

        if ($stmt) {
            // Vinculamos las variables a los "?" 
            mysqli_stmt_bind_param($stmt, "ssssssss", $documento, $tipo_doc, $nombre, $apellido, $fecha_nacimiento, $email, $usuario, $passwordA);
            // Ejecutamos la inserción
            mysqli_stmt_execute($stmt);
            echo "¡Usuario registrado con éxito! Ya puedes ingresar al sistema.";
            echo "<br><a href='ingreso.html'>Ir a Iniciar Sesión</a>";

            //cerrar sentencia
            mysqli_stmt_close($stmt);
        }
    } catch (mysqli_sql_exception $e) {
        // El código de error 1062 en MySQL significa "Entrada duplicada" (Duplicate entry)
        if ($e->getCode() == 1062) {
            echo "<h3>Error: El documento, correo electronico o nombre ya se encuentra registrado</h3>";
            echo "<br><a href='registro.html'> Volver a intentar</a>";
            echo "<br><a href='ingreso.html'>¿Ya tenes cuenta? Iniciar sesion?</a>";
        } else {
            echo "<h3>Error inesperado en la base de datos: " . $e->getMessage() . "</h3>";
        }
    }
    // Cerramos la conexión a la base de datos
    mysqli_close($link);
} else {
    header("Location: registro.html");
    exit();
}
?>
