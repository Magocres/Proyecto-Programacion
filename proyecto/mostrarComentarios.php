<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mostrar Comentarios</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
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

$conexion = mysqli_connect($servidor, $usuario_bd, $clave_bd, $basedatos);

if (!$conexion) {
    echo "Error de conexión: " . mysqli_connect_error();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar_comentario"])) {
    $id_usuario = $_SESSION['id_usuario'];
    $id_vivienda = $_POST["id_vivienda"];
    $comentario = $_POST["comentario"];

    $query_insertar_comentario = "INSERT INTO comentarios (id_usuario, id_vivienda, comentario) VALUES ('$id_usuario', '$id_vivienda', '$comentario')";
    mysqli_query($conexion, $query_insertar_comentario);
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar_comentario"])) {
    $id_comentario = $_POST["id_comentario"];

    // Eliminamos el comentario
    $query_eliminar_comentario = "DELETE FROM comentarios WHERE id_comentario = '$id_comentario'";
    mysqli_query($conexion, $query_eliminar_comentario);
}

// Mostramos los comentarios
if (isset($_GET["id_vivienda"])) {
    $id_vivienda = $_GET["id_vivienda"];
    echo "<p>ID de vivienda: $id_vivienda</p>";
    
    echo "<div class='page-container'>";
    echo "<div class='background-container'>";

    // Verificamos que el $id_vivienda no esté vacío
    if (!empty($id_vivienda)) {
        // Mostramos el formulario para agregar comentarios solamente si el usuario ha alquilado la vivienda
        $id_usuario = $_SESSION['id_usuario'];
        $query_verificar_alquiler = "SELECT id_oferta FROM ofertas_alquiler WHERE id_cliente = $id_usuario AND id_vivienda = $id_vivienda AND estado = 'Aceptada'";
        $resultado_verificar_alquiler = mysqli_query($conexion, $query_verificar_alquiler);

        // Mostramos los comentarios que hay
        $query_obtener_comentarios = "SELECT * FROM comentarios WHERE id_vivienda = '$id_vivienda'";
        $resultado_obtener_comentarios = mysqli_query($conexion, $query_obtener_comentarios);

        if ($resultado_obtener_comentarios && mysqli_num_rows($resultado_obtener_comentarios) > 0) {
            while ($fila_comentario = mysqli_fetch_assoc($resultado_obtener_comentarios)) {
                $id_comentario = $fila_comentario["id_comentario"];
                $comentario_texto = $fila_comentario["comentario"];

                echo "<div class='background-container'>";
                echo "<b>Cometario:</b><br><br>";
                echo "$comentario_texto";
                echo "</div>";

                if (isset($resultado_verificar_alquiler) && mysqli_num_rows($resultado_verificar_alquiler) > 0) {
                    echo "<form action='' method='post'>";
                    echo "<input type='hidden' name='id_vivienda' value='$id_vivienda'>";
                    echo "<input type='hidden' name='id_comentario' value='$id_comentario'>";
                    echo "<br><button class='contenedor-comentarios'' type='submit' name='eliminar_comentario'>Eliminar</button>";
                    echo "</form>";
                }

            }
        } else {
            echo "<p >No hay comentarios.</p>";
        }

        if ($resultado_verificar_alquiler && mysqli_num_rows($resultado_verificar_alquiler) > 0) {
            echo "<br><form action='' method='post'>";
            echo "<input type='hidden' name='id_vivienda' value='$id_vivienda'>";
            echo "<textarea name='comentario' rows='8' cols='100' placeholder='Escribe tu comentario...'></textarea><br><br>";
            echo "<button class='contenedor-comentarios' type='submit' name='agregar_comentario'>Agregar Comentario</button>";
            echo "</form>";
        }

    } else {
        echo "Error: ID de vivienda vacío.";
    }
} else {
    echo "Error: ID de vivienda no disponible.";
}

echo '<br><a href="';

if ($rol === "Administrador") {
    echo "admin.php";
} else if ($rol === "Cliente") {
    echo "cliente.php";
} else if ($rol === "Visitante") {
    echo "visitante.php";
}

echo '">Volver</a>';

mysqli_close($conexion);

echo "</div>";
echo "</div>";

?>
</body>
</html>
