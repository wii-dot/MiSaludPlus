<?php include __DIR__ . '/../includes/header.php'; ?>
<style>
*{box-sizing:border-box}
body{background:#eef2f7;font-family:'Segoe UI',sans-serif}
nav{display:none}
.wrap{max-width:960px;margin:0 auto;padding:28px 20px}
.top-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px}
.top-bar h1{font-size:1.7rem;font-weight:700;color:#1a1a2e}
.back-btn{background:#fff;border:none;border-radius:12px;padding:8px 16px;font-size:0.85rem;color:#555;text-decoration:none;display:flex;align-items:center;gap:6px}

/* Hero IA */
.ia-hero{background:linear-gradient(135deg,#1a1a2e 0%,#16213e 60%,#0f3460 100%);border-radius:24px;padding:28px;color:#fff;margin-bottom:20px;position:relative;overflow:hidden}
.ia-hero::before{content:'🤖';position:absolute;right:20px;top:50%;transform:translateY(-50%);font-size:5rem;opacity:.1}
.ia-hero h2{font-size:1.3rem;margin-bottom:6px}
.ia-hero p{color:#aaa;font-size:0.85rem;margin-bottom:16px}
.ia-hero-stats{display:flex;gap:16px;flex-wrap:wrap}
.hs{background:rgba(255,255,255,.08);border-radius:12px;padding:10px 16px;text-align:center}
.hs span{font-size:1.4rem;font-weight:700;color:#2ecc71;display:block}
.hs p{font-size:0.68rem;color:#aaa;margin-top:2px}
.btn-analizar{background:#2ecc71;color:#fff;border:none;border-radius:14px;padding:12px 28px;font-size:0.9rem;cursor:pointer;font-family:inherit;transition:.2s;display:flex;align-items:center;gap:8px;margin-top:16px}
.btn-analizar:hover{background:#27ae60;transform:translateY(-1px)}
.btn-analizar:disabled{background:#555;cursor:not-allowed;transform:none}
.ia-fuente{font-size:0.72rem;color:#aaa;margin-top:8px}
.ia-fuente.ia-real{color:#2ecc71}

/* Loading */
.loading-wrap{text-align:center;padding:40px 20px;display:none}
.loading-wrap.show{display:block}
.loading-dots{display:flex;justify-content:center;gap:8px;margin-bottom:16px}
.loading-dots span{width:12px;height:12px;border-radius:50%;background:#2ecc71;animation:pulse 1.4s infinite}
.loading-dots span:nth-child(2){animation-delay:.2s}
.loading-dots span:nth-child(3){animation-delay:.4s}
@keyframes pulse{0%,80%,100%{transform:scale(.8);opacity:.5}40%{transform:scale(1);opacity:1}}
.loading-txt{color:#888;font-size:0.88rem}

/* Cards análisis */
.analisis-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:20px}
.an-card{border-radius:20px;padding:20px;position:relative;overflow:hidden;border:1.5px solid transparent;transition:.2s;animation:fadeIn .5s ease}
@keyframes fadeIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
.an-card.positivo{background:#f0faf6;border-color:#a8e6c3}
.an-card.negativo{background:#fff8f0;border-color:#fad7a0}
.an-card.advertencia{background:#fff3f0;border-color:#f5b7b1}
.an-card-top{display:flex;align-items:flex-start;gap:12px;margin-bottom:10px}
.an-ico{font-size:2rem;flex-shrink:0;line-height:1}
.an-titulo{font-size:0.9rem;font-weight:700;color:#1a1a2e;margin-bottom:3px}
.an-msg{font-size:0.82rem;color:#555;line-height:1.5}
.an-accion{margin-top:12px;padding:8px 12px;border-radius:10px;font-size:0.78rem;font-weight:600;display:flex;align-items:center;gap:6px}
.an-card.positivo .an-accion{background:#d4f0e8;color:#0f6e56}
.an-card.negativo .an-accion{background:#fdebd0;color:#784212}
.an-card.advertencia .an-accion{background:#f8d7da;color:#721c24}
.an-badge{position:absolute;top:12px;right:12px;font-size:0.65rem;padding:3px 8px;border-radius:20px;font-weight:600}
.badge-pos{background:#d4f0e8;color:#0f6e56}
.badge-neg{background:#fdebd0;color:#784212}

/* Datos de la semana */
.datos-card{background:#fff;border-radius:20px;padding:20px;margin-bottom:20px}
.datos-card h3{font-size:0.95rem;font-weight:600;color:#1a1a2e;margin-bottom:14px}
.datos-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px}
.dato-item{background:#f8f8f8;border-radius:12px;padding:14px;text-align:center}
.dato-item .di-ico{font-size:1.4rem;margin-bottom:6px}
.dato-item .di-val{font-size:1.5rem;font-weight:700;color:#1a1a2e}
.dato-item .di-lbl{font-size:0.68rem;color:#888;margin-top:3px}
.dato-item .di-tend{font-size:0.7rem;font-weight:600;margin-top:4px}
.tend-up{color:#2ecc71}
.tend-down{color:#e74c3c}
.tend-eq{color:#888}

/* Historial análisis */
.hist-card{background:#fff;border-radius:20px;padding:20px}
.hist-card h3{font-size:0.95rem;font-weight:600;color:#1a1a2e;margin-bottom:14px;display:flex;justify-content:space-between;align-items:center}
.hist-card h3 small{font-size:0.75rem;color:#aaa;font-weight:400}
.hist-ia-item{display:flex;gap:10px;align-items:flex-start;padding:10px;border-radius:12px;margin-bottom:8px;border:1px solid #f0f0f0}
.hist-ia-item:last-child{margin-bottom:0}
.hii-ico{font-size:1.2rem;flex-shrink:0;margin-top:1px}
.hii-txt strong{font-size:0.82rem;color:#1a1a2e;display:block;margin-bottom:2px}
.hii-txt small{font-size:0.72rem;color:#aaa}
.hii-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;margin-left:auto;margin-top:6px}

@media(max-width:700px){
  .analisis-grid{grid-template-columns:1fr}
  .datos-grid{grid-template-columns:1fr 1fr}
}
</style>

<div class="wrap">
  <div class="top-bar">
    <h1>🤖 Análisis IA</h1>
    <a href="/MiSaludPlus/pages/dashboard.php" class="back-btn">← Dashboard</a>
  </div>

  <!-- Hero -->
  <div class="ia-hero">
    <h2>Tu asistente de salud personal</h2>
    <p>Analizo tus hábitos de la semana y te doy recomendaciones personalizadas basadas en tus datos reales.</p>
    <div class="ia-hero-stats">
      <div class="hs"><span id="h-agua">—</span><p>Agua esta semana</p></div>
      <div class="hs"><span id="h-ej">—</span><p>Sesiones ejercicio</p></div>
      <div class="hs"><span id="h-sueno">—</span><p>Registros sueño</p></div>
      <div class="hs"><span id="h-racha">—</span><p>Días de racha</p></div>
    </div>
    <button class="btn-analizar" id="btn-analizar" onclick="ejecutarAnalisis()">
      <span>🔍</span> Analizar mis hábitos
    </button>
    <p class="ia-fuente" id="ia-fuente"></p>
  </div>

  <!-- Loading -->
  <div class="loading-wrap" id="loading">
    <div class="loading-dots">
      <span></span><span></span><span></span>
    </div>
    <p class="loading-txt" id="loading-txt">
      Analizando tus hábitos de la semana...
    </p>
  </div>

  <!-- Resultados análisis -->
  <div id="resultados" style="display:none">

    <!-- Grid de análisis -->
    <div class="analisis-grid" id="analisis-grid"></div>

    <!-- Datos de la semana -->
    <div class="datos-card">
      <h3>📊 Datos analizados esta semana</h3>
      <div class="datos-grid">
        <div class="dato-item">
          <div class="di-ico">💧</div>
          <div class="di-val" id="d-agua">—</div>
          <div class="di-lbl">Hidratación</div>
          <div class="di-tend" id="dt-agua"></div>
        </div>
        <div class="dato-item">
          <div class="di-ico">🏃</div>
          <div class="di-val" id="d-ej">—</div>
          <div class="di-lbl">Ejercicio</div>
          <div class="di-tend" id="dt-ej"></div>
        </div>
        <div class="dato-item">
          <div class="di-ico">😴</div>
          <div class="di-val" id="d-sueno">—</div>
          <div class="di-lbl">Descanso</div>
          <div class="di-tend" id="dt-sueno"></div>
        </div>
        <div class="dato-item">
          <div class="di-ico">📅</div>
          <div class="di-val" id="d-dias">—</div>
          <div class="di-lbl">Días activos</div>
          <div class="di-tend" id="dt-dias"></div>
        </div>
      </div>
    </div>

  </div>

  <!-- Historial de análisis anteriores -->
  <div class="hist-card">
    <h3>
      📋 Análisis anteriores
      <small>Últimos 7 registros</small>
    </h3>
    <div id="hist-analisis">
      <p style="color:#aaa;font-size:.85rem">
        Ejecuta tu primer análisis para ver el historial.
      </p>
    </div>
  </div>

</div>

<script>
const token = localStorage.getItem('token');
if (!token) window.location.href = '/MiSaludPlus/pages/login.php';

const LOADING_MSGS = [
  'Analizando tus hábitos de la semana...',
  'Comparando con la semana anterior...',
  'Calculando tendencias de hidratación...',
  'Evaluando tu actividad física...',
  'Revisando tus patrones de sueño...',
  'Generando recomendaciones personalizadas...',
  'Casi listo...'
];

let loadingInterval = null;
let loadingIdx = 0;

// ─── EJECUTAR ANÁLISIS ────────────────────────────────
async function ejecutarAnalisis() {
  const btn = document.getElementById('btn-analizar');
  btn.disabled = true;
  btn.innerHTML = '<span>⏳</span> Analizando...';

  document.getElementById('loading').classList.add('show');
  document.getElementById('resultados').style.display = 'none';

  // Rotar mensajes de carga
  loadingIdx = 0;
  loadingInterval = setInterval(() => {
    loadingIdx = (loadingIdx+1) % LOADING_MSGS.length;
    document.getElementById('loading-txt').textContent = LOADING_MSGS[loadingIdx];
  }, 1800);

  try {
    const res  = await fetch('/MiSaludPlus/api/ia/analisis.php', {
      headers: { 'Authorization': 'Bearer '+token }
    });
    const data = await res.json();

    clearInterval(loadingInterval);
    document.getElementById('loading').classList.remove('show');

    if (data.error) {
      alert('Error: '+data.error);
      btn.disabled = false;
      btn.innerHTML = '<span>🔍</span> Analizar mis hábitos';
      return;
    }

    renderResultados(data);
    cargarHistorial();

    btn.disabled = false;
    btn.innerHTML = '<span>🔄</span> Actualizar análisis';

  } catch(e) {
    clearInterval(loadingInterval);
    document.getElementById('loading').classList.remove('show');
    console.error(e);
    btn.disabled = false;
    btn.innerHTML = '<span>🔍</span> Analizar mis hábitos';
  }
}

// ─── RENDER RESULTADOS ────────────────────────────────
function renderResultados(data) {
  document.getElementById('resultados').style.display = 'block';

  // Fuente
  const fuente = document.getElementById('ia-fuente');
  if (data.fuente === 'ia') {
    fuente.className = 'ia-fuente ia-real';
    fuente.textContent = '✅ Análisis generado por Claude Sonnet (Anthropic)';
  } else {
    fuente.className = 'ia-fuente';
    fuente.textContent = '📊 Análisis generado localmente';
  }

  // Hero stats
  if (data.datos) {
    const d = data.datos;
    document.getElementById('h-agua').textContent  = d.agua   ?? '—';
    document.getElementById('h-ej').textContent    = d.ejercicio ?? '—';
    document.getElementById('h-sueno').textContent = d.sueno  ?? '—';
    document.getElementById('h-racha').textContent = d.racha  ?? '—';

    // Datos semana
    document.getElementById('d-agua').textContent  = d.agua   ?? '—';
    document.getElementById('d-ej').textContent    = d.ejercicio ?? '—';
    document.getElementById('d-sueno').textContent = d.sueno  ?? '—';
    document.getElementById('d-dias').textContent  = (d.diasActivos ?? '—')+'/7';

    setTendencia('dt-agua',  d.tendAgua);
    setTendencia('dt-ej',    d.tendEj);
    setTendencia('dt-sueno', null);
    document.getElementById('dt-dias').textContent = '';
  }

  // Cards de análisis
  const grid = document.getElementById('analisis-grid');
  const analisis = data.analisis || [];

  if (!analisis.length) {
    grid.innerHTML = '<p style="color:#aaa">No se generaron análisis.</p>';
    return;
  }

  grid.innerHTML = analisis.map((a, i) => {
    const clase = a.positivo
      ? 'positivo'
      : (a.tipo === 'advertencia' ? 'advertencia' : 'negativo');
    const delay = i * 0.15;
    return `
      <div class="an-card ${clase}"
           style="animation-delay:${delay}s">
        <span class="an-badge ${a.positivo?'badge-pos':'badge-neg'}">
          ${a.positivo ? '✓ Bien' : '⚠ Atención'}
        </span>
        <div class="an-card-top">
          <span class="an-ico">${a.icono}</span>
          <div>
            <div class="an-titulo">${a.titulo}</div>
            <div class="an-msg">${a.mensaje}</div>
          </div>
        </div>
        ${a.accion ? `
          <div class="an-accion">
            <span>→</span>
            <span>${a.accion}</span>
          </div>` : ''}
      </div>`;
  }).join('');
}

function setTendencia(id, val) {
  const el = document.getElementById(id);
  if (val === null || val === undefined) { el.textContent=''; return; }
  if (val > 0) { el.className='di-tend tend-up';   el.textContent='↑ +'+val+'% vs semana ant.'; }
  else if(val < 0){ el.className='di-tend tend-down'; el.textContent='↓ '+val+'% vs semana ant.'; }
  else { el.className='di-tend tend-eq'; el.textContent='→ Sin cambios'; }
}

// ─── HISTORIAL ────────────────────────────────────────
async function cargarHistorial() {
  try {
    const res  = await fetch('/MiSaludPlus/api/ia/historial.php', {
      headers: { 'Authorization': 'Bearer '+token }
    });
    const data = await res.json();
    const cont = document.getElementById('hist-analisis');

    const items = data.historial || [];
    if (!items.length) {
      cont.innerHTML = '<p style="color:#aaa;font-size:.85rem">Sin historial aún.</p>';
      return;
    }

    cont.innerHTML = items.map(h => `
      <div class="hist-ia-item"
           style="background:${h.positivo?'#f9fff9':'#fff8f0'}">
        <span class="hii-ico">${h.icono || '💡'}</span>
        <div class="hii-txt">
          <strong>${h.mensaje}</strong>
          <small>${new Date(h.fecha_creacion).toLocaleDateString('es-CO',{
            day:'numeric',month:'short',year:'numeric'
          })}</small>
        </div>
        <div class="hii-dot"
             style="background:${h.positivo?'#2ecc71':'#e67e22'}">
        </div>
      </div>`).join('');
  } catch(e){ console.error(e); }
}

// ─── Init ──────────────────────────────────────────────
cargarHistorial();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>