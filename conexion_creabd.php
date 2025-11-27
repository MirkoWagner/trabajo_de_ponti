<?php

// 1. **Definir la información de conexión**
$servidor = "localhost"; // O "127.0.0.1"
$usuario = "root";
$contrasena = ""; // Contraseña vacía

// 2. **Establecer la conexión**
// Intentamos conectar al servidor (sin especificar una BD aún)
$mysqli = new mysqli($servidor, $usuario, $contrasena);

// Verificar la conexión
if ($mysqli->connect_error) {
    die("❌ Error de conexión: " . $mysqli->connect_error);
}

// 3. **Definir la consulta SQL para crear la base de datos**
$nombre_bd = "museo"; // Cambia esto por el nombre que desees
$sql = "CREATE DATABASE IF NOT EXISTS $nombre_bd CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";

// 4. **Ejecutar la consulta**
if ($mysqli->query($sql) === TRUE) {
    echo "✅ Base de datos **$nombre_bd** creada exitosamente o ya existía.";
} else {
    echo "❌ Error al crear la base de datos: " . $mysqli->error;
}

// 5. **Cerrar la conexión**
$mysqli->close();

?>