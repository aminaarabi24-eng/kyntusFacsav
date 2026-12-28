<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - {{ config('app.name') }}</title>
    @include('partials.favicon')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script>
        /* Appliqué avant l'affichage : zéro flash blanc (synchronisé avec home.blade.php) */
        (function () {
            try {
                if (localStorage.getItem('sav_theme') === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            } catch (e) {}
        })();
    </script>

    <style>
        /* =========================================================
           PALETTE IDENTIQUE À HOME.BLADE.PHP (Ice Mint + Deep Petrol)
        ========================================================= */
        :root {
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

            --input-bg: #f4fafa;
            --card-bg: rgba(255, 255, 255, 0.90);
            --line: rgba(6, 44, 48, 0.09);
            --line-strong: rgba(13, 148, 136, 0.34);
            --shadow-sm: 0 8px 24px -12px rgba(6, 44, 48, 0.14);
            --shadow-lg: 0 32px 80px -24px rgba(6, 44, 48, 0.24), 0 8px 24px -10px rgba(6, 44, 48, 0.10);
            --glass: rgba(255, 255, 255, 0.84);
        }

        /* =========================================================
           MODE SOMBRE : OBSIDIAN PETROL
        ========================================================= */
        html[data-theme="dark"] {
            color-scheme: dark;
            --white: #0a191c;
            --bg-base: #040c0e;
            --teal-50: rgba(20, 184, 166, 0.14);
            --teal-100: rgba(45, 212, 191, 0.24);

            --ink-900: #ecfeff;
            --ink-700: #cbd5e1;
            --ink-500: #8da9ad;
            --ink-400: #5e7a7e;

            --input-bg: #061316;
            --card-bg: rgba(10, 25, 28, 0.92);
            --line: rgba(148, 188, 192, 0.14);
            --line-strong: rgba(45, 212, 191, 0.44);
            --shadow-sm: 0 12px 28px -12px rgba(0, 0, 0, 0.65);
            --shadow-lg: 0 36px 90px -20px rgba(0, 0, 0, 0.78), 0 0 0 1px rgba(45, 212, 191, 0.08);
            --glass: rgba(5, 16, 18, 0.84);
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: var(--bg-base);
            color: var(--ink-900);
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            overflow-y: auto;
            transition: background-color 0.35s ease, color 0.35s ease;
        }

        /* =========================================================
           BACKGROUND ANIMÉ (DOT MATRIX + ORBS + PARTICULES)
        ========================================================= */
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
            background-image: radial-gradient(rgba(13, 148, 136, 0.18) 1.2px, transparent 1.2px);
            background-size: 26px 26px;
            mask-image: radial-gradient(ellipse 85% 78% at 50% 45%, #000 32%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 85% 78% at 50% 45%, #000 32%, transparent 100%);
        }

        html[data-theme="dark"] .bg-dots {
            background-image: radial-gradient(rgba(45, 212, 191, 0.15) 1.2px, transparent 1.2px);
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(95px);
            opacity: 0.36;
            animation: floatOrb 18s ease-in-out infinite alternate;
            will-change: transform;
        }

        .orb-1 {
            width: 540px;
            height: 540px;
            top: -180px;
            right: -130px;
            background: radial-gradient(circle, #99f6e4, #cffafe);
        }

        .orb-2 {
            width: 480px;
            height: 480px;
            bottom: -180px;
            left: -130px;
            background: radial-gradient(circle, #a7f3d0, #d1fae5);
            animation-duration: 23s;
            animation-delay: -6s;
        }

        .orb-3 {
            width: 300px;
            height: 300px;
            top: 42%;
            left: 44%;
            background: radial-gradient(circle, #5eead4, transparent 70%);
            opacity: 0.16;
            animation-duration: 15s;
            animation-delay: -3s;
        }

        html[data-theme="dark"] .orb-1 {
            background: radial-gradient(circle, rgba(14, 116, 144, 0.48), transparent);
            opacity: 0.45;
        }

        html[data-theme="dark"] .orb-2 {
            background: radial-gradient(circle, rgba(13, 148, 136, 0.36), transparent);
            opacity: 0.38;
        }

        html[data-theme="dark"] .orb-3 {
            background: radial-gradient(circle, rgba(45, 212, 191, 0.25), transparent 70%);
            opacity: 0.22;
        }

        @keyframes floatOrb {
            0%   { transform: translate(0, 0) scale(1); }
            50%  { transform: translate(-42px, 32px) scale(1.08); }
            100% { transform: translate(36px, -36px) scale(0.94); }
        }

        .particle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.22;
            animation: riseParticle linear infinite;
        }

        html[data-theme="dark"] .particle {
            background: #2dd4bf !important;
            opacity: 0.2;
        }

        @keyframes riseParticle {
            0%   { transform: translateY(105vh) scale(0.6); opacity: 0; }
            15%  { opacity: 0.30; }
            85%  { opacity: 0.30; }
            100% { transform: translateY(-10vh) scale(1.1); opacity: 0; }
        }

        /* =========================================================
           BOUTON MODE SOMBRE / CLAIR (FLOTTANT)
        ========================================================= */
        .theme-fab {
            position: fixed;
            top: 20px;
            right: 22px;
            z-index: 40;
            width: 42px;
            height: 42px;
            border-radius: 13px;
            border: 1px solid var(--line);
            background: var(--glass);
            backdrop-filter: saturate(180%) blur(16px);
            -webkit-backdrop-filter: saturate(180%) blur(16px);
            color: var(--teal-600);
            display: grid;
            place-items: center;
            font-size: 15px;
            cursor: pointer;
            box-shadow: var(--shadow-sm);
            transition: all 0.28s cubic-bezier(.34, 1.56, .64, 1);
        }

        html[data-theme="dark"] .theme-fab {
            color: #fbbf24;
        }

        .theme-fab:hover {
            transform: translateY(-2px) rotate(-12deg) scale(1.04);
            border-color: var(--line-strong);
            color: var(--forest-900);
        }

        html[data-theme="dark"] .theme-fab:hover {
            color: #fde68a;
        }

        .theme-fab:focus-visible {
            outline: 2px solid var(--teal-500);
            outline-offset: 2px;
        }

        /* =========================================================
           PAGE WRAPPER & SPLIT LOGIN SHELL
        ========================================================= */
        .page-wrap {
            position: relative;
            z-index: 2;
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 22px;
        }

        .login-shell {
            position: relative;
            width: 100%;
            max-width: 1040px;
            display: grid;
            grid-template-columns: 1.08fr 0.92fr;
            border-radius: 30px;
            overflow: hidden;
            background: var(--card-bg);
            backdrop-filter: saturate(170%) blur(20px);
            -webkit-backdrop-filter: saturate(170%) blur(20px);
            border: 1px solid var(--line);
            box-shadow: var(--shadow-lg);
            transition: background-color 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
        }

        /* Barre animée en haut (identique à .mod::before) */
        .login-shell::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            z-index: 12;
            background: linear-gradient(90deg, var(--forest-900), var(--teal-700), var(--teal-500), #34d399, var(--teal-400), var(--forest-900));
            background-size: 240% 100%;
            animation: barFlow 5s linear infinite;
        }

        @keyframes barFlow {
            0%   { background-position: 0% 50%; }
            100% { background-position: 240% 50%; }
        }

        /* =========================================================
           PANNEAU GAUCHE — SHOWCASE DEEP PETROL
        ========================================================= */
        .showcase-panel {
            position: relative;
            padding: 36px 38px 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 24px;
            overflow: hidden;
            color: #ffffff;
            background:
                radial-gradient(480px circle at 12% 12%, rgba(45, 212, 191, 0.22), transparent 55%),
                radial-gradient(420px circle at 92% 88%, rgba(16, 185, 129, 0.18), transparent 58%),
                linear-gradient(145deg, #041d21 0%, #062c30 48%, #0b4147 100%);
            border-right: 1px solid rgba(94, 234, 212, 0.14);
        }

        html[data-theme="dark"] .showcase-panel {
            background:
                radial-gradient(460px circle at 15% 15%, rgba(20, 184, 166, 0.20), transparent 58%),
                radial-gradient(380px circle at 90% 88%, rgba(14, 116, 144, 0.22), transparent 58%),
                linear-gradient(145deg, #031013 0%, #061c20 52%, #0a2d33 100%);
            border-right-color: rgba(45, 212, 191, 0.18);
        }

        /* Grille discrète sur le panneau gauche */
        .showcase-grid {
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(94, 234, 212, 0.055) 1px, transparent 1px),
                linear-gradient(90deg, rgba(94, 234, 212, 0.055) 1px, transparent 1px);
            background-size: 38px 38px;
            mask-image: radial-gradient(ellipse 90% 85% at 50% 45%, #000 28%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 90% 85% at 50% 45%, #000 28%, transparent 100%);
        }

        /* Lumière qui traverse doucement (identique à .hero::before) */
        .showcase-panel::after {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 52%;
            height: 100%;
            pointer-events: none;
            background: linear-gradient(105deg, transparent, rgba(94, 234, 212, 0.09), transparent);
            animation: heroSweep 9s ease-in-out infinite;
        }

        @keyframes heroSweep {
            0%   { left: -80%; }
            45%  { left: 145%; }
            100% { left: 145%; }
        }

        /* Anneaux lumineux décoratifs */
        .deco-ring {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(94, 234, 212, 0.12);
            pointer-events: none;
        }

        .deco-ring-1 {
            width: 340px;
            height: 340px;
            bottom: -140px;
            right: -110px;
            animation: spinSlow 36s linear infinite;
        }

        .deco-ring-2 {
            width: 220px;
            height: 220px;
            top: -80px;
            left: -70px;
            border-style: dashed;
            border-color: rgba(45, 212, 191, 0.16);
            animation: spinSlow 28s linear infinite reverse;
        }

        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }

        .showcase-inner {
            position: relative;
            z-index: 2;
        }

        .showcase-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .live-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(94, 234, 212, 0.28);
            color: #ecfeff;
            font-family: 'JetBrains Mono', monospace;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.85px;
            text-transform: uppercase;
            backdrop-filter: blur(8px);
        }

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

        .sec-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            color: #5eead4;
        }

        .brand-row {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 22px;
        }

        .brand-badge {
            position: relative;
            width: 48px;
            height: 48px;
            border-radius: 15px;
            display: grid;
            place-items: center;
            font-size: 20px;
            color: #041d21;
            background: linear-gradient(135deg, #5eead4 0%, #14b8a6 60%, #0d9488 100%);
            box-shadow: 0 12px 28px -8px rgba(45, 212, 191, 0.55);
            transition: transform 0.35s cubic-bezier(.34, 1.56, .64, 1);
        }

        .brand-badge::after {
            content: "";
            position: absolute;
            inset: -5px;
            border-radius: 19px;
            border: 1.5px solid rgba(94, 234, 212, 0.45);
            animation: badgePulse 2.8s ease-out infinite;
        }

        @keyframes badgePulse {
            0%   { transform: scale(0.92); opacity: 0.65; }
            100% { transform: scale(1.25); opacity: 0; }
        }

        .brand-row:hover .brand-badge {
            transform: rotate(-8deg) scale(1.06);
        }

        .brand-name {
            font-family: 'Outfit', sans-serif;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.35px;
            line-height: 1.1;
            color: #ffffff;
        }

        .brand-sub {
            display: block;
            font-family: 'JetBrains Mono', monospace;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #5eead4;
            margin-top: 3px;
        }

        .showcase-title {
            margin: 0 0 12px;
            font-family: 'Outfit', sans-serif;
            font-size: clamp(26px, 2.8vw, 34px);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.55px;
            color: #ffffff;
        }

        .showcase-title span {
            background: linear-gradient(90deg, #99f6e4, #2dd4bf, #34d399, #99f6e4);
            background-size: 250% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradText 6s linear infinite;
        }

        @keyframes gradText {
            to { background-position: 250% center; }
        }

        .showcase-desc {
            margin: 0 0 26px;
            font-size: 13.5px;
            line-height: 1.62;
            color: #b9d7d9;
            max-width: 410px;
        }

        /* Mini-cartes flottantes (rappel des modules de home.blade.php) */
        .feature-stack {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 6px;
        }

        .feat-card {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(94, 234, 212, 0.14);
            backdrop-filter: blur(10px);
            transition: transform 0.3s cubic-bezier(.34, 1.56, .64, 1), background-color 0.25s ease, border-color 0.25s ease;
            animation: floatFeat 6.5s ease-in-out infinite;
        }

        .feat-card.f2 { animation-delay: -2.2s; }
        .feat-card.f3 { animation-delay: -4.4s; }

        .feat-card:hover {
            background: rgba(255, 255, 255, 0.11);
            border-color: rgba(94, 234, 212, 0.35);
            transform: translateX(6px);
        }

        @keyframes floatFeat {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-4px); }
        }

        .feat-ico {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            font-size: 14px;
            color: #ffffff;
            background: linear-gradient(135deg, #0d9488, #2dd4bf);
            box-shadow: 0 8px 16px -6px rgba(20, 184, 166, 0.55);
        }

        .feat-ico.indigo {
            background: linear-gradient(135deg, #5b21b6, #a78bfa);
            box-shadow: 0 8px 16px -6px rgba(139, 92, 246, 0.55);
        }

        .feat-ico.amber {
            background: linear-gradient(135deg, #b45309, #fbbf24);
            box-shadow: 0 8px 16px -6px rgba(245, 158, 11, 0.55);
        }

        .feat-txt strong {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #ecfeff;
            line-height: 1.25;
        }

        .feat-txt small {
            display: block;
            font-size: 11.5px;
            color: #9ec0c3;
            margin-top: 1px;
        }

        .feat-num {
            margin-left: auto;
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            font-weight: 700;
            color: #5eead4;
            padding: 3px 8px;
            border-radius: 999px;
            background: rgba(94, 234, 212, 0.12);
            border: 1px solid rgba(94, 234, 212, 0.22);
        }

        /* Horloge en direct (identique au style de home.blade.php) */
        .hero-clock {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 13px 18px;
            border-radius: 17px;
            background: rgba(4, 18, 21, 0.58);
            border: 1px solid rgba(94, 234, 212, 0.22);
            box-shadow: 0 16px 32px -14px rgba(0, 0, 0, 0.45);
        }

        .clock-label {
            font-family: 'JetBrains Mono', monospace;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            color: #5eead4;
            margin-bottom: 2px;
        }

        .clock-date {
            font-size: 11.5px;
            color: #cbd5e1;
            text-transform: capitalize;
        }

        .clock-time {
            font-family: 'JetBrains Mono', monospace;
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        /* =========================================================
           PANNEAU DROIT — FORMULAIRE DE CONNEXION
        ========================================================= */
        .form-panel {
            --mx: 50%;
            --my: 50%;
            position: relative;
            padding: 46px 42px 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--white);
            overflow: hidden;
            transition: background-color 0.35s ease;
        }

        /* Halo radial discret qui suit la souris */
        .form-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.35s ease;
            background: radial-gradient(360px circle at var(--mx) var(--my), rgba(20, 184, 166, 0.085), transparent 65%);
        }

        html[data-theme="dark"] .form-panel::before {
            background: radial-gradient(360px circle at var(--mx) var(--my), rgba(45, 212, 191, 0.12), transparent 65%);
        }

        .form-panel:hover::before {
            opacity: 1;
        }

        .form-inner {
            position: relative;
            z-index: 2;
        }

        /* Logo compact visible uniquement sur mobile / tablette */
        .mobile-brand {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 11px;
            margin-bottom: 22px;
        }

        .mobile-brand-ico {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 18px;
            color: #ffffff;
            background: linear-gradient(135deg, var(--forest-900), var(--teal-600));
            box-shadow: 0 10px 22px -8px rgba(13, 148, 136, 0.48);
        }

        .mobile-brand-txt {
            text-align: left;
            line-height: 1.15;
        }

        .mobile-brand-txt strong {
            display: block;
            font-family: 'Outfit', sans-serif;
            font-size: 19px;
            font-weight: 800;
            color: var(--ink-900);
        }

        .mobile-brand-txt small {
            font-family: 'JetBrains Mono', monospace;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            color: var(--teal-600);
        }

        html[data-theme="dark"] .mobile-brand-txt small {
            color: var(--teal-400);
        }

        .form-kicker {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 4px 11px;
            border-radius: 999px;
            margin-bottom: 12px;
            background: var(--teal-50);
            border: 1px solid var(--teal-100);
            color: var(--teal-700);
            font-family: 'JetBrains Mono', monospace;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.85px;
            text-transform: uppercase;
        }

        html[data-theme="dark"] .form-kicker {
            color: #5eead4;
        }

        .form-title {
            margin: 0 0 8px;
            font-family: 'Outfit', sans-serif;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.45px;
            color: var(--ink-900);
            line-height: 1.15;
        }

        .form-title span {
            background: linear-gradient(90deg, var(--forest-900), var(--teal-700), var(--teal-500), var(--forest-900));
            background-size: 250% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradText 6s linear infinite;
        }

        html[data-theme="dark"] .form-title span {
            background: linear-gradient(90deg, #cffafe, #2dd4bf, #34d399, #cffafe);
            background-size: 250% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .form-subtitle {
            margin: 0 0 28px;
            font-size: 13.5px;
            line-height: 1.55;
            color: var(--ink-500);
        }

        /* =========================================================
           ALERTE D'ERREUR (ANIMÉE)
        ========================================================= */
        .alert-box {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 12px 14px;
            margin-bottom: 20px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.45;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            animation: shakeX 0.45s cubic-bezier(.36, .07, .19, .97) both;
        }

        html[data-theme="dark"] .alert-box {
            background: rgba(239, 68, 68, 0.13);
            border-color: rgba(248, 113, 113, 0.36);
            color: #fca5a5;
        }

        .alert-box i.alert-ico {
            font-size: 15px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .alert-msg {
            flex: 1;
            min-width: 0;
        }

        .alert-close {
            width: 24px;
            height: 24px;
            border: 0;
            border-radius: 7px;
            background: transparent;
            color: inherit;
            opacity: 0.7;
            cursor: pointer;
            display: grid;
            place-items: center;
            font-size: 12px;
            transition: opacity 0.2s ease, background-color 0.2s ease;
        }

        .alert-close:hover {
            opacity: 1;
            background: rgba(220, 38, 38, 0.12);
        }

        @keyframes shakeX {
            10%, 90% { transform: translateX(-2px); }
            20%, 80% { transform: translateX(4px); }
            30%, 50%, 70% { transform: translateX(-6px); }
            40%, 60% { transform: translateX(6px); }
        }

        /* =========================================================
           CHAMPS & INPUTS
        ========================================================= */
        .field {
            margin-bottom: 19px;
        }

        .field-last {
            margin-bottom: 24px;
        }

        .field-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 8px;
        }

        .field-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--ink-700);
            letter-spacing: 0.1px;
            transition: color 0.2s ease;
        }

        .field:focus-within .field-label {
            color: var(--teal-600);
        }

        html[data-theme="dark"] .field:focus-within .field-label {
            color: var(--teal-400);
        }

        .caps-pill {
            display: none;
            align-items: center;
            gap: 5px;
            padding: 2px 8px;
            border-radius: 999px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 9.5px;
            font-weight: 700;
            color: #b45309;
            background: #fef3c7;
            border: 1px solid #fde68a;
        }

        html[data-theme="dark"] .caps-pill {
            color: #fcd34d;
            background: rgba(245, 158, 11, 0.16);
            border-color: rgba(251, 191, 36, 0.35);
        }

        .caps-pill.is-on {
            display: inline-flex;
        }

        .input-wrap {
            position: relative;
        }

        .input-ico {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 14.5px;
            color: var(--ink-400);
            pointer-events: none;
            z-index: 3;
            transition: color 0.25s ease, transform 0.25s cubic-bezier(.34, 1.56, .64, 1);
        }

        .field-input {
            width: 100%;
            height: 52px;
            padding: 0 46px 0 45px;
            border-radius: 14px;
            border: 1.5px solid var(--line);
            background: var(--input-bg);
            color: var(--ink-900);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 500;
            outline: none;
            transition: border-color 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease;
        }

        .field-input::placeholder {
            color: var(--ink-400);
            opacity: 1;
            font-weight: 400;
        }

        .field-input:hover {
            border-color: var(--line-strong);
        }

        .field-input:focus {
            border-color: var(--teal-500);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.16);
        }

        /* Évite le fond bleu/jaune forcé par l'autofill Chrome/Edge */
        .field-input:-webkit-autofill,
        .field-input:-webkit-autofill:hover,
        .field-input:-webkit-autofill:focus {
            -webkit-text-fill-color: var(--ink-900);
            -webkit-box-shadow: 0 0 0 1000px var(--input-bg) inset;
            transition: background-color 5000s ease-in-out 0s;
        }

        .input-wrap:focus-within .input-ico {
            color: var(--teal-600);
            transform: translateY(-50%) scale(1.1);
        }

        html[data-theme="dark"] .input-wrap:focus-within .input-ico {
            color: var(--teal-400);
        }

        /* Ligne d'accent animée sous l'input au focus */
        .focus-line {
            position: absolute;
            left: 16px;
            right: 16px;
            bottom: 0;
            height: 2px;
            border-radius: 2px;
            background: linear-gradient(90deg, var(--teal-700), var(--teal-500), #34d399);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.3s cubic-bezier(.22, 1, .36, 1);
            pointer-events: none;
        }

        .input-wrap:focus-within .focus-line {
            transform: scaleX(1);
        }

        /* Toggle Mot de passe */
        .pw-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: var(--ink-400);
            display: grid;
            place-items: center;
            font-size: 14px;
            cursor: pointer;
            z-index: 4;
            transition: color 0.2s ease, background-color 0.2s ease, transform 0.2s ease;
        }

        .pw-toggle:hover {
            color: var(--teal-600);
            background: var(--teal-50);
        }

        html[data-theme="dark"] .pw-toggle:hover {
            color: var(--teal-400);
        }

        .pw-toggle:focus-visible {
            outline: 2px solid var(--teal-500);
            outline-offset: 1px;
        }

        /* =========================================================
           BOUTON PRINCIPAL (AVEC SHINE + RIPPLE + SPINNER)
        ========================================================= */
        .login-btn {
            position: relative;
            overflow: hidden;
            width: 100%;
            height: 53px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--forest-900) 0%, var(--forest-800) 45%, var(--teal-600) 100%);
            background-size: 160% 160%;
            background-position: 0% 50%;
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            font-size: 14.5px;
            font-weight: 700;
            letter-spacing: 0.2px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            box-shadow: 0 14px 28px -10px rgba(13, 148, 136, 0.55);
            transition: transform 0.28s cubic-bezier(.34, 1.56, .64, 1), box-shadow 0.3s ease, background-position 0.45s ease;
        }

        html[data-theme="dark"] .login-btn {
            background: linear-gradient(135deg, #0e7490 0%, #0d9488 55%, #14b8a6 100%);
            box-shadow: 0 14px 30px -10px rgba(20, 184, 166, 0.48);
        }

        /* Reflet lumineux automatique (identique à .open::before de home) */
        .login-btn::before {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 55%;
            height: 100%;
            pointer-events: none;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            animation: btnAutoShine 5s ease-in-out infinite;
        }

        @keyframes btnAutoShine {
            0%, 68% { left: -120%; }
            100%    { left: 145%; }
        }

        .login-btn:hover {
            transform: translateY(-2px);
            background-position: 100% 50%;
            box-shadow: 0 18px 34px -10px rgba(13, 148, 136, 0.65);
        }

        .login-btn:hover .btn-arrow {
            transform: translateX(4px);
        }

        .login-btn:active {
            transform: translateY(0) scale(0.985);
        }

        .login-btn:focus-visible {
            outline: 3px solid var(--teal-400);
            outline-offset: 3px;
        }

        .btn-arrow {
            font-size: 13px;
            transition: transform 0.25s cubic-bezier(.34, 1.56, .64, 1);
        }

        .btn-state-load {
            display: none;
            align-items: center;
            gap: 9px;
        }

        .btn-state-idle {
            display: inline-flex;
            align-items: center;
            gap: 9px;
        }

        .login-btn.is-loading {
            pointer-events: none;
            opacity: 0.92;
        }

        .login-btn.is-loading .btn-state-idle { display: none; }
        .login-btn.is-loading .btn-state-load { display: inline-flex; }

        .btn-spinner {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 2.2px solid rgba(255, 255, 255, 0.35);
            border-top-color: #ffffff;
            animation: spinFast 0.7s linear infinite;
        }

        @keyframes spinFast {
            to { transform: rotate(360deg); }
        }

        /* Ripple au clic (identique à home.blade.php) */
        .btn-ripple {
            position: absolute;
            border-radius: 50%;
            transform: scale(0);
            background: rgba(255, 255, 255, 0.36);
            animation: btnRipple 0.6s ease-out forwards;
            pointer-events: none;
        }

        @keyframes btnRipple {
            to { transform: scale(3.8); opacity: 0; }
        }

        /* =========================================================
           FOOTER
        ========================================================= */
        .form-footer {
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 10.5px;
            color: var(--ink-400);
            letter-spacing: 0.35px;
        }

        .sec-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--ink-500);
            font-weight: 700;
        }

        .sec-tag i {
            color: var(--teal-600);
        }

        html[data-theme="dark"] .sec-tag i {
            color: var(--teal-400);
        }

        /* =========================================================
           ANIMATIONS D'ENTRÉE ÉCHELONNÉES
        ========================================================= */
        .rise {
            opacity: 0;
            transform: translateY(18px) scale(0.985);
            animation: riseIn 0.6s cubic-bezier(.22, 1, .36, 1) forwards;
            animation-delay: var(--d, 0ms);
        }

        @keyframes riseIn {
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */
        @media (max-width: 940px) {
            .login-shell {
                max-width: 470px;
                grid-template-columns: 1fr;
                border-radius: 26px;
            }

            .showcase-panel {
                display: none;
            }

            .form-panel {
                padding: 38px 30px 26px;
            }

            .mobile-brand {
                display: flex;
            }

            .form-kicker,
            .form-title,
            .form-subtitle {
                text-align: center;
            }

            .form-kicker-wrap {
                text-align: center;
            }

            .form-footer {
                justify-content: center;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .page-wrap {
                padding: 18px 14px;
            }

            .form-panel {
                padding: 32px 22px 22px;
            }

            .form-title {
                font-size: 24px;
            }

            .theme-fab {
                top: 14px;
                right: 14px;
                width: 38px;
                height: 38px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
            .rise {
                opacity: 1;
                transform: none;
            }
        }
    </style>
</head>

<body>

@php
    $loginError = session('error') ?: ((isset($errors) && $errors->any()) ? $errors->first() : null);
@endphp

<!-- BACKGROUND ANIMÉ -->
<div class="bg-scene" aria-hidden="true" id="bgScene">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="bg-dots"></div>
</div>

<!-- BOUTON MODE SOMBRE / CLAIR -->
<button type="button"
        class="theme-fab"
        id="themeToggle"
        aria-label="Changer de thème"
        title="Mode sombre / clair">
    <i class="fa-solid fa-moon" id="themeIcon"></i>
</button>

<!-- CONTENEUR PRINCIPAL -->
<main class="page-wrap">
    <div class="login-shell rise" style="--d: 40ms">

        <!-- =================================================
             PANNEAU GAUCHE : PRÉSENTATION & HORLOGE LIVE
        ================================================== -->
        <section class="showcase-panel" aria-label="Présentation de la plateforme">
            <div class="showcase-grid" aria-hidden="true"></div>
            <div class="deco-ring deco-ring-1" aria-hidden="true"></div>
            <div class="deco-ring deco-ring-2" aria-hidden="true"></div>

            <div class="showcase-inner">
                <div class="showcase-top rise" style="--d: 120ms">
                    <div class="live-badge">
                        <span class="pulse-dot"></span>
                        Système en ligne
                    </div>
                    <div class="sec-pill">
                        <i class="fa-solid fa-shield-halved"></i>
                        Accès sécurisé
                    </div>
                </div>

                <div class="brand-row rise" style="--d: 180ms">
                    <span class="brand-badge" aria-hidden="true">
                        <i class="fa-solid fa-layer-group"></i>
                    </span>
                    <div>
                        <div class="brand-name">{{ config('app.name') }}</div>
                        <span class="brand-sub">Plateforme centralisée</span>
                    </div>
                </div>

                <div class="rise" style="--d: 240ms">
                    <h1 class="showcase-title">
                        Pilotez votre espace<br>
                        <span>SAV &amp; Facturation</span>
                    </h1>
                    <p class="showcase-desc">
                        Espace centralisé de gestion SAV, facturation, contrôles EP, garanties, B2B et prestations.
                    </p>
                </div>

                <div class="feature-stack">
                    <div class="rise" style="--d: 310ms">
                        <div class="feat-card f1">
                            <span class="feat-ico"><i class="fa-solid fa-file-invoice-dollar"></i></span>
                            <div class="feat-txt">
                                <strong>Factures SAV &amp; Archives</strong>
                                <small>Importation, traitement et génération rapide</small>
                            </div>
                            <span class="feat-num">SAV</span>
                        </div>
                    </div>

                    <div class="rise" style="--d: 380ms">
                        <div class="feat-card f2">
                            <span class="feat-ico indigo"><i class="fa-solid fa-magnifying-glass-chart"></i></span>
                            <div class="feat-txt">
                                <strong>Contrôle EP &amp; Garanties</strong>
                                <small>Vérification, exports et contestations</small>
                            </div>
                            <span class="feat-num">EP</span>
                        </div>
                    </div>

                    <div class="rise" style="--d: 450ms">
                        <div class="feat-card f3">
                            <span class="feat-ico amber"><i class="fa-solid fa-building"></i></span>
                            <div class="feat-txt">
                                <strong>Espace B2B &amp; PRESTA</strong>
                                <small>Suivi des métrages, prestations et écarts</small>
                            </div>
                            <span class="feat-num">B2B</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-clock rise" style="--d: 520ms">
                <div>
                    <div class="clock-label">Heure locale</div>
                    <div class="clock-date" id="liveDate">Chargement...</div>
                </div>
                <div class="clock-time" id="liveTime">--:--:--</div>
            </div>
        </section>

        <!-- =================================================
             PANNEAU DROIT : FORMULAIRE DE CONNEXION
        ================================================== -->
        <section class="form-panel" id="formPanel">
            <div class="form-inner">

                <!-- Identité compacte (mobile uniquement) -->
                <div class="mobile-brand rise" style="--d: 100ms">
                    <span class="mobile-brand-ico" aria-hidden="true">
                        <i class="fa-solid fa-layer-group"></i>
                    </span>
                    <div class="mobile-brand-txt">
                        <strong>{{ config('app.name') }}</strong>
                        <small>Plateforme centralisée</small>
                    </div>
                </div>

                <div class="form-kicker-wrap rise" style="--d: 150ms">
                    <span class="form-kicker">
                        <i class="fa-solid fa-fingerprint"></i>
                        Authentification
                    </span>
                </div>

                <h2 class="form-title rise" style="--d: 210ms">
                    <span id="greetingText">Bonjour</span>, bienvenue
                </h2>
                <p class="form-subtitle rise" style="--d: 260ms">
                    Connectez-vous pour accéder à votre espace sécurisé.
                </p>

                <!-- ALERTE D'ERREUR -->
                @if($loginError)
                    <div class="alert-box" role="alert" id="errorAlert">
                        <i class="fa-solid fa-circle-exclamation alert-ico" aria-hidden="true"></i>
                        <div class="alert-msg">{{ $loginError }}</div>
                        <button type="button" class="alert-close" id="closeAlertBtn" aria-label="Fermer l'alerte">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif

                <!-- FORMULAIRE -->
                <form action="{{ route('login.submit') }}" method="POST" id="loginForm" autocomplete="on">
                    @csrf

                    <!-- Nom d'utilisateur -->
                    <div class="field rise" style="--d: 320ms">
                        <div class="field-head">
                            <label for="username" class="field-label">Nom d'utilisateur</label>
                        </div>
                        <div class="input-wrap">
                            <input
                                type="text"
                                name="username"
                                id="username"
                                class="field-input"
                                value="{{ old('username') }}"
                                placeholder="Entrez votre nom d'utilisateur"
                                autocomplete="username"
                                required
                                @if(!old('username')) autofocus @endif
                            >
                            <i class="fa-regular fa-user input-ico" aria-hidden="true"></i>
                            <span class="focus-line" aria-hidden="true"></span>
                        </div>
                    </div>

                    <!-- Mot de passe -->
                    <div class="field field-last rise" style="--d: 380ms">
                        <div class="field-head">
                            <label for="password" class="field-label">Mot de passe / Code</label>
                            <span class="caps-pill" id="capsWarning">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                Verr. Maj
                            </span>
                        </div>
                        <div class="input-wrap">
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="field-input"
                                placeholder="••••••••"
                                autocomplete="current-password"
                                required
                                @if(old('username')) autofocus @endif
                            >
                            <i class="fa-solid fa-lock input-ico" aria-hidden="true"></i>
                            <button
                                type="button"
                                class="pw-toggle"
                                id="pwToggle"
                                aria-label="Afficher le mot de passe"
                                title="Afficher / masquer le mot de passe"
                            >
                                <i class="fa-regular fa-eye" id="toggleIcon"></i>
                            </button>
                            <span class="focus-line" aria-hidden="true"></span>
                        </div>
                    </div>

                    <!-- Bouton Connexion -->
                    <div class="rise" style="--d: 440ms">
                        <button type="submit" class="login-btn" id="loginBtn">
                            <span class="btn-state-idle">
                                <span>Se connecter</span>
                                <i class="fa-solid fa-arrow-right btn-arrow" aria-hidden="true"></i>
                            </span>
                            <span class="btn-state-load">
                                <span class="btn-spinner" aria-hidden="true"></span>
                                <span>Connexion en cours...</span>
                            </span>
                        </button>
                    </div>
                </form>

                <!-- Footer -->
                <div class="form-footer rise" style="--d: 500ms">
                    <span class="sec-tag">
                        <i class="fa-solid fa-lock"></i>
                        Session chiffrée
                    </span>
                    <span>© {{ date('Y') }} {{ config('app.name') }}</span>
                </div>
            </div>
        </section>

    </div>
</main>

<script>
    /* 1. Particules flottantes (identiques à home.blade.php) */
    (function () {
        const bgScene = document.getElementById('bgScene');
        if (!bgScene) return;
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
    })();

    /* 2. Horloge & Salutation dynamique */
    function updateClock() {
        const now = new Date();
        const h = now.getHours();
        const greetEl = document.getElementById('greetingText');
        const timeEl = document.getElementById('liveTime');
        const dateEl = document.getElementById('liveDate');
        if (greetEl) greetEl.textContent = (h >= 18 || h < 5) ? 'Bonsoir' : 'Bonjour';
        if (timeEl) {
            timeEl.textContent = now.toLocaleTimeString('fr-FR', {
                hour: '2-digit', minute: '2-digit', second: '2-digit'
            });
        }
        if (dateEl) {
            dateEl.textContent = now.toLocaleDateString('fr-FR', {
                weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
            });
        }
    }
    updateClock();
    setInterval(updateClock, 1000);

    /* 3. Mode sombre / clair synchronisé avec home.blade.php (clé: sav_theme) */
    (function () {
        const toggle = document.getElementById('themeToggle');
        const icon = document.getElementById('themeIcon');
        const root = document.documentElement;

        function isDark() {
            return root.getAttribute('data-theme') === 'dark';
        }
        function syncIcon() {
            if (icon) icon.className = isDark() ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
        }
        syncIcon();

        if (toggle) {
            toggle.addEventListener('click', () => {
                if (isDark()) {
                    root.removeAttribute('data-theme');
                    try { localStorage.setItem('sav_theme', 'light'); } catch (e) {}
                } else {
                    root.setAttribute('data-theme', 'dark');
                    try { localStorage.setItem('sav_theme', 'dark'); } catch (e) {}
                }
                syncIcon();
            });
        }

        window.addEventListener('storage', (e) => {
            if (e.key !== 'sav_theme') return;
            if (e.newValue === 'dark') root.setAttribute('data-theme', 'dark');
            else root.removeAttribute('data-theme');
            syncIcon();
        });
    })();

    /* 4. Spotlight radial discret suivant la souris sur le formulaire */
    (function () {
        const panel = document.getElementById('formPanel');
        if (!panel) return;
        panel.addEventListener('pointermove', (e) => {
            if (e.pointerType === 'touch') return;
            const rect = panel.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            panel.style.setProperty('--mx', `${x.toFixed(1)}%`);
            panel.style.setProperty('--my', `${y.toFixed(1)}%`);
        });
    })();

    /* 5. Afficher / Masquer mot de passe + Détection Verr. Maj */
    (function () {
        const pwInput = document.getElementById('password');
        const pwToggle = document.getElementById('pwToggle');
        const toggleIcon = document.getElementById('toggleIcon');
        const capsWarning = document.getElementById('capsWarning');

        if (pwToggle && pwInput && toggleIcon) {
            pwToggle.addEventListener('click', () => {
                const show = pwInput.type === 'password';
                pwInput.type = show ? 'text' : 'password';
                toggleIcon.className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
                pwToggle.setAttribute('aria-label', show ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
            });
        }

        function checkCaps(e) {
            if (!capsWarning || typeof e.getModifierState !== 'function') return;
            capsWarning.classList.toggle('is-on', e.getModifierState('CapsLock'));
        }
        if (pwInput) {
            pwInput.addEventListener('keydown', checkCaps);
            pwInput.addEventListener('keyup', checkCaps);
            pwInput.addEventListener('blur', () => {
                if (capsWarning) capsWarning.classList.remove('is-on');
            });
        }
    })();

    /* 6. Fermeture de l'alerte d'erreur */
    (function () {
        const closeBtn = document.getElementById('closeAlertBtn');
        const alertBox = document.getElementById('errorAlert');
        if (closeBtn && alertBox) {
            closeBtn.addEventListener('click', () => {
                alertBox.style.transition = 'opacity 0.2s ease, transform 0.2s ease';
                alertBox.style.opacity = '0';
                alertBox.style.transform = 'translateY(-6px)';
                setTimeout(() => alertBox.remove(), 220);
            });
        }
    })();

    /* 7. Ripple + État de chargement sécurisé sur le bouton Se connecter */
    (function () {
        const form = document.getElementById('loginForm');
        const btn = document.getElementById('loginBtn');
        let submitted = false;

        if (btn) {
            btn.addEventListener('click', (e) => {
                const rect = btn.getBoundingClientRect();
                const ripple = document.createElement('span');
                ripple.className = 'btn-ripple';
                const size = Math.max(rect.width, rect.height) * 0.55;
                ripple.style.width = ripple.style.height = `${size}px`;
                ripple.style.left = `${e.clientX - rect.left - size / 2}px`;
                ripple.style.top = `${e.clientY - rect.top - size / 2}px`;
                btn.appendChild(ripple);
                setTimeout(() => ripple.remove(), 600);
            });
        }

        if (form && btn) {
            form.addEventListener('submit', (e) => {
                if (submitted) {
                    e.preventDefault();
                    return;
                }
                if (!form.checkValidity()) return;
                submitted = true;
                btn.classList.add('is-loading');
                btn.setAttribute('aria-busy', 'true');
            });
        }
    })();
</script>
</body>
</html>