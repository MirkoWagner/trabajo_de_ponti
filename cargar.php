<?php

$servidor = "localhost";
$usuario = "root";
$contrasena = ""; 
$nombre_bd = "museo";

$mysqli = new mysqli($servidor, $usuario, $contrasena, $nombre_bd);

if ($mysqli->connect_error) {
    die("❌ Error de conexión: " . $mysqli->connect_error);
}

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Recolección de datos
    $nombre = trim($_POST['nombre']);
    $autor  = trim($_POST['autor']);
    $anio   = (int)$_POST['anio']; // 👈 directo como int

    // 2. Validación básica
    if (!empty($nombre) && !empty($autor) && $anio >= 1000 && $anio <= 2100) {
        $sql = "INSERT INTO articulos (nombre, autor, anio) VALUES (?, ?, ?)";

        $stmt = $mysqli->prepare($sql);

        if ($stmt === false) {
            $mensaje = "<p style='color:red;'>❌ Error en la consulta: " . $mysqli->error . "</p>";
        } else {
            $stmt->bind_param("ssi", $nombre, $autor, $anio);

            if ($stmt->execute()) {
                $mensaje = "<p style='color:green;'>✅ Obra '$nombre' agregada! (Año: $anio)</p>";
            } else {
                $mensaje = "<p style='color:red;'>❌ Error al insertar: " . $stmt->error . "</p>";
            }

            $stmt->close();
        }
    } else {
        $mensaje = "<p style='color:orange;'>⚠️ Completá bien los datos (año entre 1000 y 2100).</p>";
    }
}

$mysqli->close();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cargar Artículo</title>
</head>
<body>

    <h1>Cargar obra - Museo</h1>
    <?php echo $mensaje; ?>

    <form method="POST">
        <label for="nombre">Nombre de la obra:</label><br>
        <input type="text" id="nombre" name="nombre" required><br><br>
        
        <label for="autor">Autor:</label><br>
        <input type="text" id="autor" name="autor" required><br><br>

        <label for="anio">Año:</label><br>
        <input type="number" id="anio" name="anio" min="1000" max="2100" required><br><br>

        <button type="submit">Guardar Obra</button>
    </form>
<button><a href="index.php">volver</a></button> <br>
<button><a href="lista_articulos.php">Listado de Articulos</a></button>
</body>
</html>
