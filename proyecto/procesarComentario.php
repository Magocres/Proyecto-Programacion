<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesar Comentario</title>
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

// Obtenemos el ID del usuario actual
$id_usuario = $_SESSION['id_usuario'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["comentario"])) {
    $id_vivienda = $_POST["id_vivienda"];
    $comentario = $_POST["comentario"];

    // Insertamos el comentario en la base de datos
    $query_insertar_comentario = "INSERT INTO comentarios (id_usuario, id_vivienda, comentario) VALUES ('$id_usuario', '$id_vivienda', '$comentario')";
    $resultado_insertar_comentario = mysqli_query($conexion, $query_insertar_comentario);

    if ($resultado_insertar_comentario) {
        echo "Comentario agregado con éxito.<br>";
        echo "<a href='visitante.php'>Volver</a>";
    } else {
        echo "Error al agregar comentario: " . mysqli_error($conexion) . "<br>";
        echo "<a href='visitante.php'>Volver</a>";
    }
} else {
    echo "Error: Acceso no permitido.";
    echo "<a href='visitante.php'>Volver</a>";
}

mysqli_close($conexion);

?>
</div>
</div>
</body>
</html>