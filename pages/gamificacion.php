<?php include __DIR__ . '/../includes/header.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
*{box-sizing:border-box}
body{background:#eef2f7;font-family:'Segoe UI',sans-serif}
nav{display:none}
.gam-wrap{max-width:1100px;margin:0 auto;padding:28px 20px}
.top-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px}
.top-bar h1{font-size:1.7rem;font-weight:700;color:#1a1a2e}
.back-btn{display:flex;align-items:center;gap:6px;background:#fff;border:none;border-radius:12px;padding:8px 16px;cursor:pointer;font-size:0.85rem;color:#555;text-decoration:none}

/* Nivel */
.nivel-card{background:#1a1a2e;border-radius:24px;padding:28px;color:#fff;margin-bottom:20px;display:flex;gap:28px;align-items:center}
.nivel-icon{font-size:3.5rem;flex-shrink:0}
.nivel-info{flex:1}
.nivel-info h2{font-size:1.3rem;margin-bottom:4px}
.nivel-info p{color:#aaa;font-size:0.85rem;margin-bottom:14px}
.nivel-bar-wrap{background:rgba(255,255,255,.15);border-radius:20px;height:10px;overflow:hidden}
.nivel-bar-fill{height:100%;background:#5bc4a0;border-radius:20px;transition:width 1.2s ease}
.nivel-pts{display:flex;justify-content:space-between;font-size:0.78rem;color:#aaa;margin-top:6px}
.nivel-next{background:rgba(255,255,255,.08);border-radius:14px;padding:12px 20px;text-align:center;flex-shrink:0}
.nivel-next p{color:#aaa;font-size:0.75rem}
.nivel-next span{font-size:1.4rem;font-weight:700;color:#5bc4a0}

/* Grid */
.grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px}
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px}
.card{background:#fff;border-radius:20px;padding:20px}
.card h3{font-size:1rem;font-weight:600;color:#1a1a2e;margin-bottom:14px;display:flex;align-items:center;gap:8px}

/* Stat cards */
.stat-mini{text-align:center;padding:18px}
.stat-mini .num{font-size:2rem;font-weight:700;color:#1a1a2e}
.stat-mini .lbl{font-size:0.78rem;color:#888;margin-top:4px}

/* Insignias */
.insignias-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px}
.insignia-item{text-align:center;padding:14px 8px;border-radius:14px;border:1.5px solid #f0f0f0;transition:.2s;position:relative}
.insignia-item.obtenida{border-color:#5bc4a0;background:#f0faf6}
.insignia-item.bloqueada{opacity:.4;filter:grayscale(1)}
.insignia-item .ins-icon{font-size:1.8rem;margin-bottom:6px}
.insignia-item .ins-name{font-size:0.72rem;font-weight:600;color:#1a1a2e}
.insignia-item .ins-desc{font-size:0.65rem;color:#888;margin-top:2px}
.insignia-item .ins-check{position:absolute;top:6px;right:6px;background:#5bc4a0;color:#fff;border-radius:50%;width:16px;height:16px;font-size:10px;display:flex;align-items:center;justify-content:center}

/* Retos */
.reto-item{border:1.5px solid #f0f0f0;border-radius:14px;padding:14px;margin-bottom:10px;display:flex;align-items:center;gap:12px}
.reto-item.activo{border-color:#5bc4a0;background:#f0faf6}
.reto-icon{font-size:1.6rem;flex-shrink:0}
.reto-info{flex:1}
.reto-info strong{font-size:0.9rem;color:#1a1a2e;display:block}
.reto-info span{font-size:0.78rem;color:#888}
.reto-prog{height:4px;background:#f0f0f0;border-radius:2px;margin-top:6px;overflow:hidden}
.reto-prog-fill{height:100%;background:#5bc4a0;border-radius:2px}
.reto-btn{background:#1a1a2e;color:#fff;border:none;border-radius:10px;padding:8px 14px;font-size:0.8rem;cursor:pointer;white-space:nowrap}
.reto-btn:hover{background:#2ecc71}
.reto-pts{background:#d4f0e8;color:#0f6e56;border-radius:8px;padding:3px 8px;font-size:0.75rem;font-weight:600;margin-left:auto}

/* Ranking */
.ranking-item{display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:.5px solid #f0f0f0}
.ranking-item:last-child{border-bottom:none}
.rank-pos{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.8rem;font-weight:700;flex-shrink:0}
.rank-pos.gold{background:#fde68a;color:#92400e}
.rank-pos.silver{background:#e5e7eb;color:#374151}
.rank-pos.bronze{background:#fed7aa;color:#92400e}
.rank-pos.other{background:#f0f0f0;color:#888}
.rank-name{flex:1;font-size:0.9rem;font-weight:500;color:#1a1a2e}
.rank-pts{font-size:0.85rem;font-weight:600;color:#2ecc71}

/* Historial */
.hist-item{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:.5px solid #f5f5f5}
.hist-item:last-child{border-bottom:none}
.hist-motivo{font-size:0.85rem;color:#555}
.hist-pts{font-size:0.9rem;font-weight:600;color:#2ecc71}
.hist-fecha{font-size:0.72rem;color:#aaa}

/* Notificación */
.notif{position:fixed;top:20px;right:20px;background:#1a1a2e;color:#fff;border-radius:16px;padding:14px 20px;font-size:0.9rem;box-shadow:0 8px 32px rgba(0,0,0,.2);transform:translateY(-80px);opacity:0;transition:.4s;z-index:999;max-width:300px}
.notif.show{transform:translateY(0);opacity:1}
</style>

<div class="notif" id="notif"></div>

<div class="gam-wrap">
  <div class="top-bar">
    <h1>🎮 Gamificación</h1>
    <a href="/MiSaludPlus/pages/dashboard.php" class="back-btn">← Dashboard</a>
  </div>

  <!-- Nivel -->
  <div class="nivel-card">
    <div class="nivel-icon" id="nivel-icon">🌱</div>
    <div class="nivel-info">
      <h2 id="nivel-nombre">Cargando nivel...</h2>
      <p id="nivel-desc">Sigue registrando hábitos para subir de nivel</p>
      <div class="nivel-bar-wrap">
        <div class="nivel-bar-fill" id="nivel-bar" style="width:0%"></div>
      </div>
      <div class="nivel-pts">
        <span id="pts-actuales">0 pts</span>
        <span id="pts-siguiente">— pts para el siguiente nivel</span>
      </div>
    </div>
    <div class="nivel-next">
      <p>Puntos totales</p>
      <span id="pts-total">0</span>
    </div>
  </div>

  <!-- Stats rápidas -->
  <div class="grid-3">
    <div class="card stat-mini">
      <div class="num" id="stat-insignias">0</div>
      <div class="lbl">🏅 Insignias obtenidas</div>
    </div>
    <div class="card stat-mini">
      <div class="num" id="stat-retos">0</div>
      <div class="lbl">⚔️ Retos activos</div>
    </div>
    <div class="card stat-mini">
      <div class="num" id="stat-ranking">#—</div>
      <div class="lbl">🏆 Tu posición en ranking</div>
    </div>
  </div>

  <div class="grid-2">

    <!-- Insignias -->
    <div class="card" style="grid-column:span 2">
      <h3>🏅 Insignias</h3>
      <div class="insignias-grid" id="insignias-grid">
        <p style="color:#aaa;font-size:.85rem">Cargando...</p>
      </div>
    </div>

    <!-- Retos disponibles -->
    <div class="card">
      <h3>⚔️ Retos disponibles</h3>
      <div id="retos-disponibles">
        <p style="color:#aaa;font-size:.85rem">Cargando...</p>
      </div>
    </div>

    <!-- Retos activos -->
    <div class="card">
      <h3>🔥 Mis retos activos</h3>
      <div id="retos-activos">
        <p style="color:#aaa;font-size:.85rem">Cargando...</p>
      </div>
    </div>

    <!-- Ranking -->
    <div class="card">
      <h3>🏆 Ranking global</h3>
      <div id="ranking-list">
        <p style="color:#aaa;font-size:.85rem">Cargando...</p>
      </div>
    </div>

    <!-- Historial de puntos -->
    <div class="card">
      <h3>📊 Historial de puntos</h3>
      <div id="historial-list">
        <p style="color:#aaa;font-size:.85rem">Cargando...</p>
      </div>
    </div>

  </div>
</div>

<script>
const token = localStorage.getItem('token');
if (!token) window.location.href = '/MiSaludPlus/pages/login.php';

function mostrarNotif(msg) {
  const n = document.getElementById('notif');
  n.textContent = msg;
  n.classList.add('show');
  setTimeout(() => n.classList.remove('show'), 3500);
}

async function cargar() {
  const res  = await fetch('/MiSaludPlus/api/gamificacion/resumen.php', {
    headers: { 'Authorization': 'Bearer ' + token }
  });
  const data = await res.json();
  if (data.error) { window.location.href = '/MiSaludPlus/pages/login.php'; return; }

  // Nivel
  const nv  = data.nivelActual;
  const sig = data.nivelSiguiente;
  document.getElementById('nivel-icon').textContent    = nv?.icono    || '🌱';
  document.getElementById('nivel-nombre').textContent  = `Nivel ${nv?.numero || 1} — ${nv?.nombre || 'Principiante'}`;
  document.getElementById('pts-total').textContent     = data.puntosTotal;
  document.getElementById('pts-actuales').textContent  = `${data.puntosTotal} pts`;

  if (sig) {
    const rango  = sig.puntos_minimos - (nv?.puntos_minimos || 0);
    const avance = data.puntosTotal   - (nv?.puntos_minimos || 0);
    const pct    = Math.min(100, Math.round(avance / rango * 100));
    document.getElementById('nivel-bar').style.width      = pct + '%';
    document.getElementById('pts-siguiente').textContent  = `${sig.puntos_minimos - data.puntosTotal} pts para "${sig.nombre}"`;
  } else {
    document.getElementById('nivel-bar').style.width     = '100%';
    document.getElementById('pts-siguiente').textContent = '¡Nivel máximo alcanzado!';
  }

  // Stats
  document.getElementById('stat-insignias').textContent = data.insigniasObtenidas.length;
  document.getElementById('stat-retos').textContent     = data.retosActivos.length;

  // Posición ranking
  const usuario = JSON.parse(localStorage.getItem('usuario') || '{}');
  const posRank = data.ranking.findIndex(r => r.nombre === usuario.nombre) + 1;
  document.getElementById('stat-ranking').textContent = posRank > 0 ? `#${posRank}` : '#—';

  // Insignias grid
  const obtenidas = data.insigniasObtenidas.map(i => i.codigo);
  document.getElementById('insignias-grid').innerHTML = data.todasInsignias.map(ins => `
    <div class="insignia-item ${obtenidas.includes(ins.codigo) ? 'obtenida' : 'bloqueada'}">
      ${obtenidas.includes(ins.codigo) ? '<div class="ins-check">✓</div>' : ''}
      <div class="ins-icon">${ins.icono}</div>
      <div class="ins-name">${ins.nombre}</div>
      <div class="ins-desc">${ins.descripcion}</div>
    </div>`).join('');

  // Retos disponibles
  const rdiv = document.getElementById('retos-disponibles');
  if (!data.retosDisponibles.length) {
    rdiv.innerHTML = '<p style="color:#aaa;font-size:.85rem">¡Ya estás en todos los retos disponibles! 🎉</p>';
  } else {
    rdiv.innerHTML = data.retosDisponibles.map(r => `
      <div class="reto-item">
        <div class="reto-icon">${r.icono}</div>
        <div class="reto-info">
          <strong>${r.titulo}</strong>
          <span>${r.descripcion}</span>
        </div>
        <span class="reto-pts">+${r.puntos_recompensa} pts</span>
        <button class="reto-btn" onclick="unirseReto(${r.id})">Unirse</button>
      </div>`).join('');
  }

  // Retos activos
  const adiv = document.getElementById('retos-activos');
  if (!data.retosActivos.length) {
    adiv.innerHTML = '<p style="color:#aaa;font-size:.85rem">No tienes retos activos. ¡Únete a uno!</p>';
  } else {
    adiv.innerHTML = data.retosActivos.map(r => {
      const inicio   = new Date(r.fecha_inicio);
      const fin      = new Date(r.fecha_fin);
      const diasTot  = Math.ceil((fin - inicio) / 86400000);
      const diasPas  = Math.ceil((new Date() - inicio) / 86400000);
      const pct      = Math.min(100, Math.round(diasPas / diasTot * 100));
      return `
      <div class="reto-item activo">
        <div class="reto-icon">${r.icono}</div>
        <div class="reto-info">
          <strong>${r.titulo}</strong>
          <span>Termina: ${r.fecha_fin} · +${r.puntos_recompensa} pts</span>
          <div class="reto-prog"><div class="reto-prog-fill" style="width:${pct}%"></div></div>
        </div>
        <span class="reto-pts">${pct}%</span>
      </div>`;
    }).join('');
  }

  // Ranking
  const posClases = ['gold','silver','bronze','other','other'];
  const posEmojis = ['🥇','🥈','🥉','4','5'];
  document.getElementById('ranking-list').innerHTML = data.ranking.map((r, i) => `
    <div class="ranking-item">
      <div class="rank-pos ${posClases[i] || 'other'}">${posEmojis[i] || i+1}</div>
      <div class="rank-name">${r.nombre}</div>
      <div class="rank-pts">${r.puntos} pts</div>
    </div>`).join('');

  // Historial
  document.getElementById('historial-list').innerHTML = data.historial.length
    ? data.historial.map(h => `
      <div class="hist-item">
        <div>
          <div class="hist-motivo">${h.motivo}</div>
          <div class="hist-fecha">${h.fecha}</div>
        </div>
        <div class="hist-pts">+${h.cantidad} pts</div>
      </div>`).join('')
    : '<p style="color:#aaa;font-size:.85rem">Aún no tienes puntos. ¡Registra hábitos!</p>';
}

async function unirseReto(retoId) {
  const res  = await fetch('/MiSaludPlus/api/gamificacion/unirse_reto.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
    body: JSON.stringify({ reto_id: retoId })
  });
  const data = await res.json();
  if (data.mensaje) { mostrarNotif('⚔️ ' + data.mensaje); cargar(); }
  else mostrarNotif('❌ ' + data.error);
}

cargar();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>