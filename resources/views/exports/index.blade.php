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
        :root {
            /* 70% White / Ice Surfaces */
            --bg: #f8faff;
            --surface: #ffffff;
            --surface-glass: rgba(255, 255, 255, 0.84);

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
            --ink-700: #334155;
            --muted: #64748b;
            --line: rgba(15, 31, 61, 0.08);
            --line-blue: rgba(30, 99, 233, 0.28);

            /* Motion & Geometry */
            --radius: 22px;
            --ease-spring: cubic-bezier(0.22, 1, 0.36, 1);
            --ease-bounce: cubic-bezier(0.34, 1.56, 0.64, 1);

            /* Elevations */
            --shadow-sm: 0 4px 16px -2px rgba(10, 31, 68, 0.06), 0 1px 3px rgba(10, 31, 68, 0.04);
            --shadow-md: 0 14px 34px -6px rgba(10, 31, 68, 0.09);
            --shadow-blue: 0 24px 52px -12px rgba(30, 99, 233, 0.22), 0 4px 14px -2px rgba(10, 31, 68, 0.06);
        }

        * { box-sizing: border-box; }
        [hidden] { display: none !important; }

        html, body {
            min-height: 100vh;
            background: var(--bg);
            color: var(--ink);
            font-family: 'Inter', 'Segoe UI', -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
            position: relative;
            overflow-x: hidden;
        }

        /* ===================== BACKGROUND LAYERS ===================== */
        .aurora {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
            background:
                radial-gradient(60% 45% at 50% -10%, rgba(30, 99, 233, 0.10), transparent 70%),
                var(--bg);
        }

        .aurora::before,
        .aurora::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            filter: blur(85px);
            opacity: 0.42;
            will-change: transform;
        }

        .aurora::before {
            width: 560px;
            height: 560px;
            top: -190px;
            left: -150px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.22), transparent 70%);
            animation: floatOrbA 20s ease-in-out infinite alternate;
        }

        .aurora::after {
            width: 520px;
            height: 520px;
            bottom: -180px;
            right: -140px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.18), transparent 70%);
            animation: floatOrbB 24s ease-in-out infinite alternate;
        }

        @keyframes floatOrbA {
            0%   { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(70px, 50px, 0) scale(1.12); }
        }

        @keyframes floatOrbB {
            0%   { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(-65px, -45px, 0) scale(1.08); }
        }

        .grid-overlay {
            position: fixed;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(30, 99, 233, 0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(30, 99, 233, 0.045) 1px, transparent 1px);
            background-size: 46px 46px;
            mask-image: radial-gradient(ellipse 85% 65% at 50% 28%, #000 30%, transparent 82%);
            -webkit-mask-image: radial-gradient(ellipse 85% 65% at 50% 28%, #000 30%, transparent 82%);
        }

        #particles {
            position: fixed;
            inset: 0;
            z-index: 2;
            pointer-events: none;
            opacity: 0.45;
        }

        /* ===================== KEYFRAMES ===================== */
        @keyframes slideDownFade {
            from { opacity: 0; transform: translateY(-14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes riseIn {
            from { opacity: 0; transform: translate3d(0, 24px, 0) scale(0.98); }
            to   { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
        }

        @keyframes brutReveal {
            from { opacity: 0; transform: translateY(-6px) scale(0.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes valuePop {
            0%   { transform: scale(1); color: var(--navy); }
            40%  { transform: scale(1.04); color: var(--blue); }
            100% { transform: scale(1); color: var(--navy); }
        }

        @keyframes statusRipple {
            0%   { transform: scale(0.6); opacity: 0.9; }
            70%  { transform: scale(2.1); opacity: 0; }
            100% { transform: scale(2.1); opacity: 0; }
        }

        /* ===================== NAVBAR ===================== */
        .navbar-custom {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--surface-glass);
            backdrop-filter: saturate(180%) blur(18px);
            -webkit-backdrop-filter: saturate(180%) blur(18px);
            border-bottom: 1px solid var(--line);
            padding: 13px 24px !important;
            transition: background 0.3s var(--ease-spring), box-shadow 0.3s var(--ease-spring), padding 0.3s var(--ease-spring);
            animation: slideDownFade 0.55s var(--ease-spring) both;
        }

        .navbar-custom.is-scrolled {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 10px 30px rgba(10, 31, 68, 0.07);
            padding: 10px 24px !important;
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
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
            box-shadow: 0 8px 18px rgba(30, 99, 233, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.25);
            font-size: 17px;
            color: #fff;
            position: relative;
            overflow: hidden;
            transition: transform 0.35s var(--ease-bounce), box-shadow 0.35s ease;
        }

        .brand-icon::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, transparent 20%, rgba(255, 255, 255, 0.42) 50%, transparent 80%);
            transform: translateX(-140%);
            transition: transform 0.65s var(--ease-spring);
        }

        .navbar-brand:hover .brand-icon {
            transform: rotate(-5deg) scale(1.06);
            box-shadow: 0 12px 24px rgba(30, 99, 233, 0.38);
        }

        .navbar-brand:hover .brand-icon::after {
            transform: translateX(140%);
        }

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
            background: rgba(255, 255, 255, 0.92);
            color: var(--ink-700);
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(10, 31, 68, 0.03);
            transition:
                transform 0.25s var(--ease-spring),
                background 0.25s ease,
                border-color 0.25s ease,
                color 0.25s ease,
                box-shadow 0.25s ease;
        }

        .btn-nav i {
            color: var(--blue);
            font-size: 12px;
            transition: transform 0.3s var(--ease-bounce), color 0.25s ease;
        }

        .btn-nav:hover {
            background: var(--blue-50);
            border-color: var(--line-blue);
            color: var(--navy);
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(30, 99, 233, 0.12);
        }

        .btn-nav:hover i {
            transform: scale(1.14);
        }

        .btn-nav.primary {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            border-color: transparent;
            color: #fff;
            box-shadow: 0 8px 20px rgba(30, 99, 233, 0.32);
        }

        .btn-nav.primary i { color: #bfdbfe; }

        .btn-nav.primary::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.26), transparent);
            transform: skewX(-22deg);
            transition: left 0.55s var(--ease-spring);
        }

        .btn-nav.primary:hover {
            color: #fff;
            background: linear-gradient(135deg, var(--blue), var(--blue-vivid));
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(30, 99, 233, 0.38);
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
            transition:
                transform 0.25s var(--ease-spring),
                background 0.25s ease,
                border-color 0.25s ease,
                color 0.25s ease,
                box-shadow 0.25s ease;
        }

        .btn-logout i { transition: transform 0.3s var(--ease-bounce); }

        .btn-logout:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(220, 38, 38, 0.26);
        }

        .btn-logout:hover i { transform: translateX(3px); }

        /* ===================== MAIN LAYOUT & HEADER ===================== */
        .main-wrap {
            position: relative;
            z-index: 10;
            padding-top: 34px;
            padding-bottom: 64px;
        }

        .page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
            animation: riseIn 0.6s var(--ease-spring) both;
        }

        .page-title {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(24px, 3vw, 32px);
            font-weight: 800;
            letter-spacing: -0.7px;
            margin: 0 0 8px;
            color: var(--navy);
        }

        .page-sub {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            color: var(--muted);
            font-size: 13.5px;
            margin: 0;
        }

        .update-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 12px;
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
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
        }

        .live-dot::after {
            content: "";
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            border: 2px solid #22c55e;
            animation: statusRipple 2.2s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
        }

        /* ===================== GLOBAL PERIOD FILTER BAR ===================== */
        .period-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding: 16px 22px;
            margin-bottom: 24px;
            border-radius: 20px;
            border: 1px solid var(--blue-100);
            background: var(--surface);
            box-shadow: var(--shadow-sm);
            animation: riseIn 0.62s var(--ease-spring) both;
        }

        .period-bar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .period-bar-title {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-family: 'Manrope', sans-serif;
            font-size: 14px;
            font-weight: 800;
            color: var(--navy);
        }

        .period-bar-title i {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--navy), var(--blue));
            color: #fff;
            font-size: 13px;
            box-shadow: 0 6px 14px rgba(30, 99, 233, 0.24);
        }

        .mode-tabs {
            display: inline-flex;
            gap: 4px;
            padding: 4px;
            border-radius: 999px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
        }

        .mode-tab {
            border: none;
            background: transparent;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            color: var(--muted);
            cursor: pointer;
            transition: all 0.22s var(--ease-spring);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .mode-tab:hover {
            color: var(--blue);
        }

        .mode-tab.active {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            color: #fff;
            box-shadow: 0 4px 12px rgba(30, 99, 233, 0.25);
        }

        .period-bar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .global-period-select {
            min-width: 220px;
            padding: 9px 14px;
            border-radius: 12px;
            border: 1.5px solid var(--blue-100);
            background: var(--blue-50);
            color: var(--navy);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.22s ease;
        }

        .global-period-select:focus {
            outline: none;
            background: #fff;
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(30, 99, 233, 0.14);
        }

        /* ===================== CARD MODE TABS ===================== */
        .card-period-box {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .card-mode-tabs {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 4px;
            padding: 4px;
            border-radius: 12px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
        }

        .card-mode-btn {
            border: none;
            background: transparent;
            padding: 6px 6px;
            border-radius: 9px;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--muted);
            cursor: pointer;
            transition: all 0.2s var(--ease-spring);
            text-align: center;
        }

        .card-mode-btn:hover {
            color: var(--blue);
            background: rgba(255, 255, 255, 0.6);
        }

        .card-mode-btn.active {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            color: #fff;
            box-shadow: 0 4px 10px rgba(30, 99, 233, 0.22);
        }

        .stat-meta-pills {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 2px;
        }

        .meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            color: var(--navy-soft);
            font-size: 11.5px;
            font-weight: 700;
        }

        .meta-pill i {
            color: var(--blue);
            font-size: 10.5px;
        }

        /* ===================== ALERTS ===================== */
        .alert-modern,
        .alert-ok {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            border-radius: 16px;
            font-size: 13.5px;
            font-weight: 500;
            padding: 14px 18px;
            margin-bottom: 20px;
            box-shadow: var(--shadow-sm);
            animation: riseIn 0.45s var(--ease-spring) both;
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

        /* ===================== BIG STAT CARDS ===================== */
        .stat-card {
            --mx: 50%;
            --my: 50%;
            display: flex;
            flex-direction: column;
            height: 100%;
            border: 1px solid var(--line);
            background: var(--surface);
            position: relative;
            overflow: hidden;
            isolation: isolate;
            will-change: transform, box-shadow;
            animation: riseIn 0.65s var(--ease-spring) both;
            transition:
                transform 0.38s var(--ease-spring),
                box-shadow 0.38s var(--ease-spring),
                border-color 0.3s ease;
        }

        .stat-card.big {
            gap: 16px;
            padding: 28px 26px;
            min-height: 290px;
            border-radius: 24px;
            box-shadow: var(--shadow-md);
        }

        /* Top energy bar */
        .stat-card.big::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4.5px;
            background: var(--acc);
            z-index: 2;
            transition: height 0.3s var(--ease-spring);
        }

        /* Cursor-tracking radial spotlight */
        .stat-card.big::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            border-radius: inherit;
            background: radial-gradient(
                360px circle at var(--mx) var(--my),
                var(--glow, rgba(30, 99, 233, 0.095)),
                transparent 65%
            );
            opacity: 0;
            transition: opacity 0.35s ease;
            pointer-events: none;
        }

        .stat-card.t-racc   { --acc: linear-gradient(90deg, var(--navy), var(--blue), var(--blue-light)); --glow: rgba(30, 99, 233, 0.10); }
        .stat-card.t-sav    { --acc: linear-gradient(90deg, #991b1b, #ef4444); --glow: rgba(239, 68, 68, 0.08); }
        .stat-card.t-presta { --acc: linear-gradient(90deg, #166534, #22c55e); --glow: rgba(34, 197, 94, 0.08); }

        .stat-card.big:hover {
            transform: translateY(-7px);
            border-color: var(--line-blue);
            box-shadow: var(--shadow-blue);
        }

        .stat-card.big:hover::after { opacity: 1; }

        /* Corner watermark icon */
        .stat-watermark {
            position: absolute;
            right: -12px;
            bottom: -14px;
            font-size: 96px;
            color: var(--blue);
            opacity: 0.032;
            pointer-events: none;
            transform: rotate(-12deg) scale(0.94);
            transition: opacity 0.45s ease, transform 0.55s var(--ease-spring);
            z-index: -1;
        }

        .stat-card.t-sav .stat-watermark    { color: #dc2626; }
        .stat-card.t-presta .stat-watermark { color: #16a34a; }

        .stat-card.big:hover .stat-watermark {
            opacity: 0.075;
            transform: rotate(-4deg) scale(1.05) translate(-6px, -6px);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .stat-top-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            flex-shrink: 0;
            border-radius: 16px;
            display: grid;
            place-items: center;
            font-size: 21px;
            color: #fff;
            background: linear-gradient(135deg, var(--navy), var(--blue));
            box-shadow: 0 10px 22px rgba(30, 99, 233, 0.28);
            transition: transform 0.4s var(--ease-bounce), box-shadow 0.35s ease;
        }

        .stat-icon.red {
            background: linear-gradient(135deg, #b91c1c, #ef4444);
            box-shadow: 0 10px 22px rgba(220, 38, 38, 0.26);
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #15803d, #22c55e);
            box-shadow: 0 10px 22px rgba(22, 163, 74, 0.26);
        }

        .stat-card.big:hover .stat-icon {
            transform: translateY(-2px) scale(1.07) rotate(-4deg);
        }

        .stat-type {
            font-family: 'Manrope', sans-serif;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 0.4px;
            color: var(--navy);
        }

        .stat-label {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 4px;
        }

        [data-period-label] {
            text-transform: none;
            letter-spacing: 0;
            font-weight: 600;
            color: var(--blue);
            opacity: 0.9;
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
        }

        .stat-value.is-updating {
            animation: valuePop 0.42s var(--ease-spring);
        }

        .stat-value small {
            font-size: 20px;
            font-weight: 700;
            color: var(--blue);
            margin-left: 3px;
        }

        .period-select {
            width: 100%;
            padding: 9px 14px;
            border-radius: 12px;
            border: 1.5px solid var(--blue-100);
            background: var(--blue-50);
            color: var(--navy);
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            transition: border-color 0.25s ease, background 0.25s ease, box-shadow 0.25s ease;
        }

        .period-select:hover {
            border-color: var(--line-blue);
            background: #fff;
        }

        .period-select:focus {
            outline: none;
            background: #fff;
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(30, 99, 233, 0.14);
        }

        .btn-brut {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 999px;
            border: 1px solid var(--blue-200);
            background: var(--surface);
            color: var(--blue);
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            transition:
                transform 0.25s var(--ease-spring),
                background 0.25s ease,
                border-color 0.25s ease,
                color 0.25s ease,
                box-shadow 0.25s ease;
        }

        .btn-brut:hover {
            background: var(--blue-50);
            border-color: var(--blue);
            transform: translateY(-1px);
        }

        .btn-brut.open {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            border-color: transparent;
            color: #fff;
            box-shadow: 0 8px 18px rgba(30, 99, 233, 0.26);
        }

        .brut-box {
            margin-top: 12px;
            padding: 10px 14px;
            border-radius: 13px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            font-family: 'Manrope', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: var(--navy);
            font-variant-numeric: tabular-nums;
            animation: brutReveal 0.32s var(--ease-spring) both;
        }

        /* ===================== IMPORT & HISTORY CARDS ===================== */
        .card-custom {
            position: relative;
            border: 1px solid var(--line);
            border-radius: 24px;
            background: var(--surface);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            margin-bottom: 24px;
            animation: riseIn 0.7s var(--ease-spring) both;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .card-custom:hover {
            border-color: rgba(30, 99, 233, 0.18);
        }

        .card-custom.accent::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--navy), var(--blue), var(--blue-light));
        }

        .card-body-pad { padding: 26px 28px; }

        .card-title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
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
            width: 36px;
            height: 36px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: #fff;
            background: linear-gradient(135deg, var(--navy), var(--blue));
            box-shadow: 0 6px 14px rgba(30, 99, 233, 0.25);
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

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--navy-soft);
            margin-bottom: 7px;
        }

        .form-select,
        .form-control {
            height: 46px;
            border-radius: 14px;
            border: 1.5px solid var(--line);
            background-color: var(--blue-50);
            color: var(--ink);
            font-size: 13px;
            font-weight: 500;
            padding-left: 16px;
            transition: border-color 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease;
        }

        .form-control[type=file] { padding: 10px 14px; }

        .form-select:hover,
        .form-control:hover {
            border-color: var(--line-blue);
            background-color: #fff;
        }

        .form-select:focus,
        .form-control:focus {
            background-color: #fff;
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(30, 99, 233, 0.14);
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
            color: #fff;
            font-size: 13.5px;
            font-weight: 700;
            box-shadow: 0 10px 22px rgba(30, 99, 233, 0.28);
            transition: transform 0.25s var(--ease-spring), box-shadow 0.25s ease, background 0.25s ease;
        }

        .btn-go::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.28), transparent);
            transform: skewX(-22deg);
            transition: left 0.55s var(--ease-spring);
        }

        .btn-go:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, var(--blue), var(--blue-vivid));
            box-shadow: 0 14px 28px rgba(30, 99, 233, 0.38);
            color: #fff;
        }

        .btn-go:hover::before { left: 150%; }
        .btn-go:active { transform: translateY(0) scale(0.98); }
        .btn-go:disabled { opacity: 0.72; transform: none; cursor: not-allowed; }

        /* ===================== HISTORY TOOLBAR & TABLE ===================== */
        .toolbar {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            padding: 18px 24px;
            border-bottom: 1px solid var(--line);
            background: rgba(248, 250, 255, 0.65);
        }

        .search {
            position: relative;
            flex: 1;
            min-width: 230px;
        }

        .search i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 13px;
            transition: color 0.25s ease;
        }

        .search input {
            width: 100%;
            height: 43px;
            border-radius: 999px;
            border: 1.5px solid var(--line);
            background: #fff;
            padding: 0 18px 0 42px;
            font-size: 13px;
            color: var(--ink);
            outline: none;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .search input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(30, 99, 233, 0.13);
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
            transition: all 0.25s var(--ease-spring);
        }

        .pill:hover {
            color: var(--blue);
            background: var(--blue-50);
        }

        .pill.active {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            color: #fff;
            box-shadow: 0 6px 16px rgba(30, 99, 233, 0.28);
        }

        .tbl {
            width: 100%;
            border-collapse: collapse;
        }

        .tbl th {
            padding: 13px 20px;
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
            transition: background 0.2s ease;
        }

        .tbl tbody tr {
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .tbl tbody tr:hover td {
            background: rgba(30, 99, 233, 0.04);
        }

        .tbl tbody tr:last-child td { border-bottom: none; }

        .num {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .num b {
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
        }

        .file-cell {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .file-ico {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 11px;
            display: grid;
            place-items: center;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            color: var(--blue);
            font-size: 15px;
            transition: transform 0.3s var(--ease-bounce), background 0.25s ease, color 0.25s ease;
        }

        .tbl tbody tr:hover .file-ico {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            border-color: transparent;
            color: #fff;
            transform: scale(1.06) rotate(-3deg);
        }

        .file-name {
            font-weight: 700;
            color: var(--navy);
            word-break: break-all;
        }

        .file-sub {
            font-size: 11.5px;
            color: var(--muted);
        }

        .type-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.4px;
        }

        .type-racc   { background: var(--blue-50); color: var(--blue); border: 1px solid var(--blue-200); }
        .type-sav    { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
        .type-presta { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
        .type-other  { background: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; }

        .btn-act {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 11px;
            border: 1px solid var(--blue-100);
            background: var(--surface);
            color: var(--blue);
            text-decoration: none;
            transition:
                transform 0.28s var(--ease-bounce),
                background 0.22s ease,
                border-color 0.22s ease,
                color 0.22s ease,
                box-shadow 0.22s ease;
        }

        .btn-act:hover {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            border-color: transparent;
            color: #fff;
            transform: translateY(-2px) scale(1.06);
            box-shadow: 0 8px 16px rgba(30, 99, 233, 0.26);
        }

        .empty {
            text-align: center;
            padding: 56px 20px;
            color: var(--muted);
            font-weight: 500;
        }

        .empty i {
            font-size: 36px;
            color: var(--blue-light);
            margin-bottom: 12px;
            display: block;
            opacity: 0.75;
        }

        .pager {
            padding: 16px 24px;
            border-top: 1px solid var(--line);
            background: rgba(248, 250, 255, 0.5);
        }

        /* ===================== RESPONSIVE & A11Y ===================== */
        @media (max-width: 768px) {
            .navbar-custom { padding: 10px 16px !important; }
            .stat-card.big { padding: 24px 22px; min-height: 250px; }
            .card-body-pad { padding: 20px; }
            .toolbar { padding: 14px 16px; }
            .period-bar { padding: 14px 16px; }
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
                @endunless
                <a href="{{ url()->current() }}" class="btn-nav primary"><i class="fa-solid fa-chart-line"></i> Exports</a>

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
        $batchesCollection = isset($allBatches)
            ? $allBatches
            : \App\Models\ExportBatch::query()->orderByDesc('created_at')->get(['id', 'type', 'original_filename', 'row_count', 'total', 'total_brut', 'created_at']);

        $lastUpdate = $batchesCollection->max(fn ($i) => $i->created_at);

        $icons = ['RACC' => ['fa-receipt', ''], 'SAV' => ['fa-screwdriver-wrench', 'red'], 'PRESTA' => ['fa-briefcase', 'green']];
        $isAdmin = (auth()->check() && auth()->user()->role === 'admin') || session('role') === 'admin';

        $frenchMonths = [
            '01' => 'Janvier', '02' => 'Février', '03' => 'Mars', '04' => 'Avril',
            '05' => 'Mai', '06' => 'Juin', '07' => 'Juillet', '08' => 'Août',
            '09' => 'Septembre', '10' => 'Octobre', '11' => 'Novembre', '12' => 'Décembre',
        ];

        // Construction des données d'agrégation par type et par période (Année / Mois / Jour) basées sur les fichiers injectés
        $statsByType = [];
        $globalPeriods = [
            'year'  => [],
            'month' => [],
            'day'   => [],
        ];

        foreach ($types as $t) {
            $typeBatches = $batchesCollection->where('type', $t);

            $years  = [];
            $months = [];
            $days   = [];

            foreach ($typeBatches as $b) {
                if (!$b->created_at) continue;

                $yKey = $b->created_at->format('Y');
                $mKey = $b->created_at->format('Y-m');
                $dKey = $b->created_at->format('Y-m-d');

                $mNum = $b->created_at->format('m');
                $mLabel = ($frenchMonths[$mNum] ?? $mNum) . ' ' . $yKey;
                $dLabel = $b->created_at->format('d/m/Y');

                // Global options
                $globalPeriods['year'][$yKey]  = $yKey;
                $globalPeriods['month'][$mKey] = $mLabel;
                $globalPeriods['day'][$dKey]   = $dLabel;

                // Année
                if (!isset($years[$yKey])) {
                    $years[$yKey] = ['label' => 'Année ' . $yKey, 'total' => 0.0, 'total_brut' => 0.0, 'files' => 0, 'rows' => 0];
                }
                $years[$yKey]['total']      += (float) $b->total;
                $years[$yKey]['total_brut'] += (float) $b->total_brut;
                $years[$yKey]['files']      += 1;
                $years[$yKey]['rows']       += (int) $b->row_count;

                // Mois
                if (!isset($months[$mKey])) {
                    $months[$mKey] = ['label' => $mLabel, 'total' => 0.0, 'total_brut' => 0.0, 'files' => 0, 'rows' => 0];
                }
                $months[$mKey]['total']      += (float) $b->total;
                $months[$mKey]['total_brut'] += (float) $b->total_brut;
                $months[$mKey]['files']      += 1;
                $months[$mKey]['rows']       += (int) $b->row_count;

                // Jour
                if (!isset($days[$dKey])) {
                    $days[$dKey] = ['label' => 'Jour ' . $dLabel, 'total' => 0.0, 'total_brut' => 0.0, 'files' => 0, 'rows' => 0];
                }
                $days[$dKey]['total']      += (float) $b->total;
                $days[$dKey]['total_brut'] += (float) $b->total_brut;
                $days[$dKey]['files']      += 1;
                $days[$dKey]['rows']       += (int) $b->row_count;
            }

            krsort($years);
            krsort($months);
            krsort($days);

            $statsByType[$t] = [
                'all' => [
                    'label'      => 'Tous les fichiers injectés',
                    'total'      => round((float) $typeBatches->sum('total'), 2),
                    'total_brut' => round((float) $typeBatches->sum('total_brut'), 2),
                    'files'      => $typeBatches->count(),
                    'rows'       => (int) $typeBatches->sum('row_count'),
                ],
                'year'  => $years,
                'month' => $months,
                'day'   => $days,
            ];
        }

        krsort($globalPeriods['year']);
        krsort($globalPeriods['month']);
        krsort($globalPeriods['day']);
    @endphp

    <div class="container main-wrap">

        <div class="page-head {{ $isManager ? 'justify-content-center text-center' : '' }}">
            <div>
                <h1 class="page-title">Exports RACC / SAV / PRESTA</h1>
                <p class="page-sub {{ $isManager ? 'justify-content-center' : '' }}">
                    <span>Totaux calculés selon les fichiers injectés par période (Année / Mois / Jour)</span>
                    @if($lastUpdate)
                        <span class="update-pill">
                            <span class="live-dot"></span>
                            Dernière mise à jour : {{ $lastUpdate->format('d/m/Y à H:i') }}
                        </span>
                    @endif
                </p>
            </div>
        </div>

        <!-- BARRE DE FILTRE GLOBAL PAR PÉRIODE (ANNÉE / MOIS / JOUR) -->
        <div class="period-bar" id="globalPeriodBar" data-global-periods="{{ json_encode($globalPeriods) }}">
            <div class="period-bar-left">
                <div class="period-bar-title">
                    <i class="fa-regular fa-calendar-days"></i>
                    <span>Filtrer toute la page par période :</span>
                </div>

                <div class="mode-tabs" id="globalModeTabs">
                    <button type="button" class="mode-tab active" data-gmode="all">
                        <i class="fa-solid fa-layer-group"></i> Toutes
                    </button>
                    <button type="button" class="mode-tab" data-gmode="year">
                        <i class="fa-regular fa-calendar"></i> Par Année
                    </button>
                    <button type="button" class="mode-tab" data-gmode="month">
                        <i class="fa-solid fa-calendar-week"></i> Par Mois
                    </button>
                    <button type="button" class="mode-tab" data-gmode="day">
                        <i class="fa-solid fa-calendar-day"></i> Par Jour
                    </button>
                </div>
            </div>

            <div class="period-bar-right">
                <select id="globalPeriodSelect" class="global-period-select" hidden aria-label="Sélectionner la période globale">
                </select>
            </div>
        </div>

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

        <!-- TOTAUX PAR TYPE -->
        <div class="row g-4 mb-4 {{ $isManager ? 'justify-content-center' : '' }}">

            @foreach($types as $i => $type)
                @php
                    [$ico, $tone] = $icons[$type];
                    $tStats = $statsByType[$type];
                    $hasBatches = $tStats['all']['files'] > 0;
                @endphp

                <div class="col-lg-4">
                    <div class="stat-card big t-{{ strtolower($type) }}"
                         style="animation-delay: {{ $i * 0.09 }}s"
                         data-card-type="{{ $type }}"
                         data-stats="{{ json_encode($tStats) }}">

                        <i class="fa-solid {{ $ico }} stat-watermark" aria-hidden="true"></i>

                        <div class="stat-top">
                            <div class="stat-top-left">
                                <div class="stat-icon {{ $tone }}"><i class="fa-solid {{ $ico }}"></i></div>
                                <div class="stat-type">{{ $type }}</div>
                            </div>
                        </div>

                        <div>
                            <div class="stat-label">Total <span data-period-label>· Tous les fichiers injectés</span></div>
                            <div class="stat-value">
                                <span data-total-val>{{ $hasBatches ? number_format($tStats['all']['total'], 2, ',', ' ') : '0,00' }}</span>
                                <small>€</small>
                            </div>
                            <div class="stat-meta-pills mt-2">
                                <span class="meta-pill">
                                    <i class="fa-solid fa-file-excel"></i>
                                    <span data-files-count>{{ $tStats['all']['files'] }}</span> fichier(s) injecté(s)
                                </span>
                                <span class="meta-pill">
                                    <i class="fa-solid fa-list-ol"></i>
                                    <span data-rows-count>{{ number_format($tStats['all']['rows'], 0, ',', ' ') }}</span> lignes
                                </span>
                            </div>
                        </div>

                        <!-- SÉLECTEUR DE PÉRIODE PAR CARTE (ANNÉE / MOIS / JOUR) -->
                        <div class="card-period-box">
                            <div class="card-mode-tabs" data-card-modes>
                                <button type="button" class="card-mode-btn active" data-cmode="all">Toutes</button>
                                <button type="button" class="card-mode-btn" data-cmode="year">Année</button>
                                <button type="button" class="card-mode-btn" data-cmode="month">Mois</button>
                                <button type="button" class="card-mode-btn" data-cmode="day">Jour</button>
                            </div>

                            <select class="period-select" data-card-period-select aria-label="Période {{ $type }}" hidden>
                            </select>
                        </div>

                        <div>
                            <button type="button" class="btn-brut" data-brut-btn>
                                <i class="fa-regular fa-eye"></i> Total brut
                            </button>

                            <div class="brut-box" data-brut-box hidden>
                                <span data-brut-val>{{ number_format($tStats['all']['total_brut'], 2, ',', ' ') }}</span> €
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach

        </div>

        <!-- IMPORT (ADMIN) -->
        @if($isAdmin)
            <div class="card-custom accent" style="animation-delay: 0.22s;">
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
        @endif

        <!-- HISTORIQUE (ADMIN UNIQUEMENT) -->
        @if($isAdmin)
        <div class="card-custom accent" style="animation-delay: 0.30s;">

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
                                $bYear  = $batch->created_at ? $batch->created_at->format('Y') : '';
                                $bMonth = $batch->created_at ? $batch->created_at->format('Y-m') : '';
                                $bDay   = $batch->created_at ? $batch->created_at->format('Y-m-d') : '';
                            @endphp

                            <tr class="hist-row"
                                data-type="{{ $batch->type }}"
                                data-year="{{ $bYear }}"
                                data-month="{{ $bMonth }}"
                                data-day="{{ $bDay }}">
                                <td>
                                    <div class="file-cell">
                                        <div class="file-ico"><i class="fa-solid fa-file-excel"></i></div>
                                        <div>
                                            <div class="file-name">{{ $batch->original_filename }}</div>
                                        </div>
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
                                    Aucun résultat pour cette période ou recherche.
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if($history->hasPages())
                <div class="pager">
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

            const fmtInt = function (n) {
                return new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 }).format(n || 0);
            };

            /* 1. Navbar scroll elevation */
            const navbar = document.getElementById('mainNavbar');
            if (navbar) {
                const onScroll = () => navbar.classList.toggle('is-scrolled', window.scrollY > 10);
                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();
            }

            /* 2. Stat card cursor-tracking spotlight */
            if (!prefersReduced) {
                document.querySelectorAll('.stat-card.big').forEach(function (card) {
                    card.addEventListener('mousemove', function (e) {
                        const rect = card.getBoundingClientRect();
                        card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
                        card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
                    }, { passive: true });
                });
            }

            /* 3. Gestion des périodes par carte (Toutes / Année / Mois / Jour) */
            const cards = document.querySelectorAll('.stat-card.big[data-stats]');

            function updateCardDisplay(card, entry) {
                const valEl   = card.querySelector('[data-total-val]');
                const wrapEl  = valEl ? valEl.closest('.stat-value') : null;
                const brutEl  = card.querySelector('[data-brut-val]');
                const labelEl = card.querySelector('[data-period-label]');
                const filesEl = card.querySelector('[data-files-count]');
                const rowsEl  = card.querySelector('[data-rows-count]');

                if (valEl) valEl.textContent = fmtMoney(entry.total);
                if (brutEl) brutEl.textContent = fmtMoney(entry.total_brut);
                if (labelEl) labelEl.textContent = '· ' + (entry.label || '');
                if (filesEl) filesEl.textContent = entry.files || 0;
                if (rowsEl) rowsEl.textContent = fmtInt(entry.rows || 0);

                if (wrapEl && !prefersReduced) {
                    wrapEl.classList.remove('is-updating');
                    void wrapEl.offsetWidth;
                    wrapEl.classList.add('is-updating');
                }
            }

            function setCardMode(card, mode, preferredKey) {
                let stats = {};
                try { stats = JSON.parse(card.dataset.stats || '{}'); } catch (e) {}

                const modeBtns = card.querySelectorAll('[data-cmode]');
                const selectEl = card.querySelector('[data-card-period-select]');

                modeBtns.forEach(function (btn) {
                    btn.classList.toggle('active', btn.dataset.cmode === mode);
                });

                if (mode === 'all') {
                    if (selectEl) {
                        selectEl.hidden = true;
                        selectEl.innerHTML = '';
                    }
                    updateCardDisplay(card, stats.all || { label: 'Tous les fichiers injectés', total: 0, total_brut: 0, files: 0, rows: 0 });
                    return;
                }

                const bucket = stats[mode] || {};
                const keys = Object.keys(bucket);

                if (!selectEl) return;
                selectEl.innerHTML = '';

                if (keys.length === 0) {
                    const opt = document.createElement('option');
                    opt.value = '';
                    opt.textContent = 'Aucun fichier injecté';
                    selectEl.appendChild(opt);
                    selectEl.hidden = false;

                    updateCardDisplay(card, {
                        label: 'Aucun fichier sur cette période',
                        total: 0,
                        total_brut: 0,
                        files: 0,
                        rows: 0
                    });
                    return;
                }

                // Option pour cumuler ou choisir une période précise
                keys.forEach(function (k) {
                    const item = bucket[k];
                    const opt = document.createElement('option');
                    opt.value = k;
                    opt.textContent = item.label + ' (' + item.files + ' fichier' + (item.files > 1 ? 's' : '') + ')';
                    selectEl.appendChild(opt);
                });

                if (preferredKey && bucket[preferredKey]) {
                    selectEl.value = preferredKey;
                } else if (preferredKey && !bucket[preferredKey]) {
                    // Si la période globale choisie n'a aucun fichier pour ce type
                    const emptyOpt = document.createElement('option');
                    emptyOpt.value = '__empty__';
                    emptyOpt.textContent = preferredKey + ' (0 fichier)';
                    selectEl.insertBefore(emptyOpt, selectEl.firstChild);
                    selectEl.value = '__empty__';
                } else {
                    selectEl.value = keys[0];
                }

                selectEl.hidden = false;
                triggerCardSelect(card, stats, mode, selectEl.value, preferredKey);
            }

            function triggerCardSelect(card, stats, mode, selectedKey, rawPreferredKey) {
                const bucket = stats[mode] || {};
                if (selectedKey && bucket[selectedKey]) {
                    updateCardDisplay(card, bucket[selectedKey]);
                } else {
                    updateCardDisplay(card, {
                        label: (rawPreferredKey || 'Période') + ' (0 fichier)',
                        total: 0,
                        total_brut: 0,
                        files: 0,
                        rows: 0
                    });
                }
            }

            cards.forEach(function (card) {
                let stats = {};
                try { stats = JSON.parse(card.dataset.stats || '{}'); } catch (e) {}

                const modeBtns = card.querySelectorAll('[data-cmode]');
                const selectEl = card.querySelector('[data-card-period-select]');
                let currentMode = 'all';

                modeBtns.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        currentMode = btn.dataset.cmode;
                        setCardMode(card, currentMode, null);
                    });
                });

                if (selectEl) {
                    selectEl.addEventListener('change', function () {
                        const activeBtn = card.querySelector('.card-mode-btn.active');
                        const activeMode = activeBtn ? activeBtn.dataset.cmode : 'all';
                        triggerCardSelect(card, stats, activeMode, selectEl.value, selectEl.value);
                    });
                }
            });

            /* 4. Filtre global de la page (synchronise les 3 cartes + la table d'historique) */
            const globalBar    = document.getElementById('globalPeriodBar');
            const globalTabs   = document.querySelectorAll('#globalModeTabs [data-gmode]');
            const globalSelect = document.getElementById('globalPeriodSelect');
            let globalPeriods  = { year: {}, month: {}, day: {} };
            let activeGlobalMode = 'all';
            let activeGlobalKey  = '';

            if (globalBar) {
                try { globalPeriods = JSON.parse(globalBar.dataset.globalPeriods || '{}'); } catch (e) {}
            }

            /* 5. Filtre par type + recherche + période sur les imports affichés */
            const rows    = document.querySelectorAll('#tbl-hist .hist-row');
            const search  = document.getElementById('search-hist');
            const pills   = document.querySelectorAll('#type-pills .pill');
            const noMatch = document.getElementById('no-match');
            let type = 'ALL';

            function applyHistoryFilter() {
                const q = search ? search.value.trim().toLowerCase() : '';
                let visible = 0;

                rows.forEach(function (r) {
                    const okType = type === 'ALL' || r.dataset.type === type;
                    const okText = r.textContent.toLowerCase().includes(q);
                    let okPeriod = true;

                    if (activeGlobalMode !== 'all' && activeGlobalKey) {
                        okPeriod = r.dataset[activeGlobalMode] === activeGlobalKey;
                    }

                    const show = okType && okText && okPeriod;
                    r.style.display = show ? '' : 'none';
                    if (show) visible++;
                });

                if (noMatch) noMatch.style.display = (rows.length && !visible) ? '' : 'none';
            }

            function syncGlobalMode(gmode) {
                activeGlobalMode = gmode;

                globalTabs.forEach(function (t) {
                    t.classList.toggle('active', t.dataset.gmode === gmode);
                });

                if (!globalSelect) return;

                if (gmode === 'all') {
                    globalSelect.hidden = true;
                    globalSelect.innerHTML = '';
                    activeGlobalKey = '';
                    cards.forEach(function (card) { setCardMode(card, 'all', null); });
                    applyHistoryFilter();
                    return;
                }

                const map = globalPeriods[gmode] || {};
                const keys = Object.keys(map);
                globalSelect.innerHTML = '';

                if (keys.length === 0) {
                    const opt = document.createElement('option');
                    opt.value = '';
                    opt.textContent = 'Aucune période disponible';
                    globalSelect.appendChild(opt);
                    globalSelect.hidden = false;
                    activeGlobalKey = '';
                    cards.forEach(function (card) { setCardMode(card, gmode, null); });
                    applyHistoryFilter();
                    return;
                }

                keys.forEach(function (k) {
                    const opt = document.createElement('option');
                    opt.value = k;
                    opt.textContent = map[k];
                    globalSelect.appendChild(opt);
                });

                activeGlobalKey = keys[0];
                globalSelect.value = activeGlobalKey;
                globalSelect.hidden = false;

                cards.forEach(function (card) {
                    setCardMode(card, gmode, activeGlobalKey);
                });

                applyHistoryFilter();
            }

            globalTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    syncGlobalMode(tab.dataset.gmode);
                });
            });

            if (globalSelect) {
                globalSelect.addEventListener('change', function () {
                    activeGlobalKey = globalSelect.value;
                    cards.forEach(function (card) {
                        setCardMode(card, activeGlobalMode, activeGlobalKey);
                    });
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

            /* 6. Bouton Importer : état de chargement */
            const form = document.getElementById('import-form');
            const btn = document.getElementById('btn-import');

            if (form && btn) {
                form.addEventListener('submit', function () {
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Import...';
                });
            }

            /* 7. Bouton « Total brut » : affiche / masque la valeur */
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

            /* 8. Subtle Royal Blue constellation particles */
            const canvas = document.getElementById('particles');
            if (!canvas || prefersReduced) return;

            const ctx = canvas.getContext('2d');
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            let width, height, particles = [], animationId;
            const mouse = { x: -9999, y: -9999, active: false };
            const MAX_PARTICLES = 44;
            const LINK_DISTANCE = 130 * dpr;
            const MOUSE_LINK = 155 * dpr;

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

                const target = Math.min(MAX_PARTICLES, Math.floor((window.innerWidth * window.innerHeight) * 0.000035));
                particles = Array.from({ length: target }, () => ({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    vx: (Math.random() - 0.5) * 0.24 * dpr,
                    vy: (Math.random() - 0.5) * 0.24 * dpr,
                    r: (Math.random() * 1.3 + 0.6) * dpr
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
                            ctx.strokeStyle = `rgba(30, 99, 233, ${(1 - dist / LINK_DISTANCE) * 0.13})`;
                            ctx.lineWidth = 1 * dpr;
                            ctx.beginPath();
                            ctx.moveTo(p1.x, p1.y);
                            ctx.lineTo(p2.x, p2.y);
                            ctx.stroke();
                        }
                    }

                    if (mouse.active) {
                        const mDist = Math.hypot(p1.x - mouse.x, p1.y - mouse.y);
                        if (mDist < MOUSE_LINK) {
                            ctx.strokeStyle = `rgba(37, 99, 235, ${(1 - mDist / MOUSE_LINK) * 0.22})`;
                            ctx.lineWidth = 1.1 * dpr;
                            ctx.beginPath();
                            ctx.moveTo(p1.x, p1.y);
                            ctx.lineTo(mouse.x, mouse.y);
                            ctx.stroke();
                        }
                    }

                    ctx.beginPath();
                    ctx.arc(p1.x, p1.y, p1.r, 0, Math.PI * 2);
                    ctx.fillStyle = 'rgba(30, 99, 233, 0.38)';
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