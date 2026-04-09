<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancelar Alquiler</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page-container">
<div class="background-container">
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

// Procesamos la cancelación del alquiler
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["cancelar_alquiler"])) {
    $id_oferta = $_POST["id_oferta"];

// Obtenemos la información de la oferta antes de cancelarla
$query_info_oferta = "SELECT oa.id_cliente, oa.monto_oferta, va.id_vivienda, va.nombre_vivienda 
                      FROM ofertas_alquiler oa
                      JOIN viviendas_alquiler va ON oa.id_vivienda = va.id_vivienda
                      WHERE oa.id_oferta = $id_oferta AND oa.estado = 'Aceptada'";
$resultado_info_oferta = mysqli_query($conexion, $query_info_oferta);

if ($resultado_info_oferta && mysqli_num_rows($resultado_info_oferta) > 0) {
    $fila_info_oferta = mysqli_fetch_assoc($resultado_info_oferta);
    $id_cliente = $fila_info_oferta['id_cliente'];
    $monto_oferta = $fila_info_oferta['monto_oferta'];
    $id_vivienda = $fila_info_oferta['id_vivienda'];
    $nombre_vivienda = $fila_info_oferta['nombre_vivienda'];

        // Eliminamos la oferta de alquiler
        $query_eliminar_oferta = "DELETE FROM ofertas_alquiler WHERE id_oferta = $id_oferta";
        mysqli_query($conexion, $query_eliminar_oferta);

        // Actualizamos el estado de la vivienda a "Disponible"
        $query_actualizar_estado = "UPDATE viviendas_alquiler SET disponibilidad = 'Disponible' WHERE id_vivienda = $id_vivienda";
        mysqli_query($conexion, $query_actualizar_estado);

        // Devolvemos el dinero al cliente que alquiló la vivienda
        $query_devolver_dinero = "UPDATE usuarios SET dinero = dinero + $monto_oferta WHERE id_usuario = $id_cliente";
        mysqli_query($conexion, $query_devolver_dinero);

        // Quitamos la vivienda alquilada
        $query_quitar_vivienda = "UPDATE usuarios SET viviendas_alquiladas = REPLACE(viviendas_alquiladas, '$nombre_vivienda', '') WHERE id_usuario = $id_usuario";
        mysqli_query($conexion, $query_quitar_vivienda);

        // Obtenemos las viviendas alquiladas actuales del usuario visitante
        $query_obtener_viviendas = "SELECT viviendas_alquiladas FROM usuarios WHERE id_usuario = $id_usuario";
        $resultado_obtener_viviendas = mysqli_query($conexion, $query_obtener_viviendas);

        if ($resultado_obtener_viviendas) {
            $fila_viviendas = mysqli_fetch_assoc($resultado_obtener_viviendas);
            $viviendas_alquiladas = $fila_viviendas['viviendas_alquiladas'];

            // Convertimos la cadena en un array utilizando una coma
            $viviendas_array = explode(',', $viviendas_alquiladas);

            // Buscamos y eliminamos el ID de la vivienda cancelada
            $posicion = array_search($id_vivienda, $viviendas_array);
            if ($posicion !== false) {
                unset($viviendas_array[$posicion]);
            }

            // Convertimos el array de nuevo a una cadena
            $viviendas_alquiladas = implode(',', $viviendas_array);

            // Actualizamos la columna en la tabla de la base de datos
            $query_actualizar_viviendas = "UPDATE usuarios SET viviendas_alquiladas = '$viviendas_alquiladas' WHERE id_usuario = $id_usuario";
            mysqli_query($conexion, $query_actualizar_viviendas);
        } else {
            echo "Error al obtener las viviendas alquiladas del usuario visitante: " . mysqli_error($conexion) . "<br>";
            echo "<a href='visitante.php'>Volver</a>";
        }

        // Obtenemos el id del propietario de la vivienda
        $query_propietario = "SELECT usuario_propietario FROM viviendas_alquiler WHERE id_vivienda = '$id_vivienda'";
        $resultado_propietario = mysqli_query($conexion, $query_propietario);

        if ($resultado_propietario) {
            $fila_propietario = mysqli_fetch_assoc($resultado_propietario);
            $nombre_usuario_propietario = $fila_propietario['usuario_propietario'];

            // Restamos el monto de la oferta al propietario de la vivienda
            $query_quitar_dinero = "UPDATE usuarios SET dinero = dinero - $monto_oferta WHERE nombre = '$nombre_usuario_propietario'";
            $resultado_quitar_dinero = mysqli_query($conexion, $query_quitar_dinero);

            if ($resultado_quitar_dinero) {
                echo "Alquiler cancelado con éxito.<br>";
                echo "<a href='visitante.php'>Volver</a>";
                exit();
            } else {
                echo "Error al restar el dinero al propietario: " . mysqli_error($conexion);
                echo "<a href='visitante.php'>Volver</a>";
                exit();
            }
        } else {
            echo "Error al obtener el propietario de la vivienda: " . mysqli_error($conexion) . "<br>";
            echo "<a href='visitante.php'>Volver</a>";
            exit();
        }

        echo "Alquiler cancelado con éxito. Se ha devuelto el monto de la oferta al cliente.";
        echo "<a href='visitante.php'>Volver</a>";

    } else {
        echo "Error: No se pudo cancelar el alquiler. La oferta no existe o no está en estado 'Aceptada'.<br>";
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