<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Resultado de datos!</title>
     <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dive2">
        <h1>Resultados</h1>
        <br>
        
        <center>
            <img src="img/imagen.gif" />

            <?php
               
                $nombre = $_POST['nombre'];
                $apellidos = $_POST['apellidos'];
                $edad = $_POST['edad'];
                $correo = $_POST['correo'];
                $fnacimiento = $_POST['nacimiento'];
                $cnatal = $_POST['natal'];
                $pasatif = $_POST['pasat'];


                echo '<p><b>Nombres: </b>'.$nombre.' '.$apellidos.'</p>'; 
                echo '<p><b>Fecha de nacimiento: </b>'.$fnacimiento.'</p>'; 
                echo '<p><b>Edad: </b>'.$edad.'</p>'; 
                echo '<p><b>Correo: </b>'.$correo.'</p>'; 
                echo '<p><b>Ciudad donde vives: </b>'.$cnatal.'</p>'; 
                echo '<p><b>Pasatiempo: </b>'.$pasatif.'</p>'; 
            ?>
            <h2>Bien hecho¡¡</h2>   
            <button onclick="Alert.render('You look very pretty today.')" class="btn">¡Volver a Ingresar!</button>

        </center>    

    </div>


    <div id="popUpOverlay"></div>
    <div id="popUpBox">
        <div id="box">
            <i class="fas fa-question-circle fa-5x"></i>
            <h1>¿Volver a ingresar datos?</h1>
            <div id="closeModal"></div>
        </div>
    </div>

    <script src="js/app.js"></script>    
</body>

</html>
