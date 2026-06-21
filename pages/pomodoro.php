<?php include __DIR__ . '/../includes/header.php'; ?>
<style>
*{box-sizing:border-box}
body{background:#eef2f7;font-family:'Segoe UI',sans-serif}
nav{display:none}
.wrap{max-width:1000px;margin:0 auto;padding:28px 20px}
.top-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;flex-wrap:wrap;gap:12px}
.top-bar h1{font-size:1.7rem;font-weight:700;color:#1a1a2e}
.back-btn{background:#fff;border:none;border-radius:12px;padding:8px 16px;font-size:0.85rem;color:#555;text-decoration:none;display:flex;align-items:center;gap:6px}

/* Grid principal */
.grid-main{display:grid;grid-template-columns:1fr 320px;gap:18px}

/* Temporizador */
.timer-card{background:#1a1a2e;border-radius:24px;padding:32px;text-align:center;color:#fff}
.timer-modo-btns{display:flex;gap:8px;justify-content:center;margin-bottom:28px}
.tmodo{padding:8px 18px;border-radius:20px;border:none;font-size:0.82rem;cursor:pointer;font-family:inherit;transition:.2s;font-weight:500}
.tmodo.trabajo{background:rgba(255,255,255,.1);color:#aaa}
.tmodo.descanso_corto{background:rgba(255,255,255,.1);color:#aaa}
.tmodo.descanso_largo{background:rgba(255,255,255,.1);color:#aaa}
.tmodo.activo.trabajo{background:#2ecc71;color:#fff}
.tmodo.activo.descanso_corto{background:#3498db;color:#fff}
.tmodo.activo.descanso_largo{background:#9b59b6;color:#fff}

/* Ring del timer */
.timer-ring-wrap{position:relative;width:220px;height:220px;margin:0 auto 24px}
.timer-ring-wrap svg{transform:rotate(-90deg)}
.ring-bg{fill:none;stroke:rgba(255,255,255,.08);stroke-width:8}
.ring-prog{fill:none;stroke-width:8;stroke-linecap:round;transition:stroke-dashoffset 1s linear,stroke .3s}
.timer-center{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center}
.timer-display{font-size:3.2rem;font-weight:700;color:#fff;letter-spacing:2px;line-height:1}
.timer-label{font-size:0.82rem;color:#aaa;margin-top:6px}
.timer-sesion{font-size:0.75rem;color:#2ecc71;margin-top:4px}

/* Controles */
.timer-controles{display:flex;gap:12px;justify-content:center;margin-bottom:20px}
.t-btn{width:52px;height:52px;border-radius:50%;border:none;cursor:pointer;font-size:1.3rem;display:flex;align-items:center;justify-content:center;transition:.2s}
.t-btn.play{background:#2ecc71;color:#fff}
.t-btn.play:hover{background:#27ae60;transform:scale(1.05)}
.t-btn.pause{background:#f39c12;color:#fff}
.t-btn.reset{background:rgba(255,255,255,.1);color:#aaa}
.t-btn.reset:hover{background:rgba(255,255,255,.2);color:#fff}
.t-btn.skip{background:rgba(255,255,255,.1);color:#aaa}
.t-btn.skip:hover{background:rgba(255,255,255,.2);color:#fff}

/* Materia */
.materia-wrap{background:rgba(255,255,255,.06);border-radius:14px;padding:14px;margin-bottom:16px}
.materia-wrap label{font-size:0.75rem;color:#aaa;display:block;margin-bottom:6px}
.materia-wrap input{background:rgba(255,255,255,.1);border:1.5px solid rgba(255,255,255,.1);border-radius:10px;padding:8px 12px;color:#fff;font-size:0.88rem;width:100%;outline:none;font-family:inherit}
.materia-wrap input:focus{border-color:#2ecc71}
.materia-wrap input::placeholder{color:rgba(255,255,255,.3)}

/* Config tiempos */
.config-tiempos{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
.ct-item{background:rgba(255,255,255,.06);border-radius:12px;padding:10px;text-align:center}
.ct-item label{font-size:0.68rem;color:#aaa;display:block;margin-bottom:4px}
.ct-item input{background:rgba(255,255,255,.1);border:1.5px solid rgba(255,255,255,.1);border-radius:8px;padding:5px;color:#fff;font-size:0.9rem;width:100%;text-align:center;outline:none;font-family:inherit}
.ct-item input:focus{border-color:#2ecc71}

/* Panel derecho */
.right-panel{display:flex;flex-direction:column;gap:14px}

/* Stats */
.stats-hoy{background:#fff;border-radius:20px;padding:18px}
.stats-hoy h3{font-size:0.9rem;font-weight:600;color:#1a1a2e;margin-bottom:14px}
.sh-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:14px}
.sh-item{background:#f8f8f8;border-radius:12px;padding:12px;text-align:center}
.sh-item span{font-size:1.5rem;font-weight:700;color:#1a1a2e;display:block}
.sh-item p{font-size:0.68rem;color:#888;margin-top:3px}
.sh-item.green span{color:#2ecc71}
.sh-item.blue span{color:#3498db}
.sh-item.purple span{color:#9b59b6}
.sh-item.orange span{color:#e67e22}

/* Progreso diario */
.prog-diario{background:#f8f8f8;border-radius:12px;padding:12px}
.pd-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px}
.pd-top span{font-size:0.78rem;color:#888}
.pd-top strong{font-size:0.85rem;color:#1a1a2e}
.pd-bar{height:6px;background:#e0e0e0;border-radius:3px;overflow:hidden}
.pd-fill{height:100%;background:#2ecc71;border-radius:3px;transition:width .8s ease}

/* Historial */
.hist-card{background:#fff;border-radius:20px;padding:18px}
.hist-card h3{font-size:0.9rem;font-weight:600;color:#1a1a2e;margin-bottom:12px}
.hist-item{display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:.5px solid #f5f5f5}
.hist-item:last-child{border-bottom:none}
.hi-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0}
.hi-info{flex:1}
.hi-info strong{font-size:0.82rem;color:#1a1a2e;display:block}
.hi-info small{font-size:0.7rem;color:#aaa}
.hi-dur{font-size:0.78rem;font-weight:600;color:#888}

/* Materias frecuentes */
.materias-card{background:#fff;border-radius:20px;padding:18px}
.materias-card h3{font-size:0.9rem;font-weight:600;color:#1a1a2e;margin-bottom:12px}
.mat-chips{display:flex;gap:6px;flex-wrap:wrap}
.mat-chip{padding:5px 12px;border-radius:20px;font-size:0.78rem;background:#f0f0f0;color:#555;cursor:pointer;border:1.5px solid transparent;transition:.2s}
.mat-chip:hover{border-color:#2ecc71;color:#2ecc71}

/* Mensaje */
.notif-timer{position:fixed;top:20px;right:20px;background:#1a1a2e;color:#fff;border-radius:16px;padding:14px 20px;font-size:0.88rem;box-shadow:0 8px 32px rgba(0,0,0,.2);transform:translateY(-80px);opacity:0;transition:.4s;z-index:999}
.notif-timer.show{transform:translateY(0);opacity:1}

@media(max-width:800px){
  .grid-main{grid-template-columns:1fr}
}
</style>

<div class="notif-timer" id="notif-timer"></div>

<div class="wrap">
  <div class="top-bar">
    <h1>📚 Modo Estudiante</h1>
    <a href="/MiSaludPlus/pages/dashboard.php" class="back-btn">← Dashboard</a>
  </div>

  <div class="grid-main">

    <!-- TEMPORIZADOR -->
    <div class="timer-card">

      <!-- Modos -->
      <div class="timer-modo-btns">
        <button class="tmodo trabajo activo" onclick="cambiarModo('trabajo')">
          🍅 Pomodoro
        </button>
        <button class="tmodo descanso_corto" onclick="cambiarModo('descanso_corto')">
          ☕ Descanso corto
        </button>
        <button class="tmodo descanso_largo" onclick="cambiarModo('descanso_largo')">
          🛋️ Descanso largo
        </button>
      </div>

      <!-- Ring -->
      <div class="timer-ring-wrap">
        <svg width="220" height="220" viewBox="0 0 220 220">
          <circle class="ring-bg" cx="110" cy="110" r="95"/>
          <circle class="ring-prog" id="ring-prog"
                  cx="110" cy="110" r="95"
                  stroke="#2ecc71"
                  stroke-dasharray="596.9"
                  stroke-dashoffset="0"/>
        </svg>
        <div class="timer-center">
          <div class="timer-display" id="timer-display">25:00</div>
          <div class="timer-label" id="timer-label">🍅 Tiempo de trabajo</div>
          <div class="timer-sesion" id="timer-sesion">Sesión 1 de 4</div>
        </div>
      </div>

      <!-- Controles -->
      <div class="timer-controles">
        <button class="t-btn reset" onclick="resetTimer()" title="Reiniciar">↺</button>
        <button class="t-btn play" id="btn-play" onclick="toggleTimer()">▶</button>
        <button class="t-btn skip" onclick="saltarFase()" title="Saltar">⏭</button>
      </div>

      <!-- Materia -->
      <div class="materia-wrap">
        <label>¿Qué estás estudiando?</label>
        <input type="text" id="materia-input"
               placeholder="Ej: Matemáticas, Programación, Inglés..."
               oninput="sugerirMaterias(this.value)">
      </div>

      <!-- Config tiempos -->
      <div style="margin-bottom:8px">
        <p style="font-size:0.72rem;color:#aaa;margin-bottom:8px;text-align:left">
          Configurar tiempos (minutos):
        </p>
        <div class="config-tiempos">
          <div class="ct-item">
            <label>🍅 Trabajo</label>
            <input type="number" id="cfg-trabajo" value="25" min="1" max="60"
                   onchange="actualizarConfig()">
          </div>
          <div class="ct-item">
            <label>☕ Corto</label>
            <input type="number" id="cfg-corto" value="5" min="1" max="30"
                   onchange="actualizarConfig()">
          </div>
          <div class="ct-item">
            <label>🛋️ Largo</label>
            <input type="number" id="cfg-largo" value="15" min="5" max="60"
                   onchange="actualizarConfig()">
          </div>
        </div>
      </div>

    </div>

    <!-- PANEL DERECHO -->
    <div class="right-panel">

      <!-- Stats de hoy -->
      <div class="stats-hoy">
        <h3>📊 Hoy</h3>
        <div class="sh-grid">
          <div class="sh-item green">
            <span id="s-pomodoros">0</span>
            <p>🍅 Pomodoros</p>
          </div>
          <div class="sh-item blue">
            <span id="s-minutos">0</span>
            <p>⏱️ Minutos</p>
          </div>
          <div class="sh-item purple">
            <span id="s-horas">0.0</span>
            <p>📚 Horas</p>
          </div>
          <div class="sh-item orange">
            <span id="s-descansos">0</span>
            <p>☕ Descansos</p>
          </div>
        </div>

        <!-- Progreso hacia meta -->
        <div class="prog-diario">
          <div class="pd-top">
            <span>Meta diaria</span>
            <strong id="pd-txt">0 / 8 pomodoros</strong>
          </div>
          <div class="pd-bar">
            <div class="pd-fill" id="pd-fill" style="width:0%"></div>
          </div>
        </div>
      </div>

      <!-- Historial de hoy -->
      <div class="hist-card">
        <h3>⏱️ Sesiones de hoy</h3>
        <div id="hist-sesiones">
          <p style="color:#aaa;font-size:.82rem">
            Aún no hay sesiones hoy. ¡Empieza tu primer pomodoro!
          </p>
        </div>
      </div>

      <!-- Materias frecuentes -->
      <div class="materias-card">
        <h3>📖 Materias frecuentes</h3>
        <div class="mat-chips" id="mat-chips">
          <span class="mat-chip" onclick="setMateria('Programación')">💻 Programación</span>
          <span class="mat-chip" onclick="setMateria('Matemáticas')">📐 Matemáticas</span>
          <span class="mat-chip" onclick="setMateria('Inglés')">🌎 Inglés</span>
          <span class="mat-chip" onclick="setMateria('Base de datos')">🗄️ Base de datos</span>
          <span class="mat-chip" onclick="setMateria('Redes')">🌐 Redes</span>
          <span class="mat-chip" onclick="setMateria('Cálculo')">📊 Cálculo</span>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
const token = localStorage.getItem('token');
if (!token) window.location.href = '/MiSaludPlus/pages/login.php';

// ─── Estado ──────────────────────────────────────────
const CONFIG = {
  trabajo:        25 * 60,
  descanso_corto:  5 * 60,
  descanso_largo: 15 * 60
};
const COLORES = {
  trabajo:'#2ecc71',
  descanso_corto:'#3498db',
  descanso_largo:'#9b59b6'
};
const LABELS = {
  trabajo:'🍅 Tiempo de trabajo',
  descanso_corto:'☕ Descanso corto',
  descanso_largo:'🛋️ Descanso largo'
};

let modoActual    = 'trabajo';
let tiempoRestante= CONFIG.trabajo;
let tiempoTotal   = CONFIG.trabajo;
let corriendo     = false;
let intervalo     = null;
let numSesion     = 1;
let pomodorosHoy  = 0;
let minutosHoy    = 0;
let descansosHoy  = 0;
let sesionesHoy   = [];
const CIRCUNF     = 2 * Math.PI * 95; // 596.9

// ─── UI ──────────────────────────────────────────────
function formatTiempo(seg) {
  const m = Math.floor(seg/60).toString().padStart(2,'0');
  const s = (seg%60).toString().padStart(2,'0');
  return m+':'+s;
}

function actualizarDisplay() {
  document.getElementById('timer-display').textContent = formatTiempo(tiempoRestante);
  document.title = formatTiempo(tiempoRestante)+' — MiSaludPlus+';

  // Ring progress
  const pct   = tiempoRestante / tiempoTotal;
  const offset= CIRCUNF * (1 - pct);
  const ring  = document.getElementById('ring-prog');
  ring.style.strokeDashoffset = offset;
  ring.style.stroke           = COLORES[modoActual];
}

function cambiarModo(modo) {
  if (corriendo) { resetTimer(); }
  modoActual     = modo;
  tiempoTotal    = CONFIG[modo];
  tiempoRestante = CONFIG[modo];

  document.querySelectorAll('.tmodo').forEach(b => {
    b.classList.remove('activo');
    if (b.classList.contains(modo)) b.classList.add('activo');
  });
  document.getElementById('timer-label').textContent = LABELS[modo];
  document.getElementById('timer-sesion').textContent =
    modo==='trabajo' ? `Sesión ${numSesion} de 4` : 'Tómate un descanso 😌';

  actualizarDisplay();
}

function actualizarConfig() {
  CONFIG.trabajo        = parseInt(document.getElementById('cfg-trabajo').value)||25;
  CONFIG.descanso_corto = parseInt(document.getElementById('cfg-corto').value)||5;
  CONFIG.descanso_largo = parseInt(document.getElementById('cfg-largo').value)||15;
  CONFIG.trabajo        *= 60;
  CONFIG.descanso_corto *= 60;
  CONFIG.descanso_largo *= 60;
  cambiarModo(modoActual);
}

// ─── Controles ───────────────────────────────────────
function toggleTimer() {
  if (corriendo) pausarTimer();
  else iniciarTimer();
}

function iniciarTimer() {
  corriendo = true;
  document.getElementById('btn-play').textContent = '⏸';
  document.getElementById('btn-play').className   = 't-btn pause';

  intervalo = setInterval(() => {
    tiempoRestante--;
    actualizarDisplay();
    if (tiempoRestante <= 0) finSesion();
  }, 1000);
}

function pausarTimer() {
  corriendo = false;
  clearInterval(intervalo);
  document.getElementById('btn-play').textContent = '▶';
  document.getElementById('btn-play').className   = 't-btn play';
}

function resetTimer() {
  pausarTimer();
  tiempoRestante = tiempoTotal;
  actualizarDisplay();
}

function saltarFase() {
  pausarTimer();
  finSesion();
}

async function finSesion() {
  pausarTimer();
  const materia  = document.getElementById('materia-input').value || 'General';
  const duracion = Math.floor((tiempoTotal - tiempoRestante) / 60);

  if (modoActual === 'trabajo' && duracion > 0) {
    pomodorosHoy++;
    minutosHoy += duracion;

    // Guardar en BD
    await fetch('/MiSaludPlus/api/pomodoro/guardar.php', {
      method: 'POST',
      headers: { 'Content-Type':'application/json','Authorization':'Bearer '+token },
      body: JSON.stringify({
        tipo:              modoActual,
        duracion_minutos:  duracion,
        materia:           materia,
        completada:        tiempoRestante <= 0,
        fecha:             new Date().toISOString().split('T')[0],
        hora_inicio:       new Date(Date.now()-duracion*60000).toTimeString().slice(0,5),
        hora_fin:          new Date().toTimeString().slice(0,5)
      })
    }).catch(()=>{});

    // Agregar al historial local
    sesionesHoy.unshift({
      tipo:   modoActual,
      materia,
      duracion,
      hora:   new Date().toTimeString().slice(0,5)
    });
    actualizarStats();

    mostrarNotif(`🍅 ¡Pomodoro ${numSesion} completado! Descansa un momento.`);

    // Lógica de ciclo: cada 4 pomodoros, descanso largo
    if (numSesion % 4 === 0) {
      numSesion++;
      setTimeout(() => cambiarModo('descanso_largo'), 1000);
    } else {
      numSesion++;
      setTimeout(() => cambiarModo('descanso_corto'), 1000);
    }

  } else if (modoActual !== 'trabajo') {
    descansosHoy++;
    mostrarNotif('☕ ¡Descanso terminado! Vuelve al trabajo 💪');
    actualizarStats();
    setTimeout(() => cambiarModo('trabajo'), 1000);
  }

  tiempoRestante = tiempoTotal;
  actualizarDisplay();
}

// ─── Stats ────────────────────────────────────────────
function actualizarStats() {
  const horas = (minutosHoy / 60).toFixed(1);
  const meta  = 8;
  const pct   = Math.min(100, Math.round(pomodorosHoy/meta*100));

  document.getElementById('s-pomodoros').textContent = pomodorosHoy;
  document.getElementById('s-minutos').textContent   = minutosHoy;
  document.getElementById('s-horas').textContent     = horas;
  document.getElementById('s-descansos').textContent = descansosHoy;
  document.getElementById('pd-txt').textContent      = `${pomodorosHoy} / ${meta} pomodoros`;
  document.getElementById('pd-fill').style.width     = pct+'%';

  renderHistorial();
}

function renderHistorial() {
  const cont = document.getElementById('hist-sesiones');
  if (!sesionesHoy.length) {
    cont.innerHTML = '<p style="color:#aaa;font-size:.82rem">Aún no hay sesiones hoy.</p>';
    return;
  }
  cont.innerHTML = sesionesHoy.slice(0,6).map(s => `
    <div class="hist-item">
      <div class="hi-dot" style="background:${COLORES[s.tipo]||'#ccc'}"></div>
      <div class="hi-info">
        <strong>${s.materia}</strong>
        <small>${s.hora} — ${s.tipo==='trabajo'?'🍅 Pomodoro':'☕ Descanso'}</small>
      </div>
      <span class="hi-dur">${s.duracion} min</span>
    </div>`).join('');
}

// ─── Notificación visual ─────────────────────────────
function mostrarNotif(msg) {
  const n = document.getElementById('notif-timer');
  n.textContent = msg;
  n.classList.add('show');
  setTimeout(() => n.classList.remove('show'), 4000);

  if (Notification.permission === 'granted') {
    new Notification('MiSaludPlus+ 📚', { body: msg });
  }
}

// ─── Materia ─────────────────────────────────────────
function setMateria(nombre) {
  document.getElementById('materia-input').value = nombre;
}

function sugerirMaterias(val) {
  // Se pueden agregar sugerencias dinámicas aquí
}

// ─── Cargar sesiones del día ──────────────────────────
async function cargarSesionesHoy() {
  try {
    const res  = await fetch('/MiSaludPlus/api/pomodoro/hoy.php', {
      headers: { 'Authorization':'Bearer '+token }
    });
    const data = await res.json();
    if (data.sesiones) {
      pomodorosHoy = data.sesiones.filter(s=>s.tipo==='trabajo').length;
      minutosHoy   = data.sesiones
        .filter(s=>s.tipo==='trabajo')
        .reduce((sum,s)=>sum+parseInt(s.duracion_minutos),0);
      descansosHoy = data.sesiones.filter(s=>s.tipo!=='trabajo').length;
      sesionesHoy  = data.sesiones.map(s=>({
        tipo:     s.tipo,
        materia:  s.materia||'General',
        duracion: parseInt(s.duracion_minutos),
        hora:     s.hora_fin||'—'
      }));
      actualizarStats();
    }
  } catch(e){ console.error(e); }
}

// ─── Init ─────────────────────────────────────────────
actualizarDisplay();
cargarSesionesHoy();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>