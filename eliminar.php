<?php

$servidor = "localhost";
$usuario = "root";
$contrasena = ""; 
$nombre_bd = "museo"; 

$mysqli = new mysqli($servidor, $usuario, $contrasena, $nombre_bd);


if ($mysqli->connect_error) {
    die("❌ Error de conexión: " . $mysqli->connect_error);
}

$articulos = [];
$mensaje = '';

$sql = "
    SELECT 
        id,
        anio,
        nombre,
        autor
    FROM 
        articulos
    ORDER BY 
        anio, nombre, autor
";

// Como esta consulta es solo de lectura (SELECT) y no contiene variables externas,
// podemos usar la función query() de forma directa.
$resultado = $mysqli->query($sql);

if ($resultado) {
    // Verificar si se encontraron resultados
    if ($resultado->num_rows > 0) {
        // Almacenar todos los resultados en un array
        while ($fila = $resultado->fetch_assoc()) {
            $articulos[] = $fila;
        }
    } else {
        $mensaje = "<p style='color: orange;'>No hay articulos registrados.</p>";
    }
    
    $resultado->free(); // Liberar el conjunto de resultados

} else {
    // Manejo de error si la consulta SQL falló
    $mensaje = "<p style='color: red;'>Error en la consulta SQL: " . $mysqli->error . "</p>";
}

// Cerrar la conexión
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Alumnos por Curso</title>
    <style>
        table { width: 80%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h1>Listado de Alumnos y Cursos Asignados</h1>

    <?php echo $mensaje; ?>

    <?php if (!empty($articulos)): ?>
        <table>
            <thead>
                <tr>
                    <th>Año</th>
                    <th>Autor</th>
                    <th>Nombre</th>
                    <th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articulos as $articulo): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($articulo['anio']); ?></td>
                        <td><?php echo htmlspecialchars($articulo['autor']); ?></td>
                        <td><?php echo htmlspecialchars($articulo['nombre']); ?></td>
                        <td>
                            <a href="bajar.php?id=<?php echo htmlspecialchars($articulo['id']); ?>"
                               onclick="return confirm(<?php echo json_encode('¿Estás seguro de que quieres eliminar el artículo ' . $articulo['nombre'] . ' de ' . $articulo['autor'] . '?'); ?>);"
                               style="color: red;">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <hr>
    <p>
        <a href="cargar.php">Cargar un articulo</a> | 
        <a href="lista_articulos.php">Volver al listado</a> |
        <a href="index.php">Volver al menu</a>
    </p>

</body>
</html>