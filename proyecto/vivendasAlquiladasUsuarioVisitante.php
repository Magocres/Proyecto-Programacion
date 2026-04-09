<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viviendas Alquiladas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page-container">
<div class="background-container">
<?php

session_start();

if(isset($_SESSION["nombre"]) && isset($_SESSION["rol"]) && isset($_SESSION["dinero"])) {
    $nombre = $_SESSION["nombre"];
    $rol = $_SESSION["rol"];
    $dinero = $_SESSION["dinero"];
    $id_usuario = $_SESSION['id_usuario'];
    $clase = "positionLabel";
    echo "<div class=" . $clase . ">
            <label><b>Usuario:</b> $nombre</label><br>
            <label><b>Rol: </b>$rol</label><br>
            <label><b>Dinero: </b>$dinero €</label>
        </div>";
} else {
    echo "<p>Nombre no disponible.</p>";
    echo "<p>Rol no disponible.</p>";
    echo "<p>Dinero no disponible.</p>";
}

$servidor = "127.0.0.1";
$usuario_bd = "root";
$clave_bd = "";
$basedatos = "proyecto";

$conexion = mysqli_connect($servidor, $usuario_bd, $clave_bd, $basedatos);

if (!$conexion) {
    echo "Error de conexión: " . mysqli_connect_error();
}

// Obtenemos el ID del usuario actual
$id_usuario = $_SESSION['id_usuario'];

// Obtenemos las viviendas alquiladas por el usuario visitante
$query_viviendas_alquiladas = "SELECT * FROM ofertas_alquiler WHERE id_cliente = $id_usuario AND estado = 'Aceptada'";
$resultado_viviendas_alquiladas = mysqli_query($conexion, $query_viviendas_alquiladas);

if ($resultado_viviendas_alquiladas && mysqli_num_rows($resultado_viviendas_alquiladas) > 0) {
    echo "<h1>Viviendas Alquiladas</h1>";
    while ($fila = mysqli_fetch_assoc($resultado_viviendas_alquiladas)) {
        $id_oferta = $fila['id_oferta'];
        $monto_oferta = $fila['monto_oferta'];
        $id_vivienda = $fila['id_vivienda'];

        echo "<div class='page-container'>";
        echo "<div class='background-container'>";

        echo "<b>ID de la Oferta:</b> $id_oferta<br>";
        echo "<b>Monto de la Oferta:</b> $monto_oferta €<br>";

        echo "<form action='cancelarAlquiler.php' method='post'>";
        echo "<input type='hidden' name='id_oferta' value='$id_oferta'>";
        echo "<input type='hidden' name='id_vivienda' value='$id_vivienda'><br>";
        echo "<button class='contenedor-inicio' type='submit' name='cancelar_alquiler'>Cancelar Alquiler</button>";
        echo "</form>";

        echo "<br><a href='mostrarComentarios.php?id_vivienda=$id_vivienda'>Ver Comentarios</a>";

        echo "<hr>";
    }
} else {
    echo "No has alquilado ninguna vivienda.<br>";
}

echo "<br><a href='visitante.php'>Volver</a>";
echo "</div>";
echo "</div>";
mysqli_close($conexion);

?>
</div>
</div>
</body>
</html>