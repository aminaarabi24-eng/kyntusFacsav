<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Vérification des EP (Export) - {{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --blue-900: #0b2a6f;
            --blue-800: #0a3d91;
            --blue-700: #0b4fb3;
            --blue-600: #0d63d6;
            --blue-500: #1a7af0;
            --blue-400: #3b95ff;
            --blue-100: #e4efff;
            --blue-50: #f2f7ff;

            --ink-900: #0f1f3d;
            --ink-700: #34466b;
            --ink-500: #5a6b8f;
            --ink-400: #66779a;

            --line: rgba(13, 99, 214, 0.16);
            --line-strong: rgba(13, 99, 214, 0.42);
        }

        * { box-sizing: border-box; }

        html, body {
            min-height: 100vh;
            background: #fff;
            color: var(--ink-900);
            font-family: 'Inter', 'Segoe UI', -apple-system, Tahoma, sans-serif;
            -webkit-font-smoothing: antialiased;
            position: relative;
            overflow-x: hidden;
        }

        .aurora {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .aurora::before, .aurora::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            filter: blur(110px);
            opacity: .38;
        }

        .aurora::before {
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, #8cc0ff, transparent 70%);
            top: -250px;
            left: -250px;
            animation: aurora1 18s ease-in-out infinite alternate;
        }

        .aurora::after {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, #b9d8ff, transparent 70%);
            bottom: -200px;
            right: -200px;
            animation: aurora2 22s ease-in-out infinite alternate;
        }

        @keyframes aurora1 {
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(200px, 150px) scale(1.2); }
            100% { transform: translate(100px, 300px) scale(.9); }
        }

        @keyframes aurora2 {
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(-180px, -120px) scale(1.15); }
            100% { transform: translate(-80px, -250px) scale(.95); }
        }

        .grid-overlay {
            position: fixed;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(13, 99, 214, .07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(13, 99, 214, .07) 1px, transparent 1px);
            background-size: 60px 60px;
            mask-image: radial-gradient(circle at 50% 50%, black 30%, transparent 80%);
            -webkit-mask-image: radial-gradient(circle at 50% 50%, black 30%, transparent 80%);
        }

        .background-circles {
            position: fixed;
            inset: 0;
            overflow: hidden;
            z-index: 2;
            pointer-events: none;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: var(--blue-400);
            box-shadow: 0 0 10px rgba(59,149,255,.55), 0 0 22px rgba(59,149,255,.25);
            animation: floatCircle linear infinite;
        }

        .circle:nth-child(1) { width: 6px; height: 6px; left: 8%; top: 20%; animation-duration: 12s; animation-delay: -3s; }
        .circle:nth-child(2) { width: 4px; height: 4px; left: 18%; top: 75%; animation-duration: 17s; animation-delay: -8s; }
        .circle:nth-child(3) { width: 8px; height: 8px; left: 28%; top: 15%; animation-duration: 20s; animation-delay: -10s; }
        .circle:nth-child(4) { width: 5px; height: 5px; left: 38%; top: 85%; animation-duration: 14s; animation-delay: -5s; }
        .circle:nth-child(5) { width: 6px; height: 6px; left: 48%; top: 10%; animation-duration: 18s; animation-delay: -7s; }
        .circle:nth-child(6) { width: 4px; height: 4px; left: 58%; top: 80%; animation-duration: 15s; animation-delay: -4s; }
        .circle:nth-child(7) { width: 7px; height: 7px; left: 68%; top: 25%; animation-duration: 22s; animation-delay: -12s; }
        .circle:nth-child(8) { width: 5px; height: 5px; left: 78%; top: 70%; animation-duration: 16s; animation-delay: -6s; }
        .circle:nth-child(9) { width: 9px; height: 9px; left: 88%; top: 15%; animation-duration: 19s; animation-delay: -9s; }
        .circle:nth-child(10) { width: 4px; height: 4px; left: 93%; top: 85%; animation-duration: 13s; animation-delay: -2s; }

        @keyframes floatCircle {
            0% { transform: translate(0, 0) scale(1); opacity: .2; }
            25% { transform: translate(60px, -80px) scale(1.3); opacity: .7; }
            50% { transform: translate(-40px, -150px) scale(.8); opacity: .35; }
            75% { transform: translate(90px, -60px) scale(1.2); opacity: .6; }
            100% { transform: translate(0, 0) scale(1); opacity: .2; }
        }

        @keyframes riseIn {
            from { opacity: 0; transform: translateY(22px) scale(.985); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes shimmer {
            from { background-position: 0% 0; }
            to { background-position: 200% 0; }
        }

        .navbar-custom {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255,255,255,.85);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid var(--line);
            box-shadow: 0 4px 24px rgba(13,79,179,.07);
            padding: 12px 24px !important;
        }

        .navbar-brand {
            color: var(--blue-800) !important;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg,var(--blue-700),var(--blue-400));
            box-shadow: 0 6px 18px rgba(13,99,214,.35);
            font-size: 18px;
            color: #fff;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-nav {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 50px;
            border: 1px solid var(--line-strong);
            background: #fff;
            color: var(--blue-700);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all .25s ease;
        }

        .btn-nav:hover { background: var(--blue-50); color: var(--blue-800); }

        .btn-nav.primary {
            background: linear-gradient(135deg,var(--blue-700),var(--blue-400));
            border-color: transparent;
            color: #fff;
            box-shadow: 0 10px 22px rgba(13,99,214,.32);
        }

        .btn-nav.primary:hover { color: #fff; transform: translateY(-1px); }

        .btn-logout {
            background: rgba(239,68,68,.07);
            border: 1px solid rgba(239,68,68,.35);
            color: #c62828;
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all .25s ease;
        }

        .btn-logout:hover { background: #dc2626; border-color: #dc2626; color: #fff; }

        .main-wrap {
            padding-top: 32px;
            padding-bottom: 48px;
            position: relative;
            z-index: 10;
        }

        .hero-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
            padding: 26px 28px;
            margin-bottom: 22px;
            border: 1px solid var(--line);
            border-radius: 28px;
            background: rgba(255,255,255,.94);
            backdrop-filter: blur(24px) saturate(180%);
            box-shadow: 0 30px 70px rgba(13,79,179,.13), 0 0 0 1px rgba(255,255,255,.8) inset;
            overflow: hidden;
            animation: riseIn .7s cubic-bezier(.16,1,.3,1) both;
        }

        .hero-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg,var(--blue-700),var(--blue-400),var(--blue-700));
            background-size: 200% 100%;
            animation: shimmer 6s linear infinite;
        }

        .hero-icon {
            position: relative;
            width: 64px;
            height: 64px;
            flex-shrink: 0;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #fff;
            background: linear-gradient(135deg,var(--blue-700),var(--blue-400));
            box-shadow: 0 14px 30px rgba(13,99,214,.35), 0 0 0 6px rgba(26,122,240,.10);
        }

        .hero-text { flex: 1; min-width: 260px; }

        .page-title {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -.5px;
            margin: 0 0 4px;
            background: linear-gradient(135deg,var(--blue-900),var(--blue-600));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-sub { color: var(--ink-500); font-size: 13px; margin: 0; }

        .mode-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            margin-top: 10px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
        }

        .mode-pill.live {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid rgba(4,120,87,.3);
        }

        .steps { display: flex; gap: 10px; flex-wrap: wrap; width: 100%; }

        .step {
            flex: 1;
            min-width: 200px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: var(--blue-50);
            color: var(--ink-400);
            transition: all .3s ease;
        }

        .step .num-b {
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
            background: #fff;
            border: 1.5px solid var(--line-strong);
            color: var(--blue-600);
        }

        .step b { display: block; font-size: 12.5px; color: var(--ink-700); }
        .step span { font-size: 11.5px; }

        .step.active {
            background: #fff;
            border-color: var(--blue-500);
            box-shadow: 0 10px 24px rgba(13,99,214,.14);
        }

        .step.active .num-b {
            background: linear-gradient(135deg,var(--blue-700),var(--blue-400));
            border-color: transparent;
            color: #fff;
        }

        .step.active b { color: var(--blue-800); }

        .card-custom {
            position: relative;
            border: 1px solid var(--line);
            border-radius: 24px;
            background: rgba(255,255,255,.95);
            backdrop-filter: blur(24px) saturate(180%);
            box-shadow: 0 24px 60px rgba(13,79,179,.12);
            overflow: hidden;
            margin-bottom: 22px;
            animation: riseIn .7s cubic-bezier(.16,1,.3,1) both;
        }

        .card-body-pad { padding: 24px 26px; }

        .alert-modern {
            border-radius: 14px;
            font-size: 13px;
            padding: 12px 16px;
            margin-bottom: 20px;
            border: 1px solid rgba(220,38,38,.3);
            background: #fef2f2;
            color: #b91c1c;
        }

        .form-label { font-size: 12px; font-weight: 700; color: var(--ink-700); }

        .form-select {
            height: 46px;
            border-radius: 50px;
            border: 1.5px solid var(--line);
            background-color: var(--blue-50);
            font-size: 13px;
            padding-left: 18px;
        }

        .form-select:focus {
            border-color: var(--blue-500);
            box-shadow: 0 0 0 4px rgba(26,122,240,.14);
        }

        .file-input {
            height: 46px;
            padding: 10px 16px;
            border-radius: 50px;
            border: 1.5px solid var(--line);
            background-color: var(--blue-50);
            font-size: 12.5px;
        }

        .file-input:focus {
            border-color: var(--blue-500);
            box-shadow: 0 0 0 4px rgba(26,122,240,.14);
        }

        .form-note { margin: 14px 4px 0; font-size: 12px; color: var(--ink-500); }

        .btn-go {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            height: 46px;
            border-radius: 50px;
            border: none;
            background: linear-gradient(135deg,var(--blue-700),var(--blue-400));
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 10px 22px rgba(13,99,214,.3);
            transition: all .25s ease;
        }

        .btn-go:hover { transform: translateY(-1px); box-shadow: 0 14px 28px rgba(13,99,214,.4); }

        .result-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            padding: 18px 22px;
        }

        .result-head .file-main { font-weight: 800; font-size: 15px; word-break: break-all; }
        .result-head .file-sub { font-size: 12px; color: var(--ink-500); margin-top: 2px; }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 18px;
            height: 100%;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: rgba(255,255,255,.95);
            box-shadow: 0 12px 30px rgba(13,79,179,.09);
            animation: riseIn .6s cubic-bezier(.16,1,.3,1) both;
            transition: transform .25s ease;
        }

        .stat-card:hover { transform: translateY(-3px); }

        .stat-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #fff;
            background: linear-gradient(135deg,var(--blue-700),var(--blue-400));
            box-shadow: 0 8px 18px rgba(13,99,214,.3);
        }

        .stat-icon.green {
            background: linear-gradient(135deg,#15803d,#4ade80);
            box-shadow: 0 8px 18px rgba(22,163,74,.3);
        }

        .stat-icon.red {
            background: linear-gradient(135deg,#b91c1c,#f87171);
            box-shadow: 0 8px 18px rgba(220,38,38,.3);
        }

        .stat-value { font-size: 20px; font-weight: 800; line-height: 1.1; font-variant-numeric: tabular-nums; }
        .stat-label { font-size: 11.5px; color: var(--ink-500); font-weight: 600; margin-top: 2px; }

        .ras-bar { height: 10px; border-radius: 50px; background: #fee2e2; overflow: hidden; }

        .ras-bar > div {
            height: 100%;
            border-radius: 50px;
            background: linear-gradient(90deg,#15803d,#4ade80);
            transition: width .8s ease;
        }

        .dg-card {
            position: relative;
            margin-bottom: 22px;
            border: 1px solid rgba(59,149,255,.28);
            border-radius: 24px;
            background:
                radial-gradient(circle at 0% 0%, rgba(26,122,240,.18), transparent 45%),
                linear-gradient(180deg,#0c1530 0%,#070d20 100%);
            box-shadow: 0 30px 70px rgba(7,13,32,.45), 0 0 0 1px rgba(255,255,255,.03) inset;
            overflow: hidden;
            animation: riseIn .7s cubic-bezier(.16,1,.3,1) both;
            color: #dbe7ff;
        }

        .dg-toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            padding: 14px 22px;
            border-bottom: 1px solid rgba(59,149,255,.18);
            background: #0f1b38;
        }

        .dg-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            padding: 18px 22px;
            border-bottom: 1px solid rgba(59,149,255,.18);
        }

        .dg-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #fff;
        }

        .dg-title i {
            width: 34px;
            height: 34px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            color: #fff;
            background: linear-gradient(135deg,#0b63d6,#3b95ff);
            box-shadow: 0 6px 16px rgba(26,122,240,.45);
        }

        .dg-badges { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

        .dg-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: .6px;
            text-transform: uppercase;
            border: 1px solid rgba(59,149,255,.4);
            background: rgba(26,122,240,.1);
            color: #6db3ff;
        }

        .dg-badge b { font-size: 14px; color: #8cc8ff; letter-spacing: 0; }

        .dg-badge .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #3b95ff;
            box-shadow: 0 0 0 0 rgba(59,149,255,.7);
            animation: dgPulse 1.8s infinite;
        }

        @keyframes dgPulse {
            0% { box-shadow: 0 0 0 0 rgba(59,149,255,.6); }
            70% { box-shadow: 0 0 0 8px rgba(59,149,255,0); }
            100% { box-shadow: 0 0 0 0 rgba(59,149,255,0); }
        }

        .dg-search { position: relative; flex: 1; min-width: 200px; }

        .dg-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            color: #6f86b8;
            pointer-events: none;
        }

        .dg-search input {
            width: 100%;
            height: 36px;
            padding: 0 12px 0 32px;
            border-radius: 10px;
            border: 1px solid rgba(59,149,255,.28);
            background: rgba(255,255,255,.04);
            color: #dbe7ff;
            font-size: 12.5px;
            outline: none;
            transition: all .2s ease;
        }

        .dg-search input::placeholder { color: #6f86b8; }
        .dg-search input:focus { border-color: #3b95ff; box-shadow: 0 0 0 3px rgba(59,149,255,.2); }

        .dg-select {
            height: 36px;
            border-radius: 10px;
            border: 1px solid rgba(59,149,255,.45);
            background: rgba(26,122,240,.1);
            color: #cfe3ff;
            font-size: 12.5px;
            font-weight: 600;
            padding: 0 30px 0 12px;
            outline: none;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23cfe3ff' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
        }

        .dg-select:focus { border-color: #3b95ff; box-shadow: 0 0 0 3px rgba(59,149,255,.2); }
        .dg-select option { background: #0c1530; color: #dbe7ff; }

        .dg-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 36px;
            padding: 0 16px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg,#15803d,#4ade80);
            color: #06210f;
            font-size: 12.5px;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(22,163,74,.35);
            transition: all .2s ease;
        }

        .dg-btn:hover { transform: translateY(-1px); color: #06210f; }

        .dg-scroll { max-height: 560px; overflow: auto; }

        .dg-scroll::-webkit-scrollbar { width: 8px; height: 8px; }
        .dg-scroll::-webkit-scrollbar-track { background: rgba(255,255,255,.03); }
        .dg-scroll::-webkit-scrollbar-thumb { background: rgba(59,149,255,.4); border-radius: 10px; }

        .dg-table { width: 100%; border-collapse: separate; border-spacing: 0; margin: 0; }

        .dg-table th {
            position: sticky;
            top: 0;
            z-index: 2;
            padding: 13px 16px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #8aa4d8;
            background: #0d1833;
            border-bottom: 1px solid rgba(59,149,255,.22);
            white-space: nowrap;
        }

        .dg-table thead tr:first-child th {
            top: 0;
            text-align: center;
            font-size: 10.5px;
            letter-spacing: 1.4px;
        }

        .dg-table thead tr:nth-child(2) th { top: 38px; }

        .dg-table th.g-orange { color: #ffb27a; background: #2a1810; border-bottom-color: rgba(233,113,50,.5); }
        .dg-table th.g-blue { color: #7fd0f0; background: #0c2536; border-bottom-color: rgba(21,160,210,.5); }

        .dg-table td {
            padding: 13px 16px;
            font-size: 13px;
            color: #dbe7ff;
            border-bottom: 1px solid rgba(59,149,255,.10);
            vertical-align: middle;
            white-space: nowrap;
        }

        .dg-table tbody tr { transition: background .15s ease; }
        .dg-table tbody tr:hover { background: rgba(59,149,255,.08); }
        .dg-table tbody tr:last-child td { border-bottom: none; }

        .dg-num {
            text-align: right;
            font-variant-numeric: tabular-nums;
            font-family: Consolas,'Courier New',monospace;
        }

        .dg-orange { background: rgba(233,113,50,.06); }
        .dg-blue { background: rgba(21,160,210,.06); }

        .dg-ep {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 12px;
            border-radius: 9px;
            border: 1px solid rgba(59,149,255,.45);
            background: rgba(26,122,240,.1);
            color: #cfe3ff;
            font-family: Consolas,'Courier New',monospace;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .dg-ep i { font-size: 11px; color: #5aa8ff; }

        .dg-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .4px;
        }

        .dg-pill.amber { color: #fbbf24; background: rgba(251,191,36,.10); border: 1px solid rgba(251,191,36,.5); }
        .dg-pill.cyan { color: #67e8f9; background: rgba(103,232,249,.08); border: 1px solid rgba(103,232,249,.4); }
        .dg-pill.muted { color: #8aa4d8; background: rgba(138,164,216,.08); border: 1px solid rgba(138,164,216,.3); }

        .dg-diff {
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 8px;
            font-family: Consolas,'Courier New',monospace;
        }

        .dg-diff.neg { color: #fca5a5; background: rgba(248,113,113,.12); }
        .dg-diff.pos { color: #7dd3fc; background: rgba(56,189,248,.12); }
        .dg-diff.zero { color: #86efac; background: rgba(74,222,128,.10); }

        .dg-table th.g-pink { color: #f0b3ea; background: #2a1327; border-bottom-color: rgba(240,150,230,.45); }
        .dg-table th.g-manual { color: #b6c3e0; background: #141f3d; }
        .dg-table th.g-diff { color: #fde68a; background: #2a2410; border-bottom-color: rgba(251,191,36,.5); }

        .dg-chk {
            display: inline-block;
            min-width: 34px;
            text-align: center;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 800;
        }

        .dg-chk.ok { color: #86efac; background: rgba(74,222,128,.10); }
        .dg-chk.ko { color: #fca5a5; background: rgba(248,113,113,.14); }
        .dg-chk.na { color: #8aa4d8; background: rgba(138,164,216,.10); }
        .dg-chk.txt { color: #dbe7ff; background: transparent; font-weight: 600; }

        .dg-empty {
            position: sticky;
            left: 0;
            width: min(calc(100vw - 120px), 1100px);
            padding: 46px 0;
            text-align: center;
            color: #8aa4d8;
            font-size: 13px;
        }

        .dg-empty i {
            display: block;
            margin-bottom: 12px;
            font-size: 30px;
            color: #3b95ff;
            opacity: .7;
        }

        .dg-empty b { color: #cfe3ff; }

        .dg-badge.idle {
            color: #8aa4d8;
            border-color: rgba(138,164,216,.35);
            background: rgba(138,164,216,.08);
        }

        .dg-badge.idle .dot { background: #8aa4d8; animation: none; box-shadow: none; }

        .dg-foot {
            padding: 12px 22px;
            font-size: 12px;
            color: #8aa4d8;
            border-top: 1px solid rgba(59,149,255,.18);
        }

        #loading-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(255,255,255,.9);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            backdrop-filter: blur(8px);
        }

        #loading-overlay .spinner-border {
            width: 3.5rem;
            height: 3.5rem;
            color: var(--blue-600) !important;
            margin-bottom: 18px;
        }

        #loading-overlay h6 { color: var(--blue-900); font-weight: 800; }

        @media (max-width: 768px) {
            .navbar-custom { padding: 10px 16px !important; }
            .page-title { font-size: 21px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }

        /* Choix de la source de la facture */
        .src-switch {
            display: inline-flex;
            gap: 4px;
            padding: 4px;
            border: 1px solid #d0d7de;
            border-radius: 999px;
            background: #f6f8fa;
        }

        .src-opt {
            margin: 0;
            cursor: pointer;
        }

        .src-opt input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .src-opt span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            color: #57606a;
            transition: all .15s;
        }

        .src-opt input:checked + span {
            background: #0d6efd;
            color: #fff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .2);
        }

        .upload-note {
            margin-top: 6px;
            font-size: 12px;
            color: #57606a;
        }
    </style>
</head>

<body class="d-flex flex-column">

    <div class="aurora"></div>
    <div class="grid-overlay"></div>

    <div class="background-circles">
        <span class="circle"></span><span class="circle"></span><span class="circle"></span>
        <span class="circle"></span><span class="circle"></span><span class="circle"></span>
        <span class="circle"></span><span class="circle"></span><span class="circle"></span>
        <span class="circle"></span>
    </div>

    <div id="loading-overlay">
        <div class="spinner-border" role="status"></div>
        <h6>Vérification des EP et génération du fichier Excel en cours...</h6>
    </div>

    <nav class="navbar navbar-custom">
        <div class="container-fluid">

            <span class="navbar-brand">
                <div class="brand-icon"><i class="fa-solid fa-file-excel"></i></div>
                Gestion des Factures SAV
            </span>

            <div class="nav-right">
                <a href="{{ route('home') }}" class="btn-nav">
                    <i class="fa-solid fa-house"></i> Accueil
                </a>
                <a href="{{ route('factures.index') }}" class="btn-nav">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                    Traitement
                </a>
                <a href="{{ route('archive.index') }}" class="btn-nav">
                    <i class="fa-solid fa-box-archive"></i> Archive
                </a>

                <a href="{{ route('eps.check') }}" class="btn-nav">
                    <i class="fa-solid fa-magnifying-glass-dollar"></i> Vérification EP
                </a>

                <a href="{{ route('eps.export') }}" class="btn-nav primary">
                    <i class="fa-solid fa-file-import"></i> Vérification (Export)
                </a>

                <a href="{{ route('eps.enrich') }}" class="btn-nav">
                    <i class="fa-solid fa-table-list"></i> Complétion Contestation
                </a>

                <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                    </button>
                </form>
            </div>

        </div>
    </nav>

    <div class="container main-wrap">

        <div class="hero-card">

            <div class="hero-icon"><i class="fa-solid fa-magnifying-glass-dollar"></i></div>

            <div class="hero-text">
                <h1 class="page-title">Vérification des EP · Export</h1>

                <p class="page-sub">
                    Importez le fichier <b>d'export Excel</b> de l'autre plateforme :
                    il est comparé à votre facture, EP par EP.
                    Seuls les EP à l'état <b>« En attente validation partenaire »</b>
                    sont pris en compte.
                </p>

                <span class="mode-pill live">
                    <i class="fa-solid fa-file-excel"></i>
                    Source : fichier d'export importé (sans API)
                </span>
            </div>

            <div class="steps">

                <div class="step active">
                    <div class="num-b">1</div>
                    <div>
                        <b>Facture + export</b>
                        <span>Facture archivée et fichier Excel importé</span>
                    </div>
                </div>

                <div class="step {{ $result ? 'active' : '' }}">
                    <div class="num-b">2</div>
                    <div>
                        <b>Comparer</b>
                        <span>EP par EP avec l'export</span>
                    </div>
                </div>

                <div class="step {{ $generated ? 'active' : '' }}">
                    <div class="num-b">3</div>
                    <div>
                        <b>Télécharger</b>
                        <span>Fichier Contestation Excel prêt</span>
                    </div>
                </div>

            </div>
        </div>

        @if(session('error'))
            <div class="alert-modern">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-modern">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <!-- FORMULAIRE DE VÉRIFICATION -->
        <div class="card-custom">
            <div class="card-body-pad">

                <form
                    id="check-form"
                    action="{{ route('eps.export.run') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="row g-3 align-items-end"
                >
                    @csrf

                    @php $srcVal = old('source', $source ?? 'archive'); @endphp

                    <div class="col-12">
                        <div class="src-switch" role="radiogroup" aria-label="Source de la facture">
                            <label class="src-opt">
                                <input type="radio" name="source" value="archive" {{ $srcVal !== 'upload' ? 'checked' : '' }}>
                                <span><i class="fa-solid fa-box-archive"></i> Facture de la plateforme</span>
                            </label>
                            <label class="src-opt">
                                <input type="radio" name="source" value="upload" {{ $srcVal === 'upload' ? 'checked' : '' }}>
                                <span><i class="fa-solid fa-upload"></i> Importer ma facture (Excel)</span>
                            </label>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div id="src-archive" @if($srcVal === 'upload') hidden @endif>
                            <label class="form-label">
                                <i class="fa-solid fa-file-invoice me-1"></i>
                                Facture à vérifier
                            </label>

                        <select name="facture_id" class="form-select" @if($srcVal !== 'upload') required @endif>
                            <option value="">— Choisir une facture archivée —</option>

                            @foreach($factures as $f)
                                <option
                                    value="{{ $f->id }}"
                                    {{ (string) old('facture_id', $selected) === (string) $f->id ? 'selected' : '' }}
                                >
                                    {{ $f->created_at->format('d/m/Y H:i') }}
                                    · {{ $f->mode_label }}
                                    · {{ number_format($f->rows_count, 0, ',', ' ') }} ligne(s)
                                    · {{ $f->file_name }}
                                </option>
                            @endforeach
                        </select>
                        </div>

                        <div id="src-upload" @if($srcVal !== 'upload') hidden @endif>
                            <label class="form-label">
                                <i class="fa-solid fa-file-excel me-1"></i>
                                Ma facture (Excel .xlsx)
                            </label>

                            <input
                                type="file"
                                name="invoice_file"
                                class="form-control file-input"
                                accept=".xlsx"
                            >

                            @if(!empty($invoiceToken))
                                <input type="hidden" name="invoice_token" value="{{ $invoiceToken }}">
                                <input type="hidden" name="invoice_name" value="{{ $invoiceName }}">
                                <div class="upload-note">
                                    <i class="fa-solid fa-paperclip me-1"></i>
                                    Facture en cours : {{ $invoiceName }}
                                    (laissez vide pour la réutiliser)
                                </div>
                            @else
                                <div class="upload-note">
                                    Colonnes attendues : CODE_INTER, INSTALLATION, SUPPORT, DEPLACEMENT, TOTAL.
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="fa-solid fa-file-import me-1"></i>
                            Fichier d'export (Excel)
                        </label>

                        <input
                            type="file"
                            name="export_file"
                            class="form-control file-input"
                            accept=".xlsx"
                        >
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn-go" id="btn-check">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            Vérifier
                        </button>
                    </div>

                </form>

                <p class="form-note">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Choisissez une facture déjà présente dans la plateforme ou importez
                    directement votre fichier Excel depuis votre ordinateur.
                    Le dernier export importé pour une facture est conservé.
                    Après avoir cliqué sur « Vérifier », la comparaison est effectuée
                    et le fichier Contestation Excel est généré automatiquement.
                    Vous pouvez réimporter un nouveau fichier uniquement si l'export a changé.
                </p>

            </div>
        </div>

        @if($result)

            @php
                $pctRas = $result['nb_total'] > 0
                    ? round($result['nb_ras'] / $result['nb_total'] * 100)
                    : 0;
            @endphp

            <!-- RÉSULTAT DE LA COMPARAISON -->
            <div class="card-custom">

                <div class="result-head">

                    <div>
                        <div class="file-main">
                            <i class="fa-solid fa-file-excel me-2" style="color: var(--blue-600);"></i>
                            {{ $facture->file_name }}
                        </div>

                        <div class="file-sub">
                            {{ $facture->mode_label }}
                            · {{ $facture->created_at->format('d/m/Y H:i') }}
                            · {{ number_format($result['nb_total'], 0, ',', ' ') }} EP analysés

                            @if(($result['ignores'] ?? 0) > 0)
                                ·
                                <span style="color:#b45309;">
                                    {{ number_format($result['ignores'], 0, ',', ' ') }}
                                    EP ignorés (absents de l'export ou pas « En attente validation partenaire »)
                                </span>
                            @endif
                        </div>
                    </div>

                </div>

                <div class="px-4 pb-4">
                    <div
                        class="d-flex justify-content-between mb-1"
                        style="font-size:12px; font-weight:700; color:var(--ink-500);"
                    >
                        <span>{{ $pctRas }} % d'EP « RAS »</span>
                        <span>{{ $result['nb_verifier'] }} à vérifier</span>
                    </div>

                    <div class="ras-bar">
                        <div style="width: {{ $pctRas }}%;"></div>
                    </div>
                </div>

            </div>

            <!-- TOTAUX -->
            <div class="row g-3 mb-4">

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fa-solid fa-euro-sign"></i>
                        </div>
                        <div>
                            <div class="stat-value">
                                {{ number_format($result['total_mine'], 2, ',', ' ') }} €
                            </div>
                            <div class="stat-label">Total de notre facture</div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fa-solid fa-scale-balanced"></i>
                        </div>
                        <div>
                            <div class="stat-value">
                                {{ number_format($result['total_other'], 2, ',', ' ') }} €
                            </div>
                            <div class="stat-label">Total autre plateforme</div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div>
                            <div class="stat-value">{{ $result['nb_ras'] }}</div>
                            <div class="stat-label">
                                EP « RAS » sur {{ $result['nb_total'] }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon red">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <div>
                            <div class="stat-value">{{ $result['nb_verifier'] }}</div>
                            <div class="stat-label">
                                EP à vérifier
                                @if($result['introuvable'] > 0)
                                    (dont {{ $result['introuvable'] }} introuvable(s))
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        @endif

        <!-- APERÇU DU FICHIER CONTESTATION -->
        @php
            $fmt = fn ($v) => $v === null
                ? '—'
                : number_format($v, 2, ',', ' ');

            $manualCols = [
                'Commentaire KYNTUS',
                'Action',
                'Injection',
                'NB JO',
                'Analyse photo',
                'Analyse GRT RACC & SAV',
                'Suivi RPRS RACC',
                'NOK COMPLEXE',
                'NOK POST RET',
                'Pblm acces',
                'KX'
            ];

            $checkCols = [
                'C04_CCR',
                'C09_KO_PRECEDENT_REPRISE',
                'C01_TICKET',
                'C02_ENCHAINEMENT',
                'C03_TYPE_PBO',
                'C05_DOUBLON',
                'C06_TYPE_INTER',
                'C07_FRAIS',
                'C08_GARANTIE',
                'C10_TIRAGES',
                'C11_SUPPORT',
                'commentairePhotos',
                'sousCategorieControlePhoto',
                'KX'
            ];

            $nbCols = 4 + 4 + 4 + 1 + count($manualCols) + count($checkCols);
        @endphp

        <div class="dg-card" id="contestation">

            <div class="dg-head">

                <h2 class="dg-title">
                    <i class="fa-solid fa-database"></i>
                    Fichier Contestation
                </h2>

                <div class="dg-badges">

                    @if($generated)
                        <span class="dg-badge">
                            <span class="dot"></span>
                            Fichier prêt
                        </span>
                    @elseif($result)
                        <span class="dg-badge idle">
                            <span class="dot"></span>
                            Fichier non généré
                        </span>
                    @else
                        <span class="dg-badge idle">
                            <span class="dot"></span>
                            En attente
                        </span>
                    @endif

                    <span class="dg-badge">
                        <b id="record-count">
                            {{ $preview ? number_format($preview['total'], 0, ',', ' ') : 0 }}
                        </b>
                        records
                    </span>

                    @if($generated)
                        <form
                            action="{{ route('eps.export.download') }}"
                            method="POST"
                            class="m-0"
                        >
                            @csrf

                            @if(($source ?? 'archive') === 'upload')
                                <input type="hidden" name="source" value="upload">
                                <input type="hidden" name="invoice_token" value="{{ $invoiceToken }}">
                            @else
                                <input type="hidden" name="source" value="archive">
                                <input type="hidden" name="facture_id" value="{{ $selected }}">
                            @endif

                            <button type="submit" class="dg-btn">
                                <i class="fa-solid fa-file-arrow-down"></i>
                                Télécharger Excel
                            </button>
                        </form>
                    @endif

                </div>
            </div>

            <!-- FILTRES -->
            <div class="dg-toolbar">

                <div class="dg-search">
                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        id="search-ep"
                        placeholder="Recherche globale (EP, texte, commentaire)..."
                    >
                </div>

                <select id="filter-anomalie" class="dg-select">
                    <option value="all" {{ ($anomalieFilter ?? 'all') === 'all' ? 'selected' : '' }}>
                        Tout afficher
                    </option>

                    <option value="anomaly" {{ ($anomalieFilter ?? 'all') === 'anomaly' ? 'selected' : '' }}>
                        Avec anomalie (NOK)
                    </option>

                    <option value="ras" {{ ($anomalieFilter ?? 'all') === 'ras' ? 'selected' : '' }}>
                        Sans anomalie (RAS)
                    </option>
                </select>

            </div>

            <!-- TABLEAU -->
            <div class="dg-scroll">

                <table class="dg-table" id="tbl-contestation">

                    <thead>
                        <tr>
                            <th colspan="4">&nbsp;</th>
                            <th colspan="4" class="g-orange">Autre plateforme</th>
                            <th colspan="4" class="g-blue">Notre facture</th>
                            <th class="g-diff">&nbsp;</th>
                            <th colspan="{{ count($manualCols) }}" class="g-manual">À compléter</th>
                            <th colspan="{{ count($checkCols) }}" class="g-pink">Contrôles</th>
                        </tr>

                        <tr>
                            <th>idIntervention</th>
                            <th>Version</th>
                            <th>État</th>
                            <th>Commentaire</th>

                            <th class="g-orange">Anomalie</th>
                            <th class="text-end g-orange">Installation</th>
                            <th class="text-end g-orange">Déplacement</th>
                            <th class="text-end g-orange">Total</th>

                            <th class="text-end g-blue">Installation</th>
                            <th class="text-end g-blue">Support</th>
                            <th class="text-end g-blue">Déplacement</th>
                            <th class="text-end g-blue">Total</th>

                            <th class="text-end g-diff">Diff</th>

                            @foreach($manualCols as $c)
                                <th class="g-manual">{{ $c }}</th>
                            @endforeach

                            @foreach($checkCols as $c)
                                <th class="g-pink">{{ $c }}</th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>

                        @if($preview && !empty($preview['rows']))

                            @foreach($preview['rows'] as $r)

                                @php
                                    $o = $r['other'] ?? [];
                                    $anomalie = strtoupper(trim((string) ($r['anomalie'] ?? '')));
                                    $etat = (string) ($r['etat'] ?? '');
                                @endphp

                                <tr
                                    class="ep-row"
                                    data-anomalie="{{ $anomalie }}"
                                >

                                    <td>
                                        <span class="dg-ep">
                                            <i class="fa-regular fa-circle-dot"></i>
                                            {{ $r['code'] ?? '' }}
                                        </span>
                                    </td>

                                    <td></td>

                                    <td>
                                        @if($etat !== '')
                                            <span class="dg-pill {{ str_contains(strtoupper($etat), 'ATTENTE') ? 'amber' : 'cyan' }}">
                                                <i class="fa-regular fa-clock"></i>
                                                {{ $etat }}
                                            </span>
                                        @else
                                            <span class="dg-pill muted">—</span>
                                        @endif
                                    </td>

                                    <td>{{ $o['commentaire'] ?? '' }}</td>

                                    <td class="dg-orange">
                                        @if($anomalie !== '')
                                            <span class="dg-chk {{ $anomalie === 'RAS' ? 'ok' : 'ko' }}">
                                                {{ $anomalie }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="dg-num dg-orange">{{ $fmt($r['o_inst'] ?? null) }}</td>
                                    <td class="dg-num dg-orange">{{ $fmt($r['o_dep'] ?? null) }}</td>
                                    <td class="dg-num dg-orange">
                                        <b>{{ $fmt($r['o_total'] ?? null) }}</b>
                                    </td>

                                    <td class="dg-num dg-blue">{{ $fmt($r['b_inst'] ?? null) }}</td>
                                    <td class="dg-num dg-blue">{{ $fmt($r['b_sup'] ?? null) }}</td>
                                    <td class="dg-num dg-blue">{{ $fmt($r['b_dep'] ?? null) }}</td>
                                    <td class="dg-num dg-blue">
                                        <b>{{ $fmt($r['b_total'] ?? null) }}</b>
                                    </td>

                                    <td class="dg-num">
                                        @if(($r['diff'] ?? null) === null)
                                            —
                                        @elseif(abs($r['diff']) < 0.005)
                                            <span class="dg-diff zero">0,00</span>
                                        @elseif($r['diff'] < 0)
                                            <span class="dg-diff neg">{{ $fmt($r['diff']) }}</span>
                                        @else
                                            <span class="dg-diff pos">+{{ $fmt($r['diff']) }}</span>
                                        @endif
                                    </td>

                                    @foreach($manualCols as $c)
                                        <td></td>
                                    @endforeach

                                    @foreach($checkCols as $c)

                                        @php
                                            $v = $r['checks'][$c] ?? null;
                                            $u = strtoupper(trim((string) $v));

                                            $cls = $u === 'OK'
                                                ? 'ok'
                                                : (
                                                    $u === 'KO' || str_starts_with($u, 'NOK')
                                                        ? 'ko'
                                                        : ($u === 'NA' ? 'na' : 'txt')
                                                );
                                        @endphp

                                        <td>
                                            @if($v !== null && $v !== '')
                                                <span class="dg-chk {{ $cls }}">
                                                    {{ $v }}
                                                </span>
                                            @endif
                                        </td>

                                    @endforeach

                                </tr>

                            @endforeach

                        @else

                            <tr>
                                <td colspan="{{ $nbCols }}">
                                    <div class="dg-empty">
                                        <i class="fa-solid fa-table-list"></i>

                                        Aucune donnée pour le moment.<br>

                                        Choisissez une facture, importez l'export Excel
                                        puis cliquez sur <b>Vérifier</b>.<br>

                                        Le fichier Contestation Excel sera généré automatiquement
                                        après la comparaison.
                                    </div>
                                </td>
                            </tr>

                        @endif

                    </tbody>
                </table>
            </div>

            @if($preview && $preview['total'] > $preview['limit'])
                <div class="dg-foot">
                    Aperçu limité aux
                    {{ number_format($preview['limit'], 0, ',', ' ') }}
                    premières lignes sur
                    {{ number_format($preview['total'], 0, ',', ' ') }}.
                    Le fichier téléchargé contient toutes les lignes.
                </div>
            @endif

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        (function () {

            // Overlay pendant la vérification et la génération automatique
            const overlay = document.getElementById('loading-overlay');
            const checkForm = document.getElementById('check-form');
            const checkButton = document.getElementById('btn-check');

            if (checkForm && overlay) {
                checkForm.addEventListener('submit', function () {
                    overlay.style.display = 'flex';

                    if (checkButton) {
                        checkButton.disabled = true;
                        checkButton.innerHTML =
                            '<i class="fa-solid fa-spinner fa-spin"></i> Vérification en cours...';
                    }
                });
            }

            // Descendre vers le tableau après une comparaison
            const preview = document.getElementById('contestation');

            @if($result)
                if (preview) {
                    setTimeout(function () {
                        preview.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }, 150);
                }
            @endif

            // Recherche et filtrage
            const searchInput = document.getElementById('search-ep');
            const filterSelect = document.getElementById('filter-anomalie');
            const recordCount = document.getElementById('record-count');

            const tableRows = document.querySelectorAll(
                '#tbl-contestation tbody .ep-row'
            );

            function applyFilters() {

                const searchTerm = searchInput
                    ? searchInput.value.trim().toLowerCase()
                    : '';

                const filterType = filterSelect
                    ? filterSelect.value
                    : 'all';

                let visibleCount = 0;

                tableRows.forEach(function (row) {

                    const textContent = row.textContent.toLowerCase();
                    const matchSearch = textContent.includes(searchTerm);

                    const anomalieValue = (
                        row.getAttribute('data-anomalie') || ''
                    ).trim().toUpperCase();

                    let matchAnomalie = true;

                    if (filterType === 'anomaly') {
                        matchAnomalie =
                            anomalieValue !== '' && anomalieValue !== 'RAS';
                    } else if (filterType === 'ras') {
                        matchAnomalie = anomalieValue === 'RAS';
                    }

                    if (matchSearch && matchAnomalie) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                if (recordCount) {
                    recordCount.textContent =
                        new Intl.NumberFormat('fr-FR').format(visibleCount);
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', applyFilters);
            }

            if (filterSelect) {
                filterSelect.addEventListener('change', applyFilters);
            }

            if (tableRows.length > 0) {
                applyFilters();
            }

        })();

        // Choix de la source de la facture (archive / import)
        (function () {
            const radios = document.querySelectorAll('input[name="source"]');
            const boxArchive = document.getElementById('src-archive');
            const boxUpload = document.getElementById('src-upload');

            if (!radios.length || !boxArchive || !boxUpload) return;

            function apply() {
                const upload = document.querySelector('input[name="source"]:checked').value === 'upload';

                boxArchive.hidden = upload;
                boxUpload.hidden = !upload;

                boxArchive.querySelectorAll('select').forEach(function (el) {
                    el.disabled = upload;
                    el.required = !upload;
                });

                boxUpload.querySelectorAll('input').forEach(function (el) {
                    el.disabled = !upload;
                });
            }

            radios.forEach(function (r) { r.addEventListener('change', apply); });
            apply();
        })();
    </script>

</body>
</html>