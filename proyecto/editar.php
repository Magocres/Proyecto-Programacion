<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Vivienda</title>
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

    if (!isset($_GET['id_vivienda'])) {
        echo "ID no ingresado correctamente.";
    }
    
    // Recoger el ID de alquiler
    $id_vivienda = $_GET['id_vivienda'];

    $sql = "SELECT id_vivienda, nombre_vivienda FROM viviendas_alquiler WHERE id_vivienda = $id_vivienda";
    $resultado = mysqli_query($conexion,$sql);

    if (mysqli_num_rows($resultado) > 0) {
        $fila = mysqli_fetch_assoc($resultado);
        $id_vivienda = $fila["id_vivienda"];
        $nombre_vivienda = $fila["nombre_vivienda"];
    } else {
        echo "No se encontró el alquiler.";
    }

    mysqli_close($conexion);

    ?>
    <br><br>
    <form action= <?php echo "comprobarEditar.php" ?> method="POST">
        <b>Nuevo Nombre Vivienda:</b> <br><input class="contenedor2" type="text" name="nombre_vivienda" required> <br><br>
        <b>Nueva Descripcion:</b> <br><input class="contenedor2" type="text" name="descripcion" required> <br><br>
        <b>Nueva Direccion:</b> <br><input class="contenedor2" type="text" name="direccion" required> <br><br>
        <b>Nuevo Costo de alquiler:</b> <br><input class="contenedor2" type="number" name="costo_alquiler" required></p>
        <b>Nuevas Caracteristicas:</b> <br><input class="contenedor2" type="text" name="caracteristicas" required></p>
        <b>Nueva URL de la Foto:</b> <br><input class="contenedor2" type="text" name="foto" required></p>
        <input type="hidden" name="id_vivienda" value="id_vivienda">
        <input class="contenedor2" type="submit" value="Enviar">
    </form>
    <br><br><a href="<?php  
        if($rol === "Administrador"){
            echo "admin.php";
        }else if($rol === "Cliente"){
            echo "cliente.php";
        }else if($rol === "Visitante"){
            echo "visitante.php";
        }
    ?>">Volver</a>
</body>
</html>