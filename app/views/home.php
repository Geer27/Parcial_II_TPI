<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?? 'Mi Proyecto' ?></title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>
    <div class="container">

        <h1><?= $titulo ?></h1>
        <p><?= $mensaje ?></p>

        <a href="/">Volver al inicio</a>
        <br>
        <a href="/credito">Ir a calcular el credito</a>
    </div>

    <script src="/public/js/app.js"></script>
</body>
</html>
