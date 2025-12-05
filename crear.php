<?php
include 'conexion.php'; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Garritas 🐾 - Subir Nuevo Gatito</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .formulario-contenedor {
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .formulario-contenedor label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        .formulario-contenedor input[type="text"], 
        .formulario-contenedor textarea, 
        .formulario-contenedor select,
        .formulario-contenedor input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .formulario-contenedor button {
            background-color: #4CAF50;
            color: white;
            padding: 12px 20px;
            margin-top: 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .formulario-contenedor button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <header>
        <h1>🐈 Garritas: Adopta un Amigo</h1>
        <nav>
            <a href="index.php">Inicio (Ver Gatos)</a>
            <a href="crear.php">Subir Nuevo Gatito</a>
            <a href="#">Panel de Administración</a>
        </nav>
    </header>

    <main>
        <div class="formulario-contenedor">
            <h2>Subir Nuevo Gatito a la Galería</h2>
            
            <?php
            if (isset($_POST['submit'])) {
                
                $directorio_destino = "fotos_gatos/"; 
                $uploadOk = 1;
                $foto_url = ""; 

                $nombre_archivo_base = basename($_FILES["foto"]["name"]);
                $nombre_unico = uniqid() . "_" . $nombre_archivo_base;
                $ruta_destino = $directorio_destino . $nombre_unico;

                if (move_uploaded_file($_FILES["foto"]["tmp_name"], $ruta_destino)) {
                    $foto_url = $ruta_destino;
                    $uploadOk = 1;
                } else {
                    echo "<p style='color: red; font-weight: bold;'>❌ Error al subir el archivo o moverlo al servidor. Asegúrate que la carpeta 'fotos_gatos' exista y tenga permisos.</p>";
                    $uploadOk = 0;
                }

                if ($uploadOk == 1) {
                    $nombre = $_POST['nombre'];
                    $raza = $_POST['raza'];
                    $edad = (int)$_POST['edad']; 
                    $descripcion = $_POST['descripcion'];
                    $estado = "disponible";

                    $sql = "INSERT INTO gatos (nombre, raza, edad, descripcion, estado, foto) 
                            VALUES (?, ?, ?, ?, ?, ?)";
                    
                    $stmt = $conexion->prepare($sql);

                    if ($stmt === FALSE) {
                        die("<p style='color: red;'>Error al preparar la sentencia: " . $conexion->error . "</p>");
                    }

                    $stmt->bind_param("ssisss", $nombre, $raza, $edad, $descripcion, $estado, $foto_url);

                    if ($stmt->execute()) {
                        echo "<p style='color: green; font-weight: bold;'>✅ ¡El gatito " . htmlspecialchars($nombre) . " fue subido correctamente a la galería!</p>";
                    } else {
                        echo "<p style='color: red; font-weight: bold;'>❌ Error al guardar el gatito: " . $stmt->error . "</p>";
                    }

                    $stmt->close();
                }
                $conexion->close();
            }
            ?>

            <form action="crear.php" method="POST" enctype="multipart/form-data"> 
                
                <label for="nombre">Nombre del Gatito:</label>
                <input type="text" id="nombre" name="nombre" required>

                <label for="raza">Raza / Tipo de Pelaje:</label>
                <input type="text" id="raza" name="raza" required>

                <label for="edad">Edad (en años o meses):</label>
                <input type="number" id="edad" name="edad" min="1" required>

                <label for="descripcion">Descripción para Adopción:</label>
                <textarea id="descripcion" name="descripcion" rows="4" required></textarea>
                
                <label for="foto">Foto del Gatito:</label>
                <input type="file" id="foto" name="foto" accept="image/*" required>

                <input type="hidden" name="estado" value="disponible">

                <button type="submit" name="submit">Guardar Gatito</button>
            </form>

        </div>
    </main>

    <footer>
        <p>&copy; 2025 Garritas. Proyecto CRUD Cliente-Servidor.</p>
    </footer>
</body>
</html>