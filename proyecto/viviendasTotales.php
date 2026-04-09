<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viviendas Totales</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
session_start();

if (isset($_SESSION["nombre"]) && isset($_SESSION["rol"]) && isset($_SESSION["dinero"])) {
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

$rol_admin = ($rol === "Administrador");
$rol_visitante = ($rol === "Visitante");

$sql = "SELECT * FROM viviendas_alquiler";
$resultado = mysqli_query($conexion, $sql);

if (mysqli_num_rows($resultado) > 0) {
    echo "<h2>Viviendas Totales</h2>";
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $id_vivienda = $fila['id_vivienda'];
        echo "<br><div class='page-container'>";
        echo "<div class='background-container'>";
        echo "<div class='content-container'>";

        echo "<div class='text-container'>";
        echo "<b>ID de la Vivienda:</b> " . $fila['id_vivienda'] . "<br>";
        echo "<b>Nombre de la Vivienda:</b> " . $fila['nombre_vivienda'] . "<br>";
        echo "<b>Descripción:</b> " . $fila['descripcion'] . "<br>";
        echo "<b>Dirección:</b> " . $fila['direccion'] . "<br>";
        echo "<b>Precio de Alquiler:</b> " . $fila['costo_alquiler'] . " €<br>";
        echo "<b>Características:</b> " . $fila['caracteristicas'] . "<br><br>";
        echo "<a href='mostrarComentarios.php?id_vivienda=$id_vivienda'>Comentarios de la Vivienda</a><br><br>";
        
        if ($rol_admin) {
            echo "<div class='text-container'>";
            echo "<a href='editar.php?id_vivienda=$id_vivienda'>Editar Vivienda</a><br><br>";
            echo "<a href='borrar.php?id_vivienda=$id_vivienda'>Borrar Vivienda</a><br><br>";
            echo "</div>";
        }

        if ($rol_visitante) {
            echo "<div class='text-container'>";
            echo "<a href='presentarOferta.php?id_vivienda=$id_vivienda&id_usuario=$id_usuario'>Presentar Oferta de Alquiler</a><br><br>";
            echo "</div>";
        }

        echo "</div>";

        echo "<div class='image-container'>";
        echo "<img src=" . $fila['foto'] . " class='responsive-image'/><br><br>";
        echo "</div>";

        echo "</div>";
        echo "</div>";
        echo "</div>";
    }
} else {
    echo "<br><div class='page-container'>";
    echo "<div class='background-container'>";
    echo "<div class='content-container'>";
    echo "No hay ninguna vivienda en alquiler.";
    echo "</div>";
}

mysqli_close($conexion);

?>
<br><a href="<?php  
if ($rol === "Administrador") {
    echo "admin.php";
} else if ($rol === "Cliente") {
    echo "cliente.php";
} else if ($rol === "Visitante") {
    echo "visitante.php";
}
?>">Volver</a>
<?php
echo "</div>";
echo "</div>";
?>

</body>
</html>