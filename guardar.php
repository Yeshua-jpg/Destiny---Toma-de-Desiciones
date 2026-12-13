<?php
// Conectamos con el servidor usando mysqli
$conexion = mysqli_connect("localhost", "root", "", "destiny_db");

// Verificamos la conexión
if (!$conexion) {
    die("No se pudo conectar a la base de datos: " . mysqli_connect_error());
}

// Recuperar variables del formulario
$nombre = $_POST['nombre'];
$apellido_P = $_POST['apellido_P'];
$apellido_M = $_POST['apellido_M'];
$matricula = $_POST['matricula'];
$motivo = $_POST['motivo'];
$descripcion = $_POST['descripcion'];

// Hacemos la sentencia SQL
$sql = "INSERT INTO datos (nombre, apellido_P, apellido_M, matricula, motivo, descripcion) 
VALUES ('$nombre', '$apellido_P', '$apellido_M', '$matricula', '$motivo', '$descripcion')";

// Ejecutamos la sentenciaxampp
if (mysqli_query($conexion, $sql)) {
    echo "✅ ¡Tu reporte fue enviado con éxito!<br><a href='index.html'>Volver</a>";
    header("Location: index2.php");

} else {
    echo "Hubo algún error: " . mysqli_error($conexion);
}

// Cerramos la conexión
mysqli_close($conexion);
?>
