<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Ofertas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Ofertas Pendientes</h1>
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
    echo "Error de conexión: " . mysqli_connect_error();
}

if (isset($_GET['id_vivienda'])) {
    $id_vivienda = $_GET['id_vivienda'];

    // Obtenemos las ofertas de alquiler para esta vivienda
    $sql = "SELECT * FROM ofertas_alquiler WHERE id_vivienda = $id_vivienda";
    $resultado = mysqli_query($conexion, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        echo "<p>Ofertas de Alquiler para la Vivienda con ID: $id_vivienda</p>";
        echo "<div class='client-container'>";
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $id_oferta = $fila['id_oferta'];
            $id_cliente = $fila['id_cliente'];
            $monto_oferta = $fila['monto_oferta'];
            $fecha_inicio = $fila['fecha_inicio'];
            $fecha_final = $fila['fecha_final'];
            $id_vivienda = $fila['id_vivienda'];

            $sql_vivienda = "SELECT nombre_vivienda FROM viviendas_alquiler WHERE id_vivienda = {$fila['id_vivienda']}";
            $resultado_vivienda = mysqli_query($conexion, $sql_vivienda);
            $fila_vivienda = mysqli_fetch_assoc($resultado_vivienda);
            $nombre_vivienda = $fila_vivienda['nombre_vivienda'];
            echo "<div class='background-container'>";

            echo "<ul><li><b>ID de la oferta:</b> $id_oferta</li>";
            echo "<li>ID del cliente:</b> $id_cliente</li>";
            echo "<li>Monto de la oferta:</b> $monto_oferta €</li>";
            echo "<li>Fecha de inicio:</b> $fecha_inicio</li>";
            echo "<li>Fecha final:</b> $fecha_final</li>";

            echo "<form action='procesarAceptarRechazar.php' method='post'>";
            echo "<input type='hidden' name='id_oferta' value='$id_oferta'>";
            echo "<input type='hidden' name='id_cliente' value='$id_cliente'>";
            echo "<input type='hidden' name='nombre_vivienda' value='$nombre_vivienda'>";
            echo "<input type='hidden' name='id_vivienda' value='$id_vivienda'><br>";
            echo "<button class='contenedor-inicio' type='submit' name='aceptar_oferta'>Aceptar</button><br>";
            echo "<button class='contenedor-inicio' type='submit' name='rechazar_oferta'>Rechazar</button>";
            echo "</form>";

            echo "</div>";
        }
        echo "</div>";
    } else {
        echo "<p>No hay ofertas de alquiler para esta vivienda.</p>";
    }
}

echo "<a href='cliente.php'>Volver</a>";

mysqli_close($conexion);
?>
</div>
</div>
</body>
</html>