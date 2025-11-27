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

// 4. **Consulta SQL para crear la tabla 'articulos'**
// Incluimos IF NOT EXISTS para evitar errores si la tabla ya existe.
$sql = "CREATE TABLE IF NOT EXISTS articulos (
  id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  autor VARCHAR(50) NOT NULL,
  anio INT(4) NOT NULL
)";

// 5. **Ejecutar la consulta y verificar el resultado**
if ($mysqli->query($sql) === TRUE) {
    echo "✅ La tabla 'productos' se creó exitosamente en la base de datos **$nombre_bd**.";
} else {
    echo "❌ Error al crear la tabla: " . $mysqli->error;
}

// 6. **Cerrar la conexión**
// Es una buena práctica liberar el recurso del servidor.
$mysqli->close();

?>