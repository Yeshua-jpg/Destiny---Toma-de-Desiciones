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
    // Recoger y sanitizar
    $nombre = trim($_POST['Nombre'] ?? '');
    $apellido_p = trim($_POST['Apellido_p'] ?? '');
    $apellido_m = trim($_POST['Apellido_m'] ?? '');
    $turno = $_POST['Turno'] ?? '';
    $matricula = trim($_POST['Matricula'] ?? '');
    $telefono = trim($_POST['Telefono'] ?? '');
    $correo = trim($_POST['Correo'] ?? '');
    $password = $_POST['Contrasena'] ?? '';

    if (!$nombre || !$apellido_p || !$matricula || !$correo || !$password) {
        $error = "Por favor completa los campos obligatorios.";
    } else {
        // Validar email básico
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $error = "Correo inválido.";
        } else {
            // Verificar unicidad matricula/email
            $stmt = $mysqli->prepare("SELECT id FROM usuarios WHERE correo = ? OR matricula = ? LIMIT 1");
            $stmt->bind_param("ss", $correo, $matricula);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $error = "Ya existe un usuario con ese correo o matrícula.";
                $stmt->close();
            } else {
                $stmt->close();
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $mysqli->prepare("INSERT INTO usuarios (nombre, apellido_p, apellido_m, turno, matricula, telefono, correo, password_hash) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssssss", $nombre, $apellido_p, $apellido_m, $turno, $matricula, $telefono, $correo, $hash);
                if ($stmt->execute()) {
                    $user_id = $stmt->insert_id;
                    $stmt->close();

                    // Insertar fila progreso
                    $stmt2 = $mysqli->prepare("INSERT INTO progreso (id_usuario, etica, economia, historia) VALUES (?, 0, 0, 0)");
                    $stmt2->bind_param("i", $user_id);
                    $stmt2->execute();
                    $stmt2->close();

                    // Loguear y redirigir
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['name'] = $nombre;
                    $_SESSION['email'] = $correo;

                    header("Location: progreso.php");
                    exit;
                } else {
                    $error = "Error al crear el usuario: " . $mysqli->error;
                }
            }
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registro - Destiny</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="estilos_general.css">
  <style>
    /* Mantén estilo similar a login.php (escenario) */
    /* Puedes usar tu CSS ya existente; esto es mínimo */
   
    .error{ background:#3b0f11; color:#ffdede; padding:8px; border-radius:6px; margin-bottom:8px}
  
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
  
  </style>
</head>
<body>

<!-- VIDEO DE FONDO -->
    <video autoplay muted loop id="bg-video">
        <source src="login.mp4" type="video/mp4">
    </video>

<header>
  <nav><div class="logo">Destiny</div>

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
        <li><a href="login.php">Progreso</a></li>
        <li><a href="index2.php">Reportes</a></li>
      </ul>

</nav>

</header>
<main>
<section class="scenario">
<center>
  <h3>Registro</h3>
</center>
  <?php if($error): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?>
  <form method="POST" action="">
    <label for="Nombre">Nombre (s):</label>
    <input type="text" id="Nombre" name="Nombre" placeholder="Ingresa tu nombre" required>

    <label for="APELLIDO_PATERNO">Apellido paterno:</label>
    <input type="text" id="APELLIDO_PATERNO" name="Apellido_p" placeholder="Apellido paterno" required>

    <label for="APELLIDO_MATERNO">Apellido materno:</label>
    <input type="text" id="APELLIDO_MATERNO" name="Apellido_m" placeholder="Apellido materno">

    <label>Turno:</label>
  <center>
    <label class="radio-box"><span>Matutino</span><input type="radio" name="Turno" value="Matutino" required></label>
    <label class="radio-box"><span>Vespertino</span><input type="radio" name="Turno" value="Vespertino" required></label>
  </center>
    <label for="MATRICULA">Matrícula:</label>
    <input type="text" id="MATRICULA" name="Matricula" required>

    <label for="TELEFONO">Teléfono:</label>
    <input type="tel" id="TELEFONO" name="Telefono">

    <label for="CORREO">Correo:</label>
    <input type="email" id="CORREO" name="Correo" required>

    <label for="CONTRASEÑA">Contraseña:</label>
    <input type="password" id="CONTRASEÑA" name="Contrasena" required>

    <button type="submit">Registrarme</button>
  </form>
</section>
</main>
</body>
</html>
