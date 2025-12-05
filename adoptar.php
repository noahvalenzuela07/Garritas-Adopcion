<?php
include 'conexion.php';

if (isset($_GET['id'])) {
    $gato_id = (int)$_GET['id'];
    $nuevo_estado = 'adoptado';

    $sql = "UPDATE gatos SET estado = ? WHERE id = ?";
    
    $stmt = $conexion->prepare($sql);

    $stmt->bind_param("si", $nuevo_estado, $gato_id);

    // 4. Ejecutar la Sentencia
    if ($stmt->execute()) {
        header("Location: index.php?status=success&gato=$gato_id");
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