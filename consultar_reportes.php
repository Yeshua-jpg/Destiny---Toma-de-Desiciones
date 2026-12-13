<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "destiny_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$reportes = null;

// Si se envía la matrícula
if (isset($_GET['matricula'])) {

    $matricula = $_GET['matricula'];

    $sql = "SELECT nombre, motivo, descripcion
            FROM datos
            WHERE matricula = '$matricula'";

    $resultado = $conn->query($sql);

    if ($resultado->num_rows > 0) {
        $reportes = $resultado->fetch_all(MYSQLI_ASSOC);
    } else {
        $reportes = [];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Consulta de Reportes</title>
<link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="estilos_general.css">

  <!-- Script del menú -->
  <script defer>
    document.addEventListener("DOMContentLoaded", () => {
        const toggle = document.getElementById("menu-toggle");
        const menu = document.getElementById("menu");

        toggle.addEventListener("click", () => {
            menu.classList.toggle("menu-open");
        });

        // Cerrar el menú después de hacer clic en una opción
        document.querySelectorAll("#menu a").forEach(link => {
            link.addEventListener("click", () => {
                menu.classList.remove("menu-open");
            });
        });
    });
  </script>

<style>
#bg-video {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: -1;
}

.scenario {
    max-width: 700px;
    margin: 140px auto;
    padding: 25px;
    border-radius: 15px;
    background: rgba(73, 71, 71, 0.45);
    backdrop-filter: blur(7px);
    color: white;
    text-align: center;
    box-shadow: 0 0 25px rgba(0, 0, 0, 0.45);
}

.container {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    width: 550px;
    margin: auto;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
}

h2 {
    text-align: center;
    color: #2c3e50;
}

/* Inputs */
input[type=number] {
    width: 100%;
    padding: 8px;
    margin: 5px 0;
    font-size: 15px;
}

/* Botón */
button {
    background: rgba(6, 88, 40, 0.678);
    color: #fff;
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    width: 100%;
    margin-top: 10px;
    font-size: 16px;
}
button:hover {
    background: rgba(6, 88, 40, 0.678);
}

/* Tabla */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table th {
    background: rgba(6, 88, 40, 0.678);
    color: white;
    padding: 10px;
    font-size: 16px;
}

table td {
    background: #0a1518ff;
    padding: 10px;
    border-bottom: 1px solid #ccc;
}

.no-result {
    color: red;
    text-align: center;
    margin-top: 15px;
    font-weight: bold;
}

/* ================= NAV ================= */
nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 25px;
    background: rgba(0, 0, 0, 0.45);
    backdrop-filter: blur(6px);
}

.logo {
    font-size: 1.8rem;
    color: white;
}

/* BOTÓN HAMBURGUESA */
.menu-toggle {
    display: flex;
    flex-direction: column;
    gap: 5px;
    cursor: pointer;
}

.menu-toggle .bar {
    width: 28px;
    height: 3px;
    background: white;
    transition: 0.4s;
}

/* MENÚ VERTICAL OCULTO */
.menu {
    position: absolute;
    top: 70px;
    right: 20px;
    background: rgba(6, 88, 40, 0.678);
    backdrop-filter: blur(7px);
    padding: 20px 25px;
    border-radius: 12px;
    list-style: none;
    display: none;
    flex-direction: column;
    gap: 18px;
    min-width: 180px;
    text-align: right;
}

.menu a {
    color: white;
    font-size: 1.1rem;
    text-decoration: none;
}

.menu-open {
    display: flex !important;
}

</style>
</head>

<body style="background-color: rgba(6, 88, 40, 0.678);">

<video autoplay muted loop id="bg-video">
    <source src="reportes.mp4" type="video/mp4">
</video>

<header>
<nav>
<div class="logo">Destiny</div>

 <!-- Botón hamburguesa -->
        <div class="menu-toggle" id="menu-toggle">
          <div class="bar"></div>
          <div class="bar"></div>
          <div class="bar"></div>
        </div>

<ul class="menu" id="menu">
<li><a href="index.html">Inicio</a></li>
<li><a href="index2.php">Reportes</a></li>
</ul>
</nav>
</header>

<section class="scenario">
    <h3>Consultar Reportes</h3>

<form method="get">
    <label>Matrícula del alumno:</label>
    <input type="number" name="matricula" required placeholder="Ejemplo: 1234">
    <button type="submit">Buscar</button>
</form>

<?php if ($reportes !== null): ?>

    <?php if (empty($reportes)): ?>
        <p class="no-result">❌ No se encontraron reportes para esta matrícula.</p>
    <?php else: ?>

    <table>
        <tr>
            <th>Nombre Usuario</th>
            <th>Motivo</th>
            <th>Descripción</th>
        </tr>

        <?php foreach ($reportes as $fila): ?>
        <tr>
            <td><?= $fila['nombre'] ?></td>
            <td><?= $fila['motivo'] ?></td>
            <td><?= $fila['descripcion'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <?php endif; ?>

<?php endif; ?>

</div>
</body>
</html>
