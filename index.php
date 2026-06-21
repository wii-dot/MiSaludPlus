<?php
session_start();
// Si ya está logueado, redirigir al dashboard
if (isset($_SESSION['usuario_id'])) {
    header('Location: /MiSaludPlus/pages/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiSaludPlus+ — Tu plataforma de hábitos saludables</title>
    <meta name="description" content="Registra y monitorea tus hábitos saludables con MiSaludPlus+. Gamificación, IA, estadísticas y más.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
    *{margin:0;padding:0;box-sizing:border-box}
    :root{
        --verde:#2ecc71;
        --verde-osc:#1a7a4a;
        --verde-clar:#d4f0e8;
        --oscuro:#1a1a2e;
        --gris:#eef2f7;
        --texto:#1a1a2e;
    }
    html{scroll-behavior:smooth}
    body{font-family:'Plus Jakarta Sans',sans-serif;color:var(--texto);background:#fff;overflow-x:hidden}

    /* ── NAV ─────────────────────────────────── */
    nav{position:fixed;top:0;left:0;right:0;z-index:100;padding:16px 5%;display:flex;justify-content:space-between;align-items:center;transition:.3s;background:rgba(255,255,255,0)}
    nav.scrolled{background:rgba(255,255,255,.95);backdrop-filter:blur(10px);box-shadow:0 2px 20px rgba(0,0,0,.06)}
    .nav-logo{display:flex;align-items:center;gap:10px;text-decoration:none}
    .nav-logo-ico{width:36px;height:36px;background:var(--verde);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px}
    .nav-logo-txt{font-weight:800;font-size:1.1rem;color:var(--oscuro)}
    .nav-links{display:flex;gap:28px;align-items:center}
    .nav-links a{text-decoration:none;font-size:0.88rem;color:#555;font-weight:500;transition:.2s}
    .nav-links a:hover{color:var(--verde)}
    .nav-cta{background:var(--oscuro);color:#fff;padding:9px 20px;border-radius:20px;font-size:0.85rem;font-weight:600;text-decoration:none;transition:.2s}
    .nav-cta:hover{background:var(--verde);color:#fff}
    .nav-menu{display:none;background:none;border:none;font-size:1.5rem;cursor:pointer;color:var(--oscuro)}

    /* ── HERO ────────────────────────────────── */
    .hero{min-height:100vh;background:linear-gradient(135deg,#f0faf6 0%,#e8f5ee 40%,#eef2f7 100%);display:flex;align-items:center;padding:100px 5% 60px;position:relative;overflow:hidden}
    .hero::before{content:'';position:absolute;top:-200px;right:-200px;width:600px;height:600px;background:radial-gradient(circle,rgba(46,204,113,.12),transparent 70%);pointer-events:none}
    .hero::after{content:'';position:absolute;bottom:-100px;left:-100px;width:400px;height:400px;background:radial-gradient(circle,rgba(46,204,113,.08),transparent 70%);pointer-events:none}
    .hero-content{max-width:600px;z-index:1}
    .hero-badge{display:inline-flex;align-items:center;gap:6px;background:#fff;border:1.5px solid var(--verde-clar);border-radius:20px;padding:6px 14px;font-size:0.78rem;font-weight:600;color:var(--verde-osc);margin-bottom:20px}
    .hero-badge span{animation:pulse2 2s infinite}
    @keyframes pulse2{0%,100%{opacity:1}50%{opacity:.5}}
    .hero h1{font-size:3.2rem;font-weight:800;line-height:1.15;color:var(--oscuro);margin-bottom:20px}
    .hero h1 em{font-style:normal;color:var(--verde)}
    .hero p{font-size:1.05rem;color:#666;line-height:1.7;margin-bottom:32px;max-width:480px}
    .hero-btns{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:40px}
    .btn-hero-pri{background:var(--oscuro);color:#fff;padding:14px 28px;border-radius:14px;font-size:0.95rem;font-weight:700;text-decoration:none;transition:.2s;display:flex;align-items:center;gap:8px}
    .btn-hero-pri:hover{background:var(--verde);transform:translateY(-2px);box-shadow:0 8px 24px rgba(46,204,113,.3)}
    .btn-hero-sec{background:#fff;color:var(--oscuro);padding:14px 28px;border-radius:14px;font-size:0.95rem;font-weight:600;text-decoration:none;border:1.5px solid #e0e0e0;transition:.2s;display:flex;align-items:center;gap:8px}
    .btn-hero-sec:hover{border-color:var(--verde);color:var(--verde);transform:translateY(-2px)}
    .hero-stats{display:flex;gap:28px;flex-wrap:wrap}
    .hstat{text-align:center}
    .hstat span{font-size:1.6rem;font-weight:800;color:var(--oscuro);display:block}
    .hstat p{font-size:0.75rem;color:#888;margin-top:2px}
    .hero-visual{flex:1;display:flex;justify-content:center;align-items:center;position:relative;min-height:500px}
    .hero-mockup{background:#fff;border-radius:24px;padding:20px;box-shadow:0 24px 60px rgba(0,0,0,.12);width:100%;max-width:420px;animation:float 6s ease-in-out infinite}
    @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-12px)}}
    .hm-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
    .hm-title{font-size:0.88rem;font-weight:700;color:var(--oscuro)}
    .hm-date{font-size:0.72rem;color:#aaa}
    .hm-prog{background:#f8f8f8;border-radius:12px;padding:14px;margin-bottom:12px}
    .hm-prog-top{display:flex;justify-content:space-between;margin-bottom:8px}
    .hm-prog-top span{font-size:0.72rem;color:#888}
    .hm-prog-top strong{font-size:0.82rem;font-weight:700;color:var(--verde)}
    .hm-bar{height:8px;background:#e8f5ee;border-radius:4px;overflow:hidden}
    .hm-fill{height:100%;background:linear-gradient(90deg,var(--verde),#27ae60);border-radius:4px;width:75%;animation:grow 2s ease 1s both}
    @keyframes grow{from{width:0}to{width:75%}}
    .hm-cats{display:grid;grid-template-columns:repeat(4,1fr);gap:6px;margin-bottom:12px}
    .hm-cat{text-align:center;background:#f8f8f8;border-radius:10px;padding:8px 4px}
    .hm-cat div{font-size:1.1rem;margin-bottom:3px}
    .hm-cat span{font-size:1rem;font-weight:700;color:var(--oscuro);display:block}
    .hm-cat p{font-size:0.6rem;color:#aaa}
    .hm-ia{background:linear-gradient(135deg,var(--oscuro),#2c3e50);border-radius:12px;padding:12px;color:#fff}
    .hm-ia-top{display:flex;align-items:center;gap:6px;margin-bottom:6px;font-size:0.72rem;color:#aaa}
    .hm-ia-msg{font-size:0.78rem;color:#fff;line-height:1.4}
    .hm-badges{display:flex;gap:6px;margin-top:10px;flex-wrap:wrap}
    .hm-badge{background:var(--verde-clar);color:var(--verde-osc);border-radius:20px;padding:3px 10px;font-size:0.68rem;font-weight:600}

    /* ── CARACTERÍSTICAS ─────────────────────── */
    .features{padding:80px 5%;background:#fff}
    .section-label{font-size:0.8rem;font-weight:700;color:var(--verde);text-transform:uppercase;letter-spacing:1px;margin-bottom:10px;display:block}
    .section-title{font-size:2.2rem;font-weight:800;color:var(--oscuro);margin-bottom:14px;line-height:1.2}
    .section-sub{font-size:1rem;color:#777;max-width:560px;line-height:1.6;margin-bottom:50px}
    .features-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
    .feat-card{border-radius:20px;padding:24px;border:1.5px solid #f0f0f0;transition:.3s;position:relative;overflow:hidden}
    .feat-card:hover{border-color:var(--verde);transform:translateY(-4px);box-shadow:0 12px 36px rgba(46,204,113,.1)}
    .feat-card::before{content:attr(data-emoji);position:absolute;right:16px;bottom:16px;font-size:3.5rem;opacity:.06}
    .feat-ico{width:48px;height:48px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:14px}
    .feat-titulo{font-size:0.95rem;font-weight:700;color:var(--oscuro);margin-bottom:8px}
    .feat-desc{font-size:0.82rem;color:#777;line-height:1.6}
    .feat-tag{display:inline-block;background:var(--verde-clar);color:var(--verde-osc);border-radius:20px;padding:3px 10px;font-size:0.68rem;font-weight:600;margin-top:10px}

    /* ── MÓDULOS ─────────────────────────────── */
    .modulos{padding:80px 5%;background:var(--gris)}
    .modulos-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:50px}
    .mod-card{background:#fff;border-radius:18px;padding:20px;text-align:center;transition:.3s;border:1.5px solid transparent;cursor:default}
    .mod-card:hover{border-color:var(--verde);transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,.06)}
    .mod-ico{font-size:2.2rem;margin-bottom:10px}
    .mod-nombre{font-size:0.88rem;font-weight:700;color:var(--oscuro);margin-bottom:4px}
    .mod-desc{font-size:0.72rem;color:#888;line-height:1.4}
    .mod-nuevo{background:#fdebd0;color:#784212;border-radius:20px;padding:2px 8px;font-size:0.62rem;font-weight:700;display:inline-block;margin-top:6px}

    /* ── STATS ───────────────────────────────── */
    .stats-section{padding:70px 5%;background:var(--oscuro);color:#fff;text-align:center}
    .stats-section .section-label{color:var(--verde)}
    .stats-section .section-title{color:#fff;margin-bottom:50px}
    .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;max-width:900px;margin:0 auto}
    .stat-item{padding:28px 20px;background:rgba(255,255,255,.06);border-radius:20px;border:1px solid rgba(255,255,255,.08)}
    .stat-item .si-num{font-size:2.8rem;font-weight:800;color:var(--verde);display:block;margin-bottom:6px;line-height:1}
    .stat-item .si-lbl{font-size:0.82rem;color:#aaa}

    /* ── CÓMO FUNCIONA ───────────────────────── */
    .como{padding:80px 5%;background:#fff}
    .como-steps{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-top:50px;position:relative}
    .como-steps::before{content:'';position:absolute;top:40px;left:12%;right:12%;height:2px;background:linear-gradient(90deg,var(--verde-clar),var(--verde),var(--verde-clar));z-index:0}
    .step{text-align:center;position:relative;z-index:1}
    .step-num{width:64px;height:64px;border-radius:50%;background:var(--verde);color:#fff;font-size:1.4rem;font-weight:800;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 6px 20px rgba(46,204,113,.3)}
    .step-titulo{font-size:0.9rem;font-weight:700;color:var(--oscuro);margin-bottom:6px}
    .step-desc{font-size:0.78rem;color:#888;line-height:1.5}

    /* ── TESTIMONIOS ─────────────────────────── */
    .test-section{padding:80px 5%;background:var(--gris)}
    .test-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:50px}
    .test-card{background:#fff;border-radius:20px;padding:24px;border:1.5px solid #f0f0f0}
    .test-stars{color:#f39c12;font-size:1rem;margin-bottom:12px}
    .test-txt{font-size:0.85rem;color:#555;line-height:1.6;margin-bottom:14px}
    .test-user{display:flex;align-items:center;gap:10px}
    .test-avatar{width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.85rem;font-weight:700;color:#fff}
    .test-nombre strong{font-size:0.85rem;color:var(--oscuro);display:block}
    .test-nombre span{font-size:0.72rem;color:#aaa}

    /* ── CTA FINAL ───────────────────────────── */
    .cta-final{padding:80px 5%;background:linear-gradient(135deg,var(--oscuro),#0f3460);color:#fff;text-align:center;position:relative;overflow:hidden}
    .cta-final::before{content:'💚';position:absolute;font-size:20rem;opacity:.03;top:50%;left:50%;transform:translate(-50%,-50%)}
    .cta-final h2{font-size:2.4rem;font-weight:800;margin-bottom:14px}
    .cta-final p{font-size:1rem;color:rgba(255,255,255,.7);margin-bottom:32px;max-width:500px;margin-left:auto;margin-right:auto}
    .cta-btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
    .btn-cta-pri{background:var(--verde);color:#fff;padding:15px 32px;border-radius:14px;font-size:0.95rem;font-weight:700;text-decoration:none;transition:.2s}
    .btn-cta-pri:hover{background:#27ae60;transform:translateY(-2px)}
    .btn-cta-sec{background:rgba(255,255,255,.1);color:#fff;padding:15px 32px;border-radius:14px;font-size:0.95rem;font-weight:600;text-decoration:none;border:1.5px solid rgba(255,255,255,.2);transition:.2s}
    .btn-cta-sec:hover{background:rgba(255,255,255,.2)}

    /* ── FOOTER ──────────────────────────────── */
    footer{background:var(--oscuro);padding:40px 5%;color:#aaa}
    .footer-top{display:grid;grid-template-columns:1.5fr 1fr 1fr 1fr;gap:32px;margin-bottom:32px}
    .footer-brand .fb-logo{display:flex;align-items:center;gap:8px;margin-bottom:12px;text-decoration:none}
    .footer-brand .fb-ico{width:32px;height:32px;background:var(--verde);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px}
    .footer-brand .fb-txt{font-weight:800;font-size:1rem;color:#fff}
    .footer-brand p{font-size:0.8rem;line-height:1.6;max-width:240px}
    .footer-col h4{font-size:0.85rem;font-weight:700;color:#fff;margin-bottom:12px}
    .footer-col a{display:block;font-size:0.8rem;color:#aaa;text-decoration:none;margin-bottom:8px;transition:.2s}
    .footer-col a:hover{color:var(--verde)}
    .footer-bottom{border-top:1px solid rgba(255,255,255,.08);padding-top:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px}
    .footer-bottom p{font-size:0.78rem}
    .footer-tags{display:flex;gap:6px}
    .footer-tag{background:rgba(255,255,255,.06);color:#aaa;border-radius:6px;padding:3px 10px;font-size:0.72rem}

    /* ── RESPONSIVE ──────────────────────────── */
    @media(max-width:1024px){
        .hero{flex-direction:column;text-align:center;padding-top:120px}
        .hero-content{max-width:100%}
        .hero p{margin-left:auto;margin-right:auto}
        .hero-btns{justify-content:center}
        .hero-stats{justify-content:center}
        .features-grid{grid-template-columns:1fr 1fr}
        .modulos-grid{grid-template-columns:repeat(2,1fr)}
        .stats-grid{grid-template-columns:repeat(2,1fr)}
        .como-steps{grid-template-columns:1fr 1fr}
        .como-steps::before{display:none}
        .test-grid{grid-template-columns:1fr 1fr}
        .footer-top{grid-template-columns:1fr 1fr}
    }
    @media(max-width:640px){
        .hero h1{font-size:2.2rem}
        .nav-links{display:none}
        .nav-menu{display:block}
        .features-grid{grid-template-columns:1fr}
        .modulos-grid{grid-template-columns:1fr 1fr}
        .stats-grid{grid-template-columns:1fr 1fr}
        .como-steps{grid-template-columns:1fr}
        .test-grid{grid-template-columns:1fr}
        .footer-top{grid-template-columns:1fr}
        .section-title{font-size:1.8rem}
    }
    </style>
</head>
<body>

<!-- NAV -->
<nav id="navbar">
    <a href="#" class="nav-logo">
        <div class="nav-logo-ico">💚</div>
        <span class="nav-logo-txt">MiSaludPlus+</span>
    </a>
    <div class="nav-links">
        <a href="#caracteristicas">Características</a>
        <a href="#modulos">Módulos</a>
        <a href="#como-funciona">Cómo funciona</a>
        <a href="#testimonios">Testimonios</a>
        <a href="/MiSaludPlus/pages/login.php">Iniciar sesión</a>
        <a href="/MiSaludPlus/pages/registro.php" class="nav-cta">
            Empezar gratis →
        </a>
    </div>
    <button class="nav-menu" onclick="toggleMenu()">☰</button>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-badge">
            <span>●</span> Nuevo: Chat Fitness con IA integrada
        </div>
        <h1>Tu salud,<br><em>tus hábitos,</em><br>tu progreso.</h1>
        <p>Registra y monitorea tus hábitos saludables con inteligencia artificial, gamificación y estadísticas en tiempo real. Completamente en español, gratis.</p>
        <div class="hero-btns">
            <a href="/MiSaludPlus/pages/registro.php" class="btn-hero-pri">
                🚀 Comenzar ahora — Es gratis
            </a>
            <a href="#como-funciona" class="btn-hero-sec">
                ▶ Ver cómo funciona
            </a>
        </div>
        <div class="hero-stats">
            <div class="hstat"><span>9</span><p>Módulos</p></div>
            <div class="hstat"><span>100%</span><p>Gratis</p></div>
            <div class="hstat"><span>IA</span><p>Integrada</p></div>
            <div class="hstat"><span>🇨🇴</span><p>En español</p></div>
        </div>
    </div>
    <div class="hero-visual">
        <div class="hero-mockup">
            <div class="hm-header">
                <span class="hm-title">Dashboard de hoy</span>
                <span class="hm-date">📅 Hoy</span>
            </div>
            <div class="hm-prog">
                <div class="hm-prog-top">
                    <span>Progreso del día</span>
                    <strong>75% completado</strong>
                </div>
                <div class="hm-bar"><div class="hm-fill"></div></div>
            </div>
            <div class="hm-cats">
                <div class="hm-cat">
                    <div>💧</div>
                    <span>3</span>
                    <p>Agua</p>
                </div>
                <div class="hm-cat">
                    <div>🏃</div>
                    <span>1</span>
                    <p>Ejercicio</p>
                </div>
                <div class="hm-cat">
                    <div>🍎</div>
                    <span>2</span>
                    <p>Comida</p>
                </div>
                <div class="hm-cat">
                    <div>😴</div>
                    <span>1</span>
                    <p>Sueño</p>
                </div>
            </div>
            <div class="hm-ia">
                <div class="hm-ia-top">
                    <span>🤖</span> Análisis IA — Claude Sonnet
                </div>
                <div class="hm-ia-msg">
                    💧 Tu hidratación mejoró un 40% esta semana. ¡Sigue así!
                </div>
            </div>
            <div class="hm-badges">
                <span class="hm-badge">🔥 Racha 7 días</span>
                <span class="hm-badge">⭐ 350 pts</span>
                <span class="hm-badge">💪 Nivel 3</span>
            </div>
        </div>
    </div>
</section>

<!-- CARACTERÍSTICAS -->
<section class="features" id="caracteristicas">
    <div style="max-width:1200px;margin:0 auto">
        <span class="section-label">¿Por qué MiSaludPlus+?</span>
        <h2 class="section-title">Todo lo que necesitas para<br>vivir más saludable</h2>
        <p class="section-sub">Una plataforma completa diseñada para el contexto colombiano, con inteligencia artificial y gamificación.</p>
        <div class="features-grid">
            <div class="feat-card" data-emoji="🤖">
                <div class="feat-ico" style="background:#d4f0e8">🤖</div>
                <div class="feat-titulo">IA Personalizada</div>
                <div class="feat-desc">Nuestro asistente Claude Sonnet analiza tus hábitos y te da recomendaciones personalizadas como: "Has dormido poco esta semana" o "Tu hidratación mejoró".</div>
                <span class="feat-tag">Anthropic Claude</span>
            </div>
            <div class="feat-card" data-emoji="🏆">
                <div class="feat-ico" style="background:#fdebd0">🏆</div>
                <div class="feat-titulo">Gamificación Real</div>
                <div class="feat-desc">Gana puntos por cada hábito, desbloquea 12 insignias especiales, sube por 8 niveles y compite en retos de 7 y 30 días con la comunidad.</div>
                <span class="feat-tag">8 niveles · 12 insignias</span>
            </div>
            <div class="feat-card" data-emoji="📊">
                <div class="feat-ico" style="background:#daeeff">📊</div>
                <div class="feat-titulo">Estadísticas Avanzadas</div>
                <div class="feat-desc">Visualiza tu progreso con gráficos interactivos de Chart.js: evolución del peso, promedio de sueño, consumo de agua y ejercicio semanal.</div>
                <span class="feat-tag">Chart.js · Tiempo real</span>
            </div>
            <div class="feat-card" data-emoji="😊">
                <div class="feat-ico" style="background:#ede8ff">😊</div>
                <div class="feat-titulo">Mood Tracker</div>
                <div class="feat-desc">Registra tu estado de ánimo diario con 6 emojis. Ve cómo tu bienestar emocional se relaciona con tus hábitos físicos a lo largo del tiempo.</div>
                <span class="feat-tag">Seguimiento emocional</span>
            </div>
            <div class="feat-card" data-emoji="📚">
                <div class="feat-ico" style="background:#d4f0e8">📚</div>
                <div class="feat-titulo">Modo Estudiante</div>
                <div class="feat-desc">Temporizador Pomodoro integrado con registro de horas de estudio por materia, estadísticas de productividad y ciclos automáticos de descanso.</div>
                <span class="feat-tag">Pomodoro · Productividad</span>
            </div>
            <div class="feat-card" data-emoji="👥">
                <div class="feat-ico" style="background:#fdebd0">👥</div>
                <div class="feat-titulo">Comunidad</div>
                <div class="feat-desc">Conecta con amigos, comparte tus logros en el feed, únete a retos sociales y compite en el ranking semanal de la comunidad.</div>
                <span class="feat-tag">Social · Retos</span>
            </div>
        </div>
    </div>
</section>

<!-- MÓDULOS -->
<section class="modulos" id="modulos">
    <div style="max-width:1200px;margin:0 auto">
        <span class="section-label">Módulos disponibles</span>
        <h2 class="section-title">Una plataforma completa,<br>módulo a módulo</h2>
        <div class="modulos-grid">
            <div class="mod-card">
                <div class="mod-ico">🏠</div>
                <div class="mod-nombre">Dashboard</div>
                <div class="mod-desc">Progreso del día, racha, métricas y gráficos</div>
            </div>
            <div class="mod-card">
                <div class="mod-ico">❤️</div>
                <div class="mod-nombre">Hábitos</div>
                <div class="mod-desc">Registro con GPS, valor, unidad y notas</div>
            </div>
            <div class="mod-card">
                <div class="mod-ico">📊</div>
                <div class="mod-nombre">Estadísticas</div>
                <div class="mod-desc">Gráficos por período con tendencias</div>
            </div>
            <div class="mod-card">
                <div class="mod-ico">🏆</div>
                <div class="mod-nombre">Gamificación</div>
                <div class="mod-desc">Puntos, insignias, niveles y retos</div>
            </div>
            <div class="mod-card">
                <div class="mod-ico">😊</div>
                <div class="mod-nombre">Mood Tracker</div>
                <div class="mod-desc">Estado emocional diario con historial</div>
            </div>
            <div class="mod-card">
                <div class="mod-ico">👤</div>
                <div class="mod-nombre">Perfil de Salud</div>
                <div class="mod-desc">IMC, calorías y recomendaciones</div>
            </div>
            <div class="mod-card">
                <div class="mod-ico">🤖</div>
                <div class="mod-nombre">Chat IA</div>
                <div class="mod-desc">Asistente Claude Sonnet en español</div>
                <span class="mod-nuevo">✨ Nuevo</span>
            </div>
            <div class="mod-card">
                <div class="mod-ico">🔔</div>
                <div class="mod-nombre">Recordatorios</div>
                <div class="mod-desc">Alertas push configurables</div>
            </div>
            <div class="mod-card">
                <div class="mod-ico">📚</div>
                <div class="mod-nombre">Modo Estudiante</div>
                <div class="mod-desc">Pomodoro y horas de estudio</div>
                <span class="mod-nuevo">✨ Nuevo</span>
            </div>
            <div class="mod-card">
                <div class="mod-ico">👥</div>
                <div class="mod-nombre">Comunidad</div>
                <div class="mod-desc">Amigos, feed y ranking</div>
                <span class="mod-nuevo">✨ Nuevo</span>
            </div>
            <div class="mod-card">
                <div class="mod-ico">💡</div>
                <div class="mod-nombre">Recomendaciones</div>
                <div class="mod-desc">Tips basados en evidencia</div>
            </div>
            <div class="mod-card">
                <div class="mod-ico">⚙️</div>
                <div class="mod-nombre">Configuración</div>
                <div class="mod-desc">Temas, privacidad y metas</div>
            </div>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="stats-section">
    <div style="max-width:1200px;margin:0 auto">
        <span class="section-label">Números que importan</span>
        <h2 class="section-title">Construido con propósito</h2>
        <div class="stats-grid">
            <div class="stat-item">
                <span class="si-num">12</span>
                <span class="si-lbl">Módulos funcionales</span>
            </div>
            <div class="stat-item">
                <span class="si-num">19</span>
                <span class="si-lbl">Tablas en la base de datos</span>
            </div>
            <div class="stat-item">
                <span class="si-num">100%</span>
                <span class="si-lbl">Pruebas aprobadas</span>
            </div>
            <div class="stat-item">
                <span class="si-num">IA</span>
                <span class="si-lbl">Claude Sonnet integrado</span>
            </div>
        </div>
    </div>
</section>

<!-- CÓMO FUNCIONA -->
<section class="como" id="como-funciona">
    <div style="max-width:1200px;margin:0 auto">
        <span class="section-label">Empezar es fácil</span>
        <h2 class="section-title">En 4 pasos estás<br>mejorando tu salud</h2>
        <div class="como-steps">
            <div class="step">
                <div class="step-num">1</div>
                <div class="step-titulo">Crea tu cuenta</div>
                <div class="step-desc">Regístrate en menos de 30 segundos. Solo necesitas tu nombre, email y contraseña.</div>
            </div>
            <div class="step">
                <div class="step-num">2</div>
                <div class="step-titulo">Completa tu perfil</div>
                <div class="step-desc">Agrega tu peso, altura y objetivo. El sistema calculará tu IMC y calorías automáticamente.</div>
            </div>
            <div class="step">
                <div class="step-num">3</div>
                <div class="step-titulo">Registra hábitos</div>
                <div class="step-desc">Empieza a registrar agua, ejercicio, comida y sueño. Gana puntos por cada registro.</div>
            </div>
            <div class="step">
                <div class="step-num">4</div>
                <div class="step-titulo">Analiza tu progreso</div>
                <div class="step-desc">Revisa tus estadísticas, recibe análisis de IA y mantén tu racha activa día a día.</div>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIOS -->
<section class="test-section" id="testimonios">
    <div style="max-width:1200px;margin:0 auto">
        <span class="section-label">Lo que dicen los usuarios</span>
        <h2 class="section-title">Historias reales de<br>cambios reales</h2>
        <div class="test-grid">
            <div class="test-card">
                <div class="test-stars">★★★★★</div>
                <div class="test-txt">"Llevaba meses intentando tomar más agua y hacer ejercicio. Con MiSaludPlus+ y la gamificación llevo 45 días de racha consecutiva. ¡El chat de IA me da tips increíbles!"</div>
                <div class="test-user">
                    <div class="test-avatar" style="background:#2ecc71">MA</div>
                    <div class="test-nombre">
                        <strong>María Alejandra</strong>
                        <span>Barranquilla, Magdalena</span>
                    </div>
                </div>
            </div>
            <div class="test-card">
                <div class="test-stars">★★★★★</div>
                <div class="test-txt">"El modo Pomodoro me cambió la vida para estudiar. Ahora registro mis horas de estudio y mis hábitos de salud en el mismo lugar. Es una app completa y está en español."</div>
                <div class="test-user">
                    <div class="test-avatar" style="background:#3498db">JC</div>
                    <div class="test-nombre">
                        <strong>Juan Carlos</strong>
                        <span>Santa Marta, Magdalena</span>
                    </div>
                </div>
            </div>
            <div class="test-card">
                <div class="test-stars">★★★★★</div>
                <div class="test-txt">"El análisis de IA me dijo que había dormido poco esa semana comparado con la anterior. Esos datos específicos son los que me ayudan a tomar mejores decisiones para mi salud."</div>
                <div class="test-user">
                    <div class="test-avatar" style="background:#9b59b6">LP</div>
                    <div class="test-nombre">
                        <strong>Laura Patricia</strong>
                        <span>Ciénaga, Magdalena</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA FINAL -->
<section class="cta-final">
    <div style="position:relative;z-index:1">
        <h2>¿Listo para empezar<br>tu transformación?</h2>
        <p>Únete a MiSaludPlus+ hoy. Es completamente gratis, está en español y tiene todo lo que necesitas para mejorar tus hábitos de salud.</p>
        <div class="cta-btns">
            <a href="/MiSaludPlus/pages/registro.php" class="btn-cta-pri">
                🚀 Crear cuenta gratis
            </a>
            <a href="/MiSaludPlus/pages/login.php" class="btn-cta-sec">
                Ya tengo cuenta →
            </a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div style="max-width:1200px;margin:0 auto">
        <div class="footer-top">
            <div class="footer-brand">
                <a href="#" class="fb-logo">
                    <div class="fb-ico">💚</div>
                    <span class="fb-txt">MiSaludPlus+</span>
                </a>
                <p>Plataforma web para registrar y monitorear hábitos saludables. Desarrollada en Colombia para Colombia.</p>
            </div>
            <div class="footer-col">
                <h4>Módulos</h4>
                <a href="/MiSaludPlus/pages/dashboard.php">Dashboard</a>
                <a href="/MiSaludPlus/pages/habitos.php">Hábitos</a>
                <a href="/MiSaludPlus/pages/estadisticas.php">Estadísticas</a>
                <a href="/MiSaludPlus/pages/gamificacion.php">Gamificación</a>
            </div>
            <div class="footer-col">
                <h4>Herramientas</h4>
                <a href="/MiSaludPlus/pages/chat-fitness.php">Chat IA</a>
                <a href="/MiSaludPlus/pages/pomodoro.php">Pomodoro</a>
                <a href="/MiSaludPlus/pages/comunidad.php">Comunidad</a>
                <a href="/MiSaludPlus/pages/analisis-ia.php">Análisis IA</a>
            </div>
            <div class="footer-col">
                <h4>Cuenta</h4>
                <a href="/MiSaludPlus/pages/registro.php">Registrarse</a>
                <a href="/MiSaludPlus/pages/login.php">Iniciar sesión</a>
                <a href="/MiSaludPlus/pages/perfil.php">Mi perfil</a>
                <a href="/MiSaludPlus/pages/configuracion.php">Configuración</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 MiSaludPlus+ — Proyecto UNAD · Ingeniería de Sistemas · Departamento del Magdalena, Colombia</p>
            <div class="footer-tags">
                <span class="footer-tag">PHP 8.2</span>
                <span class="footer-tag">MySQL</span>
                <span class="footer-tag">Claude AI</span>
                <span class="footer-tag">Chart.js</span>
            </div>
        </div>
    </div>
</footer>

<script>
// Nav scroll effect
window.addEventListener('scroll', () => {
    document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
});

// Mobile menu
function toggleMenu() {
    const links = document.querySelector('.nav-links');
    if (links.style.display === 'flex') {
        links.style.display = 'none';
    } else {
        links.style.cssText = 'display:flex;flex-direction:column;position:fixed;top:70px;left:0;right:0;background:#fff;padding:20px;gap:16px;box-shadow:0 8px 24px rgba(0,0,0,.1);z-index:99';
    }
}

// Scroll suave para anclas
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        e.preventDefault();
        const target = document.querySelector(a.getAttribute('href'));
        if (target) target.scrollIntoView({ behavior:'smooth', block:'start' });
        // Cerrar menu móvil
        const links = document.querySelector('.nav-links');
        links.style.display = '';
    });
});

// Animación de entrada al hacer scroll
const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            e.target.style.opacity = '1';
            e.target.style.transform = 'translateY(0)';
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.feat-card, .mod-card, .step, .test-card, .stat-item').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity .6s ease, transform .6s ease';
    observer.observe(el);
});
</script>
</body>
</html>