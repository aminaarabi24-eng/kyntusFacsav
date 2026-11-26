<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administration - {{ config('app.name') }}</title>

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
            --blue-50:  #f2f7ff;

            --ink-900: #0f1f3d;
            --ink-700: #34466b;
            --ink-500: #5a6b8f;
            --ink-400: #66779a;

            --line:        rgba(13, 99, 214, 0.16);
            --line-strong: rgba(13, 99, 214, 0.42);
        }

        * { box-sizing: border-box; }

        html, body {
            min-height: 100vh;
            background: #ffffff;
            color: var(--ink-900);
            font-family: 'Inter', 'Segoe UI', -apple-system, Tahoma, sans-serif;
            -webkit-font-smoothing: antialiased;
            position: relative;
            overflow-x: hidden;
        }

        /* ---------- FOND ANIMÉ ---------- */
        .aurora { position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; }

        .aurora::before, .aurora::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            filter: blur(110px);
            opacity: 0.38;
        }

        .aurora::before {
            width: 700px; height: 700px;
            background: radial-gradient(circle, #8cc0ff, transparent 70%);
            top: -250px; left: -250px;
            animation: aurora1 18s ease-in-out infinite alternate;
        }

        .aurora::after {
            width: 600px; height: 600px;
            background: radial-gradient(circle, #b9d8ff, transparent 70%);
            bottom: -200px; right: -200px;
            animation: aurora2 22s ease-in-out infinite alternate;
        }

        @keyframes aurora1 {
            0%   { transform: translate(0, 0) scale(1); }
            50%  { transform: translate(200px, 150px) scale(1.2); }
            100% { transform: translate(100px, 300px) scale(0.9); }
        }

        @keyframes aurora2 {
            0%   { transform: translate(0, 0) scale(1); }
            50%  { transform: translate(-180px, -120px) scale(1.15); }
            100% { transform: translate(-80px, -250px) scale(0.95); }
        }

        .grid-overlay {
            position: fixed; inset: 0; z-index: 1; pointer-events: none;
            background-image:
                linear-gradient(rgba(13, 99, 214, 0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(13, 99, 214, 0.07) 1px, transparent 1px);
            background-size: 60px 60px;
            mask-image: radial-gradient(circle at 50% 50%, black 30%, transparent 80%);
            -webkit-mask-image: radial-gradient(circle at 50% 50%, black 30%, transparent 80%);
        }

        .background-circles { position: fixed; inset: 0; overflow: hidden; z-index: 2; pointer-events: none; }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: var(--blue-400);
            box-shadow: 0 0 10px rgba(59, 149, 255, 0.55), 0 0 22px rgba(59, 149, 255, 0.25);
            animation: floatCircle linear infinite;
        }

        .circle:nth-child(1)  { width: 6px; height: 6px; left: 8%;  top: 20%; animation-duration: 12s; animation-delay: -3s; }
        .circle:nth-child(2)  { width: 4px; height: 4px; left: 18%; top: 75%; animation-duration: 17s; animation-delay: -8s; }
        .circle:nth-child(3)  { width: 8px; height: 8px; left: 28%; top: 15%; animation-duration: 20s; animation-delay: -10s; }
        .circle:nth-child(4)  { width: 5px; height: 5px; left: 38%; top: 85%; animation-duration: 14s; animation-delay: -5s; }
        .circle:nth-child(5)  { width: 6px; height: 6px; left: 48%; top: 10%; animation-duration: 18s; animation-delay: -7s; }
        .circle:nth-child(6)  { width: 4px; height: 4px; left: 58%; top: 80%; animation-duration: 15s; animation-delay: -4s; }
        .circle:nth-child(7)  { width: 7px; height: 7px; left: 68%; top: 25%; animation-duration: 22s; animation-delay: -12s; }
        .circle:nth-child(8)  { width: 5px; height: 5px; left: 78%; top: 70%; animation-duration: 16s; animation-delay: -6s; }
        .circle:nth-child(9)  { width: 9px; height: 9px; left: 88%; top: 15%; animation-duration: 19s; animation-delay: -9s; }
        .circle:nth-child(10) { width: 4px; height: 4px; left: 93%; top: 85%; animation-duration: 13s; animation-delay: -2s; }

        @keyframes floatCircle {
            0%   { transform: translate(0, 0) scale(1);            opacity: 0.2; }
            25%  { transform: translate(60px, -80px) scale(1.3);   opacity: 0.7; }
            50%  { transform: translate(-40px, -150px) scale(0.8); opacity: 0.35; }
            75%  { transform: translate(90px, -60px) scale(1.2);   opacity: 0.6; }
            100% { transform: translate(0, 0) scale(1);            opacity: 0.2; }
        }

        @keyframes riseIn {
            from { opacity: 0; transform: translateY(22px) scale(0.985); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes shimmer {
            from { background-position: 0% 0; }
            to   { background-position: 200% 0; }
        }

        /* ---------- NAVBAR ---------- */
        .navbar-custom {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid var(--line);
            box-shadow: 0 4px 24px rgba(13, 79, 179, 0.07);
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
            width: 40px; height: 40px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            box-shadow: 0 6px 18px rgba(13, 99, 214, 0.35);
            font-size: 18px;
            color: #fff;
        }

        .nav-right { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }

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
            transition: all 0.25s ease;
        }

        .btn-nav:hover { background: var(--blue-50); color: var(--blue-800); }

        .btn-nav.primary {
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            border-color: transparent;
            color: #fff;
            box-shadow: 0 10px 22px rgba(13, 99, 214, 0.32);
        }

        .btn-nav.primary:hover { color: #fff; transform: translateY(-1px); }

        .btn-logout {
            background: rgba(239, 68, 68, 0.07);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #c62828;
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.25s ease;
        }

        .btn-logout:hover { background: #dc2626; border-color: #dc2626; color: #fff; }

        /* ---------- PAGE ---------- */
        .main-wrap { padding-top: 32px; padding-bottom: 48px; position: relative; z-index: 10; }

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
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(24px) saturate(180%);
            box-shadow: 0 30px 70px rgba(13, 79, 179, 0.13), 0 0 0 1px rgba(255, 255, 255, 0.8) inset;
            overflow: hidden;
            animation: riseIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .hero-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--blue-700), var(--blue-400), var(--blue-700));
            background-size: 200% 100%;
            animation: shimmer 6s linear infinite;
        }

        .hero-icon {
            position: relative;
            width: 64px; height: 64px;
            flex-shrink: 0;
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 26px;
            color: #fff;
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            box-shadow: 0 14px 30px rgba(13, 99, 214, 0.35), 0 0 0 6px rgba(26, 122, 240, 0.10);
        }

        .hero-text { flex: 1; min-width: 260px; }

        .page-title {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin: 0 0 4px;
            background: linear-gradient(135deg, var(--blue-900), var(--blue-600));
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

        .mode-pill.sim  { background: #fffbeb; color: #92400e; border: 1px solid rgba(180, 83, 9, 0.35); }
        .mode-pill.live { background: #ecfdf5; color: #047857; border: 1px solid rgba(4, 120, 87, 0.3); }

        .mode-pill .dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: currentColor;
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.06);
        }

        /* Étapes */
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
            transition: all 0.3s ease;
        }

        .step .num-b {
            width: 30px; height: 30px;
            flex-shrink: 0;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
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
            box-shadow: 0 10px 24px rgba(13, 99, 214, 0.14);
        }

        .step.active .num-b {
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            border-color: transparent;
            color: #fff;
        }

        .step.active b { color: var(--blue-800); }

        .card-custom {
            position: relative;
            border: 1px solid var(--line);
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(24px) saturate(180%);
            box-shadow: 0 24px 60px rgba(13, 79, 179, 0.12);
            overflow: hidden;
            margin-bottom: 22px;
            animation: riseIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .card-body-pad { padding: 24px 26px; }

        .alert-modern {
            border-radius: 14px;
            font-size: 13px;
            padding: 12px 16px;
            margin-bottom: 20px;
            border: 1px solid rgba(220, 38, 38, 0.3);
            background: #fef2f2;
            color: #b91c1c;
        }

        .alert-ok {
            border-radius: 14px;
            font-size: 13px;
            padding: 14px 16px;
            border: 1px solid rgba(22, 163, 74, 0.35);
            background: #f0fdf4;
            color: #166534;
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
            box-shadow: 0 0 0 4px rgba(26, 122, 240, 0.14);
        }

        .file-input {
            height: 46px;
            padding: 10px 16px;
            border-radius: 50px;
            border: 1.5px solid var(--line);
            background-color: var(--blue-50);
            font-size: 12.5px;
        }

        .file-input:focus { border-color: var(--blue-500); box-shadow: 0 0 0 4px rgba(26, 122, 240, 0.14); }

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
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 10px 22px rgba(13, 99, 214, 0.3);
            transition: all 0.25s ease;
        }

        .btn-go:hover { transform: translateY(-1px); box-shadow: 0 14px 28px rgba(13, 99, 214, 0.4); }

        /* Bandeau résultat */
        .result-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            padding: 18px 22px;
        }

        .result-head .file-main { font-weight: 800; font-size: 15px; word-break: break-all; }
        .result-head .file-sub  { font-size: 12px; color: var(--ink-500); margin-top: 2px; }

        .btn-export {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 0 24px;
            height: 46px;
            border-radius: 50px;
            border: none;
            background: linear-gradient(135deg, #15803d, #4ade80);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 10px 22px rgba(22, 163, 74, 0.3);
            transition: all 0.25s ease;
        }

        .btn-gen {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 0 24px;
            height: 46px;
            border-radius: 50px;
            border: none;
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 10px 22px rgba(13, 99, 214, 0.3);
            transition: all 0.25s ease;
        }

        .btn-gen:hover { transform: translateY(-1px); box-shadow: 0 14px 28px rgba(13, 99, 214, 0.4); color: #fff; }

        .btn-export:disabled {
            background: #e5eaf5;
            color: var(--ink-400);
            box-shadow: none;
            cursor: not-allowed;
            transform: none;
        }

        /* Statistiques */
        .stat-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 18px;
            height: 100%;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 12px 30px rgba(13, 79, 179, 0.09);
            animation: riseIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
            transition: transform 0.25s ease;
        }

        .stat-card:hover { transform: translateY(-3px); }

        .stat-icon {
            width: 44px; height: 44px;
            flex-shrink: 0;
            border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            color: #fff;
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            box-shadow: 0 8px 18px rgba(13, 99, 214, 0.3);
        }

        .stat-icon.green { background: linear-gradient(135deg, #15803d, #4ade80); box-shadow: 0 8px 18px rgba(22, 163, 74, 0.3); }
        .stat-icon.red   { background: linear-gradient(135deg, #b91c1c, #f87171); box-shadow: 0 8px 18px rgba(220, 38, 38, 0.3); }

        .stat-value { font-size: 20px; font-weight: 800; line-height: 1.1; font-variant-numeric: tabular-nums; }
        .stat-label { font-size: 11.5px; color: var(--ink-500); font-weight: 600; margin-top: 2px; }

        /* Barre de progression RAS */
        .ras-bar {
            height: 10px;
            border-radius: 50px;
            background: #fee2e2;
            overflow: hidden;
        }

        .ras-bar > div {
            height: 100%;
            border-radius: 50px;
            background: linear-gradient(90deg, #15803d, #4ade80);
            transition: width 0.8s ease;
        }

        /* ---------- DATAGRID (aperçu du fichier Contestation) ---------- */
        .dg-card {
            position: relative;
            margin-bottom: 22px;
            border: 1px solid rgba(59, 149, 255, 0.28);
            border-radius: 24px;
            background:
                radial-gradient(circle at 0% 0%, rgba(26, 122, 240, 0.18), transparent 45%),
                linear-gradient(180deg, #0c1530 0%, #070d20 100%);
            box-shadow: 0 30px 70px rgba(7, 13, 32, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.03) inset;
            overflow: hidden;
            animation: riseIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
            color: #dbe7ff;
        }

        .dg-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            padding: 18px 22px;
            border-bottom: 1px solid rgba(59, 149, 255, 0.18);
        }

        .dg-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            color: #fff;
        }

        .dg-title i {
            width: 34px; height: 34px;
            border-radius: 11px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 15px;
            color: #fff;
            background: linear-gradient(135deg, #0b63d6, #3b95ff);
            box-shadow: 0 6px 16px rgba(26, 122, 240, 0.45);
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
            letter-spacing: 0.6px;
            text-transform: uppercase;
            border: 1px solid rgba(59, 149, 255, 0.4);
            background: rgba(26, 122, 240, 0.1);
            color: #6db3ff;
        }

        .dg-badge b { font-size: 14px; color: #8cc8ff; letter-spacing: 0; }

        .dg-badge .dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #3b95ff;
            box-shadow: 0 0 0 0 rgba(59, 149, 255, 0.7);
            animation: dgPulse 1.8s infinite;
        }

        @keyframes dgPulse {
            0%   { box-shadow: 0 0 0 0 rgba(59, 149, 255, 0.6); }
            70%  { box-shadow: 0 0 0 8px rgba(59, 149, 255, 0); }
            100% { box-shadow: 0 0 0 0 rgba(59, 149, 255, 0); }
        }

        .dg-search { position: relative; }

        .dg-search i {
            position: absolute;
            left: 12px; top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            color: #6f86b8;
            pointer-events: none;
        }

        .dg-search input {
            height: 36px;
            width: 230px;
            padding: 0 12px 0 32px;
            border-radius: 10px;
            border: 1px solid rgba(59, 149, 255, 0.28);
            background: rgba(255, 255, 255, 0.04);
            color: #dbe7ff;
            font-size: 12.5px;
            outline: none;
            transition: all 0.2s ease;
        }

        .dg-search input::placeholder { color: #6f86b8; }
        .dg-search input:focus { border-color: #3b95ff; box-shadow: 0 0 0 3px rgba(59, 149, 255, 0.2); }

        .dg-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 36px;
            padding: 0 16px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #15803d, #4ade80);
            color: #06210f;
            font-size: 12.5px;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(22, 163, 74, 0.35);
            transition: all 0.2s ease;
        }

        .dg-btn:hover { transform: translateY(-1px); color: #06210f; }

        .dg-scroll { max-height: 560px; overflow: auto; }

        .dg-scroll::-webkit-scrollbar { width: 8px; height: 8px; }
        .dg-scroll::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.03); }
        .dg-scroll::-webkit-scrollbar-thumb { background: rgba(59, 149, 255, 0.4); border-radius: 10px; }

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
            border-bottom: 1px solid rgba(59, 149, 255, 0.22);
            white-space: nowrap;
        }

        .dg-table thead tr:first-child th {
            top: 0;
            text-align: center;
            font-size: 10.5px;
            letter-spacing: 1.4px;
        }

        .dg-table thead tr:nth-child(2) th { top: 38px; }

        .dg-table th.g-orange { color: #ffb27a; background: #2a1810; border-bottom-color: rgba(233, 113, 50, 0.5); }
        .dg-table th.g-blue   { color: #7fd0f0; background: #0c2536; border-bottom-color: rgba(21, 160, 210, 0.5); }

        .dg-table td {
            padding: 13px 16px;
            font-size: 13px;
            color: #dbe7ff;
            border-bottom: 1px solid rgba(59, 149, 255, 0.10);
            vertical-align: middle;
            white-space: nowrap;
        }

        .dg-table tbody tr { transition: background 0.15s ease; }
        .dg-table tbody tr:hover { background: rgba(59, 149, 255, 0.08); }
        .dg-table tbody tr:last-child td { border-bottom: none; }

        .dg-num { text-align: right; font-variant-numeric: tabular-nums; font-family: Consolas, 'Courier New', monospace; }
        .dg-orange { background: rgba(233, 113, 50, 0.06); }
        .dg-blue   { background: rgba(21, 160, 210, 0.06); }

        .dg-ep {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 12px;
            border-radius: 9px;
            border: 1px solid rgba(59, 149, 255, 0.45);
            background: rgba(26, 122, 240, 0.1);
            color: #cfe3ff;
            font-family: Consolas, 'Courier New', monospace;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.3px;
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
            letter-spacing: 0.4px;
        }

        .dg-pill.amber { color: #fbbf24; background: rgba(251, 191, 36, 0.10); border: 1px solid rgba(251, 191, 36, 0.5); }
        .dg-pill.cyan  { color: #67e8f9; background: rgba(103, 232, 249, 0.08); border: 1px solid rgba(103, 232, 249, 0.4); }
        .dg-pill.muted { color: #8aa4d8; background: rgba(138, 164, 216, 0.08); border: 1px solid rgba(138, 164, 216, 0.3); }

        .dg-diff { font-weight: 800; padding: 3px 10px; border-radius: 8px; font-family: Consolas, 'Courier New', monospace; }
        .dg-diff.neg  { color: #fca5a5; background: rgba(248, 113, 113, 0.12); }
        .dg-diff.pos  { color: #7dd3fc; background: rgba(56, 189, 248, 0.12); }
        .dg-diff.zero { color: #86efac; background: rgba(74, 222, 128, 0.10); }

        .dg-table th.g-pink   { color: #f0b3ea; background: #2a1327; border-bottom-color: rgba(240, 150, 230, 0.45); }
        .dg-table th.g-manual { color: #b6c3e0; background: #141f3d; }
        .dg-table th.g-diff   { color: #fde68a; background: #2a2410; border-bottom-color: rgba(251, 191, 36, 0.5); }

        .dg-chk { display: inline-block; min-width: 34px; text-align: center; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 800; }
        .dg-chk.ok  { color: #86efac; background: rgba(74, 222, 128, 0.10); }
        .dg-chk.ko  { color: #fca5a5; background: rgba(248, 113, 113, 0.14); }
        .dg-chk.na  { color: #8aa4d8; background: rgba(138, 164, 216, 0.10); }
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

        .dg-empty i { display: block; margin-bottom: 12px; font-size: 30px; color: #3b95ff; opacity: 0.7; }
        .dg-empty b { color: #cfe3ff; }

        .dg-badge.idle { color: #8aa4d8; border-color: rgba(138, 164, 216, 0.35); background: rgba(138, 164, 216, 0.08); }
        .dg-badge.idle .dot { background: #8aa4d8; animation: none; box-shadow: none; }

        .dg-btn:disabled { background: rgba(255, 255, 255, 0.08); color: #6f86b8; box-shadow: none; cursor: not-allowed; transform: none; }

        .dg-foot {
            padding: 12px 22px;
            font-size: 12px;
            color: #8aa4d8;
            border-top: 1px solid rgba(59, 149, 255, 0.18);
        }

        #loading-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.9);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            backdrop-filter: blur(8px);
        }

        #loading-overlay .spinner-border {
            width: 3.5rem; height: 3.5rem;
            color: var(--blue-600) !important;
            margin-bottom: 18px;
        }

        #loading-overlay h6 { color: var(--blue-900); font-weight: 800; }

        @media (max-width: 768px) {
            .navbar-custom { padding: 10px 16px !important; }
            .page-title { font-size: 21px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }

        .len-input {
            width: 120px;
            height: 36px;
            padding: 0 12px;
            border-radius: 10px;
            border: 1px solid rgba(59, 149, 255, 0.45);
            background: rgba(26, 122, 240, 0.08);
            color: #eaf2ff;
            font-family: Consolas, 'Courier New', monospace;
            font-size: 13px;
            text-align: right;
        }

        .len-input:focus { outline: none; border-color: #5aa8ff; box-shadow: 0 0 0 3px rgba(59, 149, 255, 0.25); }
        .len-input.saved { border-color: rgba(74, 222, 128, 0.55); background: rgba(74, 222, 128, 0.08); }

        .dg-table th.g-yellow { color: #fde68a; background: #2a2410; border-bottom-color: rgba(251, 191, 36, 0.5); }

        .seg { display: inline-flex; border: 1px solid rgba(59, 149, 255, 0.35); border-radius: 50px; overflow: hidden; }
        .seg button {
            border: none; background: transparent; color: #8aa4d8;
            padding: 7px 14px; font-size: 12px; font-weight: 700; white-space: nowrap;
        }
        .seg button b { margin-left: 4px; color: #cfe3ff; }
        .seg button:hover { background: rgba(59, 149, 255, 0.12); }
        .seg button.active { background: linear-gradient(135deg, #0b4fb3, #3b95ff); color: #fff; }
        .seg button.active b { color: #fff; }

        .link-soft { color: var(--blue-600); font-weight: 700; font-size: 12.5px; text-decoration: none; }
        .link-soft:hover { text-decoration: underline; }
        .link-danger { background: none; border: none; padding: 0; color: #ef4444; font-weight: 700; font-size: 12.5px; }

        .field {
            width: 100%;
            height: 46px;
            padding: 0 16px;
            border-radius: 50px;
            border: 1.5px solid var(--line);
            background-color: var(--blue-50);
            font-size: 13px;
            color: var(--ink-900);
        }

        .field:focus { outline: none; border-color: var(--blue-500); box-shadow: 0 0 0 4px rgba(26, 122, 240, 0.14); }

        .field-row { position: relative; }
        .field-row .gen {
            position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
            border: none; background: var(--blue-100); color: var(--blue-700);
            border-radius: 50px; padding: 5px 12px; font-size: 11px; font-weight: 700;
        }

        .mini-field {
            height: 34px; padding: 0 12px; border-radius: 10px;
            border: 1px solid rgba(59, 149, 255, 0.45);
            background: rgba(26, 122, 240, 0.08); color: #eaf2ff; font-size: 12px; width: 150px;
        }

        .mini-field:focus { outline: none; border-color: #5aa8ff; }
        select.mini-field { width: 130px; }
        select.mini-field option { color: #0f1f3d; }

        .mini-btn {
            height: 34px; padding: 0 12px; border-radius: 10px; border: 1px solid rgba(59, 149, 255, 0.45);
            background: transparent; color: #cfe3ff; font-size: 12px; font-weight: 700; white-space: nowrap;
        }

        .mini-btn:hover { background: rgba(59, 149, 255, 0.15); }
        .mini-btn.danger { color: #fca5a5; border-color: rgba(248, 113, 113, 0.5); }
        .mini-btn.danger:hover { background: rgba(248, 113, 113, 0.15); }

        .act { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .act form { display: flex; gap: 6px; margin: 0; }
        .dg-pill.green { color: #86efac; background: rgba(74, 222, 128, 0.10); border: 1px solid rgba(74, 222, 128, 0.45); }
        .dg-pill.red   { color: #fca5a5; background: rgba(248, 113, 113, 0.10); border: 1px solid rgba(248, 113, 113, 0.45); }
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
        <h6>Enregistrement...</h6>
    </div>

    <nav class="navbar navbar-custom">
        <div class="container-fluid">

            <span class="navbar-brand">
                <div class="brand-icon"><i class="fa-solid fa-file-excel"></i></div>
                Gestion des Factures SAV
            </span>

            <div class="nav-right">
                <a href="{{ route('home') }}" class="btn-nav">
                    <i class="fa-solid fa-gears"></i> Traitement
                </a>

                <a href="{{ route('archive.index') }}" class="btn-nav">
                    <i class="fa-solid fa-box-archive"></i> Archive
                </a>

                <a href="{{ route('eps.check') }}" class="btn-nav">
                    <i class="fa-solid fa-magnifying-glass-dollar"></i> Vérification EP
                </a>

                <a href="{{ route('eps.export') }}" class="btn-nav">
                    <i class="fa-solid fa-file-import"></i> Vérification (Export)
                </a>

                <a href="{{ route('eps.enrich') }}" class="btn-nav">
                    <i class="fa-solid fa-table-list"></i> Complétion Contestation
                </a>

                <a href="{{ route('b2b.index') }}" class="btn-nav">
                    <i class="fa-solid fa-building"></i> Facture B2B
                </a>

                <a href="{{ route('admin.users') }}" class="btn-nav primary">
                    <i class="fa-solid fa-user-shield"></i> Admin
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
            <div class="hero-icon"><i class="fa-solid fa-user-shield"></i></div>

            <div class="hero-text">
                <h1 class="page-title">Administration</h1>
                <p class="page-sub">
                    Créez les profils des utilisateurs (nom d'utilisateur + mot de passe),
                    choisissez leur rôle et activez ou désactivez leur accès.
                </p>
            </div>
        </div>

        @if(session('error'))
            <div class="alert-modern">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert-ok mb-4">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-modern">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ $errors->first() }}
            </div>
        @endif

        <!-- CRÉER UN UTILISATEUR -->
        <div class="card-custom">
            <div class="card-body-pad">

                <form id="user-form" action="{{ route('admin.users.store') }}" method="POST" class="row g-3 align-items-end" autocomplete="off">
                    @csrf

                    <div class="col-md-3">
                        <label class="form-label"><i class="fa-solid fa-user me-1"></i> Nom d'utilisateur</label>
                        <input type="text" name="username" class="field" value="{{ old('username') }}"
                               placeholder="ex. mohamed.a" required minlength="3" maxlength="60" autocomplete="off">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label"><i class="fa-solid fa-key me-1"></i> Mot de passe</label>
                        <div class="field-row">
                            <input type="text" name="password" id="new-password" class="field"
                                   placeholder="8 caractères minimum" required minlength="8" autocomplete="new-password">
                            <button type="button" class="gen" id="gen-btn">Générer</button>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label"><i class="fa-solid fa-user-shield me-1"></i> Rôle</label>
                        <select name="role" class="field">
                            <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>Utilisateur</option>
                            <option value="manager" {{ old('role') === 'manager' ? 'selected' : '' }}>Manager</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn-go">
                            <i class="fa-solid fa-user-plus"></i> Créer le profil
                        </button>
                    </div>
                </form>

                <p class="form-note">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Notez le mot de passe avant de créer le profil : il est enregistré chiffré et ne pourra plus être affiché
                    (vous pourrez seulement le réinitialiser).
                </p>

            </div>
        </div>

        <!-- LISTE -->
        <div class="dg-card">

            <div class="dg-head">
                <h2 class="dg-title"><i class="fa-solid fa-users"></i> Utilisateurs</h2>

                <div class="dg-badges">
                    <div class="dg-search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" data-filter="#tbl-users" placeholder="Rechercher…">
                    </div>

                    <span class="dg-badge"><span class="dot"></span> {{ $users->count() }} compte(s)</span>
                </div>
            </div>

            <div class="dg-scroll">
                <table class="dg-table" id="tbl-users">
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                            <th>Dernière connexion</th>
                            <th>Créé le</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $u)
                            @php $me = $u->id === $meId; @endphp
                            <tr>
                                <td>
                                    <span class="dg-ep"><i class="fa-solid fa-user"></i>{{ $u->username ?? '— (sans nom)' }}</span>
                                    @if($me)
                                        <span class="dg-pill cyan ms-2">Vous</span>
                                    @endif
                                </td>

                                <td>
                                    @if($u->role === 'admin')
                                        <span class="dg-pill amber">ADMIN</span>
                                    @elseif($u->role === 'manager')
                                        <span class="dg-pill cyan">MANAGER</span>
                                    @else
                                        <span class="dg-pill muted">UTILISATEUR</span>
                                    @endif
                                </td>

                                <td>
                                    @if($u->is_active)
                                        <span class="dg-pill green">ACTIF</span>
                                    @else
                                        <span class="dg-pill red">DÉSACTIVÉ</span>
                                    @endif
                                </td>

                                <td>{{ $u->last_login_at ? $u->last_login_at->format('d/m/Y H:i') : 'Jamais' }}</td>
                                <td>{{ $u->created_at ? $u->created_at->format('d/m/Y') : '' }}</td>

                                <td>
                                    <div class="act">

                                        @unless($me)
                                            <form action="{{ route('admin.users.role', $u) }}" method="POST">
                                                @csrf
                                                <select name="role" class="mini-field" onchange="this.form.submit()">
                                                    <option value="user" {{ $u->role === 'user' ? 'selected' : '' }}>Utilisateur</option>
                                                    <option value="manager" {{ $u->role === 'manager' ? 'selected' : '' }}>Manager</option>
                                                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                                </select>
                                            </form>

                                            <form action="{{ route('admin.users.toggle', $u) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="mini-btn">
                                                    {{ $u->is_active ? 'Désactiver' : 'Activer' }}
                                                </button>
                                            </form>
                                        @endunless

                                        <form action="{{ route('admin.users.password', $u) }}" method="POST" autocomplete="off">
                                            @csrf
                                            <input type="text" name="password" class="mini-field" placeholder="Nouveau mot de passe"
                                                   minlength="8" required autocomplete="new-password">
                                            <button type="submit" class="mini-btn"><i class="fa-solid fa-key"></i></button>
                                        </form>

                                        @unless($me)
                                            <form action="{{ route('admin.users.destroy', $u) }}" method="POST"
                                                  onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="mini-btn danger"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        @endunless

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="dg-empty">
                                        <i class="fa-solid fa-users"></i>
                                        <b>Aucun utilisateur.</b>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="dg-foot">
                Un utilisateur désactivé ou supprimé est déconnecté dès sa prochaine action.
                Vous ne pouvez pas modifier votre propre rôle, ni désactiver ou supprimer votre compte.
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        (function () {
            // Recherche dans le tableau
            document.querySelectorAll('input[data-filter]').forEach(function (input) {
                input.addEventListener('input', function () {
                    const q = input.value.trim().toLowerCase();
                    document.querySelectorAll(input.dataset.filter + ' tbody tr').forEach(function (tr) {
                        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
                    });
                });
            });

            // Générateur de mot de passe
            const gen = document.getElementById('gen-btn');

            if (gen) {
                gen.addEventListener('click', function () {
                    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
                    const buf = new Uint32Array(12);
                    crypto.getRandomValues(buf);
                    document.getElementById('new-password').value =
                        Array.from(buf, function (n) { return chars[n % chars.length]; }).join('');
                });
            }
        })();
    </script>

</body>
</html>