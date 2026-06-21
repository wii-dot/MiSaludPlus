<?php include __DIR__ . '/../includes/header.php'; ?>
<style>
*{box-sizing:border-box}
body{background:#eef2f7;font-family:'Segoe UI',sans-serif}
nav{display:none}
.wrap{max-width:960px;margin:0 auto;padding:28px 20px}
.top-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px}
.top-bar h1{font-size:1.7rem;font-weight:700;color:#1a1a2e}
.back-btn{background:#fff;border:none;border-radius:12px;padding:8px 16px;font-size:0.85rem;color:#555;text-decoration:none;display:flex;align-items:center;gap:6px}

/* Categorías */
.cat-tabs{display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap}
.ctab{padding:8px 16px;border-radius:20px;border:1.5px solid #e0e0e0;background:#fff;font-size:0.82rem;cursor:pointer;color:#888;transition:.2s;font-family:inherit;font-weight:500;display:flex;align-items:center;gap:6px}
.ctab:hover{border-color:#2ecc71;color:#2ecc71}
.ctab.active{background:#1a1a2e;color:#fff;border-color:#1a1a2e}

/* Hero personalizado */
.rec-hero{border-radius:22px;padding:24px;margin-bottom:20px;color:#fff;position:relative;overflow:hidden}
.rec-hero.hidratacion{background:linear-gradient(135deg,#1a5276,#2980b9)}
.rec-hero.ejercicio{background:linear-gradient(135deg,#145a32,#27ae60)}
.rec-hero.sueno{background:linear-gradient(135deg,#4a235a,#8e44ad)}
.rec-hero.alimentacion{background:linear-gradient(135deg,#784212,#e67e22)}
.rec-hero.general{background:linear-gradient(135deg,#1a1a2e,#2c3e50)}
.rec-hero::after{content:attr(data-emoji);position:absolute;right:20px;top:50%;transform:translateY(-50%);font-size:4.5rem;opacity:.15}
.rec-hero h2{font-size:1.2rem;margin-bottom:6px}
.rec-hero p{font-size:0.83rem;color:rgba(255,255,255,.8);margin-bottom:14px;max-width:70%}
.rec-hero-stats{display:flex;gap:12px;flex-wrap:wrap}
.rhs{background:rgba(255,255,255,.12);border-radius:10px;padding:8px 14px;text-align:center}
.rhs span{font-size:1.2rem;font-weight:700;display:block}
.rhs p{font-size:0.65rem;color:rgba(255,255,255,.7);margin-top:2px}

/* Grid recomendaciones */
.rec-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:20px}
.rec-card{background:#fff;border-radius:18px;padding:18px;border-left:4px solid #2ecc71;transition:.2s;cursor:default}
.rec-card:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(0,0,0,.06)}
.rc-top{display:flex;align-items:flex-start;gap:12px;margin-bottom:10px}
.rc-ico{font-size:1.8rem;flex-shrink:0;line-height:1}
.rc-titulo{font-size:0.9rem;font-weight:700;color:#1a1a2e;margin-bottom:4px}
.rc-msg{font-size:0.8rem;color:#666;line-height:1.55}
.rc-nivel{display:inline-flex;align-items:center;gap:4px;padding:3px 8px;border-radius:20px;font-size:0.68rem;font-weight:600;margin-top:8px}
.nivel-basico{background:#d4f0e8;color:#0f6e56}
.nivel-intermedio{background:#fff3cd;color:#856404}
.nivel-avanzado{background:#f8d7da;color:#721c24}
.rc-accion{margin-top:10px;padding:8px 12px;background:#f8f8f8;border-radius:10px;font-size:0.78rem;color:#555;display:flex;align-items:center;gap:6px}
.rc-accion::before{content:'→';color:#2ecc71;font-weight:700}

/* Plan semanal */
.plan-card{background:#fff;border-radius:20px;padding:20px;margin-bottom:20px}
.plan-card h3{font-size:0.95rem;font-weight:600;color:#1a1a2e;margin-bottom:16px}
.plan-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:6px}
.plan-dia{border-radius:12px;padding:10px 6px;text-align:center;border:1.5px solid #f0f0f0;transition:.2s}
.plan-dia:hover{border-color:#2ecc71}
.plan-dia.hoy{border-color:#2ecc71;background:#f0faf6}
.plan-dia.completado{background:#d4f0e8;border-color:#2ecc71}
.pd-nombre{font-size:0.65rem;color:#888;margin-bottom:6px}
.pd-ico{font-size:1.1rem;margin-bottom:4px}
.pd-tarea{font-size:0.62rem;color:#555;line-height:1.3}
.pd-check{font-size:0.8rem;margin-top:4px;color:#2ecc71;display:none}
.plan-dia.completado .pd-check{display:block}

/* Tips rápidos */
.tips-card{background:#1a1a2e;border-radius:20px;padding:20px;margin-bottom:20px;color:#fff}
.tips-card h3{font-size:0.95rem;color:#aaa;margin-bottom:14px}
.tips-carousel{display:flex;gap:12px;overflow-x:auto;padding-bottom:8px;scrollbar-width:none}
.tips-carousel::-webkit-scrollbar{display:none}
.tip-item{background:rgba(255,255,255,.07);border-radius:16px;padding:16px;min-width:200px;flex-shrink:0;border:1px solid rgba(255,255,255,.1);transition:.2s}
.tip-item:hover{background:rgba(255,255,255,.12)}
.tip-ico{font-size:1.6rem;margin-bottom:8px}
.tip-titulo{font-size:0.82rem;font-weight:600;color:#fff;margin-bottom:4px}
.tip-txt{font-size:0.72rem;color:#aaa;line-height:1.4}
.tip-fuente{font-size:0.65rem;color:#555;margin-top:6px}

/* Metas sugeridas */
.metas-card{background:#fff;border-radius:20px;padding:20px}
.metas-card h3{font-size:0.95rem;font-weight:600;color:#1a1a2e;margin-bottom:14px}
.meta-item{display:flex;align-items:center;gap:12px;padding:12px;border-radius:14px;border:1.5px solid #f0f0f0;margin-bottom:8px;transition:.2s}
.meta-item:hover{border-color:#2ecc71;background:#f9fff9}
.meta-item:last-child{margin-bottom:0}
.mi-ico{font-size:1.4rem;flex-shrink:0}
.mi-info{flex:1}
.mi-info strong{font-size:0.85rem;color:#1a1a2e;display:block;margin-bottom:2px}
.mi-info small{font-size:0.72rem;color:#888}
.mi-prog{flex-shrink:0;text-align:right}
.mi-pct{font-size:0.9rem;font-weight:700;color:#2ecc71}
.mi-bar{width:60px;height:4px;background:#f0f0f0;border-radius:2px;overflow:hidden;margin-top:3px}
.mi-fill{height:100%;background:#2ecc71;border-radius:2px}
.btn-aplicar{background:#d4f0e8;color:#0f6e56;border:none;border-radius:8px;padding:5px 12px;font-size:0.75rem;cursor:pointer;font-family:inherit;transition:.2s}
.btn-aplicar:hover{background:#2ecc71;color:#fff}

@media(max-width:700px){
  .rec-grid{grid-template-columns:1fr}
  .plan-grid{grid-template-columns:repeat(4,1fr)}
}
</style>

<div class="wrap">
  <div class="top-bar">
    <h1>💡 Recomendaciones</h1>
    <a href="/MiSaludPlus/pages/dashboard.php" class="back-btn">← Dashboard</a>
  </div>

  <!-- Categorías -->
  <div class="cat-tabs">
    <button class="ctab active" onclick="mostrarCategoria('general',this)">
      🌟 General
    </button>
    <button class="ctab" onclick="mostrarCategoria('hidratacion',this)">
      💧 Hidratación
    </button>
    <button class="ctab" onclick="mostrarCategoria('ejercicio',this)">
      🏃 Ejercicio
    </button>
    <button class="ctab" onclick="mostrarCategoria('sueno',this)">
      😴 Sueño
    </button>
    <button class="ctab" onclick="mostrarCategoria('alimentacion',this)">
      🍎 Alimentación
    </button>
  </div>

  <!-- Hero dinámico -->
  <div class="rec-hero general" id="rec-hero" data-emoji="🌟">
    <h2 id="hero-titulo">Recomendaciones para tu bienestar</h2>
    <p id="hero-desc">Basadas en tus hábitos reales de la última semana.</p>
    <div class="rec-hero-stats" id="hero-stats">
      <div class="rhs"><span id="hs-habitos">—</span><p>Hábitos semana</p></div>
      <div class="rhs"><span id="hs-racha">—</span><p>Días de racha</p></div>
      <div class="rhs"><span id="hs-nivel">—</span><p>Nivel actual</p></div>
    </div>
  </div>

  <!-- Grid de recomendaciones -->
  <div class="rec-grid" id="rec-grid">
    <p style="color:#aaa;font-size:.85rem">Cargando recomendaciones...</p>
  </div>

  <!-- Plan semanal -->
  <div class="plan-card">
    <h3>📅 Tu plan para esta semana</h3>
    <div class="plan-grid" id="plan-semanal"></div>
  </div>

  <!-- Tips científicos -->
  <div class="tips-card">
    <h3>🔬 Tips basados en evidencia científica</h3>
    <div class="tips-carousel" id="tips-carousel"></div>
  </div>

  <!-- Metas sugeridas -->
  <div class="metas-card">
    <h3>🎯 Metas sugeridas para ti</h3>
    <div id="metas-sugeridas"></div>
  </div>

</div>

<script>
const token = localStorage.getItem('token');
if (!token) window.location.href = '/MiSaludPlus/pages/login.php';

// ─── Base de conocimiento de recomendaciones ──────────
const RECOMENDACIONES = {
  hidratacion: {
    hero: { clase:'hidratacion', emoji:'💧', titulo:'Hidratación óptima', desc:'El agua es esencial para todas las funciones del cuerpo. Mantente bien hidratado.' },
    recs: [
      { ico:'💧', titulo:'Regla de los 8 vasos', msg:'Beber al menos 2 litros (8 vasos) de agua al día mantiene tus riñones, piel y energía en óptimas condiciones.', nivel:'basico', accion:'Lleva una botella de 500ml y llénala 4 veces al día' },
      { ico:'🌅', titulo:'Agua al despertar', msg:'Tomar un vaso de agua en ayunas activa el metabolismo, elimina toxinas y mejora la digestión en un 24%.', nivel:'basico', accion:'Deja un vaso de agua en tu mesita de noche' },
      { ico:'🍋', titulo:'Agua con limón por la mañana', msg:'El agua tibia con limón aporta vitamina C, alcaliniza el cuerpo y estimula el sistema digestivo desde temprano.', nivel:'intermedio', accion:'Exprima medio limón en agua tibia cada mañana' },
      { ico:'📱', titulo:'Usa recordatorios', msg:'Las personas que usan recordatorios de hidratación toman un 40% más de agua al día según estudios de comportamiento.', nivel:'basico', accion:'Activa los recordatorios de agua en MiSaludPlus+' },
      { ico:'🥦', titulo:'Hidratación a través de alimentos', msg:'El 20% de tu hidratación diaria puede venir de frutas y verduras. Pepino, sandía y lechuga tienen más del 90% de agua.', nivel:'intermedio', accion:'Incluye una fruta o verdura con alto contenido de agua en cada comida' },
      { ico:'🏃', titulo:'Hidratación durante el ejercicio', msg:'Debes tomar 200ml de agua cada 20 minutos durante actividad física para compensar la pérdida por sudoración.', nivel:'avanzado', accion:'Siempre lleva agua a tus sesiones de ejercicio' },
    ]
  },
  ejercicio: {
    hero: { clase:'ejercicio', emoji:'🏃', titulo:'Actividad física saludable', desc:'El ejercicio regular reduce el riesgo de enfermedades crónicas hasta en un 50%.' },
    recs: [
      { ico:'🚶', titulo:'150 minutos semanales', msg:'La OMS recomienda 150 minutos de actividad moderada por semana. Con 30 minutos diarios de lunes a viernes lo logras.', nivel:'basico', accion:'Programa 3 sesiones de 30 minutos esta semana' },
      { ico:'💪', titulo:'Combina cardio y fuerza', msg:'La combinación de ejercicio cardiovascular y entrenamiento de fuerza maximiza la quema de grasa y el desarrollo muscular.', nivel:'intermedio', accion:'Alterna días de cardio con días de fuerza' },
      { ico:'🧘', titulo:'No subestimes el estiramiento', msg:'10 minutos de estiramiento antes y después del ejercicio reduce el riesgo de lesiones en un 61% y mejora la flexibilidad.', nivel:'basico', accion:'Agrega 5 minutos de estiramiento al inicio y al final' },
      { ico:'🛗', titulo:'El movimiento cotidiano cuenta', msg:'Subir escaleras, caminar al trabajo o limpiar la casa suma actividad física. Cada 1000 pasos extra reduce el riesgo cardiovascular un 4%.', nivel:'basico', accion:'Usa las escaleras en lugar del ascensor esta semana' },
      { ico:'😴', titulo:'El descanso es parte del entrenamiento', msg:'Los músculos crecen y se recuperan durante el descanso, no durante el ejercicio. Sin descanso, no hay progreso.', nivel:'intermedio', accion:'Programa al menos 1 día de descanso activo por semana' },
      { ico:'🎵', titulo:'Música para rendir más', msg:'Escuchar música durante el ejercicio aumenta el rendimiento hasta un 15% y reduce la percepción del esfuerzo según estudios.', nivel:'basico', accion:'Crea una playlist motivadora para tu próxima sesión' },
    ]
  },
  sueno: {
    hero: { clase:'sueno', emoji:'😴', titulo:'Sueño reparador', desc:'Dormir bien es tan importante como comer sano y hacer ejercicio.' },
    recs: [
      { ico:'⏰', titulo:'Horario consistente de sueño', msg:'Acostarse y levantarse a la misma hora todos los días, incluso los fines de semana, regula tu reloj biológico y mejora la calidad del sueño.', nivel:'basico', accion:'Elige tu hora de acostarte y cúmplela esta semana' },
      { ico:'📵', titulo:'Sin pantallas 1 hora antes', msg:'La luz azul de las pantallas suprime la melatonina hasta en un 50%, retrasando el sueño hasta 3 horas. Apaga dispositivos antes de dormir.', nivel:'basico', accion:'Activa el modo nocturno en tu teléfono a las 9pm' },
      { ico:'🌡️', titulo:'Temperatura ideal: 18-20°C', msg:'Dormir en un ambiente fresco (18-20°C) mejora la calidad del sueño porque el cuerpo necesita bajar su temperatura para dormir profundo.', nivel:'intermedio', accion:'Ventila tu habitación 30 minutos antes de dormir' },
      { ico:'☕', titulo:'Cafeína: corta antes de las 2pm', msg:'La cafeína tiene una vida media de 5-7 horas. Un café a las 3pm puede afectar tu sueño a las 10pm. Evita cafeína después del mediodía.', nivel:'basico', accion:'Cambia el café de la tarde por una infusión de manzanilla' },
      { ico:'🧘', titulo:'Rutina de relajación', msg:'Una rutina de 10 minutos antes de dormir (respiración profunda, meditación o lectura) reduce el tiempo para conciliar el sueño en un 37%.', nivel:'intermedio', accion:'Prueba 4 respiraciones profundas antes de acostarte' },
      { ico:'🌙', titulo:'7-9 horas es el estándar adulto', msg:'Dormir menos de 7 horas por noche aumenta el riesgo de obesidad (23%), diabetes (48%) y enfermedades cardiovasculares (62%) según estudios longitudinales.', nivel:'avanzado', accion:'Registra tus horas de sueño esta semana en MiSaludPlus+' },
    ]
  },
  alimentacion: {
    hero: { clase:'alimentacion', emoji:'🍎', titulo:'Alimentación saludable', desc:'Una dieta equilibrada es la base de una vida saludable y con energía.' },
    recs: [
      { ico:'🥗', titulo:'Llena la mitad del plato con verduras', msg:'El método del plato saludable Harvard sugiere: 1/2 verduras y frutas, 1/4 proteínas, 1/4 carbohidratos integrales.', nivel:'basico', accion:'En tu próxima comida, sirve verduras antes de lo demás' },
      { ico:'🌾', titulo:'Carbohidratos integrales vs refinados', msg:'Los carbohidratos integrales liberan energía gradualmente, manteniendo estable el azúcar en sangre y la saciedad por más tiempo.', nivel:'intermedio', accion:'Cambia pan blanco por integral esta semana' },
      { ico:'🥚', titulo:'Proteína en cada comida', msg:'Incluir 20-30g de proteína en cada comida aumenta la saciedad, mantiene la masa muscular y acelera el metabolismo hasta un 15-30%.', nivel:'intermedio', accion:'Agrega huevo, pollo, legumbres o tofu a cada comida' },
      { ico:'🚫', titulo:'Reduce el azúcar procesado', msg:'La OMS recomienda que el azúcar añadido represente menos del 5% de las calorías diarias. El exceso está vinculado a obesidad, diabetes y caries.', nivel:'basico', accion:'Reemplaza una bebida azucarada por agua con frutas hoy' },
      { ico:'🫐', titulo:'Poder de los antioxidantes', msg:'Frutas y verduras de colores intensos (berries, espinaca, zanahoria) contienen antioxidantes que protegen las células del daño oxidativo.', nivel:'intermedio', accion:'Añade una fruta de color intenso a tu desayuno' },
      { ico:'⏳', titulo:'Come despacio y conscientemente', msg:'Comer despacio (20+ minutos por comida) permite que las hormonas de saciedad lleguen al cerebro, reduciendo el consumo calórico hasta un 20%.', nivel:'basico', accion:'Deja el tenedor entre cada bocado en tu próxima comida' },
    ]
  },
  general: {
    hero: { clase:'general', emoji:'🌟', titulo:'Bienestar integral', desc:'La salud real es el equilibrio entre cuerpo, mente y hábitos cotidianos.' },
    recs: [
      { ico:'☀️', titulo:'Exposición solar matutina', msg:'15-20 minutos de sol por la mañana regula el ritmo circadiano, mejora el sueño, eleva la vitamina D y mejora el estado de ánimo.', nivel:'basico', accion:'Sal a caminar 15 minutos antes de las 10am mañana' },
      { ico:'🤝', titulo:'Las relaciones sociales importan', msg:'Tener conexiones sociales sólidas aumenta la longevidad en un 50% según un metaanálisis de 148 estudios. La soledad es tan dañina como fumar.', nivel:'basico', accion:'Contacta a un amigo o familiar hoy' },
      { ico:'📓', titulo:'Gratitud diaria', msg:'Escribir 3 cosas por las que estás agradecido cada día reduce el cortisol (hormona del estrés) en un 23% y mejora el bienestar emocional.', nivel:'basico', accion:'Escribe 3 gratitudes en tu diario antes de dormir' },
      { ico:'🧠', titulo:'Aprendizaje continuo', msg:'Aprender algo nuevo cada día estimula la neuroplasticidad, creando nuevas conexiones neuronales y reduciendo el riesgo de deterioro cognitivo.', nivel:'intermedio', accion:'Dedica 20 minutos hoy a aprender algo nuevo' },
      { ico:'🌿', titulo:'Tiempo en la naturaleza', msg:'Pasar 120 minutos por semana en la naturaleza está asociado con mejor salud física y mental según un estudio de más de 20.000 personas.', nivel:'basico', accion:'Planifica una caminata en un parque este fin de semana' },
      { ico:'🎯', titulo:'El poder de los hábitos pequeños', msg:'Los hábitos pequeños y consistentes producen cambios exponenciales. Una mejora del 1% diario equivale a ser 37 veces mejor en un año.', nivel:'basico', accion:'Elige UN hábito pequeño para empezar hoy mismo' },
    ]
  }
};

const TIPS = [
  { ico:'🧬', titulo:'Genética y hábitos', txt:'El 50% de tu salud depende de tus hábitos. Solo el 20% es genética. Tus decisiones diarias importan más de lo que crees.', fuente:'Harvard Medical School' },
  { ico:'💧', titulo:'El agua y el cerebro', txt:'Con solo un 2% de deshidratación, tu rendimiento cognitivo puede caer hasta un 20%. Tu cerebro es 73% agua.', fuente:'Journal of Nutrition' },
  { ico:'🏃', titulo:'El ejercicio y el cerebro', txt:'30 minutos de ejercicio aeróbico aumenta el volumen del hipocampo (memoria) y genera nuevas neuronas a cualquier edad.', fuente:'PNAS Journal' },
  { ico:'😴', titulo:'Sueño y memoria', txt:'Durante el sueño profundo, el cerebro consolida los recuerdos del día. Dormir mal reduce la retención de información en un 40%.', fuente:'Nature Neuroscience' },
  { ico:'🥦', titulo:'Microbiota intestinal', txt:'El 90% de la serotonina (hormona de la felicidad) se produce en el intestino. Una dieta rica en fibra mejora tu estado de ánimo.', fuente:'Cell Journal' },
  { ico:'☀️', titulo:'Vitamina D y inmunidad', txt:'El 80% de las personas tiene déficit de vitamina D. 20 minutos de sol diario puede reducir el riesgo de infecciones respiratorias en un 30%.', fuente:'BMJ' },
  { ico:'🧘', titulo:'Meditación y estrés', txt:'8 semanas de meditación mindfulness reducen la amígdala cerebral (centro del miedo y estrés) de forma medible en resonancia magnética.', fuente:'NeuroImage Journal' },
  { ico:'🎵', titulo:'Música y salud', txt:'Escuchar música que te gusta libera dopamina, reduce el cortisol y puede bajar la presión arterial tanto como algunos medicamentos.', fuente:'Frontiers in Psychology' },
];

const PLAN_SEMANA = {
  hidratacion: ['💧 2L agua', '🍋 Agua+limón', '💧 3L agua', '🥒 Verduras agua', '💧 2L agua', '🫐 Frutas', '💧 Hidratación libre'],
  ejercicio:   ['🚶 30min caminar', '💪 Fuerza 20min', '😴 Descanso activo', '🏃 Cardio 30min', '🧘 Yoga 20min', '🚴 Ciclismo', '🌿 Caminata naturaleza'],
  sueno:       ['🌙 Dormir 10:30pm', '📵 Sin pantallas 9pm', '🌡️ Ventilar habitación', '🧘 Meditación 10min', '☕ Sin café 2pm', '🛁 Baño relajante', '💆 Descanso total'],
  alimentacion:['🥗 Verduras 50%', '🌾 Carbos integrales', '🥚 Proteína c/comida', '🚫 Sin azúcar', '🫐 Antioxidantes', '⏳ Comer despacio', '🎉 Comida libre'],
  general:     ['☀️ Sol mañana', '📓 3 gratitudes', '🤝 Contactar amigo', '🧠 Aprender algo', '🌿 Salir al parque', '🎯 Revisar hábitos', '🌟 Celebrar logros'],
};

let categoriaActual = 'general';

// ─── Mostrar categoría ────────────────────────────────
function mostrarCategoria(cat, btn) {
  categoriaActual = cat;
  document.querySelectorAll('.ctab').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
  renderHero(cat);
  renderRecomendaciones(cat);
  renderPlan(cat);
}

// ─── Hero ─────────────────────────────────────────────
function renderHero(cat) {
  const h   = RECOMENDACIONES[cat]?.hero || RECOMENDACIONES.general.hero;
  const div = document.getElementById('rec-hero');
  div.className   = `rec-hero ${h.clase}`;
  div.dataset.emoji = h.emoji;
  document.getElementById('hero-titulo').textContent = h.titulo;
  document.getElementById('hero-desc').textContent   = h.desc;
}

// ─── Recomendaciones ──────────────────────────────────
function renderRecomendaciones(cat) {
  const recs = RECOMENDACIONES[cat]?.recs || RECOMENDACIONES.general.recs;
  const grid = document.getElementById('rec-grid');
  const colores = { hidratacion:'#3498db', ejercicio:'#2ecc71', sueno:'#9b59b6', alimentacion:'#e67e22', general:'#2ecc71' };
  const color   = colores[cat] || '#2ecc71';

  grid.innerHTML = recs.map((r,i)=>`
    <div class="rec-card"
         style="border-left-color:${color};animation:fadeIn .4s ease ${i*0.1}s both">
      <div class="rc-top">
        <span class="rc-ico">${r.ico}</span>
        <div>
          <div class="rc-titulo">${r.titulo}</div>
          <div class="rc-msg">${r.msg}</div>
          <span class="rc-nivel nivel-${r.nivel}">
            ${r.nivel==='basico'?'🟢 Básico':r.nivel==='intermedio'?'🟡 Intermedio':'🔴 Avanzado'}
          </span>
        </div>
      </div>
      <div class="rc-accion">${r.accion}</div>
    </div>`).join('');
}

// ─── Plan semanal ─────────────────────────────────────
function renderPlan(cat) {
  const plan  = PLAN_SEMANA[cat] || PLAN_SEMANA.general;
  const hoy   = new Date().getDay();
  const dias  = ['Dom','Lun','Mar','Mié','Jue','Vie','Sáb'];
  const cont  = document.getElementById('plan-semanal');
  const completados = JSON.parse(localStorage.getItem('plan_'+cat)||'[]');

  cont.innerHTML = plan.map((tarea,i)=>`
    <div class="plan-dia ${i===hoy?'hoy':''} ${completados.includes(i)?'completado':''}"
         onclick="togglePlan(${i},'${cat}')" style="cursor:pointer">
      <div class="pd-nombre">${dias[i]}</div>
      <div class="pd-ico">${tarea.split(' ')[0]}</div>
      <div class="pd-tarea">${tarea.split(' ').slice(1).join(' ')}</div>
      <div class="pd-check">✓</div>
    </div>`).join('');
}

function togglePlan(dia, cat) {
  const key  = 'plan_'+cat;
  const comp = JSON.parse(localStorage.getItem(key)||'[]');
  const idx  = comp.indexOf(dia);
  if (idx>=0) comp.splice(idx,1);
  else comp.push(dia);
  localStorage.setItem(key, JSON.stringify(comp));
  renderPlan(cat);
}

// ─── Tips ─────────────────────────────────────────────
function renderTips() {
  const cont = document.getElementById('tips-carousel');
  cont.innerHTML = TIPS.map(t=>`
    <div class="tip-item">
      <div class="tip-ico">${t.ico}</div>
      <div class="tip-titulo">${t.titulo}</div>
      <div class="tip-txt">${t.txt}</div>
      <div class="tip-fuente">Fuente: ${t.fuente}</div>
    </div>`).join('');
}

// ─── Metas sugeridas ──────────────────────────────────
async function renderMetas() {
  const metas = [
    { ico:'💧', titulo:'Tomar 2L de agua diarios', desc:'Objetivo recomendado por la OMS', meta:2, actual:0, unidad:'litros' },
    { ico:'🏃', titulo:'30 min de ejercicio al día', desc:'5 días a la semana como mínimo', meta:5, actual:0, unidad:'sesiones/semana' },
    { ico:'😴', titulo:'Dormir 8 horas cada noche', desc:'Rango óptimo para adultos: 7-9h', meta:7, actual:0, unidad:'días registrados' },
    { ico:'🍎', titulo:'3 comidas saludables al día', desc:'Desayuno, almuerzo y cena balanceados', meta:21, actual:0, unidad:'registros/semana' },
  ];

  try {
    const res  = await fetch('/MiSaludPlus/api/dashboard/resumen.php',{
      headers:{'Authorization':'Bearer '+token}
    });
    const data = await res.json();
    if (data.porCategoria) {
      data.porCategoria.forEach(c => {
        if(c.nombre==='Hidratación') metas[0].actual = Math.min(parseInt(c.total)||0, metas[0].meta);
        if(c.nombre==='Ejercicio')   metas[1].actual = Math.min(parseInt(c.total)||0, metas[1].meta);
        if(c.nombre==='Descanso')    metas[2].actual = Math.min(parseInt(c.total)||0, metas[2].meta);
        if(c.nombre==='Alimentación')metas[3].actual = Math.min(parseInt(c.total)||0, metas[3].meta);
      });
    }
  } catch(e){}

  const cont = document.getElementById('metas-sugeridas');
  cont.innerHTML = metas.map(m=>{
    const pct = Math.round(m.actual/m.meta*100);
    return `
      <div class="meta-item">
        <span class="mi-ico">${m.ico}</span>
        <div class="mi-info">
          <strong>${m.titulo}</strong>
          <small>${m.desc}</small>
        </div>
        <div class="mi-prog">
          <div class="mi-pct">${pct}%</div>
          <div class="mi-bar">
            <div class="mi-fill" style="width:${pct}%"></div>
          </div>
          <div style="font-size:0.62rem;color:#aaa;margin-top:2px;text-align:right">
            ${m.actual}/${m.meta} ${m.unidad}
          </div>
        </div>
        <button class="btn-aplicar"
                onclick="window.location.href='/MiSaludPlus/pages/habitos.php'">
          + Registrar
        </button>
      </div>`;
  }).join('');
}

// ─── Cargar datos del usuario ─────────────────────────
async function cargarDatos() {
  try {
    const res  = await fetch('/MiSaludPlus/api/dashboard/resumen.php',{
      headers:{'Authorization':'Bearer '+token}
    });
    const data = await res.json();
    document.getElementById('hs-habitos').textContent = data.totalHabitos || '0';
    document.getElementById('hs-racha').textContent   = (data.racha||0)+' 🔥';

    const res2 = await fetch('/MiSaludPlus/api/gamificacion/resumen.php',{
      headers:{'Authorization':'Bearer '+token}
    });
    const g = await res2.json();
    document.getElementById('hs-nivel').textContent   =
      (g.nivelActual?.icono||'🌱')+' '+(g.nivelActual?.nombre||'Principiante');
  } catch(e){}
}

// ─── Init ──────────────────────────────────────────────
renderRecomendaciones('general');
renderTips();
renderPlan('general');
renderMetas();
cargarDatos();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>