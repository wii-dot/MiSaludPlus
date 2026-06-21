<?php
require_once __DIR__ . '/../config/jwt.php';

// Verificar si el usuario está autenticado
$token        = null;
$usuarioAuth  = null;
$estaLogueado = false;

if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
    $token = str_replace('Bearer ', '', $_SERVER['HTTP_AUTHORIZATION']);
} elseif (function_exists('getallheaders')) {
    $hdrs  = getallheaders();
    $token = $hdrs['Authorization'] ?? null;
    if ($token) $token = str_replace('Bearer ', '', $token);
}

// Obtener nombre de la página actual
$paginaActual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiSaludPlus+ — Hábitos Saludables</title>
    <meta name="description" content="Registra y monitorea tus hábitos saludables con MiSaludPlus+">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
    /* ═══════════════════════════════════════════════════
       RESET Y VARIABLES GLOBALES
    ═══════════════════════════════════════════════════ */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
        --verde:       #2ecc71;
        --verde-osc:   #1a7a4a;
        --verde-clar:  #d4f0e8;
        --verde-bg:    #f0faf6;
        --oscuro:      #1a1a2e;
        --oscuro2:     #16213e;
        --gris:        #eef2f7;
        --gris2:       #f5f5f5;
        --texto:       #1a1a2e;
        --texto2:      #555;
        --borde:       #e5e7eb;
        --sombra:      0 2px 12px rgba(0,0,0,.06);
        --radio:       12px;
        --radio-lg:    20px;
        --trans:       .2s ease;
    }

    html { scroll-behavior: smooth; }

    body {
        font-family: 'Inter', 'Segoe UI', sans-serif;
        background: var(--gris);
        color: var(--texto);
        font-size: 14px;
        line-height: 1.5;
        overflow-x: hidden;
    }

    /* ═══════════════════════════════════════════════════
       TIPOGRAFÍA
    ═══════════════════════════════════════════════════ */
    h1,h2,h3,h4,h5 { font-weight: 700; color: var(--oscuro); line-height: 1.2; }
    a { text-decoration: none; color: inherit; }
    button { font-family: inherit; cursor: pointer; }
    input, select, textarea {
        font-family: inherit;
        font-size: 14px;
        outline: none;
        transition: border-color var(--trans);
    }
    input:focus, select:focus, textarea:focus { border-color: var(--verde) !important; }

    /* ═══════════════════════════════════════════════════
       UTILIDADES
    ═══════════════════════════════════════════════════ */
    .flex   { display: flex; }
    .items-center { align-items: center; }
    .gap-8  { gap: 8px; }
    .gap-12 { gap: 12px; }
    .w-full { width: 100%; }
    .text-center { text-align: center; }
    .mt-auto { margin-top: auto; }

    /* Mensajes globales */
    .msg-ok  { background: #d4edda; color: #155724; border-radius: 10px; padding: 10px 14px; font-size: 13px; }
    .msg-err { background: #f8d7da; color: #721c24; border-radius: 10px; padding: 10px 14px; font-size: 13px; }
    .msg-warn{ background: #fff3cd; color: #856404; border-radius: 10px; padding: 10px 14px; font-size: 13px; }

    /* Toast de notificaciones globales */
    .toast-global {
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: var(--oscuro);
        color: #fff;
        border-radius: 14px;
        padding: 14px 20px;
        font-size: 13px;
        font-weight: 500;
        box-shadow: 0 8px 32px rgba(0,0,0,.2);
        transform: translateY(80px);
        opacity: 0;
        transition: .4s cubic-bezier(.34,1.56,.64,1);
        z-index: 9999;
        max-width: 320px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .toast-global.show {
        transform: translateY(0);
        opacity: 1;
    }
    .toast-global.verde { background: var(--verde-osc); }
    .toast-global.rojo  { background: #c0392b; }

    /* ═══════════════════════════════════════════════════
       NAVEGACIÓN SUPERIOR
    ═══════════════════════════════════════════════════ */
    .topnav {
        position: fixed;
        top: 0; left: 0; right: 0;
        height: 58px;
        background: rgba(255,255,255,.95);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid var(--borde);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
        z-index: 500;
        box-shadow: var(--sombra);
    }

    .tn-logo {
        display: flex;
        align-items: center;
        gap: 9px;
        text-decoration: none;
    }
    .tn-logo-ico {
        width: 32px; height: 32px;
        background: var(--verde);
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }
    .tn-logo-txt {
        font-weight: 800;
        font-size: 15px;
        color: var(--oscuro);
    }

    .tn-center {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .tn-link {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
        color: var(--texto2);
        font-weight: 500;
        transition: var(--trans);
        white-space: nowrap;
    }
    .tn-link:hover { background: var(--gris2); color: var(--oscuro); }
    .tn-link.activo { background: var(--verde-bg); color: var(--verde-osc); }

    .tn-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Menú de usuario */
    .tn-user {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 5px 12px 5px 6px;
        border-radius: 20px;
        border: 1.5px solid var(--borde);
        cursor: pointer;
        transition: var(--trans);
        position: relative;
    }
    .tn-user:hover { border-color: var(--verde); background: var(--verde-bg); }
    .tn-avatar {
        width: 28px; height: 28px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--verde), var(--verde-osc));
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
        color: #fff;
        flex-shrink: 0;
    }
    .tn-nombre {
        font-size: 13px;
        font-weight: 600;
        color: var(--oscuro);
        max-width: 100px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Dropdown usuario */
    .user-dropdown {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        background: #fff;
        border-radius: 16px;
        border: 1px solid var(--borde);
        box-shadow: 0 12px 40px rgba(0,0,0,.12);
        min-width: 200px;
        padding: 8px;
        display: none;
        z-index: 600;
    }
    .user-dropdown.open { display: block; animation: dropFade .2s ease; }
    @keyframes dropFade {
        from { opacity:0; transform:translateY(-6px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .ud-header {
        padding: 10px 12px 8px;
        border-bottom: 1px solid var(--borde);
        margin-bottom: 6px;
    }
    .ud-header strong { font-size: 13px; color: var(--oscuro); display: block; }
    .ud-header span   { font-size: 11px; color: #aaa; }
    .ud-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 10px;
        font-size: 13px;
        color: var(--texto2);
        transition: var(--trans);
        cursor: pointer;
    }
    .ud-item:hover { background: var(--gris2); color: var(--oscuro); }
    .ud-item.danger { color: #e74c3c; }
    .ud-item.danger:hover { background: #fde8e8; }
    .ud-sep { height: 1px; background: var(--borde); margin: 4px 0; }

    /* Puntos y racha en topnav */
    .tn-badge {
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: var(--gris2);
        color: var(--oscuro);
        border: 1px solid var(--borde);
    }
    .tn-badge.verde { background: var(--verde-bg); color: var(--verde-osc); border-color: var(--verde-clar); }

    /* Botón menú móvil */
    .tn-hamburger {
        display: none;
        background: none;
        border: none;
        font-size: 22px;
        color: var(--oscuro);
        cursor: pointer;
        padding: 4px;
    }

    /* ═══════════════════════════════════════════════════
       MENÚ MÓVIL
    ═══════════════════════════════════════════════════ */
    .mobile-menu {
        position: fixed;
        top: 58px; left: 0; right: 0; bottom: 0;
        background: #fff;
        z-index: 499;
        overflow-y: auto;
        padding: 16px;
        transform: translateX(-100%);
        transition: transform .3s cubic-bezier(.4,0,.2,1);
    }
    .mobile-menu.open { transform: translateX(0); }
    .mm-section { margin-bottom: 20px; }
    .mm-section-title {
        font-size: 10px;
        font-weight: 700;
        color: #aaa;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 0 8px;
        margin-bottom: 6px;
    }
    .mm-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 12px;
        border-radius: 12px;
        font-size: 14px;
        color: var(--texto2);
        font-weight: 500;
        transition: var(--trans);
        margin-bottom: 2px;
    }
    .mm-item:hover { background: var(--gris2); color: var(--oscuro); }
    .mm-item.activo { background: var(--oscuro); color: #fff; }
    .mm-item-ico { width: 32px; height: 32px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0; }
    .mm-item.activo .mm-item-ico { background: rgba(255,255,255,.15); }
    .mm-nuevo { background: #fdebd0; color: #784212; border-radius: 20px; padding: 2px 7px; font-size: 10px; font-weight: 700; margin-left: auto; }
    .mm-user-bar {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px;
        background: var(--gris2);
        border-radius: 14px;
        margin-bottom: 16px;
    }
    .mm-avatar {
        width: 44px; height: 44px;
        border-radius: 50%;
        background: linear-gradient(135deg,var(--verde),var(--verde-osc));
        display: flex; align-items: center; justify-content: center;
        font-size: 16px; font-weight: 700; color: #fff;
    }

    /* ═══════════════════════════════════════════════════
       LAYOUT CON SIDEBAR (páginas internas)
    ═══════════════════════════════════════════════════════════ */
    .layout-main {
        display: flex;
        min-height: 100vh;
        padding-top: 58px;
    }

    /* Sidebar */
    .sidebar {
        width: 220px;
        flex-shrink: 0;
        background: #fff;
        border-right: 1px solid var(--borde);
        padding: 18px 12px;
        position: fixed;
        top: 58px; bottom: 0; left: 0;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 4px;
        z-index: 400;
    }
    .sidebar::-webkit-scrollbar { width: 4px; }
    .sidebar::-webkit-scrollbar-track { background: transparent; }
    .sidebar::-webkit-scrollbar-thumb { background: #ddd; border-radius: 2px; }

    .sb-section-title {
        font-size: 10px;
        font-weight: 700;
        color: #bbb;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 10px 10px 4px;
    }
    .sb-item {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 9px 10px;
        border-radius: 10px;
        font-size: 13px;
        color: var(--texto2);
        font-weight: 500;
        transition: var(--trans);
    }
    .sb-item:hover { background: var(--gris2); color: var(--oscuro); }
    .sb-item.activo { background: var(--oscuro); color: #fff; }
    .sb-item .sb-ico { font-size: 15px; width: 20px; text-align: center; flex-shrink: 0; }
    .sb-nuevo { background: #fdebd0; color: #784212; border-radius: 20px; padding: 1px 6px; font-size: 10px; font-weight: 700; margin-left: auto; }
    .sb-footer {
        margin-top: auto;
        padding: 12px 10px;
        background: var(--gris2);
        border-radius: 12px;
        text-align: center;
    }
    .sb-footer p   { font-size: 11px; color: #aaa; margin-bottom: 2px; }
    .sb-footer span { font-size: 13px; font-weight: 700; color: var(--verde); }

    /* Contenido principal */
    .content-main {
        flex: 1;
        margin-left: 220px;
        padding: 24px;
        max-width: calc(100vw - 220px);
    }

    /* ═══════════════════════════════════════════════════
       COMPONENTES REUTILIZABLES
    ═══════════════════════════════════════════════════════════════════ */

    /* Cards */
    .card {
        background: #fff;
        border-radius: var(--radio-lg);
        padding: 20px;
        box-shadow: var(--sombra);
        border: 1px solid var(--borde);
    }
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--gris2);
    }
    .card-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--oscuro);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Botones globales */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 18px;
        border-radius: 10px;
        border: none;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--trans);
    }
    .btn:hover { transform: translateY(-1px); }
    .btn:active { transform: translateY(0); }
    .btn-primary   { background: var(--oscuro); color: #fff; }
    .btn-primary:hover { background: var(--verde); }
    .btn-success   { background: var(--verde); color: #fff; }
    .btn-success:hover { background: var(--verde-osc); }
    .btn-light     { background: var(--gris2); color: var(--oscuro); border: 1px solid var(--borde); }
    .btn-light:hover { background: #eee; }
    .btn-danger    { background: #fde8e8; color: #c0392b; }
    .btn-danger:hover { background: #e74c3c; color: #fff; }
    .btn-sm { padding: 6px 12px; font-size: 12px; }
    .btn-lg { padding: 12px 24px; font-size: 15px; }
    .btn-block { width: 100%; justify-content: center; }

    /* Badges */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .badge-green  { background: var(--verde-clar); color: var(--verde-osc); }
    .badge-blue   { background: #daeeff; color: #1a5276; }
    .badge-purple { background: #ede8ff; color: #6c3483; }
    .badge-orange { background: #fdebd0; color: #784212; }
    .badge-red    { background: #fde8e8; color: #c0392b; }
    .badge-gray   { background: var(--gris2); color: #888; }

    /* Toggle switch */
    .toggle {
        position: relative;
        width: 42px; height: 23px;
        flex-shrink: 0;
    }
    .toggle input { opacity:0; width:0; height:0; position:absolute; }
    .toggle-sl {
        position: absolute;
        inset: 0;
        background: #ddd;
        border-radius: 23px;
        cursor: pointer;
        transition: .3s;
    }
    .toggle-sl::before {
        content: '';
        position: absolute;
        width: 17px; height: 17px;
        left: 3px; top: 3px;
        background: #fff;
        border-radius: 50%;
        transition: .3s;
    }
    .toggle input:checked ~ .toggle-sl { background: var(--verde); }
    .toggle input:checked ~ .toggle-sl::before { transform: translateX(19px); }

    /* Inputs globales */
    .form-group { margin-bottom: 14px; }
    .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #555;
        display: block;
        margin-bottom: 5px;
    }
    .form-input {
        width: 100%;
        border: 1.5px solid var(--borde);
        border-radius: 10px;
        padding: 9px 13px;
        font-size: 13px;
        color: var(--oscuro);
        background: #fff;
        transition: var(--trans);
    }
    .form-input:focus { border-color: var(--verde); box-shadow: 0 0 0 3px rgba(46,204,113,.1); }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

    /* Barras de progreso */
    .progress-wrap { height: 6px; background: var(--gris2); border-radius: 3px; overflow: hidden; }
    .progress-fill { height: 100%; background: var(--verde); border-radius: 3px; transition: width 1s ease; }

    /* Separador */
    .sep { height: 1px; background: var(--borde); margin: 12px 0; }

    /* Loading spinner */
    .spinner {
        width: 20px; height: 20px;
        border: 2.5px solid var(--borde);
        border-top-color: var(--verde);
        border-radius: 50%;
        animation: spin .8s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* ═══════════════════════════════════════════════════
       RESPONSIVE
    ═══════════════════════════════════════════════════════════════════ */
    @media (max-width: 900px) {
        .tn-center { display: none; }
        .tn-hamburger { display: block; }
        .tn-badge { display: none; }
        .sidebar { display: none; }
        .content-main { margin-left: 0; max-width: 100vw; padding: 16px; }
    }
    @media (max-width: 600px) {
        .tn-nombre { display: none; }
        .content-main { padding: 12px; }
        .form-row { grid-template-columns: 1fr; }
        .card { padding: 14px; }
    }
    </style>
</head>
<body>

<!-- Toast global -->
<div class="toast-global" id="toast-global"></div>

<!-- Menú móvil -->
<div class="mobile-menu" id="mobile-menu">
  <div class="mm-user-bar">
    <div class="mm-avatar" id="mm-avatar">?</div>
    <div>
      <strong style="font-size:14px;color:#1a1a2e;display:block" id="mm-nombre">Usuario</strong>
      <span style="font-size:11px;color:#aaa" id="mm-nivel">🌱 Principiante</span>
    </div>
  </div>

  <div class="mm-section">
    <div class="mm-section-title">Principal</div>
    <a href="/MiSaludPlus/pages/dashboard.php"
       class="mm-item <?= $paginaActual==='dashboard.php'?'activo':'' ?>">
      <div class="mm-item-ico" style="background:#d4f0e8">🏠</div> Dashboard
    </a>
    <a href="/MiSaludPlus/pages/habitos.php"
       class="mm-item <?= $paginaActual==='habitos.php'?'activo':'' ?>">
      <div class="mm-item-ico" style="background:#fde8e8">❤️</div> Hábitos
    </a>
    <a href="/MiSaludPlus/pages/estadisticas.php"
       class="mm-item <?= $paginaActual==='estadisticas.php'?'activo':'' ?>">
      <div class="mm-item-ico" style="background:#daeeff">📊</div> Estadísticas
    </a>
  </div>

  <div class="mm-section">
    <div class="mm-section-title">Progreso</div>
    <a href="/MiSaludPlus/pages/gamificacion.php"
       class="mm-item <?= $paginaActual==='gamificacion.php'?'activo':'' ?>">
      <div class="mm-item-ico" style="background:#fdebd0">🏆</div> Gamificación
    </a>
    <a href="/MiSaludPlus/pages/mood.php"
       class="mm-item <?= $paginaActual==='mood.php'?'activo':'' ?>">
      <div class="mm-item-ico" style="background:#ede8ff">😊</div> Estado de ánimo
    </a>
    <a href="/MiSaludPlus/pages/perfil.php"
       class="mm-item <?= $paginaActual==='perfil.php'?'activo':'' ?>">
      <div class="mm-item-ico" style="background:#d4f0e8">👤</div> Mi perfil
    </a>
  </div>

  <div class="mm-section">
    <div class="mm-section-title">Herramientas</div>
    <a href="/MiSaludPlus/pages/analisis-ia.php"
       class="mm-item <?= $paginaActual==='analisis-ia.php'?'activo':'' ?>">
      <div class="mm-item-ico" style="background:#d4f0e8">🤖</div> Análisis IA
      <span class="mm-nuevo">Nuevo</span>
    </a>
    <a href="/MiSaludPlus/pages/chat-fitness.php"
       class="mm-item <?= $paginaActual==='chat-fitness.php'?'activo':'' ?>">
      <div class="mm-item-ico" style="background:#daeeff">💬</div> Chat Fitness
    </a>
    <a href="/MiSaludPlus/pages/recomendaciones.php"
       class="mm-item <?= $paginaActual==='recomendaciones.php'?'activo':'' ?>">
      <div class="mm-item-ico" style="background:#fdebd0">💡</div> Recomendaciones
    </a>
    <a href="/MiSaludPlus/pages/recordatorios.php"
       class="mm-item <?= $paginaActual==='recordatorios.php'?'activo':'' ?>">
      <div class="mm-item-ico" style="background:#d4f0e8">🔔</div> Recordatorios
    </a>
    <a href="/MiSaludPlus/pages/pomodoro.php"
       class="mm-item <?= $paginaActual==='pomodoro.php'?'activo':'' ?>">
      <div class="mm-item-ico" style="background:#ede8ff">📚</div> Modo Estudiante
      <span class="mm-nuevo">Nuevo</span>
    </a>
    <a href="/MiSaludPlus/pages/comunidad.php"
       class="mm-item <?= $paginaActual==='comunidad.php'?'activo':'' ?>">
      <div class="mm-item-ico" style="background:#fdebd0">👥</div> Comunidad
      <span class="mm-nuevo">Nuevo</span>
    </a>
  </div>

  <div class="mm-section">
    <div class="mm-section-title">Reportes y cuenta</div>
    <a href="/MiSaludPlus/pages/reportes.php"
       class="mm-item <?= $paginaActual==='reportes.php'?'activo':'' ?>">
      <div class="mm-item-ico" style="background:#daeeff">📄</div> Reportes PDF
    </a>
    <a href="/MiSaludPlus/pages/configuracion.php"
       class="mm-item <?= $paginaActual==='configuracion.php'?'activo':'' ?>">
      <div class="mm-item-ico" style="background:#f0f0f0">⚙️</div> Configuración
    </a>
    <a href="/MiSaludPlus/api/auth/logout.php"
       class="mm-item" style="color:#e74c3c">
      <div class="mm-item-ico" style="background:#fde8e8">🚪</div> Cerrar sesión
    </a>
  </div>
</div>

<!-- TOPNAV -->
<nav class="topnav" id="topnav">
  <!-- Logo -->
  <a href="/MiSaludPlus/" class="tn-logo">
    <div class="tn-logo-ico">💚</div>
    <span class="tn-logo-txt">MiSaludPlus+</span>
  </a>

  <!-- Links centrales -->
  <div class="tn-center">
    <a href="/MiSaludPlus/pages/dashboard.php"
       class="tn-link <?= $paginaActual==='dashboard.php'?'activo':'' ?>">🏠 Dashboard</a>
    <a href="/MiSaludPlus/pages/habitos.php"
       class="tn-link <?= $paginaActual==='habitos.php'?'activo':'' ?>">❤️ Hábitos</a>
    <a href="/MiSaludPlus/pages/estadisticas.php"
       class="tn-link <?= $paginaActual==='estadisticas.php'?'activo':'' ?>">📊 Stats</a>
    <a href="/MiSaludPlus/pages/gamificacion.php"
       class="tn-link <?= $paginaActual==='gamificacion.php'?'activo':'' ?>">🏆 Logros</a>
    <a href="/MiSaludPlus/pages/comunidad.php"
       class="tn-link <?= $paginaActual==='comunidad.php'?'activo':'' ?>">👥 Comunidad</a>
    <a href="/MiSaludPlus/pages/analisis-ia.php"
       class="tn-link <?= $paginaActual==='analisis-ia.php'?'activo':'' ?>">🤖 IA</a>
  </div>

  <!-- Derecha -->
  <div class="tn-right">
    <!-- Badge racha -->
    <div class="tn-badge verde" id="tn-racha" style="display:none">
      🔥 <span id="tn-racha-num">0</span> días
    </div>
    <!-- Badge puntos -->
    <div class="tn-badge" id="tn-pts" style="display:none">
      ⭐ <span id="tn-pts-num">0</span>
    </div>

    <!-- Menu usuario -->
    <div class="tn-user" id="tn-user" onclick="toggleUserMenu()" style="display:none">
      <div class="tn-avatar" id="tn-avatar">?</div>
      <span class="tn-nombre" id="tn-nombre">Usuario</span>
      <span style="font-size:10px;color:#aaa;margin-left:2px">▾</span>

      <!-- Dropdown -->
      <div class="user-dropdown" id="user-dropdown">
        <div class="ud-header">
          <strong id="ud-nombre">Usuario</strong>
          <span id="ud-nivel">🌱 Principiante</span>
        </div>
        <a href="/MiSaludPlus/pages/perfil.php" class="ud-item">
          👤 Mi perfil
        </a>
        <a href="/MiSaludPlus/pages/configuracion.php" class="ud-item">
          ⚙️ Configuración
        </a>
        <a href="/MiSaludPlus/pages/reportes.php" class="ud-item">
          📄 Reportes PDF
        </a>
        <div class="ud-sep"></div>
        <a href="/MiSaludPlus/api/auth/logout.php" class="ud-item danger">
          🚪 Cerrar sesión
        </a>
      </div>
    </div>

    <!-- Botones si no está logueado -->
    <div id="tn-noauth" style="display:flex;gap:8px">
      <a href="/MiSaludPlus/pages/login.php"
         style="padding:7px 14px;border-radius:8px;font-size:13px;font-weight:600;color:#555;border:1.5px solid #e0e0e0;background:#fff;transition:.2s"
         onmouseover="this.style.borderColor='#2ecc71';this.style.color='#2ecc71'"
         onmouseout="this.style.borderColor='#e0e0e0';this.style.color='#555'">
        Iniciar sesión
      </a>
      <a href="/MiSaludPlus/pages/registro.php"
         style="padding:7px 14px;border-radius:8px;font-size:13px;font-weight:700;background:#1a1a2e;color:#fff;transition:.2s"
         onmouseover="this.style.background='#2ecc71'"
         onmouseout="this.style.background='#1a1a2e'">
        Registrarse
      </a>
    </div>

    <!-- Hamburger -->
    <button class="tn-hamburger" id="hamburger" onclick="toggleMobileMenu()">☰</button>
  </div>
</nav>

<!-- SIDEBAR (solo páginas internas) -->
<?php
$paginasConSidebar = [
    'dashboard.php','habitos.php','estadisticas.php','gamificacion.php',
    'mood.php','perfil.php','chat-fitness.php','recordatorios.php',
    'pomodoro.php','comunidad.php','analisis-ia.php','recomendaciones.php',
    'configuracion.php','reportes.php'
];
$mostrarSidebar = in_array($paginaActual, $paginasConSidebar);
?>

<?php if ($mostrarSidebar): ?>
<div class="layout-main">
<aside class="sidebar">

  <span class="sb-section-title">Principal</span>
  <a href="/MiSaludPlus/pages/dashboard.php"
     class="sb-item <?= $paginaActual==='dashboard.php'?'activo':'' ?>">
    <span class="sb-ico">🏠</span> Dashboard
  </a>
  <a href="/MiSaludPlus/pages/habitos.php"
     class="sb-item <?= $paginaActual==='habitos.php'?'activo':'' ?>">
    <span class="sb-ico">❤️</span> Hábitos
  </a>
  <a href="/MiSaludPlus/pages/estadisticas.php"
     class="sb-item <?= $paginaActual==='estadisticas.php'?'activo':'' ?>">
    <span class="sb-ico">📊</span> Estadísticas
  </a>

  <span class="sb-section-title">Progreso</span>
  <a href="/MiSaludPlus/pages/gamificacion.php"
     class="sb-item <?= $paginaActual==='gamificacion.php'?'activo':'' ?>">
    <span class="sb-ico">🏆</span> Gamificación
  </a>
  <a href="/MiSaludPlus/pages/mood.php"
     class="sb-item <?= $paginaActual==='mood.php'?'activo':'' ?>">
    <span class="sb-ico">😊</span> Estado de ánimo
  </a>
  <a href="/MiSaludPlus/pages/perfil.php"
     class="sb-item <?= $paginaActual==='perfil.php'?'activo':'' ?>">
    <span class="sb-ico">👤</span> Mi perfil
  </a>

  <span class="sb-section-title">Herramientas</span>
  <a href="/MiSaludPlus/pages/analisis-ia.php"
     class="sb-item <?= $paginaActual==='analisis-ia.php'?'activo':'' ?>">
    <span class="sb-ico">🤖</span> Análisis IA
    <span class="sb-nuevo">Nuevo</span>
  </a>
  <a href="/MiSaludPlus/pages/chat-fitness.php"
     class="sb-item <?= $paginaActual==='chat-fitness.php'?'activo':'' ?>">
    <span class="sb-ico">💬</span> Chat Fitness
  </a>
  <a href="/MiSaludPlus/pages/recomendaciones.php"
     class="sb-item <?= $paginaActual==='recomendaciones.php'?'activo':'' ?>">
    <span class="sb-ico">💡</span> Recomendaciones
  </a>
  <a href="/MiSaludPlus/pages/recordatorios.php"
     class="sb-item <?= $paginaActual==='recordatorios.php'?'activo':'' ?>">
    <span class="sb-ico">🔔</span> Recordatorios
  </a>
  <a href="/MiSaludPlus/pages/pomodoro.php"
     class="sb-item <?= $paginaActual==='pomodoro.php'?'activo':'' ?>">
    <span class="sb-ico">📚</span> Modo Estudiante
    <span class="sb-nuevo">Nuevo</span>
  </a>
  <a href="/MiSaludPlus/pages/comunidad.php"
     class="sb-item <?= $paginaActual==='comunidad.php'?'activo':'' ?>">
    <span class="sb-ico">👥</span> Comunidad
    <span class="sb-nuevo">Nuevo</span>
  </a>

  <span class="sb-section-title">Cuenta</span>
  <a href="/MiSaludPlus/pages/reportes.php"
     class="sb-item <?= $paginaActual==='reportes.php'?'activo':'' ?>">
    <span class="sb-ico">📄</span> Reportes PDF
  </a>
  <a href="/MiSaludPlus/pages/configuracion.php"
     class="sb-item <?= $paginaActual==='configuracion.php'?'activo':'' ?>">
    <span class="sb-ico">⚙️</span> Configuración
  </a>
  <a href="/MiSaludPlus/api/auth/logout.php"
     class="sb-item" style="color:#e74c3c;margin-top:4px">
    <span class="sb-ico">🚪</span> Cerrar sesión
  </a>

  <div class="sb-footer">
    <p>Racha activa</p>
    <span id="sb-racha">— 🔥</span>
  </div>
</aside>
<div class="content-main">
<?php endif; ?>

<script>
// ─── Token y usuario ──────────────────────────────────
const _token = localStorage.getItem('token');
const _user  = JSON.parse(localStorage.getItem('usuario') || '{}');

// ─── Cargar datos del nav ─────────────────────────────
async function _cargarNav() {
  if (!_token) return;

  try {
    document.getElementById('tn-user').style.display   = 'flex';
    document.getElementById('tn-noauth').style.display = 'none';

    const nombre = _user.nombre || 'Usuario';
    const ini    = nombre.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2);

    document.getElementById('tn-avatar').textContent  = ini;
    document.getElementById('tn-nombre').textContent  = nombre.split(' ')[0];
    document.getElementById('ud-nombre').textContent  = nombre;
    document.getElementById('mm-avatar').textContent  = ini;
    document.getElementById('mm-nombre').textContent  = nombre;

    // Cargar racha y puntos
    const res  = await fetch('/MiSaludPlus/api/dashboard/resumen.php',{
      headers:{'Authorization':'Bearer '+_token}
    });
    const data = await res.json();
    if (data.error) return;

    const racha = data.racha || 0;
    if (racha > 0) {
      document.getElementById('tn-racha').style.display    = 'flex';
      document.getElementById('tn-racha-num').textContent  = racha;
      document.getElementById('sb-racha').textContent      = racha+' días 🔥';
    }

    // Puntos
    const r2   = await fetch('/MiSaludPlus/api/gamificacion/resumen.php',{
      headers:{'Authorization':'Bearer '+_token}
    });
    const gData = await r2.json();
    if (gData.puntosTotal > 0) {
      document.getElementById('tn-pts').style.display    = 'flex';
      document.getElementById('tn-pts-num').textContent  = gData.puntosTotal;
    }
    if (gData.nivelActual) {
      const nivel = (gData.nivelActual.icono||'🌱')+' '+(gData.nivelActual.nombre||'Principiante');
      document.getElementById('ud-nivel').textContent  = nivel;
      document.getElementById('mm-nivel').textContent  = nivel;
    }

    // Guardar nombre actualizado
    if (data.nombre) {
      const u = JSON.parse(localStorage.getItem('usuario')||'{}');
      u.nombre = data.nombre;
      localStorage.setItem('usuario', JSON.stringify(u));
    }

  } catch(e) { console.error('Nav error:', e); }
}

// ─── Toggle menú usuario ──────────────────────────────
function toggleUserMenu() {
  const dd = document.getElementById('user-dropdown');
  dd.classList.toggle('open');
}
document.addEventListener('click', (e) => {
  if (!document.getElementById('tn-user').contains(e.target)) {
    document.getElementById('user-dropdown').classList.remove('open');
  }
});

// ─── Toggle menú móvil ────────────────────────────────
function toggleMobileMenu() {
  const mm   = document.getElementById('mobile-menu');
  const hbg  = document.getElementById('hamburger');
  const open = mm.classList.toggle('open');
  hbg.textContent = open ? '✕' : '☰';
  document.body.style.overflow = open ? 'hidden' : '';
}

// ─── Toast global ─────────────────────────────────────
function showToast(msg, tipo='', duracion=3500) {
  const t = document.getElementById('toast-global');
  t.textContent = msg;
  t.className   = 'toast-global '+(tipo||'');
  t.classList.add('show');
  setTimeout(()=>t.classList.remove('show'), duracion);
}
window.showToast = showToast;

// ─── Init ─────────────────────────────────────────────
_cargarNav();
</script>
