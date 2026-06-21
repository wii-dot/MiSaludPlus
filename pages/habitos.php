<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="container">
    <div class="card">
        <h2 style="color:#2ecc71; margin-bottom:20px;">Registrar Hábito</h2>

        <div id="mensaje" style="display:none; padding:10px; border-radius:6px; margin-bottom:16px;"></div>

        <label>Categoría</label>
        <select id="categoria">
            <option value="1">💧 Hidratación</option>
            <option value="2">🏃 Ejercicio</option>
            <option value="3">🍎 Alimentación</option>
            <option value="4">😴 Descanso</option>
        </select>

        <label>Descripción</label>
        <input type="text" id="descripcion" placeholder="Ej: Tomé 2 vasos de agua">

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label>Valor (opcional)</label>
                <input type="number" id="valor" placeholder="Ej: 2">
            </div>
            <div>
                <label>Unidad (opcional)</label>
                <input type="text" id="unidad" placeholder="Ej: vasos, km, horas">
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label>Fecha</label>
                <input type="date" id="fecha">
            </div>
            <div>
                <label>Hora (opcional)</label>
                <input type="time" id="hora">
            </div>
        </div>

        <label>Ubicación (opcional)</label>
        <div style="display:flex; gap:10px; align-items:center; margin-bottom:16px;">
            <input type="text" id="ubicacion" placeholder="Sin ubicación registrada" readonly
                   style="background:#f5f5f5; cursor:not-allowed;">
            <button type="button" onclick="obtenerUbicacion()" class="btn"
                    style="background:#3498db; color:white; white-space:nowrap; width:auto;">
                📍 Obtener
            </button>
        </div>
        <input type="hidden" id="latitud">
        <input type="hidden" id="longitud">

        <label>Notas (opcional)</label>
        <textarea id="notas" rows="3" placeholder="Observaciones adicionales..."></textarea>

        <button class="btn btn-primary" onclick="registrarHabito()" style="width:100%;">
            Guardar hábito
        </button>
    </div>

    <!-- Lista de hábitos -->
    <div class="card">
        <h2 style="color:#2ecc71; margin-bottom:20px;">Mis Hábitos Recientes</h2>
        <div id="lista-habitos">Cargando...</div>
    </div>
</div>

<script>
function obtenerUbicacion() {
    const btn = event.target;
    btn.textContent = '⏳ Obteniendo...';
    btn.disabled = true;

    if (!navigator.geolocation) {
        alert('Tu navegador no soporta geolocalización');
        btn.textContent = '📍 Obtener';
        btn.disabled = false;
        return;
    }

    navigator.geolocation.getCurrentPosition(
        (pos) => {
            const lat = pos.coords.latitude.toFixed(7);
            const lng = pos.coords.longitude.toFixed(7);
            document.getElementById('latitud').value  = lat;
            document.getElementById('longitud').value = lng;
            document.getElementById('ubicacion').value = `${lat}, ${lng}`;
            btn.textContent = '✅ Ubicación obtenida';
            btn.style.background = '#2ecc71';
        },
        (err) => {
            alert('No se pudo obtener la ubicación. Verifica los permisos del navegador.');
            btn.textContent = '📍 Obtener';
            btn.disabled = false;
        }
    );
}

// Establecer fecha de hoy por defecto
document.getElementById('fecha').valueAsDate = new Date();

const token = localStorage.getItem('token');

// Redirigir si no hay sesión
if (!token) window.location.href = '/MiSaludPlus/pages/login.php';

async function registrarHabito() {
    const msg = document.getElementById('mensaje');
    const datos = {
        categoria_id: document.getElementById('categoria').value,
        descripcion:  document.getElementById('descripcion').value,
        valor:        document.getElementById('valor').value || null,
        unidad:       document.getElementById('unidad').value || null,
        fecha:        document.getElementById('fecha').value,
        hora:         document.getElementById('hora').value || null,
        notas:        document.getElementById('notas').value || null,
        latitud:      document.getElementById('latitud').value || null,
        longitud:     document.getElementById('longitud').value || null
    };

    if (!datos.descripcion || !datos.fecha) {
        msg.style.background = '#f8d7da';
        msg.style.color = '#721c24';
        msg.style.display = 'block';
        msg.textContent = '❌ La descripción y fecha son obligatorias';
        return;
    }

    const res = await fetch('/MiSaludPlus/api/habitos/crear.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + token
        },
        body: JSON.stringify(datos)
    });

    const data = await res.json();

    if (data.mensaje) {
        msg.style.background = '#d4edda';
        msg.style.color = '#155724';
        msg.style.display = 'block';
        msg.textContent = '✅ ' + data.mensaje;
        document.getElementById('descripcion').value = '';
        document.getElementById('valor').value = '';
        document.getElementById('unidad').value = '';
        document.getElementById('notas').value = '';
        document.getElementById('latitud').value = '';
        document.getElementById('longitud').value = '';
        document.getElementById('ubicacion').value = '';
        const geoBtn = document.querySelector('button[onclick="obtenerUbicacion()"]');
        if (geoBtn) {
            geoBtn.textContent = '📍 Obtener';
            geoBtn.disabled = false;
            geoBtn.style.background = '#3498db';
        }

        await fetch('/MiSaludPlus/api/gamificacion/otorgar_puntos.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token
            },
            body: JSON.stringify({
                cantidad: 10,
                motivo: '✅ Hábito registrado: ' + datos.descripcion
            })
        });

        cargarHabitos();
    } else {
        msg.style.background = '#f8d7da';
        msg.style.color = '#721c24';
        msg.style.display = 'block';
        msg.textContent = '❌ ' + data.error;
    }
}

async function cargarHabitos() {
    const res = await fetch('/MiSaludPlus/api/habitos/listar.php', {
        headers: { 'Authorization': 'Bearer ' + token }
    });

    const data = await res.json();
    const lista = document.getElementById('lista-habitos');

    if (!data.habitos || data.habitos.length === 0) {
        lista.innerHTML = '<p style="color:#888;">No hay hábitos registrados aún.</p>';
        return;
    }

    lista.innerHTML = data.habitos.map(h => `
        <div style="display:flex; justify-content:space-between; align-items:center;
                    padding:12px; border-left:4px solid ${h.color};
                    background:#f9f9f9; border-radius:6px; margin-bottom:10px;">
            <div>
                <strong>${h.descripcion}</strong>
                <span style="background:${h.color}; color:white; padding:2px 8px;
                             border-radius:10px; font-size:0.8rem; margin-left:8px;">
                    ${h.categoria}
                </span>
                <br>
                <small style="color:#888;">
                    ${h.fecha} ${h.hora ? '— ' + h.hora : ''}
                    ${h.valor ? '| ' + h.valor + ' ' + (h.unidad || '') : ''}
                    ${h.latitud ? `| <a href="https://www.google.com/maps?q=${h.latitud},${h.longitud}" target="_blank" style="color:#3498db;">📍 Ver en mapa</a>` : ''}
                </small>
            </div>
            <button onclick="eliminarHabito(${h.id})"
                    style="background:#e74c3c; color:white; border:none;
                           padding:6px 12px; border-radius:6px; cursor:pointer;">
                Eliminar
            </button>
        </div>
    `).join('');
}

async function eliminarHabito(id) {
    if (!confirm('¿Eliminar este hábito?')) return;

    const res = await fetch('/MiSaludPlus/api/habitos/eliminar.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + token
        },
        body: JSON.stringify({ id })
    });

    const data = await res.json();
    if (data.mensaje) cargarHabitos();
}

// Cargar hábitos al entrar
cargarHabitos();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>