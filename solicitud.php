<?php
include 'conexion.php'; 

$gato_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$nombre_gato = "el gato solicitado"; 

if ($gato_id > 0) {
    $sql = "SELECT nombre FROM gatos WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $gato_id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($resultado->num_rows == 1) {
        $gato_data = $resultado->fetch_assoc();
        $nombre_gato = htmlspecialchars($gato_data['nombre']);
    }
    $stmt->close();
}

$mensaje_post = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_solicitud'])) {
    
    $nombre_solicitante = htmlspecialchars($_POST['nombre_solicitante']);
    $gato_nombre_form = htmlspecialchars($_POST['gato_nombre']);

    $mensaje_post = "<div style='background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;'>
                         ✅ ¡Gracias, **$nombre_solicitante**! Tu solicitud para adoptar a **$gato_nombre_form** ha sido recibida y será revisada pronto.
                     </div>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Solicitud de Adopción - Garritas 🐾</title>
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
        .formulario-contenedor input[type="email"] {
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
            <h2>Formulario de Adopción para <?php echo $nombre_gato; ?></h2>
            
            <?php echo $mensaje_post; ?>

            <form action="solicitud.php?id=<?php echo $gato_id; ?>" method="POST">
                
                <input type="hidden" name="gato_id" value="<?php echo $gato_id; ?>">
                <input type="hidden" name="gato_nombre" value="<?php echo $nombre_gato; ?>">

                <label for="nombre_solicitante">Tu Nombre Completo:</label>
                <input type="text" id="nombre_solicitante" name="nombre_solicitante" required>

                <label for="email">Tu Correo Electrónico:</label>
                <input type="email" id="email" name="email" required>

                <label for="direccion">Tu Dirección:</label>
                <input type="text" id="direccion" name="direccion" required>

                <label for="motivos">Motivos de la Adopción y Experiencia con Gatos:</label>
                <textarea id="motivos" name="motivos" rows="6" required></textarea>

                <button type="submit" name="submit_solicitud">Enviar Solicitud</button>
            </form>

        </div>
    </main>

    <footer>
        <p>&copy; 2025 Garritas. Proyecto CRUD Cliente-Servidor.</p>
    </footer>
</body>
</html>

<?php
$conexion->close();
?>