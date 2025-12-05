<?php
include 'conexion.php'; 

$es_admin = (isset($_GET['modo']) && $_GET['modo'] === 'adminsecreto');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Garritas 🐾 - Adopción de Gatos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    if (isset($_GET['status'])) {
        $status = $_GET['status'];
        if ($status === 'success') {
            echo "<div style='background-color: #d4edda; color: #155724; padding: 10px; text-align: center; font-weight: bold;'>¡Gato adoptado con éxito! 🎉 El registro ha sido actualizado.</div>";
        } elseif ($status === 'deleted') {
            echo "<div style='background-color: #ffcccc; color: #cc0000; padding: 10px; text-align: center; font-weight: bold;'>🗑️ ¡Gato eliminado correctamente del sistema!</div>";
        } elseif ($status === 'error') {
            echo "<div style='background-color: #f8d7da; color: #721c24; padding: 10px; text-align: center; font-weight: bold;'>Hubo un error: " . htmlspecialchars($_GET['msg']) . "</div>";
        }
    }
    ?>
    
    <header>
        <h1>🐈 Garritas: Adopta un Amigo</h1>
        <nav>
            <a href="index.php">Inicio (Ver Gatos)</a>
            <a href="crear.php">Subir Nuevo Gatito</a>
            <a href="index.php?modo=adminsecreto">Panel de Administración</a> 
        </nav>
    </header>

    <main>
        <h2>Gatos Disponibles para Adopción</h2>
        <div id="galeria-gatos">
            
            <?php
                $sql = "SELECT id, nombre, raza, edad, descripcion, estado, foto FROM gatos ORDER BY id DESC";
                $resultado = $conexion->query($sql);

                if ($resultado === FALSE) {
                    echo "<p style='color: red; font-weight: bold;'>❌ Error de Consulta SQL: " . $conexion->error . "</p>";
                } 
                elseif ($resultado->num_rows > 0) {
                    while($gato = $resultado->fetch_assoc()) {
                        $clase_estado = ($gato['estado'] === 'adoptado') ? 'adoptado' : 'disponible';
                        $texto_estado = ($gato['estado'] === 'adoptado') ? 'Adoptado' : '¡Disponible!';

                        echo "<div class='gato-card $clase_estado'>";
                            
                            if (!empty($gato['foto'])) {
                                echo "<img src='" . htmlspecialchars($gato['foto']) . "' alt='Foto de " . htmlspecialchars($gato['nombre']) . "'>";
                            }
                            
                            echo "<div class='gato-card-body'>"; 

                            echo "<h3>" . htmlspecialchars($gato['nombre']) . "</h3>";
                            echo "<p><strong>Estado:</strong> " . $texto_estado . "</p>";
                            echo "<p><strong>Raza:</strong> " . htmlspecialchars($gato['raza']) . "</p>";
                            echo "<p><strong>Edad:</strong> " . htmlspecialchars($gato['edad']) . " años/meses</p>";
                            echo "<p>" . htmlspecialchars($gato['descripcion']) . "</p>";

                            if ($es_admin) {
                                if ($gato['estado'] === 'disponible') {
                                    echo "<a href='adoptar.php?id=" . $gato['id'] . "' class='btn-adoptar' style='background-color: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; display: block; margin-top: 10px;'>Marcar como Adoptado</a>";
                                }
                                
                                echo "<br><a href='eliminar.php?id=" . $gato['id'] . "' 
                                    onclick=\"return confirm('⚠️ ¿Estás seguro de que quieres eliminar permanentemente a " . htmlspecialchars($gato['nombre']) . "?');\"
                                    style='color: white; background-color: #dc3545; padding: 5px 10px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px; font-size: 0.9em;'>
                                    Eliminar Gato
                                </a>";
                            } else {
                                if ($gato['estado'] === 'disponible') {
                                    echo "<a href='solicitud.php?id=" . $gato['id'] . "' class='btn-adoptar' style='background-color: #4CAF50; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; display: block; margin-top: 10px;'>¡Me interesa! (Solicitar Adopción)</a>";
                                }
                            }
                            
                            echo "</div>"; 
                        echo "</div>"; 
                    }
                } else {
                    echo "<p>¡Por el momento no hay gatitos disponibles para adopción! 😢 Usa la opción 'Subir Nuevo Gatito' para empezar.</p>";
                }

                $conexion->close();
            ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Garritas. Proyecto CRUD Cliente-Servidor.</p>
    </footer>
</body>
</html>