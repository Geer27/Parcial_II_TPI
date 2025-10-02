<?php
require_once 'Conexion.php';

try {
    $conexion = new Conexion();
    $conn = $conexion->getConexion();

    $sql = "SELECT * FROM estudiante ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $estudiantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Estudiantes</title>
</head>
<body>
    <h2>Lista de Estudiantes</h2>

    <?php if (count($estudiantes) > 0): ?>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Fecha de Nacimiento</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
            <?php foreach ($estudiantes as $estudiante): ?>
                <tr>
                    <td><?php echo htmlspecialchars($estudiante['id']); ?></td>
                    <td><?php echo htmlspecialchars($estudiante['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($estudiante['telefono']); ?></td>
                    <td><?php echo htmlspecialchars($estudiante['fecha_de_nacimiento']); ?></td>
                    <td><?php echo htmlspecialchars($estudiante['direccion']); ?></td>
                    <td>
                        <a href="eliminar.php?id=<?php echo $estudiante['id']; ?>"
                           onclick="return confirm('¿Está seguro de eliminar este estudiante?');">
                            Eliminar
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No hay estudiantes registrados</p>
    <?php endif; ?>

    <br>
    <a href="insertar.php">Registrar Nuevo Estudiante</a>
</body>
</html>
