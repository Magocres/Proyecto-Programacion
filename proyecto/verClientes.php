<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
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
    
?>
    <h2>Clientes:</h2>
    <br>
    <?php 
    
        function mostrarClientes($con){

        $sql = "SELECT * FROM usuarios WHERE rol = 'cliente'";
        $resultado = mysqli_query($con,$sql);
        echo "<div class='client-container'>";
        if (mysqli_num_rows($resultado)> 0) {
            while($fila = mysqli_fetch_assoc($resultado)) {
                echo "<div class='background-container-clientes'>";
                echo "<ul><li><b>ID: </b> " . $fila['id_usuario'] . "</li>";
                echo "<li><b>Nombre: </b>" . $fila['nombre'] . "</li>";
                echo "<li><b>Rol: </b>" . $fila['rol'] . "</li>";
                echo "<li><b>Dinero: </b>" .  $fila['dinero'] . " €</li></ul>";
                echo "</div>";
            }
        } else {
            echo "<p>No hay usuarios de tipo cliente en la base de datos.</p>";
            echo "<a href='admin.php'>Volver</a>";
        }  
        echo "</div>";
        }

        
    mostrarClientes($conexion);
    mysqli_close($conexion);
    
    ?>

    <a href='admin.php'>Volver</a>

</body>
</html>