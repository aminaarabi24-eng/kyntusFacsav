<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Accueil - {{ config('app.name') }}</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        /* 70% White / Ice Surfaces */
        --bg: #f8faff;
        --surface: #ffffff;
        --surface-glass: rgba(255, 255, 255, 0.82);

        /* 30% Royal & Deep Blue */
        --navy: #0a1f44;
        --navy-soft: #13316c;
        --blue: #1e63e9;
        --blue-vivid: #2563eb;
        --blue-light: #3b82f6;
        --blue-50: #eff6ff;
        --blue-100: #dbeafe;
        --blue-200: #bfdbfe;

        /* Neutrals & Borders */
        --ink: #0f1f3d;
        --muted: #64748b;
        --line: rgba(15, 31, 61, 0.075);
        --line-blue: rgba(30, 99, 233, 0.28);

        /* Motion & Geometry */
        --radius: 20px;
        --ease-spring: cubic-bezier(0.22, 1, 0.36, 1);
        --ease-bounce: cubic-bezier(0.34, 1.56, 0.64, 1);

        /* Elevations */
        --shadow-xs: 0 1px 2px rgba(10, 31, 68, 0.04);
        --shadow-sm: 0 4px 16px -2px rgba(10, 31, 68, 0.06), 0 1px 3px rgba(10, 31, 68, 0.04);
        --shadow-md: 0 14px 32px -6px rgba(10, 31, 68, 0.10);
        --shadow-blue: 0 22px 48px -12px rgba(30, 99, 233, 0.24), 0 4px 14px -2px rgba(10, 31, 68, 0.06);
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
    }

    /* ===================== BACKGROUND LAYERS ===================== */
    .bg-aurora {
        position: fixed;
        inset: 0;
        z-index: -3;
        pointer-events: none;
        overflow: hidden;
        background:
            radial-gradient(60% 50% at 50% -10%, rgba(30, 99, 233, 0.11), transparent 70%),
            #f8faff;
    }

    .bg-aurora::before,
    .bg-aurora::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.45;
        will-change: transform;
    }

    .bg-aurora::before {
        width: 520px;
        height: 520px;
        top: -160px;
        left: -120px;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.22), transparent 70%);
        animation: floatOrbA 18s ease-in-out infinite alternate;
    }

    .bg-aurora::after {
        width: 480px;
        height: 480px;
        top: 8%;
        right: -140px;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.18), transparent 70%);
        animation: floatOrbB 22s ease-in-out infinite alternate;
    }

    @keyframes floatOrbA {
        0%   { transform: translate3d(0, 0, 0) scale(1); }
        100% { transform: translate3d(70px, 50px, 0) scale(1.12); }
    }

    @keyframes floatOrbB {
        0%   { transform: translate3d(0, 0, 0) scale(1); }
        100% { transform: translate3d(-60px, 70px, 0) scale(1.08); }
    }

    .bg-grid {
        position: fixed;
        inset: 0;
        z-index: -2;
        pointer-events: none;
        background-image:
            linear-gradient(rgba(30, 99, 233, 0.045) 1px, transparent 1px),
            linear-gradient(90deg, rgba(30, 99, 233, 0.045) 1px, transparent 1px);
        background-size: 44px 44px;
        mask-image: radial-gradient(ellipse 85% 65% at 50% 25%, #000 30%, transparent 82%);
        -webkit-mask-image: radial-gradient(ellipse 85% 65% at 50% 25%, #000 30%, transparent 82%);
    }

    #particles {
        position: fixed;
        inset: 0;
        z-index: -1;
        pointer-events: none;
        opacity: 0.55;
    }

    /* ===================== NAVBAR ===================== */
    .navbar {
        background: var(--surface-glass);
        backdrop-filter: saturate(180%) blur(18px);
        -webkit-backdrop-filter: saturate(180%) blur(18px);
        border-bottom: 1px solid var(--line);
        padding: 14px 0;
        position: sticky;
        top: 0;
        z-index: 50;
        transition: background 0.3s var(--ease-spring), box-shadow 0.3s var(--ease-spring), padding 0.3s var(--ease-spring);
        animation: slideDownFade 0.6s var(--ease-spring) both;
    }

    .navbar.is-scrolled {
        background: rgba(255, 255, 255, 0.94);
        box-shadow: 0 8px 30px rgba(10, 31, 68, 0.06);
        padding: 10px 0;
    }

    .navbar-inner {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .brand {
        display: inline-flex;
        align-items: center;
        gap: 13px;
        color: var(--navy);
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        font-size: 17.5px;
        letter-spacing: -0.3px;
        text-decoration: none;
        line-height: 1.1;
        transition: transform 0.25s var(--ease-spring);
    }

    .brand:hover {
        color: var(--navy);
        transform: translateY(-1px);
    }

    .brand-badge {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        color: #fff;
        font-size: 16px;
        background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
        box-shadow: 0 8px 18px rgba(30, 99, 233, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.25);
        position: relative;
        overflow: hidden;
        transition: transform 0.35s var(--ease-bounce), box-shadow 0.35s var(--ease-spring);
    }

    .brand-badge::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, transparent 20%, rgba(255, 255, 255, 0.4) 50%, transparent 80%);
        transform: translateX(-140%);
        transition: transform 0.65s var(--ease-spring);
    }

    .brand:hover .brand-badge {
        transform: rotate(-4deg) scale(1.06);
        box-shadow: 0 12px 24px rgba(30, 99, 233, 0.38);
    }

    .brand:hover .brand-badge::after {
        transform: translateX(140%);
    }

    .brand-sub {
        display: block;
        font-family: 'Inter', sans-serif;
        font-weight: 600;
        font-size: 10px;
        color: var(--blue);
        letter-spacing: 1.2px;
        text-transform: uppercase;
        margin-top: 3px;
        opacity: 0.85;
    }

    .nav-right {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-left: auto;
    }

    .btn-admin {
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 9px 20px;
        border-radius: 12px;
        border: 1px solid rgba(10, 31, 68, 0.9);
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        background: linear-gradient(135deg, var(--navy), var(--navy-soft));
        box-shadow: 0 6px 16px rgba(10, 31, 68, 0.16);
        transition: transform 0.25s var(--ease-spring), box-shadow 0.25s var(--ease-spring), background 0.25s ease, border-color 0.25s ease;
    }

    .btn-admin::before {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 60%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.22), transparent);
        transform: skewX(-22deg);
        transition: left 0.55s var(--ease-spring);
    }

    .btn-admin i {
        color: var(--blue-200);
        transition: transform 0.3s var(--ease-bounce), color 0.25s ease;
    }

    .btn-admin:hover {
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--blue-vivid));
        border-color: var(--blue);
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(30, 99, 233, 0.32);
    }

    .btn-admin:hover::before { left: 150%; }
    .btn-admin:hover i {
        color: #fff;
        transform: scale(1.15) rotate(-6deg);
    }
    .btn-admin:active { transform: translateY(0) scale(0.98); }

    /* ===================== HERO ===================== */
    .hero {
        text-align: center;
        padding: 60px 24px 34px;
        max-width: 780px;
        margin: 0 auto;
        position: relative;
    }

    .status {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 7px 16px 7px 12px;
        background: var(--surface);
        border: 1px solid var(--blue-100);
        border-radius: 999px;
        color: var(--navy-soft);
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 0.5px;
        box-shadow: var(--shadow-sm);
        animation: fadeUpSpring 0.65s var(--ease-spring) 0.08s both;
        transition: transform 0.25s var(--ease-spring), border-color 0.25s ease;
    }

    .status:hover {
        transform: translateY(-1px);
        border-color: var(--line-blue);
    }

    .status-dot {
        position: relative;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #22c55e;
    }

    .status-dot::after {
        content: "";
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        border: 2px solid #22c55e;
        animation: statusRipple 2.2s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
    }

    @keyframes statusRipple {
        0%   { transform: scale(0.6); opacity: 0.9; }
        70%  { transform: scale(2.1); opacity: 0; }
        100% { transform: scale(2.1); opacity: 0; }
    }

    .hero h1 {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        font-size: clamp(28px, 4vw, 42px);
        line-height: 1.15;
        letter-spacing: -0.9px;
        margin: 22px 0 14px;
        color: var(--navy);
        animation: fadeUpSpring 0.7s var(--ease-spring) 0.16s both;
    }

    .hero h1 .accent {
        position: relative;
        display: inline-block;
        background: linear-gradient(110deg, var(--blue) 0%, var(--blue-light) 45%, var(--navy) 100%);
        background-size: 200% auto;
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        animation: textShimmer 6s linear infinite;
    }

    .hero h1 .accent::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: -4px;
        height: 3px;
        border-radius: 99px;
        background: linear-gradient(90deg, var(--blue), rgba(30, 99, 233, 0.15));
        transform: scaleX(0);
        transform-origin: left;
        animation: revealLine 0.8s var(--ease-spring) 0.45s forwards;
    }

    @keyframes textShimmer {
        0%   { background-position: 0% center; }
        100% { background-position: 200% center; }
    }

    @keyframes revealLine {
        to { transform: scaleX(1); }
    }

    /* ===================== MODULES GRID ===================== */
    .modules {
        max-width: 1200px;
        width: 100%;
        margin: 14px auto 100px;
        padding: 0 24px;
    }

    .module-col {
        animation: cardEntrance 0.7s var(--ease-spring) both;
        animation-delay: calc(0.18s + var(--i, 0) * 0.065s);
    }

    @keyframes cardEntrance {
        from {
            opacity: 0;
            transform: translate3d(0, 26px, 0) scale(0.97);
        }
        to {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }
    }

    .module-card {
        /* ---- Couleur par défaut (bleu) : Factures SAV, Archives, Vérification EP,
              Analyse Export, Complétion Contestation, Exports ---- */
        --tone: #1e63e9;
        --tone-dark: #0a1f44;
        --tone-light: #3b82f6;
        --tone-50: #eff6ff;
        --tone-100: #dbeafe;
        --tone-200: #bfdbfe;
        --tone-rgb: 30, 99, 233;

        --mx: 50%;
        --my: 50%;
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 222px;
        padding: 26px;
        text-decoration: none;
        color: var(--ink);
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        will-change: transform, box-shadow;
        transition:
            transform 0.38s var(--ease-spring),
            box-shadow 0.38s var(--ease-spring),
            border-color 0.3s ease;
    }

    /* ---- Espace B2B : bleu marine (même famille que le bleu royal) ---- */
    .module-card.tone-navy {
        --tone: #13316c;
        --tone-dark: #0a1f44;
        --tone-light: #1e63e9;
        --tone-50: #eef2fa;
        --tone-100: #dbe4f5;
        --tone-200: #b9c8e8;
        --tone-rgb: 19, 49, 108;
    }

    /* ---- Facture PRESTA : cyan (famille bleue, plus clair) ---- */
    .module-card.tone-cyan {
        --tone: #0891b2;
        --tone-dark: #155e75;
        --tone-light: #22d3ee;
        --tone-50: #ecfeff;
        --tone-100: #cffafe;
        --tone-200: #a5f3fc;
        --tone-rgb: 8, 145, 178;
    }

    .module-card::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        border-radius: inherit;
        background: radial-gradient(
            340px circle at var(--mx) var(--my),
            rgba(var(--tone-rgb), 0.095),
            transparent 65%
        );
        opacity: 0;
        transition: opacity 0.35s ease;
        pointer-events: none;
    }

    .module-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3.5px;
        background: linear-gradient(90deg, var(--tone-dark), var(--tone), var(--tone-light));
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.45s var(--ease-spring);
        z-index: 2;
    }

    .module-card:hover {
        transform: translateY(-7px);
        border-color: rgba(var(--tone-rgb), 0.28);
        box-shadow: 0 22px 48px -12px rgba(var(--tone-rgb), 0.24), 0 4px 14px -2px rgba(10, 31, 68, 0.06);
        color: var(--ink);
    }

    .module-card:hover::before { transform: scaleX(1); }
    .module-card:hover::after  { opacity: 1; }
    .module-card:active {
        transform: translateY(-2px) scale(0.99);
        transition-duration: 0.12s;
    }

    .module-card:focus-visible {
        outline: none;
        border-color: var(--tone);
        box-shadow: 0 0 0 4px rgba(var(--tone-rgb), 0.22), 0 22px 48px -12px rgba(var(--tone-rgb), 0.24);
    }

    .module-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .module-index {
        font-family: 'Manrope', sans-serif;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.8px;
        color: rgba(15, 31, 61, 0.22);
        background: var(--bg);
        border: 1px solid var(--line);
        padding: 4px 9px;
        border-radius: 999px;
        transition: color 0.3s ease, background 0.3s ease, border-color 0.3s ease, transform 0.3s var(--ease-spring);
    }

    .module-card:hover .module-index {
        color: var(--tone);
        background: var(--tone-50);
        border-color: var(--tone-200);
        transform: translateX(-2px);
    }

    .module-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: grid;
        place-items: center;
        font-size: 20px;
        color: var(--tone);
        background: var(--tone-50);
        border: 1px solid var(--tone-100);
        position: relative;
        transition:
            transform 0.4s var(--ease-bounce),
            background 0.3s ease,
            color 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.35s ease;
    }

    .module-icon i {
        transition: transform 0.4s var(--ease-bounce);
    }

    .module-card:hover .module-icon {
        color: #fff;
        background: linear-gradient(135deg, var(--tone-dark) 0%, var(--tone) 100%);
        border-color: transparent;
        transform: translateY(-2px) scale(1.06) rotate(-3deg);
        box-shadow: 0 10px 22px rgba(var(--tone-rgb), 0.34);
    }

    .module-card:hover .module-icon i {
        transform: scale(1.1) rotate(3deg);
    }

    .module-watermark {
        position: absolute;
        right: -14px;
        bottom: -16px;
        font-size: 92px;
        color: var(--tone);
        opacity: 0.03;
        pointer-events: none;
        transform: rotate(-12deg) scale(0.92);
        transition: opacity 0.45s ease, transform 0.55s var(--ease-spring);
        z-index: -1;
    }

    .module-card:hover .module-watermark {
        opacity: 0.075;
        transform: rotate(-4deg) scale(1.04) translate(-6px, -6px);
    }

    .module-card h5 {
        font-family: 'Manrope', sans-serif;
        font-size: 17px;
        font-weight: 800;
        letter-spacing: -0.3px;
        margin: 0 0 8px;
        color: var(--navy);
        transition: color 0.25s ease;
    }

    .module-card:hover h5 {
        color: var(--tone);
    }

    .module-card p {
        color: var(--muted);
        font-size: 13.5px;
        line-height: 1.6;
        margin: 0;
        flex: 1;
    }

    .module-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 22px;
        padding-top: 15px;
        border-top: 1px solid var(--line);
        font-size: 13px;
        font-weight: 600;
        color: var(--navy-soft);
        transition: color 0.25s ease, border-color 0.25s ease;
    }

    .module-card:hover .module-link {
        color: var(--tone);
        border-top-color: var(--tone-100);
    }

    .module-arrow {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: var(--tone-50);
        color: var(--tone);
        font-size: 11px;
        transition: background 0.3s ease, color 0.3s ease, transform 0.35s var(--ease-bounce);
    }

    .module-card:hover .module-arrow {
        background: var(--tone);
        color: #fff;
        transform: translateX(4px);
    }

    /* ===================== CARTES : COULEUR COMPLÈTE ===================== */
    .module-card {
        background: linear-gradient(135deg, var(--tone-dark) 0%, var(--tone) 100%);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 14px 30px -10px rgba(var(--tone-rgb), 0.45);
    }

    .module-card:hover {
        color: #fff;
        border-color: transparent;
        box-shadow: 0 22px 48px -12px rgba(var(--tone-rgb), 0.55);
    }

    .module-card:focus-visible {
        border-color: transparent;
        box-shadow: 0 0 0 4px rgba(var(--tone-rgb), 0.35), 0 22px 48px -12px rgba(var(--tone-rgb), 0.55);
    }

    .module-card::after {
        background: radial-gradient(340px circle at var(--mx) var(--my), rgba(255, 255, 255, 0.18), transparent 65%);
    }

    .module-card::before {
        background: linear-gradient(90deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.25));
    }

    .module-card h5,
    .module-card:hover h5 { color: #fff; }

    .module-card p { color: rgba(255, 255, 255, 0.84); }

    .module-index {
        color: rgba(255, 255, 255, 0.78);
        background: rgba(255, 255, 255, 0.14);
        border-color: rgba(255, 255, 255, 0.25);
    }

    .module-card:hover .module-index {
        color: #fff;
        background: rgba(255, 255, 255, 0.24);
        border-color: rgba(255, 255, 255, 0.4);
    }

    .module-icon {
        color: #fff;
        background: rgba(255, 255, 255, 0.16);
        border-color: rgba(255, 255, 255, 0.28);
    }

    .module-card:hover .module-icon {
        color: #fff;
        background: rgba(255, 255, 255, 0.26);
        border-color: rgba(255, 255, 255, 0.4);
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.18);
    }

    .module-watermark { color: #fff; opacity: 0.08; }
    .module-card:hover .module-watermark { opacity: 0.15; }

    .module-link,
    .module-card:hover .module-link {
        color: #fff;
        border-top-color: rgba(255, 255, 255, 0.28);
    }

    .module-arrow {
        background: rgba(255, 255, 255, 0.18);
        color: #fff;
    }

    .module-card:hover .module-arrow {
        background: #fff;
        color: var(--tone);
    }

    /* ===================== CARTE BLANCHE (Exports RACC / SAV / PRESTA) ===================== */
    .module-card.is-plain {
        background: var(--surface);
        border-color: var(--line);
        color: var(--ink);
        box-shadow: var(--shadow-sm);
    }

    .module-card.is-plain:hover {
        color: var(--ink);
        border-color: rgba(var(--tone-rgb), 0.28);
        box-shadow: 0 22px 48px -12px rgba(var(--tone-rgb), 0.24), 0 4px 14px -2px rgba(10, 31, 68, 0.06);
    }

    .module-card.is-plain:focus-visible {
        border-color: var(--tone);
        box-shadow: 0 0 0 4px rgba(var(--tone-rgb), 0.22), 0 22px 48px -12px rgba(var(--tone-rgb), 0.24);
    }

    .module-card.is-plain::after {
        background: radial-gradient(340px circle at var(--mx) var(--my), rgba(var(--tone-rgb), 0.095), transparent 65%);
    }

    .module-card.is-plain::before {
        background: linear-gradient(90deg, var(--tone-dark), var(--tone), var(--tone-light));
    }

    .module-card.is-plain h5 { color: var(--navy); }
    .module-card.is-plain:hover h5 { color: var(--tone); }
    .module-card.is-plain p { color: var(--muted); }

    .module-card.is-plain .module-index {
        color: rgba(15, 31, 61, 0.22);
        background: var(--bg);
        border-color: var(--line);
    }

    .module-card.is-plain:hover .module-index {
        color: var(--tone);
        background: var(--tone-50);
        border-color: var(--tone-200);
    }

    .module-card.is-plain .module-icon {
        color: var(--tone);
        background: var(--tone-50);
        border-color: var(--tone-100);
    }

    .module-card.is-plain:hover .module-icon {
        color: #fff;
        background: linear-gradient(135deg, var(--tone-dark) 0%, var(--tone) 100%);
        border-color: transparent;
        box-shadow: 0 10px 22px rgba(var(--tone-rgb), 0.34);
    }

    .module-card.is-plain .module-watermark { color: var(--tone); opacity: 0.03; }
    .module-card.is-plain:hover .module-watermark { opacity: 0.075; }

    .module-card.is-plain .module-link {
        color: var(--navy-soft);
        border-top-color: var(--line);
    }

    .module-card.is-plain:hover .module-link {
        color: var(--tone);
        border-top-color: var(--tone-100);
    }

    .module-card.is-plain .module-arrow {
        background: var(--tone-50);
        color: var(--tone);
    }

    .module-card.is-plain:hover .module-arrow {
        background: var(--tone);
        color: #fff;
    }

    /* ===================== LOGOUT FAB ===================== */
    .logout-fab {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 100;
        animation: fadeUpSpring 0.7s var(--ease-spring) 0.55s both;
    }

    .logout {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: var(--navy);
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid var(--line-blue);
        border-radius: 999px;
        padding: 11px 20px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        box-shadow: var(--shadow-md);
        transition:
            transform 0.3s var(--ease-spring),
            background 0.25s ease,
            color 0.25s ease,
            border-color 0.25s ease,
            box-shadow 0.3s ease;
    }

    .logout i {
        color: var(--blue);
        transition: transform 0.3s var(--ease-bounce), color 0.25s ease;
    }

    .logout:hover {
        background: linear-gradient(135deg, var(--navy), var(--blue));
        border-color: transparent;
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 14px 30px rgba(30, 99, 233, 0.32);
    }

    .logout:hover i {
        color: #fff;
        transform: translateX(3px);
    }

    .logout:active {
        transform: translateY(-1px) scale(0.97);
    }

    /* ===================== FOOTER ===================== */
    .footer {
        margin-top: auto;
        padding: 20px 24px;
        text-align: center;
        font-size: 12px;
        font-weight: 500;
        color: var(--muted);
        border-top: 1px solid var(--line);
        background: rgba(255, 255, 255, 0.78);
        backdrop-filter: blur(10px);
    }

    /* ===================== KEYFRAMES ===================== */
    @keyframes slideDownFade {
        from { opacity: 0; transform: translateY(-14px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeUpSpring {
        from { opacity: 0; transform: translate3d(0, 18px, 0); }
        to   { opacity: 1; transform: translate3d(0, 0, 0); }
    }

    /* ===================== RESPONSIVE & A11Y ===================== */
    @media (max-width: 576px) {
        .hero { padding: 42px 16px 24px; }
        .modules { padding: 0 16px; margin-bottom: 96px; }
        .module-card { min-height: 190px; padding: 20px; }
        .navbar-inner { padding: 0 16px; }
        .brand-sub { display: none; }
        .logout-fab { right: 16px; bottom: 16px; }
        .logout { padding: 10px 16px; font-size: 12.5px; }
        .btn-admin { padding: 8px 14px; font-size: 12.5px; }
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
    $role = (auth()->check() ? (auth()->user()->role ?? null) : null) ?? session('role');
    $isAdmin = $role === 'admin';
    $canViewExports = in_array($role, ['admin', 'manager'], true);
@endphp

<!-- ====== FOND ====== -->
<div class="bg-aurora"></div>
<div class="bg-grid"></div>
<canvas id="particles"></canvas>

<!-- ====== NAVBAR ====== -->
<nav class="navbar" id="mainNavbar">
    <div class="navbar-inner">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-badge"><i class="fa-solid fa-layer-group"></i></span>
            <span>
                Gestion SAV
                <span class="brand-sub">Plateforme centralisée</span>
            </span>
        </a>

        @if($isAdmin)
        <div class="nav-right">
            <a href="{{ route('admin.users') }}" class="btn-admin">
                <i class="fa-solid fa-user-shield"></i> Administration
            </a>
            <a href="{{ route('admin.facture.settings') }}" class="btn-admin">
                <i class="fa-solid fa-sliders"></i> Paramétrage factures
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
<main class="modules">
    <div class="row g-4">

        <div class="col-md-6 col-lg-4 module-col" style="--i: 0;">
            <a href="{{ route('factures.index') }}" class="module-card">
                <i class="fa-solid fa-file-invoice-dollar module-watermark" aria-hidden="true"></i>
                <div class="module-head">
                    <div class="module-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                    <span class="module-index">01</span>
                </div>
                <h5>Factures SAV</h5>
                <p>Importation, traitement et génération des factures.</p>
                <span class="module-link">
                    Accéder
                    <span class="module-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </span>
            </a>
        </div>

        <div class="col-md-6 col-lg-4 module-col" style="--i: 1;">
            <a href="{{ route('garanties.index') }}" class="module-card tone-cyan">
                <i class="fa-solid fa-shield-halved module-watermark" aria-hidden="true"></i>
                <div class="module-head">
                    <div class="module-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <span class="module-index">02</span>
                </div>
                <h5>Gestion des Garanties</h5>
                <p>Comparaison des fichiers et génération de 7 feuilles Excel par catégorie.</p>
                <span class="module-link">
                    Accéder
                    <span class="module-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </span>
            </a>
        </div>

        <div class="col-md-6 col-lg-4 module-col" style="--i: 2;">
            <a href="{{ route('archive.index') }}" class="module-card">
                <i class="fa-solid fa-box-archive module-watermark" aria-hidden="true"></i>
                <div class="module-head">
                    <div class="module-icon"><i class="fa-solid fa-box-archive"></i></div>
                    <span class="module-index">03</span>
                </div>
                <h5>Archives</h5>
                <p>Consultation et téléchargement des factures archivées.</p>
                <span class="module-link">
                    Accéder
                    <span class="module-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </span>
            </a>
        </div>

        <div class="col-md-6 col-lg-4 module-col" style="--i: 3;">
            <a href="{{ route('eps.check') }}" class="module-card">
                <i class="fa-solid fa-magnifying-glass-chart module-watermark" aria-hidden="true"></i>
                <div class="module-head">
                    <div class="module-icon"><i class="fa-solid fa-magnifying-glass-chart"></i></div>
                    <span class="module-index">04</span>
                </div>
                <h5>Vérification EP</h5>
                <p>Contrôle et comparaison des données EP.</p>
                <span class="module-link">
                    Accéder
                    <span class="module-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </span>
            </a>
        </div>

        <div class="col-md-6 col-lg-4 module-col" style="--i: 4;">
            <a href="{{ route('eps.export') }}" class="module-card">
                <i class="fa-solid fa-file-export module-watermark" aria-hidden="true"></i>
                <div class="module-head">
                    <div class="module-icon"><i class="fa-solid fa-file-export"></i></div>
                    <span class="module-index">05</span>
                </div>
                <h5>Analyse Export</h5>
                <p>Vérification des EP à partir des fichiers exportés.</p>
                <span class="module-link">
                    Accéder
                    <span class="module-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </span>
            </a>
        </div>

        <div class="col-md-6 col-lg-4 module-col" style="--i: 5;">
            <a href="{{ route('eps.enrich') }}" class="module-card">
                <i class="fa-solid fa-table-list module-watermark" aria-hidden="true"></i>
                <div class="module-head">
                    <div class="module-icon"><i class="fa-solid fa-table-list"></i></div>
                    <span class="module-index">06</span>
                </div>
                <h5>Complétion Contestation</h5>
                <p>Enrichissement et complétion des fichiers de contestation.</p>
                <span class="module-link">
                    Accéder
                    <span class="module-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </span>
            </a>
        </div>

        <div class="col-md-6 col-lg-4 module-col" style="--i: 6;">
            <a href="{{ route('b2b.index') }}" class="module-card tone-navy">
                <i class="fa-solid fa-building module-watermark" aria-hidden="true"></i>
                <div class="module-head">
                    <div class="module-icon"><i class="fa-solid fa-building"></i></div>
                    <span class="module-index">07</span>
                </div>
                <h5>Espace B2B</h5>
                <p>Gestion des imports, métrages et factures B2B.</p>
                <span class="module-link">
                    Accéder
                    <span class="module-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </span>
            </a>
        </div>

        @if($canViewExports)
        <div class="col-md-6 col-lg-4 module-col" style="--i: 7;">
            <a href="{{ route('exports.choix') }}" class="module-card is-plain">
                <i class="fa-solid fa-file-excel module-watermark" aria-hidden="true"></i>
                <div class="module-head">
                    <div class="module-icon"><i class="fa-solid fa-file-excel"></i></div>
                    <span class="module-index">08</span>
                </div>
                <h5>Exports RACC / SAV / PRESTA</h5>
                <p>Import Excel/CSV, calcul des totaux et archives détaillées.</p>
                <span class="module-link">
                    Accéder
                    <span class="module-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </span>
            </a>
        </div>
        @endif

        <div class="col-md-6 col-lg-4 module-col" style="--i: 8;">
            <a href="{{ route('presta.index') }}" class="module-card tone-cyan">
                <i class="fa-solid fa-screwdriver-wrench module-watermark" aria-hidden="true"></i>
                <div class="module-head">
                    <div class="module-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                    <span class="module-index">09</span>
                </div>
                <h5>Facture PRESTA</h5>
                <p>Calcul des prestations (jarretières, installation, matériel, déplacement) et écarts.</p>
                <span class="module-link">
                    Accéder
                    <span class="module-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </span>
            </a>
        </div>

    </div>
</main>

<!-- ====== FOOTER ====== -->
<footer class="footer">
    © {{ date('Y') }} {{ config('app.name') }} · Gestion SAV
</footer>

<!-- ====== BOUTON DÉCONNEXION ====== -->
<div class="logout-fab">
    <form action="{{ route('logout') }}" method="POST" class="m-0">
        @csrf
        <button class="logout" type="submit">
            <i class="fa-solid fa-right-from-bracket"></i>
            Déconnexion
        </button>
    </form>
</div>

<!-- ====== MICRO-INTERACTIONS & PARTICULES ====== -->
<script>
(function () {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* 1. Navbar scroll elevation */
    const navbar = document.getElementById('mainNavbar');
    if (navbar) {
        const onScroll = () => navbar.classList.toggle('is-scrolled', window.scrollY > 12);
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* 2. Card cursor-tracking spotlight */
    if (!prefersReduced) {
        document.querySelectorAll('.module-card').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--mx', `${e.clientX - rect.left}px`);
                card.style.setProperty('--my', `${e.clientY - rect.top}px`);
            }, { passive: true });
        });
    }

    /* 3. Interactive Royal Blue constellation particles */
    const canvas = document.getElementById('particles');
    if (!canvas || prefersReduced) return;

    const ctx = canvas.getContext('2d');
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    let width, height, particles = [];

    const mouse = { x: -9999, y: -9999, active: false };
    const DENSITY = 0.000045;
    const MAX_PARTICLES = 58;
    const LINK_DISTANCE = 135 * dpr;
    const MOUSE_LINK_DISTANCE = 165 * dpr;

    window.addEventListener('mousemove', (e) => {
        mouse.x = e.clientX * dpr;
        mouse.y = e.clientY * dpr;
        mouse.active = true;
    }, { passive: true });

    window.addEventListener('mouseleave', () => { mouse.active = false; });

    function resize() {
        width  = canvas.width  = window.innerWidth * dpr;
        height = canvas.height = window.innerHeight * dpr;
        canvas.style.width  = window.innerWidth + 'px';
        canvas.style.height = window.innerHeight + 'px';

        const target = Math.min(MAX_PARTICLES, Math.floor((window.innerWidth * window.innerHeight) * DENSITY));
        particles = Array.from({ length: target }, () => ({
            x: Math.random() * width,
            y: Math.random() * height,
            vx: (Math.random() - 0.5) * 0.28 * dpr,
            vy: (Math.random() - 0.5) * 0.28 * dpr,
            r: (Math.random() * 1.4 + 0.7) * dpr
        }));
    }

    function draw() {
        ctx.clearRect(0, 0, width, height);

        for (let i = 0; i < particles.length; i++) {
            const p1 = particles[i];
            p1.x += p1.vx;
            p1.y += p1.vy;

            if (p1.x < 0 || p1.x > width) p1.vx *= -1;
            if (p1.y < 0 || p1.y > height) p1.vy *= -1;

            ctx.beginPath();
            ctx.arc(p1.x, p1.y, p1.r, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(30, 99, 233, 0.35)';
            ctx.fill();

            for (let j = i + 1; j < particles.length; j++) {
                const p2 = particles[j];
                const dist = Math.hypot(p1.x - p2.x, p1.y - p2.y);
                if (dist < LINK_DISTANCE) {
                    ctx.beginPath();
                    ctx.moveTo(p1.x, p1.y);
                    ctx.lineTo(p2.x, p2.y);
                    ctx.strokeStyle = `rgba(30, 99, 233, ${(1 - dist / LINK_DISTANCE) * 0.16})`;
                    ctx.lineWidth = 1 * dpr;
                    ctx.stroke();
                }
            }

            if (mouse.active) {
                const mDist = Math.hypot(p1.x - mouse.x, p1.y - mouse.y);
                if (mDist < MOUSE_LINK_DISTANCE) {
                    ctx.beginPath();
                    ctx.moveTo(p1.x, p1.y);
                    ctx.lineTo(mouse.x, mouse.y);
                    ctx.strokeStyle = `rgba(30, 99, 233, ${(1 - mDist / MOUSE_LINK_DISTANCE) * 0.28})`;
                    ctx.lineWidth = 1 * dpr;
                    ctx.stroke();
                }
            }
        }

        requestAnimationFrame(draw);
    }

    window.addEventListener('resize', resize);
    resize();
    draw();
})();
</script>
</body>
</html>