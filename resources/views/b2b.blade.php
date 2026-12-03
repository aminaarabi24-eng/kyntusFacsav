<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Facture B2B RACC {{ ucfirst($societe ?? 'kyntus') }} - {{ config('app.name') }}</title>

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

        .soc-switch { display: inline-flex; gap: 4px; padding: 4px; margin-top: 12px; border-radius: 50px; background: var(--blue-50); border: 1px solid var(--line); }
        .soc-switch a { display: inline-flex; align-items: center; gap: 8px; padding: 8px 20px; border-radius: 50px; font-size: 13px; font-weight: 700; color: var(--ink-500); text-decoration: none; transition: all 0.25s ease; }
        .soc-switch a:hover { color: var(--blue-700); }
        .soc-switch a.on-kyntus { background: linear-gradient(135deg, #1e40af, #3b82f6); color: #fff; box-shadow: 0 8px 18px rgba(30, 64, 175, 0.32); }
        .soc-switch a.on-tesseo { background: linear-gradient(135deg, #0f766e, #14b8a6); color: #fff; box-shadow: 0 8px 18px rgba(15, 118, 110, 0.32); }
        .soc-badge { display: inline-flex; align-items: center; gap: 8px; padding: 6px 16px; margin-top: 12px; border-radius: 50px; font-size: 12.5px; font-weight: 800; color: #fff; }
        .soc-badge.kyntus { background: linear-gradient(135deg, #1e40af, #3b82f6); }
        .soc-badge.tesseo { background: linear-gradient(135deg, #0f766e, #14b8a6); }

        .link-soft { color: var(--blue-600); font-weight: 700; font-size: 12.5px; text-decoration: none; }
        .link-soft:hover { text-decoration: underline; }
        .link-danger { background: none; border: none; padding: 0; color: #ef4444; font-weight: 700; font-size: 12.5px; }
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
        <h6>Traitement en cours...</h6>
    </div>

    <nav class="navbar navbar-custom">
        <div class="container-fluid">

            <span class="navbar-brand">
                <div class="brand-icon"><i class="fa-solid fa-file-excel"></i></div>
                Gestion des Factures SAV
            </span>

            <div class="nav-right">

                {{-- Bouton Accueil --}}
                <a href="{{ route('home') }}" class="btn-nav">
                    <i class="fa-solid fa-house"></i> Accueil
                </a>

                {{-- Boutons B2B RACC / B2B SAV --}}
                @include('b2b-nav', ['active' => 'racc'])

            </div>

        </div>
    </nav>

    <div class="container main-wrap">

        <!-- EN-TÊTE + ÉTAPES -->
        <div class="hero-card">

            <div class="hero-icon"><i class="fa-solid fa-building"></i></div>

            <div class="hero-text">
                <h1 class="page-title">Facture B2B RACC · {{ ucfirst($societe) }}</h1>
                <p class="page-sub">
                    Importez les exports <b>Tecno</b>, <b>Code clôture</b> et <b>Métrage</b> : les EP sont fusionnés,
                    puis les EP <b>« TERMINEE_OK »</b> sans métrage sont à compléter ici.
                </p>

                @if($batch)
                    <span class="soc-badge {{ $societe }}"><i class="fa-solid fa-building"></i> {{ ucfirst($societe) }}</span>
                @else
                    <div class="soc-switch">
                        <a href="{{ route('b2b.racc', ['societe' => 'kyntus']) }}" class="{{ $societe === 'kyntus' ? 'on-kyntus' : '' }}">
                            <i class="fa-solid fa-building"></i> Kyntus
                        </a>
                        <a href="{{ route('b2b.racc', ['societe' => 'tesseo']) }}" class="{{ $societe === 'tesseo' ? 'on-tesseo' : '' }}">
                            <i class="fa-solid fa-city"></i> Tesseo
                        </a>
                    </div>
                @endif
            </div>

            <div class="steps">
                <div class="step active">
                    <div class="num-b">1</div>
                    <div><b>Importer</b><span>Tecno, Code clôture, Métrage</span></div>
                </div>

                <div class="step {{ $batch ? 'active' : '' }}">
                    <div class="num-b">2</div>
                    <div><b>Compléter les métrages</b><span>EP sans longueur</span></div>
                </div>

                <div class="step {{ $batch && $batch->hasFacture() ? 'active' : '' }}">
                    <div class="num-b">3</div>
                    <div><b>Générer la facture</b><span>Exports Projet/VTT, T13 et calcul</span></div>
                </div>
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

        <!-- FORMULAIRE D'IMPORT -->
        <div class="card-custom">
            <div class="card-body-pad">

                <form id="import-form" action="{{ route('b2b.store') }}" method="POST" enctype="multipart/form-data" class="row g-3 align-items-end">
                    @csrf
                    <input type="hidden" name="societe" value="{{ $societe }}">

                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="fa-solid fa-file-excel me-1"></i> 1. Export Tecno
                        </label>
                        <input type="file" name="tecno" class="form-control file-input" accept=".xlsx,.xls,.csv,.txt" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="fa-solid fa-file-excel me-1"></i> 2. Export Intitulés code clôture
                        </label>
                        <input type="file" name="cloture" class="form-control file-input" accept=".xlsx,.xls,.csv,.txt" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="fa-solid fa-file-excel me-1"></i> 3. Export Métrage
                        </label>
                        <input type="file" name="metrage" class="form-control file-input" accept=".xlsx,.xls,.csv,.txt" required>
                    </div>

                    <div class="col-12 col-md-4 offset-md-8">
                        <button type="submit" class="btn-go">
                            <i class="fa-solid fa-diagram-project"></i> Importer et fusionner
                        </button>
                    </div>
                </form>

                <p class="form-note">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Formats acceptés : Excel (.xlsx, .xls) et CSV (.csv, .txt). Les EP sont reliés par leur numéro EPS. Un métrage « NA » ou absent est considéré comme manquant.
                </p>

            </div>
        </div>

        @if($batch)

            @php
                $pct = $stats['needs'] > 0 ? round($stats['filled'] / $stats['needs'] * 100) : 100;
            @endphp

            <!-- BANDEAU DU TRAITEMENT -->
            <div class="card-custom mb-4">
                <div class="result-head">
                    <div>
                        <div class="file-main">
                            <i class="fa-solid fa-layer-group me-2" style="color: var(--blue-600);"></i>
                            Traitement du {{ $batch->created_at->format('d/m/Y H:i') }}
                        </div>
                        <div class="file-sub">
                            {{ $batch->tecno_name }} · {{ $batch->cloture_name }} · {{ $batch->metrage_name }}
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div style="min-width: 220px;">
                            <div class="file-sub mb-1">
                                {{ $stats['filled'] }} / {{ $stats['needs'] }} métrage(s) renseigné(s) · {{ $pct }}%
                            </div>
                            <div class="ras-bar"><div style="width: {{ $pct }}%;"></div></div>
                        </div>

                        @if($batch->hasFacture())
                            <a href="{{ route('b2b.download', $batch) }}" class="btn-export" style="text-decoration:none;">
                                <i class="fa-solid fa-file-arrow-down"></i> Télécharger la facture
                            </a>
                        @else
                            <button type="button" class="btn-export" disabled title="Importez d'abord les exports Projet/VTT et T13 (étape 3 ci-dessous)">
                                <i class="fa-solid fa-file-arrow-down"></i> Télécharger la facture
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- STATISTIQUES -->
            <div class="row g-3 mb-4">

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-list-check"></i></div>
                        <div>
                            <div class="stat-value">{{ number_format($stats['total'], 0, ',', ' ') }}</div>
                            <div class="stat-label">EP importés</div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="fa-solid fa-circle-check"></i></div>
                        <div>
                            <div class="stat-value">{{ number_format($stats['ok'], 0, ',', ' ') }}</div>
                            <div class="stat-label">TERMINEE_OK ({{ number_format($stats['nok'], 0, ',', ' ') }} NOK)</div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-ruler"></i></div>
                        <div>
                            <div class="stat-value">{{ number_format($stats['needs'], 0, ',', ' ') }}</div>
                            <div class="stat-label">EP à métrer</div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-hourglass-half"></i></div>
                        <div>
                            <div class="stat-value">{{ number_format($stats['missing'], 0, ',', ' ') }}</div>
                            <div class="stat-label">Métrages manquants</div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ÉTAPE 3 : PROJET/VTT + T13 -> FACTURE -->
            <div class="card-custom">
                <div class="card-body-pad">

                    <div class="file-main mb-1" style="font-weight:800;">
                        <i class="fa-solid fa-calculator me-2" style="color: var(--blue-600);"></i>
                        3. Générer la facture {{ ucfirst($societe) }}
                    </div>

                    <p class="form-note mt-0 mb-3">
                        <i class="fa-solid fa-circle-info me-1"></i>
                        Un seul fichier avec les colonnes : <b>ID Externe</b>, <b>Projet</b>, <b>Visite Technique</b>,
                        <b>T14 – Récupération équipement</b>, <b>T13 – Logistique installateur</b>.
                    </p>

                    @if($stats['missing'] > 0)
                        <p class="form-note" style="color:#b45309;">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i>
                            Saisissez d'abord les {{ $stats['missing'] }} métrage(s) manquant(s) (tableau ci-dessous).
                        </p>
                    @endif

                    <form id="facture-form" action="{{ route('b2b.facture', $batch) }}" method="POST" enctype="multipart/form-data" class="row g-3 align-items-end">
                        @csrf

                        <div class="col-md-8">
                            <label class="form-label"><i class="fa-solid fa-file-excel me-1"></i> Export Projet / VTT / T13</label>
                            <input type="file" name="export_ep" class="form-control file-input" accept=".xlsx,.xls,.csv,.txt"
                                   {{ $batch->projet_name ? '' : 'required' }}>
                        </div>

                        <div class="col-md-4">
                            <button type="submit" class="btn-go" {{ $stats['missing'] > 0 ? 'disabled' : '' }}>
                                <i class="fa-solid fa-calculator"></i>
                                {{ $batch->projet_name ? 'Recalculer la facture' : 'Calculer la facture' }}
                            </button>
                        </div>
                    </form>

                    @if($batch->projet_name)
                        <p class="form-note">
                            <i class="fa-solid fa-circle-info me-1"></i>
                            Export déjà importé : {{ $batch->projet_name }}.
                            Laissez les champs vides pour recalculer avec ces fichiers (par exemple après avoir modifié un métrage).
                        </p>
                    @endif

                    @if(!empty($facture))
                        <div class="row g-3 mt-2">
                            <div class="col-6 col-lg-3">
                                <div class="stat-card">
                                    <div class="stat-icon green"><i class="fa-solid fa-euro-sign"></i></div>
                                    <div>
                                        <div class="stat-value">{{ number_format($facture['total'], 2, ',', ' ') }} €</div>
                                        <div class="stat-label">Total facture ({{ number_format($facture['nb_total'], 0, ',', ' ') }} ligne(s) facturée(s))</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-lg-3">
                                <div class="stat-card">
                                    <div class="stat-icon red"><i class="fa-solid fa-rotate-left"></i></div>
                                    <div>
                                        <div class="stat-value">{{ number_format($facture['racc_ko'], 0, ',', ' ') }}</div>
                                        <div class="stat-label">RACC_KO (doublons)</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-lg-3">
                                <div class="stat-card">
                                    <div class="stat-icon"><i class="fa-solid fa-eye"></i></div>
                                    <div>
                                        <div class="stat-value">{{ number_format($facture['previsite'], 0, ',', ' ') }}</div>
                                        <div class="stat-label">PREVISITE</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-lg-3">
                                <div class="stat-card">
                                    <div class="stat-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                                    <div>
                                        <div class="stat-value">{{ number_format($facture['support'], 0, ',', ' ') }} · {{ number_format($facture['pose'], 0, ',', ' ') }}</div>
                                        <div class="stat-label">Support · POSE_EQPT</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>

            <!-- EP SANS MÉTRAGE / FACTURE COMPLÈTE -->
            @php
                $full = $batch->hasFacture();
                $list = $full ? $lines : $missing;
                $m    = fn ($v) => (float) $v == 0 ? '–' : number_format((float) $v, 2, ',', ' ');
                $flag = function ($v) {
                    if ($v === null) return '<span class="dg-chk na">N/A</span>';
                    return $v ? '<span class="dg-chk ok">OUI</span>' : '<span class="dg-chk na">NON</span>';
                };
                $nbCols = $full ? 22 : 7;
            @endphp

            <div class="dg-card" id="metrage">

                <div class="dg-head">
                    <h2 class="dg-title">
                        <i class="fa-solid fa-ruler-combined"></i>
                        {{ $full ? 'Facture B2B (détail)' : 'EP à compléter (LONG_TIR)' }}
                    </h2>

                    <div class="dg-badges">
                        <div class="dg-search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" data-filter="#tbl-metrage" placeholder="Rechercher un EP…">
                        </div>

                        @if($full)
                            <span class="dg-badge"><span class="dot"></span> {{ number_format($list->count(), 0, ',', ' ') }} lignes</span>
                        @endif

                        @if($stats['missing'] > 0)
                            <span class="dg-badge idle"><span class="dot"></span> {{ $stats['missing'] }} à saisir</span>
                        @else
                            <span class="dg-badge"><span class="dot"></span> Complet</span>
                        @endif

                        @if($missing->isNotEmpty())
                            <button type="submit" form="metrage-form" class="dg-btn">
                                <i class="fa-solid fa-floppy-disk"></i> Enregistrer
                            </button>
                        @endif
                    </div>
                </div>

                <form id="metrage-form" action="{{ route('b2b.metrage', $batch) }}" method="POST" class="m-0">
                    @csrf

                    <div class="dg-scroll">
                        <table class="dg-table" id="tbl-metrage">
                            <thead>
                                <tr>
                                    <th>EPS</th>
                                    <th>REF_PARTENAIRE</th>
                                    <th>Code postal</th>
                                    <th>Date RV</th>
                                    @if($full)<th>ETAT</th>@endif
                                    <th>PTO_INSTALLED</th>
                                    <th>Catégorie</th>
                                    <th class="text-end g-orange">LONG_TIR (m)</th>
                                    @if($full)
                                        <th>Typologie RDV</th>
                                        <th>Code clôture</th>
                                        <th class="text-end g-pink">INSTALLATION</th>
                                        <th class="text-end g-pink">DEVIS</th>
                                        <th class="text-end g-pink">MATERIEL</th>
                                        <th class="text-end g-pink">Support</th>
                                        <th class="text-end g-pink">POSE_EQPT</th>
                                        <th class="text-end g-pink">INSTALL_UNIQUE</th>
                                        <th class="text-end g-pink">RACC_KO</th>
                                        <th class="text-end g-pink">PREVISITE</th>
                                        <th class="text-end g-diff">TOTAL</th>
                                        <th class="text-center">VT</th>
                                        <th class="text-center">Projet</th>
                                        <th class="text-center">T13</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($list as $l)
                                    <tr>
                                        <td><span class="dg-ep"><i class="fa-solid fa-hashtag"></i>{{ $l->eps }}</span></td>
                                        <td>{{ $l->ref_partenaire }}</td>
                                        <td>{{ $l->code_postal }}</td>
                                        <td>{{ $l->date_rv ? $l->date_rv->format('d/m/Y H:i') : '' }}</td>
                                        @if($full)
                                            <td>
                                                <span class="dg-chk {{ $l->etat === 'TERMINEE_OK' ? 'ok' : 'ko' }}">{{ $l->etat === 'TERMINEE_OK' ? 'OK' : ($l->etat === 'TERMINEE_NOK' ? 'NOK' : $l->etat) }}</span>
                                            </td>
                                        @endif
                                        <td><span class="dg-pill muted">{{ $l->pto_installed ?? '—' }}</span></td>
                                        <td><span class="dg-pill cyan">{{ $l->cat_racc ?? '—' }}</span></td>
                                        <td class="text-end dg-orange">
                                            @if($l->needs_metrage)
                                                <input type="text"
                                                       inputmode="decimal"
                                                       name="lengths[{{ $l->id }}]"
                                                       class="len-input {{ $l->long_tir !== null ? 'saved' : '' }}"
                                                       value="{{ $l->long_tir !== null ? rtrim(rtrim(number_format((float) $l->long_tir, 2, ',', ''), '0'), ',') : '' }}"
                                                       placeholder="0">
                                            @else
                                                <span class="dg-num">{{ $l->long_tir !== null ? rtrim(rtrim(number_format((float) $l->long_tir, 2, ',', ''), '0'), ',') : '' }}</span>
                                            @endif
                                        </td>
                                        @if($full)
                                            <td>{{ $l->typologie_rdv }}</td>
                                            <td>{{ $l->code_cloture }}</td>
                                            <td class="dg-num">{{ $m($l->installation) }}</td>
                                            <td class="dg-num">{{ $m($l->devis) }}</td>
                                            <td class="dg-num">{{ $m($l->materiel) }}</td>
                                            <td class="dg-num">{{ $m($l->support) }}</td>
                                            <td class="dg-num">{{ $m($l->pose_eqpt) }}</td>
                                            <td class="dg-num">{{ $m($l->install_unique) }}</td>
                                            <td class="dg-num">{{ $m($l->racc_ko) }}</td>
                                            <td class="dg-num">{{ $m($l->previsite) }}</td>
                                            <td class="dg-num"><b>{{ number_format((float) $l->total, 2, ',', ' ') }}</b></td>
                                            <td class="text-center">{!! $flag($l->vt) !!}</td>
                                            <td class="text-center">{!! $flag($l->projet) !!}</td>
                                            <td class="text-center">{{ $l->t13 ?: '#N/A' }}</td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $nbCols }}">
                                            <div class="dg-empty">
                                                <i class="fa-solid fa-circle-check"></i>
                                                <b>Aucun EP ne nécessite de métrage.</b><br>
                                                Les EP TERMINEE_OK hors E1 ont tous leur longueur.
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </form>

                <div class="dg-foot">
                    @if($full)
                        Toutes les lignes de la facture. Seuls les EP <b>TERMINEE_OK</b> dont le <b>PTO_INSTALLED</b> n'est pas E1 ont un LONG_TIR modifiable
                        (après modification, recalculez la facture).
                    @else
                        Seuls les EP <b>TERMINEE_OK</b> dont le <b>PTO_INSTALLED</b> n'est pas E1 sont listés ici.
                    @endif
                </div>

            </div>

        @else

            <!-- DERNIERS TRAITEMENTS -->
            <div class="dg-card">
                <div class="dg-head">
                    <h2 class="dg-title"><i class="fa-solid fa-clock-rotate-left"></i> Derniers traitements · {{ ucfirst($societe) }}</h2>
                </div>

                <div class="dg-scroll">
                    <table class="dg-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Export Tecno</th>
                                <th class="text-end">EP</th>
                                <th>&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($batches as $b)
                                <tr>
                                    <td>{{ $b->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $b->tecno_name }}</td>
                                    <td class="dg-num">{{ number_format($b->nb_lines, 0, ',', ' ') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('b2b.show', $b) }}" class="link-soft me-3">
                                            <i class="fa-solid fa-folder-open me-1"></i>Ouvrir
                                        </a>
                                        <form action="{{ route('b2b.destroy', $b) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Supprimer ce traitement ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="link-danger">
                                                <i class="fa-solid fa-trash me-1"></i>Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="dg-empty">
                                            <i class="fa-solid fa-inbox"></i>
                                            <b>Aucun traitement pour le moment.</b><br>
                                            Importez les 3 exports pour commencer.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        @endif

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        (function () {
            const overlay = document.getElementById('loading-overlay');

            ['import-form', 'metrage-form', 'facture-form'].forEach(function (id) {
                const form = document.getElementById(id);

                if (form) {
                    form.addEventListener('submit', function () {
                        overlay.style.display = 'flex';
                    });
                }
            });

            document.querySelectorAll('input[data-filter]').forEach(function (input) {
                input.addEventListener('input', function () {
                    const q = input.value.trim().toLowerCase();
                    document.querySelectorAll(input.dataset.filter + ' tbody tr').forEach(function (tr) {
                        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
                    });
                });
            });
        })();
    </script>

</body>
</html>