<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caja de credito</title>
</head>
<body>
    <h2>Datos para calculo de credito</h2>
    <form action="procesarDatos" method="post">
        <label for="name">Nombre:</label>
        <input type="text" name="name"> <br><br>

        <label for="correo">Correo:</label>
        <input type="text" name="correo"> <br><br>

        <label for="dui">Dui:</label>
        <input type="text" name="dui"> <br><br>

        <button type="submit">Envio de datos</button>
    </form>
</body>
</html>

<?php
    if($_POST){
        
    }

?>