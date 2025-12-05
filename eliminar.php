<?php
include 'conexion.php';

if (isset($_GET['id'])) {
    $gato_id = (int)$_GET['id'];

    $sql = "DELETE FROM gatos WHERE id = ?";
    
    $stmt = $conexion->prepare($sql);

    $stmt->bind_param("i", $gato_id);

    if ($stmt->execute()) {
        header("Location: index.php?status=deleted");
        exit();
    } else {
        header("Location: index.php?status=error&msg=" . urlencode($stmt->error));
        exit();
    }
    
    $stmt->close();
    $conexion->close();

} else {
    header("Location: index.php");
    exit();
}
?>