<?php
session_start();

$host = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "destiny_db";

$mysqli = new mysqli($host, $dbuser, $dbpass, $dbname);
if ($mysqli->connect_errno) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Campos correctos del formulario:
    $email = trim($_POST['Correo'] ?? '');
    $password = $_POST['Contrasena'] ?? '';

    if (!$email || !$password) {
        $error = "Ingresa correo y contraseña.";
    } else {

        // Buscar usuario por correo
        $stmt = $mysqli->prepare("SELECT id, correo, password_hash, nombre FROM usuarios WHERE correo = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($row = $res->fetch_assoc()) {

            // Si existe → verificar contraseña
            if (password_verify($password, $row['password_hash'])) {

                // Sesión
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['email'] = $row['correo'];
                $_SESSION['name'] = $row['nombre'];

                // Redirigir
                header("Location: progreso.php");
                exit;
            } else {
                $error = "Contraseña incorrecta.";
            }

        } else {
            // SI NO EXISTE usuario → redirigir a registro
            header("Location: register.php?correo=" . urlencode($email));
            exit;
        }

        $stmt->close();
    }
}

?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Iniciar sesión - Destiny</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="estilos_general.css">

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

</head>

<style>
/* ============================ VIDEO DE FONDO ============================ */
#bg-video {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    object-fit: cover;
    z-index: -1; opacity: 1;
}

/* ============================ CONTENEDOR DEL LOGIN ============================ */
.scenario {
    max-width: 450px;
    margin: 150px auto;
    padding: 25px;
    border-radius: 15px;
    background: rgba(0,0,0,0.45);
    backdrop-filter: blur(7px);
    color: white;
    text-align: center;
    box-shadow: 0 0 25px rgba(0,0,0,0.45);
}

.scenario input {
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

<body style="background-color: rgba(6, 88, 40, 0.678);">

<!-- VIDEO -->
<video autoplay muted loop id="bg-video">
    <source src="login.mp4" type="video/mp4">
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
        <li><a href="etica.html">Ética</a></li>
        <li><a href="economia.html">Economía</a></li>
        <li><a href="historia.html">Historia</a></li>
        <li><a href="progreso.php">Progreso</a></li>
        <li><a href="index2.php">Reportes</a></li>
        <li><a href="logout.php" style="color:#ff8a8a">Cerrar sesión</a></li>
      </ul>

    </nav>
</header>

<main>
<section class="scenario">

<?php if($error): ?>
<div style="color:#ffdede;padding:8px;border-radius:6px;background:#3b0f11;margin-bottom:8px">
    <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<form method="POST" action="login.php">
  <h3>Inicia Sesión</h3>

  <label>Correo</label>
  <input type="email" name="Correo" placeholder="ejemplo@dgeti.edu.mx" required>

  <label>Contraseña</label>
  <input type="password" name="Contrasena" required>

  <button type="submit">Entrar</button><br><br>

  <p>Si no tienes cuenta, regístrate <a href="register.php">aquí</a>.</p>
</form>

</section>
</main>

</body>
</html>
