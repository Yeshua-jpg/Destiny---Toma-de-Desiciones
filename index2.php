<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reportes - Destiny</title>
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
  
</head>

<style>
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
            background: rgba(73, 71, 71, 0.45);
            backdrop-filter: blur(7px);
              color: white;
            text-align: center;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.45);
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

<body style="background-color: rgba(6, 88, 40, 0.678);">

<!-- VIDEO DE FONDO -->
    <video autoplay muted loop id="bg-video">
        <source src="reportes.mp4" type="video/mp4">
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
      <form action="guardar.php" method="POST" id="formReporte">
        <h3>Enviar reporte</h3>

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" placeholder="Escribe tu Nombre" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="Solo se permiten letras y espacios">

        <label for="AP">Apellido Paterno:</label>
        <input type="text" id="AP" name="apellido_P" placeholder="Escribe tu Apellido Paterno" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="Solo se permiten letras y espacios">

        <label for="AM">Apellido Materno:</label>
        <input type="text" id="AM" name="apellido_M" placeholder="Escribe tu Apellido Materno" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="Solo se permiten letras y espacios">

        <label for="matricula">Matrícula:</label>
        <input type="int" id="mat" name="matricula" placeholder="Ejemplo: 12345" required>

        <label for="motivo">Motivo del reporte:</label>
        <select id="mot" name="motivo" required>
          <option value="">Selecciona...</option>
          <option value="Mejoras">Mejoras</option>
          <option value="Fallos">Fallos</option>
          <option value="Otro">Otro</option>
        </select>
        <label for="descripcion">Descripción:</label>
        <textarea id="desc" name="descripcion" rows="5" placeholder="Describe la situación..." required></textarea>

        <button type="submit" name="registro">Enviar Reporte</button>
      </form>

      <div id="mensaje"></div>
    </div>
    <p>Si quieres <a href="consultar_reportes.php">Consultar</a>, <a href="update.html">Actualizar</a> o <a href="delete.html">Eliminar</a> tu reporte has click en cualquiera de las dos opciones.</p>
 </section>
  </main>

  <!-- Scripts originales intactos + menú -->
  <script>
  // Validación
  document.getElementById('formReporte').addEventListener('submit', function(e) {
    e.preventDefault();
    const nombre = document.getElementById('nombre').value.trim();
    const apP = document.getElementById('AP').value.trim();
    const apM = document.getElementById('AM').value.trim();
    const mat = document.getElementById('mat').value.trim();
    const mot = document.getElementById('mot').value.trim();
    const desc = document.getElementById('desc').value.trim();
    const mensaje = document.getElementById('mensaje');
    if (!nombre || !apP || !apM || !mat || !mot || !desc) {
      mensaje.textContent = "Faltan datos";
      mensaje.style.color = "red";
    } else {
      mensaje.textContent = "¡Tu reporte fue enviado con éxito!";
      mensaje.style.color = "lime";
      this.submit();
    }
  });

  // Mensaje animado
  const mensaje = document.getElementById('mensaje');
  const observer = new MutationObserver(() => {
    if (mensaje.textContent.trim() !== "") {
      mensaje.style.animation = "fadeIn 0.6s ease forwards";
      setTimeout(() => {
        mensaje.style.animation = "fadeOut 0.6s ease forwards";
        setTimeout(() => {
          mensaje.textContent = "";
        }, 600);
      }, 4000);
    }
  });
  observer.observe(mensaje, { childList: true });

  // Menú desplegable
  const menuToggle = document.getElementById('menu-toggle');
  const menu = document.getElementById('menu');
  menuToggle.addEventListener('click', () => {
    menuToggle.classList.toggle('active');
    menu.classList.toggle('open');
  });
  </script>
</body>
</html>
