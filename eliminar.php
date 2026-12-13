<?php
$conexion = mysqli_connect("localhost", "root", "", "destiny_db");

if (!$conexion) {
    die("❌ Error al conectar: " . mysqli_connect_error());
}

$matricula = $_POST['matricula'] ?? null;

if (!$matricula) {
    die("❌ No se recibió la matrícula. Verifica el formulario.");
}

$sql = "DELETE FROM datos WHERE matricula = ?";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $matricula);

if (mysqli_stmt_execute($stmt)) {
    echo "Reporte eliminado correctamente.<br><a href='delete.html'>Volver</a>";
    header("Location: delete.html");
} else {
    echo "Error: " . mysqli_error($conexion);
}

mysqli_close($conexion);
?>
