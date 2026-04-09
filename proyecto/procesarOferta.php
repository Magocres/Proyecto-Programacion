<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesar Oferta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page-container">
<div class="background-container">
<?php

session_start();

$servidor = "127.0.0.1";
$usuario_bd = "root";
$clave_bd = "";
$basedatos = "proyecto";

$conexion = mysqli_connect($servidor, $usuario_bd, $clave_bd, $basedatos);

if (!$conexion) {
    echo "ERROR: Imposible establecer conexión con el servidor.";
}

$id_cliente = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : null;

$id_vivienda = $_POST['id_vivienda'];
$monto_oferta = $_POST['monto_oferta'];
$fecha_inicio = $_POST['fecha_inicio'];
$fecha_final = $_POST['fecha_final'];

// Verificamos si la vivienda con id_vivienda existe y se encuentra Disponible
$sql_verificar_vivienda = "SELECT id_vivienda, disponibilidad FROM viviendas_alquiler WHERE id_vivienda = '$id_vivienda'";
$resultado_verificar_vivienda = mysqli_query($conexion, $sql_verificar_vivienda);

if (mysqli_num_rows($resultado_verificar_vivienda) > 0) {
    $fila_vivienda = mysqli_fetch_assoc($resultado_verificar_vivienda);
    $disponibilidad = $fila_vivienda['disponibilidad'];

    if ($disponibilidad == 'Disponible') {

        $sql_insertar_oferta = "INSERT INTO ofertas_alquiler (id_cliente, id_vivienda, monto_oferta, fecha_inicio, fecha_final, estado) VALUES ('$id_cliente', '$id_vivienda', '$monto_oferta', '$fecha_inicio', '$fecha_final', 'Pendiente')";

        if (mysqli_query($conexion, $sql_insertar_oferta)) {
            echo "Se ha realizado la oferta con éxito.<br>";
            echo "<br><a href='visitante.php'>Volver</a>";
        } else {
            echo "Error al realizar la oferta: " . mysqli_error($conexion) . "<br>";
            echo "<br><a href='visitante.php'>Volver</a>";
        }
    } else {
        echo "Error: La vivienda con ID $id_vivienda no está disponible.<br>";
        echo "<a href='visitante.php'>Volver</a>";
    }
} else {
    echo "Error: La vivienda con ID $id_vivienda no existe.<br>";
    echo "<br><a href='visitante.php'>Volver</a>";
}

mysqli_close($conexion);

?>
</div>
</div>
</body>
</html>