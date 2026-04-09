<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesar Inicio Sesión</title>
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

$nombre = $_POST['nombre'];
$contraseña = $_POST['contraseña'];
$id_usuario = $_POST["id_usuario"];

$sql = "SELECT * FROM usuarios WHERE nombre='$nombre' AND contraseña='$contraseña'";

$resultado = mysqli_query($conexion,$sql);

if (mysqli_num_rows($resultado) > 0) {
    $fila = mysqli_fetch_assoc($resultado);

    $_SESSION['nombre'] = $fila['nombre'];
    $_SESSION['dinero'] = $fila['dinero'];
    $_SESSION['rol'] = $fila['rol'];
    $_SESSION['id_usuario'] = $fila['id_usuario'];
    echo "<p>Inicio de sesión realizado con éxito</p>";
    echo "<p>Hola " . $_SESSION['nombre'] . ", su dinero actual es de: " . $_SESSION['dinero'] . " €";   
    echo '<p><a href="';
    if($_SESSION['rol'] === "Administrador"){
        echo "admin.php";
    }else if($_SESSION['rol'] === "Cliente"){
        echo "cliente.php";
    }else if($_SESSION['rol'] === "Visitante"){
        echo "visitante.php";
    }
        echo '">Pulse aquí</a> para acceder a sus funciones</p>';
 } else {
        echo "Contraseña incorrecta. Inténtelo de nuevo.<br><br>";
        echo "<a href='inicioSesion.php'>Volver</a>";
 }

mysqli_close($conexion);

?>
</div>
</div>
</body>
</html>