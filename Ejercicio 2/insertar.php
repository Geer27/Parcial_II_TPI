<?php
require_once 'Conexion.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $fecha_de_nacimiento = $_POST['fecha_de_nacimiento'] ?? '';
    $direccion = $_POST['direccion'] ?? '';

    if (!empty($nombre) && !empty($telefono) && !empty($fecha_de_nacimiento) && !empty($direccion)) {
        try {
            $conexion = new Conexion();
            $conn = $conexion->getConexion();

            $sql = "INSERT INTO estudiante (nombre, telefono, fecha_de_nacimiento, direccion) VALUES (:nombre, :telefono, :fecha_de_nacimiento, :direccion)";
            $stmt = $conn->prepare($sql);

            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':telefono', $telefono);
            $stmt->bindParam(':fecha_de_nacimiento', $fecha_de_nacimiento);
            $stmt->bindParam(':direccion', $direccion);

            if ($stmt->execute()) {
                $mensaje = '<div style="color: green; margin: 10px 0;">Estudiante registrado exitosamente</div>';
            }
        } catch (PDOException $e) {
            $mensaje = '<div style="color: red; margin: 10px 0;">Error: ' . $e->getMessage() . '</div>';
        }
    } else {
        $mensaje = '<div style="color: red; margin: 10px 0;">Todos los campos son requeridos</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Estudiante</title>
</head>
<body>
    <h2>Registrar Estudiante</h2>

    <?php echo $mensaje; ?>

    <form method="POST" action="">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br><br>

        <label>Teléfono:</label><br>
        <input type="tel" name="telefono" required><br><br>

        <label>Fecha de Nacimiento:</label><br>
        <input type="date" name="fecha_de_nacimiento" required><br><br>

        <label>Dirección:</label><br>
        <input type="text" name="direccion" required><br><br>

        <input type="submit" value="Registrar">
    </form>

    <br>
    <a href="consultar.php">Ver Estudiantes</a>
</body>
</html>
