<?php
//siempre que usamos sesiones arrancar con esta linea
session_start();

require_once 'conexion.php';

if(isset($_POST['ingresar'])){
    $tipo_doc = $_POST['tipo_doc'];
    $documento = $_POST['documento'];
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    //preparar consulta
    $query = "SELECT nombre, apellido, documento FROM usuarios
              WHERE tipo_doc = ? AND documento = ? AND usuario = ? and password = ?";
}
    $stmt = mysqli_prepare($link, $query);

    //si la sentencia se preparo con exito:
    if($stmt){
        mysqli_stmt_bind_param($stmt, "ssss", $tipo_doc, $documento, $usuario, $password);

        //ejecutar consulta
        mysqli_stmt_execute($stmt);
        //asignar resultado de consulta
        $resultado = mysqli_stmt_get_result($stmt);
        //validar que se devolvio una sola fila
        if(mysqli_num_rows($resultado) == 1){

            //extraer todos los datos
            $fila = mysqli_fetch_assoc($resultado);

            $_SESSION['logueado']=true;
            $_SESSION['documento']=$fila['documento'];
            $_SESSION['nombre_completo'] = $fila['nombre']. ' ' . $fila['apellido'];

            header("Location: resumen.php");
            exit();
        }else {
            // Si no hay filas, algún dato está mal
            echo "<h3>Error: Credenciales incorrectas o usuario no registrado.</h3>";
            echo "<a href='ingreso.html'>Volver a intentar</a>";
        }
        mysqli_stmt_close($stmt);
    }else{
        // Si entran por la URL directa, los mandamos al formulario
        header("Location: ingreso.html");
        exit();
    }

?>