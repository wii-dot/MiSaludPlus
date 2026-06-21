<?php include __DIR__ . '/../includes/header.php'; ?>
<style>
*{box-sizing:border-box}
body{background:#eef2f7;font-family:'Segoe UI',sans-serif}
nav{display:none}
.wrap{max-width:900px;margin:0 auto;padding:28px 20px}
.top-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px}
.top-bar h1{font-size:1.7rem;font-weight:700;color:#1a1a2e}
.back-btn{background:#fff;border:none;border-radius:12px;padding:8px 16px;font-size:0.85rem;color:#555;text-decoration:none;display:flex;align-items:center;gap:6px}

/* Secciones */
.seccion{background:#fff;border-radius:20px;padding:22px;margin-bottom:16px}
.sec-header{display:flex;align-items:center;gap:10px;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid #f0f0f0}
.sec-ico{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
.sec-titulo{font-size:0.95rem;font-weight:600;color:#1a1a2e}
.sec-desc{font-size:0.75rem;color:#aaa;margin-top:1px}

/* Items de configuración */
.cfg-item{display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:.5px solid #f5f5f5}
.cfg-item:last-child{border-bottom:none}
.cfg-ico{font-size:1.2rem;width:28px;text-align:center;flex-shrink:0}
.cfg-info{flex:1}
.cfg-info strong{font-size:0.88rem;color:#1a1a2e;display:block;margin-bottom:2px}
.cfg-info small{font-size:0.74rem;color:#aaa}
.cfg-control{flex-shrink:0}

/* Toggle */
.tog{position:relative;width:42px;height:23px}
.tog input{opacity:0;width:0;height:0;position:absolute}
.tog-sl{position:absolute;inset:0;background:#ddd;border-radius:23px;cursor:pointer;transition:.3s}
.tog-sl::before{content:'';position:absolute;width:17px;height:17px;left:3px;top:3px;background:#fff;border-radius:50%;transition:.3s}
.tog input:checked ~ .tog-sl{background:#2ecc71}
.tog input:checked ~ .tog-sl::before{transform:translateX(19px)}

/* Select inline */
.cfg-select{border:1.5px solid #e0e0e0;border-radius:8px;padding:6px 10px;font-size:0.82rem;outline:none;font-family:inherit;color:#1a1a2e;background:#fff;cursor:pointer}
.cfg-select:focus{border-color:#2ecc71}

/* Input inline */
.cfg-input{border:1.5px solid #e0e0e0;border-radius:8px;padding:6px 10px;font-size:0.82rem;outline:none;font-family:inherit;color:#1a1a2e;width:80px;text-align:center}
.cfg-input:focus{border-color:#2ecc71}

/* Botones de acción */
.btn-accion{padding:6px 14px;border-radius:8px;border:none;font-size:0.78rem;cursor:pointer;font-family:inherit;transition:.2s;font-weight:500}
.btn-verde{background:#d4f0e8;color:#0f6e56}
.btn-verde:hover{background:#2ecc71;color:#fff}
.btn-rojo{background:#fde8e8;color:#c0392b}
.btn-rojo:hover{background:#e74c3c;color:#fff}
.btn-gris{background:#f0f0f0;color:#555}
.btn-gris:hover{background:#ddd}
.btn-azul{background:#daeeff;color:#1a5276}
.btn-azul:hover{background:#3498db;color:#fff}

/* Danger zone */
.danger-zone{border:1.5px solid #fde8e8;border-radius:20px;padding:22px;margin-bottom:16px}
.danger-zone .sec-header{border-bottom-color:#fde8e8}
.dz-item{display:flex;align-items:center;gap:14px;padding:12px;border-radius:12px;background:#fff8f8;margin-bottom:8px}
.dz-item:last-child{margin-bottom:0}
.dz-info{flex:1}
.dz-info strong{font-size:0.88rem;color:#c0392b;display:block;margin-bottom:2px}
.dz-info small{font-size:0.74rem;color:#aaa}

/* Info de cuenta */
.cuenta-info{display:grid;grid-template-columns:auto 1fr;gap:12px;align-items:center;margin-bottom:16px}
.ci-avatar{width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#2ecc71,#1a7a4a);display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:700;color:#fff}
.ci-datos strong{font-size:1rem;color:#1a1a2e;display:block}
.ci-datos span{font-size:0.82rem;color:#888}
.ci-badge{display:inline-flex;align-items:center;gap:4px;background:#d4f0e8;color:#0f6e56;padding:3px 8px;border-radius:20px;font-size:0.72rem;font-weight:600;margin-top:4px}

/* Progreso de completado del perfil */
.perfil-prog{background:#f8f8f8;border-radius:12px;padding:14px;margin-top:12px}
.pp-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px}
.pp-top span{font-size:0.8rem;color:#888}
.pp-top strong{font-size:0.88rem;color:#1a1a2e}
.pp-bar{height:6px;background:#e0e0e0;border-radius:3px;overflow:hidden;margin-bottom:8px}
.pp-fill{height:100%;background:#2ecc71;border-radius:3px;transition:width 1s ease}
.pp-items{display:flex;gap:6px;flex-wrap:wrap}
.pp-item{font-size:0.7rem;padding:3px 8px;border-radius:20px}
.pp-ok{background:#d4f0e8;color:#0f6e56}
.pp-no{background:#f0f0f0;color:#888}

/* Tema de color */
.temas{display:flex;gap:8px;flex-wrap:wrap}
.tema-btn{width:32px;height:32px;border-radius:50%;border:3px solid transparent;cursor:pointer;transition:.2s}
.tema-btn.activo{border-color:#1a1a2e;transform:scale(1.15)}
.tema-btn:hover{transform:scale(1.1)}

/* Msg */
.msg-cfg{padding:10px 14px;border-radius:10px;margin-top:10px;font-size:0.85rem;display:none}
.msg-cfg.ok{background:#d4edda;color:#155724;display:block}
.msg-cfg.err{background:#f8d7da;color:#721c24;display:block}

/* Modal confirmación */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;display:none;align-items:center;justify-content:center}
.modal-overlay.show{display:flex}
.modal-box{background:#fff;border-radius:20px;padding:28px;max-width:400px;width:90%;text-align:center}
.modal-ico{font-size:3rem;margin-bottom:12px}
.modal-titulo{font-size:1.1rem;font-weight:700;color:#1a1a2e;margin-bottom:8px}
.modal-msg{font-size:0.85rem;color:#666;margin-bottom:20px;line-height:1.5}
.modal-btns{display:flex;gap:10px;justify-content:center}
.modal-input{width:100%;border:1.5px solid #e0e0e0;border-radius:10px;padding:10px;font-size:0.88rem;margin-bottom:14px;outline:none;font-family:inherit}
.modal-input:focus{border-color:#e74c3c}
</style>

<!-- Modal de confirmación -->
<div class="modal-overlay" id="modal">
  <div class="modal-box">
    <div class="modal-ico" id="modal-ico">⚠️</div>
    <div class="modal-titulo" id="modal-titulo">¿Confirmar acción?</div>
    <div class="modal-msg" id="modal-msg">Esta acción no se puede deshacer.</div>
    <input type="text" class="modal-input" id="modal-input"
           placeholder="Escribe tu contraseña para confirmar"
           style="display:none">
    <div class="modal-btns">
      <button class="btn-accion btn-gris" onclick="cerrarModal()">
        Cancelar
      </button>
      <button class="btn-accion btn-rojo" id="modal-confirmar">
        Confirmar
      </button>
    </div>
  </div>
</div>

<div class="wrap">
  <div class="top-bar">
    <h1>⚙️ Configuración</h1>
    <a href="/MiSaludPlus/pages/dashboard.php" class="back-btn">← Dashboard</a>
  </div>

  <!-- Información de cuenta -->
  <div class="seccion">
    <div class="sec-header">
      <div class="sec-ico" style="background:#d4f0e8">👤</div>
      <div>
        <div class="sec-titulo">Mi cuenta</div>
        <div class="sec-desc">Información de tu perfil en MiSaludPlus+</div>
      </div>
    </div>

    <div class="cuenta-info">
      <div class="ci-avatar" id="cfg-avatar">?</div>
      <div class="ci-datos">
        <strong id="cfg-nombre">Cargando...</strong>
        <span id="cfg-email">—</span>
        <div class="ci-badge" id="cfg-nivel">🌱 Principiante</div>
      </div>
    </div>

    <div class="perfil-prog">
      <div class="pp-top">
        <span>Perfil completado</span>
        <strong id="pp-pct">0%</strong>
      </div>
      <div class="pp-bar">
        <div class="pp-fill" id="pp-fill" style="width:0%"></div>
      </div>
      <div class="pp-items" id="pp-items"></div>
    </div>

    <div style="margin-top:14px">
      <div class="cfg-item">
        <span class="cfg-ico">✏️</span>
        <div class="cfg-info">
          <strong>Editar perfil</strong>
          <small>Nombre, edad, peso, altura y objetivos</small>
        </div>
        <a href="/MiSaludPlus/pages/perfil.php"
           class="btn-accion btn-verde">Editar</a>
      </div>
      <div class="cfg-item">
        <span class="cfg-ico">🔑</span>
        <div class="cfg-info">
          <strong>Cambiar contraseña</strong>
          <small>Actualiza tu contraseña de acceso</small>
        </div>
        <button class="btn-accion btn-azul"
                onclick="mostrarCambioPassword()">Cambiar</button>
      </div>
    </div>

    <!-- Cambio de contraseña (oculto) -->
    <div id="form-password" style="display:none;margin-top:14px;padding:14px;background:#f8f8f8;border-radius:12px">
      <div style="margin-bottom:10px">
        <label style="font-size:0.8rem;font-weight:600;color:#555;display:block;margin-bottom:4px">Contraseña actual</label>
        <input type="password" id="pwd-actual"
               style="width:100%;border:1.5px solid #e0e0e0;border-radius:8px;padding:8px 12px;font-size:0.85rem;outline:none;font-family:inherit;margin:0"
               placeholder="••••••••">
      </div>
      <div style="margin-bottom:10px">
        <label style="font-size:0.8rem;font-weight:600;color:#555;display:block;margin-bottom:4px">Nueva contraseña</label>
        <input type="password" id="pwd-nueva"
               style="width:100%;border:1.5px solid #e0e0e0;border-radius:8px;padding:8px 12px;font-size:0.85rem;outline:none;font-family:inherit;margin:0"
               placeholder="Mínimo 6 caracteres">
      </div>
      <div style="margin-bottom:12px">
        <label style="font-size:0.8rem;font-weight:600;color:#555;display:block;margin-bottom:4px">Confirmar nueva contraseña</label>
        <input type="password" id="pwd-confirmar"
               style="width:100%;border:1.5px solid #e0e0e0;border-radius:8px;padding:8px 12px;font-size:0.85rem;outline:none;font-family:inherit;margin:0"
               placeholder="Repite la nueva contraseña">
      </div>
      <div style="display:flex;gap:8px">
        <button class="btn-accion btn-verde" onclick="cambiarPassword()">
          Guardar contraseña
        </button>
        <button class="btn-accion btn-gris"
                onclick="document.getElementById('form-password').style.display='none'">
          Cancelar
        </button>
      </div>
      <div class="msg-cfg" id="msg-pwd"></div>
    </div>
  </div>

  <!-- Apariencia -->
  <div class="seccion">
    <div class="sec-header">
      <div class="sec-ico" style="background:#daeeff">🎨</div>
      <div>
        <div class="sec-titulo">Apariencia</div>
        <div class="sec-desc">Personaliza cómo se ve MiSaludPlus+</div>
      </div>
    </div>

    <div class="cfg-item">
      <span class="cfg-ico">🌙</span>
      <div class="cfg-info">
        <strong>Modo oscuro</strong>
        <small>Cambia a tema oscuro para reducir el cansancio visual</small>
      </div>
      <label class="tog">
        <input type="checkbox" id="tog-oscuro"
               onchange="toggleModoOscuro(this.checked)">
        <span class="tog-sl"></span>
      </label>
    </div>

    <div class="cfg-item">
      <span class="cfg-ico">🎨</span>
      <div class="cfg-info">
        <strong>Color principal</strong>
        <small>Elige el color de acento de la plataforma</small>
      </div>
      <div class="temas" id="temas">
        <div class="tema-btn activo" style="background:#2ecc71"
             onclick="setTema('#2ecc71',this)" title="Verde"></div>
        <div class="tema-btn" style="background:#3498db"
             onclick="setTema('#3498db',this)" title="Azul"></div>
        <div class="tema-btn" style="background:#9b59b6"
             onclick="setTema('#9b59b6',this)" title="Morado"></div>
        <div class="tema-btn" style="background:#e67e22"
             onclick="setTema('#e67e22',this)" title="Naranja"></div>
        <div class="tema-btn" style="background:#e74c3c"
             onclick="setTema('#e74c3c',this)" title="Rojo"></div>
        <div class="tema-btn" style="background:#1abc9c"
             onclick="setTema('#1abc9c',this)" title="Turquesa"></div>
      </div>
    </div>

    <div class="cfg-item">
      <span class="cfg-ico">🔤</span>
      <div class="cfg-info">
        <strong>Tamaño de texto</strong>
        <small>Ajusta el tamaño de la fuente en toda la plataforma</small>
      </div>
      <select class="cfg-select" id="sel-fuente"
              onchange="setFuente(this.value)">
        <option value="14">Pequeño</option>
        <option value="16" selected>Normal</option>
        <option value="18">Grande</option>
        <option value="20">Muy grande</option>
      </select>
    </div>

  </div>

  <!-- Notificaciones -->
  <div class="seccion">
    <div class="sec-header">
      <div class="sec-ico" style="background:#fdebd0">🔔</div>
      <div>
        <div class="sec-titulo">Notificaciones</div>
        <div class="sec-desc">Controla qué alertas recibes y cuándo</div>
      </div>
    </div>

    <div class="cfg-item">
      <span class="cfg-ico">🔔</span>
      <div class="cfg-info">
        <strong>Notificaciones push</strong>
        <small>Alertas del navegador aunque no estés en la página</small>
      </div>
      <label class="tog">
        <input type="checkbox" id="tog-push"
               onchange="toggleNotifPush(this.checked)">
        <span class="tog-sl"></span>
      </label>
    </div>

    <div class="cfg-item">
      <span class="cfg-ico">💧</span>
      <div class="cfg-info">
        <strong>Recordatorio de agua</strong>
        <small>Alerta para tomar agua durante el día</small>
      </div>
      <label class="tog">
        <input type="checkbox" id="tog-agua" checked
               onchange="guardarPref('notif_agua',this.checked)">
        <span class="tog-sl"></span>
      </label>
    </div>

    <div class="cfg-item">
      <span class="cfg-ico">🏃</span>
      <div class="cfg-info">
        <strong>Recordatorio de ejercicio</strong>
        <small>Alerta diaria para no olvidar entrenar</small>
      </div>
      <label class="tog">
        <input type="checkbox" id="tog-ej" checked
               onchange="guardarPref('notif_ejercicio',this.checked)">
        <span class="tog-sl"></span>
      </label>
    </div>

    <div class="cfg-item">
      <span class="cfg-ico">😴</span>
      <div class="cfg-info">
        <strong>Recordatorio de sueño</strong>
        <small>Alerta cuando sea hora de dormir</small>
      </div>
      <label class="tog">
        <input type="checkbox" id="tog-sueno"
               onchange="guardarPref('notif_sueno',this.checked)">
        <span class="tog-sl"></span>
      </label>
    </div>

    <div class="cfg-item">
      <span class="cfg-ico">🏆</span>
      <div class="cfg-info">
        <strong>Alertas de logros</strong>
        <small>Notificación al desbloquear insignias o subir de nivel</small>
      </div>
      <label class="tog">
        <input type="checkbox" id="tog-logros" checked
               onchange="guardarPref('notif_logros',this.checked)">
        <span class="tog-sl"></span>
      </label>
    </div>

    <div style="margin-top:12px">
      <a href="/MiSaludPlus/pages/recordatorios.php"
         class="btn-accion btn-azul">
        Configurar horarios →
      </a>
    </div>
  </div>

  <!-- Privacidad -->
  <div class="seccion">
    <div class="sec-header">
      <div class="sec-ico" style="background:#ede8ff">🔒</div>
      <div>
        <div class="sec-titulo">Privacidad y datos</div>
        <div class="sec-desc">Controla quién ve tu información</div>
      </div>
    </div>

    <div class="cfg-item">
      <span class="cfg-ico">👥</span>
      <div class="cfg-info">
        <strong>Perfil público en ranking</strong>
        <small>Permite que otros usuarios vean tu posición en el ranking</small>
      </div>
      <label class="tog">
        <input type="checkbox" id="tog-ranking" checked
               onchange="guardarPref('perfil_publico',this.checked)">
        <span class="tog-sl"></span>
      </label>
    </div>

    <div class="cfg-item">
      <span class="cfg-ico">📢</span>
      <div class="cfg-info">
        <strong>Compartir en el feed</strong>
        <small>Permite que tus logros aparezcan en el feed de la comunidad</small>
      </div>
      <label class="tog">
        <input type="checkbox" id="tog-feed" checked
               onchange="guardarPref('compartir_feed',this.checked)">
        <span class="tog-sl"></span>
      </label>
    </div>

    <div class="cfg-item">
      <span class="cfg-ico">📊</span>
      <div class="cfg-info">
        <strong>Exportar mis datos</strong>
        <small>Descarga todos tus datos en formato JSON</small>
      </div>
      <button class="btn-accion btn-azul"
              onclick="exportarDatos()">Exportar</button>
    </div>
  </div>

  <!-- Meta diaria -->
  <div class="seccion">
    <div class="sec-header">
      <div class="sec-ico" style="background:#d4f0e8">🎯</div>
      <div>
        <div class="sec-titulo">Metas y objetivos</div>
        <div class="sec-desc">Ajusta tus metas diarias de hábitos</div>
      </div>
    </div>

    <div class="cfg-item">
      <span class="cfg-ico">📋</span>
      <div class="cfg-info">
        <strong>Meta diaria de hábitos</strong>
        <small>Número de hábitos que quieres registrar cada día</small>
      </div>
      <input type="number" class="cfg-input" id="meta-habitos"
             value="4" min="1" max="20"
             onchange="guardarMetaDiaria(this.value)">
    </div>

    <div class="cfg-item">
      <span class="cfg-ico">🍅</span>
      <div class="cfg-info">
        <strong>Meta diaria de Pomodoros</strong>
        <small>Cuántos pomodoros quieres completar por día</small>
      </div>
      <input type="number" class="cfg-input" id="meta-pomodoros"
             value="8" min="1" max="20"
             onchange="guardarPref('meta_pomodoros',this.value)">
    </div>

    <div class="cfg-item">
      <span class="cfg-ico">💧</span>
      <div class="cfg-info">
        <strong>Meta de agua diaria</strong>
        <small>Litros de agua que quieres tomar al día</small>
      </div>
      <div style="display:flex;align-items:center;gap:6px">
        <input type="number" class="cfg-input" id="meta-agua"
               value="2" min="0.5" max="10" step="0.5"
               onchange="guardarPref('meta_agua',this.value)">
        <span style="font-size:0.78rem;color:#888">L</span>
      </div>
    </div>
  </div>

  <!-- Zona de peligro -->
  <div class="danger-zone">
    <div class="sec-header">
      <div class="sec-ico" style="background:#fde8e8">⚠️</div>
      <div>
        <div class="sec-titulo" style="color:#c0392b">Zona de peligro</div>
        <div class="sec-desc">Acciones irreversibles sobre tu cuenta</div>
      </div>
    </div>

    <div class="dz-item">
      <span style="font-size:1.2rem">🗑️</span>
      <div class="dz-info">
        <strong>Eliminar todos mis hábitos</strong>
        <small>Borra permanentemente todos tus registros de hábitos</small>
      </div>
      <button class="btn-accion btn-rojo"
              onclick="confirmarAccion('habitos')">
        Eliminar hábitos
      </button>
    </div>

    <div class="dz-item">
      <strong>
      <div class="dz-item">
        <span style="font-size:1.2rem">🔄</span>
        <div class="dz-info">
          <strong>Reiniciar gamificación</strong>
          <small>Resetea tus puntos, insignias y nivel a cero</small>
        </div>
        <button class="btn-accion btn-rojo"
                onclick="confirmarAccion('gamificacion')">
          Reiniciar
        </button>
      </div>

      <div class="dz-item">
        <span style="font-size:1.2rem">💀</span>
        <div class="dz-info">
          <strong>Eliminar mi cuenta</strong>
          <small>Borra permanentemente tu cuenta y todos tus datos</small>
        </div>
        <button class="btn-accion btn-rojo"
                onclick="confirmarAccion('cuenta')">
          Eliminar cuenta
        </button>
      </div>
    </strong>
  </div>

  <!-- Acerca de -->
  <div class="seccion">
    <div class="sec-header">
      <div class="sec-ico" style="background:#f0f0f0">ℹ️</div>
      <div>
        <div class="sec-titulo">Acerca de MiSaludPlus+</div>
        <div class="sec-desc">Información sobre la aplicación</div>
      </div>
    </div>
    <div class="cfg-item">
      <span class="cfg-ico">📱</span>
      <div class="cfg-info">
        <strong>Versión</strong>
        <small>MiSaludPlus+ v2.0.0</small>
      </div>
    </div>
    <div class="cfg-item">
      <span class="cfg-ico">🛠️</span>
      <div class="cfg-info">
        <strong>Tecnologías</strong>
        <small>PHP 8.2 · MySQL · JavaScript · Chart.js · Claude Sonnet AI</small>
      </div>
    </div>
    <div class="cfg-item">
      <span class="cfg-ico">📄</span>
      <div class="cfg-info">
        <strong>Desarrollado por</strong>
        <small>Proyecto UNAD — Ingeniería de Sistemas 2025</small>
      </div>
    </div>
    <div class="cfg-item">
      <span class="cfg-ico">💚</span>
      <div class="cfg-info">
        <strong>¿Te gusta MiSaludPlus+?</strong>
        <small>Compártelo con tus amigos y familiares</small>
      </div>
      <button class="btn-accion btn-verde"
              onclick="compartir()">Compartir</button>
    </div>
  </div>

</div>

<script>
const token    = localStorage.getItem('token');
const usuarioL = JSON.parse(localStorage.getItem('usuario')||'{}');
if (!token) window.location.href = '/MiSaludPlus/pages/login.php';

// ─── Cargar datos ─────────────────────────────────────
async function cargar() {
  try {
    const res  = await fetch('/MiSaludPlus/api/perfil/obtener.php',{
      headers:{'Authorization':'Bearer '+token}
    });
    const data = await res.json();
    const u    = data.usuario || {};

    const nombre = u.nombre || 'Usuario';
    document.getElementById('cfg-avatar').textContent =
      nombre.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2);
    document.getElementById('cfg-nombre').textContent = nombre;
    document.getElementById('cfg-email').textContent  = u.email || '—';

    // Nivel
    const res2 = await fetch('/MiSaludPlus/api/gamificacion/resumen.php',{
      headers:{'Authorization':'Bearer '+token}
    });
    const g = await res2.json();
    if (g.nivelActual) {
      document.getElementById('cfg-nivel').textContent =
        (g.nivelActual.icono||'🌱')+' '+(g.nivelActual.nombre||'Principiante');
    }

    // Completado del perfil
    const campos = [
      { key:'nombre',          lbl:'Nombre',    val: u.nombre },
      { key:'email',           lbl:'Email',     val: u.email },
      { key:'edad',            lbl:'Edad',      val: u.edad },
      { key:'peso',            lbl:'Peso',      val: u.peso },
      { key:'altura',          lbl:'Altura',    val: u.altura },
      { key:'genero',          lbl:'Género',    val: u.genero },
      { key:'objetivo',        lbl:'Objetivo',  val: u.objetivo },
      { key:'nivel_actividad', lbl:'Actividad', val: u.nivel_actividad },
    ];
    const completos = campos.filter(c=>c.val).length;
    const pct = Math.round(completos/campos.length*100);
    document.getElementById('pp-pct').textContent  = pct+'%';
    document.getElementById('pp-fill').style.width = pct+'%';
    document.getElementById('pp-items').innerHTML  = campos.map(c=>
      `<span class="pp-item ${c.val?'pp-ok':'pp-no'}">${c.val?'✓':'○'} ${c.lbl}</span>`
    ).join('');

    // Meta diaria
    if (u.meta_habitos_diarios) {
      document.getElementById('meta-habitos').value = u.meta_habitos_diarios;
    }

  } catch(e){ console.error(e); }
}

// ─── Preferencias locales ─────────────────────────────
function cargarPrefs() {
  const prefs = JSON.parse(localStorage.getItem('misaludplus_prefs')||'{}');
  if (prefs.notif_agua      !== undefined) document.getElementById('tog-agua').checked    = prefs.notif_agua;
  if (prefs.notif_ejercicio !== undefined) document.getElementById('tog-ej').checked      = prefs.notif_ejercicio;
  if (prefs.notif_sueno     !== undefined) document.getElementById('tog-sueno').checked   = prefs.notif_sueno;
  if (prefs.notif_logros    !== undefined) document.getElementById('tog-logros').checked  = prefs.notif_logros;
  if (prefs.perfil_publico  !== undefined) document.getElementById('tog-ranking').checked = prefs.perfil_publico;
  if (prefs.compartir_feed  !== undefined) document.getElementById('tog-feed').checked    = prefs.compartir_feed;
  if (prefs.meta_pomodoros)  document.getElementById('meta-pomodoros').value = prefs.meta_pomodoros;
  if (prefs.meta_agua)       document.getElementById('meta-agua').value      = prefs.meta_agua;
  if (prefs.fuente)          document.getElementById('sel-fuente').value     = prefs.fuente;
  if (prefs.tema)            aplicarTema(prefs.tema);
  if (prefs.oscuro)          aplicarOscuro(prefs.oscuro);
  if (prefs.oscuro)          document.getElementById('tog-oscuro').checked   = prefs.oscuro;
  if (Notification.permission==='granted') document.getElementById('tog-push').checked = true;
}

function guardarPref(key, val) {
  const prefs = JSON.parse(localStorage.getItem('misaludplus_prefs')||'{}');
  prefs[key]  = val;
  localStorage.setItem('misaludplus_prefs', JSON.stringify(prefs));
}

// ─── Meta diaria ──────────────────────────────────────
async function guardarMetaDiaria(val) {
  guardarPref('meta_habitos', val);
  await fetch('/MiSaludPlus/api/perfil/actualizar.php',{
    method:'POST',
    headers:{'Content-Type':'application/json','Authorization':'Bearer '+token},
    body: JSON.stringify({meta_habitos_diarios: parseInt(val)})
  });
}

// ─── Cambiar contraseña ───────────────────────────────
function mostrarCambioPassword() {
  const f = document.getElementById('form-password');
  f.style.display = f.style.display==='none' ? 'block' : 'none';
}

async function cambiarPassword() {
  const actual    = document.getElementById('pwd-actual').value;
  const nueva     = document.getElementById('pwd-nueva').value;
  const confirmar = document.getElementById('pwd-confirmar').value;
  const msg       = document.getElementById('msg-pwd');

  if (!actual||!nueva||!confirmar) {
    msg.className='msg-cfg err'; msg.textContent='❌ Completa todos los campos'; return;
  }
  if (nueva !== confirmar) {
    msg.className='msg-cfg err'; msg.textContent='❌ Las contraseñas nuevas no coinciden'; return;
  }
  if (nueva.length < 6) {
    msg.className='msg-cfg err'; msg.textContent='❌ La contraseña debe tener mínimo 6 caracteres'; return;
  }

  const res  = await fetch('/MiSaludPlus/api/perfil/cambiar_password.php',{
    method:'POST',
    headers:{'Content-Type':'application/json','Authorization':'Bearer '+token},
    body: JSON.stringify({password_actual: actual, password_nueva: nueva})
  });
  const data = await res.json();

  if (data.mensaje) {
    msg.className='msg-cfg ok'; msg.textContent='✅ Contraseña actualizada';
    document.getElementById('pwd-actual').value='';
    document.getElementById('pwd-nueva').value='';
    document.getElementById('pwd-confirmar').value='';
  } else {
    msg.className='msg-cfg err'; msg.textContent='❌ '+(data.error||'Error');
  }
}

// ─── Apariencia ───────────────────────────────────────
function setTema(color, btn) {
  document.querySelectorAll('.tema-btn').forEach(b=>b.classList.remove('activo'));
  btn.classList.add('activo');
  aplicarTema(color);
  guardarPref('tema', color);
}

function aplicarTema(color) {
  document.documentElement.style.setProperty('--color-principal', color);
  // Actualizar elementos con el color
  document.querySelectorAll('.nav-item.active, .btn-verde').forEach(el=>{
    el.style.background = color;
  });
}

function setFuente(size) {
  document.body.style.fontSize = size+'px';
  guardarPref('fuente', size);
}

function toggleModoOscuro(activo) {
  aplicarOscuro(activo);
  guardarPref('oscuro', activo);
}

function aplicarOscuro(activo) {
  if (activo) {
    document.body.style.background = '#1a1a2e';
    document.body.style.color      = '#fff';
    document.querySelectorAll('.seccion,.danger-zone').forEach(el=>{
      el.style.background = '#16213e';
      el.style.color      = '#fff';
    });
  } else {
    document.body.style.background = '#eef2f7';
    document.body.style.color      = '#1a1a2e';
    document.querySelectorAll('.seccion,.danger-zone').forEach(el=>{
      el.style.background = '#fff';
    });
  }
}

// ─── Notif push ───────────────────────────────────────
async function toggleNotifPush(activo) {
  if (activo) {
    const perm = await Notification.requestPermission();
    if (perm !== 'granted') {
      document.getElementById('tog-push').checked = false;
      alert('Debes permitir las notificaciones en tu navegador.');
    }
  }
}

// ─── Modal de confirmación ────────────────────────────
let accionPendiente = null;

function confirmarAccion(tipo) {
  accionPendiente = tipo;
  const configs = {
    habitos: {
      ico:'🗑️', titulo:'¿Eliminar todos tus hábitos?',
      msg:'Esta acción eliminará permanentemente todos tus registros de hábitos. No se puede deshacer.',
      btnTxt:'Eliminar hábitos', input:false
    },
    gamificacion: {
      ico:'🔄', titulo:'¿Reiniciar gamificación?',
      msg:'Se reiniciarán tus puntos, insignias y nivel a cero. Tus hábitos no se eliminarán.',
      btnTxt:'Reiniciar gamificación', input:false
    },
    cuenta: {
      ico:'💀', titulo:'¿Eliminar tu cuenta?',
      msg:'Esta acción eliminará permanentemente tu cuenta y TODOS tus datos. Esta acción es IRREVERSIBLE.',
      btnTxt:'Eliminar mi cuenta', input:true
    },
  };
  const cfg = configs[tipo];
  document.getElementById('modal-ico').textContent      = cfg.ico;
  document.getElementById('modal-titulo').textContent   = cfg.titulo;
  document.getElementById('modal-msg').textContent      = cfg.msg;
  document.getElementById('modal-confirmar').textContent= cfg.btnTxt;
  document.getElementById('modal-input').style.display  = cfg.input ? 'block' : 'none';
  document.getElementById('modal-input').value          = '';
  document.getElementById('modal').classList.add('show');
  document.getElementById('modal-confirmar').onclick    = ejecutarAccion;
}

function cerrarModal() {
  document.getElementById('modal').classList.remove('show');
  accionPendiente = null;
}

async function ejecutarAccion() {
  if (!accionPendiente) return;
  cerrarModal();

  if (accionPendiente === 'habitos') {
    const res  = await fetch('/MiSaludPlus/api/configuracion/eliminar_habitos.php',{
      method:'POST',
      headers:{'Authorization':'Bearer '+token}
    });
    const data = await res.json();
    if (data.mensaje) alert('✅ '+data.mensaje);

  } else if (accionPendiente === 'gamificacion') {
    const res  = await fetch('/MiSaludPlus/api/configuracion/reiniciar_gamificacion.php',{
      method:'POST',
      headers:{'Authorization':'Bearer '+token}
    });
    const data = await res.json();
    if (data.mensaje) alert('✅ '+data.mensaje);

  } else if (accionPendiente === 'cuenta') {
    const pwd = document.getElementById('modal-input').value;
    if (!pwd) { alert('Debes escribir tu contraseña'); return; }
    const res  = await fetch('/MiSaludPlus/api/configuracion/eliminar_cuenta.php',{
      method:'POST',
      headers:{'Content-Type':'application/json','Authorization':'Bearer '+token},
      body: JSON.stringify({password: pwd})
    });
    const data = await res.json();
    if (data.mensaje) {
      localStorage.clear();
      window.location.href = '/MiSaludPlus/index.php';
    } else {
      alert('❌ '+(data.error||'Error al eliminar cuenta'));
    }
  }
}

// ─── Exportar datos ───────────────────────────────────
async function exportarDatos() {
  try {
    const res  = await fetch('/MiSaludPlus/api/configuracion/exportar.php',{
      headers:{'Authorization':'Bearer '+token}
    });
    const data = await res.json();
    const blob = new Blob([JSON.stringify(data,null,2)],{type:'application/json'});
    const url  = URL.createObjectURL(blob);
    const a    = document.createElement('a');
    a.href     = url;
    a.download = 'misaludplus_datos_'+new Date().toISOString().split('T')[0]+'.json';
    a.click();
    URL.revokeObjectURL(url);
  } catch(e){ alert('Error al exportar datos'); }
}

// ─── Compartir ────────────────────────────────────────
function compartir() {
  if (navigator.share) {
    navigator.share({
      title: 'MiSaludPlus+',
      text:  '¡Estoy usando MiSaludPlus+ para mejorar mis hábitos saludables! 💚',
      url:   window.location.origin+'/MiSaludPlus/'
    });
  } else {
    navigator.clipboard.writeText(window.location.origin+'/MiSaludPlus/');
    alert('✅ Enlace copiado al portapapeles');
  }
}

// ─── Init ─────────────────────────────────────────────
cargar();
cargarPrefs();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>