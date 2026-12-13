<?php
$conexion = mysqli_connect("localhost", "root", "", "destiny_db");

if (!$conexion) {
    die("❌ Error al conectar: " . mysqli_connect_error());
}

$matricula = $_POST['matricula'] ?? null;
$motivo = $_POST['motivo'] ?? null;
$descripcion = $_POST['descripcion'] ?? null;

if (!$matricula || !$motivo || !$descripcion) {
    die("❌ Faltan datos en el formulario. Verifica los inputs.");
}

$sql = "UPDATE datos SET motivo = ?, descripcion = ? WHERE matricula = ?";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "ssi", $motivo, $descripcion, $matricula);

if (mysqli_stmt_execute($stmt)) {
    echo "Reporte actualizado correctamente.<br><a href='update.html'>Volver</a>";
    header("Location: update.html");
} else {
    echo "Error: " . mysqli_error($conexion);
}

mysqli_close($conexion);
?>
