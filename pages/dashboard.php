<?php include __DIR__ . '/../includes/header.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
*{box-sizing:border-box}
body{background:#eef2f7;font-family:'Segoe UI',sans-serif}

.db{display:grid;grid-template-columns:220px 1fr 280px;gap:18px;padding:22px;min-height:100vh}

/* Sidebar */
.sidebar{background:#fff;border-radius:20px;padding:20px 14px;display:flex;flex-direction:column;gap:6px}
.logo{display:flex;align-items:center;gap:10px;padding:8px 12px;margin-bottom:14px}
.logo-icon{width:38px;height:38px;background:#d4f0e8;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px}
.logo-text{font-weight:700;font-size:0.95rem;color:#1a1a2e}
.nav-item{display:flex;align-items:center;gap:10px;padding:10px 13px;border-radius:12px;cursor:pointer;font-size:0.85rem;color:#888;transition:.2s;text-decoration:none}
.nav-item:hover{background:#f5f5f5;color:#1a1a2e}
.nav-item.active{background:#1a1a2e;color:#fff}
.nav-item span{font-size:1rem}
.sidebar-footer{margin-top:auto;padding:12px 14px;background:#f8f8f8;border-radius:12px;text-align:center}
.sidebar-footer p{font-size:0.72rem;color:#aaa;margin-bottom:2px}
.sidebar-footer .racha-val{font-size:1rem;font-weight:700;color:#2ecc71}

/* Header */
.main-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:10px}
.main-header h1{font-size:1.6rem;font-weight:700;color:#1a1a2e}
.header-pills{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.pill{display:flex;align-items:center;gap:6px;padding:7px 14px;border-radius:20px;font-size:0.82rem;font-weight:600}
.pill-green{background:#d4f0e8;color:#0f6e56}
.pill-dark{background:#1a1a2e;color:#fff}
.pill-mood{background:#fff;color:#1a1a2e;border:1.5px solid #f0f0f0;cursor:pointer}

/* Progreso del día */
.progreso-card{background:#1a1a2e;border-radius:20px;padding:22px;margin-bottom:18px;color:#fff}
.progreso-top{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px}
.progreso-titulo{font-size:0.85rem;color:#aaa;margin-bottom:6px}
.progreso-pct-num{font-size:2.8rem;font-weight:700;color:#2ecc71;line-height:1}
.progreso-pct-sub{font-size:0.82rem;color:#aaa;margin-top:4px}
.progreso-meta{text-align:right}
.progreso-meta p{color:#aaa;font-size:0.72rem;margin-bottom:4px}
.progreso-meta span{color:#2ecc71;font-size:1.1rem;font-weight:700}
.barra-wrap{background:rgba(255,255,255,.1);border-radius:20px;height:10px;overflow:hidden;margin-bottom:16px}
.barra-fill{height:100%;background:linear-gradient(90deg,#2ecc71,#27ae60);border-radius:20px;transition:width 1.2s ease}
.prog-cats{display:grid;grid-template-columns:repeat(4,1fr);gap:10px}
.pcat{text-align:center;background:rgba(255,255,255,.07);border-radius:12px;padding:10px 6px}
.pcat .pcat-ico{font-size:1.1rem;margin-bottom:4px}
.pcat .pcat-num{font-size:1.4rem;font-weight:700;color:#fff;display:block}
.pcat .pcat-lbl{font-size:0.65rem;color:#aaa}

/* Estadísticas semana */
.stats-semana{background:#fff;border-radius:20px;padding:18px 20px;margin-bottom:18px}
.stats-semana h3{font-size:0.95rem;font-weight:600;color:#1a1a2e;margin-bottom:14px}
.stats-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:10px}
.stat-box{background:#f8f8f8;border-radius:12px;padding:12px 14px}
.stat-box-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px}
.stat-box-lbl{font-size:0.75rem;color:#888;display:flex;align-items:center;gap:4px}
.stat-box-val{font-size:1.1rem;font-weight:700;color:#1a1a2e}
.mini-bar{height:5px;background:#ebebeb;border-radius:3px;overflow:hidden}
.mini-fill{height:100%;border-radius:3px;transition:width 1s ease}

/* Gráfico */
.chart-card{background:#5bc4a0;border-radius:20px;padding:20px;margin-bottom:18px}
.chart-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}
.chart-top h3{color:#fff;font-size:0.95rem;font-weight:500}
.chart-kpis{display:flex;gap:18px}
.ckpi{display:flex;align-items:center;gap:8px}
.ckpi-ico{width:30px;height:30px;background:rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px}
.ckpi p{color:rgba(255,255,255,.75);font-size:0.68rem}
.ckpi span{color:#fff;font-size:1rem;font-weight:700}
.chart-wrap{height:130px}

/* Notificaciones */
.notif-card{background:#fff;border-radius:20px;padding:18px 20px;margin-bottom:18px}
.notif-card h3{font-size:0.95rem;font-weight:600;color:#1a1a2e;margin-bottom:12px}
.notif-item{display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:.5px solid #f5f5f5}
.notif-item:last-child{border-bottom:none}
.notif-ico{width:34px;height:34px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0}
.notif-txt strong{font-size:0.82rem;color:#1a1a2e;display:block}
.notif-txt small{font-size:0.7rem;color:#aaa}
.toggle-wrap{margin-left:auto;position:relative;width:38px;height:21px;flex-shrink:0}
.toggle-wrap input{opacity:0;width:0;height:0;position:absolute}
.toggle-slider{position:absolute;inset:0;background:#ddd;border-radius:21px;cursor:pointer;transition:.3s}
.toggle-slider::before{content:'';position:absolute;width:15px;height:15px;left:3px;top:3px;background:#fff;border-radius:50%;transition:.3s}
.toggle-wrap input:checked ~ .toggle-slider{background:#2ecc71}
.toggle-wrap input:checked ~ .toggle-slider::before{transform:translateX(17px)}

/* Hábitos recientes */
.habitos-card{background:#fff;border-radius:20px;padding:18px 20px}
.habitos-card-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
.habitos-card-top h3{font-size:0.95rem;font-weight:600;color:#1a1a2e}
.habitos-card-top a{font-size:0.78rem;color:#2ecc71;text-decoration:none;font-weight:500}
.hab-item{display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:.5px solid #f5f5f5}
.hab-item:last-child{border-bottom:none}
.hab-ico{width:36px;height:36px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.hab-info strong{font-size:0.85rem;color:#1a1a2e;display:block}
.hab-info small{font-size:0.72rem;color:#aaa}
.hab-dot{width:8px;height:8px;border-radius:50%;margin-left:auto;flex-shrink:0}

/* Panel derecho */
.right-panel{display:flex;flex-direction:column;gap:14px}

/* Perfil */
.perfil-card{background:#fff;border-radius:20px;padding:18px;text-align:center}
.avatar{width:58px;height:58px;border-radius:50%;background:linear-gradient(135deg,#2ecc71,#1a7a4a);display:flex;align-items:center;justify-content:center;font-size:1.2rem;font-weight:700;color:#fff;margin:0 auto 8px}
.perfil-nombre{font-weight:700;font-size:0.95rem;color:#1a1a2e}
.perfil-obj{font-size:0.73rem;color:#aaa;margin-bottom:10px}
.ws-wrap{position:relative;width:88px;height:88px;margin:8px auto}
.ws-wrap canvas{border-radius:50%}
.ws-center{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center}
.ws-center span{font-size:1.3rem;font-weight:700;color:#1a1a2e;display:block}
.ws-center small{font-size:0.62rem;color:#aaa}
.ws-lbl{font-size:0.73rem;color:#888;margin-top:4px}
.perfil-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin-top:12px}
.perfil-stat{background:#f8f8f8;border-radius:10px;padding:8px 4px;text-align:center}
.perfil-stat span{font-size:1rem;font-weight:700;color:#1a1a2e;display:block}
.perfil-stat p{font-size:0.62rem;color:#aaa;margin-top:1px}

/* Mood widget */
.mood-card{background:#fff;border-radius:20px;padding:16px 18px}
.mood-card h4{font-size:0.85rem;font-weight:600;color:#1a1a2e;margin-bottom:10px}
.mood-btns{display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin-bottom:8px}
.mbtn{border:1.5px solid #f0f0f0;border-radius:12px;padding:8px 4px;text-align:center;cursor:pointer;background:#fafafa;transition:.2s}
.mbtn:hover{transform:translateY(-2px);border-color:#2ecc71}
.mbtn.sel{border-color:#2ecc71;background:#f0faf6}
.mbtn .me{font-size:1.4rem;display:block}
.mbtn .ml{font-size:0.62rem;color:#888;display:block;margin-top:2px}
.mood-ok{font-size:0.78rem;color:#2ecc71;text-align:center;display:none;margin-top:4px}

/* Racha */
.racha-card{background:#1a1a2e;border-radius:20px;padding:14px 18px;color:#fff;display:flex;align-items:center;gap:14px}
.racha-big{font-size:2.4rem;font-weight:700;color:#2ecc71}
.racha-txt p{font-size:0.7rem;color:#aaa;margin-bottom:2px}
.racha-txt span{font-size:0.85rem;color:#fff;font-weight:500}

/* Semana visual */
.semana-card{background:#fff;border-radius:20px;padding:16px 18px}
.semana-card h4{font-size:0.85rem;font-weight:600;color:#1a1a2e;margin-bottom:10px}
.semana-dias{display:grid;grid-template-columns:repeat(7,1fr);gap:3px}
.sdia{text-align:center}
.sdia .sdlbl{font-size:0.58rem;color:#aaa;margin-bottom:2px}
.sdcir{width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.62rem;font-weight:600;margin:0 auto;border:1.5px solid #f0f0f0;color:#ccc}
.sdcir.ok{background:#2ecc71;color:#fff;border-color:#2ecc71}
.sdcir.es-hoy{border-color:#1a1a2e;color:#1a1a2e}
.sdcir.ok.es-hoy{background:#1a1a2e;border-color:#1a1a2e;color:#fff}

/* Análisis IA */
.ia-card{background:#fff;border-radius:20px;padding:16px 18px}
.ia-card h4{font-size:0.85rem;font-weight:600;color:#1a1a2e;margin-bottom:10px}
.ia-msg{display:flex;gap:8px;align-items:flex-start;padding:8px 10px;border-radius:10px;margin-bottom:6px}
.ia-msg:last-child{margin-bottom:0}
.ia-msg-ico{font-size:1.1rem;flex-shrink:0;margin-top:1px}
.ia-msg strong{font-size:0.76rem;display:block;margin-bottom:1px}
.ia-msg small{font-size:0.68rem;color:#555}

/* Responsive */
@media(max-width:1024px){
  .db{grid-template-columns:1fr}
  .sidebar,.right-panel{display:none}
}
@media(max-width:600px){
  .metrics-row{grid-template-columns:1fr 1fr}
  .prog-cats{grid-template-columns:repeat(2,1fr)}
}
</style>

  <main>

    <!-- Header -->
    <div class="main-header">
      <h1 id="saludo">¡Hola! 👋</h1>
      <div class="header-pills">
        <div class="pill pill-mood" id="pill-mood"
             onclick="window.location.href='/MiSaludPlus/pages/mood.php'">
          😐 Normal
        </div>
        <div class="pill pill-green" id="pill-habitos">— hábitos hoy</div>
        <div class="pill pill-dark" id="pill-fecha"></div>
      </div>
    </div>

    <!-- Progreso del día -->
    <div class="progreso-card">
      <div class="progreso-top">
        <div>
          <p class="progreso-titulo">Progreso del día</p>
          <div class="progreso-pct-num" id="pct-num">0%</div>
          <p class="progreso-pct-sub" id="pct-sub">0 de 4 hábitos completados</p>
        </div>
        <div class="progreso-meta">
          <p>Meta diaria</p>
          <span id="meta-val">4 hábitos</span>
        </div>
      </div>
      <div class="barra-wrap">
        <div class="barra-fill" id="barra-prog" style="width:0%"></div>
      </div>
      <div class="prog-cats">
        <div class="pcat">
          <div class="pcat-ico">💧</div>
          <span class="pcat-num" id="pc-agua">0</span>
          <div class="pcat-lbl">Hidratación</div>
        </div>
        <div class="pcat">
          <div class="pcat-ico">🏃</div>
          <span class="pcat-num" id="pc-ej">0</span>
          <div class="pcat-lbl">Ejercicio</div>
        </div>
        <div class="pcat">
          <div class="pcat-ico">🍎</div>
          <span class="pcat-num" id="pc-com">0</span>
          <div class="pcat-lbl">Alimentación</div>
        </div>
        <div class="pcat">
          <div class="pcat-ico">😴</div>
          <span class="pcat-num" id="pc-sue">0</span>
          <div class="pcat-lbl">Descanso</div>
        </div>
      </div>
    </div>

    <!-- Estadísticas semana -->
    <div class="stats-semana">
      <h3>📈 Estadísticas de la semana</h3>
      <div class="stats-grid">
        <div class="stat-box">
          <div class="stat-box-top">
            <span class="stat-box-lbl">💧 Agua diaria</span>
            <span class="stat-box-val" id="sv-agua">0 reg.</span>
          </div>
          <div class="mini-bar">
            <div class="mini-fill" id="sf-agua" style="width:0%;background:#3498db"></div>
          </div>
        </div>
        <div class="stat-box">
          <div class="stat-box-top">
            <span class="stat-box-lbl">🏃 Ejercicio semanal</span>
            <span class="stat-box-val" id="sv-ej">0 ses.</span>
          </div>
          <div class="mini-bar">
            <div class="mini-fill" id="sf-ej" style="width:0%;background:#2ecc71"></div>
          </div>
        </div>
        <div class="stat-box">
          <div class="stat-box-top">
            <span class="stat-box-lbl">😴 Descanso</span>
            <span class="stat-box-val" id="sv-sue">0 reg.</span>
          </div>
          <div class="mini-bar">
            <div class="mini-fill" id="sf-sue" style="width:0%;background:#9b59b6"></div>
          </div>
        </div>
        <div class="stat-box">
          <div class="stat-box-top">
            <span class="stat-box-lbl">📅 Días con hábitos</span>
            <span class="stat-box-val" id="sv-dias">0/7 días</span>
          </div>
          <div class="mini-bar">
            <div class="mini-fill" id="sf-dias" style="width:0%;background:#e67e22"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Gráfico semanal -->
    <div class="chart-card">
      <div class="chart-top">
        <h3>Actividad semanal</h3>
        <div class="chart-kpis">
          <div class="ckpi">
            <div class="ckpi-ico">🏋️</div>
            <div><p>Total</p><span id="ck-total">0</span></div>
          </div>
          <div class="ckpi">
            <div class="ckpi-ico">🔥</div>
            <div><p>Racha</p><span id="ck-racha">0 días</span></div>
          </div>
        </div>
      </div>
      <div class="chart-wrap">
        <canvas id="barChart"></canvas>
      </div>
    </div>

    <!-- Notificaciones -->
    <div class="notif-card">
      <h3>🔔 Recordatorios</h3>
      <div class="notif-item">
        <div class="notif-ico" style="background:#daeeff">💧</div>
        <div class="notif-txt">
          <strong>Hora de tomar agua</strong>
          <small>Cada 2 horas durante el día</small>
        </div>
        <label class="toggle-wrap">
          <input type="checkbox" checked id="tog-agua">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div class="notif-item">
        <div class="notif-ico" style="background:#d4f0e8">🏃</div>
        <div class="notif-txt">
          <strong>No olvides entrenar</strong>
          <small>Todos los días a las 6:00 PM</small>
        </div>
        <label class="toggle-wrap">
          <input type="checkbox" checked id="tog-ej">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div class="notif-item">
        <div class="notif-ico" style="background:#ede8ff">😴</div>
        <div class="notif-txt">
          <strong>Hora de dormir</strong>
          <small>Todos los días a las 10:00 PM</small>
        </div>
        <label class="toggle-wrap">
          <input type="checkbox" id="tog-sue">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div style="margin-top:10px;text-align:right">
        <a href="/MiSaludPlus/pages/recordatorios.php"
           style="font-size:0.78rem;color:#2ecc71;text-decoration:none">
          Configurar recordatorios →
        </a>
      </div>
    </div>

    <!-- Hábitos recientes -->
    <div class="habitos-card">
      <div class="habitos-card-top">
        <h3>Hábitos recientes</h3>
        <a href="/MiSaludPlus/pages/habitos.php">+ Registrar nuevo →</a>
      </div>
      <div id="hab-lista">
        <p style="color:#aaa;font-size:.82rem">Cargando...</p>
      </div>
    </div>

  </main>

  <!-- ═══ PANEL DERECHO ═══ -->
  <aside class="right-panel">

    <!-- Perfil -->
    <div class="perfil-card">
      <div class="avatar" id="av-ini">?</div>
      <div class="perfil-nombre" id="p-nombre">—</div>
      <div class="perfil-obj" id="p-obj">Tu salud, tu control</div>
      <div class="ws-wrap">
        <canvas id="wsChart" width="88" height="88"></canvas>
        <div class="ws-center">
          <span id="ws-num">—</span>
          <small>Bienestar</small>
        </div>
      </div>
      <p class="ws-lbl" id="ws-lbl">Calculando...</p>
      <div class="perfil-stats">
        <div class="perfil-stat">
          <span id="ps-total">—</span>
          <p>Hábitos</p>
        </div>
        <div class="perfil-stat">
          <span id="ps-puntos">—</span>
          <p>Puntos</p>
        </div>
        <div class="perfil-stat">
          <span id="ps-racha">—</span>
          <p>Racha</p>
        </div>
      </div>
    </div>

    <!-- Mood rápido -->
    <div class="mood-card">
      <h4>😊 ¿Cómo te sientes hoy?</h4>
      <div class="mood-btns">
        <div class="mbtn" id="mb-feliz"    onclick="setMood('feliz')">
          <span class="me">😀</span><span class="ml">Feliz</span>
        </div>
        <div class="mbtn" id="mb-motivado" onclick="setMood('motivado')">
          <span class="me">🔥</span><span class="ml">Motivado</span>
        </div>
        <div class="mbtn" id="mb-normal"   onclick="setMood('normal')">
          <span class="me">😐</span><span class="ml">Normal</span>
        </div>
        <div class="mbtn" id="mb-cansado"  onclick="setMood('cansado')">
          <span class="me">😴</span><span class="ml">Cansado</span>
        </div>
        <div class="mbtn" id="mb-ansioso"  onclick="setMood('ansioso')">
          <span class="me">😰</span><span class="ml">Ansioso</span>
        </div>
        <div class="mbtn" id="mb-triste"   onclick="setMood('triste')">
          <span class="me">😔</span><span class="ml">Triste</span>
        </div>
      </div>
      <p class="mood-ok" id="mood-ok">✅ Estado guardado</p>
    </div>

    <!-- Racha -->
    <div class="racha-card">
      <div class="racha-big" id="racha-big">0</div>
      <div class="racha-txt">
        <p>días consecutivos</p>
        <span>¡Racha activa! 🔥</span>
      </div>
    </div>

    <!-- Semana visual -->
    <div class="semana-card">
      <h4>📅 Esta semana</h4>
      <div class="semana-dias" id="semana-dias">
        <p style="color:#aaa;font-size:.72rem">Cargando...</p>
      </div>
    </div>

    <!-- Análisis IA -->
    <div class="ia-card">
      <h4>🤖 Análisis IA</h4>
      <div id="ia-msgs">
        <p style="color:#aaa;font-size:.75rem">Analizando tus hábitos...</p>
      </div>
    </div>

  </aside>

<script>
const token = localStorage.getItem('token');
if (!token) window.location.href = '/MiSaludPlus/pages/login.php';

// Fecha hoy
const HOY = new Date();
document.getElementById('pill-fecha').textContent =
  '📅 ' + HOY.toLocaleDateString('es-CO',{day:'numeric',month:'long',year:'numeric'});

const EMOJIS = {
  feliz:'😀',motivado:'🔥',normal:'😐',
  cansado:'😴',ansioso:'😰',triste:'😔'
};
const COLORES_CAT = {
  'Hidratación':'#daeeff','Ejercicio':'#d4f0e8',
  'Alimentación':'#fdebd0','Descanso':'#ede8ff'
};
const ICONOS_CAT = {
  'Hidratación':'💧','Ejercicio':'🏃',
  'Alimentación':'🍎','Descanso':'😴'
};
const OBJETIVOS = {
  perder_peso:'🔥 Perder peso',ganar_musculo:'💪 Ganar músculo',
  mantener:'⚖️ Mantener',mejorar_salud:'❤️ Mejorar salud',
  mas_energia:'⚡ Más energía'
};

let wsInst = null, barInst = null;

// ─── CARGAR DASHBOARD ──────────────────────────────────
async function cargar() {
  try {
    const res  = await fetch('/MiSaludPlus/api/dashboard/resumen.php',{
      headers:{'Authorization':'Bearer '+token}
    });
    const data = await res.json();
    if (data.error){ window.location.href='/MiSaludPlus/pages/login.php'; return; }

    const nombre = data.nombre || 'Usuario';
    const racha  = parseInt(data.racha)      || 0;
    const total  = parseInt(data.totalHabitos)|| 0;

    // ── Saludo y perfil ──
    document.getElementById('saludo').textContent     = '¡Hola, '+nombre+'! 👋';
    document.getElementById('p-nombre').textContent   = nombre;
    document.getElementById('av-ini').textContent     =
      nombre.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2);
    if (data.usuario?.objetivo)
      document.getElementById('p-obj').textContent   =
        OBJETIVOS[data.usuario.objetivo] || 'Tu salud, tu control';

    // ── Racha ──
    document.getElementById('racha-big').textContent  = racha;
    document.getElementById('sb-racha').textContent   = racha+' días 🔥';
    document.getElementById('ck-racha').textContent   = racha+' días';
    document.getElementById('ck-total').textContent   = total;
    document.getElementById('ps-racha').textContent   = racha;
    document.getElementById('ps-total').textContent   = total;

    // ── Puntos ──
    const puntosRes = await fetch('/MiSaludPlus/api/gamificacion/resumen.php',{
      headers:{'Authorization':'Bearer '+token}
    });
    const pData = await puntosRes.json();
    document.getElementById('ps-puntos').textContent = pData.puntosTotal || 0;

    // ── Hábitos de hoy ──
    const hayH   = HOY.toISOString().split('T')[0];
    const habHoy = (data.porDia||[]).find(d=>d.fecha===hayH);
    const cntHoy = habHoy ? parseInt(habHoy.total) : 0;
    const meta   = data.usuario?.meta_habitos_diarios || 4;
    const pct    = Math.min(100, Math.round(cntHoy/meta*100));

    document.getElementById('pct-num').textContent       = pct+'%';
    document.getElementById('pct-sub').textContent       = cntHoy+' de '+meta+' hábitos completados';
    document.getElementById('barra-prog').style.width    = pct+'%';
    document.getElementById('pill-habitos').textContent  = cntHoy+' hábitos hoy';
    document.getElementById('meta-val').textContent      = meta+' hábitos';

    // ── Por categoría ──
    let tAgua=0, tEj=0, tSue=0, tCom=0;
    (data.porCategoria||[]).forEach(c=>{
      const t=parseInt(c.total)||0;
      if(c.nombre==='Hidratación'){ tAgua=t; }
      if(c.nombre==='Ejercicio')  { tEj=t;   }
      if(c.nombre==='Descanso')   { tSue=t;  }
      if(c.nombre==='Alimentación'){ tCom=t; }
    });
    document.getElementById('pc-agua').textContent = tAgua;
    document.getElementById('pc-ej').textContent   = tEj;
    document.getElementById('pc-com').textContent  = tCom;
    document.getElementById('pc-sue').textContent  = tSue;

    // ── Estadísticas semana ──
    const diasConH = (data.porDia||[]).filter(d=>{
      const diff = Math.floor((HOY - new Date(d.fecha+' 00:00:00'))/86400000);
      return diff>=0 && diff<7;
    }).length;
    document.getElementById('sv-agua').textContent  = tAgua+' reg.';
    document.getElementById('sv-ej').textContent    = tEj+' ses.';
    document.getElementById('sv-sue').textContent   = tSue+' reg.';
    document.getElementById('sv-dias').textContent  = diasConH+'/7 días';
    document.getElementById('sf-agua').style.width  = Math.min(100,tAgua/14*100)+'%';
    document.getElementById('sf-ej').style.width    = Math.min(100,tEj/7*100)+'%';
    document.getElementById('sf-sue').style.width   = Math.min(100,tSue/7*100)+'%';
    document.getElementById('sf-dias').style.width  = (diasConH/7*100)+'%';

    // ── Wellness ring ──
    const ws = Math.min(10, racha*1.5 + total*0.2);
    const wsR = parseFloat(ws.toFixed(1));
    if (wsInst) wsInst.destroy();
    wsInst = new Chart(
      document.getElementById('wsChart').getContext('2d'),{
        type:'doughnut',
        data:{datasets:[{
          data:[wsR, 10-wsR],
          backgroundColor:['#2ecc71','#e8f5ee'],
          borderWidth:0
        }]},
        options:{
          cutout:'72%',
          plugins:{legend:{display:false},tooltip:{enabled:false}},
          responsive:false
        }
      }
    );
    const WL=['Iniciando','Regular','Bien','Muy bien','Excelente'];
    document.getElementById('ws-num').textContent = wsR;
    document.getElementById('ws-lbl').textContent =
      wsR<2?WL[0]:wsR<4?WL[1]:wsR<6?WL[2]:wsR<8?WL[3]:WL[4];

    // ── Gráfico barras ──
    const labels=[], vals=[];
    for(let i=6;i>=0;i--){
      const d = new Date();
      d.setDate(d.getDate()-i);
      const fs = d.toISOString().split('T')[0];
      const enc = (data.porDia||[]).find(p=>p.fecha===fs);
      labels.push(d.toLocaleDateString('es-CO',{weekday:'short'}));
      vals.push(enc ? parseInt(enc.total) : 0);
    }
    if (barInst) barInst.destroy();
    barInst = new Chart(document.getElementById('barChart').getContext('2d'),{
      type:'bar',
      data:{labels,datasets:[{
        data:vals,
        backgroundColor:'rgba(255,255,255,0.3)',
        hoverBackgroundColor:'rgba(255,255,255,0.7)',
        borderRadius:6,borderSkipped:false
      }]},
      options:{
        responsive:true, maintainAspectRatio:false,
        plugins:{legend:{display:false}},
        scales:{
          x:{grid:{display:false},ticks:{color:'rgba(255,255,255,.8)',font:{size:11}}},
          y:{grid:{color:'rgba(255,255,255,.1)'},ticks:{color:'rgba(255,255,255,.7)',stepSize:1,font:{size:11}},beginAtZero:true}
        }
      }
    });

    // ── Semana visual ──
    renderSemana(data.porDia||[]);

    // ── Análisis IA ──
    renderIA(racha, tAgua, tEj, tSue, diasConH, total);

    // ── Hábitos recientes ──
    cargarHabitos();

    // ── Mood de hoy ──
    cargarMood();

  } catch(e) {
    console.error('Error dashboard:', e);
  }
}

// ─── SEMANA VISUAL ─────────────────────────────────────
function renderSemana(porDia) {
  const hayH = HOY.toISOString().split('T')[0];
  const mapa = {};
  porDia.forEach(d => mapa[d.fecha] = parseInt(d.total)||0);
  const DIAS = ['Do','Lu','Ma','Mi','Ju','Vi','Sá'];
  let html = '';
  for(let i=6;i>=0;i--){
    const d = new Date();
    d.setDate(d.getDate()-i);
    const fs    = d.toISOString().split('T')[0];
    const esHoy = fs===hayH;
    const tieneH= (mapa[fs]||0)>0;
    const cls   = `sdcir${tieneH?' ok':''}${esHoy?' es-hoy':''}`;
    html += `<div class="sdia">
      <div class="sdlbl">${DIAS[d.getDay()]}</div>
      <div class="${cls}" title="${tieneH?(mapa[fs]+' hábitos'):'Sin hábitos'}">${d.getDate()}</div>
    </div>`;
  }
  document.getElementById('semana-dias').innerHTML = html;
}

// ─── ANÁLISIS IA ───────────────────────────────────────
function renderIA(racha, tAgua, tEj, tSue, diasConH, total) {
  const msgs = [];

  // Sueño
  if(tSue < 3)
    msgs.push({i:'😴',t:'Has dormido poco esta semana',
      s:'Llevas '+tSue+' registros de descanso. Intenta registrar tu sueño cada día.',
      bg:'#ede8ff',tc:'#6c3483'});
  else
    msgs.push({i:'😴',t:'Buen descanso esta semana',
      s:'Llevas '+tSue+' registros de sueño. ¡Sigue así!',
      bg:'#ede8ff',tc:'#6c3483'});

  // Hidratación
  if(tAgua < 5)
    msgs.push({i:'💧',t:'Mejora tu hidratación',
      s:'Solo '+tAgua+' registros de agua. Lo ideal es tomar agua varias veces al día.',
      bg:'#daeeff',tc:'#1a5276'});
  else
    msgs.push({i:'💧',t:'Tu hidratación mejoró',
      s:'Llevas '+tAgua+' registros de agua esta semana. ¡Muy bien!',
      bg:'#daeeff',tc:'#1a5276'});

  // Ejercicio
  if(tEj < 3)
    msgs.push({i:'🏃',t:'Te recomiendo caminar hoy',
      s:'Solo '+tEj+' sesiones de ejercicio. Intenta hacer al menos 30 minutos.',
      bg:'#d4f0e8',tc:'#0f6e56'});
  else
    msgs.push({i:'🏃',t:'¡Excelente actividad física!',
      s:tEj+' sesiones de ejercicio esta semana. ¡Estás muy activo!',
      bg:'#d4f0e8',tc:'#0f6e56'});

  // Racha
  if(racha>=3)
    msgs.push({i:'🔥',t:'Racha de '+racha+' días activa',
      s:'¡No la rompas! Registra al menos un hábito hoy.',
      bg:'#fdebd0',tc:'#784212'});
  else if(racha===0)
    msgs.push({i:'💪',t:'¡Empieza tu racha hoy!',
      s:'Registra un hábito ahora para comenzar una nueva racha.',
      bg:'#fdebd0',tc:'#784212'});

  document.getElementById('ia-msgs').innerHTML = msgs.slice(0,3).map(m=>`
    <div class="ia-msg" style="background:${m.bg}">
      <span class="ia-msg-ico">${m.i}</span>
      <div>
        <strong style="color:${m.tc}">${m.t}</strong>
        <small>${m.s}</small>
      </div>
    </div>`).join('');
}

// ─── HÁBITOS RECIENTES ─────────────────────────────────
async function cargarHabitos() {
  try {
    const res  = await fetch('/MiSaludPlus/api/habitos/listar.php',{
      headers:{'Authorization':'Bearer '+token}
    });
    const data = await res.json();
    const lista = document.getElementById('hab-lista');
    const hayH  = HOY.toISOString().split('T')[0];
    if(!data.habitos||!data.habitos.length){
      lista.innerHTML = '<p style="color:#aaa;font-size:.82rem">Sin hábitos. <a href="/MiSaludPlus/pages/habitos.php" style="color:#2ecc71">Registra el primero →</a></p>';
      return;
    }
    lista.innerHTML = data.habitos.slice(0,5).map(h=>`
      <div class="hab-item">
        <div class="hab-ico" style="background:${COLORES_CAT[h.categoria]||'#f5f5f5'}">
          ${ICONOS_CAT[h.categoria]||'📌'}
        </div>
        <div class="hab-info">
          <strong>${h.descripcion}</strong>
          <small>${h.fecha}${h.hora?' — '+h.hora:''}${h.valor?' · '+h.valor+' '+(h.unidad||''):''}</small>
        </div>
        <div class="hab-dot" style="background:${h.fecha===hayH?'#2ecc71':'#f0f0f0'}"></div>
      </div>`).join('');
  } catch(e){ console.error(e); }
}

// ─── MOOD ──────────────────────────────────────────────
async function cargarMood() {
  try {
    const res  = await fetch('/MiSaludPlus/api/mood/historial.php',{
      headers:{'Authorization':'Bearer '+token}
    });
    const data = await res.json();
    if(data.hoy){
      const e = data.hoy.estado;
      selMood(e);
      document.getElementById('pill-mood').textContent =
        (EMOJIS[e]||'😐')+' '+e.charAt(0).toUpperCase()+e.slice(1);
    }
  } catch(e){ console.error(e); }
}

function selMood(estado) {
  document.querySelectorAll('.mbtn').forEach(b=>b.classList.remove('sel'));
  const btn = document.getElementById('mb-'+estado);
  if(btn) btn.classList.add('sel');
  document.getElementById('mood-ok').style.display = 'block';
}

async function setMood(estado) {
  selMood(estado);
  document.getElementById('pill-mood').textContent =
    (EMOJIS[estado]||'😐')+' '+estado.charAt(0).toUpperCase()+estado.slice(1);
  try {
    await fetch('/MiSaludPlus/api/mood/registrar.php',{
      method:'POST',
      headers:{'Content-Type':'application/json','Authorization':'Bearer '+token},
      body: JSON.stringify({estado})
    });
  } catch(e){ console.error(e); }
}

// Iniciar
cargar();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>