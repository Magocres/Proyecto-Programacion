<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de presentación</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>¡ Bienvenido a Venta-Hogar, tu lugar de confianza !</h1>
    <div class="page-container">
    <div class="background-container">
    <p>Esta página web consiste en alquileres de viviendas.</p>
    <p>Resgístrese rellendando su nombre de usuario, dinero y elige entre una de estas tres opciones.</p>
    <p>Dependiendo de si eres administrador, cliente o visitante, tendrás
    acceso a unas funciones u otras.
    </p>
    <p>Una vez escogido el rango, <b>NO</b> podrás cambiarlo.</p>
    <form action="procesarRegistro.php" method="post" id="miFormulario">
        <div class="contenedor1">
            <label for="nombre">Nombre de Usuario:</label><br>
            <input class="contenedor-inicio" id="nombre" type="text" name="nombre" required><br>
            <label for="dinero">Dinero:</label><br>
            <input class="contenedor-inicio" id="dinero" type="number" name="dinero" required><br>
            <label for="contraseña">Contraseña:</label><br>
            <input class="contenedor-inicio" id="contraseña" type="password" name="contraseña" required><br>
            <label for="rol">Rol:</label><br><br>
            <input type="radio" name="rol" value="Administrador" checked>Administrador<br>
            <input type="radio" name="rol" value="Cliente">Cliente<br>
            <input type="radio" name="rol" value="Visitante">Visitante<br><br>
            <input class="contenedor-inicio" type="submit" value="Registrase">
            <p><a href="index.php">Volver</a></p>
        </div>
    </form>
    </div>
    </div>
</body>
</html>