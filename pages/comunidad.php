<?php include __DIR__ . '/../includes/header.php'; ?>
<style>
*{box-sizing:border-box}
body{background:#eef2f7;font-family:'Segoe UI',sans-serif}
nav{display:none}
.wrap{max-width:1050px;margin:0 auto;padding:28px 20px}
.top-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px}
.top-bar h1{font-size:1.7rem;font-weight:700;color:#1a1a2e}
.back-btn{background:#fff;border:none;border-radius:12px;padding:8px 16px;font-size:0.85rem;color:#555;text-decoration:none;display:flex;align-items:center;gap:6px}

/* Tabs */
.tabs{display:flex;gap:8px;margin-bottom:20px;background:#fff;border-radius:16px;padding:6px;width:fit-content}
.tab{padding:8px 18px;border-radius:12px;border:none;font-size:0.85rem;cursor:pointer;color:#888;background:transparent;font-family:inherit;transition:.2s;font-weight:500}
.tab.active{background:#1a1a2e;color:#fff}
.tab:hover:not(.active){background:#f5f5f5;color:#1a1a2e}
.tab-content{display:none}
.tab-content.active{display:block}

/* Grid */
.grid-3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-bottom:16px}
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.card{background:#fff;border-radius:20px;padding:18px 20px}
.card h3{font-size:0.95rem;font-weight:600;color:#1a1a2e;margin-bottom:14px;display:flex;align-items:center;gap:8px}

/* Ranking */
.ranking-hero{background:#1a1a2e;border-radius:20px;padding:20px;margin-bottom:16px;color:#fff}
.ranking-hero h3{font-size:0.95rem;color:#aaa;margin-bottom:16px}
.top3{display:flex;align-items:flex-end;justify-content:center;gap:12px;margin-bottom:8px}
.top3-item{text-align:center;flex:1;max-width:120px}
.top3-item.primer{order:2}
.top3-item.segundo{order:1}
.top3-item.tercero{order:3}
.top3-avatar{border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:#fff;margin:0 auto 6px;font-size:1rem}
.primer .top3-avatar{width:64px;height:64px;background:linear-gradient(135deg,#f39c12,#e74c3c);font-size:1.2rem}
.segundo .top3-avatar{width:52px;height:52px;background:linear-gradient(135deg,#95a5a6,#7f8c8d)}
.tercero .top3-avatar{width:48px;height:48px;background:linear-gradient(135deg,#e67e22,#d35400)}
.top3-nombre{font-size:0.72rem;color:#ddd;margin-bottom:2px}
.top3-pts{font-size:0.85rem;font-weight:700;color:#2ecc71}
.top3-medalla{font-size:1.4rem;display:block;margin-bottom:4px}
.top3-base{height:4px;border-radius:2px;margin:0 auto;width:60%}
.primer .top3-base{background:#f39c12;height:6px}
.segundo .top3-base{background:#95a5a6}
.tercero .top3-base{background:#e67e22}

.ranking-resto{margin-top:14px}
.rank-item{display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:.5px solid rgba(255,255,255,.08)}
.rank-item:last-child{border-bottom:none}
.rank-pos{width:26px;height:26px;border-radius:50%;background:rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;font-size:0.72rem;font-weight:700;color:#aaa;flex-shrink:0}
.rank-pos.yo{background:#2ecc71;color:#fff}
.rank-avatar{width:32px;height:32px;border-radius:50%;background:#2ecc71;display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:700;color:#fff;flex-shrink:0}
.rank-nombre{flex:1;font-size:0.85rem;color:#fff}
.rank-nombre small{display:block;font-size:0.68rem;color:#aaa}
.rank-pts{font-size:0.85rem;font-weight:700;color:#2ecc71}

/* Filtro ranking */
.rank-filtro{display:flex;gap:6px;margin-bottom:14px}
.rfbtn{padding:5px 12px;border-radius:20px;border:1px solid rgba(255,255,255,.15);background:transparent;color:#aaa;font-size:0.75rem;cursor:pointer;font-family:inherit;transition:.2s}
.rfbtn.active{background:#2ecc71;color:#fff;border-color:#2ecc71}

/* Retos sociales */
.reto-social{border:1.5px solid #f0f0f0;border-radius:16px;padding:14px;margin-bottom:10px;transition:.2s}
.reto-social:hover{border-color:#2ecc71;background:#f9fff9}
.rs-top{display:flex;align-items:center;gap:10px;margin-bottom:8px}
.rs-ico{font-size:1.6rem;flex-shrink:0}
.rs-info{flex:1}
.rs-info strong{font-size:0.88rem;color:#1a1a2e;display:block}
.rs-info small{font-size:0.72rem;color:#888}
.rs-meta{display:flex;gap:8px;align-items:center}
.rs-badge{padding:3px 8px;border-radius:20px;font-size:0.7rem;font-weight:600}
.rs-prog{margin-top:8px}
.rs-prog-bar{height:5px;background:#f0f0f0;border-radius:3px;overflow:hidden;margin-top:4px}
.rs-prog-fill{height:100%;background:#2ecc71;border-radius:3px;transition:width .8s ease}
.rs-pts{margin-left:auto;font-size:0.78rem;font-weight:700;color:#2ecc71}
.btn-unirse{background:#1a1a2e;color:#fff;border:none;border-radius:10px;padding:7px 14px;font-size:0.78rem;cursor:pointer;font-family:inherit;transition:.2s;white-space:nowrap}
.btn-unirse:hover{background:#2ecc71}
.btn-unirse.ya{background:#d4f0e8;color:#0f6e56;cursor:default}

/* Crear reto */
.form-group{margin-bottom:13px}
.form-group label{font-size:0.8rem;font-weight:600;color:#555;display:block;margin-bottom:5px}
.form-group input,
.form-group select,
.form-group textarea{width:100%;border:1.5px solid #e5e7eb;border-radius:10px;padding:9px 13px;font-size:0.87rem;outline:none;font-family:inherit;color:#1a1a2e;transition:.2s;margin:0}
.form-group input:focus,
.form-group select:focus{border-color:#2ecc71}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.btn-crear{background:#1a1a2e;color:#fff;border:none;border-radius:12px;padding:11px 24px;font-size:0.88rem;cursor:pointer;width:100%;font-family:inherit;transition:.2s}
.btn-crear:hover{background:#2ecc71}

/* Feed */
.pub-item{border-bottom:1px solid #f5f5f5;padding:14px 0}
.pub-item:last-child{border-bottom:none}
.pub-top{display:flex;align-items:center;gap:10px;margin-bottom:8px}
.pub-avatar{width:36px;height:36px;border-radius:50%;background:#2ecc71;display:flex;align-items:center;justify-content:center;font-size:0.8rem;font-weight:700;color:#fff;flex-shrink:0}
.pub-meta strong{font-size:0.85rem;color:#1a1a2e;display:block}
.pub-meta small{font-size:0.72rem;color:#aaa}
.pub-contenido{background:#f8f8f8;border-radius:12px;padding:10px 14px;font-size:0.85rem;color:#555;margin-bottom:8px}
.pub-acciones{display:flex;gap:12px;align-items:center}
.btn-like{background:none;border:none;cursor:pointer;font-size:0.82rem;color:#888;display:flex;align-items:center;gap:4px;padding:4px 8px;border-radius:8px;transition:.2s;font-family:inherit}
.btn-like:hover{background:#fef0f0;color:#e74c3c}
.btn-like.liked{color:#e74c3c}

/* Amigos */
.amigo-item{display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:.5px solid #f5f5f5}
.amigo-item:last-child{border-bottom:none}
.am-avatar{width:40px;height:40px;border-radius:50%;background:#2ecc71;display:flex;align-items:center;justify-content:center;font-size:0.88rem;font-weight:700;color:#fff;flex-shrink:0}
.am-info{flex:1}
.am-info strong{font-size:0.88rem;color:#1a1a2e;display:block}
.am-info small{font-size:0.72rem;color:#aaa}
.am-pts{font-size:0.85rem;font-weight:700;color:#2ecc71;margin-right:8px}
.btn-sm{padding:5px 12px;border-radius:8px;border:none;font-size:0.75rem;cursor:pointer;font-family:inherit;transition:.2s}
.btn-add{background:#d4f0e8;color:#0f6e56}
.btn-add:hover{background:#2ecc71;color:#fff}
.btn-pend{background:#fff3cd;color:#856404}

/* Buscar usuario */
.buscar-wrap{display:flex;gap:8px;margin-bottom:14px}
.buscar-wrap input{flex:1;border:1.5px solid #e5e7eb;border-radius:10px;padding:9px 13px;font-size:0.87rem;outline:none;font-family:inherit;margin:0}
.buscar-wrap input:focus{border-color:#2ecc71}
.buscar-wrap button{background:#1a1a2e;color:#fff;border:none;border-radius:10px;padding:9px 16px;cursor:pointer;font-size:0.85rem;font-family:inherit;transition:.2s}
.buscar-wrap button:hover{background:#2ecc71}

/* Msg */
.msg{padding:10px 14px;border-radius:10px;margin-bottom:12px;font-size:0.85rem;display:none}
.msg.ok{background:#d4edda;color:#155724;display:block}
.msg.err{background:#f8d7da;color:#721c24;display:block}

/* Notif */
.notif-com{position:fixed;top:20px;right:20px;background:#1a1a2e;color:#fff;border-radius:16px;padding:14px 20px;font-size:0.88rem;box-shadow:0 8px 32px rgba(0,0,0,.2);transform:translateY(-80px);opacity:0;transition:.4s;z-index:999}
.notif-com.show{transform:translateY(0);opacity:1}

@media(max-width:800px){
  .grid-3{grid-template-columns:1fr}
  .grid-2{grid-template-columns:1fr}
}
</style>

<div class="notif-com" id="notif-com"></div>

<div class="wrap">
  <div class="top-bar">
    <h1>👥 Comunidad</h1>
    <a href="/MiSaludPlus/pages/dashboard.php" class="back-btn">← Dashboard</a>
  </div>

  <!-- Tabs -->
  <div class="tabs">
    <button class="tab active" onclick="showTab('ranking')">🏆 Ranking</button>
    <button class="tab" onclick="showTab('retos')">⚔️ Retos</button>
    <button class="tab" onclick="showTab('feed')">📢 Feed</button>
    <button class="tab" onclick="showTab('amigos')">👫 Amigos</button>
  </div>

  <!-- ═══ RANKING ═══ -->
  <div class="tab-content active" id="tab-ranking">
    <div class="ranking-hero">
      <h3>🏆 Ranking de la semana</h3>
      <div class="rank-filtro">
        <button class="rfbtn active" onclick="filtrarRanking('semana',this)">Esta semana</button>
        <button class="rfbtn" onclick="filtrarRanking('mes',this)">Este mes</button>
        <button class="rfbtn" onclick="filtrarRanking('total',this)">Total</button>
      </div>
      <!-- Top 3 -->
      <div class="top3" id="top3">
        <div style="color:#aaa;font-size:.85rem;text-align:center;padding:20px">
          Cargando ranking...
        </div>
      </div>
      <!-- Resto -->
      <div class="ranking-resto" id="ranking-resto"></div>
    </div>

    <!-- Mi posición -->
    <div class="card">
      <h3>📊 Mi posición</h3>
      <div id="mi-posicion">
        <p style="color:#aaa;font-size:.85rem">Cargando...</p>
      </div>
    </div>
  </div>

  <!-- ═══ RETOS ═══ -->
  <div class="tab-content" id="tab-retos">
    <div class="grid-2">

      <!-- Retos disponibles -->
      <div class="card">
        <h3>⚔️ Retos disponibles</h3>
        <div id="retos-disponibles">
          <p style="color:#aaa;font-size:.85rem">Cargando...</p>
        </div>
      </div>

      <!-- Crear reto -->
      <div class="card">
        <h3>✏️ Crear nuevo reto</h3>
        <div class="msg" id="msg-reto"></div>

        <div class="form-group">
          <label>Nombre del reto</label>
          <input type="text" id="r-titulo"
                 placeholder="Ej: Reto hidratación 7 días">
        </div>
        <div class="form-group">
          <label>Descripción</label>
          <input type="text" id="r-desc"
                 placeholder="Describe el objetivo del reto">
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Tipo</label>
            <select id="r-tipo">
              <option value="habitos">📋 Hábitos generales</option>
              <option value="agua">💧 Hidratación</option>
              <option value="ejercicio">🏃 Ejercicio</option>
              <option value="sueno">😴 Descanso</option>
              <option value="pomodoro">🍅 Pomodoro</option>
            </select>
          </div>
          <div class="form-group">
            <label>Meta (cantidad)</label>
            <input type="number" id="r-meta" value="7" min="1">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Fecha inicio</label>
            <input type="date" id="r-inicio">
          </div>
          <div class="form-group">
            <label>Fecha fin</label>
            <input type="date" id="r-fin">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Puntos de recompensa</label>
            <input type="number" id="r-puntos" value="100" min="10" max="1000">
          </div>
          <div class="form-group">
            <label>Ícono</label>
            <select id="r-icono">
              <option value="🏆">🏆 Trofeo</option>
              <option value="💧">💧 Agua</option>
              <option value="🏃">🏃 Ejercicio</option>
              <option value="🔥">🔥 Fuego</option>
              <option value="⭐">⭐ Estrella</option>
              <option value="💪">💪 Músculo</option>
              <option value="🥗">🥗 Ensalada</option>
              <option value="😴">😴 Sueño</option>
            </select>
          </div>
        </div>
        <button class="btn-crear" onclick="crearReto()">
          🚀 Crear reto
        </button>
      </div>

    </div>

    <!-- Mis retos activos -->
    <div class="card" style="margin-top:14px">
      <h3>🔥 Mis retos activos</h3>
      <div id="mis-retos-activos">
        <p style="color:#aaa;font-size:.85rem">Cargando...</p>
      </div>
    </div>
  </div>

  <!-- ═══ FEED ═══ -->
  <div class="tab-content" id="tab-feed">
    <div class="grid-2">

      <!-- Feed de actividad -->
      <div class="card">
        <h3>📢 Actividad reciente</h3>
        <div id="feed-lista">
          <p style="color:#aaa;font-size:.85rem">Cargando...</p>
        </div>
      </div>

      <!-- Compartir logro -->
      <div class="card">
        <h3>🌟 Compartir logro</h3>
        <div class="msg" id="msg-pub"></div>

        <div class="form-group">
          <label>¿Qué quieres compartir?</label>
          <select id="pub-tipo">
            <option value="logro">🏅 Un logro obtenido</option>
            <option value="habito">❤️ Un hábito completado</option>
            <option value="racha">🔥 Mi racha actual</option>
            <option value="reto">⚔️ Un reto completado</option>
            <option value="personalizado">✏️ Mensaje personalizado</option>
          </select>
        </div>
        <div class="form-group">
          <label>Mensaje</label>
          <textarea id="pub-contenido" rows="3"
                    placeholder="Ej: ¡Completé mi primera semana de ejercicio! 💪"></textarea>
        </div>
        <button class="btn-crear" onclick="publicar()">
          📢 Compartir
        </button>
      </div>

    </div>
  </div>

  <!-- ═══ AMIGOS ═══ -->
  <div class="tab-content" id="tab-amigos">
    <div class="grid-2">

      <!-- Buscar y agregar -->
      <div class="card">
        <h3>🔍 Buscar usuarios</h3>
        <div class="buscar-wrap">
          <input type="text" id="buscar-input"
                 placeholder="Buscar por nombre o email..."
                 onkeydown="if(event.key==='Enter')buscarUsuarios()">
          <button onclick="buscarUsuarios()">Buscar</button>
        </div>
        <div id="resultados-busqueda">
          <p style="color:#aaa;font-size:.82rem">
            Escribe el nombre de un usuario para encontrarlo.
          </p>
        </div>
      </div>

      <!-- Mis amigos -->
      <div class="card">
        <h3>👫 Mis amigos</h3>
        <div id="mis-amigos">
          <p style="color:#aaa;font-size:.85rem">Cargando...</p>
        </div>
      </div>

    </div>

    <!-- Solicitudes pendientes -->
    <div class="card" style="margin-top:14px">
      <h3>📩 Solicitudes pendientes</h3>
      <div id="solicitudes">
        <p style="color:#aaa;font-size:.85rem">Sin solicitudes pendientes.</p>
      </div>
    </div>
  </div>

</div>

<script>
const token    = localStorage.getItem('token');
const usuarioL = JSON.parse(localStorage.getItem('usuario')||'{}');
if (!token) window.location.href = '/MiSaludPlus/pages/login.php';

// Fechas por defecto
const hoy = new Date().toISOString().split('T')[0];
const fin  = new Date(Date.now()+7*86400000).toISOString().split('T')[0];
document.getElementById('r-inicio').value = hoy;
document.getElementById('r-fin').value    = fin;

// ─── TABS ─────────────────────────────────────────────
function showTab(id) {
  document.querySelectorAll('.tab-content').forEach(t=>t.classList.remove('active'));
  document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));
  document.getElementById('tab-'+id).classList.add('active');
  event.target.classList.add('active');
  if(id==='ranking')  cargarRanking('semana');
  if(id==='retos')    cargarRetos();
  if(id==='feed')     cargarFeed();
  if(id==='amigos')   cargarAmigos();
}

// ─── NOTIF ───────────────────────────────────────────
function notif(msg) {
  const n = document.getElementById('notif-com');
  n.textContent = msg;
  n.classList.add('show');
  setTimeout(()=>n.classList.remove('show'), 3500);
}

// ─── RANKING ─────────────────────────────────────────
async function cargarRanking(periodo='semana') {
  try {
    const res  = await fetch('/MiSaludPlus/api/comunidad/ranking.php?periodo='+periodo,{
      headers:{'Authorization':'Bearer '+token}
    });
    const data = await res.json();
    if (data.error){ console.error(data.error); return; }

    const ranking = data.ranking || [];
    const miId    = usuarioL.id;

    // Top 3
    const top3Cont = document.getElementById('top3');
    if (ranking.length === 0) {
      top3Cont.innerHTML = '<p style="color:#aaa;text-align:center;font-size:.85rem;padding:20px">Sin datos aún. ¡Registra hábitos para aparecer en el ranking!</p>';
      document.getElementById('ranking-resto').innerHTML = '';
      return;
    }

    const [p1, p2, p3] = ranking;
    const ini = (u) => u ? u.nombre.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2) : '?';

    top3Cont.innerHTML = `
      ${p2 ? `<div class="top3-item segundo">
        <span class="top3-medalla">🥈</span>
        <div class="top3-avatar">${ini(p2)}</div>
        <div class="top3-nombre">${p2.nombre.split(' ')[0]}</div>
        <div class="top3-pts">${p2.pts} pts</div>
        <div class="top3-base"></div>
      </div>` : '<div class="top3-item segundo"></div>'}
      ${p1 ? `<div class="top3-item primer">
        <span class="top3-medalla">🥇</span>
        <div class="top3-avatar">${ini(p1)}</div>
        <div class="top3-nombre">${p1.nombre.split(' ')[0]}</div>
        <div class="top3-pts">${p1.pts} pts</div>
        <div class="top3-base"></div>
      </div>` : ''}
      ${p3 ? `<div class="top3-item tercero">
        <span class="top3-medalla">🥉</span>
        <div class="top3-avatar">${ini(p3)}</div>
        <div class="top3-nombre">${p3.nombre.split(' ')[0]}</div>
        <div class="top3-pts">${p3.pts} pts</div>
        <div class="top3-base"></div>
      </div>` : '<div class="top3-item tercero"></div>'}`;

    // Resto
    const resto = ranking.slice(3);
    document.getElementById('ranking-resto').innerHTML = resto.length
      ? resto.map((u,i)=>`
          <div class="rank-item">
            <div class="rank-pos ${u.id==miId?'yo':''}">${i+4}</div>
            <div class="rank-avatar">${ini(u)}</div>
            <div class="rank-nombre">
              ${u.nombre} ${u.id==miId?'<small>(Tú)</small>':''}
            </div>
            <div class="rank-pts">${u.pts} pts</div>
          </div>`).join('')
      : '';

    // Mi posición
    const miPos = ranking.findIndex(u=>u.id==miId)+1;
    const miDatos = ranking.find(u=>u.id==miId);
    document.getElementById('mi-posicion').innerHTML = miPos > 0
      ? `<div style="display:flex;align-items:center;gap:12px;padding:10px;background:#f8f8f8;border-radius:12px">
          <div style="font-size:1.5rem;font-weight:700;color:#2ecc71">#${miPos}</div>
          <div>
            <strong style="font-size:0.9rem;color:#1a1a2e">Tu posición actual</strong>
            <p style="font-size:0.78rem;color:#888">${miDatos?.pts||0} puntos acumulados</p>
          </div>
         </div>`
      : '<p style="color:#aaa;font-size:.85rem">Registra hábitos para aparecer en el ranking.</p>';

  } catch(e){ console.error(e); }
}

function filtrarRanking(periodo, btn) {
  document.querySelectorAll('.rfbtn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
  cargarRanking(periodo);
}

// ─── RETOS ────────────────────────────────────────────
async function cargarRetos() {
  try {
    const res  = await fetch('/MiSaludPlus/api/comunidad/retos.php',{
      headers:{'Authorization':'Bearer '+token}
    });
    const data = await res.json();

    // Disponibles
    const dispCont = document.getElementById('retos-disponibles');
    const disp = data.disponibles||[];
    dispCont.innerHTML = disp.length
      ? disp.map(r=>`
          <div class="reto-social">
            <div class="rs-top">
              <span class="rs-ico">${r.icono}</span>
              <div class="rs-info">
                <strong>${r.titulo}</strong>
                <small>${r.descripcion||''}</small>
              </div>
              <span class="rs-pts">+${r.puntos_recompensa} pts</span>
              <button class="btn-unirse" onclick="unirseReto(${r.id},this)">
                Unirse
              </button>
            </div>
            <div style="display:flex;gap:8px;align-items:center">
              <span class="rs-badge" style="background:#f0f0f0;color:#555">
                📅 Hasta ${r.fecha_fin}
              </span>
              <span class="rs-badge" style="background:#d4f0e8;color:#0f6e56">
                👥 ${r.participantes||0} participantes
              </span>
            </div>
          </div>`).join('')
      : '<p style="color:#aaa;font-size:.85rem">No hay retos disponibles. ¡Crea el primero!</p>';

    // Mis retos activos
    const activosCont = document.getElementById('mis-retos-activos');
    const activos = data.activos||[];
    activosCont.innerHTML = activos.length
      ? activos.map(r=>{
          const inicio = new Date(r.fecha_inicio);
          const fin2   = new Date(r.fecha_fin);
          const dias   = Math.ceil((fin2-inicio)/86400000);
          const pasados= Math.ceil((new Date()-inicio)/86400000);
          const pct    = Math.min(100,Math.round(pasados/dias*100));
          return `
            <div class="reto-social" style="border-color:#2ecc71;background:#f9fff9">
              <div class="rs-top">
                <span class="rs-ico">${r.icono}</span>
                <div class="rs-info">
                  <strong>${r.titulo}</strong>
                  <small>Termina: ${r.fecha_fin}</small>
                </div>
                <span class="rs-pts">${pct}%</span>
                <button class="btn-unirse ya">En curso ✓</button>
              </div>
              <div class="rs-prog">
                <div style="display:flex;justify-content:space-between;font-size:0.7rem;color:#888;margin-bottom:3px">
                  <span>Progreso</span><span>${pct}%</span>
                </div>
                <div class="rs-prog-bar">
                  <div class="rs-prog-fill" style="width:${pct}%"></div>
                </div>
              </div>
            </div>`;
        }).join('')
      : '<p style="color:#aaa;font-size:.85rem">No tienes retos activos. ¡Únete a uno!</p>';

  } catch(e){ console.error(e); }
}

async function unirseReto(id, btn) {
  const res  = await fetch('/MiSaludPlus/api/comunidad/unirse_reto.php',{
    method:'POST',
    headers:{'Content-Type':'application/json','Authorization':'Bearer '+token},
    body: JSON.stringify({reto_id: id})
  });
  const data = await res.json();
  if (data.mensaje) {
    notif('⚔️ '+data.mensaje);
    btn.textContent = 'En curso ✓';
    btn.className   = 'btn-unirse ya';
    cargarRetos();
  } else notif('❌ '+(data.error||'Error'));
}

async function crearReto() {
  const msg   = document.getElementById('msg-reto');
  const datos = {
    titulo:            document.getElementById('r-titulo').value.trim(),
    descripcion:       document.getElementById('r-desc').value.trim(),
    tipo:              document.getElementById('r-tipo').value,
    meta:              document.getElementById('r-meta').value,
    fecha_inicio:      document.getElementById('r-inicio').value,
    fecha_fin:         document.getElementById('r-fin').value,
    puntos_recompensa: document.getElementById('r-puntos').value,
    icono:             document.getElementById('r-icono').value,
  };
  if (!datos.titulo) {
    msg.className='msg err'; msg.textContent='❌ Escribe el nombre del reto'; return;
  }
  const res  = await fetch('/MiSaludPlus/api/comunidad/crear_reto.php',{
    method:'POST',
    headers:{'Content-Type':'application/json','Authorization':'Bearer '+token},
    body: JSON.stringify(datos)
  });
  const data = await res.json();
  if (data.mensaje) {
    msg.className='msg ok'; msg.textContent='✅ '+data.mensaje;
    document.getElementById('r-titulo').value='';
    document.getElementById('r-desc').value='';
    cargarRetos();
  } else {
    msg.className='msg err'; msg.textContent='❌ '+(data.error||'Error');
  }
}

// ─── FEED ─────────────────────────────────────────────
async function cargarFeed() {
  try {
    const res  = await fetch('/MiSaludPlus/api/comunidad/feed.php',{
      headers:{'Authorization':'Bearer '+token}
    });
    const data = await res.json();
    const cont = document.getElementById('feed-lista');
    const pubs = data.publicaciones||[];
    const ini  = (n) => n.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2);

    cont.innerHTML = pubs.length
      ? pubs.map(p=>`
          <div class="pub-item">
            <div class="pub-top">
              <div class="pub-avatar">${ini(p.nombre)}</div>
              <div class="pub-meta">
                <strong>${p.nombre}</strong>
                <small>${new Date(p.fecha).toLocaleDateString('es-CO',{day:'numeric',month:'short',hour:'2-digit',minute:'2-digit'})}</small>
              </div>
            </div>
            <div class="pub-contenido">
              ${p.icono} ${p.contenido}
            </div>
            <div class="pub-acciones">
              <button class="btn-like" id="like-${p.id}"
                      onclick="darLike(${p.id})">
                ❤️ ${p.likes}
              </button>
            </div>
          </div>`).join('')
      : '<p style="color:#aaa;font-size:.85rem">Sin publicaciones aún. ¡Comparte tu primer logro!</p>';
  } catch(e){ console.error(e); }
}

async function publicar() {
  const msg     = document.getElementById('msg-pub');
  const tipo    = document.getElementById('pub-tipo').value;
  const contenido= document.getElementById('pub-contenido').value.trim();
  const iconos  = {logro:'🏅',habito:'❤️',racha:'🔥',reto:'⚔️',personalizado:'✨'};

  if (!contenido) {
    msg.className='msg err'; msg.textContent='❌ Escribe un mensaje'; return;
  }
  const res  = await fetch('/MiSaludPlus/api/comunidad/publicar.php',{
    method:'POST',
    headers:{'Content-Type':'application/json','Authorization':'Bearer '+token},
    body: JSON.stringify({tipo, contenido, icono: iconos[tipo]||'🌟'})
  });
  const data = await res.json();
  if (data.mensaje) {
    msg.className='msg ok'; msg.textContent='✅ Publicado exitosamente';
    document.getElementById('pub-contenido').value='';
    cargarFeed();
  } else {
    msg.className='msg err'; msg.textContent='❌ '+(data.error||'Error');
  }
}

async function darLike(id) {
  await fetch('/MiSaludPlus/api/comunidad/like.php',{
    method:'POST',
    headers:{'Content-Type':'application/json','Authorization':'Bearer '+token},
    body: JSON.stringify({publicacion_id: id})
  });
  cargarFeed();
}

// ─── AMIGOS ───────────────────────────────────────────
async function cargarAmigos() {
  try {
    const res  = await fetch('/MiSaludPlus/api/comunidad/amigos.php',{
      headers:{'Authorization':'Bearer '+token}
    });
    const data = await res.json();
    const ini  = (n) => n.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2);

    // Mis amigos
    const amigosCont = document.getElementById('mis-amigos');
    const amigos = data.amigos||[];
    amigosCont.innerHTML = amigos.length
      ? amigos.map(a=>`
          <div class="amigo-item">
            <div class="am-avatar">${ini(a.nombre)}</div>
            <div class="am-info">
              <strong>${a.nombre}</strong>
              <small>${a.puntos||0} puntos · Racha: ${a.racha||0} días</small>
            </div>
            <span class="am-pts">${a.puntos||0} pts</span>
          </div>`).join('')
      : '<p style="color:#aaa;font-size:.82rem">Aún no tienes amigos. ¡Busca usuarios para conectar!</p>';

    // Solicitudes
    const solCont = document.getElementById('solicitudes');
    const sols = data.solicitudes||[];
    solCont.innerHTML = sols.length
      ? sols.map(s=>`
          <div class="amigo-item">
            <div class="am-avatar">${ini(s.nombre)}</div>
            <div class="am-info">
              <strong>${s.nombre}</strong>
              <small>Quiere ser tu amigo</small>
            </div>
            <button class="btn-sm btn-add"
                    onclick="responderSolicitud(${s.id},'aceptado')">
              ✓ Aceptar
            </button>
            &nbsp;
            <button class="btn-sm" style="background:#fee;color:#c0392b"
                    onclick="responderSolicitud(${s.id},'rechazado')">
              ✕
            </button>
          </div>`).join('')
      : '<p style="color:#aaa;font-size:.82rem">Sin solicitudes pendientes.</p>';

  } catch(e){ console.error(e); }
}

async function buscarUsuarios() {
  const q    = document.getElementById('buscar-input').value.trim();
  if (!q) return;
  const res  = await fetch('/MiSaludPlus/api/comunidad/buscar_usuario.php?q='+encodeURIComponent(q),{
    headers:{'Authorization':'Bearer '+token}
  });
  const data = await res.json();
  const cont = document.getElementById('resultados-busqueda');
  const ini  = (n) => n.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2);
  const usuarios = data.usuarios||[];

  cont.innerHTML = usuarios.length
    ? usuarios.map(u=>`
        <div class="amigo-item">
          <div class="am-avatar">${ini(u.nombre)}</div>
          <div class="am-info">
            <strong>${u.nombre}</strong>
            <small>${u.puntos||0} puntos</small>
          </div>
          <button class="btn-sm btn-add" onclick="enviarSolicitud(${u.id},this)">
            + Agregar
          </button>
        </div>`).join('')
    : '<p style="color:#aaa;font-size:.82rem">No se encontraron usuarios.</p>';
}

async function enviarSolicitud(amigoId, btn) {
  const res  = await fetch('/MiSaludPlus/api/comunidad/solicitud_amistad.php',{
    method:'POST',
    headers:{'Content-Type':'application/json','Authorization':'Bearer '+token},
    body: JSON.stringify({amigo_id: amigoId, accion:'enviar'})
  });
  const data = await res.json();
  if (data.mensaje) {
    btn.textContent = '✓ Enviado';
    btn.className   = 'btn-sm btn-pend';
    notif('👫 Solicitud enviada');
  }
}

async function responderSolicitud(solicitudId, accion) {
  await fetch('/MiSaludPlus/api/comunidad/solicitud_amistad.php',{
    method:'POST',
    headers:{'Content-Type':'application/json','Authorization':'Bearer '+token},
    body: JSON.stringify({solicitud_id: solicitudId, accion})
  });
  notif(accion==='aceptado'?'👫 ¡Ahora son amigos!':'Solicitud rechazada');
  cargarAmigos();
}

// ─── Init ─────────────────────────────────────────────
cargarRanking('semana');
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>