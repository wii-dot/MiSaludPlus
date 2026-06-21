<?php include __DIR__ . '/../includes/header.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
*{box-sizing:border-box}
body{background:#eef2f7;font-family:'Segoe UI',sans-serif}
nav{display:none}
.wrap{max-width:1000px;margin:0 auto;padding:28px 20px}
.top-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px}
.top-bar h1{font-size:1.7rem;font-weight:700;color:#1a1a2e}
.back-btn{background:#fff;border:none;border-radius:12px;padding:8px 16px;cursor:pointer;font-size:0.85rem;color:#555;text-decoration:none}

/* Avatar */
.perfil-hero{background:#1a1a2e;border-radius:24px;padding:28px;display:flex;gap:24px;align-items:center;margin-bottom:20px;color:#fff}
.avatar-circle{width:80px;height:80px;border-radius:50%;background:#5bc4a0;display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;color:#fff;flex-shrink:0}
.perfil-hero-info h2{font-size:1.4rem;margin-bottom:4px}
.perfil-hero-info p{color:#aaa;font-size:0.85rem}
.hero-stats{display:flex;gap:20px;margin-left:auto}
.hero-stat{text-align:center}
.hero-stat span{font-size:1.5rem;font-weight:700;color:#5bc4a0;display:block}
.hero-stat p{font-size:0.72rem;color:#aaa;margin-top:2px}

/* Grid */
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}
.card{background:#fff;border-radius:20px;padding:22px}
.card h3{font-size:1rem;font-weight:600;color:#1a1a2e;margin-bottom:16px;display:flex;align-items:center;gap:8px}

/* IMC */
.imc-display{text-align:center;padding:16px 0}
.imc-num{font-size:3.5rem;font-weight:700}
.imc-label{font-size:0.9rem;font-weight:600;padding:4px 16px;border-radius:20px;display:inline-block;margin-top:6px}
.imc-barra-wrap{margin:16px 0;position:relative;height:12px;border-radius:6px;overflow:hidden;display:flex}
.imc-seg{height:100%}
.imc-marker{position:absolute;top:-4px;width:4px;height:20px;background:#1a1a2e;border-radius:2px;transform:translateX(-50%);transition:left 1s ease}

/* Calorias */
.cal-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:4px}
.cal-item{background:#f8f8f8;border-radius:12px;padding:12px;text-align:center}
.cal-item span{font-size:1.3rem;font-weight:700;color:#1a1a2e;display:block}
.cal-item p{font-size:0.72rem;color:#888;margin-top:2px}

/* Formulario */
.form-group{margin-bottom:14px}
.form-group label{font-size:0.82rem;font-weight:600;color:#555;display:block;margin-bottom:5px}
.form-group input, .form-group select{width:100%;border:1.5px solid #e5e7eb;border-radius:10px;padding:10px 14px;font-size:0.9rem;outline:none;transition:.2s;font-family:inherit;margin:0}
.form-group input:focus, .form-group select:focus{border-color:#5bc4a0}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.save-btn{background:#1a1a2e;color:#fff;border:none;border-radius:12px;padding:12px 28px;font-size:0.9rem;cursor:pointer;transition:.2s;width:100%;margin-top:4px}
.save-btn:hover{background:#2ecc71}

/* Objetivos */
.obj-item{display:flex;align-items:center;gap:12px;margin-bottom:12px}
.obj-icon{font-size:1.4rem;width:32px;text-align:center}
.obj-label{font-size:0.85rem;color:#555;flex:1}
.obj-input{width:80px;border:1.5px solid #e5e7eb;border-radius:8px;padding:6px 10px;font-size:0.9rem;text-align:center;outline:none}
.obj-input:focus{border-color:#5bc4a0}
.obj-unit{font-size:0.78rem;color:#aaa;min-width:48px}

/* Objetivo badge */
.obj-badge{display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:20px;font-size:0.82rem;font-weight:600;margin-top:8px}

/* Msg */
.msg{padding:10px 14px;border-radius:10px;margin-bottom:14px;font-size:0.88rem;display:none}
.msg.ok{background:#d4edda;color:#155724;display:block}
.msg.err{background:#f8d7da;color:#721c24;display:block}

/* Recomendaciones */
.recom-item{display:flex;gap:12px;align-items:flex-start;padding:12px;border-radius:14px;border-left:4px solid;margin-bottom:10px}
.recom-item .ri-icon{font-size:1.3rem;flex-shrink:0}
.recom-item .ri-text{font-size:0.85rem;color:#555;line-height:1.5}
.recom-item .ri-text strong{color:#1a1a2e;display:block;margin-bottom:2px}
</style>

<div class="wrap">
  <div class="top-bar">
    <h1>👤 Mi Perfil de Salud</h1>
    <a href="/MiSaludPlus/pages/dashboard.php" class="back-btn">← Dashboard</a>
  </div>

  <!-- Hero -->
  <div class="perfil-hero">
    <div class="avatar-circle" id="hero-avatar">?</div>
    <div class="perfil-hero-info">
      <h2 id="hero-nombre">Cargando...</h2>
      <p id="hero-email">—</p>
      <p id="hero-objetivo-label" style="margin-top:6px">—</p>
    </div>
    <div class="hero-stats">
      <div class="hero-stat"><span id="hs-habitos">—</span><p>Hábitos</p></div>
      <div class="hero-stat"><span id="hs-puntos">—</span><p>Puntos</p></div>
      <div class="hero-stat"><span id="hs-insignias">—</span><p>Insignias</p></div>
    </div>
  </div>

  <div class="grid-2">

    <!-- IMC -->
    <div class="card">
      <h3>⚖️ Índice de Masa Corporal</h3>
      <div class="imc-display">
        <div class="imc-num" id="imc-num" style="color:#10b981">—</div>
        <div class="imc-label" id="imc-label">Completa tu perfil</div>
      </div>
      <div class="imc-barra-wrap" id="imc-barra">
        <div class="imc-seg" style="width:20%;background:#3b82f6"></div>
        <div class="imc-seg" style="width:27%;background:#10b981"></div>
        <div class="imc-seg" style="width:20%;background:#f59e0b"></div>
        <div class="imc-seg" style="width:33%;background:#ef4444"></div>
        <div class="imc-marker" id="imc-marker" style="left:0%"></div>
      </div>
      <div style="display:flex;justify-content:space-between;font-size:0.68rem;color:#aaa;margin-bottom:14px">
        <span>Bajo peso<br>&lt;18.5</span>
        <span style="text-align:center">Normal<br>18.5–24.9</span>
        <span style="text-align:center">Sobrepeso<br>25–29.9</span>
        <span style="text-align:right">Obesidad<br>&gt;30</span>
      </div>
      <div class="cal-grid" id="cal-grid">
        <div class="cal-item"><span id="cal-peso">—</span><p>Peso (kg)</p></div>
        <div class="cal-item"><span id="cal-altura">—</span><p>Altura (cm)</p></div>
        <div class="cal-item"><span id="cal-edad">—</span><p>Edad</p></div>
        <div class="cal-item"><span id="cal-calorias" style="color:#2ecc71">—</span><p>Kcal/día</p></div>
      </div>
    </div>

    <!-- Recomendaciones -->
    <div class="card">
      <h3>💡 Recomendaciones personalizadas</h3>
      <div id="recomendaciones">
        <p style="color:#aaa;font-size:.85rem">Completa tu perfil para recibir recomendaciones.</p>
      </div>
    </div>

    <!-- Formulario editar perfil -->
    <div class="card">
      <h3>✏️ Editar perfil</h3>
      <div class="msg" id="msg-perfil"></div>

      <div class="form-row">
        <div class="form-group">
          <label>Nombre completo</label>
          <input type="text" id="f-nombre" placeholder="Tu nombre">
        </div>
        <div class="form-group">
          <label>Edad</label>
          <input type="number" id="f-edad" placeholder="Años" min="10" max="100">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Peso actual (kg)</label>
          <input type="number" id="f-peso" placeholder="Ej: 70" step="0.1">
        </div>
        <div class="form-group">
          <label>Altura (cm)</label>
          <input type="number" id="f-altura" placeholder="Ej: 170">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Género</label>
          <select id="f-genero">
            <option value="">Seleccionar</option>
            <option value="masculino">Masculino</option>
            <option value="femenino">Femenino</option>
            <option value="otro">Otro</option>
          </select>
        </div>
        <div class="form-group">
          <label>Nivel de actividad</label>
          <select id="f-actividad">
            <option value="sedentario">Sedentario</option>
            <option value="ligero">Ligero</option>
            <option value="moderado">Moderado</option>
            <option value="activo">Activo</option>
            <option value="muy_activo">Muy activo</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label>Objetivo principal</label>
        <select id="f-objetivo">
          <option value="">Seleccionar objetivo</option>
          <option value="perder_peso">🔥 Perder peso</option>
          <option value="ganar_musculo">💪 Ganar músculo</option>
          <option value="mantener">⚖️ Mantener peso</option>
          <option value="mejorar_salud">❤️ Mejorar salud general</option>
          <option value="mas_energia">⚡ Tener más energía</option>
        </select>
      </div>
      <button class="save-btn" onclick="guardarPerfil()">💾 Guardar perfil</button>
    </div>

    <!-- Objetivos diarios -->
    <div class="card">
      <h3>🎯 Mis objetivos diarios</h3>
      <div class="msg" id="msg-objetivos"></div>

      <div class="obj-item">
        <span class="obj-icon">💧</span>
        <span class="obj-label">Agua diaria</span>
        <input class="obj-input" type="number" id="obj-agua" step="0.5" min="0.5" max="10" placeholder="2">
        <span class="obj-unit">litros</span>
      </div>
      <div class="obj-item">
        <span class="obj-icon">🏃</span>
        <span class="obj-label">Ejercicio diario</span>
        <input class="obj-input" type="number" id="obj-ejercicio" step="5" min="5" max="300" placeholder="30">
        <span class="obj-unit">minutos</span>
      </div>
      <div class="obj-item">
        <span class="obj-icon">😴</span>
        <span class="obj-label">Horas de sueño</span>
        <input class="obj-input" type="number" id="obj-sueno" step="0.5" min="4" max="12" placeholder="8">
        <span class="obj-unit">horas</span>
      </div>
      <div class="obj-item">
        <span class="obj-icon">🔥</span>
        <span class="obj-label">Calorías objetivo</span>
        <input class="obj-input" type="number" id="obj-calorias" step="50" min="1000" max="5000" placeholder="2000">
        <span class="obj-unit">kcal</span>
      </div>

      <button class="save-btn" onclick="guardarObjetivos()">💾 Guardar objetivos</button>
    </div>

  </div>

  <!-- Historial de peso -->
  <div class="card" style="margin-bottom:16px">
    <h3>📈 Evolución del peso</h3>
    <div style="height:220px">
      <canvas id="pesoChart"></canvas>
    </div>
  </div>

</div>

<script>
const token = localStorage.getItem('token');
if (!token) window.location.href = '/MiSaludPlus/pages/login.php';

const objetivosLabels = {
  perder_peso:'🔥 Perder peso', ganar_musculo:'💪 Ganar músculo',
  mantener:'⚖️ Mantener peso', mejorar_salud:'❤️ Mejorar salud',
  mas_energia:'⚡ Más energía'
};

let pesoChartInst = null;

async function cargar() {
  const res  = await fetch('/MiSaludPlus/api/perfil/obtener.php', {
    headers: { 'Authorization': 'Bearer ' + token }
  });
  const data = await res.json();
  if (data.error) { window.location.href = '/MiSaludPlus/pages/login.php'; return; }

  const u = data.usuario;

  // Hero
  document.getElementById('hero-avatar').textContent =
    u.nombre?.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2) || '?';
  document.getElementById('hero-nombre').textContent   = u.nombre || '—';
  document.getElementById('hero-email').textContent    = u.email  || '—';
  document.getElementById('hero-objetivo-label').textContent =
    u.objetivo ? objetivosLabels[u.objetivo] : 'Sin objetivo definido';
  document.getElementById('hs-habitos').textContent   = data.stats.totalHabitos;
  document.getElementById('hs-puntos').textContent    = data.stats.puntos;
  document.getElementById('hs-insignias').textContent = data.stats.insignias;

  // IMC
  if (data.imc) {
    document.getElementById('imc-num').textContent   = data.imc;
    document.getElementById('imc-num').style.color   = data.clasificacionImc.color;
    document.getElementById('imc-label').textContent = data.clasificacionImc.label;
    document.getElementById('imc-label').style.background = data.clasificacionImc.color + '22';
    document.getElementById('imc-label').style.color      = data.clasificacionImc.color;

    // Posición en barra (IMC 15-40 → 0-100%)
    const pct = Math.min(100, Math.max(0, ((data.imc - 15) / 25) * 100));
    document.getElementById('imc-marker').style.left = pct + '%';
  }

  // Stats físicos
  document.getElementById('cal-peso').textContent    = u.peso    ? u.peso + ' kg' : '—';
  document.getElementById('cal-altura').textContent  = u.altura  ? u.altura + ' cm' : '—';
  document.getElementById('cal-edad').textContent    = u.edad    ? u.edad + ' años' : '—';
  document.getElementById('cal-calorias').textContent= data.calorias ? data.calorias : '—';

  // Rellenar formulario
  document.getElementById('f-nombre').value   = u.nombre          || '';
  document.getElementById('f-edad').value     = u.edad            || '';
  document.getElementById('f-peso').value     = u.peso            || '';
  document.getElementById('f-altura').value   = u.altura          || '';
  document.getElementById('f-genero').value   = u.genero          || '';
  document.getElementById('f-actividad').value= u.nivel_actividad || 'moderado';
  document.getElementById('f-objetivo').value = u.objetivo        || '';

  // Objetivos
  data.objetivos.forEach(o => {
    const el = document.getElementById('obj-' + o.tipo);
    if (el) el.value = o.valor_objetivo;
  });

  // Recomendaciones
  generarRecomendaciones(data);

  // Gráfico peso
  if (data.historialPeso.length) {
    const labels = data.historialPeso.map(p => p.fecha).reverse();
    const pesos  = data.historialPeso.map(p => parseFloat(p.peso)).reverse();
    if (pesoChartInst) pesoChartInst.destroy();
    pesoChartInst = new Chart(document.getElementById('pesoChart').getContext('2d'), {
      type: 'line',
      data: {
        labels,
        datasets: [{
          label: 'Peso (kg)',
          data: pesos,
          borderColor: '#2ecc71',
          backgroundColor: '#2ecc7122',
          borderWidth: 2.5,
          tension: 0.4,
          pointBackgroundColor: '#2ecc71',
          pointRadius: 4,
          fill: true
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: false, ticks: { callback: v => v + ' kg' } },
          x: { ticks: { font: { size: 11 } } }
        }
      }
    });
  } else {
    document.getElementById('pesoChart').parentElement.innerHTML =
      '<p style="color:#aaa;font-size:.85rem;text-align:center;padding:40px 0">Guarda tu peso para ver la evolución 📈</p>';
  }
}

function generarRecomendaciones(data) {
  const u   = data.usuario;
  const imc = data.imc;
  const recs = [];

  if (!u.peso || !u.altura) {
    recs.push({ icon:'⚠️', color:'#f59e0b', titulo:'Completa tu perfil', texto:'Agrega tu peso y altura para calcular tu IMC y calorías diarias.' });
  } else {
    if (imc < 18.5) recs.push({ icon:'🥗', color:'#3b82f6', titulo:'Aumenta tu ingesta calórica', texto:'Tu IMC indica bajo peso. Considera agregar más proteínas y grasas saludables a tu dieta.' });
    else if (imc >= 25 && imc < 30) recs.push({ icon:'🏃', color:'#f59e0b', titulo:'Incrementa el ejercicio', texto:'Con un IMC de sobrepeso, 45 min de cardio diario y reducir azúcares procesados te ayudará.' });
    else if (imc >= 30) recs.push({ icon:'🔥', color:'#ef4444', titulo:'Consulta un especialista', texto:'Tu IMC indica obesidad. Te recomendamos consultar un médico o nutricionista.' });
    else recs.push({ icon:'✅', color:'#10b981', titulo:'¡Excelente peso!', texto:'Tu IMC está en rango normal. Mantén tus hábitos actuales de alimentación y ejercicio.' });
  }

  if (data.calorias) {
    const cal = data.calorias;
    const ajuste = u.objetivo === 'perder_peso' ? cal - 500 : u.objetivo === 'ganar_musculo' ? cal + 300 : cal;
    recs.push({ icon:'🔥', color:'#8b5cf6', titulo:`Calorías recomendadas: ${ajuste} kcal/día`, texto: u.objetivo === 'perder_peso' ? 'Para perder peso de forma saludable, consume ~500 kcal menos que tu mantenimiento.' : u.objetivo === 'ganar_musculo' ? 'Para ganar músculo, consume un superávit de ~300 kcal con suficiente proteína.' : 'Estas son tus calorías de mantenimiento según tu peso, altura y actividad.' });
  }

  if (data.stats.totalHabitos < 10) recs.push({ icon:'📈', color:'#2ecc71', titulo:'Sigue construyendo hábitos', texto:'Llevas ' + data.stats.totalHabitos + ' hábitos registrados. La constancia es la clave del éxito.' });
  else recs.push({ icon:'🏆', color:'#2ecc71', titulo:'¡Gran constancia!', texto:'Has registrado ' + data.stats.totalHabitos + ' hábitos. Sigue así para alcanzar tus metas.' });

  document.getElementById('recomendaciones').innerHTML = recs.map(r => `
    <div class="recom-item" style="border-color:${r.color};background:${r.color}11">
      <span class="ri-icon">${r.icon}</span>
      <div class="ri-text"><strong>${r.titulo}</strong>${r.texto}</div>
    </div>`).join('');
}

async function guardarPerfil() {
  const msg  = document.getElementById('msg-perfil');
  const datos = {
    nombre:          document.getElementById('f-nombre').value,
    edad:            document.getElementById('f-edad').value   || null,
    peso:            document.getElementById('f-peso').value   || null,
    altura:          document.getElementById('f-altura').value || null,
    genero:          document.getElementById('f-genero').value || null,
    nivel_actividad: document.getElementById('f-actividad').value,
    objetivo:        document.getElementById('f-objetivo').value || null,
  };

  const res  = await fetch('/MiSaludPlus/api/perfil/actualizar.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
    body: JSON.stringify(datos)
  });
  const data = await res.json();

  msg.className = data.mensaje ? 'msg ok' : 'msg err';
  msg.textContent = data.mensaje ? '✅ ' + data.mensaje : '❌ ' + data.error;

  if (data.mensaje) {
    if (data.usuario) {
      const usuarioActual = JSON.parse(localStorage.getItem('usuario') || '{}');
      localStorage.setItem('usuario', JSON.stringify({ ...usuarioActual, ...data.usuario }));
    }
    cargar();
  }
}

async function guardarObjetivos() {
  const msg  = document.getElementById('msg-objetivos');
  const datos = {
    objetivos: {
      agua:      document.getElementById('obj-agua').value      || null,
      ejercicio: document.getElementById('obj-ejercicio').value || null,
      sueno:     document.getElementById('obj-sueno').value     || null,
      calorias:  document.getElementById('obj-calorias').value  || null,
    }
  };

  const res  = await fetch('/MiSaludPlus/api/perfil/actualizar.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
    body: JSON.stringify(datos)
  });
  const data = await res.json();

  msg.className   = data.mensaje ? 'msg ok' : 'msg err';
  msg.textContent = data.mensaje ? '✅ Objetivos guardados' : '❌ ' + data.error;
}

cargar();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>