<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exports RACC / SAV / PRESTA - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* =========================================================
           DESIGN SYSTEM — Premium Navy & Black (Version Fluide)
           ========================================================= */
        :root {
            --bg: #eef3fb;
            --surface: #ffffff;
            --surface-glass: rgba(255, 255, 255, 0.72);

            --navy: #0a1f44;
            --navy-deep: #071630;
            --navy-soft: #14336b;
            --blue: #1e63e9;
            --blue-vivid: #2563eb;
            --blue-light: #3b82f6;
            --blue-glow: rgba(37, 99, 235, 0.35);
            --cyan: #22d3ee;

            --amber: #f59e0b;
            --amber-glow: rgba(245, 158, 11, 0.6);

            --blue-50: #eff6ff;
            --blue-100: #dbeafe;
            --blue-200: #bfdbfe;

            --ink: #0f1f3d;
            --ink-700: #334155;
            --muted: #64748b;
            --line: rgba(15, 31, 61, 0.08);
            --line-blue: rgba(30, 99, 233, 0.25);

            --radius: 24px;
            /* Transitions plus rapides et naturelles */
            --ease-spring: cubic-bezier(0.2, 0.8, 0.2, 1);
            --ease-bounce: cubic-bezier(0.34, 1.4, 0.64, 1);
            --ease-smooth: cubic-bezier(0.4, 0, 0.2, 1);

            --shadow-sm: 0 4px 16px -2px rgba(10, 31, 68, 0.06);
            --shadow-md: 0 18px 40px -12px rgba(10, 31, 68, 0.18);
            --shadow-blue: 0 30px 60px -18px rgba(30, 99, 233, 0.35);
        }

        * { box-sizing: border-box; }
        [hidden] { display: none !important; }

        html, body {
            min-height: 100vh;
            color: var(--ink);
            font-family: 'Inter', 'Segoe UI', -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
            position: relative;
            overflow-x: hidden;
            background: var(--bg);
        }

        /* =========================================================
           ARRIÈRE-PLAN ANIMÉ (Plus fluide)
           ========================================================= */
        .aurora {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
            background:
                radial-gradient(60% 45% at 50% -10%, rgba(30, 99, 233, 0.14), transparent 70%),
                linear-gradient(160deg, #eef4ff 0%, #e7effb 45%, #dfeaf9 100%);
        }

        .aurora::before,
        .aurora::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.55;
            will-change: transform;
        }

        .aurora::before {
            width: 640px;
            height: 640px;
            top: -220px;
            left: -180px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.38), transparent 65%);
            animation: floatOrbA 18s ease-in-out infinite alternate;
        }

        .aurora::after {
            width: 580px;
            height: 580px;
            bottom: -220px;
            right: -160px;
            background: radial-gradient(circle, rgba(34, 211, 238, 0.28), transparent 65%);
            animation: floatOrbB 22s ease-in-out infinite alternate;
        }

        .grid-overlay {
            position: fixed;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(30, 99, 233, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(30, 99, 233, 0.05) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(ellipse 90% 70% at 50% 25%, #000 25%, transparent 80%);
            -webkit-mask-image: radial-gradient(ellipse 90% 70% at 50% 25%, #000 25%, transparent 80%);
        }

        .grid-overlay::after {
            content: "";
            position: absolute;
            width: 520px;
            height: 520px;
            top: 30%;
            left: 55%;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.16), transparent 68%);
            filter: blur(100px);
            animation: floatOrbC 25s ease-in-out infinite alternate;
        }

        #particles {
            position: fixed;
            inset: 0;
            z-index: 2;
            pointer-events: none;
            opacity: 0.55;
        }

        @keyframes floatOrbA {
            0%   { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(90px, 70px, 0) scale(1.15); }
        }
        @keyframes floatOrbB {
            0%   { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(-80px, -60px, 0) scale(1.1); }
        }
        @keyframes floatOrbC {
            0%   { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(-120px, 80px, 0) scale(1.2); }
        }

        /* =========================================================
           KEYFRAMES (Plus rapides)
           ========================================================= */
        @keyframes slideDownFade {
            from { opacity: 0; transform: translateY(-10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes riseIn {
            from { opacity: 0; transform: translate3d(0, 20px, 0) scale(0.98); }
            to   { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
        }
        @keyframes brutReveal {
            from { opacity: 0; transform: translateY(-5px) scale(0.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes statusRipple {
            0%   { transform: scale(0.6); opacity: 0.9; }
            70%  { transform: scale(2.1); opacity: 0; }
            100% { transform: scale(2.1); opacity: 0; }
        }
        @keyframes gradientShift {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* =========================================================
           NAVBAR
           ========================================================= */
        .navbar-custom {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--surface-glass);
            backdrop-filter: saturate(180%) blur(20px);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 1px 0 rgba(15, 31, 61, 0.04);
            padding: 12px 24px !important;
            transition: background 0.3s var(--ease-smooth), box-shadow 0.3s var(--ease-smooth), padding 0.3s var(--ease-smooth);
            animation: slideDownFade 0.4s var(--ease-spring) both;
        }
        .navbar-custom.is-scrolled {
            background: rgba(255, 255, 255, 0.92);
            box-shadow: 0 8px 24px rgba(10, 31, 68, 0.06);
            padding: 8px 24px !important;
        }

        .navbar-brand {
            color: var(--navy) !important;
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 17px;
            letter-spacing: -0.3px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-right: 16px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 55%, var(--cyan) 130%);
            background-size: 200% 200%;
            animation: gradientShift 6s ease infinite;
            box-shadow: 0 6px 18px rgba(30, 99, 233, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.3);
            font-size: 17px;
            color: #fff;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s var(--ease-bounce);
        }
        .brand-icon::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, transparent 20%, rgba(255, 255, 255, 0.45) 50%, transparent 80%);
            transform: translateX(-140%);
            transition: transform 0.5s var(--ease-spring);
        }
        .navbar-brand:hover .brand-icon { transform: rotate(-5deg) scale(1.06); }
        .navbar-brand:hover .brand-icon::after { transform: translateX(140%); }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-nav {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 15px;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.85);
            color: var(--ink-700);
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(10, 31, 68, 0.03);
            transition: transform 0.25s var(--ease-spring), background 0.2s ease, border-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-nav i { color: var(--blue); font-size: 12px; transition: transform 0.3s var(--ease-bounce), color 0.2s ease; }
        .btn-nav:hover {
            background: var(--blue-50);
            border-color: var(--line-blue);
            color: var(--navy);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(30, 99, 233, 0.12);
        }
        .btn-nav:hover i { transform: scale(1.14); }

        .btn-nav.primary {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            border-color: transparent;
            color: #fff;
            box-shadow: 0 6px 18px rgba(30, 99, 233, 0.3);
        }
        .btn-nav.primary i { color: #bfdbfe; }
        .btn-nav.primary::before {
            content: "";
            position: absolute;
            top: 0; left: -100%;
            width: 60%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transform: skewX(-22deg);
            transition: left 0.45s var(--ease-spring);
        }
        .btn-nav.primary:hover {
            color: #fff;
            background: linear-gradient(135deg, var(--blue), var(--blue-vivid));
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(30, 99, 233, 0.4);
        }
        .btn-nav.primary:hover::before { left: 150%; }
        .btn-nav.primary:hover i { color: #fff; }

        .btn-logout {
            background: #fff;
            border: 1px solid rgba(220, 38, 38, 0.28);
            color: #dc2626;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            transition: transform 0.25s var(--ease-spring), background 0.2s ease, border-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-logout i { transition: transform 0.3s var(--ease-bounce); }
        .btn-logout:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(220, 38, 38, 0.25);
        }
        .btn-logout:hover i { transform: translateX(3px); }

        /* =========================================================
           LAYOUT & HEADER
           ========================================================= */
        .main-wrap {
            position: relative;
            z-index: 10;
            padding-top: 36px;
            padding-bottom: 80px;
        }

        .page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
            animation: riseIn 0.5s var(--ease-spring) both;
        }
        .page-head.justify-content-center { margin-bottom: 32px; }

        .page-title {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(26px, 3.2vw, 36px);
            font-weight: 800;
            letter-spacing: -0.8px;
            margin: 0 0 8px;
            color: var(--navy);
            background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .page-sub {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            color: var(--muted);
            font-size: 13.5px;
            margin: 0;
        }

        .update-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 13px;
            border-radius: 999px;
            background: var(--surface);
            border: 1px solid var(--blue-100);
            color: var(--navy-soft);
            font-size: 12px;
            font-weight: 600;
            box-shadow: var(--shadow-sm);
        }

        .live-dot {
            position: relative;
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #22c55e;
        }
        .live-dot::after {
            content: "";
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            border: 2px solid #22c55e;
            animation: statusRipple 2s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
        }

        /* =========================================================
           ALERTES
           ========================================================= */
        .alert-modern, .alert-ok {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            border-radius: 16px;
            font-size: 13.5px;
            font-weight: 500;
            padding: 14px 18px;
            margin-bottom: 20px;
            box-shadow: var(--shadow-sm);
            animation: riseIn 0.4s var(--ease-spring) both;
        }
        .alert-modern {
            border: 1px solid rgba(220, 38, 38, 0.25);
            background: rgba(254, 242, 242, 0.94);
            color: #b91c1c;
        }
        .alert-ok {
            border: 1px solid rgba(22, 163, 74, 0.28);
            background: rgba(240, 253, 244, 0.94);
            color: #15803d;
        }

        /* =========================================================
           CARTES STATS — Le Design Premium Sombre (Fluide)
           ========================================================= */
        .stat-card {
            --mx: 50%;
            --my: 50%;
            display: flex;
            flex-direction: column;
            height: 100%;
            position: relative;
            overflow: hidden;
            isolation: isolate;
            will-change: transform, box-shadow;
            animation: riseIn 0.5s var(--ease-spring) both;
            transition: transform 0.3s var(--ease-spring), box-shadow 0.3s var(--ease-spring), border-color 0.2s ease;
            border-radius: var(--radius);
        }

        .stat-card.big {
            gap: 16px;
            padding: 26px 24px;
            min-height: 300px;
        }

        .stat-card.dark-mode {
            background: linear-gradient(145deg, #0a1f44 0%, #040b18 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 16px 32px -8px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }
        .stat-card.dark-mode:hover {
            transform: translateY(-6px);
            border-color: rgba(59, 130, 246, 0.3);
            box-shadow: 0 24px 48px -12px rgba(0, 0, 0, 0.7), inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }

        .stat-card.dark-mode::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, #1e3a8a, #3b82f6, #22d3ee, #3b82f6, #1e3a8a);
            background-size: 300% 100%;
            animation: gradientShift 5s linear infinite;
            z-index: 2;
        }

        /* Halo curseur (Spotlight) - Plus réactif */
        .stat-card.dark-mode::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            border-radius: inherit;
            background: radial-gradient(500px circle at var(--mx) var(--my), rgba(59, 130, 246, 0.3), transparent 60%);
            opacity: 0;
            transition: opacity 0.2s ease; /* Transition rapide */
            pointer-events: none;
        }
        .stat-card.dark-mode:hover::after { opacity: 1; }

        .stat-card.dark-mode .stat-watermark {
            color: #ffffff;
            opacity: 0.03;
        }
        .stat-card.dark-mode:hover .stat-watermark {
            opacity: 0.07;
        }

        /* =========================================================
           EN-TÊTE DES CARTES
           ========================================================= */
        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 4px;
        }
        .stat-top-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .stat-type-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid var(--line);
            font-family: 'Manrope', sans-serif;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: var(--navy);
            box-shadow: 0 2px 6px rgba(10, 31, 68, 0.03);
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        
        .stat-card.dark-mode .stat-type-pill {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            box-shadow: none;
        }
        .stat-card.dark-mode:hover .stat-type-pill {
            border-color: rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.1);
        }

        .stat-type-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            position: relative;
            background: var(--blue);
            box-shadow: 0 0 8px rgba(30, 99, 233, 0.6);
        }
        .stat-type-dot::after {
            content: "";
            position: absolute;
            inset: -3px;
            border-radius: 50%;
            border: 1px solid var(--blue);
            opacity: 0.4;
            animation: statusRipple 2s ease-out infinite;
        }

        .t-racc .stat-type-dot   { background: #3b82f6; box-shadow: 0 0 10px rgba(59, 130, 246, 0.8); }
        .t-racc .stat-type-dot::after   { border-color: #3b82f6; }
        
        .t-sav .stat-type-dot    { background: var(--amber); box-shadow: 0 0 10px var(--amber-glow); }
        .t-sav .stat-type-dot::after    { border-color: var(--amber); }
        
        .t-presta .stat-type-dot { background: #10b981; box-shadow: 0 0 10px rgba(16, 185, 129, 0.8); }
        .t-presta .stat-type-dot::after { border-color: #10b981; }

        /* =========================================================
           VALEURS & LABELS
           ========================================================= */
        .stat-label {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 5px;
        }
        [data-period-label] {
            text-transform: none;
            letter-spacing: 0;
            font-weight: 600;
            color: var(--blue);
            opacity: 0.9;
        }
        
        .stat-card.dark-mode .stat-label {
            color: rgba(255, 255, 255, 0.6);
        }
        .stat-card.dark-mode [data-period-label] {
            color: #93c5fd;
        }

        .stat-value {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(30px, 3vw, 40px);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -1.2px;
            color: var(--navy);
            font-variant-numeric: tabular-nums;
            transform-origin: left center;
            transition: color 0.3s ease;
        }
        
        .stat-card.dark-mode .stat-value {
            color: #ffffff;
        }
        .stat-card.dark-mode .stat-value small {
            color: #93c5fd;
        }

        .stat-value small {
            font-size: 20px;
            font-weight: 700;
            color: var(--blue);
            margin-left: 3px;
        }

        /* =========================================================
           BOUTONS & FORMULAIRES (Fluides)
           ========================================================= */
        .btn-brut {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 999px;
            border: 1px solid var(--blue-200);
            background: var(--surface);
            color: var(--blue);
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s var(--ease-spring), background 0.2s ease, border-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-brut:hover {
            background: var(--blue-50);
            border-color: var(--blue);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(30, 99, 233, 0.12);
        }
        .btn-brut.open {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            border-color: transparent;
            color: #fff;
            box-shadow: 0 6px 16px rgba(30, 99, 233, 0.25);
        }
        
        .stat-card.dark-mode .btn-brut {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.15);
            color: #e2e8f0;
        }
        .stat-card.dark-mode .btn-brut:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.3);
            color: #ffffff;
        }
        .stat-card.dark-mode .btn-brut.open {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.3);
            color: #ffffff;
        }

        .brut-box {
            margin-top: 12px;
            padding: 12px 16px;
            border-radius: 13px;
            background: linear-gradient(135deg, var(--blue-50), #e8f1ff);
            border: 1px solid var(--blue-100);
            font-family: 'Manrope', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: var(--navy);
            font-variant-numeric: tabular-nums;
            animation: brutReveal 0.25s var(--ease-spring) both;
        }
        
        .stat-card.dark-mode .brut-box {
            background: rgba(0, 0, 0, 0.25);
            border-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--navy-soft);
            margin-bottom: 7px;
        }
        .form-select, .form-control {
            height: 46px;
            border-radius: 14px;
            border: 1.5px solid var(--line);
            background-color: var(--blue-50);
            color: var(--ink);
            font-size: 13px;
            font-weight: 500;
            padding-left: 16px;
            transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }
        .form-control[type=file] { padding: 10px 14px; }
        .form-select:hover, .form-control:hover {
            border-color: var(--line-blue);
            background-color: #fff;
        }
        .form-select:focus, .form-control:focus {
            background-color: #fff;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(30, 99, 233, 0.12);
        }

        .btn-go {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            height: 46px;
            border-radius: 14px;
            border: none;
            background: linear-gradient(135deg, var(--navy), var(--blue));
            background-size: 180% 180%;
            color: #fff;
            font-size: 13.5px;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(30, 99, 233, 0.28);
            transition: transform 0.2s var(--ease-spring), box-shadow 0.2s ease, background 0.2s ease;
        }
        .btn-go::before {
            content: "";
            position: absolute;
            top: 0; left: -100%;
            width: 60%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transform: skewX(-22deg);
            transition: left 0.45s var(--ease-spring);
        }
        .btn-go:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, var(--blue), var(--blue-vivid));
            box-shadow: 0 12px 28px rgba(30, 99, 233, 0.38);
            color: #fff;
        }
        .btn-go:hover::before { left: 150%; }
        .btn-go:active { transform: translateY(0) scale(0.98); }
        .btn-go:disabled { opacity: 0.72; transform: none; cursor: not-allowed; }

        /* =========================================================
           CARTES GÉNÉRIQUES & TABLE
           ========================================================= */
        .card-custom {
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: var(--radius);
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.96) 0%, rgba(248, 251, 255, 0.94) 100%);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            margin-bottom: 26px;
            animation: riseIn 0.55s var(--ease-spring) both;
            transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.3s var(--ease-spring);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .card-custom:hover {
            border-color: var(--blue-200);
            box-shadow: var(--shadow-blue);
            transform: translateY(-3px);
        }
        .card-custom.accent::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--navy), var(--blue), var(--cyan), var(--blue), var(--navy));
            background-size: 300% 100%;
            animation: gradientShift 5s linear infinite;
        }

        .card-body-pad { padding: 28px 30px; }
        .card-title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .card-title {
            font-family: 'Manrope', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: var(--navy);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .card-title i {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            color: #fff;
            background: linear-gradient(140deg, var(--navy), var(--blue));
            box-shadow: 0 4px 12px rgba(30, 99, 233, 0.22);
        }
        .hint {
            font-size: 12px;
            font-weight: 600;
            color: var(--blue);
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            padding: 5px 12px;
            border-radius: 999px;
        }

        .toolbar {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            padding: 18px 24px;
            border-bottom: 1px solid var(--line);
            background: linear-gradient(180deg, rgba(248, 251, 255, 0.8), rgba(255, 255, 255, 0.4));
        }
        .search { position: relative; flex: 1; min-width: 230px; }
        .search i {
            position: absolute;
            left: 16px; top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 13px;
            transition: color 0.2s ease;
        }
        .search input {
            width: 100%;
            height: 44px;
            border-radius: 999px;
            border: 1.5px solid var(--line);
            background: #fff;
            padding: 0 18px 0 42px;
            font-size: 13px;
            color: var(--ink);
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .search input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(30, 99, 233, 0.12);
        }
        .search:focus-within i { color: var(--blue); }

        .pills {
            display: inline-flex;
            gap: 4px;
            padding: 4px;
            border: 1px solid var(--blue-100);
            border-radius: 999px;
            background: #fff;
            box-shadow: inset 0 1px 2px rgba(10, 31, 68, 0.03);
        }
        .pill {
            border: none;
            background: transparent;
            padding: 7px 18px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--muted);
            cursor: pointer;
            transition: all 0.2s var(--ease-spring);
        }
        .pill:hover { color: var(--blue); background: var(--blue-50); }
        .pill.active {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            color: #fff;
            box-shadow: 0 4px 12px rgba(30, 99, 233, 0.25);
        }

        .tbl { width: 100%; border-collapse: collapse; }
        .tbl th {
            padding: 14px 20px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            color: var(--muted);
            background: var(--blue-50);
            border-bottom: 1px solid var(--line);
            text-align: left;
            white-space: nowrap;
        }
        .tbl td {
            padding: 16px 20px;
            font-size: 13.5px;
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
            transition: background 0.15s ease;
        }
        .tbl tbody tr { transition: background 0.15s ease, transform 0.15s ease; }
        .tbl tbody tr:hover td { background: rgba(30, 99, 233, 0.04); }
        .tbl tbody tr:last-child td { border-bottom: none; }

        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .num b { color: var(--navy); font-family: 'Manrope', sans-serif; font-weight: 800; }

        .file-cell { display: flex; align-items: center; gap: 13px; }
        .file-ico {
            width: 40px; height: 40px;
            flex-shrink: 0;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            color: var(--blue);
            font-size: 15px;
            transition: transform 0.25s var(--ease-bounce), background 0.2s ease, color 0.2s ease;
        }
        .tbl tbody tr:hover .file-ico {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            border-color: transparent;
            color: #fff;
            transform: scale(1.08) rotate(-4deg);
        }
        .file-name { font-weight: 700; color: var(--navy); word-break: break-all; }
        .file-sub { font-size: 11.5px; color: var(--muted); }

        .type-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.4px;
        }
        .type-racc   { background: var(--blue-50); color: var(--blue); border: 1px solid var(--blue-200); }
        .type-sav    { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .type-presta { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
        .type-other  { background: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; }

        .btn-act {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px; height: 38px;
            border-radius: 12px;
            border: 1px solid var(--blue-100);
            background: var(--surface);
            color: var(--blue);
            text-decoration: none;
            transition: transform 0.25s var(--ease-bounce), background 0.2s ease, border-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-act:hover {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            border-color: transparent;
            color: #fff;
            transform: translateY(-3px) scale(1.07);
            box-shadow: 0 8px 16px rgba(30, 99, 233, 0.25);
        }

        .empty {
            text-align: center;
            padding: 60px 20px;
            color: var(--muted);
            font-weight: 500;
        }
        .empty i {
            font-size: 38px;
            color: var(--blue-light);
            margin-bottom: 14px;
            display: block;
            opacity: 0.75;
        }

        .pager {
            padding: 16px 24px;
            border-top: 1px solid var(--line);
            background: rgba(248, 250, 255, 0.5);
        }
        .hist-more { padding: 16px 24px; text-align: center; border-top: 1px solid var(--line); }

        /* =========================================================
           CALCUL CQ / DELTA (MODE SOMBRE - FLUIDE)
           ========================================================= */
        .section-title {
            font-family: 'Manrope', sans-serif;
            font-size: 18px;
            font-weight: 800;
            color: var(--navy);
            margin: 12px 0 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .page-center .section-title { justify-content: center; }
        .section-title::after { content: ""; flex: 1; height: 1px; background: var(--line); }
        .page-center .section-title::after { display: none; }

        .calc-card { min-height: 0 !important; gap: 6px !important; }
        
        .calc-row {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            gap: 4px 10px;
            padding: 10px 0;
            border-bottom: 1px dashed rgba(255, 255, 255, 0.1);
            font-size: 13.5px;
        }
        .calc-row:last-of-type { border-bottom: none; }
        
        .calc-label {
            font-weight: 700;
            color: rgba(255, 255, 255, 0.7);
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .calc-val {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            color: #ffffff;
            font-variant-numeric: tabular-nums;
            text-align: right;
            transition: color 0.3s ease;
        }
        
        /* --- BLOC DELTA AVEC FOND BLANC ET COULEURS DYNAMIQUES --- */
        .calc-row.delta {
            margin-top: 6px;
            padding: 14px 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            background: #ffffff; /* Fond blanc */
            transition: background 0.3s ease;
        }

        .calc-row.delta .calc-label {
            color: #0a1f44; /* Label noir sur fond blanc */
        }

        .calc-row.delta .calc-val { 
            font-size: 20px; 
            color: #0a1f44; /* Couleur par défaut (bleu foncé) */
            transition: color 0.3s ease; /* Transition fluide pour le changement de couleur */
        }

        /* Couleur VERTE si positif */
        .calc-row.delta .calc-val.pos { 
            color: #10b981; 
        }

        /* Couleur ROUGE si négatif */
        .calc-row.delta .calc-val.neg { 
            color: #ef4444; 
        }
        /* --------------------------------------------------------- */
        
        .calc-input {
            width: 150px; height: 38px;
            text-align: right;
            border-radius: 11px;
            border: 1.5px solid rgba(255, 255, 255, 0.15);
            background: rgba(0, 0, 0, 0.2);
            color: #ffffff;
            font-weight: 700;
            font-size: 13.5px;
            padding: 0 12px;
            font-variant-numeric: tabular-nums;
            transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
        }
        .calc-input:focus {
            outline: none;
            border-color: var(--blue-light);
            background: rgba(0, 0, 0, 0.4);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }
        .calc-input[readonly] { background: rgba(0, 0, 0, 0.1); border-color: rgba(255, 255, 255, 0.05); }
        
        .calc-save { margin-top: 12px; height: 44px; }
        .calc-empty { color: rgba(255, 255, 255, 0.5); font-size: 13px; padding: 28px 0; text-align: center; }

        /* =========================================================
           RESPONSIVE & A11Y
           ========================================================= */
        @media (min-width: 992px) {
            .main-wrap .row.g-4.justify-content-center > .col-lg-4 {
                flex: 0 0 auto;
                width: 33.3333%;
            }
        }

        @media (max-width: 768px) {
            .navbar-custom { padding: 10px 16px !important; }
            .stat-card.big { padding: 20px 18px; min-height: 250px; border-radius: 20px; }
            .card-body-pad { padding: 20px; }
            .toolbar { padding: 14px 16px; }
            .stat-value { font-size: clamp(26px, 7vw, 34px); }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body class="d-flex flex-column">

    <div class="aurora"></div>
    <div class="grid-overlay"></div>
    <canvas id="particles"></canvas>

    <nav class="navbar navbar-custom" id="mainNavbar">
        <div class="container-fluid">
            <span class="navbar-brand">
                <div class="brand-icon"><i class="fa-solid fa-file-excel"></i></div>
                Gestion des Factures SAV
            </span>

            @php $isManager = session('role') === 'manager'; @endphp
            <div class="nav-right">
                @unless($isManager)
                    <a href="{{ route('home') }}" class="btn-nav"><i class="fa-solid fa-house"></i> Accueil</a>
                    <a href="{{ route('factures.index') }}" class="btn-nav"><i class="fa-solid fa-file-invoice-dollar"></i> Traitement</a>
                    <a href="{{ route('archive.index') }}" class="btn-nav"><i class="fa-solid fa-box-archive"></i> Archive</a>
                    <a href="{{ route('eps.check') }}" class="btn-nav"><i class="fa-solid fa-magnifying-glass-dollar"></i> Vérification EP</a>
                    <a href="{{ route('eps.export') }}" class="btn-nav"><i class="fa-solid fa-file-import"></i> Vérification (Export)</a>
                    <a href="{{ route('eps.enrich') }}" class="btn-nav"><i class="fa-solid fa-table-list"></i> Complétion Contestation</a>
                    <a href="{{ url()->current() }}" class="btn-nav primary"><i class="fa-solid fa-chart-line"></i> Exports</a>
                @else
                    <span class="btn-nav primary" style="cursor:default;">
                        <i class="fa-solid fa-chart-line"></i> Exports
                    </span>
                @endunless

                <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </nav>

    @php
        $types = ['RACC', 'SAV', 'PRESTA'];
        $lastUpdate = $latest->max(fn ($i) => $i->created_at);
        $icons = ['RACC' => ['fa-receipt', ''], 'SAV' => ['fa-screwdriver-wrench', 'red'], 'PRESTA' => ['fa-briefcase', 'green']];
        $isAdmin = (auth()->check() && auth()->user()->role === 'admin') || session('role') === 'admin';
    @endphp

    <div class="container main-wrap">

        {{-- HEADER --}}
        <div class="page-head {{ $isManager ? 'justify-content-center text-center' : '' }}">
            <div>
                <h1 class="page-title">Exports RACC / SAV / PRESTA</h1>
                <p class="page-sub {{ $isManager ? 'justify-content-center' : '' }}">
                    <span>{{ $isManager ? 'Consultation des totaux par période' : 'Totaux calculés selon les fichiers injectés par période (Année / Mois / Jour)' }}</span>
                    @if($lastUpdate)
                        <span class="update-pill">
                            <span class="live-dot"></span>
                            Dernière mise à jour : {{ $lastUpdate->format('d/m/Y à H:i') }}
                        </span>
                    @endif
                </p>
            </div>
        </div>

        {{-- ALERTES --}}
        @if(true)
            @if(session('success'))
                <div class="alert-ok"><i class="fa-solid fa-circle-check mt-1"></i><div>{{ session('success') }}</div></div>
            @endif
            @if(session('error'))
                <div class="alert-modern"><i class="fa-solid fa-triangle-exclamation mt-1"></i><div>{{ session('error') }}</div></div>
            @endif
            @if($errors->any())
                <div class="alert-modern">
                    <i class="fa-solid fa-triangle-exclamation mt-1"></i>
                    <div>
                        @foreach($errors->all() as $error) <div>{{ $error }}</div> @endforeach
                    </div>
                </div>
            @endif
        @endif

        {{-- CARTES TOTAUX --}}
        <div class="row g-4 mb-4 {{ $isManager ? 'justify-content-center' : '' }}">
            @foreach($types as $i => $type)
                @php
                    [$ico, $tone] = $icons[$type];
                    $item = $latest->get($type);
                @endphp
                <div class="col-lg-4">
                    <div class="stat-card big dark-mode t-{{ strtolower($type) }}" style="animation-delay: {{ $i * 0.06 }}s">
                        
                        <i class="fa-solid {{ $ico }} stat-watermark" aria-hidden="true"></i>
                        
                        <div class="stat-top">
                            <div class="stat-top-left">
                                <span class="stat-type-pill">
                                    <span class="stat-type-dot"></span> {{ $type }}
                                </span>
                            </div>
                        </div>

                        <div>
                            <div class="stat-label">Total <span data-period-label>· Dernier export importé</span></div>
                            <div class="stat-value">
                                {{ $item ? number_format((float) $item->total, 2, ',', ' ') : '0,00' }}<small>€</small>
                            </div>
                        </div>

                        @if($item)
                            <div>
                                <button type="button" class="btn-brut" data-brut-btn>
                                    <i class="fa-regular fa-eye"></i> Total brut
                                </button>
                                <div class="brut-box" data-brut-box hidden>
                                    {{ number_format((float) $item->total_brut, 2, ',', ' ') }} €
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- CALCUL CQ --}}
        @php $canEdit = $isAdmin || $isManager; @endphp
        <div class="{{ $isManager ? 'page-center' : '' }}">
            <h2 class="section-title"><i class="fa-solid fa-calculator" style="color:var(--blue)"></i> Contrôle qualité &amp; Delta</h2>
        </div>

        <div class="row g-4 mb-4 {{ $isManager ? 'justify-content-center' : '' }}">
            @foreach($types as $i => $type)
                @php
                    [$ico, $tone] = $icons[$type];
                    $mode   = strtolower($type);
                    $item   = $latest->get($type);
                    $cTotal = $item ? (float) $item->total : 0;
                    $cMat   = ($item && $mode === 'racc') ? (float) $item->materiel : 0;
                    $cCq    = ($item && $item->cq !== null) ? (float) $item->cq : 100;
                    $cFact  = ($item && $item->mt_facture !== null) ? (float) $item->mt_facture : null;

                    if ($mode === 'racc') {
                        $cDiff = $cTotal - $cMat;
                        $cApCq = $cDiff * ($cCq / 100) + $cMat;
                    } elseif ($mode === 'sav') {
                        $cApCq = $cTotal * ($cCq / 100);
                    } else {
                        $cApCq = $cTotal;
                    }
                    $cDelta = $cApCq - ($cFact ?? 0);
                    $nf = fn ($n) => number_format($n, 2, ',', ' ');
                @endphp

                <div class="col-lg-4">
                    <div class="stat-card big dark-mode calc-card t-{{ $mode }}" style="animation-delay: {{ 0.2 + $i * 0.06 }}s"
                         data-calc data-mode="{{ $mode }}" data-total="{{ $cTotal }}" data-materiel="{{ $cMat }}">
                        
                        <i class="fa-solid {{ $ico }} stat-watermark" aria-hidden="true"></i>
                        
                        <div class="stat-top">
                            <div class="stat-top-left">
                                <span class="stat-type-pill">
                                    <span class="stat-type-dot"></span> {{ $type }}
                                </span>
                            </div>
                        </div>

                        @if(!$item)
                            <div class="calc-empty"><i class="fa-solid fa-inbox"></i> Aucun export {{ $type }} importé.</div>
                        @else
                            <form method="POST" action="{{ route('exports.calc', $item) }}">
                                @csrf
                                <div class="calc-row">
                                    <span class="calc-label">Totale</span>
                                    <span class="calc-val">{{ $nf($cTotal) }} €</span>
                                </div>

                                @if($mode === 'racc')
                                    <div class="calc-row">
                                        <span class="calc-label">Matériel</span>
                                        <span class="calc-val">{{ $nf($cMat) }} €</span>
                                    </div>
                                    <div class="calc-row">
                                        <span class="calc-label">Totale − Matériel</span>
                                        <span class="calc-val" data-out="diff">{{ $nf($cDiff) }} €</span>
                                    </div>
                                @endif

                                @if($mode !== 'presta')
                                    <div class="calc-row">
                                        <span class="calc-label">CQ (%)</span>
                                        <span>
                                            <input type="text" inputmode="decimal" name="cq" data-in="cq" class="calc-input"
                                                   value="{{ rtrim(rtrim(number_format($cCq, 2, '.', ''), '0'), '.') }}"
                                                   @if(!$canEdit) readonly @endif> %
                                        </span>
                                    </div>
                                    <div class="calc-row">
                                        <span class="calc-label">MT après CQ</span>
                                        <span class="calc-val" data-out="apcq">{{ $nf($cApCq) }} €</span>
                                    </div>
                                @endif

                                <div class="calc-row">
                                    <span class="calc-label">MT facturé</span>
                                    <span>
                                        <input type="text" inputmode="decimal" name="mt_facture" data-in="fact" class="calc-input"
                                               value="{{ $cFact !== null ? number_format($cFact, 2, '.', '') : '' }}" placeholder="0,00"
                                               @if(!$canEdit) readonly @endif> €
                                    </span>
                                </div>

                                <div class="calc-row delta">
                                    <span class="calc-label">Delta</span>
                                    <span class="calc-val {{ $cDelta < 0 ? 'neg' : ($cDelta > 0 ? 'pos' : '') }}" data-out="delta">{{ $nf($cDelta) }} €</span>
                                </div>

                                @if($canEdit)
                                    <button type="submit" class="btn-go calc-save"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button>
                                @endif
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- IMPORT + HISTORIQUE --}}
        @if($isAdmin)
            <div class="card-custom accent" style="animation-delay: 0.15s;">
                <div class="card-body-pad">
                    <div class="card-title-row">
                        <h2 class="card-title"><i class="fa-solid fa-cloud-arrow-up"></i> Importer un nouvel export</h2>
                        <span class="hint">Formats acceptés : .xlsx, .xls, .csv, .txt</span>
                    </div>

                    <form id="import-form" method="POST" action="{{ route('exports.store') }}" enctype="multipart/form-data" class="row g-3 align-items-end">
                        @csrf
                        <div class="col-md-3">
                            <label class="form-label"><i class="fa-solid fa-tag me-1 text-primary"></i> Type d'export</label>
                            <select name="type" class="form-select" required>
                                @foreach($types as $t)
                                    <option value="{{ $t }}">{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><i class="fa-solid fa-file-import me-1 text-primary"></i> Fichier à importer</label>
                            <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv,.txt" required>
                        </div>
                        <div class="col-md-3">
                            <button class="btn-go" type="submit" id="btn-import">
                                <i class="fa-solid fa-upload"></i> Importer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card-custom accent" style="animation-delay: 0.2s;">
                <div class="toolbar">
                    <div class="search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="search-hist" placeholder="Rechercher un fichier...">
                    </div>
                    <div class="pills" id="type-pills">
                        <button type="button" class="pill active" data-type="ALL">Tous</button>
                        @foreach($types as $t)
                            <button type="button" class="pill" data-type="{{ $t }}">{{ $t }}</button>
                        @endforeach
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="tbl" id="tbl-hist">
                        <thead>
                            <tr>
                                <th>Fichier</th>
                                <th>Type</th>
                                <th>Date d'import</th>
                                <th class="num">Lignes</th>
                                <th class="num">Total</th>
                                <th class="num">Total brut</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($history as $batch)
                                @php
                                    $cls = match ($batch->type) {
                                        'RACC' => 'type-racc',
                                        'SAV' => 'type-sav',
                                        'PRESTA' => 'type-presta',
                                        default => 'type-other',
                                    };
                                @endphp
                                <tr class="hist-row" data-type="{{ $batch->type }}">
                                    <td>
                                        <div class="file-cell">
                                            <div class="file-ico"><i class="fa-solid fa-file-excel"></i></div>
                                            <div><div class="file-name">{{ $batch->original_filename }}</div></div>
                                        </div>
                                    </td>
                                    <td><span class="type-badge {{ $cls }}">{{ $batch->type }}</span></td>
                                    <td>
                                        {{ $batch->created_at->format('d/m/Y') }}
                                        <div class="file-sub">{{ $batch->created_at->format('H:i') }}</div>
                                    </td>
                                    <td class="num">{{ number_format($batch->row_count, 0, ',', ' ') }}</td>
                                    <td class="num"><b>{{ number_format((float) $batch->total, 2, ',', ' ') }} €</b></td>
                                    <td class="num">{{ number_format((float) $batch->total_brut, 2, ',', ' ') }} €</td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a class="btn-act" href="{{ route('exports.show', $batch) }}" title="Détails">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            <a class="btn-act" href="{{ route('exports.original', $batch) }}" title="Fichier original">
                                                <i class="fa-solid fa-download"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty">
                                            <i class="fa-solid fa-inbox"></i>
                                            Aucun import pour le moment.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            <tr id="no-match" style="display:none;">
                                <td colspan="7">
                                    <div class="empty">
                                        <i class="fa-solid fa-filter-circle-xmark"></i>
                                        Aucun résultat pour cette recherche.
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="hist-more" id="hist-more" hidden>
                    <button type="button" class="btn-brut" id="btn-hist-toggle">
                        <i class="fa-solid fa-angles-down"></i> <span>Afficher tout l'historique</span>
                    </button>
                </div>

                @if($history->hasPages())
                    <div class="pager" id="hist-pager" hidden>
                        {{ $history->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        @endif

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        (function () {
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const fmtMoney = function (n) {
                return new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(n || 0);
            };

            /* 1. Navbar scroll */
            const navbar = document.getElementById('mainNavbar');
            if (navbar) {
                const onScroll = () => navbar.classList.toggle('is-scrolled', window.scrollY > 10);
                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();
            }

            /* 2. Spotlight curseur sur les cartes */
            if (!prefersReduced) {
                document.querySelectorAll('.stat-card.big').forEach(function (card) {
                    card.addEventListener('mousemove', function (e) {
                        const rect = card.getBoundingClientRect();
                        card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
                        card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
                    }, { passive: true });
                });
            }

            /* 3. Filtre historique */
            const rows    = document.querySelectorAll('#tbl-hist .hist-row');
            const search  = document.getElementById('search-hist');
            const pills   = document.querySelectorAll('#type-pills .pill');
            const noMatch = document.getElementById('no-match');
            let type = 'ALL';

            const LIMIT = 3;
            let expanded = false;
            const moreBox = document.getElementById('hist-more');
            const moreBtn = document.getElementById('btn-hist-toggle');
            const pager   = document.getElementById('hist-pager');

            function applyHistoryFilter() {
                const q = search ? search.value.trim().toLowerCase() : '';
                let matched = 0;

                rows.forEach(function (r) {
                    const okType = type === 'ALL' || r.dataset.type === type;
                    const okText = r.textContent.toLowerCase().includes(q);
                    const ok = okType && okText;
                    if (ok) matched++;
                    const show = ok && (expanded || matched <= LIMIT);
                    r.style.display = show ? '' : 'none';
                });

                if (noMatch) noMatch.style.display = (rows.length && !matched) ? '' : 'none';
                if (moreBox) moreBox.hidden = matched <= LIMIT;
                if (pager) pager.hidden = !expanded;
                if (moreBtn) {
                    moreBtn.querySelector('span').textContent = expanded
                        ? 'Réduire (3 derniers)'
                        : "Afficher tout l'historique";
                    moreBtn.querySelector('i').className = expanded
                        ? 'fa-solid fa-angles-up'
                        : 'fa-solid fa-angles-down';
                }
            }

            if (moreBtn) {
                moreBtn.addEventListener('click', function () {
                    expanded = !expanded;
                    applyHistoryFilter();
                });
            }

            pills.forEach(function (p) {
                p.addEventListener('click', function () {
                    pills.forEach(function (x) { x.classList.remove('active'); });
                    p.classList.add('active');
                    type = p.dataset.type;
                    applyHistoryFilter();
                });
            });

            if (search) search.addEventListener('input', applyHistoryFilter);
            applyHistoryFilter();

            /* 6. État import */
            const form = document.getElementById('import-form');
            const btn = document.getElementById('btn-import');
            if (form && btn) {
                form.addEventListener('submit', function () {
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Import...';
                });
            }

            /* 7. Total brut */
            document.querySelectorAll('[data-brut-btn]').forEach(function (b) {
                b.addEventListener('click', function () {
                    const box = b.parentElement.querySelector('[data-brut-box]');
                    const open = box.hidden;
                    box.hidden = !open;
                    b.classList.toggle('open', open);
                    b.innerHTML = open
                        ? '<i class="fa-regular fa-eye-slash"></i> Masquer le total brut'
                        : '<i class="fa-regular fa-eye"></i> Total brut';
                });
            });

            /* 7b. Calcul CQ / Delta en direct */
            const toNum = function (v) {
                const n = parseFloat(String(v || '').replace(/\s/g, '').replace(',', '.'));
                return isNaN(n) ? 0 : n;
            };

            document.querySelectorAll('[data-calc]').forEach(function (card) {
                const mode = card.dataset.mode;
                const total = parseFloat(card.dataset.total) || 0;
                const mat = parseFloat(card.dataset.materiel) || 0;
                const cqIn = card.querySelector('[data-in="cq"]');
                const factIn = card.querySelector('[data-in="fact"]');
                if (!factIn) return;

                const refresh = function () {
                    const cq = cqIn ? toNum(cqIn.value) / 100 : 1;
                    let apcq = total;
                    if (mode === 'racc') apcq = (total - mat) * cq + mat;
                    else if (mode === 'sav') apcq = total * cq;

                    const delta = apcq - toNum(factIn.value);
                    const ap = card.querySelector('[data-out="apcq"]');
                    if (ap) ap.textContent = fmtMoney(apcq) + ' €';
                    const d = card.querySelector('[data-out="delta"]');
                    d.textContent = fmtMoney(delta) + ' €';
                    
                    d.classList.toggle('neg', delta < 0);
                    d.classList.toggle('pos', delta > 0);
                };

                if (cqIn) cqIn.addEventListener('input', refresh);
                factIn.addEventListener('input', refresh);
            });

            /* 8. Constellation de particules (Fluide) */
            const canvas = document.getElementById('particles');
            if (!canvas || prefersReduced) return;

            const ctx = canvas.getContext('2d');
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            let width, height, particles = [], animationId;
            const mouse = { x: -9999, y: -9999, active: false };
            const MAX_PARTICLES = 50;
            const LINK_DISTANCE = 140 * dpr;
            const MOUSE_LINK = 170 * dpr;

            window.addEventListener('mousemove', function (e) {
                mouse.x = e.clientX * dpr;
                mouse.y = e.clientY * dpr;
                mouse.active = true;
            }, { passive: true });
            window.addEventListener('mouseleave', function () { mouse.active = false; });

            function resize() {
                width  = canvas.width  = window.innerWidth * dpr;
                height = canvas.height = window.innerHeight * dpr;
                canvas.style.width  = window.innerWidth + 'px';
                canvas.style.height = window.innerHeight + 'px';

                const target = Math.min(MAX_PARTICLES, Math.floor((window.innerWidth * window.innerHeight) * 0.00004));
                particles = Array.from({ length: target }, () => ({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    vx: (Math.random() - 0.5) * 0.22 * dpr,
                    vy: (Math.random() - 0.5) * 0.22 * dpr,
                    r: (Math.random() * 1.4 + 0.7) * dpr
                }));
            }

            function draw() {
                ctx.clearRect(0, 0, width, height);

                for (let i = 0; i < particles.length; i++) {
                    const p1 = particles[i];

                    for (let j = i + 1; j < particles.length; j++) {
                        const p2 = particles[j];
                        const dist = Math.hypot(p1.x - p2.x, p1.y - p2.y);
                        if (dist < LINK_DISTANCE) {
                            ctx.strokeStyle = `rgba(37, 99, 235, ${(1 - dist / LINK_DISTANCE) * 0.18})`;
                            ctx.lineWidth = 1.1 * dpr;
                            ctx.beginPath();
                            ctx.moveTo(p1.x, p1.y);
                            ctx.lineTo(p2.x, p2.y);
                            ctx.stroke();
                        }
                    }

                    if (mouse.active) {
                        const mDist = Math.hypot(p1.x - mouse.x, p1.y - mouse.y);
                        if (mDist < MOUSE_LINK) {
                            ctx.strokeStyle = `rgba(34, 211, 238, ${(1 - mDist / MOUSE_LINK) * 0.3})`;
                            ctx.lineWidth = 1.2 * dpr;
                            ctx.beginPath();
                            ctx.moveTo(p1.x, p1.y);
                            ctx.lineTo(mouse.x, mouse.y);
                            ctx.stroke();
                        }
                    }

                    ctx.beginPath();
                    ctx.arc(p1.x, p1.y, p1.r, 0, Math.PI * 2);
                    ctx.fillStyle = 'rgba(37, 99, 235, 0.45)';
                    ctx.fill();

                    p1.x += p1.vx;
                    p1.y += p1.vy;
                    if (p1.x < 0 || p1.x > width)  p1.vx *= -1;
                    if (p1.y < 0 || p1.y > height) p1.vy *= -1;
                }

                animationId = requestAnimationFrame(draw);
            }

            function start() {
                cancelAnimationFrame(animationId);
                resize();
                draw();
            }

            let resizeTimer;
            window.addEventListener('resize', function () {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(start, 200);
            });

            document.addEventListener('visibilitychange', function () {
                if (document.hidden) cancelAnimationFrame(animationId);
                else draw();
            });

            start();
        })();
    </script>

</body>
</html>