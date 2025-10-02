<?php
require_once 'Conexion.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $conexion = new Conexion();
        $conn = $conexion->getConexion();

        $sql = "DELETE FROM estudiante WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header('Location: consultar.php?mensaje=eliminado');
            exit();
        } else {
            header('Location: consultar.php?mensaje=error');
            exit();
        }
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    header('Location: consultar.php');
    exit();
}
?>
