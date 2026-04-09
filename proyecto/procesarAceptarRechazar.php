<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesar Aceptar/Rechazar Oferta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class='page-container'>
<div class='background-container'>
<?php

session_start();

$servidor = "127.0.0.1";
$usuario_bd = "root";
$clave_bd = "";
$basedatos = "proyecto";

$conexion = mysqli_connect($servidor, $usuario_bd, $clave_bd, $basedatos);


if (!$conexion) {
    echo "Error de conexión: " . mysqli_connect_error();
}

// Procesamos la aceptación de la oferta
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["aceptar_oferta"])) {
    $id_oferta = $_POST["id_oferta"];
    $id_cliente = $_POST["id_cliente"];
    $nombre_vivienda = $_POST["nombre_vivienda"];
    $id_vivienda = $_POST["id_vivienda"];

    // Obtenemos la fecha final de la oferta aceptada
    $query_fecha_final = "SELECT fecha_final FROM ofertas_alquiler WHERE id_oferta = $id_oferta";
    $resultado_fecha_final = mysqli_query($conexion, $query_fecha_final);
    $fila_fecha_final = mysqli_fetch_assoc($resultado_fecha_final);
    $fecha_final_oferta = $fila_fecha_final['fecha_final'];
    
    // Verificamos si la fecha final ha pasado
    if (strtotime($fecha_final_oferta) < time()) {
        echo "Todavía no puedes poner en alquiler esta vivienda, el tiempo sigue vigente.<br>";
        echo "<br><a href='cliente.php'>Volver</a>";     
        exit();
    }

    // Obtenemos el monto de la oferta aceptada
    $query_monto_oferta = "SELECT monto_oferta FROM ofertas_alquiler WHERE id_oferta = $id_oferta";
    $resultado_monto = mysqli_query($conexion, $query_monto_oferta);
    $fila_monto = mysqli_fetch_assoc($resultado_monto);
    $monto_oferta = $fila_monto['monto_oferta'];

    // Verificamos si el usuario tiene suficiente dinero
    $query_verificar_dinero = "SELECT dinero FROM usuarios WHERE id_usuario = $id_cliente";
    $resultado_verificar_dinero = mysqli_query($conexion, $query_verificar_dinero);
    $fila_dinero = mysqli_fetch_assoc($resultado_verificar_dinero);
    $dinero_usuario = $fila_dinero['dinero'];
    
    if ($dinero_usuario < $monto_oferta) {
        // El usuario no tiene suficiente dinero, mostrar un mensaje de error
        echo "El usuario con ID $id_cliente, no tiene suficiente dinero para alquilar la vivienda.<br>";
        echo "<br><a href='cliente.php'>Volver</a>";        
        exit();
    }

    // Actualizamos la columna viviendas_alquiladas del usuario visitante
    $query_viviendas = "UPDATE usuarios SET viviendas_alquiladas = CONCAT(viviendas_alquiladas, ', $nombre_vivienda') WHERE id_usuario = $id_cliente";
    mysqli_query($conexion, $query_viviendas);

    // Actualizamos el estado de la oferta
    $query_oferta = "UPDATE ofertas_alquiler SET estado = 'Aceptada' WHERE id_oferta = $id_oferta";
    mysqli_query($conexion, $query_oferta);
    echo "Alquiler <b>Aceptado</b> con éxito<br>";
    echo "<br><a href='cliente.php'>Volver</a>";

    // Actualizamos el estado de la vivienda
    $query_actualizar_estado = "UPDATE viviendas_alquiler SET disponibilidad = 'No disponible' WHERE id_vivienda = $id_vivienda";
    mysqli_query($conexion, $query_actualizar_estado);

    // Restamos el monto de la oferta al usuario que ha alquilado la vivienda
    $query_restar_dinero = "UPDATE usuarios SET dinero = dinero - $monto_oferta WHERE id_usuario = $id_cliente";
    mysqli_query($conexion, $query_restar_dinero);

    // Obtenemos el id del propietario de la vivienda
    $query_propietario = "SELECT usuario_propietario FROM viviendas_alquiler WHERE nombre_vivienda = '$nombre_vivienda'";
    $resultado_propietario = mysqli_query($conexion, $query_propietario);

    if ($resultado_propietario) {
        $fila_propietario = mysqli_fetch_assoc($resultado_propietario);
        $nombre_usuario_propietario = $fila_propietario['usuario_propietario'];

        // Sumamos el monto de la oferta al propietario de la vivienda
        $query_sumar_dinero = "UPDATE usuarios SET dinero = dinero + $monto_oferta WHERE nombre = '$nombre_usuario_propietario'";
        $resultado_sumar_dinero = mysqli_query($conexion, $query_sumar_dinero);

        if ($resultado_sumar_dinero) {
            exit();
        } else {
            echo "Error al sumar el dinero al propietario: " . mysqli_error($conexion);
            exit();
        }
    } else {
        echo "Error al obtener el propietario de la vivienda: " . mysqli_error($conexion);
        exit();
}

} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["rechazar_oferta"])) {
    $id_oferta = $_POST["id_oferta"];
    $id_vivienda = $_POST["id_vivienda"];

    // Actualizamos el estado de la oferta
    $query_rechazo = "UPDATE ofertas_alquiler SET estado = 'Rechazada' WHERE id_oferta = $id_oferta";
    mysqli_query($conexion, $query_rechazo);
    echo "Alquiler <b>Rechazado</b> con éxito<br>";
    echo "<br><a href='cliente.php'>Volver</a>";
    $query_actualizar_estado = "UPDATE viviendas_alquiler SET disponibilidad = 'Disponible' WHERE id_vivienda = $id_vivienda";
    mysqli_query($conexion, $query_actualizar_estado);
    exit();

} else {
    echo "Error: Acceso no permitido.";
    exit();
}

mysqli_close($conexion);

?>
</div>
</div>
</body>
</html>