<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesión</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>¡ Bienvenido a Venta-Hogar, tu lugar de confianza !</h1>
    <div class="page-container">
    <div class="background-container">
    <p>Esta página web consiste en alquileres de viviendas.</p>
    <p>Inicie sesión con su nombre de usuario y su contraseña.</p>
    <form action="procesarInicioSesion.php" method="post">
        <div class="contenedor1">
            <label for="nombre">Nombre de Usuario:</label><br>
            <input class="contenedor-inicio" id="nombre" type="text" name="nombre" required><br>
            <label for="contraseña">Contraseña:</label><br>
            <input class="contenedor-inicio" id="contraseña" type="password" name="contraseña" required><br>
            <input type="hidden" name="id_usuario" value="id_usuario">
            <input class="contenedor-inicio" type="submit" value="Iniciar Sesión">
            <p><a href="index.php">Volver</a></p>
        </div>
    </form>
    </div>
    </div>
</body>
</html>