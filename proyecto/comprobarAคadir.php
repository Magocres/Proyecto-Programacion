<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobar Añadir Vivienda</title>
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

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_vivienda=$_POST['nombre_vivienda'];
    $descripcion=$_POST['descripcion'];
    $direccion=$_POST['direccion'];
    $caracteristicas=$_POST['caracteristicas'];
    $foto=$_POST['foto'];
    $costo_alquiler=$_POST['costo_alquiler'];
    $id_vivienda = $_POST["id_vivienda"];
    $usuario_propietario = $_SESSION["nombre"];
    $rol_usuario_propietario = $_SESSION["rol"];

    $sql = "INSERT INTO viviendas_alquiler (id_vivienda,usuario_propietario,rol_usuario_propietario,nombre_vivienda, descripcion, direccion, caracteristicas, foto, costo_alquiler)
    VALUES ('$id_vivienda','$usuario_propietario','$rol_usuario_propietario','$nombre_vivienda', '$descripcion', '$direccion', '$caracteristicas', '$foto', '$costo_alquiler')";
    
    if (mysqli_query($conexion, $sql)) {
        echo "Vivienda añadida con éxito.";
    } else {
        echo "Error al añadir la vivienda: " . mysqli_error($conexion);
    }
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
</div>
</div>

</body>
</html>