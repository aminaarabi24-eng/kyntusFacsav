<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - {{ config('app.name') }}</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script>
        (function () {
            if (localStorage.getItem('sav_theme') === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>

    <style>
        :root {
            /* Palette Affinée : Ice Mint + Deep Petrol / Teal Émeraude */
            --white: #ffffff;
            --bg-base: #f3f8f8;
            --forest-950: #041d21;
            --forest-900: #062c30;
            --forest-800: #0b4147;
            --teal-700: #0e7490;
            --teal-600: #0d9488;
            --teal-500: #14b8a6;
            --teal-400: #2dd4bf;
            --teal-50: #eefbfa;
            --teal-100: #ccf5f0;

            --ink-900: #0a1f22;
            --ink-700: #2b484c;
            --ink-500: #547175;
            --ink-400: #7f9a9e;

            --line: rgba(6, 44, 48, 0.085);
            --line-strong: rgba(13, 148, 136, 0.30);
            --shadow-sm: 0 8px 24px -12px rgba(6, 44, 48, 0.13);
            --shadow-md: 0 20px 44px -18px rgba(6, 44, 48, 0.17);
            --glass: rgba(255, 255, 255, 0.85);
        }

        /* =========================================
           DARK MODE : OBSIDIAN PETROL
           ========================================= */
        html[data-theme="dark"] {
            --white: #0a191c;
            --bg-base: #040c0e;
            --teal-50: rgba(20, 184, 166, 0.14);
            --teal-100: rgba(45, 212, 191, 0.24);

            --ink-900: #ecfeff;
            --ink-700: #cbd5e1;
            --ink-500: #8da9ad;
            --ink-400: #5e7a7e;

            --line: rgba(148, 188, 192, 0.13);
            --line-strong: rgba(45, 212, 191, 0.42);
            --shadow-sm: 0 12px 28px -12px rgba(0, 0, 0, 0.62);
            --shadow-md: 0 22px 46px -18px rgba(0, 0, 0, 0.72);
            --glass: rgba(5, 16, 18, 0.86);
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg-base);
            color: var(--ink-900);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            transition: background-color 0.35s ease, color 0.35s ease;
        }

        /* =========================================
           BACKGROUND : DOT MATRIX + ORBS
           ========================================= */
        .bg-scene {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            background: linear-gradient(180deg, #ffffff 0%, #eff6f6 100%);
            transition: background 0.35s ease;
        }

        html[data-theme="dark"] .bg-scene {
            background: linear-gradient(180deg, #040b0d 0%, #07171a 100%);
        }

        .bg-dots {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(13, 148, 136, 0.17) 1.2px, transparent 1.2px);
            background-size: 26px 26px;
            mask-image: radial-gradient(ellipse 85% 75% at 50% 25%, #000 30%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 85% 75% at 50% 25%, #000 30%, transparent 100%);
        }

        html[data-theme="dark"] .bg-dots {
            background-image: radial-gradient(rgba(45, 212, 191, 0.15) 1.2px, transparent 1.2px);
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(95px);
            opacity: 0.34;
            animation: floatOrb 17s ease-in-out infinite alternate;
            will-change: transform;
        }

        .orb-1 {
            width: 520px;
            height: 520px;
            top: -200px;
            right: -120px;
            background: radial-gradient(circle, #99f6e4, #cffafe);
        }

        .orb-2 {
            width: 460px;
            height: 460px;
            bottom: -180px;
            left: -120px;
            background: radial-gradient(circle, #a7f3d0, #d1fae5);
            animation-duration: 22s;
            animation-delay: -5s;
        }

        html[data-theme="dark"] .orb-1 {
            background: radial-gradient(circle, rgba(14, 116, 144, 0.45), transparent);
            opacity: 0.45;
        }

        html[data-theme="dark"] .orb-2 {
            background: radial-gradient(circle, rgba(13, 148, 136, 0.34), transparent);
            opacity: 0.38;
        }

        @keyframes floatOrb {
            0%   { transform: translate(0, 0) scale(1); }
            50%  { transform: translate(-40px, 30px) scale(1.07); }
            100% { transform: translate(35px, -35px) scale(0.95); }
        }

        .particle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.22;
            animation: riseParticle linear infinite;
        }

        html[data-theme="dark"] .particle {
            background: #2dd4bf !important;
            opacity: 0.18;
        }

        @keyframes riseParticle {
            0%   { transform: translateY(105vh) scale(0.6); opacity: 0; }
            15%  { opacity: 0.30; }
            85%  { opacity: 0.30; }
            100% { transform: translateY(-10vh) scale(1.1); opacity: 0; }
        }

        /* =========================================
           TOPBAR
           ========================================= */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: var(--glass);
            backdrop-filter: saturate(180%) blur(18px);
            -webkit-backdrop-filter: saturate(180%) blur(18px);
            border-bottom: 1px solid var(--line);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .topbar.is-scrolled { box-shadow: var(--shadow-sm); }

        .topbar-inner {
            max-width: 1240px;
            margin: 0 auto;
            padding: 11px 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--ink-900);
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 18px;
            letter-spacing: -0.3px;
        }

        .brand-badge {
            width: 39px;
            height: 39px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: #ffffff;
            font-size: 15px;
            background: linear-gradient(135deg, var(--forest-900), var(--teal-600));
            box-shadow: 0 8px 18px -6px rgba(13, 148, 136, 0.45);
            transition: transform 0.35s cubic-bezier(.34, 1.56, .64, 1);
        }

        .brand:hover .brand-badge { transform: rotate(-6deg) scale(1.06); }

        .brand-sub {
            display: block;
            font-family: 'JetBrains Mono', monospace;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--teal-600);
            margin-top: 1px;
        }

        html[data-theme="dark"] .brand-sub { color: var(--teal-400); }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .nav-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 11px;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid var(--line);
            background: var(--white);
            color: var(--ink-700);
            box-shadow: var(--shadow-sm);
            transition: all 0.25s cubic-bezier(.34, 1.56, .64, 1);
        }

        .nav-btn i {
            color: var(--teal-600);
            font-size: 13px;
            transition: transform 0.25s ease, color 0.25s ease;
        }

        html[data-theme="dark"] .nav-btn i { color: var(--teal-400); }

        .nav-btn:hover {
            transform: translateY(-2px);
            border-color: var(--line-strong);
            color: var(--ink-900);
        }

        .nav-btn.primary {
            background: linear-gradient(135deg, var(--forest-900), var(--forest-800));
            border-color: transparent;
            color: #ffffff;
        }

        .nav-btn.primary i { color: #5eead4; }

        .nav-btn.primary:hover {
            background: linear-gradient(135deg, var(--teal-700), var(--teal-500));
            box-shadow: 0 10px 22px -8px rgba(13, 148, 136, 0.5);
        }

        .nav-btn.primary:hover i { color: #ffffff; transform: scale(1.1); }

        .nav-btn.icon-only {
            width: 38px;
            height: 38px;
            padding: 0;
            justify-content: center;
        }

        .nav-btn.logout-btn:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        .nav-btn.logout-btn:hover i { color: #ffffff; transform: translateX(2px); }

        /* =========================================
           MAIN LAYOUT
           ========================================= */
        .shell {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1240px;
            margin: 0 auto;
            padding: 22px 26px 28px;
            min-height: calc(100vh - 64px);
            display: flex;
            flex-direction: column;
        }

        /* =========================================
           HERO BANNER
           ========================================= */
        .hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            padding: 24px 28px;
            margin-bottom: 24px;
            border-radius: 24px;
            background: linear-gradient(135deg, #ffffff 0%, #f4fbfb 58%, #e5f6f5 100%);
            border: 1px solid var(--teal-100);
            box-shadow: var(--shadow-md), inset 0 1px 0 rgba(255, 255, 255, 0.85);
            overflow: hidden;
            transition: background 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
        }

        html[data-theme="dark"] .hero {
            background: linear-gradient(135deg, #0a1f23 0%, #071417 65%, #0d2b30 100%);
            border-color: rgba(45, 212, 191, 0.22);
            box-shadow: var(--shadow-md), inset 0 1px 0 rgba(45, 212, 191, 0.14);
        }

        .hero::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--forest-900), var(--teal-700), var(--teal-500), #34d399);
        }

        .hero::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(105deg, transparent, rgba(255, 255, 255, 0.8), transparent);
            animation: heroSweep 8s ease-in-out infinite;
            pointer-events: none;
        }

        html[data-theme="dark"] .hero::before {
            background: linear-gradient(105deg, transparent, rgba(45, 212, 191, 0.11), transparent);
        }

        @keyframes heroSweep {
            0%   { left: -80%; }
            45%  { left: 140%; }
            100% { left: 140%; }
        }

        .hero-left { position: relative; z-index: 1; }

        .hero-badges {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 9px;
        }

        .live-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 4px 11px;
            border-radius: 999px;
            background: var(--forest-900);
            color: #ffffff;
            font-family: 'JetBrains Mono', monospace;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            box-shadow: 0 8px 18px -6px rgba(6, 44, 48, 0.45);
        }

        html[data-theme="dark"] .live-badge {
            background: #0f383d;
            border: 1px solid rgba(45, 212, 191, 0.32);
        }

        .role-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 999px;
            background: var(--teal-50);
            border: 1px solid var(--teal-100);
            color: var(--teal-700);
            font-family: 'JetBrains Mono', monospace;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
        }

        html[data-theme="dark"] .role-pill { color: #5eead4; }

        .pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #34d399;
            box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.75);
            animation: pulseDot 1.9s infinite;
        }

        @keyframes pulseDot {
            0%   { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.75); }
            70%  { box-shadow: 0 0 0 8px rgba(52, 211, 153, 0); }
            100% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0); }
        }

        .hero h1 {
            margin: 0 0 5px;
            font-family: 'Outfit', sans-serif;
            font-size: clamp(22px, 2.7vw, 30px);
            font-weight: 800;
            letter-spacing: -0.4px;
            color: var(--ink-900);
        }

        .hero h1 span {
            background: linear-gradient(90deg, var(--forest-900), var(--teal-700), var(--teal-500), var(--forest-900));
            background-size: 250% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradText 6s linear infinite;
        }

        html[data-theme="dark"] .hero h1 span {
            background: linear-gradient(90deg, #cffafe, #2dd4bf, #34d399, #cffafe);
            background-size: 250% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @keyframes gradText { to { background-position: 250% center; } }

        .hero p {
            margin: 0;
            font-size: 13px;
            color: var(--ink-500);
        }

        .hero-clock {
            position: relative;
            z-index: 1;
            text-align: right;
            padding: 13px 19px;
            border-radius: 17px;
            background: linear-gradient(135deg, var(--forest-900), var(--forest-950));
            color: #ffffff;
            border: 1px solid rgba(94, 234, 212, 0.24);
            box-shadow: 0 16px 32px -14px rgba(6, 44, 48, 0.55);
            min-width: 194px;
        }

        html[data-theme="dark"] .hero-clock {
            background: linear-gradient(135deg, #041215, #092428);
            border-color: rgba(45, 212, 191, 0.32);
        }

        .clock-label {
            font-family: 'JetBrains Mono', monospace;
            font-size: 9px;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: #5eead4;
            margin-bottom: 2px;
        }

        .clock-time {
            font-family: 'JetBrains Mono', monospace;
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 1px;
        }

        .clock-date {
            font-size: 11px;
            color: #cbd5e1;
            text-transform: capitalize;
            margin-top: 2px;
        }

        /* =========================================
           TOOLBAR : FILTRES + RECHERCHE
           ========================================= */
        .main-block {
            margin-bottom: auto;
            padding-bottom: 28px;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .filter-pills {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .pill-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 14px;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: var(--white);
            color: var(--ink-500);
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(.34, 1.56, .64, 1);
        }

        .pill-btn .pill-num {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            padding: 1px 6px;
            border-radius: 999px;
            background: var(--teal-50);
            color: var(--teal-700);
        }

        html[data-theme="dark"] .pill-btn .pill-num { color: #5eead4; }

        .pill-btn:hover {
            border-color: var(--line-strong);
            color: var(--ink-900);
            transform: translateY(-1px);
        }

        .pill-btn.active {
            background: linear-gradient(135deg, var(--forest-900), var(--teal-600));
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 8px 18px -6px rgba(13, 148, 136, 0.45);
        }

        .pill-btn.active .pill-num {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }

        .search-bar {
            width: 100%;
            max-width: 400px;
            margin-left: auto;
        }

        .search-wrap {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 13px;
            height: 43px;
            border-radius: 14px;
            background: var(--white);
            border: 1px solid var(--line);
            box-shadow: var(--shadow-sm);
            transition: background-color 0.3s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .search-wrap:focus-within {
            border-color: var(--teal-500);
            box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.16), var(--shadow-sm);
        }

        .search-ico {
            color: var(--teal-600);
            font-size: 13.5px;
            flex-shrink: 0;
        }

        html[data-theme="dark"] .search-ico { color: var(--teal-400); }

        .search-input {
            flex: 1;
            min-width: 0;
            height: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--ink-900);
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 500;
        }

        .search-input::placeholder { color: var(--ink-400); }

        .search-kbd {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            font-weight: 700;
            color: var(--ink-400);
            border: 1px solid var(--line);
            padding: 2px 6px;
            border-radius: 6px;
            flex-shrink: 0;
        }

        .search-count {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10.5px;
            font-weight: 700;
            color: var(--teal-700);
            background: var(--teal-50);
            border: 1px solid var(--teal-100);
            padding: 2px 8px;
            border-radius: 999px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        html[data-theme="dark"] .search-count { color: #5eead4; }

        .search-clear {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            border: 0;
            display: grid;
            place-items: center;
            cursor: pointer;
            background: rgba(13, 148, 136, 0.1);
            color: var(--teal-700);
            font-size: 11.5px;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .search-clear[hidden] { display: none; }
        .search-clear:hover { background: var(--teal-600); color: #ffffff; }

        /* =========================================
           GRILLE DE MODULES (TILT 3D + DARK REVEAL)
           ========================================= */
        .mod-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            perspective: 1200px;
        }

        .mod.is-hidden { display: none !important; }

        .no-results {
            grid-column: 1 / -1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 40px 20px;
            text-align: center;
            border-radius: 22px;
            background: var(--white);
            border: 1px dashed var(--line-strong);
            color: var(--ink-500);
            box-shadow: var(--shadow-sm);
        }

        .no-results[hidden] { display: none; }
        .no-results i { font-size: 28px; color: var(--teal-500); opacity: 0.85; }
        .no-results p { margin: 0; font-size: 14px; font-weight: 600; color: var(--ink-700); }

        .no-results button {
            margin-top: 4px;
            padding: 8px 16px;
            border-radius: 10px;
            border: 0;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            font-size: 12.5px;
            font-weight: 700;
            color: #ffffff;
            background: linear-gradient(135deg, var(--forest-900), var(--teal-600));
            box-shadow: 0 8px 18px -6px rgba(13, 148, 136, 0.5);
            transition: transform 0.2s ease;
        }

        .no-results button:hover { transform: translateY(-2px); }

        .mod {
            --mx: 50%;
            --my: 50%;
            /* Défaut SAV : Deep Petrol -> Teal Émeraude */
            --s1: #062c30;
            --s2: #0d9488;
            --s3: #2dd4bf;
            --dark-bg: #052226;
            --glow-rgb: 20, 184, 166;

            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 226px;
            padding: 22px 22px 18px;
            overflow: hidden;
            background-color: var(--white);
            border: 1px solid var(--line);
            border-radius: 22px;
            text-decoration: none;
            color: inherit;
            box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255, 255, 255, 0.7);
            transform-style: preserve-3d;
            will-change: transform;
            transition: transform 0.25s ease-out,
                        background-color 0.35s ease,
                        border-color 0.35s ease,
                        box-shadow 0.35s ease;
        }

        html[data-theme="dark"] .mod {
            box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }

        /* Espace B2B : Indigo / Violet */
        .mod.tone-indigo {
            --s1: #2e1065;
            --s2: #6d28d9;
            --s3: #a78bfa;
            --dark-bg: #1a0f3b;
            --glow-rgb: 139, 92, 246;
        }

        /* Facture PRESTA : Ambre / Cuivre */
        .mod.tone-amber {
            --s1: #78350f;
            --s2: #d97706;
            --s3: #fbbf24;
            --dark-bg: #291506;
            --glow-rgb: 245, 158, 11;
        }

        .mod:focus-visible {
            outline: 3px solid var(--s2);
            outline-offset: 3px;
        }

        .mod::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3.5px;
            z-index: 6;
            background: linear-gradient(90deg, var(--s1), var(--s2), var(--s3), var(--s1));
            background-size: 240% 100%;
            animation: barFlow 4.2s linear infinite;
        }

        @keyframes barFlow {
            0%   { background-position: 0% 50%; }
            100% { background-position: 240% 50%; }
        }

        .mod > .mod-bg-text { display: none; }

        /* Couche sombre clonée découpée par le cercle progressif */
        .mod-dark-clone {
            position: absolute;
            inset: 0;
            z-index: 4;
            display: flex;
            flex-direction: column;
            padding: inherit;
            background-color: var(--dark-bg);
            border-radius: inherit;
            overflow: hidden;
            pointer-events: none;
            user-select: none;
            -webkit-user-select: none;
            clip-path: circle(0px at 50% 50%);
            -webkit-clip-path: circle(0px at 50% 50%);
            will-change: clip-path;
        }

        .mod-dark-clone::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1;
            background: radial-gradient(320px circle at var(--mx) var(--my), rgba(var(--glow-rgb), 0.30), transparent 65%);
            pointer-events: none;
        }

        /* Watermark fluide */
        .mod-bg-text {
            position: absolute;
            top: 0;
            left: 0;
            z-index: 0;
            pointer-events: none;
            user-select: none;
            white-space: nowrap;
            font-family: 'Outfit', sans-serif;
            font-size: clamp(38px, 4.2vw, 60px);
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.07);
            -webkit-text-stroke: 1.5px rgba(255, 255, 255, 0.22);
            will-change: transform;
            transform: translate3d(var(--bgx, 50%), var(--bgy, 50%), 0)
                       translate(-50%, -50%)
                       rotate(var(--bg-rot, 0deg))
                       scale(var(--bg-scale, 0.72));
        }

        /* Click Ripple */
        .card-ripple {
            position: absolute;
            border-radius: 50%;
            transform: scale(0);
            background: radial-gradient(circle, rgba(var(--glow-rgb), 0.45) 0%, transparent 70%);
            animation: cardRipple 0.65s ease-out forwards;
            pointer-events: none;
            z-index: 5;
        }

        @keyframes cardRipple {
            to { transform: scale(3.5); opacity: 0; }
        }

        .mod-top {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .mod-ico {
            position: relative;
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 18px;
            color: #ffffff;
            background: linear-gradient(135deg, var(--s1), var(--s2));
            box-shadow: 0 10px 20px -8px rgba(var(--glow-rgb), 0.55);
            transition: transform 0.45s cubic-bezier(.34, 1.56, .64, 1),
                        background 0.35s ease,
                        box-shadow 0.35s ease;
        }

        .mod-ico::after {
            content: "";
            position: absolute;
            inset: -4px;
            border-radius: 17px;
            border: 2px solid var(--s3);
            opacity: 0;
            transform: scale(0.85);
            transition: all 0.4s ease;
        }

        @keyframes icoRingPulse {
            0%   { transform: scale(1); opacity: 0.55; }
            100% { transform: scale(1.35); opacity: 0; }
        }

        .mod-index {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.8px;
            padding: 4px 10px;
            border-radius: 999px;
            background: var(--teal-50);
            color: var(--s2);
            border: 1px solid var(--line);
            transition: all 0.3s ease;
        }

        .mod-index-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--s2);
        }

        html[data-theme="dark"] .mod-index { color: var(--s3); }
        html[data-theme="dark"] .mod-index-dot { background: var(--s3); }

        .mod h2 {
            position: relative;
            z-index: 2;
            margin: 0 0 6px;
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 19px;
            letter-spacing: -0.25px;
            color: var(--ink-900);
            transform-origin: left center;
            transition: color 0.3s ease,
                        transform 0.38s cubic-bezier(.34, 1.56, .64, 1),
                        text-shadow 0.35s ease;
        }

        .mod-desc {
            position: relative;
            z-index: 2;
            margin: 0 0 16px;
            font-size: 13px;
            color: var(--ink-500);
            line-height: 1.55;
            flex: 1;
        }

        .mod-foot {
            position: relative;
            z-index: 2;
            margin-top: auto;
            padding-top: 13px;
            border-top: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .mod-tag {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: var(--ink-400);
        }

        .open {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 10px;
            color: #ffffff;
            font-weight: 700;
            font-size: 12px;
            background: linear-gradient(135deg, var(--s1), var(--s2));
            box-shadow: 0 8px 18px -8px rgba(var(--glow-rgb), 0.55);
            transition: all 0.32s cubic-bezier(.34, 1.56, .64, 1);
        }

        .open::before {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.42), transparent);
            animation: btnAutoShine 5.5s ease-in-out infinite;
        }

        @keyframes btnAutoShine {
            0%, 72% { left: -120%; }
            100%    { left: 140%; }
        }

        .open i {
            font-size: 11px;
            transition: transform 0.35s cubic-bezier(.34, 1.56, .64, 1);
        }

        @keyframes arrowBounce {
            0%, 100% { transform: translateX(0); }
            50%      { transform: translateX(5px); }
        }

        /* =========================================
           STYLES DE LA COUCHE SOMBRE (.mod-dark-clone)
           ========================================= */
        .mod-dark-clone h2 {
            z-index: 3;
            color: #ffffff;
            text-shadow: 0 0 24px rgba(var(--glow-rgb), 0.7);
        }

        .mod-dark-clone .mod-ico {
            background: linear-gradient(135deg, var(--s2), var(--s3));
            box-shadow: 0 12px 28px -4px rgba(var(--glow-rgb), 0.6);
        }

        .mod-dark-clone .mod-index {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }

        .mod-dark-clone .mod-index-dot { background: var(--s3); }
        .mod-dark-clone .mod-desc { color: #cbd5e1; }
        .mod-dark-clone .mod-foot { border-top-color: rgba(255, 255, 255, 0.14); }
        .mod-dark-clone .mod-tag  { color: #94a3b8; }

        .mod-dark-clone .open {
            background: linear-gradient(135deg, var(--s2), var(--s3));
            color: #041d21;
            box-shadow: 0 12px 26px -6px rgba(var(--glow-rgb), 0.65);
        }

        .mod.tone-indigo .mod-dark-clone .open { color: #ffffff; }

        /* =========================================
           SURVOL SYNCHRONISÉ
           ========================================= */
        .mod:hover {
            border-color: rgba(var(--glow-rgb), 0.45);
            box-shadow: 0 22px 46px -18px rgba(6, 44, 48, 0.34);
        }

        .mod.is-full-dark {
            border-color: rgba(var(--glow-rgb), 0.65);
            box-shadow:
                0 26px 52px -16px rgba(4, 29, 33, 0.62),
                0 0 28px -6px rgba(var(--glow-rgb), 0.48),
                inset 0 1px 0 rgba(255, 255, 255, 0.18);
        }

        .mod:active { transform: scale(0.985) !important; }
        .mod:hover .mod-ico { transform: scale(1.12) rotate(-8deg); }
        .mod:hover .mod-dark-clone .mod-ico::after {
            opacity: 0.55;
            animation: icoRingPulse 1.4s ease-out infinite;
        }
        .mod:hover h2 { transform: scale(1.06) translateX(2px); }
        .mod:hover .open { transform: scale(1.05) translateX(2px); }
        .mod:hover .open i { animation: arrowBounce 0.8s ease-in-out infinite; }

        /* =========================================
           FOOTER & ENTRÉE
           ========================================= */
        .footer {
            margin-top: 6px;
            padding-top: 14px;
            border-top: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 11px;
            color: var(--ink-400);
            font-family: 'JetBrains Mono', monospace;
            letter-spacing: 0.5px;
        }

        .rise {
            opacity: 0;
            transform: translateY(20px) scale(0.97);
            animation: riseIn 0.6s cubic-bezier(.22, 1, .36, 1) forwards;
            animation-delay: var(--d, 0ms);
        }

        @keyframes riseIn {
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @media (max-width: 1024px) {
            .mod-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 720px) {
            .topbar-inner { padding: 10px 16px; }
            .shell { padding: 16px 16px 28px; }
            .mod-grid { grid-template-columns: 1fr; }
            .search-bar { max-width: 100%; margin-left: 0; }
            .brand-sub, .search-kbd { display: none; }
            .nav-btn .btn-txt { display: none; }
            .hero-clock {
                width: 100%;
                text-align: left;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .rise { opacity: 1; transform: none; }
        }
    </style>
</head>

<body>

@php
    $user = auth()->check() ? auth()->user() : null;
    $role = ($user->role ?? null) ?? session('role');
    $isAdmin = $role === 'admin';
    $canViewExports = in_array($role, ['admin', 'manager'], true);

    $roleLabel = [
        'admin'   => 'Administrateur',
        'manager' => 'Manager',
    ][$role ?? ''] ?? 'Utilisateur';

    $modules = [
        [
            'num'   => '01',
            'title' => 'Factures SAV',
            'short' => 'FACTURES',
            'desc'  => 'Importation, traitement et génération des factures.',
            'icon'  => 'fa-file-invoice-dollar',
            'route' => route('factures.index'),
            'tag'   => 'Module SAV',
            'cat'   => 'sav',
            'tone'  => '',
        ],
        [
            'num'   => '02',
            'title' => 'Archives',
            'short' => 'ARCHIVES',
            'desc'  => 'Consultation et téléchargement des factures archivées.',
            'icon'  => 'fa-box-archive',
            'route' => route('archive.index'),
            'tag'   => 'Module SAV',
            'cat'   => 'sav',
            'tone'  => '',
        ],
        [
            'num'   => '03',
            'title' => 'Vérification EP',
            'short' => 'VERIF EP',
            'desc'  => 'Contrôle et comparaison des données EP.',
            'icon'  => 'fa-magnifying-glass-chart',
            'route' => route('eps.check'),
            'tag'   => 'Contrôle EP',
            'cat'   => 'ep',
            'tone'  => '',
        ],
        [
            'num'   => '04',
            'title' => 'Analyse Export',
            'short' => 'ANALYSE',
            'desc'  => 'Vérification des EP à partir des fichiers exportés.',
            'icon'  => 'fa-file-export',
            'route' => route('eps.export'),
            'tag'   => 'Contrôle EP',
            'cat'   => 'ep',
            'tone'  => '',
        ],
        [
            'num'   => '05',
            'title' => 'Gestion des Garanties',
            'short' => 'GARANTIES',
            'desc'  => 'Comparaison des fichiers et génération de 7 feuilles Excel par catégorie.',
            'icon'  => 'fa-shield-halved',
            'route' => route('garanties.index'),
            'tag'   => 'Garanties',
            'cat'   => 'sav',
            'tone'  => '',
        ],
        [
            'num'   => '06',
            'title' => 'Complétion Contestation',
            'short' => 'CONTESTATION',
            'desc'  => 'Enrichissement et complétion des fichiers de contestation.',
            'icon'  => 'fa-table-list',
            'route' => route('eps.enrich'),
            'tag'   => 'Contestation',
            'cat'   => 'ep',
            'tone'  => '',
        ],
        [
            'num'   => '07',
            'title' => 'Espace B2B',
            'short' => 'B2B',
            'desc'  => 'Gestion des imports, métrages et factures B2B.',
            'icon'  => 'fa-building',
            'route' => route('b2b.index'),
            'tag'   => 'Espace B2B',
            'cat'   => 'b2b',
            'tone'  => 'tone-indigo',
        ],
        [
            'num'   => '08',
            'title' => 'Facture PRESTA',
            'short' => 'PRESTA',
            'desc'  => 'Calcul des prestations (jarretières, installation, matériel, déplacement) et écarts.',
            'icon'  => 'fa-screwdriver-wrench',
            'route' => route('presta.index'),
            'tag'   => 'Prestations',
            'cat'   => 'b2b',
            'tone'  => 'tone-amber',
        ],
    ];
@endphp

<!-- BACKGROUND -->
<div class="bg-scene" aria-hidden="true" id="bgScene">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="bg-dots"></div>
</div>

<!-- TOPBAR -->
<header class="topbar" id="mainTopbar">
    <div class="topbar-inner">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-badge"><i class="fa-solid fa-layer-group"></i></span>
            <span>
               PiloteFact
                <span class="brand-sub">Plateforme centralisée</span>
            </span>
        </a>

        <div class="nav-actions">
            @if($isAdmin)
                <a href="{{ route('admin.users') }}" class="nav-btn primary" title="Administration">
                    <i class="fa-solid fa-user-shield"></i>
                    <span class="btn-txt">Administration</span>
                </a>
                <a href="{{ route('admin.facture.settings') }}" class="nav-btn primary" title="Paramétrage factures">
                    <i class="fa-solid fa-sliders"></i>
                    <span class="btn-txt">Paramétrage factures</span>
                </a>
            @endif

            <button type="button" class="nav-btn icon-only" id="themeToggle" aria-label="Changer de thème" title="Mode sombre / clair">
                <i class="fa-solid fa-moon" id="themeIcon"></i>
            </button>

            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="nav-btn logout-btn" title="Déconnexion">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span class="btn-txt">Déconnexion</span>
                </button>
            </form>
        </div>
    </div>
</header>

<!-- MAIN CONTENT -->
<div class="shell">

    <!-- HERO BANNER -->
    <section class="hero rise" style="--d: 40ms">
        <div class="hero-left">
            <div class="hero-badges">
                <div class="live-badge">
                    <span class="pulse-dot"></span>
                    Système en ligne · Session active
                </div>
                <div class="role-pill">
                    <i class="fa-regular fa-user"></i>
                    {{ $roleLabel }}
                </div>
            </div>
            <h1>
                <span id="greetingText">Bonjour</span>{{ $user && $user->name ? ', ' . $user->name : ' dans votre espace' }}
            </h1>
            <p>Espace centralisé de gestion SAV, facturation, contrôles EP, B2B et prestations.</p>
        </div>

        <div class="hero-clock">
            <div class="clock-label">Heure locale</div>
            <div class="clock-time" id="liveTime">--:--:--</div>
            <div class="clock-date" id="liveDate">Chargement...</div>
        </div>
    </section>

    <!-- MODULES -->
    <main class="main-block">

        <!-- BARRE FILTRES + RECHERCHE -->
        <div class="toolbar rise" style="--d: 100ms">
            <div class="filter-pills" id="filterPills">
                <button type="button" class="pill-btn active" data-cat="all">Tous <span class="pill-num">8</span></button>
                <button type="button" class="pill-btn" data-cat="sav">Factures & SAV <span class="pill-num">3</span></button>
                <button type="button" class="pill-btn" data-cat="ep">Contrôle EP <span class="pill-num">3</span></button>
                <button type="button" class="pill-btn" data-cat="b2b">B2B & PRESTA <span class="pill-num">2</span></button>
            </div>

            <div class="search-bar">
                <div class="search-wrap">
                    <i class="fa-solid fa-magnifying-glass search-ico" aria-hidden="true"></i>
                    <input type="text"
                           id="cardSearch"
                           class="search-input"
                           placeholder="Rechercher un module..."
                           autocomplete="off"
                           aria-label="Rechercher un module">
                    <span class="search-kbd" title="Raccourci clavier">/</span>
                    <span class="search-count" id="searchCount">0 / 0</span>
                    <button type="button" class="search-clear" id="searchClear" aria-label="Effacer" hidden>
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- GRILLE DES CARTES -->
        <section class="mod-grid" id="modGrid">
            @foreach($modules as $idx => $m)
                <a href="{{ $m['route'] }}"
                   class="mod {{ $m['tone'] }} rise tilt-card"
                   data-cat="{{ $m['cat'] }}"
                   data-name="{{ $m['title'] }} {{ $m['desc'] }} {{ $m['tag'] }}"
                   style="--d: {{ 140 + ($idx * 45) }}ms">

                    <span class="mod-bg-text" aria-hidden="true">{{ $m['short'] }}</span>

                    <div class="mod-top">
                        <span class="mod-ico">
                            <i class="fa-solid {{ $m['icon'] }}"></i>
                        </span>
                        <span class="mod-index">
                            <span class="mod-index-dot"></span>
                            {{ $m['num'] }}
                        </span>
                    </div>

                    <h2>{{ $m['title'] }}</h2>
                    <p class="mod-desc">{{ $m['desc'] }}</p>

                    <div class="mod-foot">
                        <span class="mod-tag">{{ $m['tag'] }}</span>
                        <span class="open">
                            Accéder <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </div>
                </a>
            @endforeach

            <!-- État vide -->
            <div class="no-results" id="noResults" hidden>
                <i class="fa-solid fa-folder-open"></i>
                <p id="noResultsText">Aucun module trouvé.</p>
                <button type="button" id="resetSearchBtn">Réinitialiser les filtres</button>
            </div>
        </section>

    </main>

    <footer class="footer">
        <span>© {{ date('Y') }} {{ config('app.name') }} · Gestion SAV</span>
        <span>Plateforme Centralisée</span>
    </footer>

</div>

<script>
    /* 1. Particules flottantes */
    const bgScene = document.getElementById('bgScene');
    const colors = ['#062c30', '#0d9488', '#2dd4bf', '#10b981'];
    for (let i = 0; i < 14; i++) {
        const p = document.createElement('span');
        p.className = 'particle';
        const size = Math.random() * 7 + 4;
        p.style.width = `${size}px`;
        p.style.height = `${size}px`;
        p.style.left = `${Math.random() * 100}%`;
        p.style.background = colors[i % colors.length];
        p.style.animationDuration = `${Math.random() * 14 + 13}s`;
        p.style.animationDelay = `-${Math.random() * 15}s`;
        bgScene.appendChild(p);
    }

    /* 2. Horloge & Salutation dynamique */
    function updateClock() {
        const now = new Date();
        const h = now.getHours();
        document.getElementById('greetingText').textContent = (h >= 18 || h < 5) ? 'Bonsoir' : 'Bonjour';
        document.getElementById('liveTime').textContent = now.toLocaleTimeString('fr-FR', {
            hour: '2-digit', minute: '2-digit', second: '2-digit'
        });
        document.getElementById('liveDate').textContent = now.toLocaleDateString('fr-FR', {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
        });
    }
    updateClock();
    setInterval(updateClock, 1000);

    /* 3. Topbar scroll */
    const topbar = document.getElementById('mainTopbar');
    if (topbar) {
        const onScroll = () => topbar.classList.toggle('is-scrolled', window.scrollY > 10);
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* 4. Toggle Dark Mode */
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    function syncThemeIcon() {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        themeIcon.className = isDark ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    }
    syncThemeIcon();
    themeToggle.addEventListener('click', () => {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        if (isDark) {
            document.documentElement.removeAttribute('data-theme');
            localStorage.setItem('sav_theme', 'light');
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
            localStorage.setItem('sav_theme', 'dark');
        }
        syncThemeIcon();
    });

    /* 5. Cartes 3D Tilt + Révélation sombre progressive + Watermark fluide */
    document.querySelectorAll('.tilt-card').forEach(card => {
        const clone = document.createElement('div');
        clone.className = 'mod-dark-clone';
        clone.setAttribute('aria-hidden', 'true');
        clone.innerHTML = card.innerHTML;
        clone.querySelectorAll('[id]').forEach(el => el.removeAttribute('id'));
        clone.querySelectorAll('a, button, input').forEach(el => el.setAttribute('tabindex', '-1'));
        card.appendChild(clone);

        const bgText = clone.querySelector('.mod-bg-text');

        let targetX = 0, targetY = 0;
        let curX = 0, curY = 0;
        let curCircleX = 0, curCircleY = 0;
        let curScale = 0.72, targetScale = 0.72;
        let curRot = 0;
        let curR = 0, targetR = 0;
        let isInside = false;
        let rafId = null;

        function getLocalPos(e) {
            const rect = card.getBoundingClientRect();
            const scaleX = rect.width ? card.offsetWidth / rect.width : 1;
            const scaleY = rect.height ? card.offsetHeight / rect.height : 1;
            return {
                x: (e.clientX - rect.left) * scaleX,
                y: (e.clientY - rect.top) * scaleY,
                w: card.offsetWidth,
                h: card.offsetHeight,
                rect
            };
        }

        function computeDarkRadius(x, y, w, h) {
            const dx = Math.min(Math.max(x, 0), w);
            const dy = Math.min(Math.max(y, 0), h);
            const edgeX = Math.min(dx, w - dx) / (w / 2);
            const edgeY = Math.min(dy, h - dy) / (h / 2);
            const centerProgress = Math.max(0, Math.min(1, Math.min(edgeX, edgeY)));

            const t = Math.max(0, Math.min(1, centerProgress / 0.65));
            const eased = Math.pow(t, 1.85);
            const minR = 68;
            const maxR = Math.hypot(Math.max(dx, w - dx), Math.max(dy, h - dy)) + 24;

            return { r: minR + (maxR - minR) * eased, t };
        }

        function applyVisuals() {
            const rVal = Math.max(0, curR).toFixed(2);
            const cx = curCircleX.toFixed(2);
            const cy = curCircleY.toFixed(2);
            const clip = `circle(${rVal}px at ${cx}px ${cy}px)`;
            clone.style.clipPath = clip;
            clone.style.webkitClipPath = clip;

            if (bgText) {
                bgText.style.setProperty('--bgx', `${curX.toFixed(2)}px`);
                bgText.style.setProperty('--bgy', `${curY.toFixed(2)}px`);
                bgText.style.setProperty('--bg-scale', curScale.toFixed(3));
                bgText.style.setProperty('--bg-rot', `${curRot.toFixed(2)}deg`);
            }
        }

        function tick() {
            const dx = targetX - curX;
            const dy = targetY - curY;
            curX += dx * 0.13;
            curY += dy * 0.13;
            curCircleX += (targetX - curCircleX) * 0.2;
            curCircleY += (targetY - curCircleY) * 0.2;
            curR += (targetR - curR) * 0.14;
            curScale += (targetScale - curScale) * 0.14;

            const desiredRot = Math.max(-10, Math.min(10, dx * 0.12));
            curRot += (desiredRot - curRot) * 0.15;

            if (!isInside && curR < 0.8) curR = 0;

            applyVisuals();

            if (
                Math.abs(dx) > 0.15 ||
                Math.abs(dy) > 0.15 ||
                Math.abs(targetX - curCircleX) > 0.15 ||
                Math.abs(targetY - curCircleY) > 0.15 ||
                Math.abs(targetR - curR) > 0.2 ||
                Math.abs(targetScale - curScale) > 0.002 ||
                Math.abs(curRot) > 0.05
            ) {
                rafId = requestAnimationFrame(tick);
            } else {
                rafId = null;
            }
        }

        function startLoop() {
            if (!rafId) rafId = requestAnimationFrame(tick);
        }

        card.addEventListener('pointerenter', (e) => {
            if (e.pointerType === 'touch') return;
            const { x, y, w, h } = getLocalPos(e);
            const info = computeDarkRadius(x, y, w, h);

            isInside = true;
            targetX = curX = curCircleX = x;
            targetY = curY = curCircleY = y;
            curScale = 0.72;
            targetScale = 1;
            curRot = 0;
            targetR = info.r;
            card.classList.toggle('is-full-dark', info.t >= 0.92);

            applyVisuals();
            startLoop();
        });

        card.addEventListener('pointermove', (e) => {
            if (e.pointerType === 'touch') return;
            const { x, y, w, h, rect } = getLocalPos(e);
            const rx = e.clientX - rect.left;
            const ry = e.clientY - rect.top;

            card.style.setProperty('--mx', `${(rx / rect.width) * 100}%`);
            card.style.setProperty('--my', `${(ry / rect.height) * 100}%`);

            if (!isInside) {
                isInside = true;
                curX = curCircleX = x;
                curY = curCircleY = y;
                curScale = 0.72;
            }

            const info = computeDarkRadius(x, y, w, h);
            targetX = x;
            targetY = y;
            targetR = info.r;
            targetScale = 1;
            card.classList.toggle('is-full-dark', info.t >= 0.92);
            startLoop();

            const rotateY = ((rx / rect.width) - 0.5) * 9;
            const rotateX = ((ry / rect.height) - 0.5) * -9;
            card.style.transform = `translateY(-6px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });

        card.addEventListener('pointerleave', () => {
            isInside = false;
            targetR = 0;
            targetScale = 0.76;
            card.classList.remove('is-full-dark');
            startLoop();
            card.style.transform = 'translateY(0) rotateX(0deg) rotateY(0deg)';
        });

        card.addEventListener('click', (e) => {
            const rect = card.getBoundingClientRect();
            const ripple = document.createElement('span');
            ripple.className = 'card-ripple';
            const size = Math.max(rect.width, rect.height) * 0.6;
            ripple.style.width = ripple.style.height = `${size}px`;
            ripple.style.left = `${e.clientX - rect.left - size / 2}px`;
            ripple.style.top = `${e.clientY - rect.top - size / 2}px`;
            card.appendChild(ripple);
            setTimeout(() => ripple.remove(), 650);
        });
    });

    /* 6. Filtrage combiné (Catégorie + Recherche) */
    (function () {
        const searchInput = document.getElementById('cardSearch');
        const searchClear = document.getElementById('searchClear');
        const searchCount = document.getElementById('searchCount');
        const noResults = document.getElementById('noResults');
        const noResultsText = document.getElementById('noResultsText');
        const resetBtn = document.getElementById('resetSearchBtn');
        const pills = Array.from(document.querySelectorAll('#filterPills .pill-btn'));
        const cards = Array.from(document.querySelectorAll('#modGrid .mod'));

        let activeCat = 'all';

        const normalize = (str) => (str || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();

        function applyFilters() {
            const raw = searchInput.value;
            const q = normalize(raw);
            let visible = 0;

            cards.forEach(card => {
                const matchCat = activeCat === 'all' || card.dataset.cat === activeCat;
                const text = normalize(card.dataset.name || card.querySelector('h2')?.textContent || '');
                const matchText = q === '' || text.includes(q);
                const show = matchCat && matchText;

                card.classList.toggle('is-hidden', !show);
                if (show) visible++;
            });

            searchCount.textContent = `${visible} / ${cards.length}`;
            searchClear.hidden = raw.length === 0;

            if (visible === 0) {
                noResultsText.textContent = q
                    ? `Aucun module trouvé pour « ${raw.trim()} ».`
                    : 'Aucun module dans cette catégorie.';
                noResults.hidden = false;
            } else {
                noResults.hidden = true;
            }
        }

        pills.forEach(btn => {
            btn.addEventListener('click', () => {
                pills.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeCat = btn.dataset.cat;
                applyFilters();
            });
        });

        searchInput.addEventListener('input', applyFilters);

        function resetAll() {
            searchInput.value = '';
            activeCat = 'all';
            pills.forEach(b => b.classList.toggle('active', b.dataset.cat === 'all'));
            applyFilters();
            searchInput.focus();
        }

        searchClear.addEventListener('click', () => {
            searchInput.value = '';
            applyFilters();
            searchInput.focus();
        });
        resetBtn.addEventListener('click', resetAll);

        document.addEventListener('keydown', (e) => {
            if (e.key === '/' && document.activeElement !== searchInput &&
                !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
                e.preventDefault();
                searchInput.focus();
            } else if (e.key === 'Escape' && document.activeElement === searchInput) {
                searchInput.value = '';
                applyFilters();
                searchInput.blur();
            }
        });

        applyFilters();
    })();
</script>
</body>
</html>