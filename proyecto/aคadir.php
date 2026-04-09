<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Añadir vivienda</title>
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
                <label><b>Dinero: </b>$dinero €</label>
            </div>";
    } else {
        echo "<p>Nombre no disponible.</p>";
        echo "<p>Rol no disponible.</p>";
        echo "<p>Dinero no disponible.</p>";
    }
    
    ?>
    <form action="comprobarAñadir.php" method="POST">
        <b>Nombre Vivienda: </b><br><input class="contenedor2" type="text" name="nombre_vivienda" required> <br><br>
        <b>Descripcion: </b><br><input class="contenedor2" type="text" name="descripcion" required> <br><br>
        <b>Direccion: </b><br><input class="contenedor2" type="text" name="direccion" required> <br><br>
        <b>Precio de alquiler: </b><br><input class="contenedor2" type="number" name="costo_alquiler" required></p>
        <b>Caracteristicas: </b><br><input class="contenedor2" type="text" name="caracteristicas" required></p>
        <b>URL de la Foto: </b><br><input class="contenedor2" type="text" name="foto" required></p>
        <input type="hidden" name="id_vivienda" value="id_vivienda">
        <input type="hidden" name="usuario_propietario" value="<?php echo $nombre; ?>">
        <input type="hidden" name="rol_usuario_propietario" value="<?php echo $rol; ?>">
        <input class="contenedor2" type="submit" value="Enviar">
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
</body>
</html>