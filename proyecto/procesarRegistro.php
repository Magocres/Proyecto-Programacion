<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesar Registro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class='page-container'>
<div class='background-container'>
<?php

$servidor = "127.0.0.1";
$usuario_bd = "root";
$clave_bd = "";
$basedatos = "proyecto";

$conexion = mysqli_connect($servidor,$usuario_bd,$clave_bd,$basedatos);

if (! $conexion) {
	echo "ERROR: Imposible establecer conexión con el servidor.";
}

$nombre = $_POST['nombre'];
$contraseña = $_POST['contraseña'];
$rol = $_POST['rol'];
$dinero = $_POST['dinero'];

$sql = "SELECT * FROM usuarios WHERE nombre='$nombre' AND contraseña='$contraseña'";

// Verificamos si el usuario ya existe
$consulta_existencia = "SELECT * FROM usuarios WHERE nombre = '$nombre'";
$resultado_existencia = mysqli_query($conexion, $consulta_existencia);

$resultado = mysqli_query($conexion,$sql);

if ($resultado_existencia && mysqli_num_rows($resultado_existencia) > 0) {
    echo "<p>Error: El nombre de usuario '$nombre' ya está en uso. Por favor, elige otro nombre de usuario.</p>";
    echo "<a href='registrarse.php'>Volver</a>";
} else {
    session_start();
    $sql = "INSERT INTO usuarios (nombre, contraseña, rol, dinero) VALUES ('$nombre', '$contraseña', '$rol', '$dinero')";

    // Al añadir esta condición se crean los Usuarios nuevos, sino, no se crean.
    if(mysqli_query($conexion,$sql) === TRUE){
        echo "Usuario insertado correctamente";
    }else{
        echo "Usuario no insertado";
    }

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $_SESSION["nombre"] = $_POST["nombre"];
        $_SESSION["contraseña"] = $_POST["contraseña"];
        $_SESSION["dinero"] = $_POST["dinero"];
        $_SESSION["rol"] = $_POST["rol"];

        if ($rol === 'Administrador') {
            header("Location: admin.php?nombre=$nombre&dinero=$dinero&rol=$rol");
        } elseif ($rol === 'Cliente') {
            header("Location: cliente.php?nombre=$nombre&dinero=$dinero&rol=$rol");
        } elseif ($rol === 'Visitante') {
            header("Location: visitante.php?nombre=$nombre&dinero=$dinero&rol=$rol");
        }
    }else{
        echo "<p>Error al registrar el usuario.</p>";
        echo "<p><a href='registrarse.php'>Volver</a></p>";
    }
}

mysqli_close($conexion);

?>
</div>
</div>
</body>
</html>