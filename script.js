// script.js - maneja decisiones y comunicación con backend
document.addEventListener('DOMContentLoaded', ()=>{
  const score = parseInt(localStorage.getItem('mf_score')) || 0;
  // mensaje si hay usuario (se hará visible si hay sesión en servidor)
  fetch('session_info.php').then(r=>r.json()).then(data=>{
    if(data.logged){
      console.log('Usuario activo:', data.email);
    }
  }).catch(()=>{});
});

function makeDecisionFromButton(btn){
  const scenario = btn.getAttribute('data-scenario');
  const choice = btn.getAttribute('data-choice');
  // lógica básica de puntaje
  let impact = 0, message='';
  if(scenario === 'ethics'){
    if(choice==='decir'){ impact = 10; message='Decidiste decir la verdad. +10 puntos.'; }
    else { impact = -5; message='Encubriste a tu amigo. -5 puntos.'; }
  } else if(scenario === 'economy'){
    if(choice==='verde'){ impact = 15; message='Invertiste en opciones verdes. +15 puntos.'; }
    else { impact = -10; message='Priorizar ganancias dañó el entorno. -10 puntos.'; }
  } else if(scenario === 'history'){
    if(choice==='paz'){ impact = 20; message='Negociaste la paz. +20 puntos.'; }
    else { impact = -15; message='Continuaste la lucha. -15 puntos.'; }
  }

  // mostrar resultado en la página
  const p = btn.parentElement.querySelector('#resultado');
  if(p) p.innerText = message;

  // actualizar local
  const prev = parseInt(localStorage.getItem('mf_score')||'0');
  const now = prev + impact;
  localStorage.setItem('mf_score', now);

  // enviar al backend para guardar en BD - incluir cookies de sesión
  fetch('save_progress.php', {
    method: 'POST',
    credentials: 'same-origin',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({scenario, choice, impact})
  }).then(res=>res.json()).then(data=>{
    if(data.success){
      console.log('Progreso guardado en el servidor.');
    } else {
      console.log('Progreso no guardado (no autenticado o error):', data.message);
    }
  }).catch(err=>console.log('Error al guardar progreso:', err));
}

// script.js (cliente)
async function makeDecisionFromButton(btn) {
  // extraer datos
  const section = btn.dataset.scenario; // 'ethics'|'economy'|'history'
  const choice = btn.dataset.choice;    // 'decir','encubrir', etc.

  // mostrar feedback inmediato
  const resultadoEl = btn.closest('.scenario').querySelector('#resultado');
  resultadoEl.textContent = "Guardando decisión...";

  try {
    const fd = new FormData();
    fd.append('section', section);
    fd.append('choice', choice);

    const resp = await fetch('guardar_decision.php', {
      method: 'POST',
      body: fd,
      credentials: 'same-origin'
    });

    const data = await resp.json();
    if (!data.ok) {
      resultadoEl.style.color = "#ffb3b3";
      resultadoEl.textContent = data.msg;
      return;

      // si no autenticado, redirigir a login tras 1.5s
      if (data.msg && data.msg.toLowerCase().includes('no autenticado')) {
        setTimeout(()=> window.location.href = 'login.php', 1200);
      }
      return;
    }

    // success: mostrar nuevos valores
    resultadoEl.innerHTML = `Puntos añadidos: ${data.points_added}. ${section}: ${data[section==='ethics'?'etica':(section==='economy'?'economia':'historia')]} pts. Total: ${data.total_percent}%`;

    // si logro desbloqueado -> mostrar modal y opcionalmente redirigir
    if (data.achievement) {
      // mostrar breve alerta y redirigir a progreso.php
      setTimeout(()=> {
        alert('¡Logro desbloqueado! Has alcanzado al menos 60% en total. Serás llevado al panel de progreso.');
        window.location.href = 'progreso.php';
      }, 800);
    }

  } catch (err) {
    console.error(err);
    const resultadoEl2 = document.querySelector('#resultado');
    if (resultadoEl2) resultadoEl2.textContent = "Error de red. Intenta recargar.";
  }
}

// ============================================
// OBTENER ESTADO INICIAL DE LA SECCIÓN
// ============================================

async function verificarEstado(seccion) {
    const resp = await fetch("ver_estado.php?seccion=" + seccion);
    const data = await resp.json();
    return data;
}


// ============================================
// FUNCIÓN PARA TOMAR UNA DECISIÓN
// ============================================

async function makeDecisionFromButton(btn) {

    const section = btn.dataset.scenario;
    const choice = btn.dataset.choice;

    const resultadoEl = document.getElementById("resultado");
    resultadoEl.innerHTML = "Procesando...";
    resultadoEl.style.color = "#ffffff";

    // 1️⃣ Verificar si ya respondió antes de enviar
    const estado = await verificarEstado(section);

    if (estado.respondido) {
        resultadoEl.style.color = "#ff9c9c";
        resultadoEl.innerHTML = "Ya respondiste esta sección. Puntaje: " + estado.puntos + "%";

        bloquearBotones();
        return;
    }

    // 2️⃣ Enviar la decisión si NO ha respondido
    const formData = new FormData();
    formData.append("section", section);
    formData.append("choice", choice);

    const response = await fetch("guardar_decision.php", { method: "POST", body: formData });
    const data = await response.json();

    if (!data.ok) {
        resultadoEl.style.color = "#ff9c9c";
        resultadoEl.innerHTML = data.msg;
        return;
    }

    // 3️⃣ Respuesta visual después de registrar
    resultadoEl.style.color = "#a1ffbf";
    resultadoEl.innerHTML = `✔ Decisión registrada.<br>
    +${data.points_added} puntos<br>
    Nuevo puntaje: ${data.new_value}%
    `;

    // 4️⃣ Bloquear botones luego de la decisión
    bloquearBotones();
}


// ============================================
// BLOQUEAR BOTONES SI YA ESTÁ RESPONDIDO
// ============================================

function bloquearBotones() {
    const botones = document.querySelectorAll(".scenario button");
    botones.forEach(b => {
        b.disabled = true;
        b.style.opacity = "0.4";
        b.style.cursor = "not-allowed";
    });
}


// ============================================
// EJECUTAR AL CARGAR LA PÁGINA
// ============================================

document.addEventListener("DOMContentLoaded", async () => {

    const section =
        document.querySelector(".scenario button")?.dataset.scenario;

    if (!section) return;

    const estado = await verificarEstado(section);

    if (estado.respondido) {
        bloquearBotones();
        const resultadoEl = document.getElementById("resultado");
        resultadoEl.style.color = "#ff9c9c";
        resultadoEl.innerHTML = `Ya respondiste esta sección.<br>Puntaje: ${estado.puntos}%`;
    }
});


