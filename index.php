<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Captura de datos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dive">
        <h1>Captura de datos personales</h1>
        <br>
        <h2>Ingresa los datos que se te piden</h2>
        <p>Mi primera encuesta</p>
        <hr>

        <form action="resultados.php" method="POST">
            <label>Nombres</label>
            <input type="text" name="nombre" /><hr>
            <label>Apellidos</label>
            <input type="text" name="apellidos" /><hr>
            <label>Correo</label>
            <input type="text" name="correo" /><hr>
            <label>Edad</label>
            <input type="text" name="edad" /><hr>
            <label>Fecha nacimiento</label>
            <input type="date" name="nacimiento" /><hr>
            <label>Ciudad donde vives</label>
            <input type="text" name="natal" /><hr>
            <label>Pasatiempo favorito</label>
            <input type="text" name="pasat" /><hr>
            
            <button type="submit">Ingresar datos</button>
            
        </form>
    </div>

</body>
</html>
