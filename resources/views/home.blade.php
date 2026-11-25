<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --navy: #0a1f44;
            --navy-soft: #12306b;
            --blue: #1e63e9;
            --blue-light: #4f8dff;
            --cyan: #22d3ee;
            --ink: #0f1f3d;
            --muted: #64748b;
            --line: rgba(15, 31, 61, .08);
            --line-strong: rgba(30, 99, 233, .28);
            --surface: rgba(255, 255, 255, .92);
            --bg: #f5f8ff;
            --radius: 18px;
            --shadow-sm: 0 4px 14px rgba(10, 31, 68, .06);
            --shadow-md: 0 12px 32px rgba(10, 31, 68, .10);
            --shadow-lg: 0 22px 55px rgba(30, 99, 233, .18);
        }

        * { box-sizing: border-box; }
        html, body { height: 100%; }

        body {
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--ink);
            background: var(--bg);
            -webkit-font-smoothing: antialiased;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* ===================== BACKGROUND ANIMÉ ===================== */
        .bg-aurora {
            position: fixed;
            inset: -20%;
            z-index: -3;
            background:
                radial-gradient(45% 45% at 18% 22%, rgba(30, 99, 233, .16), transparent 70%),
                radial-gradient(38% 38% at 82% 28%, rgba(79, 141, 255, .14), transparent 70%),
                radial-gradient(45% 45% at 68% 82%, rgba(34, 211, 238, .10), transparent 70%),
                radial-gradient(50% 50% at 12% 88%, rgba(10, 31, 68, .08), transparent 70%);
            animation: auroraShift 24s ease-in-out infinite alternate;
            filter: blur(40px);
            pointer-events: none;
        }

        @keyframes auroraShift {
            0%   { transform: translate(0, 0) rotate(0deg) scale(1); }
            50%  { transform: translate(-3%, 2%) rotate(4deg) scale(1.05); }
            100% { transform: translate(2%, -3%) rotate(-3deg) scale(1.08); }
        }

        .bg-grid {
            position: fixed;
            inset: 0;
            z-index: -2;
            background-image:
                linear-gradient(rgba(30, 99, 233, .06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(30, 99, 233, .06) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(ellipse 90% 70% at 50% 40%, #000 30%, transparent 85%);
            -webkit-mask-image: radial-gradient(ellipse 90% 70% at 50% 40%, #000 30%, transparent 85%);
            animation: gridDrift 60s linear infinite;
            pointer-events: none;
        }

        @keyframes gridDrift {
            from { background-position: 0 0, 0 0; }
            to   { background-position: 48px 48px, 48px 48px; }
        }

        #particles {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            opacity: .6;
        }

        .bg-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            z-index: -2;
            pointer-events: none;
            opacity: .5;
        }
        .bg-orb.o1 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(30, 99, 233, .35), transparent 70%);
            top: -120px; left: -120px;
            animation: orbit1 20s ease-in-out infinite alternate;
        }
        .bg-orb.o2 {
            width: 440px; height: 440px;
            background: radial-gradient(circle, rgba(79, 141, 255, .28), transparent 70%);
            top: 22%; right: -160px;
            animation: orbit2 26s ease-in-out infinite alternate;
        }
        .bg-orb.o3 {
            width: 360px; height: 360px;
            background: radial-gradient(circle, rgba(34, 211, 238, .22), transparent 70%);
            bottom: -140px; left: 30%;
            animation: orbit3 22s ease-in-out infinite alternate;
        }

        @keyframes orbit1 { 0% { transform: translate(0,0) scale(1); } 100% { transform: translate(130px, 90px) scale(1.15); } }
        @keyframes orbit2 { 0% { transform: translate(0,0) scale(1); } 100% { transform: translate(-110px, 130px) scale(1.1); } }
        @keyframes orbit3 { 0% { transform: translate(0,0) scale(1); } 100% { transform: translate(90px, -110px) scale(1.2); } }

        .bg-vignette {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background: linear-gradient(to bottom,
                transparent 60%,
                rgba(10, 31, 68, .05) 80%,
                rgba(10, 31, 68, .12) 100%);
        }

        /* ===================== NAVBAR ===================== */
        .navbar {
            background: rgba(255, 255, 255, .82);
            backdrop-filter: saturate(180%) blur(18px);
            -webkit-backdrop-filter: saturate(180%) blur(18px);
            border-bottom: 1px solid var(--line);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .navbar-inner {
            width: 100%;
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 18px;
            letter-spacing: -.2px;
            text-decoration: none;
        }

        .brand-badge {
            width: 38px; height: 38px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            color: #fff;
            font-size: 16px;
            background: linear-gradient(135deg, var(--navy), var(--blue));
            box-shadow: 0 8px 20px rgba(30, 99, 233, .35);
        }

        .brand-sub {
            display: block;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            font-size: 10px;
            color: var(--muted);
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        /* ===================== BOUTON ADMIN (NAVBAR) ===================== */
        .nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: auto;
        }

        .btn-admin {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 20px;
            border-radius: 999px;
            border: none;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .2px;
            text-decoration: none;
            background: linear-gradient(135deg, var(--navy), var(--blue));
            box-shadow: 0 10px 22px rgba(30, 99, 233, .32);
            transition: all .28s ease;
        }

        .btn-admin i { color: #bfdbfe; transition: .28s ease; }

        .btn-admin:hover {
            color: #fff;
            transform: translateY(-2px);
            background: linear-gradient(135deg, #0a1f44, #2563eb);
            box-shadow: 0 14px 30px rgba(30, 99, 233, .45);
        }

        .btn-admin:hover i { color: #fff; }

        /* ===================== BOUTON DÉCONNEXION ===================== */
        .logout-fab {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 100;
        }

        .logout {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #fff;
            background: linear-gradient(135deg, #0f1f3d, #1e3a8a);
            border: 1px solid rgba(15, 31, 61, .4);
            border-radius: 999px;
            padding: 10px 18px;
            font-weight: 600;
            font-size: 13px;
            letter-spacing: .2px;
            transition: .28s ease;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(10, 31, 68, .28);
        }

        .logout i { color: #93c5fd; transition: .28s ease; }

        .logout:hover {
            background: linear-gradient(135deg, #0a1f44, #2563eb);
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(30, 99, 233, .45);
        }

        .logout:hover i { color: #fff; transform: translateX(2px); }

        /* ===================== HERO ===================== */
        .hero {
            text-align: center;
            padding: 56px 24px 32px;
            max-width: 760px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px 6px 10px;
            background: rgba(255, 255, 255, .92);
            border: 1px solid var(--line);
            border-radius: 999px;
            color: var(--navy-soft);
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 1.4px;
            box-shadow: var(--shadow-sm);
            backdrop-filter: blur(8px);
        }

        .status-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 4px rgba(34, 197, 94, .18);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 4px rgba(34, 197, 94, .18); }
            50%      { box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
        }

        .hero h1 {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: clamp(26px, 3.8vw, 38px);
            line-height: 1.15;
            letter-spacing: -0.5px;
            margin: 20px 0 12px;
            color: var(--navy);
        }

        .hero h1 .accent {
            background: linear-gradient(120deg, var(--blue) 0%, var(--cyan) 50%, #0f1f3d 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shimmer 6s linear infinite;
        }

        @keyframes shimmer {
            to { background-position: 200% center; }
        }

        /* ===================== MODULES ===================== */
        .modules {
            max-width: 1000px;
            margin: 18px auto 50px;
            padding: 0 24px;
            position: relative;
            z-index: 2;
        }

        .module-card {
            display: flex;
            flex-direction: column;
            height: 100%;
            min-height: 220px; /* Un peu plus grand pour l'esthétique */
            padding: 26px;
            text-decoration: none;
            color: var(--ink);
            background: var(--surface);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            transition: transform .35s cubic-bezier(.2,.8,.2,1),
                        box-shadow .35s ease,
                        border-color .35s ease;
            position: relative;
            overflow: hidden;
            isolation: isolate;
        }

        .module-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--navy), var(--blue), var(--cyan));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .45s ease;
            z-index: 2;
        }

        .module-card::after {
            content: "";
            position: absolute;
            width: 160px; height: 160px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(30, 99, 233, .12), transparent 70%);
            right: -50px; bottom: -60px;
            transition: transform .5s ease, opacity .5s ease;
            z-index: -1;
            opacity: .8;
        }

        .module-card:hover {
            transform: translateY(-5px);
            border-color: var(--line-strong);
            box-shadow: var(--shadow-lg);
        }

        .module-card:hover::before { transform: scaleX(1); }
        .module-card:hover::after  { transform: scale(1.6); opacity: 1; }

        .module-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 22px;
            color: #fff;
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--navy), var(--blue));
            box-shadow: 0 10px 22px rgba(30, 99, 233, .30);
            transition: transform .35s ease, box-shadow .35s ease;
        }

        .module-card:hover .module-icon {
            transform: rotate(-4deg) scale(1.05);
            box-shadow: 0 14px 28px rgba(30, 99, 233, .42);
        }

        .module-card h5 {
            font-family: 'Manrope', sans-serif;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -.2px;
            margin: 0 0 8px;
            color: var(--navy);
        }

        .module-card p {
            color: var(--muted);
            font-size: 13.5px;
            line-height: 1.55;
            margin: 0;
            flex: 1;
        }

        /* ===================== BOUTON FLÈCHE ===================== */
        .module-arrow {
            align-self: flex-end;
            margin-top: 20px;
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            color: #fff;
            background: linear-gradient(135deg, #0f1f3d 0%, #0a1f44 100%);
            font-size: 13px;
            transition: all .35s cubic-bezier(.2,.8,.2,1);
            box-shadow: 0 4px 12px rgba(10, 31, 68, .25);
            border: 1px solid rgba(255, 255, 255, .1);
        }

        .module-card:hover .module-arrow {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            transform: translateX(4px) scale(1.05);
            box-shadow: 0 6px 18px rgba(30, 99, 233, .4);
            border-color: rgba(255, 255, 255, .3);
        }

        /* ===================== RESPONSIVE & A11Y ===================== */
        @media (max-width: 576px) {
            .hero { padding-top: 40px; }
            .module-card { min-height: 190px; padding: 20px; }
            .navbar-inner { padding: 0 18px; }
            .brand-sub { display: none; }
            .bg-orb { display: none; }
            .logout-fab { right: 16px; bottom: 16px; }
            .logout { padding: 10px 16px; font-size: 12.5px; }
            .btn-admin { padding: 9px 14px; font-size: 12.5px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

@php
    $isAdmin = (auth()->check() && (auth()->user()->role ?? null) === 'admin')
               || session('role') === 'admin';
@endphp

<!-- ====== BACKGROUND ANIMÉ ====== -->
<div class="bg-aurora"></div>
<div class="bg-grid"></div>
<canvas id="particles"></canvas>
<div class="bg-orb o1"></div>
<div class="bg-orb o2"></div>
<div class="bg-orb o3"></div>
<div class="bg-vignette"></div>

<!-- ====== NAVBAR ====== -->
<nav class="navbar">
    <div class="navbar-inner">
        <a href="#" class="brand">
            <span class="brand-badge"><i class="fa-solid fa-layer-group"></i></span>
            <span>
                Gestion SAV
                <span class="brand-sub">Plateforme centralisée</span>
            </span>
        </a>

        @if($isAdmin)
            <div class="nav-right">
                <a href="{{ route('admin.users') }}" class="btn-admin">
                    <i class="fa-solid fa-user-shield"></i> Admin
                </a>
            </div>
        @endif
    </div>
</nav>

<!-- ====== HERO ====== -->
<section class="hero">
    <div class="status">
        <span class="status-dot"></span>
        Système en ligne · Session active
    </div>

    <h1>Bienvenue dans <span class="accent">votre espace</span></h1>

</section>

<!-- ====== MODULES ====== -->
<div class="modules">
    <div class="row g-4"> <!-- g-4 pour un espacement plus pro -->

        <div class="col-md-6 col-lg-4">
            <a href="{{ route('factures.index') }}" class="module-card">
                <div class="module-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                <h5>Factures SAV</h5>
                <p>Importation, traitement et génération des factures.</p>
                <span class="module-arrow"><i class="fa-solid fa-arrow-right"></i></span>
            </a>
        </div>

        <div class="col-md-6 col-lg-4">
            <a href="{{ route('archive.index') }}" class="module-card">
                <div class="module-icon"><i class="fa-solid fa-box-archive"></i></div>
                <h5>Archives</h5>
                <p>Consultation et téléchargement des factures archivées.</p>
                <span class="module-arrow"><i class="fa-solid fa-arrow-right"></i></span>
            </a>
        </div>

        <div class="col-md-6 col-lg-4">
            <a href="{{ route('eps.check') }}" class="module-card">
                <div class="module-icon"><i class="fa-solid fa-magnifying-glass-chart"></i></div>
                <h5>Vérification EP</h5>
                <p>Contrôle et comparaison des données EP.</p>
                <span class="module-arrow"><i class="fa-solid fa-arrow-right"></i></span>
            </a>
        </div>

        <div class="col-md-6 col-lg-4">
            <a href="{{ route('eps.export') }}" class="module-card">
                <div class="module-icon"><i class="fa-solid fa-file-export"></i></div>
                <h5>Analyse Export</h5>
                <p>Vérification des EP à partir des fichiers exportés.</p>
                <span class="module-arrow"><i class="fa-solid fa-arrow-right"></i></span>
            </a>
        </div>

        <div class="col-md-6 col-lg-4">
            <a href="{{ route('eps.enrich') }}" class="module-card">
                <div class="module-icon"><i class="fa-solid fa-table-list"></i></div>
                <h5>Complétion Contestation</h5>
                <p>Enrichissement et complétion des fichiers de contestation.</p>
                <span class="module-arrow"><i class="fa-solid fa-arrow-right"></i></span>
            </a>
        </div>

        <div class="col-md-6 col-lg-4">
            <a href="{{ route('b2b.index') }}" class="module-card">
                <div class="module-icon"><i class="fa-solid fa-building"></i></div>
                <h5>Espace B2B</h5>
                <p>Gestion des imports, métrages et factures B2B.</p>
                <span class="module-arrow"><i class="fa-solid fa-arrow-right"></i></span>
            </a>
        </div>

        <!-- Dernière carte bien intégrée -->
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('exports.index') }}" class="module-card">
                <div class="module-icon"><i class="fa-solid fa-file-excel"></i></div>
                <h5>Exports RACC / SAV / PRESTA</h5>
                <p>Import Excel/CSV, calcul des totaux et archives détaillées.</p>
                <span class="module-arrow"><i class="fa-solid fa-arrow-right"></i></span>
            </a>
        </div>

    </div>
</div>

<!-- ====== BOUTON DÉCONNEXION ====== -->
<div class="logout-fab">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="logout" type="submit">
            <i class="fa-solid fa-right-from-bracket"></i>
            Déconnexion
        </button>
    </form>
</div>

<!-- ====== PARTICULES JS ====== -->
<script>
(function () {
    const canvas = document.getElementById('particles');
    if (!canvas) return;

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduceMotion) return;

    const ctx = canvas.getContext('2d');
    let width, height, particles, animationId;
    const DENSITY = 0.00008;
    const MAX_PARTICLES = 90;
    const LINK_DISTANCE = 140;

    function resize() {
        width  = canvas.width  = window.innerWidth  * window.devicePixelRatio;
        height = canvas.height = window.innerHeight * window.devicePixelRatio;
        canvas.style.width  = window.innerWidth  + 'px';
        canvas.style.height = window.innerHeight + 'px';

        const target = Math.min(MAX_PARTICLES, Math.floor(width * height * DENSITY));

        particles = Array.from({ length: target }, () => ({
            x: Math.random() * width,
            y: Math.random() * height,
            vx: (Math.random() - 0.5) * 0.35 * window.devicePixelRatio,
            vy: (Math.random() - 0.5) * 0.35 * window.devicePixelRatio,
            r: (Math.random() * 1.6 + 0.6) * window.devicePixelRatio
        }));
    }

    function draw() {
        ctx.clearRect(0, 0, width, height);

        for (let i = 0; i < particles.length; i++) {
            const p1 = particles[i];
            for (let j = i + 1; j < particles.length; j++) {
                const p2 = particles[j];
                const dx = p1.x - p2.x;
                const dy = p1.y - p2.y;
                const dist = Math.hypot(dx, dy);
                if (dist < LINK_DISTANCE * window.devicePixelRatio) {
                    const alpha = (1 - dist / (LINK_DISTANCE * window.devicePixelRatio)) * 0.22;
                    ctx.strokeStyle = `rgba(30, 99, 233, ${alpha})`;
                    ctx.lineWidth = 1;
                    ctx.beginPath();
                    ctx.moveTo(p1.x, p1.y);
                    ctx.lineTo(p2.x, p2.y);
                    ctx.stroke();
                }
            }
        }

        for (const p of particles) {
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(30, 99, 233, 0.55)';
            ctx.fill();

            p.x += p.vx;
            p.y += p.vy;

            if (p.x < 0 || p.x > width)  p.vx *= -1;
            if (p.y < 0 || p.y > height) p.vy *= -1;
        }

        animationId = requestAnimationFrame(draw);
    }

    function start() {
        cancelAnimationFrame(animationId);
        resize();
        draw();
    }

    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(start, 200);
    });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) cancelAnimationFrame(animationId);
        else draw();
    });

    start();
})();
</script>

</body>
</html>