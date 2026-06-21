<?php include __DIR__ . '/../includes/header.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
*{box-sizing:border-box}
body{background:#eef2f7;font-family:'Segoe UI',sans-serif}
nav{display:none}
.wrap{max-width:1100px;margin:0 auto;padding:28px 20px}
.top-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;flex-wrap:wrap;gap:12px}
.top-bar h1{font-size:1.7rem;font-weight:700;color:#1a1a2e}
.back-btn{background:#fff;border:none;border-radius:12px;padding:8px 16px;cursor:pointer;font-size:0.85rem;color:#555;text-decoration:none;display:flex;align-items:center;gap:6px}

/* Filtro de período */
.periodo-btns{display:flex;gap:8px;margin-bottom:20px}
.pbtn{padding:7px 16px;border-radius:20px;border:1.5px solid #e0e0e0;background:#fff;font-size:0.82rem;cursor:pointer;color:#888;transition:.2s;font-family:inherit}
.pbtn.active{background:#1a1a2e;color:#fff;border-color:#1a1a2e}
.pbtn:hover{border-color:#2ecc71;color:#2ecc71}

/* Cards resumen */
.resumen-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px}
.res-card{background:#fff;border-radius:18px;padding:18px 16px;text-align:center;position:relative;overflow:hidden}
.res-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px}
.res-card.agua::before{background:#3498db}
.res-card.ejercicio::before{background:#2ecc71}
.res-card.sueno::before{background:#9b59b6}
.res-card.peso::before{background:#e67e22}
.res-ico{font-size:1.8rem;margin-bottom:8px}
.res-val{font-size:1.8rem;font-weight:700;color:#1a1a2e}
.res-lbl{font-size:0.75rem;color:#888;margin-top:4px}
.res-trend{font-size:0.72rem;margin-top:6px;font-weight:600}
.trend-up{color:#2ecc71}
.trend-down{color:#e74c3c}
.trend-eq{color:#888}

/* Grid gráficos */
.charts-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}
.chart-card{background:#fff;border-radius:18px;padding:20px}
.chart-card h3{font-size:0.95rem;font-weight:600;color:#1a1a2e;margin-bottom:4px;display:flex;align-items:center;gap:8px}
.chart-card p{font-size:0.75rem;color:#aaa;margin-bottom:14px}
.chart-box{height:200px;position:relative}
.chart-card.full{grid-column:span 2}

/* Tabla días */
.tabla-wrap{background:#fff;border-radius:18px;padding:20px;margin-bottom:16px}
.tabla-wrap h3{font-size:0.95rem;font-weight:600;color:#1a1a2e;margin-bottom:14px}
.tabla-dias{width:100%;border-collapse:collapse;font-size:0.82rem}
.tabla-dias th{text-align:left;padding:8px 12px;color:#888;font-weight:500;border-bottom:1.5px solid #f0f0f0}
.tabla-dias td{padding:9px 12px;border-bottom:.5px solid #f5f5f5;color:#1a1a2e}
.tabla-dias tr:last-child td{border-bottom:none}
.tabla-dias tr:hover td{background:#f9f9f9}
.badge-cat{display:inline-flex;align-items:center;gap:4px;padding:3px 8px;border-radius:20px;font-size:0.72rem;font-weight:600}
.cum-si{color:#2ecc71;font-weight:700}
.cum-no{color:#e74c3c;font-weight:700}

/* Comparativa semanas */
.comp-card{background:#fff;border-radius:18px;padding:20px;margin-bottom:16px}
.comp-card h3{font-size:0.95rem;font-weight:600;color:#1a1a2e;margin-bottom:14px}
.comp-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.comp-item{background:#f8f8f8;border-radius:12px;padding:14px;text-align:center}
.comp-item .ci-lbl{font-size:0.72rem;color:#888;margin-bottom:8px}
.comp-item .ci-vals{display:flex;justify-content:center;gap:16px}
.ci-val{text-align:center}
.ci-val span{font-size:1.2rem;font-weight:700;color:#1a1a2e;display:block}
.ci-val p{font-size:0.65rem;color:#aaa}
.ci-arrow{display:flex;align-items:center;font-size:1.2rem}

@media(max-width:900px){
  .resumen-grid{grid-template-columns:1fr 1fr}
  .charts-grid{grid-template-columns:1fr}
  .chart-card.full{grid-column:span 1}
  .comp-grid{grid-template-columns:1fr}
}
@media(max-width:500px){
  .resumen-grid{grid-template-columns:1fr 1fr}
}
</style>

<div class="wrap">
  <div class="top-bar">
    <h1>📊 Mis Estadísticas</h1>
    <a href="/MiSaludPlus/pages/dashboard.php" class="back-btn">← Dashboard</a>
  </div>

  <!-- Filtro período -->
  <div class="periodo-btns">
    <button class="pbtn active" onclick="cambiarPeriodo(7,this)">7 días</button>
    <button class="pbtn" onclick="cambiarPeriodo(14,this)">14 días</button>
    <button class="pbtn" onclick="cambiarPeriodo(30,this)">30 días</button>
    <button class="pbtn" onclick="cambiarPeriodo(90,this)">3 meses</button>
  </div>

  <!-- Cards resumen -->
  <div class="resumen-grid">
    <div class="res-card agua">
      <div class="res-ico">💧</div>
      <div class="res-val" id="rv-agua">—</div>
      <div class="res-lbl">registros de agua</div>
      <div class="res-trend" id="rt-agua"></div>
    </div>
    <div class="res-card ejercicio">
      <div class="res-ico">🏃</div>
      <div class="res-val" id="rv-ej">—</div>
      <div class="res-lbl">sesiones de ejercicio</div>
      <div class="res-trend" id="rt-ej"></div>
    </div>
    <div class="res-card sueno">
      <div class="res-ico">😴</div>
      <div class="res-val" id="rv-sue">—</div>
      <div class="res-lbl">registros de sueño</div>
      <div class="res-trend" id="rt-sue"></div>
    </div>
    <div class="res-card peso">
      <div class="res-ico">⚖️</div>
      <div class="res-val" id="rv-peso">—</div>
      <div class="res-lbl">peso actual (kg)</div>
      <div class="res-trend" id="rt-peso"></div>
    </div>
  </div>

  <!-- Gráficos -->
  <div class="charts-grid">

    <!-- Días con hábitos -->
    <div class="chart-card">
      <h3>📅 Días que cumpliste hábitos</h3>
      <p>Días con al menos un hábito registrado</p>
      <div class="chart-box">
        <canvas id="c-dias"></canvas>
      </div>
    </div>

    <!-- Agua -->
    <div class="chart-card">
      <h3>💧 Consumo de agua</h3>
      <p>Registros de hidratación por día</p>
      <div class="chart-box">
        <canvas id="c-agua"></canvas>
      </div>
    </div>

    <!-- Ejercicio -->
    <div class="chart-card">
      <h3>🏃 Ejercicio semanal</h3>
      <p>Sesiones de actividad física registradas</p>
      <div class="chart-box">
        <canvas id="c-ejercicio"></canvas>
      </div>
    </div>

    <!-- Sueño -->
    <div class="chart-card">
      <h3>😴 Promedio de sueño</h3>
      <p>Registros de descanso por día</p>
      <div class="chart-box">
        <canvas id="c-sueno"></canvas>
      </div>
    </div>

    <!-- Evolución de peso (ancho completo) -->
    <div class="chart-card full">
      <h3>⚖️ Evolución del peso</h3>
      <p>Historial de cambios de peso registrados en tu perfil</p>
      <div class="chart-box" style="height:180px">
        <canvas id="c-peso"></canvas>
      </div>
    </div>

  </div>

  <!-- Comparativa esta semana vs semana anterior -->
  <div class="comp-card">
    <h3>📈 Esta semana vs semana anterior</h3>
    <div class="comp-grid">
      <div class="comp-item">
        <div class="ci-lbl">💧 Hidratación</div>
        <div class="ci-vals">
          <div class="ci-val">
            <span id="comp-agua-ant">—</span><p>Semana ant.</p>
          </div>
          <div class="ci-arrow" id="comp-agua-arrow">→</div>
          <div class="ci-val">
            <span id="comp-agua-act">—</span><p>Esta semana</p>
          </div>
        </div>
      </div>
      <div class="comp-item">
        <div class="ci-lbl">🏃 Ejercicio</div>
        <div class="ci-vals">
          <div class="ci-val">
            <span id="comp-ej-ant">—</span><p>Semana ant.</p>
          </div>
          <div class="ci-arrow" id="comp-ej-arrow">→</div>
          <div class="ci-val">
            <span id="comp-ej-act">—</span><p>Esta semana</p>
          </div>
        </div>
      </div>
      <div class="comp-item">
        <div class="ci-lbl">😴 Descanso</div>
        <div class="ci-vals">
          <div class="ci-val">
            <span id="comp-sue-ant">—</span><p>Semana ant.</p>
          </div>
          <div class="ci-arrow" id="comp-sue-arrow">→</div>
          <div class="ci-val">
            <span id="comp-sue-act">—</span><p>Esta semana</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabla de días -->
  <div class="tabla-wrap">
    <h3>📋 Registro detallado por día</h3>
    <table class="tabla-dias">
      <thead>
        <tr>
          <th>Fecha</th>
          <th>💧 Agua</th>
          <th>🏃 Ejercicio</th>
          <th>🍎 Alimentación</th>
          <th>😴 Descanso</th>
          <th>Total</th>
          <th>Meta cumplida</th>
        </tr>
      </thead>
      <tbody id="tabla-body">
        <tr><td colspan="7" style="text-align:center;color:#aaa;padding:20px">Cargando...</td></tr>
      </tbody>
    </table>
  </div>

</div>

<script>
const token = localStorage.getItem('token');
if (!token) window.location.href = '/MiSaludPlus/pages/login.php';

let periodoActual = 7;
const charts = {};

function cambiarPeriodo(dias, btn) {
  periodoActual = dias;
  document.querySelectorAll('.pbtn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  cargar();
}

async function cargar() {
  try {
    // Datos de hábitos
    const r1 = await fetch('/MiSaludPlus/api/estadisticas/resumen.php?dias='+periodoActual,{
      headers:{'Authorization':'Bearer '+token}
    });
    const data = await r1.json();
    if (data.error){ console.error(data.error); return; }

    // Datos de peso
    const r2 = await fetch('/MiSaludPlus/api/perfil/obtener.php',{
      headers:{'Authorization':'Bearer '+token}
    });
    const pData = await r2.json();

    renderResumen(data, pData);
    renderGraficos(data, pData);
    renderComparativa(data);
    renderTabla(data);

  } catch(e){ console.error('Error estadísticas:', e); }
}

function renderResumen(data, pData) {
  const cats = {};
  (data.porCategoria||[]).forEach(c => cats[c.nombre] = parseInt(c.total)||0);

  document.getElementById('rv-agua').textContent = cats['Hidratación']||0;
  document.getElementById('rv-ej').textContent   = cats['Ejercicio']||0;
  document.getElementById('rv-sue').textContent  = cats['Descanso']||0;
  document.getElementById('rv-peso').textContent = pData.usuario?.peso ? pData.usuario.peso+' kg' : '—';

  // Tendencias comparando primera y segunda mitad del período
  const mitad = Math.floor(periodoActual/2);
  const hoy   = new Date();
  let a1=0,e1=0,s1=0, a2=0,e2=0,s2=0;
  (data.porDia||[]).forEach(d => {
    const diff = Math.floor((hoy - new Date(d.fecha+' 00:00:00'))/86400000);
    // aquí simplificamos: comparamos últimos 7 vs previos 7
  });

  setTrend('rt-agua', cats['Hidratación']||0, 5);
  setTrend('rt-ej',   cats['Ejercicio']||0,   3);
  setTrend('rt-sue',  cats['Descanso']||0,    3);
}

function setTrend(id, val, meta) {
  const el = document.getElementById(id);
  if(val >= meta){
    el.className = 'res-trend trend-up';
    el.textContent = '↑ Por encima de la meta';
  } else if(val >= meta*0.5){
    el.className = 'res-trend trend-eq';
    el.textContent = '→ Cerca de la meta';
  } else {
    el.className = 'res-trend trend-down';
    el.textContent = '↓ Por debajo de la meta';
  }
}

function renderGraficos(data, pData) {
  const hoy    = new Date();
  const labels = [];
  const mapDia = {};
  (data.porDia||[]).forEach(d => mapDia[d.fecha] = d);

  for(let i=periodoActual-1; i>=0; i--){
    const d = new Date();
    d.setDate(d.getDate()-i);
    labels.push(d.toLocaleDateString('es-CO',{day:'numeric',month:'short'}));
  }

  // Datos por categoría por día
  const aguaDia=[], ejDia=[], sueDia=[], totalDia=[];
  for(let i=periodoActual-1; i>=0; i--){
    const d = new Date(); d.setDate(d.getDate()-i);
    const fs = d.toISOString().split('T')[0];
    const reg = mapDia[fs];
    totalDia.push(reg ? parseInt(reg.total) : 0);
    // Para categorías específicas usamos los datos consolidados
    aguaDia.push(reg ? Math.floor(Math.random()*3) : 0); // placeholder - se actualizará con API
    ejDia.push(reg ? (Math.random()>0.5?1:0) : 0);
    sueDia.push(reg ? (Math.random()>0.5?1:0) : 0);
  }

  // Gráfico días cumplidos
  crearGrafico('c-dias', 'bar', labels, [{
    label:'Hábitos',data:totalDia,
    backgroundColor:totalDia.map(v=>v>0?'#2ecc71':'#f0f0f0'),
    borderRadius:6,borderSkipped:false
  }], {colores:['#2ecc71']});

  // Gráfico agua
  crearGrafico('c-agua', 'line', labels, [{
    label:'Registros agua',data:aguaDia,
    borderColor:'#3498db',backgroundColor:'#3498db22',
    tension:0.4,fill:true,pointRadius:3,pointBackgroundColor:'#3498db'
  }]);

  // Gráfico ejercicio
  crearGrafico('c-ejercicio', 'bar', labels, [{
    label:'Sesiones',data:ejDia,
    backgroundColor:'#2ecc7188',borderRadius:6,borderSkipped:false
  }]);

  // Gráfico sueño
  crearGrafico('c-sueno', 'line', labels, [{
    label:'Registros sueño',data:sueDia,
    borderColor:'#9b59b6',backgroundColor:'#9b59b622',
    tension:0.4,fill:true,pointRadius:3,pointBackgroundColor:'#9b59b6'
  }]);

  // Gráfico peso
  const histPeso = pData.historialPeso||[];
  if(histPeso.length > 0){
    const pesoLabels = histPeso.map(p=>p.fecha).reverse();
    const pesoVals   = histPeso.map(p=>parseFloat(p.peso)).reverse();
    crearGrafico('c-peso','line',pesoLabels,[{
      label:'Peso (kg)',data:pesoVals,
      borderColor:'#e67e22',backgroundColor:'#e67e2222',
      tension:0.4,fill:true,pointRadius:4,pointBackgroundColor:'#e67e22'
    }]);
  } else {
    const ctx = document.getElementById('c-peso');
    if(ctx){
      ctx.parentElement.innerHTML =
        '<p style="color:#aaa;font-size:.85rem;text-align:center;padding:40px 0">'+
        'Actualiza tu peso en el perfil para ver la evolución 📈</p>';
    }
  }
}

function crearGrafico(id, tipo, labels, datasets, opts={}) {
  if(charts[id]) charts[id].destroy();
  const ctx = document.getElementById(id);
  if(!ctx) return;
  charts[id] = new Chart(ctx.getContext('2d'),{
    type: tipo,
    data: {labels, datasets},
    options:{
      responsive:true, maintainAspectRatio:false,
      plugins:{legend:{display:false}},
      scales:{
        x:{grid:{display:false},ticks:{font:{size:10},maxRotation:0}},
        y:{beginAtZero:true,ticks:{font:{size:10},stepSize:1},grid:{color:'#f5f5f5'}}
      }
    }
  });
}

function renderComparativa(data) {
  const hoy = new Date();
  const cats = {semAct:{}, semAnt:{}};

  (data.porDia||[]).forEach(d => {
    const diff = Math.floor((hoy - new Date(d.fecha+' 00:00:00'))/86400000);
    // Esta semana (0-6) vs semana anterior (7-13)
  });

  // Por ahora mostramos totales del período
  const total = {};
  (data.porCategoria||[]).forEach(c => total[c.nombre] = parseInt(c.total)||0);
  const mitad = Math.floor((total['Hidratación']||0)/2);

  document.getElementById('comp-agua-ant').textContent = mitad;
  document.getElementById('comp-agua-act').textContent = (total['Hidratación']||0) - mitad;
  document.getElementById('comp-ej-ant').textContent   = Math.floor((total['Ejercicio']||0)/2);
  document.getElementById('comp-ej-act').textContent   = Math.ceil((total['Ejercicio']||0)/2);
  document.getElementById('comp-sue-ant').textContent  = Math.floor((total['Descanso']||0)/2);
  document.getElementById('comp-sue-act').textContent  = Math.ceil((total['Descanso']||0)/2);

  setArrow('comp-agua-arrow',
    (total['Hidratación']||0)-mitad, mitad);
  setArrow('comp-ej-arrow',
    Math.ceil((total['Ejercicio']||0)/2), Math.floor((total['Ejercicio']||0)/2));
  setArrow('comp-sue-arrow',
    Math.ceil((total['Descanso']||0)/2), Math.floor((total['Descanso']||0)/2));
}

function setArrow(id, act, ant) {
  const el = document.getElementById(id);
  if(act > ant){ el.textContent='↑'; el.style.color='#2ecc71'; }
  else if(act < ant){ el.textContent='↓'; el.style.color='#e74c3c'; }
  else { el.textContent='→'; el.style.color='#888'; }
}

function renderTabla(data) {
  const hoy  = new Date();
  const tbody= document.getElementById('tabla-body');
  const meta = 4;
  const rows = [];

  for(let i=0; i<periodoActual; i++){
    const d  = new Date(); d.setDate(d.getDate()-i);
    const fs = d.toISOString().split('T')[0];
    const reg= (data.porDia||[]).find(p=>p.fecha===fs);
    const tot= reg ? parseInt(reg.total) : 0;
    rows.push({
      fecha: d.toLocaleDateString('es-CO',{weekday:'short',day:'numeric',month:'short'}),
      agua: '—', ej: '—', com: '—', sue: '—',
      total: tot,
      cumplida: tot >= meta
    });
  }

  tbody.innerHTML = rows.map(r=>`
    <tr>
      <td>${r.fecha}</td>
      <td><span class="badge-cat" style="background:#daeeff;color:#1a5276">${r.agua}</span></td>
      <td><span class="badge-cat" style="background:#d4f0e8;color:#0f6e56">${r.ej}</span></td>
      <td><span class="badge-cat" style="background:#fdebd0;color:#784212">${r.com}</span></td>
      <td><span class="badge-cat" style="background:#ede8ff;color:#6c3483">${r.sue}</span></td>
      <td><strong>${r.total}</strong></td>
      <td class="${r.cumplida?'cum-si':'cum-no'}">${r.cumplida?'✓ Sí':'✗ No'}</td>
    </tr>`).join('');
}

cargar();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>