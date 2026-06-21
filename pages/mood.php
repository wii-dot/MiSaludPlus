<?php include __DIR__ . '/../includes/header.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
*{box-sizing:border-box}
body{background:#eef2f7;font-family:'Segoe UI',sans-serif}
nav{display:none}
.wrap{max-width:960px;margin:0 auto;padding:28px 20px}
.top-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px}
.top-bar h1{font-size:1.7rem;font-weight:700;color:#1a1a2e}
.back-btn{background:#fff;border:none;border-radius:12px;padding:8px 16px;cursor:pointer;font-size:0.85rem;color:#555;text-decoration:none}

/* Selector de mood */
.mood-card{background:#fff;border-radius:24px;padding:28px;margin-bottom:20px;text-align:center}
.mood-card h2{font-size:1.1rem;color:#1a1a2e;margin-bottom:8px}
.mood-card p{color:#888;font-size:0.85rem;margin-bottom:24px}
.mood-grid{display:flex;justify-content:center;gap:16px;flex-wrap:wrap;margin-bottom:20px}
.mood-btn{display:flex;flex-direction:column;align-items:center;gap:8px;padding:18px 22px;border-radius:20px;border:2px solid #f0f0f0;background:#fafafa;cursor:pointer;transition:.2s;min-width:100px}
.mood-btn:hover{transform:translateY(-4px);border-color:#5bc4a0}
.mood-btn.selected{border-color:#5bc4a0;background:#f0faf6;transform:translateY(-4px)}
.mood-btn .emoji{font-size:2.4rem}
.mood-btn .label{font-size:0.82rem;font-weight:600;color:#555}
.mood-btn.feliz.selected{border-color:#f59e0b;background:#fffbeb}
.mood-btn.normal.selected{border-color:#3b82f6;background:#eff6ff}
.mood-btn.triste.selected{border-color:#8b5cf6;background:#f5f3ff}
.mood-btn.cansado.selected{border-color:#6b7280;background:#f9fafb}
.mood-btn.ansioso.selected{border-color:#ef4444;background:#fef2f2}
.mood-btn.motivado.selected{border-color:#10b981;background:#ecfdf5}

.nota-wrap{max-width:500px;margin:0 auto 20px}
.nota-wrap textarea{width:100%;border:1.5px solid #e5e7eb;border-radius:14px;padding:12px 16px;font-size:0.9rem;resize:none;font-family:inherit;outline:none;transition:.2s}
.nota-wrap textarea:focus{border-color:#5bc4a0}
.guardar-btn{background:#1a1a2e;color:#fff;border:none;border-radius:14px;padding:12px 32px;font-size:0.95rem;cursor:pointer;transition:.2s}
.guardar-btn:hover{background:#2ecc71}
.guardar-btn:disabled{background:#ccc;cursor:not-allowed}
.hoy-badge{display:inline-flex;align-items:center;gap:8px;background:#d4f0e8;color:#085041;border-radius:20px;padding:8px 18px;font-size:0.85rem;font-weight:500;margin-bottom:16px}

/* Grid */
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px}
.card{background:#fff;border-radius:20px;padding:20px}
.card h3{font-size:1rem;font-weight:600;color:#1a1a2e;margin-bottom:14px}

/* Estadísticas */
.stat-estados{display:flex;flex-direction:column;gap:8px}
.stat-estado-item{display:flex;align-items:center;gap:10px}
.stat-estado-item .emoji{font-size:1.2rem;width:28px;text-align:center}
.stat-estado-item .nombre{font-size:0.85rem;color:#555;flex:1}
.stat-estado-item .barra-wrap{flex:2;background:#f0f0f0;border-radius:4px;height:8px;overflow:hidden}
.stat-estado-item .barra-fill{height:100%;border-radius:4px;transition:width 1s ease}
.stat-estado-item .count{font-size:0.8rem;font-weight:600;color:#1a1a2e;min-width:24px;text-align:right}

/* Historial */
.hist-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:6px}
.hist-dia{text-align:center}
.hist-dia .fecha-lbl{font-size:0.65rem;color:#aaa;margin-bottom:4px}
.hist-dia .emoji-dia{font-size:1.4rem;display:block;width:36px;height:36px;line-height:36px;margin:0 auto;border-radius:10px;background:#f5f5f5}
.hist-dia .emoji-dia.vacio{background:#f9f9f9;color:#ddd;font-size:0.8rem}

/* Racha */
.racha-card{background:#1a1a2e;border-radius:20px;padding:20px;color:#fff;text-align:center}
.racha-card .num{font-size:3rem;font-weight:700;color:#5bc4a0}
.racha-card p{color:#aaa;font-size:0.85rem}

/* Mensaje */
.msg{padding:10px 14px;border-radius:10px;margin-bottom:16px;font-size:0.9rem;display:none}
.msg.ok{background:#d4edda;color:#155724}
.msg.err{background:#f8d7da;color:#721c24}
</style>

<div class="wrap">
  <div class="top-bar">
    <h1>😊 ¿Cómo te sientes hoy?</h1>
    <a href="/MiSaludPlus/pages/dashboard.php" class="back-btn">← Dashboard</a>
  </div>

  <!-- Selector principal -->
  <div class="mood-card">
    <h2>Registra tu estado de ánimo</h2>
    <p id="fecha-hoy-label">Hoy — cargando...</p>

    <div id="hoy-badge" style="display:none" class="hoy-badge">
      <span id="hoy-emoji"></span>
      <span id="hoy-texto">Ya registraste tu estado hoy — puedes actualizarlo</span>
    </div>

    <div class="mood-grid">
      <div class="mood-btn feliz"    onclick="seleccionar('feliz')"    id="btn-feliz">
        <span class="emoji">😀</span><span class="label">Feliz</span>
      </div>
      <div class="mood-btn motivado" onclick="seleccionar('motivado')" id="btn-motivado">
        <span class="emoji">🔥</span><span class="label">Motivado</span>
      </div>
      <div class="mood-btn normal"   onclick="seleccionar('normal')"   id="btn-normal">
        <span class="emoji">😐</span><span class="label">Normal</span>
      </div>
      <div class="mood-btn cansado"  onclick="seleccionar('cansado')"  id="btn-cansado">
        <span class="emoji">😴</span><span class="label">Cansado</span>
      </div>
      <div class="mood-btn ansioso"  onclick="seleccionar('ansioso')"  id="btn-ansioso">
        <span class="emoji">😰</span><span class="label">Ansioso</span>
      </div>
      <div class="mood-btn triste"   onclick="seleccionar('triste')"   id="btn-triste">
        <span class="emoji">😔</span><span class="label">Triste</span>
      </div>
    </div>

    <div class="nota-wrap">
      <div class="msg" id="msg"></div>
      <textarea id="nota" rows="3" placeholder="¿Quieres agregar una nota? (opcional)"></textarea>
    </div>

    <button class="guardar-btn" id="guardar-btn" onclick="guardar()" disabled>
      Guardar estado de ánimo
    </button>
  </div>

  <!-- Stats y historial -->
  <div class="grid-2">

    <!-- Estadísticas por estado -->
    <div class="card">
      <h3>📊 Últimos 30 días</h3>
      <div class="stat-estados" id="stat-estados">
        <p style="color:#aaa;font-size:.85rem">Cargando...</p>
      </div>
    </div>

    <!-- Racha + gráfico -->
    <div style="display:flex;flex-direction:column;gap:16px">
      <div class="racha-card">
        <div class="num" id="racha-num">0</div>
        <p>días consecutivos registrando tu ánimo 🔥</p>
      </div>
      <div class="card">
        <h3>📈 Distribución emocional</h3>
        <canvas id="moodChart" height="180"></canvas>
      </div>
    </div>

  </div>

  <!-- Historial últimos 28 días -->
  <div class="card" style="margin-bottom:20px">
    <h3>📅 Historial — últimos 28 días</h3>
    <div class="hist-grid" id="hist-grid">
      <p style="color:#aaa;font-size:.85rem">Cargando...</p>
    </div>
  </div>

  <!-- Tabla historial detallado -->
  <div class="card">
    <h3>📝 Registro detallado</h3>
    <div id="tabla-hist">
      <p style="color:#aaa;font-size:.85rem">Cargando...</p>
    </div>
  </div>

</div>

<script>
const token = localStorage.getItem('token');
if (!token) window.location.href = '/MiSaludPlus/pages/login.php';

const emojis = {
  feliz:'😀', motivado:'🔥', normal:'😐',
  cansado:'😴', ansioso:'😰', triste:'😔'
};
const colores = {
  feliz:'#f59e0b', motivado:'#10b981', normal:'#3b82f6',
  cansado:'#6b7280', ansioso:'#ef4444', triste:'#8b5cf6'
};
const nombres = {
  feliz:'Feliz', motivado:'Motivado', normal:'Normal',
  cansado:'Cansado', ansioso:'Ansioso', triste:'Triste'
};

let estadoSeleccionado = null;

// Fecha de hoy
const hoy = new Date();
document.getElementById('fecha-hoy-label').textContent =
  hoy.toLocaleDateString('es-CO', { weekday:'long', day:'numeric', month:'long', year:'numeric' });

function seleccionar(estado) {
  estadoSeleccionado = estado;
  document.querySelectorAll('.mood-btn').forEach(b => b.classList.remove('selected'));
  document.getElementById('btn-' + estado).classList.add('selected');
  document.getElementById('guardar-btn').disabled = false;
}

async function guardar() {
  if (!estadoSeleccionado) return;
  const btn  = document.getElementById('guardar-btn');
  const msg  = document.getElementById('msg');
  btn.disabled = true;
  btn.textContent = 'Guardando...';

  const res  = await fetch('/MiSaludPlus/api/mood/registrar.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
    body: JSON.stringify({ estado: estadoSeleccionado, nota: document.getElementById('nota').value })
  });
  const data = await res.json();

  msg.style.display = 'block';
  if (data.mensaje) {
    msg.className = 'msg ok';
    msg.textContent = '✅ ' + data.mensaje;
    cargar();
  } else {
    msg.className = 'msg err';
    msg.textContent = '❌ ' + data.error;
  }

  btn.disabled = false;
  btn.textContent = 'Guardar estado de ánimo';
}

let chartInst = null;

async function cargar() {
  const res  = await fetch('/MiSaludPlus/api/mood/historial.php', {
    headers: { 'Authorization': 'Bearer ' + token }
  });
  const data = await res.json();
  if (data.error) return;

  // Estado de hoy
  if (data.hoy) {
    const badge = document.getElementById('hoy-badge');
    badge.style.display = 'inline-flex';
    document.getElementById('hoy-emoji').textContent = emojis[data.hoy.estado];
    document.getElementById('hoy-texto').textContent =
      `Hoy te sientes ${nombres[data.hoy.estado]} — puedes actualizar`;
    seleccionar(data.hoy.estado);
    document.getElementById('nota').value = data.hoy.nota || '';
  }

  // Racha
  document.getElementById('racha-num').textContent = data.racha;

  // Estadísticas
  const maxVal = data.estadisticas.length ? Math.max(...data.estadisticas.map(e => e.total)) : 1;
  document.getElementById('stat-estados').innerHTML = data.estadisticas.length
    ? data.estadisticas.map(e => `
      <div class="stat-estado-item">
        <span class="emoji">${emojis[e.estado] || '❓'}</span>
        <span class="nombre">${nombres[e.estado] || e.estado}</span>
        <div class="barra-wrap">
          <div class="barra-fill" style="width:${Math.round(e.total/maxVal*100)}%;background:${colores[e.estado] || '#ccc'}"></div>
        </div>
        <span class="count">${e.total}</span>
      </div>`).join('')
    : '<p style="color:#aaa;font-size:.85rem">Sin registros aún. ¡Empieza hoy!</p>';

  // Gráfico dona
  if (chartInst) chartInst.destroy();
  if (data.estadisticas.length) {
    chartInst = new Chart(document.getElementById('moodChart').getContext('2d'), {
      type: 'doughnut',
      data: {
        labels: data.estadisticas.map(e => nombres[e.estado]),
        datasets: [{
          data: data.estadisticas.map(e => e.total),
          backgroundColor: data.estadisticas.map(e => colores[e.estado]),
          borderWidth: 0
        }]
      },
      options: {
        cutout: '65%',
        plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 10 } } },
        responsive: true
      }
    });
  }

  // Historial 28 días cuadrícula
  const mapaHist = {};
  data.historial.forEach(h => { mapaHist[h.fecha] = h.estado; });

  let htmlGrid = '';
  for (let i = 27; i >= 0; i--) {
    const d     = new Date();
    d.setDate(d.getDate() - i);
    const fs    = d.toISOString().split('T')[0];
    const label = d.toLocaleDateString('es-CO', { day:'numeric', month:'short' });
    const est   = mapaHist[fs];
    htmlGrid += `
      <div class="hist-dia">
        <div class="fecha-lbl">${label}</div>
        <span class="emoji-dia ${est ? '' : 'vacio'}" title="${est ? nombres[est] : 'Sin registro'}">
          ${est ? emojis[est] : '·'}
        </span>
      </div>`;
  }
  document.getElementById('hist-grid').innerHTML = htmlGrid;

  // Tabla detallada
  document.getElementById('tabla-hist').innerHTML = data.historial.length
    ? `<table style="width:100%;border-collapse:collapse;font-size:0.85rem">
        <thead>
          <tr style="border-bottom:1.5px solid #f0f0f0">
            <th style="text-align:left;padding:8px 0;color:#888;font-weight:500">Fecha</th>
            <th style="text-align:left;padding:8px 0;color:#888;font-weight:500">Estado</th>
            <th style="text-align:left;padding:8px 0;color:#888;font-weight:500">Nota</th>
          </tr>
        </thead>
        <tbody>
          ${data.historial.map(h => `
            <tr style="border-bottom:.5px solid #f5f5f5">
              <td style="padding:10px 0;color:#888">${h.fecha}</td>
              <td style="padding:10px 0">
                <span style="background:${colores[h.estado]}22;color:${colores[h.estado]};padding:4px 10px;border-radius:20px;font-weight:600">
                  ${emojis[h.estado]} ${nombres[h.estado]}
                </span>
              </td>
              <td style="padding:10px 0;color:#555">${h.nota || '—'}</td>
            </tr>`).join('')}
        </tbody>
       </table>`
    : '<p style="color:#aaa;font-size:.85rem">Sin registros aún.</p>';
}

cargar();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>