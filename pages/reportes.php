<?php include __DIR__ . '/../includes/header.php'; ?>
<style>
*{box-sizing:border-box}
body{background:#eef2f7;font-family:'Segoe UI',sans-serif}
nav{display:none}
.wrap{max-width:800px;margin:0 auto;padding:28px 20px}
.top-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px}
.top-bar h1{font-size:1.7rem;font-weight:700;color:#1a1a2e}
.back-btn{background:#fff;border:none;border-radius:12px;padding:8px 16px;font-size:0.85rem;color:#555;text-decoration:none;display:flex;align-items:center;gap:6px}

/* Hero */
.rep-hero{background:linear-gradient(135deg,#1a1a2e,#0f3460);border-radius:22px;padding:28px;color:#fff;margin-bottom:20px;display:flex;align-items:center;gap:20px}
.rh-ico{font-size:3.5rem;flex-shrink:0}
.rh-info h2{font-size:1.2rem;margin-bottom:6px}
.rh-info p{color:#aaa;font-size:0.83rem;line-height:1.5}

/* Opciones de período */
.periodo-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px}
.per-card{background:#fff;border-radius:16px;padding:16px;text-align:center;cursor:pointer;border:2px solid transparent;transition:.2s}
.per-card:hover{border-color:#2ecc71;transform:translateY(-2px)}
.per-card.activo{border-color:#2ecc71;background:#f0faf6}
.per-card .pc-num{font-size:1.8rem;font-weight:800;color:#1a1a2e;display:block;margin-bottom:4px}
.per-card .pc-lbl{font-size:0.75rem;color:#888}
.per-card.activo .pc-num{color:#2ecc71}

/* Tipos de reporte */
.tipos-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px}
.tipo-card{background:#fff;border-radius:16px;padding:18px;cursor:pointer;border:2px solid transparent;transition:.2s;display:flex;align-items:center;gap:12px}
.tipo-card:hover{border-color:#2ecc71;transform:translateY(-2px)}
.tipo-card.activo{border-color:#2ecc71;background:#f0faf6}
.tc-ico{font-size:1.8rem;flex-shrink:0}
.tc-info strong{font-size:0.88rem;color:#1a1a2e;display:block;margin-bottom:3px}
.tc-info small{font-size:0.73rem;color:#888}

/* Vista previa */
.preview-card{background:#fff;border-radius:20px;padding:22px;margin-bottom:20px}
.preview-card h3{font-size:0.95rem;font-weight:600;color:#1a1a2e;margin-bottom:14px;display:flex;align-items:center;gap:8px}
.preview-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:14px}
.prev-stat{background:#f8f8f8;border-radius:12px;padding:12px;text-align:center}
.prev-stat span{font-size:1.4rem;font-weight:700;color:#1a1a2e;display:block}
.prev-stat p{font-size:0.68rem;color:#888;margin-top:3px}
.prev-cats{display:flex;flex-direction:column;gap:6px}
.prev-cat{display:flex;align-items:center;gap:8px}
.prev-cat .pc-nombre{font-size:0.8rem;color:#555;width:80px;flex-shrink:0}
.prev-cat .pc-bar-wrap{flex:1;height:6px;background:#f0f0f0;border-radius:3px;overflow:hidden}
.prev-cat .pc-bar-fill{height:100%;border-radius:3px;transition:width 1s ease}
.prev-cat .pc-val{font-size:0.78rem;font-weight:600;color:#1a1a2e;min-width:30px;text-align:right}

/* Botón generar */
.btn-generar{background:#1a1a2e;color:#fff;border:none;border-radius:14px;padding:14px 28px;font-size:0.95rem;font-weight:700;cursor:pointer;width:100%;font-family:inherit;transition:.2s;display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:10px}
.btn-generar:hover{background:#2ecc71;transform:translateY(-1px)}
.btn-generar:disabled{background:#ccc;cursor:not-allowed;transform:none}
.btn-generar.loading{background:#f39c12}

/* Historial de reportes */
.hist-reps{background:#fff;border-radius:20px;padding:20px}
.hist-reps h3{font-size:0.95rem;font-weight:600;color:#1a1a2e;margin-bottom:12px}
.hr-item{display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:.5px solid #f5f5f5}
.hr-item:last-child{border-bottom:none}
.hr-ico{width:36px;height:36px;background:#f0faf6;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.hr-info{flex:1}
.hr-info strong{font-size:0.85rem;color:#1a1a2e;display:block}
.hr-info small{font-size:0.72rem;color:#aaa}
.hr-btn{background:#d4f0e8;color:#0f6e56;border:none;border-radius:8px;padding:5px 12px;font-size:0.75rem;cursor:pointer;font-family:inherit;transition:.2s}
.hr-btn:hover{background:#2ecc71;color:#fff}

@media(max-width:600px){
  .periodo-grid{grid-template-columns:repeat(2,1fr)}
  .tipos-grid{grid-template-columns:1fr}
  .preview-grid{grid-template-columns:1fr 1fr}
}
</style>

<div class="wrap">
  <div class="top-bar">
    <h1>📄 Reportes PDF</h1>
    <a href="/MiSaludPlus/pages/dashboard.php" class="back-btn">← Dashboard</a>
  </div>

  <!-- Hero -->
  <div class="rep-hero">
    <div class="rh-ico">📊</div>
    <div class="rh-info">
      <h2>Genera tu reporte de salud</h2>
      <p>Descarga un PDF completo con tus hábitos, estadísticas, gamificación, estado de ánimo y recomendaciones personalizadas para el período que elijas.</p>
    </div>
  </div>

  <!-- Período -->
  <div style="background:#fff;border-radius:20px;padding:18px;margin-bottom:16px">
    <h3 style="font-size:0.9rem;font-weight:600;color:#1a1a2e;margin-bottom:14px">
      📅 Selecciona el período
    </h3>
    <div class="periodo-grid">
      <div class="per-card" onclick="setPeriodo(7,this)">
        <span class="pc-num">7</span>
        <span class="pc-lbl">días</span>
      </div>
      <div class="per-card activo" onclick="setPeriodo(14,this)">
        <span class="pc-num">14</span>
        <span class="pc-lbl">días</span>
      </div>
      <div class="per-card" onclick="setPeriodo(30,this)">
        <span class="pc-num">30</span>
        <span class="pc-lbl">días</span>
      </div>
      <div class="per-card" onclick="setPeriodo(90,this)">
        <span class="pc-num">90</span>
        <span class="pc-lbl">días</span>
      </div>
    </div>
  </div>

  <!-- Vista previa de datos -->
  <div class="preview-card">
    <h3>👁️ Vista previa del reporte</h3>
    <div class="preview-grid">
      <div class="prev-stat">
        <span id="pv-habitos">—</span>
        <p>Total hábitos</p>
      </div>
      <div class="prev-stat">
        <span id="pv-racha">—</span>
        <p>Racha días</p>
      </div>
      <div class="prev-stat">
        <span id="pv-puntos">—</span>
        <p>Puntos</p>
      </div>
      <div class="prev-stat">
        <span id="pv-nivel">—</span>
        <p>Nivel</p>
      </div>
    </div>
    <div class="prev-cats" id="pv-cats">
      <p style="color:#aaa;font-size:.82rem">Cargando datos...</p>
    </div>
  </div>

  <!-- Botón generar -->
  <button class="btn-generar" id="btn-gen" onclick="generarPDF()">
    <span id="btn-ico">📥</span>
    <span id="btn-txt">Descargar Reporte PDF</span>
  </button>
  <p style="font-size:0.75rem;color:#aaa;text-align:center;margin-bottom:20px">
    El PDF incluye: datos del usuario, resumen estadístico, hábitos por categoría,
    gamificación, estado de ánimo y tabla completa de registros.
  </p>

  <!-- Historial de reportes generados -->
  <div class="hist-reps">
    <h3>🕐 Reportes generados</h3>
    <div id="hist-lista">
      <p style="color:#aaa;font-size:.85rem">
        Aún no has generado reportes. ¡Descarga el primero!
      </p>
    </div>
  </div>
</div>

<script>
const token = localStorage.getItem('token');
if (!token) window.location.href = '/MiSaludPlus/pages/login.php';

let periodoActual = 14;

// ─── Período ──────────────────────────────────────────
function setPeriodo(dias, btn) {
  periodoActual = dias;
  document.querySelectorAll('.per-card').forEach(b=>b.classList.remove('activo'));
  btn.classList.add('activo');
  cargarPreview();
}

// ─── Vista previa ─────────────────────────────────────
async function cargarPreview() {
  try {
    const [r1, r2] = await Promise.all([
      fetch('/MiSaludPlus/api/dashboard/resumen.php',{
        headers:{'Authorization':'Bearer '+token}
      }),
      fetch('/MiSaludPlus/api/gamificacion/resumen.php',{
        headers:{'Authorization':'Bearer '+token}
      })
    ]);
    const d1 = await r1.json();
    const d2 = await r2.json();

    document.getElementById('pv-habitos').textContent = d1.totalHabitos || 0;
    document.getElementById('pv-racha').textContent   = (d1.racha||0)+'🔥';
    document.getElementById('pv-puntos').textContent  = d2.puntosTotal || 0;
    document.getElementById('pv-nivel').textContent   =
      (d2.nivelActual?.icono||'🌱')+' '+(d2.nivelActual?.nombre||'Princ.');

    // Categorías con barras
    const cats = d1.porCategoria || [];
    const max  = Math.max(1, ...cats.map(c=>parseInt(c.total)||0));
    const colores = {
      'Hidratación':'#3498db',
      'Ejercicio':'#2ecc71',
      'Alimentación':'#e67e22',
      'Descanso':'#9b59b6'
    };
    document.getElementById('pv-cats').innerHTML = cats.map(c=>{
      const pct = Math.round((parseInt(c.total)||0)/max*100);
      return `<div class="prev-cat">
        <span class="pc-nombre">${c.nombre}</span>
        <div class="pc-bar-wrap">
          <div class="pc-bar-fill"
               style="width:${pct}%;background:${colores[c.nombre]||'#ccc'}">
          </div>
        </div>
        <span class="pc-val">${c.total}</span>
      </div>`;
    }).join('');

  } catch(e){ console.error(e); }
}

// ─── Generar PDF ──────────────────────────────────────
async function generarPDF() {
  const btn = document.getElementById('btn-gen');
  const ico = document.getElementById('btn-ico');
  const txt = document.getElementById('btn-txt');

  btn.disabled = true;
  btn.className = 'btn-generar loading';
  ico.textContent = '⏳';
  txt.textContent = 'Generando tu reporte...';

  try {
    // Abrir PDF en nueva pestaña (descarga automática)
    const url = `/MiSaludPlus/api/reportes/generar.php?token=${token}&periodo=${periodoActual}`;
    window.open(url, '_blank');

    // Guardar en historial local
    const hist = JSON.parse(localStorage.getItem('reportes_hist')||'[]');
    hist.unshift({
      fecha:   new Date().toLocaleDateString('es-CO',{day:'numeric',month:'short',year:'numeric'}),
      periodo: periodoActual,
      hora:    new Date().toLocaleTimeString('es-CO',{hour:'2-digit',minute:'2-digit'})
    });
    localStorage.setItem('reportes_hist', JSON.stringify(hist.slice(0,10)));
    renderHistorial();

    setTimeout(()=>{
      btn.disabled = false;
      btn.className = 'btn-generar';
      ico.textContent = '📥';
      txt.textContent = 'Descargar Reporte PDF';
    }, 3000);

  } catch(e) {
    console.error(e);
    btn.disabled = false;
    btn.className = 'btn-generar';
    ico.textContent = '📥';
    txt.textContent = 'Descargar Reporte PDF';
  }
}

// ─── Historial local ──────────────────────────────────
function renderHistorial() {
  const hist = JSON.parse(localStorage.getItem('reportes_hist')||'[]');
  const cont = document.getElementById('hist-lista');
  if (!hist.length) {
    cont.innerHTML = '<p style="color:#aaa;font-size:.85rem">Aún no has generado reportes.</p>';
    return;
  }
  cont.innerHTML = hist.map(h=>`
    <div class="hr-item">
      <div class="hr-ico">📄</div>
      <div class="hr-info">
        <strong>Reporte — Últimos ${h.periodo} días</strong>
        <small>${h.fecha} a las ${h.hora}</small>
      </div>
      <button class="hr-btn"
              onclick="regenerar(${h.periodo})">
        ↓ Descargar
      </button>
    </div>`).join('');
}

function regenerar(periodo) {
  periodoActual = periodo;
  generarPDF();
}

// ─── Init ──────────────────────────────────────────────
cargarPreview();
renderHistorial();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>