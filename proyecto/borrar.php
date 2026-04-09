<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Borrar Vivienda</title>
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

$conexion = mysqli_connect($servidor,$usuario_bd,$clave_bd,$basedatos);

if (mysqli_error($conexion)) {
    echo "Error de conexión: " . mysqli_error($conexion);
}

$id_vivienda = $_GET['id_vivienda'];

$sql = "SELECT id_vivienda, nombre_vivienda FROM viviendas_alquiler WHERE id_vivienda = $id_vivienda";
$resultado = mysqli_query($conexion,$sql);

if (mysqli_num_rows($resultado) > 0) {
    $fila = mysqli_fetch_assoc($resultado);
    $id_vivienda = $fila["id_vivienda"];
    $nombre_vivienda = $fila["nombre_vivienda"];
}


$sql = "DELETE FROM viviendas_alquiler WHERE id_vivienda = $id_vivienda";

if (mysqli_query($conexion,$sql) === TRUE) {
    echo "Alquiler borrado correctamente.";
} else {
    echo "Error al borrar el alquiler: " . mysqli_error($conexion);
}

mysqli_close($conexion);

?><br><br><a href="<?php  
if($rol === "Administrador"){
    echo "admin.php";
}else if($rol === "Cliente"){
    echo "cliente.php";
}else if($rol === "Visitante"){
    echo "visitante.php";
}
?>">Volver</a>
</body>
</div>
</div>
</html>