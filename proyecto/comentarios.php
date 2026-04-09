<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comentarios</title>
</head>
<body>
    <h1>Comentarios</h1>
    <form action="procesarComentario.php" method="post">
        <input type="hidden" name="id_vivienda" value="id_vivienda">
        Escriba su comentario acerca de esta vivienda:
        <textarea name="comentario" placeholder="Escribe tu comentario"></textarea>
        <input type="submit" value="Enviar comentario">
    </form>
</body>
</html>