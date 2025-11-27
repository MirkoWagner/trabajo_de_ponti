<?php
// 1. **Definir la información de conexión**
$servidor = "localhost";
$usuario = "root";
$contrasena = ""; 
$nombre_bd = "museo"; // La base de datos que ya tienes creada

// 2. **Establecer la conexión y seleccionar la base de datos**
// El cuarto parámetro ($nombre_bd) selecciona la BD al conectar.
$mysqli = new mysqli($servidor, $usuario, $contrasena, $nombre_bd);

// 3. **Verificar si la conexión falló**
if ($mysqli->connect_error) {
    // Si hay un error, el script se detiene y muestra el mensaje.
    die("❌ Error de conexión: " . $mysqli->connect_error);
}

$mensaje = '';

// Verificar si se ha recibido el legajo del alumno
if (isset($_GET['id'])) {
    // Sanitizar y validar el legajo (debería ser un integer o string según tu DB)
    // Asumimos que legajo_alumno es un string (s) si es alfanumérico. 
    // Si es un ID numérico puro, usar 'i'. Usaremos 's' por seguridad y flexibilidad.
    $articulo_a_eliminar = trim($_GET['id']); 

    if (!empty($articulo_a_eliminar)) {
        
        // 1. Consulta SQL de eliminación (DELETE)
        $sql = "DELETE FROM articulos WHERE id = ?";

        // 2. Preparar la consulta
        $stmt = $mysqli->prepare($sql);
        
        if ($stmt === false) {
             $mensaje = "<p style='color: red;'>Error en la preparación de la consulta: " . $mysqli->error . "</p>";
        } else {
            // 3. Asignar (bind) el parámetro: 's' = string
            $stmt->bind_param("i", $articulo_a_eliminar);

            // 4. Ejecutar la consulta
            if ($stmt->execute()) {
                // Verificar si se eliminó alguna fila
                if ($stmt->affected_rows > 0) {
                    $mensaje = "<p style='color: green;'>¡Articulo con id $articulo_a_eliminar eliminado con éxito!</p>";
                } else {
                    $mensaje = "<p style='color: orange;'>No se encontró un articulo con el id $articulo_a_eliminar.</p>";
                }
            } else {
                // Posible error si la eliminación falla por alguna restricción (poco probable para un registro hijo)
                $mensaje = "<p style='color: red;'>Error al intentar eliminar el articulo: " . $stmt->error . "</p>";
            }

            // 5. Cerrar el statement
            $stmt->close();
        }
    } else {
        $mensaje = "<p style='color: orange;'>El id del articulo no puede estar vacío.</p>";
    }
} else {
    $mensaje = "<p style='color: orange;'>Debe especificar el id del articulo a eliminar.</p>";
}

// 6. Cierra la conexión
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Baja de Articulos (MySQLi)</title>
</head>
<body>

    <h1>Resultado de la Baja de Articulos</h1>
    <?php echo $mensaje; ?>
    
    <hr>
    <p>
        <a href="lista_articulos.php">Volver al Listado de Articulos</a> | 
        <a href="cargar.php">Cargar Nuevo Articulo</a>
    </p>

</body>
</html>