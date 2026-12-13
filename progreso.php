<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$host = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "destiny_db";

$mysqli = new mysqli($host, $dbuser, $dbpass, $dbname);
if ($mysqli->connect_errno) {
    die("DB error: " . $mysqli->connect_error);
}

$user_id = intval($_SESSION['user_id']);

$stmt = $mysqli->prepare("SELECT u.nombre, u.matricula, p.etica, p.economia, p.historia FROM usuarios u JOIN progreso p ON u.id = p.id_usuario WHERE u.id = ? LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
if (!$row = $res->fetch_assoc()) {
    echo "No se encontró usuario/progreso.";
    exit;
}

$etica = intval($row['etica']);
$economia = intval($row['economia']);
$historia = intval($row['historia']);

// Conversión a porcentaje REAL para barras individuales
$etica_percent = ($etica / 33) * 100;
$economia_percent = ($economia / 33) * 100;
$historia_percent = ($historia / 33) * 100;

// Progreso total (suma de puntos = máximo 99)
$total_percent = $etica + $economia + $historia;

// Determinar logro
$achieved = $total_percent >= 60;

?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Progreso - Destiny</title>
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
  body{font-family:Arial;margin:0;background:#071124;color:#fff}
  header { background: linear-gradient(90deg,#1e3a8a,#1e6540); padding:10px 20px;}
  .logo{font-size:1.6rem;color:#fff;text-shadow:0 0 12px #60a5fa}
  .card{max-width:900px;margin:80px auto;padding:24px;background:rgba(0,0,0,0.45);border-radius:12px;box-shadow:0 6px 30px rgba(0,0,0,0.6)}
  h2{color:#cfe7ff;text-align:center}
  .row{display:flex;gap:20px;align-items:center}
  .col{flex:1}
  .bar-wrap{background:rgba(255,255,255,0.08);height:24px;border-radius:12px;overflow:hidden}
  .bar{height:100%;background:linear-gradient(90deg,#3b82f6,#60a5fa);width:0;}
  .stat{font-weight:700;margin-bottom:6px}
  .percent{font-size:1.2rem}
  .achieve{
    padding:12px;
    border-radius:8px;
    background:linear-gradient(90deg,#10b981,#059669);
    color:#fff;
    margin-top:12px;
    text-align:center;
  }

 /* ============================
           VIDEO DE FONDO
        ============================ */
        #bg-video {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
            opacity: 1;
        }

        /* ============================
           CONTENEDOR DEL ESCENARIO
        ============================ */
        .scenario {
            max-width: 450px;
            margin: 150px auto;
            padding: 25px;
            border-radius: 15px;

            /* Efecto transparente */
            backdrop-filter: blur(7px);
              color: white;
            text-align: center;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.45);
            background: rgba(73, 71, 71, 0.45);
        }

        .scenario input, select, textarea{
          background: rgba(6, 88, 40, 0.678);
        }

        .scenario button {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 15px;
            transition: 0.3s;
            background: rgba(6, 88, 40, 0.678);
        }

        .scenario button:hover {
            transform: scale(1.03);
            opacity: 0.9;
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

  <!-- VIDEO DE FONDO -->
    <video autoplay muted loop id="bg-video">
        <source src="progreso.mp4" type="video/mp4">
    </video>

<header>
  <nav>
    <div class="logo">Destiny</div>

<div class="menu-toggle" id="menu-toggle">
        <div class="bar"></div>
        <div class="bar"></div>
        <div class="bar"></div>
      </div>

      <ul class="menu" id="menu">
        <li><a href="index.html">Inicio</a></li>
        <li><a href="etica.html" class="active">Ética</a></li>
        <li><a href="economia.html">Economía</a></li>
        <li><a href="historia.html">Historia</a></li>
        <li><a href="progreso.php">Progreso</a></li>
        <li><a href="index2.php">Reportes</a></li>
        <li><a href="logout.php" style="color:#ff8a8a">Cerrar sesión</a></li>
      </ul>

  </nav>
</header>

<main>


<div class="card">
  <h2>Panel de Progreso</h2>
  <p>Usuario: <?=htmlspecialchars($_SESSION['name'])?> — Matrícula: <?=htmlspecialchars($row['matricula'])?></p>

  <div class="col">
    <div class="stat">Ética: <?= $etica ?> / 33</div>
<div class="bar-wrap"><div class="bar" style="width:<?= $etica_percent ?>%"></div></div>
  </div>

  <div style="height:16px"></div>

  <div class="col">
    <div class="stat">Economía: <?= $economia ?> / 33</div>
<div class="bar-wrap"><div class="bar" style="width:<?= $economia_percent ?>%"></div></div>
  </div>

  <div style="height:16px"></div>

  <div class="col">
    <div class="stat">Historia: <?= $historia ?> / 33</div>
<div class="bar-wrap"><div class="bar" style="width:<?= $historia_percent ?>%"></div></div>
  </div>

  <hr style="margin:18px 0;border-color:rgba(255,255,255,0.06)">

  <div style="display:flex;justify-content:space-between;align-items:center">
    <div>
      <div class="percent">Progreso total: <strong><?= $total_percent ?>%</strong></div>
      <div style="font-size:0.9rem;color:#cfe7ff">Promedio de las 3 secciones</div>
    </div>

    <div style="width:300px">
      <div class="bar-wrap">
        <div class="bar" style="width:<?= $total_percent ?>%; background: linear-gradient(90deg,#f59e0b,#f97316)"></div>
      </div>
    </div>
</div>

<?php if($achieved): ?>
  <div class="achieve">✨¡Felicidades! Has alcanzado al menos 60% y 
  <br>
  desbloqueaste el logro.</div>
<?php else: ?>
  <div style="margin-top:12px;color:#ddd">Sigue avanzando para alcanzar el logro (>= 60%).</div>
<?php endif; ?>


  
</div>
  
  </body>
</body>
</html>
