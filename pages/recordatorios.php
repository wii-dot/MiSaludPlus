<?php include __DIR__ . '/../includes/header.php'; ?>
<style>
*{box-sizing:border-box}
body{background:#eef2f7;font-family:'Segoe UI',sans-serif}
nav{display:none}
.wrap{max-width:900px;margin:0 auto;padding:28px 20px}
.top-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;flex-wrap:wrap;gap:12px}
.top-bar h1{font-size:1.7rem;font-weight:700;color:#1a1a2e}
.back-btn{background:#fff;border:none;border-radius:12px;padding:8px 16px;font-size:0.85rem;color:#555;text-decoration:none;display:flex;align-items:center;gap:6px}

/* Info banner */
.info-banner{background:#d4f0e8;border-radius:16px;padding:14px 18px;margin-bottom:20px;display:flex;align-items:flex-start;gap:10px}
.info-banner span{font-size:1.2rem;flex-shrink:0}
.info-banner p{font-size:0.82rem;color:#0f6e56;line-height:1.5}

/* Grid */
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}
.card{background:#fff;border-radius:20px;padding:20px}
.card h3{font-size:0.95rem;font-weight:600;color:#1a1a2e;margin-bottom:14px;display:flex;align-items:center;gap:8px}

/* Recordatorios rápidos */
.rec-rapido{display:flex;flex-direction:column;gap:10px}
.rec-item{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:14px;border:1.5px solid #f0f0f0;background:#fafafa;transition:.2s}
.rec-item:hover{border-color:#2ecc71;background:#f0faf6}
.rec-ico{width:40px;height:40px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
.rec-info{flex:1}
.rec-info strong{font-size:0.88rem;color:#1a1a2e;display:block;margin-bottom:3px}
.rec-info small{font-size:0.75rem;color:#888}
.rec-hora{display:flex;align-items:center;gap:8px}
.rec-hora input[type="time"]{border:1.5px solid #e0e0e0;border-radius:8px;padding:5px 8px;font-size:0.82rem;outline:none;font-family:inherit;color:#1a1a2e}
.rec-hora input[type="time"]:focus{border-color:#2ecc71}

/* Toggle */
.tog{position:relative;width:40px;height:22px;flex-shrink:0}
.tog input{opacity:0;width:0;height:0;position:absolute}
.tog-sl{position:absolute;inset:0;background:#ddd;border-radius:22px;cursor:pointer;transition:.3s}
.tog-sl::before{content:'';position:absolute;width:16px;height:16px;left:3px;top:3px;background:#fff;border-radius:50%;transition:.3s}
.tog input:checked ~ .tog-sl{background:#2ecc71}
.tog input:checked ~ .tog-sl::before{transform:translateX(18px)}

/* Formulario nuevo recordatorio */
.form-group{margin-bottom:14px}
.form-group label{font-size:0.82rem;font-weight:600;color:#555;display:block;margin-bottom:5px}
.form-group input,
.form-group select,
.form-group textarea{width:100%;border:1.5px solid #e5e7eb;border-radius:10px;padding:10px 14px;font-size:0.88rem;outline:none;transition:.2s;font-family:inherit;color:#1a1a2e;margin:0}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus{border-color:#2ecc71}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}

/* Días semana */
.dias-wrap{display:flex;gap:6px;flex-wrap:wrap}
.dia-check{display:none}
.dia-lbl{width:36px;height:36px;border-radius:50%;border:1.5px solid #e0e0e0;display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:600;cursor:pointer;color:#888;transition:.2s;user-select:none}
.dia-check:checked + .dia-lbl{background:#1a1a2e;color:#fff;border-color:#1a1a2e}
.dia-lbl:hover{border-color:#2ecc71;color:#2ecc71}

/* Botón */
.btn-save{background:#1a1a2e;color:#fff;border:none;border-radius:12px;padding:12px 24px;font-size:0.9rem;cursor:pointer;width:100%;margin-top:4px;transition:.2s;font-family:inherit}
.btn-save:hover{background:#2ecc71}

/* Lista de recordatorios guardados */
.rec-guardado{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:14px;border:1.5px solid #f0f0f0;margin-bottom:8px;transition:.2s}
.rec-guardado:last-child{margin-bottom:0}
.rg-ico{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.rg-info{flex:1}
.rg-info strong{font-size:0.85rem;color:#1a1a2e;display:block}
.rg-info small{font-size:0.72rem;color:#888}
.rg-hora{font-size:0.85rem;font-weight:600;color:#1a1a2e;margin-right:8px}
.btn-del{background:#fee;border:none;border-radius:8px;padding:5px 8px;cursor:pointer;color:#e74c3c;font-size:0.8rem;transition:.2s}
.btn-del:hover{background:#fcc}

/* Notificaciones push */
.push-card{background:#1a1a2e;border-radius:20px;padding:20px;color:#fff;margin-bottom:16px}
.push-card h3{font-size:0.95rem;font-weight:500;color:#aaa;margin-bottom:14px}
.push-estado{display:flex;align-items:center;gap:12px;margin-bottom:14px}
.push-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0}
.push-dot.activo{background:#2ecc71}
.push-dot.inactivo{background:#e74c3c}
.push-txt strong{font-size:0.9rem;color:#fff;display:block}
.push-txt small{font-size:0.75rem;color:#aaa}
.btn-push{background:#2ecc71;color:#fff;border:none;border-radius:12px;padding:10px 20px;font-size:0.85rem;cursor:pointer;font-family:inherit;transition:.2s;width:100%}
.btn-push:hover{background:#27ae60}
.btn-push:disabled{background:#555;cursor:not-allowed}
.btn-push.desactivar{background:#e74c3c}
.btn-push.desactivar:hover{background:#c0392b}

/* Previsualización */
.preview-notif{background:#f8f8f8;border-radius:14px;padding:14px;margin-top:12px;display:none}
.preview-notif.show{display:block}
.pn-header{display:flex;align-items:center;gap:8px;margin-bottom:6px}
.pn-header span{font-size:1rem}
.pn-header strong{font-size:0.82rem;color:#1a1a2e}
.pn-header small{font-size:0.72rem;color:#888;margin-left:auto}
.pn-body{font-size:0.8rem;color:#555}

/* Msg */
.msg{padding:10px 14px;border-radius:10px;margin-bottom:12px;font-size:0.88rem;display:none}
.msg.ok{background:#d4edda;color:#155724;display:block}
.msg.err{background:#f8d7da;color:#721c24;display:block}

@media(max-width:700px){
  .grid-2{grid-template-columns:1fr}
  .form-row{grid-template-columns:1fr}
}
</style>

<div class="wrap">
  <div class="top-bar">
    <h1>🔔 Recordatorios</h1>
    <a href="/MiSaludPlus/pages/dashboard.php" class="back-btn">← Dashboard</a>
  </div>

  <!-- Info banner -->
  <div class="info-banner">
    <span>💡</span>
    <p>Los recordatorios te ayudan a mantener tus hábitos saludables. Actívalos para recibir alertas en el navegador cuando sea hora de tomar agua, ejercitarte o dormir.</p>
  </div>

  <!-- Notificaciones push -->
  <div class="push-card">
    <h3>🔔 Notificaciones del navegador</h3>
    <div class="push-estado">
      <div class="push-dot inactivo" id="push-dot"></div>
      <div class="push-txt">
        <strong id="push-estado-txt">Notificaciones desactivadas</strong>
        <small id="push-estado-sub">Actívalas para recibir recordatorios aunque no estés en la página</small>
      </div>
    </div>
    <button class="btn-push" id="btn-push" onclick="solicitarPermiso()">
      Activar notificaciones
    </button>
  </div>

  <div class="grid-2">

    <!-- Recordatorios rápidos -->
    <div class="card">
      <h3>⚡ Recordatorios rápidos</h3>
      <div class="rec-rapido">

        <div class="rec-item">
          <div class="rec-ico" style="background:#daeeff">💧</div>
          <div class="rec-info">
            <strong>Hora de tomar agua</strong>
            <small>Recordatorio de hidratación</small>
          </div>
          <div class="rec-hora">
            <input type="time" id="hora-agua" value="08:00">
            <label class="tog">
              <input type="checkbox" id="tog-agua" checked onchange="guardarRapido('agua')">
              <span class="tog-sl"></span>
            </label>
          </div>
        </div>

        <div class="rec-item">
          <div class="rec-ico" style="background:#d4f0e8">🏃</div>
          <div class="rec-info">
            <strong>No olvides entrenar</strong>
            <small>Recordatorio de ejercicio</small>
          </div>
          <div class="rec-hora">
            <input type="time" id="hora-ej" value="18:00">
            <label class="tog">
              <input type="checkbox" id="tog-ej" checked onchange="guardarRapido('ejercicio')">
              <span class="tog-sl"></span>
            </label>
          </div>
        </div>

        <div class="rec-item">
          <div class="rec-ico" style="background:#ede8ff">😴</div>
          <div class="rec-info">
            <strong>Hora de dormir</strong>
            <small>Recordatorio de descanso</small>
          </div>
          <div class="rec-hora">
            <input type="time" id="hora-sue" value="22:00">
            <label class="tog">
              <input type="checkbox" id="tog-sue" onchange="guardarRapido('sueno')">
              <span class="tog-sl"></span>
            </label>
          </div>
        </div>

        <div class="rec-item">
          <div class="rec-ico" style="background:#fdebd0">🍎</div>
          <div class="rec-info">
            <strong>Hora de comer</strong>
            <small>Recordatorio de alimentación</small>
          </div>
          <div class="rec-hora">
            <input type="time" id="hora-com" value="12:00">
            <label class="tog">
              <input type="checkbox" id="tog-com" onchange="guardarRapido('alimentacion')">
              <span class="tog-sl"></span>
            </label>
          </div>
        </div>

      </div>

      <div style="margin-top:14px">
        <button class="btn-save" onclick="guardarRapidos()">
          💾 Guardar horarios
        </button>
        <div class="msg" id="msg-rapidos"></div>
      </div>

      <!-- Previsualización -->
      <div class="preview-notif" id="preview">
        <div class="pn-header">
          <span>🔔</span>
          <strong>MiSaludPlus+</strong>
          <small>Ahora</small>
        </div>
        <div class="pn-body" id="preview-txt">Hora de tomar agua 💧</div>
      </div>
    </div>

    <!-- Nuevo recordatorio personalizado -->
    <div class="card">
      <h3>✏️ Recordatorio personalizado</h3>
      <div class="msg" id="msg-custom"></div>

      <div class="form-group">
        <label>Mensaje del recordatorio</label>
        <input type="text" id="c-mensaje"
               placeholder="Ej: Toma tus vitaminas">
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Tipo</label>
          <select id="c-tipo">
            <option value="personalizado">⭐ Personalizado</option>
            <option value="agua">💧 Hidratación</option>
            <option value="ejercicio">🏃 Ejercicio</option>
            <option value="sueno">😴 Descanso</option>
            <option value="alimentacion">🍎 Alimentación</option>
          </select>
        </div>
        <div class="form-group">
          <label>Hora</label>
          <input type="time" id="c-hora" value="09:00">
        </div>
      </div>

      <div class="form-group">
        <label>Días de la semana</label>
        <div class="dias-wrap">
          <input type="checkbox" class="dia-check" id="d1" value="1" checked>
          <label class="dia-lbl" for="d1">Lu</label>
          <input type="checkbox" class="dia-check" id="d2" value="2" checked>
          <label class="dia-lbl" for="d2">Ma</label>
          <input type="checkbox" class="dia-check" id="d3" value="3" checked>
          <label class="dia-lbl" for="d3">Mi</label>
          <input type="checkbox" class="dia-check" id="d4" value="4" checked>
          <label class="dia-lbl" for="d4">Ju</label>
          <input type="checkbox" class="dia-check" id="d5" value="5" checked>
          <label class="dia-lbl" for="d5">Vi</label>
          <input type="checkbox" class="dia-check" id="d6" value="6">
          <label class="dia-lbl" for="d6">Sá</label>
          <input type="checkbox" class="dia-check" id="d7" value="7">
          <label class="dia-lbl" for="d7">Do</label>
        </div>
      </div>

      <button class="btn-save" onclick="guardarCustom()">
        + Agregar recordatorio
      </button>
    </div>

  </div>

  <!-- Lista de recordatorios guardados -->
  <div class="card">
    <h3>📋 Mis recordatorios</h3>
    <div id="lista-recordatorios">
      <p style="color:#aaa;font-size:.85rem">Cargando...</p>
    </div>
  </div>

</div>

<script>
const token = localStorage.getItem('token');
if (!token) window.location.href = '/MiSaludPlus/pages/login.php';

const ICOMAP = {
  agua:'💧',ejercicio:'🏃',
  sueno:'😴',alimentacion:'🍎',
  personalizado:'⭐'
};
const BGMAP = {
  agua:'#daeeff',ejercicio:'#d4f0e8',
  sueno:'#ede8ff',alimentacion:'#fdebd0',
  personalizado:'#f0f0f0'
};
const DIAS_NOM = ['','Lu','Ma','Mi','Ju','Vi','Sá','Do'];

// ─── PUSH NOTIFICATIONS ──────────────────────────────
async function solicitarPermiso() {
  if (!('Notification' in window)) {
    alert('Tu navegador no soporta notificaciones push.');
    return;
  }
  const perm = await Notification.requestPermission();
  actualizarEstadoPush(perm);
  if (perm === 'granted') {
    mostrarNotifTest();
    iniciarRecordatorios();
  }
}

function actualizarEstadoPush(perm) {
  const dot  = document.getElementById('push-dot');
  const txt  = document.getElementById('push-estado-txt');
  const sub  = document.getElementById('push-estado-sub');
  const btn  = document.getElementById('btn-push');
  if (perm === 'granted') {
    dot.className  = 'push-dot activo';
    txt.textContent= '✅ Notificaciones activadas';
    sub.textContent= 'Recibirás alertas aunque no estés en la página';
    btn.textContent= 'Desactivar notificaciones';
    btn.className  = 'btn-push desactivar';
    btn.onclick    = desactivarNotifs;
  } else if (perm === 'denied') {
    dot.className  = 'push-dot inactivo';
    txt.textContent= '❌ Notificaciones bloqueadas';
    sub.textContent= 'Ve a la configuración del navegador para permitirlas';
    btn.textContent= 'Ver cómo activarlas';
    btn.disabled   = true;
  } else {
    dot.className  = 'push-dot inactivo';
    txt.textContent= 'Notificaciones desactivadas';
    sub.textContent= 'Actívalas para recibir recordatorios';
    btn.textContent= 'Activar notificaciones';
  }
}

function desactivarNotifs() {
  localStorage.removeItem('recordatorios_activos');
  actualizarEstadoPush('default');
}

function mostrarNotifTest() {
  new Notification('MiSaludPlus+ 💚', {
    body: '¡Notificaciones activadas! Ahora recibirás recordatorios de tus hábitos.',
    icon: '/MiSaludPlus/assets/img/icon.png'
  });
}

function enviarNotif(titulo, cuerpo) {
  if (Notification.permission === 'granted') {
    new Notification(titulo, {
      body: cuerpo,
      icon: '/MiSaludPlus/assets/img/icon.png',
      badge: '/MiSaludPlus/assets/img/icon.png'
    });
  }
}

// ─── RECORDATORIOS AUTOMÁTICOS ───────────────────────
function iniciarRecordatorios() {
  const recs = JSON.parse(localStorage.getItem('mis_recordatorios') || '[]');
  recs.forEach(r => programarRecordatorio(r));
}

function programarRecordatorio(rec) {
  if (!rec.activo) return;
  const ahora  = new Date();
  const [h, m] = rec.hora.split(':').map(Number);
  const objetivo = new Date();
  objetivo.setHours(h, m, 0, 0);
  if (objetivo <= ahora) objetivo.setDate(objetivo.getDate() + 1);
  const diff = objetivo - ahora;
  setTimeout(() => {
    enviarNotif('MiSaludPlus+ 🔔', rec.mensaje);
    // Reprogramar para el día siguiente
    setInterval(() => enviarNotif('MiSaludPlus+ 🔔', rec.mensaje), 24*60*60*1000);
  }, diff);
}

// ─── GUARDAR RÁPIDOS ─────────────────────────────────
function guardarRapido(tipo) {
  const preview = document.getElementById('preview');
  const ptxt    = document.getElementById('preview-txt');
  preview.classList.add('show');
  const msgs = {
    agua:'Hora de tomar agua 💧',
    ejercicio:'No olvides entrenar 🏃',
    sueno:'Hora de dormir 😴',
    alimentacion:'Hora de comer 🍎'
  };
  ptxt.textContent = msgs[tipo] || 'Recordatorio';
}

async function guardarRapidos() {
  const msg = document.getElementById('msg-rapidos');
  const recs = [
    { tipo:'agua',        mensaje:'Hora de tomar agua 💧',    hora: document.getElementById('hora-agua').value, activo: document.getElementById('tog-agua').checked },
    { tipo:'ejercicio',   mensaje:'No olvides entrenar 🏃',   hora: document.getElementById('hora-ej').value,   activo: document.getElementById('tog-ej').checked },
    { tipo:'sueno',       mensaje:'Hora de dormir 😴',        hora: document.getElementById('hora-sue').value,  activo: document.getElementById('tog-sue').checked },
    { tipo:'alimentacion',mensaje:'Hora de comer 🍎',         hora: document.getElementById('hora-com').value,  activo: document.getElementById('tog-com').checked },
  ];

  // Guardar en localStorage para persistencia
  localStorage.setItem('mis_recordatorios', JSON.stringify(recs));

  // Guardar en BD
  for (const r of recs) {
    await fetch('/MiSaludPlus/api/recordatorios/guardar.php', {
      method: 'POST',
      headers: { 'Content-Type':'application/json', 'Authorization':'Bearer '+token },
      body: JSON.stringify(r)
    }).catch(()=>{});
  }

  // Activar notificaciones programadas
  if (Notification.permission === 'granted') {
    recs.filter(r=>r.activo).forEach(r=>programarRecordatorio(r));
  }

  msg.className   = 'msg ok';
  msg.textContent = '✅ Horarios guardados correctamente';
  setTimeout(()=> msg.style.display='none', 3000);
}

// ─── GUARDAR PERSONALIZADO ───────────────────────────
async function guardarCustom() {
  const msg     = document.getElementById('msg-custom');
  const mensaje = document.getElementById('c-mensaje').value.trim();
  const tipo    = document.getElementById('c-tipo').value;
  const hora    = document.getElementById('c-hora').value;
  const dias    = [...document.querySelectorAll('.dia-check:checked')]
                    .map(d=>d.value).join(',');

  if (!mensaje) {
    msg.className   = 'msg err';
    msg.textContent = '❌ Escribe el mensaje del recordatorio';
    return;
  }
  if (!dias) {
    msg.className   = 'msg err';
    msg.textContent = '❌ Selecciona al menos un día';
    return;
  }

  const res = await fetch('/MiSaludPlus/api/recordatorios/guardar.php', {
    method: 'POST',
    headers: { 'Content-Type':'application/json', 'Authorization':'Bearer '+token },
    body: JSON.stringify({ tipo, mensaje, hora, dias_semana: dias, activo: true })
  });
  const data = await res.json();

  if (data.mensaje) {
    msg.className   = 'msg ok';
    msg.textContent = '✅ Recordatorio agregado';
    document.getElementById('c-mensaje').value = '';
    if (Notification.permission === 'granted') {
      programarRecordatorio({ mensaje, hora, activo: true });
    }
    cargarLista();
  } else {
    msg.className   = 'msg err';
    msg.textContent = '❌ ' + (data.error || 'Error al guardar');
  }
}

// ─── CARGAR LISTA ────────────────────────────────────
async function cargarLista() {
  try {
    const res  = await fetch('/MiSaludPlus/api/recordatorios/listar.php', {
      headers: { 'Authorization':'Bearer '+token }
    });
    const data = await res.json();
    const cont = document.getElementById('lista-recordatorios');

    if (!data.recordatorios || !data.recordatorios.length) {
      cont.innerHTML = '<p style="color:#aaa;font-size:.85rem">No tienes recordatorios personalizados. ¡Crea el primero!</p>';
      return;
    }

    cont.innerHTML = data.recordatorios.map(r => {
      const dias = (r.dias_semana||'').split(',')
        .map(d => DIAS_NOM[parseInt(d)]||'').filter(Boolean).join(', ');
      return `
        <div class="rec-guardado">
          <div class="rg-ico" style="background:${BGMAP[r.tipo]||'#f0f0f0'}">
            ${ICOMAP[r.tipo]||'⭐'}
          </div>
          <div class="rg-info">
            <strong>${r.mensaje}</strong>
            <small>${dias || 'Todos los días'}</small>
          </div>
          <span class="rg-hora">${r.hora}</span>
          <label class="tog">
            <input type="checkbox" ${r.activo?'checked':''} 
                   onchange="toggleRec(${r.id}, this.checked)">
            <span class="tog-sl"></span>
          </label>
          <button class="btn-del" onclick="eliminarRec(${r.id})">✕</button>
        </div>`;
    }).join('');
  } catch(e){ console.error(e); }
}

async function toggleRec(id, activo) {
  await fetch('/MiSaludPlus/api/recordatorios/guardar.php', {
    method: 'POST',
    headers: { 'Content-Type':'application/json', 'Authorization':'Bearer '+token },
    body: JSON.stringify({ id, activo })
  }).catch(()=>{});
}

async function eliminarRec(id) {
  if (!confirm('¿Eliminar este recordatorio?')) return;
  await fetch('/MiSaludPlus/api/recordatorios/eliminar.php', {
    method: 'POST',
    headers: { 'Content-Type':'application/json', 'Authorization':'Bearer '+token },
    body: JSON.stringify({ id })
  });
  cargarLista();
}

// ─── INIT ─────────────────────────────────────────────
if ('Notification' in window) {
  actualizarEstadoPush(Notification.permission);
  if (Notification.permission === 'granted') iniciarRecordatorios();
}
cargarLista();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>