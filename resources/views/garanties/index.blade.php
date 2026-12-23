<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garanties &amp; reprises - {{ config('app.name') }}</title>

    <!-- Bootstrap 5 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- FontAwesome Icons -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    <style>
        /* =====================================================
           PALETTE : fond blanc + accents bleus (style welcome)
        ===================================================== */
        :root {
            --blue-900: #0b2a6f;
            --blue-800: #0a3d91;
            --blue-700: #0b4fb3;
            --blue-600: #0d63d6;
            --blue-500: #1a7af0;
            --blue-400: #3b95ff;
            --blue-300: #7cb8ff;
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
        [hidden] { display: none !important; }
        html { scroll-behavior: smooth; }

        html, body {
            min-height: 100vh;
            background: #ffffff;
            color: var(--ink-900);
            font-family: 'Inter', 'Segoe UI', -apple-system, Tahoma, sans-serif;
            position: relative;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* =====================================================
           FOND ANIMÉ
        ===================================================== */
        .aurora {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .aurora::before,
        .aurora::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            filter: blur(110px);
            opacity: 0.38;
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
            position: fixed;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(13, 99, 214, 0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(13, 99, 214, 0.07) 1px, transparent 1px);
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
            box-shadow:
                0 0 10px rgba(59, 149, 255, 0.55),
                0 0 22px rgba(59, 149, 255, 0.25);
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

        /* =====================================================
           NAVBAR
        ===================================================== */
        .navbar-custom {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.84);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid var(--line);
            box-shadow: 0 4px 24px rgba(13, 79, 179, 0.07);
            padding: 12px 24px !important;
        }

        .navbar-brand {
            color: var(--blue-800) !important;
            font-weight: 700;
            letter-spacing: -0.3px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-brand .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--blue-700) 0%, var(--blue-400) 100%);
            box-shadow:
                0 6px 18px rgba(13, 99, 214, 0.35),
                0 0 0 1px rgba(255, 255, 255, 0.35) inset;
            font-size: 18px;
            color: #ffffff;
        }

        .navbar-brand .brand-text {
            background: linear-gradient(135deg, var(--blue-900), var(--blue-600));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-nav {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 50px;
            border: 1px solid var(--line-strong);
            background: #ffffff;
            color: var(--blue-700);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.25s ease;
            white-space: nowrap;
        }

        .btn-nav:hover {
            background: var(--blue-50);
            border-color: var(--blue-500);
            color: var(--blue-800);
        }

        .btn-nav.active {
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(13, 99, 214, 0.3);
        }

        .btn-nav.active:hover {
            background: linear-gradient(135deg, var(--blue-800), var(--blue-500));
            color: #ffffff;
        }

        .nav-sep {
            width: 1px;
            height: 24px;
            background: var(--line-strong);
            margin: 0 2px;
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.07);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #c62828;
            padding: 7px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .btn-logout:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(220, 38, 38, 0.3);
            transform: translateY(-1px);
        }

        /* =====================================================
           CARTES PRINCIPALES
        ===================================================== */
        .main-wrap {
            position: relative;
            z-index: 10;
            padding-top: 32px;
            padding-bottom: 56px;
        }

        .card-custom {
            position: relative;
            border: 1px solid var(--line);
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            box-shadow:
                0 30px 70px rgba(13, 79, 179, 0.14),
                0 0 0 1px rgba(255, 255, 255, 0.8) inset;
            overflow: hidden;
            animation: riseIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .card-custom::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--blue-700), var(--blue-400), var(--blue-700));
            background-size: 200% 100%;
            animation: shimmer 6s linear infinite;
        }

        @keyframes shimmer {
            from { background-position: 0% 0; }
            to   { background-position: 200% 0; }
        }

        @keyframes riseIn {
            from { opacity: 0; transform: translateY(24px) scale(0.985); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        .reveal { animation: riseIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) both; }
        .reveal.d1 { animation-delay: 0.08s; }
        .reveal.d2 { animation-delay: 0.16s; }
        .reveal.d3 { animation-delay: 0.24s; }

        /* =====================================================
           EN-TÊTE
        ===================================================== */
        .hero-icon {
            position: relative;
            width: 68px;
            height: 68px;
            margin: 0 auto 16px;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: #ffffff;
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            box-shadow:
                0 14px 30px rgba(13, 99, 214, 0.35),
                0 0 0 6px rgba(26, 122, 240, 0.10);
        }

        .hero-icon::after {
            content: "";
            position: absolute;
            inset: -10px;
            border-radius: 28px;
            border: 1.5px solid rgba(26, 122, 240, 0.3);
            animation: ring 3s ease-out infinite;
        }

        @keyframes ring {
            0%   { transform: scale(0.92); opacity: 0.9; }
            100% { transform: scale(1.25); opacity: 0; }
        }

        .dashboard-title {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, var(--blue-900), var(--blue-600));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 6px;
        }

        .dashboard-subtitle {
            color: var(--ink-500);
            font-size: 13.5px;
            line-height: 1.6;
        }

        /* =====================================================
           STEPPER
        ===================================================== */
        .stepper {
            list-style: none;
            margin: 26px auto 28px;
            padding: 0;
            display: flex;
            align-items: flex-start;
            max-width: 540px;
        }

        .step {
            flex: 1;
            position: relative;
            text-align: center;
            color: var(--ink-400);
            font-size: 12px;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .step::before {
            content: "";
            position: absolute;
            top: 15px;
            left: -50%;
            width: 100%;
            height: 2px;
            background: var(--blue-100);
            z-index: 0;
            transition: background 0.4s ease;
        }

        .step:first-child::before { display: none; }

        .step-dot {
            position: relative;
            z-index: 1;
            width: 32px;
            height: 32px;
            margin: 0 auto 8px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            border: 2px solid var(--blue-100);
            font-size: 12px;
            font-weight: 700;
            color: var(--ink-400);
            transition: all 0.35s ease;
        }

        .step-dot .ck { display: none; font-size: 12px; }

        .step.is-active,
        .step.is-done { color: var(--blue-800); }

        .step.is-active::before,
        .step.is-done::before {
            background: linear-gradient(90deg, var(--blue-400), var(--blue-600));
        }

        .step.is-active .step-dot {
            border-color: var(--blue-500);
            color: var(--blue-600);
            box-shadow: 0 0 0 5px rgba(26, 122, 240, 0.14);
        }

        .step.is-done .step-dot {
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(13, 99, 214, 0.3);
        }

        .step.is-done .step-dot .n  { display: none; }
        .step.is-done .step-dot .ck { display: inline; }

        /* =====================================================
           ZONE DE DÉPÔT UNIQUE (CLASSEUR PRINCIPAL)
        ===================================================== */
        .file-upload-box {
            position: relative;
            min-height: 205px;
            padding: 24px 22px;
            border: 1.5px dashed var(--line-strong);
            border-radius: 20px;
            background: linear-gradient(180deg, #ffffff, var(--blue-50));
            display: flex;
            flex-direction: column;
            justify-content: center;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .file-upload-box input[type="file"] {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
            font-size: 0;
        }

        .file-upload-box:hover,
        .file-upload-box.is-drag {
            border-color: var(--blue-500);
            background: #ffffff;
            box-shadow: 0 16px 34px rgba(13, 99, 214, 0.16);
            transform: translateY(-2px);
        }

        .file-upload-box.is-drag {
            background: var(--blue-50);
            border-style: solid;
        }

        .file-upload-box:focus-within {
            border-color: var(--blue-500);
            box-shadow: 0 0 0 4px rgba(26, 122, 240, 0.2);
        }

        .file-upload-box.has-file {
            border-style: solid;
            border-color: var(--blue-500);
            background: #ffffff;
        }

        .upload-top {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .upload-top .badge-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            background: var(--blue-100);
            color: var(--blue-700);
            border: 1px solid rgba(13, 99, 214, 0.3);
        }

        .upload-top .title-lbl {
            color: var(--ink-900);
            font-size: 14.5px;
            font-weight: 700;
        }

        .required-tag {
            color: #dc2626;
            font-size: 11px;
            font-weight: 600;
            margin-left: auto;
            padding: 2px 10px;
            border-radius: 50px;
            background: #fef2f2;
            border: 1px solid rgba(220, 38, 38, 0.25);
        }

        .drop-zone {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 6px;
            padding: 8px 0;
        }

        .drop-icon {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--blue-100);
            color: var(--blue-600);
            font-size: 25px;
            margin-bottom: 4px;
            transition: all 0.3s ease;
        }

        .file-upload-box:hover .drop-icon,
        .file-upload-box.is-drag .drop-icon {
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(13, 99, 214, 0.3);
        }

        .drop-text {
            color: var(--ink-900);
            font-size: 14.5px;
            font-weight: 700;
        }

        .drop-text span { color: var(--blue-600); }

        .fmt-pills {
            display: flex;
            gap: 6px;
            margin-top: 4px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .fmt-pill {
            font-size: 11px;
            font-weight: 700;
            color: var(--blue-700);
            background: var(--blue-50);
            border: 1px solid var(--line);
            border-radius: 50px;
            padding: 2px 10px;
        }

        .file-upload-box.has-file .drop-zone { display: none; }

        .file-chip {
            position: relative;
            z-index: 3;
            margin: 12px auto 4px;
            width: 100%;
            max-width: 560px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: var(--blue-50);
            border: 1px solid rgba(13, 99, 214, 0.28);
            box-shadow: 0 8px 20px rgba(13, 99, 214, 0.08);
            animation: riseIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .file-chip-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            color: #ffffff;
            font-size: 18px;
        }

        .file-chip-info { min-width: 0; flex: 1; }

        .file-chip-name {
            color: var(--ink-900);
            font-size: 13.5px;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .file-chip-size {
            color: var(--ink-500);
            font-size: 11.5px;
        }

        .file-chip-clear {
            flex-shrink: 0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #ffffff;
            color: var(--ink-500);
            border: 1px solid var(--line-strong);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .file-chip-clear:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        .hint-bar {
            margin-top: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--ink-500);
            padding: 0 4px;
        }

        .hint-bar i { color: var(--blue-500); flex-shrink: 0; }

        /* =====================================================
           GUIDE STRUCTURE DU CLASSEUR
        ===================================================== */
        .guide-card {
            background: var(--blue-50);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 16px;
            height: 100%;
        }

        .guide-card.bundle-guide {
            background: #f8faff;
            border-left: 4px solid var(--blue-600);
        }

        .guide-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 800;
            color: var(--blue-900);
            margin-bottom: 10px;
        }

        .guide-title .opt-badge {
            margin-left: auto;
            font-size: 10.5px;
            font-weight: 700;
            color: var(--blue-700);
            background: var(--blue-100);
            border: 1px solid rgba(13, 99, 214, 0.25);
            padding: 2px 9px;
            border-radius: 50px;
        }

        .guide-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 12px;
            color: var(--ink-700);
            line-height: 1.5;
            margin-bottom: 8px;
        }

        .guide-item:last-child { margin-bottom: 0; }

        .sheet-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 24px;
            height: 24px;
            padding: 0 6px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--blue-700), var(--blue-500));
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .col-seq {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-top: 6px;
        }

        .col-block {
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 6px 10px;
            font-size: 11.5px;
            color: var(--ink-700);
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .col-block .step-mini {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: var(--blue-100);
            color: var(--blue-700);
            font-size: 10px;
            font-weight: 800;
            flex-shrink: 0;
        }

        code {
            color: var(--blue-800);
            background: var(--blue-100);
            padding: 1px 6px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 600;
        }

        /* =====================================================
           BOUTONS
        ===================================================== */
        .actions { border-top: 1px solid var(--line); }

        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--blue-700) 0%, var(--blue-500) 50%, var(--blue-400) 100%);
            background-size: 200% 200%;
            border: none;
            color: #ffffff;
            padding: 13px 32px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.2px;
            text-decoration: none;
            box-shadow:
                0 12px 26px rgba(13, 99, 214, 0.36),
                0 0 0 1px rgba(255, 255, 255, 0.25) inset;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .btn-primary-custom::after {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: 0.6s;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            background-position: 100% 50%;
            color: #ffffff;
            box-shadow:
                0 18px 34px rgba(13, 99, 214, 0.46),
                0 0 0 1px rgba(255, 255, 255, 0.35) inset;
        }

        .btn-primary-custom:hover::after { left: 100%; }

        .btn-primary-custom:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-primary-custom:disabled::after { display: none; }

        .btn-green-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, #15803d 0%, #16a34a 60%, #22c55e 100%);
            border: none;
            color: #ffffff;
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            box-shadow:
                0 12px 24px rgba(21, 128, 61, 0.32),
                0 0 0 1px rgba(255, 255, 255, 0.25) inset;
            transition: all 0.3s ease;
        }

        .btn-green-custom:hover {
            transform: translateY(-2px);
            color: #ffffff;
            box-shadow: 0 16px 30px rgba(21, 128, 61, 0.42);
        }

        .btn-reset {
            background: #ffffff;
            border: 1px solid var(--line-strong);
            color: var(--blue-700);
            padding: 10px 22px;
            border-radius: 50px;
            font-size: 12.5px;
            font-weight: 600;
            transition: all 0.25s ease;
        }

        .btn-reset:hover {
            background: var(--blue-50);
            border-color: var(--blue-500);
            color: var(--blue-800);
        }

        .foot-note {
            margin-top: 16px;
            color: var(--ink-400);
            font-size: 11.5px;
            text-align: center;
        }

        .foot-note i { color: var(--blue-500); margin-right: 4px; }

        /* =====================================================
           ALERTES
        ===================================================== */
        .alert-modern {
            border-radius: 14px;
            font-size: 13px;
            padding: 12px 16px;
            margin-bottom: 20px;
            border: 1px solid rgba(220, 38, 38, 0.3);
            background: #fef2f2;
            color: #b91c1c;
        }

        .alert-modern.alert-success-modern {
            border-color: rgba(16, 185, 129, 0.35);
            background: #ecfdf5;
            color: #047857;
        }

        .alert-modern .btn-close { opacity: 0.6; }

        /* =====================================================
           SECTION RÉSULTATS
        ===================================================== */
        .res-section {
            width: 96vw;
            max-width: 1680px;
            margin: 28px auto 0;
            position: relative;
            z-index: 10;
        }

        .res-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .res-title {
            font-size: 21px;
            font-weight: 800;
            color: var(--blue-900);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .res-title i { color: var(--blue-600); }

        .res-sub {
            margin: 4px 0 0;
            font-size: 13px;
            color: var(--ink-500);
        }

        .part-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            padding: 10px 14px;
            border-radius: 14px;
            background: var(--blue-50);
            border: 1px solid var(--line);
            margin-bottom: 16px;
            font-size: 12.5px;
            color: var(--ink-700);
        }

        .part-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 50px;
            background: #ffffff;
            border: 1px solid var(--line-strong);
            color: var(--blue-700);
            font-weight: 600;
            text-decoration: none;
            font-size: 12px;
            transition: all 0.2s ease;
        }

        .part-pill:hover {
            background: var(--blue-600);
            border-color: var(--blue-600);
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* =====================================================
           SAISIE MANUELLE DES INTROUVABLES (SAV GROUPÉ)
        ===================================================== */
        .manual-box {
            border: 1.5px solid rgba(245, 158, 11, 0.55);
            border-left: 5px solid #f59e0b;
            background: #fffdf5;
            border-radius: 18px;
            padding: 16px 18px;
            margin-bottom: 18px;
        }

        .manual-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .manual-head h3 {
            margin: 0;
            font-size: 15.5px;
            font-weight: 800;
            color: var(--blue-900);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .manual-head h3 .m-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #f59e0b;
            color: #ffffff;
            font-size: 11.5px;
            font-weight: 700;
            padding: 1px 9px;
            border-radius: 999px;
        }

        .manual-head small {
            display: block;
            margin-top: 3px;
            color: var(--ink-500);
            font-size: 12.5px;
        }

        .manual-wrap {
            max-height: 360px;
            overflow: auto;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: #ffffff;
        }

        .manual-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
            font-size: 13px;
        }

        .manual-table th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: var(--blue-900);
            color: #ffffff;
            text-align: left;
            padding: 10px 12px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .manual-table td {
            padding: 8px 12px;
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
            white-space: nowrap;
        }

        .manual-table tr:last-child td { border-bottom: 0; }
        .manual-table tr:hover td { background: var(--blue-50); }

        .manual-input {
            width: 140px;
            height: 34px;
            border: 1.5px solid var(--line-strong);
            border-radius: 10px;
            padding: 0 11px;
            font-size: 13px;
            color: var(--ink-900);
            background: #ffffff;
            outline: none;
            transition: all 0.2s ease;
        }

        .manual-input:focus {
            border-color: var(--blue-500);
            box-shadow: 0 0 0 3px rgba(26, 122, 240, 0.16);
        }

        .manual-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        .btn-save-manual {
            padding: 10px 24px;
            font-size: 13.5px;
        }

        .tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            background: var(--blue-50);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 10px;
        }

        .tab {
            border: 1px solid var(--line-strong);
            cursor: pointer;
            background: #ffffff;
            color: var(--blue-800);
            font-weight: 700;
            font-size: 12.5px;
            padding: 8px 14px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .tab:hover {
            border-color: var(--blue-500);
            background: var(--blue-100);
        }

        .tab .n {
            background: var(--blue-100);
            color: var(--blue-700);
            border-radius: 999px;
            padding: 1px 8px;
            font-size: 11px;
            font-weight: 700;
        }

        .tab.on {
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(13, 99, 214, 0.28);
        }

        .tab.on .n {
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }

        .toolbar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            margin: 14px 0 12px;
        }

        .chips {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }

        .chip {
            border: 1.5px solid;
            border-radius: 999px;
            padding: 6px 13px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            background: #fff;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .chip.t { color: var(--blue-700); border-color: #bcd0fb; background: #eef3ff; }
        .chip.v { color: #047857; border-color: #a7e3c8; background: #ecfdf5; }
        .chip.c { color: #be123c; border-color: #fecdd3; background: #fff1f2; }
        .chip.o { color: #9c5700; border-color: #f3d98a; background: #fffbe6; }

        .chip:hover { transform: translateY(-1px); }
        .chip.on {
            outline: 2.5px solid rgba(26, 122, 240, 0.35);
            box-shadow: 0 4px 12px rgba(13, 99, 214, 0.14);
        }

        .search-wrap {
            margin-left: auto;
            position: relative;
            min-width: 260px;
        }

        .search-wrap i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--ink-400);
            font-size: 13px;
            pointer-events: none;
        }

        .find {
            width: 100%;
            height: 38px;
            border: 1.5px solid var(--line-strong);
            border-radius: 50px;
            padding: 0 14px 0 36px;
            font-size: 13px;
            color: var(--ink-900);
            background: #ffffff;
            outline: none;
            transition: all 0.2s ease;
        }

        .find:focus {
            border-color: var(--blue-500);
            box-shadow: 0 0 0 4px rgba(26, 122, 240, 0.16);
        }

        .tw {
            background: #ffffff;
            border: 1px solid var(--line-strong);
            border-radius: 16px;
            overflow: auto;
            max-height: calc(100vh - 230px);
            min-height: 460px;
        }

        .tw table {
            width: 100%;
            min-width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
            font-size: 13px;
        }

        .tw th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: var(--blue-900);
            color: #ffffff;
            text-align: left;
            white-space: nowrap;
            font-size: 12.5px;
            font-weight: 700;
            padding: 11px 13px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.18);
            border-right: 1px solid rgba(255, 255, 255, 0.12);
        }

        .tw th.g  { background: #15803d; }
        .tw th.o  { background: #c2410c; }
        .tw th.bn { background: #002060; }
        .tw th.by { background: #ffc000; color: #0f1f3d; }

        .tw td {
            white-space: nowrap;
            max-width: 320px;
            overflow: hidden;
            text-overflow: ellipsis;
            font-size: 13px;
            padding: 10px 13px;
            border-bottom: 1px solid var(--line);
            border-right: 1px solid rgba(13, 99, 214, 0.08);
            vertical-align: middle;
        }

        .tw td:last-child { max-width: 760px; border-right: 0; }
        .tw tr:hover td { background: var(--blue-50); }
        .tw tr.ko td { background: #fff1ec; }
        .tw tr.ko:hover td { background: #ffe4dc; }
        .tw td.ok { color: #047857; font-weight: 700; background: #ecfdf5 !important; }
        .tw td.bad { color: #be123c; font-weight: 700; }
        .tw td.introuvable { background: #fef3c7 !important; color: #92400e; font-weight: 700; }

        /* Mode SAV Groupé Bundle */
        .tw.bd tr.grp td { border-top: 2.5px solid var(--blue-900); }
        .tw.bd th,
        .tw.bd td {
            text-align: center;
            border-color: #9aa5b8;
            max-width: none;
        }

        .note {
            font-size: 12px;
            color: var(--ink-500);
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* =====================================================
           LIEN & MODAL DES CONDITIONS / RÈGLES
        ===================================================== */
        .section-head {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .section-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--blue-100);
            color: var(--blue-700);
            font-size: 16px;
            border: 1px solid rgba(13, 99, 214, 0.25);
        }

        .section-head h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            color: var(--blue-900);
        }

        .section-head small {
            display: block;
            color: var(--ink-500);
            font-size: 12px;
            font-weight: 500;
        }

        .rules-table-wrap {
            border: 1px solid var(--line);
            border-radius: 16px;
            overflow-x: auto;
        }

        .rules-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            margin: 0;
        }

        .rules-table th {
            background: linear-gradient(135deg, var(--blue-900), var(--blue-700));
            color: #ffffff;
            text-align: left;
            padding: 11px 14px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .rules-table td {
            padding: 10px 14px;
            border-bottom: 1px solid var(--line);
            color: var(--ink-700);
            vertical-align: middle;
        }

        .rules-table tr:last-child td { border-bottom: 0; }
        .rules-table tr:hover td { background: var(--blue-50); }
        .rules-table td:first-child { font-weight: 700; color: var(--ink-900); }

        .tag {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            padding: 2px 10px;
            border-radius: 999px;
            background: var(--blue-100);
            color: var(--blue-700);
            border: 1px solid rgba(13, 99, 214, 0.25);
            font-weight: 700;
            font-size: 11.5px;
        }

        .rule-callout {
            margin-top: 14px;
            padding: 12px 16px;
            border-radius: 14px;
            background: var(--blue-50);
            border: 1px solid var(--line);
            border-left: 4px solid var(--blue-600);
            font-size: 12.5px;
            color: var(--ink-700);
            line-height: 1.55;
        }

        .rule-callout b { color: var(--blue-900); }

        .rules-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: none;
            border: none;
            padding: 6px 12px;
            border-radius: 50px;
            color: var(--blue-600);
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .rules-link:hover {
            background: var(--blue-50);
            color: var(--blue-800);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .rules-modal .modal-content {
            position: relative;
            border: 1px solid var(--line);
            border-radius: 24px;
            background: #ffffff;
            box-shadow: 0 30px 70px rgba(13, 79, 179, 0.22);
            overflow: hidden;
        }

        .rules-modal .modal-content::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--blue-700), var(--blue-400), var(--blue-700));
            background-size: 200% 100%;
            animation: shimmer 6s linear infinite;
        }

        .rules-modal .modal-header {
            border-bottom: 1px solid var(--line);
            padding: 20px 22px 14px;
            align-items: flex-start;
        }

        .rules-modal .modal-body {
            padding: 18px 22px 22px;
        }

        /* =====================================================
           LOADING OVERLAY
        ===================================================== */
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
            -webkit-backdrop-filter: blur(8px);
        }

        #loading-overlay .spinner-border {
            width: 3.5rem;
            height: 3.5rem;
            color: var(--blue-600) !important;
            border-width: 3px;
            filter: drop-shadow(0 6px 14px rgba(13, 99, 214, 0.35));
            margin-bottom: 20px;
        }

        #loading-overlay h6 {
            color: var(--blue-900);
            font-weight: 800;
            font-size: 17px;
            letter-spacing: 0.2px;
        }

        #loading-overlay p {
            color: var(--ink-500);
            font-size: 13px;
        }

        .progress-track {
            width: 260px;
            height: 6px;
            border-radius: 99px;
            background: var(--blue-100);
            overflow: hidden;
            margin: 6px 0 16px;
        }

        .progress-ind {
            height: 100%;
            width: 40%;
            border-radius: 99px;
            background: linear-gradient(90deg, var(--blue-500), var(--blue-300));
            animation: slideBar 1.4s ease-in-out infinite;
        }

        @keyframes slideBar {
            0%   { transform: translateX(-120%); }
            100% { transform: translateX(320%); }
        }

        .elapsed {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 50px;
            background: var(--blue-50);
            border: 1px solid var(--line);
            color: var(--blue-700);
            font-size: 12.5px;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        /* =====================================================
           SCROLLBAR & RESPONSIVE
        ===================================================== */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: var(--blue-50); }
        ::-webkit-scrollbar-thumb { background: rgba(13, 99, 214, 0.35); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(13, 99, 214, 0.55); }

        @media (max-width: 768px) {
            .navbar-custom { padding: 10px 14px !important; }
            .navbar-brand .brand-text { font-size: 14px; }
            .nav-sep { display: none; }
            .dashboard-title { font-size: 22px; }
            .card-custom { border-radius: 22px; }
            .step { font-size: 10.5px; }
            .search-wrap { margin-left: 0; width: 100%; }
            .manual-input { width: 115px; }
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

    <!-- FOND ANIMÉ -->
    <div class="aurora"></div>
    <div class="grid-overlay"></div>
    <div class="background-circles">
        <span class="circle"></span><span class="circle"></span><span class="circle"></span>
        <span class="circle"></span><span class="circle"></span><span class="circle"></span>
        <span class="circle"></span><span class="circle"></span><span class="circle"></span>
        <span class="circle"></span>
    </div>

    <!-- LOADER -->
    <div id="loading-overlay">
        <div class="spinner-border" role="status"></div>
        <h6 id="loading-title">Analyse des garanties en cours...</h6>
        <div class="progress-track"><div class="progress-ind"></div></div>
        <p class="mb-3">Veuillez patienter quelques instants</p>
        <div class="elapsed">
            <i class="fa-regular fa-clock"></i>
            <span id="elapsed-time">00:00</span>
        </div>
    </div>

    <!-- NAVBAR -->
    <nav class="navbar navbar-custom">
        <div class="container-fluid gap-2">
            <span class="navbar-brand mb-0">
                <div class="brand-icon">
                    <i class="fa-solid fa-file-excel"></i>
                </div>
                <span class="brand-text">Gestion des Factures SAV</span>
            </span>

            <div class="nav-right">
                <a href="{{ route('home') }}"
                   class="btn-nav {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    Accueil
                </a>

                <a href="{{ route('factures.index') }}"
                   class="btn-nav {{ request()->routeIs('factures.*') || request()->routeIs('process.excel') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                    Traitement
                </a>

                <a href="{{ route('archive.index') }}"
                   class="btn-nav {{ request()->routeIs('archive.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-box-archive"></i>
                    Archive
                </a>

                <a href="{{ route('eps.check') }}"
                   class="btn-nav {{ request()->routeIs('eps.check') ? 'active' : '' }}">
                    <i class="fa-solid fa-magnifying-glass-dollar"></i>
                    Vérification EP
                </a>

                <a href="{{ route('eps.export') }}"
                   class="btn-nav {{ request()->routeIs('eps.export') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-import"></i>
                    Vérification (Export)
                </a>

                <a href="{{ route('eps.enrich') }}"
                   class="btn-nav {{ request()->routeIs('eps.enrich') ? 'active' : '' }}">
                    <i class="fa-solid fa-table-list"></i>
                    Complétion Contestation
                </a>

                <a href="{{ url()->current() }}" class="btn-nav active">
                    <i class="fa-solid fa-shield-halved"></i>
                    Garanties
                </a>

                <span class="nav-sep"></span>

                <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- CONTENU PRINCIPAL -->
    <div class="main-wrap">

        <!-- CARTE PRINCIPALE (UPLOAD) -->
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-9">

                    <div class="card-custom p-4 p-md-5">

                        <!-- EN-TÊTE -->
                        <div class="text-center">
                            <div class="hero-icon">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <h1 class="dashboard-title">Gestion des Garanties</h1>
                            <p class="dashboard-subtitle mb-0">
                                Traitement automatique par catégorie (<b>7 règles + SAV Groupé</b>).<br>
                                Importez un seul classeur Excel regroupant toutes les feuilles nécessaires.
                            </p>
                        </div>

                        <!-- ÉTAPES -->
                        <ol class="stepper" id="stepper">
                            <li class="step {{ isset($result) ? 'is-done' : 'is-active' }}" data-step="1">
                                <div class="step-dot"><span class="n">1</span><i class="fa-solid fa-check ck"></i></div>
                                Importer
                            </li>
                            <li class="step {{ isset($result) ? 'is-done' : '' }}" data-step="2">
                                <div class="step-dot"><span class="n">2</span><i class="fa-solid fa-check ck"></i></div>
                                Analyser
                            </li>
                            <li class="step {{ isset($result) ? 'is-active' : '' }}" data-step="3">
                                <div class="step-dot"><span class="n">3</span><i class="fa-solid fa-check ck"></i></div>
                                Résultats &amp; Export
                            </li>
                        </ol>

                        @if ($errors->any())
                            <div class="alert alert-modern alert-dismissible fade show" role="alert">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="fa-solid fa-triangle-exclamation mt-1"></i>
                                    <div>
                                        @foreach ($errors->all() as $e)
                                            <div>{{ $e }}</div>
                                        @endforeach
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- FORMULAIRE -->
                        <form method="POST" action="{{ route('garanties.process') }}" enctype="multipart/form-data" id="gForm">
                            @csrf

                            <!-- ZONE UNIQUE DRAG & DROP -->
                            <div class="reveal d1">
                                <div class="file-upload-box" data-box>
                                    <div class="upload-top">
                                        <span class="badge-num">1</span>
                                        <span class="title-lbl">Classeur Excel unique (7 catégories + SAV Groupé)</span>
                                        <span class="required-tag">requis</span>
                                    </div>

                                    <input type="file" name="classeur" id="cls" accept=".xlsx,.xlsm,.xls">

                                    <div class="drop-zone">
                                        <div class="drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                        <div class="drop-text">Glissez votre classeur ici ou <span>parcourez</span></div>
                                        <div class="fmt-pills">
                                            <span class="fmt-pill">.xlsx</span>
                                            <span class="fmt-pill">.xlsm</span>
                                            <span class="fmt-pill">.xls</span>
                                        </div>
                                    </div>

                                    <div class="file-chip" hidden>
                                        <div class="file-chip-icon"><i class="fa-solid fa-file-excel"></i></div>
                                        <div class="file-chip-info">
                                            <div class="file-chip-name"></div>
                                            <div class="file-chip-size"></div>
                                        </div>
                                        <button type="button" class="file-chip-clear" aria-label="Retirer le fichier">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="hint-bar">
                                    <i class="fa-solid fa-circle-info"></i>
                                    <span id="fn">Un seul fichier .xlsx : feuille 1 = listes FYT / Id RDV des catégories ; feuille 2 = export complet des interventions.</span>
                                </div>
                            </div>

                            <!-- STRUCTURE ATTENDUE DU CLASSEUR -->
                            <div class="row g-3 mt-2 mb-4 reveal d2">
                                <div class="col-md-5">
                                    <div class="guide-card">
                                        <div class="guide-title">
                                            <i class="fa-solid fa-file-lines text-primary"></i>
                                            Feuilles du classeur
                                        </div>
                                        <div class="guide-item">
                                            <span class="sheet-badge">1</span>
                                            <div>
                                                <b>Catégories :</b> FYT + Id RDV sous chaque titre.<br>
                                                <small class="text-muted">Nom <code>donne 1</code> également reconnu.</small>
                                            </div>
                                        </div>
                                        <div class="guide-item">
                                            <span class="sheet-badge">2</span>
                                            <div>
                                                <b>Export des interventions</b> complet.<br>
                                                <small class="text-muted">Nom <code>donner 2</code> également reconnu.</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-7">
                                    <div class="guide-card bundle-guide">
                                        <div class="guide-title">
                                            <i class="fa-solid fa-layer-group text-primary"></i>
                                            SAV Groupé Bundle (sur la feuille 2)
                                            <span class="opt-badge">facultatif</span>
                                        </div>
                                        <div style="font-size:12px; color:var(--ink-500); margin-bottom:6px;">
                                            Ajoutez à droite de l'export, dans l'ordre, ces 3 blocs de colonnes :
                                        </div>
                                        <div class="col-seq">
                                            <div class="col-block">
                                                <span class="step-mini">1</span>
                                                <code>ID BUNDLE / Id RDV / Typologie RDV</code>
                                                <span class="text-muted">(à vérifier)</span>
                                            </div>
                                            <div class="col-block">
                                                <span class="step-mini">2</span>
                                                <code>ID BUNDLE / Id RDV / Typologie RDV / Sous traitant / Début INTER</code>
                                                <span class="text-muted">(toutes les interventions)</span>
                                            </div>
                                            <div class="col-block">
                                                <span class="step-mini">3</span>
                                                <code>EPS / MT / Periode</code>
                                                <span class="text-muted">(base de paiement)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- BOUTONS -->
                            <div class="actions d-flex justify-content-between align-items-center flex-wrap gap-2 pt-3">
                                <button type="reset" id="reset-btn" class="btn-reset">
                                    <i class="fa-solid fa-rotate-left me-1"></i>
                                    Réinitialiser
                                </button>

                                <button class="btn-primary-custom" id="go" type="submit" disabled>
                                    <i class="fa-solid fa-gears"></i>
                                    Analyser
                                </button>
                            </div>

                            <div class="foot-note">
                                <i class="fa-solid fa-lock"></i>
                                Votre fichier est traité uniquement pour générer l'analyse et l'export Excel.
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

        <!-- RÉSULTATS -->
        @isset($result)
        <div class="res-section" id="resBox">
            <div class="card-custom p-4">

                <div class="res-head">
                    <div>
                        <h2 class="res-title">
                            <i class="fa-solid fa-table-columns"></i>
                            Résultats détaillés par onglet
                        </h2>
                        <p class="res-sub">
                            Cliquez sur chaque onglet pour consulter l'aperçu (200 lignes maximum par catégorie). Le fichier Excel téléchargé contient toutes les lignes.
                        </p>
                    </div>
                    <div class="d-flex gap-2 flex-wrap align-items-center">
                        <a class="btn-green-custom" href="{{ route('garanties.download', ['token' => $result['token']]) }}">
                            <i class="fa-solid fa-file-arrow-down"></i>
                            Télécharger le fichier Excel ({{ count($result['tabs']) }} onglets)
                        </a>
                        <a class="btn-primary-custom" href="{{ route('eps.enrich', ['garantie' => $result['token']]) }}">
                            <i class="fa-solid fa-arrow-right"></i>
                            Compléter la contestation
                        </a>
                    </div>
                </div>

                <div class="part-bar">
                    <span><i class="fa-solid fa-paperclip me-1 text-primary"></i><b>Fichiers prêts pour « Complétion Contestation » :</b></span>
                    <a class="part-pill" href="{{ route('garanties.download.part', ['token' => $result['token'], 'kind' => 'gsav']) }}">
                        <i class="fa-solid fa-download"></i>
                        GSAV / GRACC ({{ $result['n_gsav'] }} EP : nb + etat)
                    </a>
                    <a class="part-pill" href="{{ route('garanties.download.part', ['token' => $result['token'], 'kind' => 'analyse']) }}">
                        <i class="fa-solid fa-download"></i>
                        Analyse ({{ $result['n_analyse'] }} EP)
                    </a>
                </div>

                <!-- SAISIE MANUELLE DES ID RDV (EPS) INTROUVABLES -->
                @if (!empty($result['introuvables']))
                    <form method="POST" action="{{ route('garanties.manual.save') }}" id="manualForm" class="manual-box">
                        @csrf
                        <input type="hidden" name="token" value="{{ $result['token'] }}">

                        <div class="manual-head">
                            <div>
                                <h3>
                                    <i class="fa-solid fa-pen-to-square text-warning"></i>
                                    Id RDV (EPS) Introuvable
                                    <span class="m-count">{{ count($result['introuvables']) }}</span>
                                </h3>
                                <small>
                                    Si trouvé dans l'autre application : saisissez <b>MT</b> et <b>Période</b> (ex. <code>2026-M12</code>) puis cliquez <b>Enregistrer</b>.
                                    Sinon, <b>laissez vide</b> (reste « Introuvable »). Les montants enregistrés sont conservés pour les prochains imports.
                                </small>
                            </div>
                        </div>

                        @if (!empty($result['manual_msg']))
                            <div class="alert alert-modern alert-success-modern alert-dismissible fade show mb-3" role="alert">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>{{ $result['manual_msg'] }}</span>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                            </div>
                        @endif

                        @if (!empty($result['manual_err']))
                            <div class="alert alert-modern alert-dismissible fade show mb-3" role="alert">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    <span>{{ $result['manual_err'] }}</span>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                            </div>
                        @endif

                        <div class="manual-wrap">
                            <table class="manual-table">
                                <thead>
                                    <tr>
                                        <th>Id RDV</th>
                                        <th>ID BUNDLE</th>
                                        <th>Typologie</th>
                                        <th>MT</th>
                                        <th>Période</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($result['introuvables'] as $item)
                                        <tr>
                                            <td><b>{{ $item['id'] }}</b></td>
                                            <td>{{ $item['bundle'] !== '' ? $item['bundle'] : '—' }}</td>
                                            <td>{{ $item['typologie'] !== '' ? $item['typologie'] : '—' }}</td>
                                            <td>
                                                <input type="text"
                                                       class="manual-input m-mt"
                                                       name="entries[{{ $item['id'] }}][mt]"
                                                       placeholder="ex: 92,93"
                                                       autocomplete="off">
                                            </td>
                                            <td>
                                                <input type="text"
                                                       class="manual-input m-per"
                                                       name="entries[{{ $item['id'] }}][periode]"
                                                       placeholder="ex: 2026-M12"
                                                       autocomplete="off">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="manual-actions">
                            <button type="submit" class="btn-primary-custom btn-save-manual" id="manualSaveBtn">
                                <i class="fa-solid fa-floppy-disk"></i>
                                Enregistrer
                            </button>
                        </div>
                    </form>
                @elseif (!empty($result['manual_msg']) || !empty($result['manual_err']))
                    @if (!empty($result['manual_msg']))
                        <div class="alert alert-modern alert-success-modern alert-dismissible fade show mb-3" role="alert">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>{{ $result['manual_msg'] }}</span>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                        </div>
                    @endif
                    @if (!empty($result['manual_err']))
                        <div class="alert alert-modern alert-dismissible fade show mb-3" role="alert">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span>{{ $result['manual_err'] }}</span>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                        </div>
                    @endif
                @endif

                <div class="tabs" id="tabs"></div>

                <div class="toolbar">
                    <div class="chips" id="chips"></div>
                    <div class="search-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input class="find" id="find" type="text" placeholder="Filtrer (FYT, Id RDV, ticket…)">
                    </div>
                </div>

                <div class="tw">
                    <table id="tbl"></table>
                </div>

                <div class="note" id="note"></div>
            </div>
        </div>

        <script>
        (function () {
            var DATA = @json($result['tabs']);
            var FOCUS_BUNDLE = @json(!empty($result['manual_msg']) || !empty($result['manual_err']));
            var cur = 0, filt = 'all', q = '';
            var tabsEl = document.getElementById('tabs'),
                chipsEl = document.getElementById('chips'),
                findEl = document.getElementById('find'),
                tbl = document.getElementById('tbl'),
                note = document.getElementById('note');

            if (FOCUS_BUNDLE) {
                var bIdx = DATA.findIndex(function (t) { return t.key === 'sav_bundle'; });
                if (bIdx !== -1) cur = bIdx;
            }

            function esc(t) {
                return String(t == null ? '' : t).replace(/[&<>"]/g, function (c) {
                    return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c];
                });
            }

            function drawTabs() {
                tabsEl.innerHTML = DATA.map(function (t, i) {
                    return '<button type="button" class="tab ' + (i === cur ? 'on' : '') + '" data-i="' + i + '">' +
                           esc(t.title) + ' <span class="n">' + t.total + '</span></button>';
                }).join('');
            }

            function draw() {
                var t = DATA[cur];
                chipsEl.innerHTML =
                    '<span class="chip t ' + (filt === 'all' ? 'on' : '') + '" data-f="all">Total : ' + t.total + '</span>' +
                    '<span class="chip v ' + (filt === 'v' ? 'on' : '') + '" data-f="v"><i class="fa-solid fa-check"></i> Validés : ' + t.valide + '</span>' +
                    '<span class="chip c ' + (filt === 'c' ? 'on' : '') + '" data-f="c"><i class="fa-solid fa-triangle-exclamation"></i> Contestables : ' + t.contestable + '</span>' +
                    (t.autre > 0
                        ? '<span class="chip o ' + (filt === 'o' ? 'on' : '') + '" data-f="o">Sans intervention liée / à vérifier : ' + t.autre + '</span>'
                        : '');

                var HEAD = t.header, last = HEAD.length - 1, nb = t.nBase, nl = t.nLink;
                var idx = [];
                t.rows.forEach(function (r, j) {
                    var k = t.kinds[j];
                    if (filt !== 'all' && filt !== k) return;
                    if (q && r.join(' ').toLowerCase().indexOf(q) === -1) return;
                    idx.push(j);
                });

                var h = '<thead><tr>' + HEAD.map(function (x, i) {
                    var cls = t.bundle
                        ? (i < 6 || i === 10 || i === 11 ? 'bn' : 'by')
                        : (i >= nb + nl ? 'o' : i >= nb ? 'g' : '');
                    return '<th class="' + cls + '">' + esc(x) + '</th>';
                }).join('') + '</tr></thead><tbody>';

                if (!idx.length) {
                    h += '<tr><td colspan="' + HEAD.length + '" class="text-center py-4 text-muted">Aucune ligne ne correspond à ce filtre.</td></tr>';
                } else {
                    idx.forEach(function (j) {
                        var r = t.rows[j], k = t.kinds[j];
                        h += '<tr class="' + (k === 'c' && !t.bundle ? 'ko' : '') + (t.bundle && r[1] ? ' grp' : '') + '">' +
                            r.map(function (c, i) {
                                var tdClasses = [];
                                if (i === (t.bundle ? 5 : last) && c) {
                                    if (k === 'v') tdClasses.push('ok');
                                    else if (k === 'c') tdClasses.push('bad');
                                }
                                if (c === 'Introuvable') {
                                    tdClasses.push('introuvable');
                                }
                                return '<td title="' + esc(c) + '"' + (tdClasses.length ? ' class="' + tdClasses.join(' ') + '"' : '') + '>' + esc(c) + '</td>';
                            }).join('') +
                        '</tr>';
                    });
                }

                tbl.innerHTML = h + '</tbody>';
                tbl.parentNode.classList.toggle('bd', !!t.bundle);
                note.innerHTML = '<i class="fa-solid fa-circle-info text-primary"></i>' +
                    idx.length + ' ligne(s) affichée(s)' +
                    (t.total > t.rows.length ? ' sur ' + t.rows.length + ' d\'aperçu (' + t.total + ' au total dans le fichier Excel).' : '.');
            }

            tabsEl.addEventListener('click', function (e) {
                var b = e.target.closest('.tab');
                if (!b) return;
                cur = +b.getAttribute('data-i');
                filt = 'all';
                q = '';
                findEl.value = '';
                drawTabs();
                draw();
            });

            chipsEl.addEventListener('click', function (e) {
                var c = e.target.closest('.chip');
                if (!c || !c.getAttribute('data-f')) return;
                filt = c.getAttribute('data-f');
                draw();
            });

            findEl.addEventListener('input', function () {
                q = findEl.value.trim().toLowerCase();
                draw();
            });

            drawTabs();
            draw();
            document.getElementById('resBox').scrollIntoView({ behavior: 'smooth' });
        })();
        </script>
        @endisset

        <!-- LIEN VERS LES CONDITIONS / RÈGLES -->
        <div class="text-center mt-3">
            <button type="button" class="rules-link" data-bs-toggle="modal" data-bs-target="#rulesModal">
                <i class="fa-solid fa-circle-info"></i>
                Voir les conditions appliquées à l'intervention liée
            </button>
        </div>

    </div>

    <!-- MODAL CONDITIONS / RÈGLES -->
    <div class="modal fade rules-modal" id="rulesModal" tabindex="-1" aria-labelledby="rulesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="section-head mb-0">
                        <div class="section-icon">
                            <i class="fa-solid fa-list-check"></i>
                        </div>
                        <div>
                            <h2 id="rulesModalLabel">Conditions appliquées à l'intervention liée</h2>
                            <small>-1 = intervention précédente la plus proche du même FYT · +1 = suivante la plus proche.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close mt-1" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>

                <div class="modal-body">
                    <div class="rules-table-wrap">
                        <table class="rules-table">
                            <thead>
                                <tr>
                                    <th>Catégorie</th>
                                    <th>Sens</th>
                                    <th>Statut</th>
                                    <th>Typologie</th>
                                    <th>Ticket</th>
                                    <th>Code clôture</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>Garantie RACC</td><td><span class="tag">-1</span></td><td>OK</td><td>Racc</td><td>—</td><td>—</td></tr>
                                <tr><td>Garantie SAV</td><td><span class="tag">-1</span></td><td>OK / NOK</td><td>PRESTA / SAV</td><td>différent</td><td>—</td></tr>
                                <tr><td>Suivi par reprise Racc</td><td><span class="tag">+1</span></td><td>OK / NOK</td><td>PRESTA / SAV</td><td>même</td><td>RET1b</td></tr>
                                <tr><td>NOK COMPLEXE</td><td><span class="tag">-1</span></td><td>OK / NOK</td><td>PRESTA / SAV</td><td>même</td><td>SNR3H, INR2F, INR4b</td></tr>
                                <tr><td>NOK POST RET</td><td><span class="tag">+1</span></td><td>OK / NOK</td><td>PRESTA / SAV</td><td>même</td><td>—</td></tr>
                                <tr><td>Problème d'accès PM-PBO</td><td><span class="tag">+1</span></td><td>OK</td><td>PRESTA / SAV</td><td>même</td><td>RET*</td></tr>
                                <tr><td>Répétition d'accès</td><td><span class="tag">-1</span></td><td>—</td><td>PRESTA / SAV</td><td>même</td><td>INR*</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="rule-callout">
                        <i class="fa-solid fa-layer-group me-1 text-primary"></i>
                        <b>SAV Groupé Bundle :</b> Validé si une autre intervention du même ID Bundle a été payée avec déplacement, sinon Contestable.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- INTERACTIONS UI (Drag & Drop, chip, stepper, saisie manuelle, loader & chrono) -->
    <script>
    (function () {
        var form = document.getElementById('gForm');
        var manualForm = document.getElementById('manualForm');
        var manualSaveBtn = document.getElementById('manualSaveBtn');
        var inp = document.getElementById('cls');
        var go = document.getElementById('go');
        var hint = document.getElementById('fn');
        var defaultHint = hint ? hint.textContent : '';
        var resetBtn = document.getElementById('reset-btn');
        var overlay = document.getElementById('loading-overlay');
        var loadingTitle = document.getElementById('loading-title');
        var defaultLoadingTitle = loadingTitle ? loadingTitle.textContent : 'Analyse des garanties en cours...';
        var timeEl = document.getElementById('elapsed-time');
        var steps = document.querySelectorAll('#stepper .step');
        var hasResult = {{ isset($result) ? 'true' : 'false' }};
        var timer = null, t0 = 0;

        function fmtSize(b) {
            if (b < 1024) return b + ' o';
            if (b < 1048576) return (b / 1024).toFixed(1) + ' Ko';
            return (b / 1048576).toFixed(1) + ' Mo';
        }

        function setSteps(n) {
            steps.forEach(function (s) {
                var i = parseInt(s.dataset.step, 10);
                s.classList.toggle('is-done', i < n);
                s.classList.toggle('is-active', i === n);
            });
        }

        function sync() {
            var hasFile = inp && inp.files.length > 0;
            go.disabled = !hasFile;
            if (hasFile) {
                hint.textContent = 'Fichier choisi : ' + inp.files[0].name;
                setSteps(2);
            } else {
                hint.textContent = defaultHint;
                setSteps(hasResult ? 3 : 1);
            }
        }

        function refreshBox(box) {
            var input = box.querySelector('input[type="file"]');
            var chip = box.querySelector('.file-chip');
            if (input.files.length) {
                var f = input.files[0];
                chip.querySelector('.file-chip-name').textContent = f.name;
                chip.querySelector('.file-chip-size').textContent = fmtSize(f.size);
                chip.hidden = false;
                box.classList.add('has-file');
            } else {
                chip.hidden = true;
                box.classList.remove('has-file');
            }
            sync();
        }

        document.querySelectorAll('[data-box]').forEach(function (box) {
            var input = box.querySelector('input[type="file"]');
            input.addEventListener('change', function () { refreshBox(box); });

            ['dragenter', 'dragover'].forEach(function (ev) {
                box.addEventListener(ev, function () { box.classList.add('is-drag'); });
            });
            ['dragleave', 'drop'].forEach(function (ev) {
                box.addEventListener(ev, function () { box.classList.remove('is-drag'); });
            });

            box.querySelector('.file-chip-clear').addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                input.value = '';
                refreshBox(box);
            });
        });

        resetBtn.addEventListener('click', function () {
            setTimeout(function () {
                document.querySelectorAll('[data-box]').forEach(refreshBox);
            }, 0);
        });

        function startLoader(customTitle) {
            if (loadingTitle) {
                loadingTitle.textContent = customTitle || defaultLoadingTitle;
            }
            overlay.style.display = 'flex';
            t0 = Date.now();
            clearInterval(timer);
            timeEl.textContent = '00:00';
            timer = setInterval(function () {
                var s = Math.floor((Date.now() - t0) / 1000);
                timeEl.textContent =
                    String(Math.floor(s / 60)).padStart(2, '0') + ':' +
                    String(s % 60).padStart(2, '0');
            }, 500);
        }

        function stopLoader() {
            overlay.style.display = 'none';
            if (loadingTitle) loadingTitle.textContent = defaultLoadingTitle;
            clearInterval(timer);
            timer = null;
            go.innerHTML = '<i class="fa-solid fa-gears"></i> Analyser';
            if (manualSaveBtn) {
                manualSaveBtn.disabled = false;
                manualSaveBtn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Enregistrer';
            }
            if (manualForm) {
                manualForm.querySelectorAll('.m-mt, .m-per').forEach(function (el) {
                    el.disabled = false;
                });
            }
            sync();
        }

        form.addEventListener('submit', function () {
            go.disabled = true;
            go.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Traitement en cours…';
            setSteps(3);
            startLoader();
            setTimeout(stopLoader, 60000);
        });

        if (manualForm) {
            manualForm.addEventListener('submit', function () {
                // Désactive les lignes où MT est vide pour n'envoyer que les paiements saisis
                manualForm.querySelectorAll('tbody tr').forEach(function (tr) {
                    var mt = tr.querySelector('.m-mt');
                    var per = tr.querySelector('.m-per');
                    if (mt && !mt.value.trim()) {
                        mt.disabled = true;
                        if (per) per.disabled = true;
                    }
                });
                if (manualSaveBtn) {
                    manualSaveBtn.disabled = true;
                    manualSaveBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Enregistrement…';
                }
                startLoader('Enregistrement et recalcul des verdicts...');
                setTimeout(stopLoader, 60000);
            });
        }

        window.addEventListener('pageshow', function (e) {
            if (e.persisted) stopLoader();
        });

        sync();
    })();
    </script>
</body>
</html>