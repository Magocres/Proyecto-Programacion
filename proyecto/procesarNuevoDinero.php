<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesar Nuevo Dinero</title>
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

$conexion = mysqli_connect($servidor,$usuario_bd,$clave_bd,$basedatos);

if (! $conexion) {
    echo "ERROR: Imposible establecer conexión con el servidor.";
}

$nombre = $_SESSION["nombre"];

if (isset($_POST['nuevo_dinero'])) {
    $nuevo_dinero = $_POST['nuevo_dinero'];

    $sql = "UPDATE usuarios SET dinero = $nuevo_dinero WHERE nombre = '$nombre'";

    $resultado = mysqli_query($conexion, $sql);

    if ($resultado) {
        echo "Dinero actualizado correctamente.<br>";
        echo "Inicie sesión de nuevo para que el dinero se actualice.<br><br>";
        echo "<a href='inicioSesion.php'>Iniciar Sesión</a><br>";
    } else {
        echo "<p>Error al actualizar el dinero: " . mysqli_error($conexion) . "</p>";
    }
}

// Obtenemos el dinero actual del usuario
$sql = "SELECT dinero FROM usuarios WHERE nombre = '$nombre'";
$resultado = mysqli_query($conexion, $sql);

if ($resultado) {
    $fila = mysqli_fetch_assoc($resultado);
    $dinero_actual = $fila['dinero'];
} else {
    echo "Error al obtener el dinero actual: " . mysqli_error($conexion);
}

mysqli_close($conexion);

?>
</div>
</div>
</body>
</html>