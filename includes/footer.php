<?php
$paginaActual   = basename($_SERVER['PHP_SELF']);
$paginasConSidebar = [
    'dashboard.php','habitos.php','estadisticas.php','gamificacion.php',
    'mood.php','perfil.php','chat-fitness.php','recordatorios.php',
    'pomodoro.php','comunidad.php','analisis-ia.php','recomendaciones.php',
    'configuracion.php','reportes.php'
];
$mostrarSidebar = in_array($paginaActual, $paginasConSidebar);
?>

<?php if ($mostrarSidebar): ?>
</div><!-- .content-main -->
</div><!-- .layout-main -->
<?php endif; ?>

<script>
// ─── Verificar autenticación en páginas protegidas ────
const _protegidas = [
  'dashboard.php','habitos.php','estadisticas.php','gamificacion.php',
  'mood.php','perfil.php','chat-fitness.php','recordatorios.php',
  'pomodoro.php','comunidad.php','analisis-ia.php','recomendaciones.php',
  'configuracion.php','reportes.php'
];
const _paginaActual = '<?= $paginaActual ?>';

if (_protegidas.includes(_paginaActual)) {
  const tk = localStorage.getItem('token');
  if (!tk) window.location.href = '/MiSaludPlus/pages/login.php';
}

// ─── Función global de fetch con auth ─────────────────
window.apiFetch = async function(url, opts={}) {
  const token = localStorage.getItem('token');
  opts.headers = {
    'Content-Type': 'application/json',
    'Authorization': 'Bearer ' + token,
    ...(opts.headers || {})
  };
  const res  = await fetch(url, opts);
  if (res.status === 401) {
    localStorage.removeItem('token');
    window.location.href = '/MiSaludPlus/pages/login.php';
    return;
  }
  return res.json();
};

// ─── Cerrar menú móvil al navegar ─────────────────────
document.querySelectorAll('.mm-item').forEach(item => {
  item.addEventListener('click', () => {
    document.getElementById('mobile-menu').classList.remove('open');
    document.getElementById('hamburger').textContent = '☰';
    document.body.style.overflow = '';
  });
});
</script>
</body>
</html>