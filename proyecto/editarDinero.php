<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Dinero</title>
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
                <label><b>Dinero: </b>Actuazizando dinero...</label>
            </div>";
    } else {
        echo "<p>Nombre no disponible.</p>";
        echo "<p>Rol no disponible.</p>";
        echo "<p>Dinero no disponible.</p>";
    }
?>
    <h1>Editar Dinero</h1>
    <br><br>
    <div class="page-container">
    <div class="background-container">
    <form method="post" action="procesarNuevoDinero.php">
        <label for="nuevo_dinero">Nuevo Valor de Dinero:</label>
        <input class="contenedor-inicio" type="number" name="nuevo_dinero" value="dinero" required><br>
        <button class="contenedor-inicio" type="submit">Actualizar Dinero</button>
    </form>
    <br><a href="<?php  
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