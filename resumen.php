<?php
    session_start();
    //si no se logeo hay que mandarlo a log in
    if(!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true){
        header("Location: ingreso.html");
    }

    require_once 'conexion.php';

    $documento_usuario = $_SESSION['documento'];
    $nombre_completo = $_SESSION['nombre_completo'];

    //obtener tarjeta por DNI
    $query_tarjeta = "SELECT num_cuenta, numero_tarjeta, banco_emisor, saldo FROM tarjetas WHERE dni_titular = ?";
    
    $stmt_t = mysqli_prepare($link, $query_tarjeta);
    mysqli_stmt_bind_param($stmt_t, "s", $documento_usuario);
    mysqli_stmt_execute($stmt_t);
    $resultado_tarjeta = mysqli_stmt_get_result($stmt_t);

    //asignamos el resultado a un array asociativo
    $tarjeta = mysqli_fetch_assoc($resultado_tarjeta);
    //cerramos el objeto de consulta
    mysqli_stmt_close($stmt_t);

    $liquidacion_actual = null;
    $historial = [];

    //si la consulta devuelve  
    if($tarjeta){
        $num_cuenta = $tarjeta['num_cuenta'];
        $query_liq = "SELECT periodo, fecha_vencimiento, total_a_pagar, pago_minimo
                      FROM liquidaciones
                      WHERE num_cuenta = ?
                      ORDER BY periodo DESC";
        $stmt_l = mysqli_prepare($link, $query_liq);

        mysqli_stmt_bind_param($stmt_l, "i", $num_cuenta);
        mysqli_stmt_execute($stmt_l);
        $resultado_liq = mysqli_stmt_get_result($stmt_l);

        $es_primera= true; //es una bandera

        while($fila = mysqli_fetch_assoc($resultado_liq)){
            if($es_primera){
                $liquidacion_actual = $fila; //osea el primer valor
                $es_primera = false;
            } else {
                $historial[] = $fila; 
            }
        }
        mysqli_stmt_close($stmt_l);

    }
    mysqli_close($link);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Tarjetas - Resumen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans min-h-screen flex flex-col">

    <header class="bg-[#004691] text-white flex justify-between items-center py-4 px-8 shadow-md">
        <h1 class="text-xl font-semibold">Mis <span class="font-bold">Tarjetas</span></h1>
        <div class="text-sm">
            <span class="mr-4">Hola, <?php echo htmlspecialchars($nombre_completo); ?></span>
            <a href="logout.php" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded">Cerrar Sesión</a>
        </div>
    </header>

    <main class="flex-grow p-8 max-w-5xl mx-auto w-full">
        
        <?php if (!$tarjeta): ?>
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6" role="alert">
                <p class="font-bold">Aviso</p>
                <p>Tu cuenta web está activa, pero aún no tienes una tarjeta asignada. Por favor, acércate a una sucursal o espera a que un administrador te asigne una desde el sistema central.</p>
            </div>
        <?php else: ?>
            
            <div class="bg-white rounded shadow p-6 mb-6 flex justify-between items-center border-l-4 border-[#004691]">
                <div>
                    <h2 class="text-gray-500 text-sm font-bold uppercase">Tarjeta <?php echo htmlspecialchars($tarjeta['banco_emisor']); ?></h2>
                    <p class="text-2xl font-mono text-gray-800">**** **** **** <?php echo substr($tarjeta['numero_tarjeta'], -4); ?></p>
                </div>
                <div class="text-right">
                    <p class="text-gray-500 text-sm font-bold uppercase">Saldo Actual</p>
                    <p class="text-2xl font-bold text-green-600">$<?php echo number_format($tarjeta['saldo'], 2, ',', '.'); ?></p>
                </div>
            </div>

            <h3 class="text-xl font-bold text-[#004691] mb-4">Liquidación Actual</h3>
            <?php if ($liquidacion_actual): ?>
                <div class="bg-white rounded shadow p-6 mb-8 border border-blue-200">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                        <div>
                            <p class="text-gray-500 text-sm">Período</p>
                            <p class="font-bold text-lg"><?php echo htmlspecialchars($liquidacion_actual['periodo']); ?></p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Vencimiento</p>
                            <p class="font-bold text-lg text-red-600"><?php echo date("d/m/Y", strtotime($liquidacion_actual['fecha_vencimiento'])); ?></p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Pago Mínimo</p>
                            <p class="font-bold text-lg text-orange-500">$<?php echo number_format($liquidacion_actual['pago_minimo'], 2, ',', '.'); ?></p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Total a Pagar</p>
                            <p class="font-bold text-2xl text-[#004691]">$<?php echo number_format($liquidacion_actual['total_a_pagar'], 2, ',', '.'); ?></p>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <p class="text-gray-600 mb-8 italic">No hay liquidaciones emitidas para esta tarjeta.</p>
            <?php endif; ?>

            <h3 class="text-xl font-bold text-gray-700 mb-4">Historial de Liquidaciones</h3>
            <?php if (count($historial) > 0): ?>
                <div class="bg-white rounded shadow overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="py-3 px-4 text-sm font-semibold text-gray-600">Período</th>
                                <th class="py-3 px-4 text-sm font-semibold text-gray-600">Vencimiento</th>
                                <th class="py-3 px-4 text-sm font-semibold text-gray-600 text-right">Total Pagado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($historial as $item): ?>
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="py-3 px-4"><?php echo htmlspecialchars($item['periodo']); ?></td>
                                    <td class="py-3 px-4"><?php echo date("d/m/Y", strtotime($item['fecha_vencimiento'])); ?></td>
                                    <td class="py-3 px-4 text-right font-medium text-gray-700">$<?php echo number_format($item['total_a_pagar'], 2, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-gray-600 italic">No tienes liquidaciones anteriores registradas.</p>
            <?php endif; ?>

        <?php endif; ?>

    </main>

    <footer class="bg-white text-xs text-gray-500 text-center p-4 shadow-inner mt-auto">
        Portal Oficial de Consultas de Liquidaciones Progra3card.
    </footer>
</body>
</html>