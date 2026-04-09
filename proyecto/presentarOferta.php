<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presentar Oferta</title>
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
    echo "ERROR: Imposible establecer conexión con el servidor.";
}

$id_cliente = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : null;

if ($id_cliente === null) {
    echo "Error: No se pudo obtener el id del usuario.";
    exit();
}

if (isset($_GET['id_vivienda'])) {
    $id_vivienda = $_GET['id_vivienda'];
} else {
    echo "Error: No se proporcionó el ID de la vivienda.";
}

// Verificamos si la vivienda con id_vivienda existe
$sql_verificar_vivienda = "SELECT id_vivienda FROM viviendas_alquiler WHERE id_vivienda = '$id_vivienda'";
$resultado_verificar_vivienda = mysqli_query($conexion, $sql_verificar_vivienda);

?>
<form method="post" action="procesarOferta.php">
<div class="contenedor1">
    <label for="monto_oferta">Precio de Alquiler:</label><br>
    <input class="contenedor-inicio" type="number" name="monto_oferta" required>
    <br><br>
    <label for="fecha_inicio">Fecha de Inicio:</label><br>
    <input class="contenedor-inicio" type="date" name="fecha_inicio" required>
    <br><br>
    <label for="fecha_final">Fecha Final:</label><br>
    <input class="contenedor-inicio" type="date" name="fecha_final" required>
    <br><br>
    <input type="hidden" name="id_vivienda" value="<?php echo $id_vivienda; ?>">
    <input type="hidden" name="id_usuario" value="<?php echo $id_usuario; ?>">
    <button class="contenedor-inicio" type="submit" name="presentar_oferta">Presentar Oferta</button>
</div>
</form>

<?php
echo "<br><a href='visitante.php'>Volver</a>";

mysqli_close($conexion);

?>
</div>
</div>
</body>
</html>