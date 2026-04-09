<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página del Administrador</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php

session_start();

if(isset($_SESSION["nombre"]) && isset($_SESSION["rol"]) && isset($_SESSION["dinero"])) {
    $nombre = $_SESSION["nombre"];
    $rol = $_SESSION["rol"];
    $dinero = $_SESSION["dinero"];
    $clase = "positionLabel";
    echo "<div class=" . $clase . ">
            <label><b>Usuario:</b> $nombre</label><br>
            <label><b>Rol: </b>$rol</label><br>
            <label><b>Dinero: </b>$dinero € <a href='editarDinero.php'>Editar</a></label>
        </div>";
} else {
    echo "<p>Nombre no disponible.</p>";
    echo "<p>Rol no disponible.</p>";
    echo "<p>Dinero no disponible.</p>";
}
?>
    <div>
    <h1>Venta-Hogar - Admin</h1>
    <div class="page-container">
    <div class="background-container">
    <p>Elige la opción que desee:</p>
    <p><a href="verClientes.php">Ver Clientes</a></p>
    <p><a href="viviendasTotales.php">Viviendas en alquiler</a></p>
    <p><a href="index.php">Salir</a></p>
    </div>
    </div>
    </div>
</body>
</html>