<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name') }}</title>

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
           PALETTE : fond blanc + accents bleus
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

        * {
            box-sizing: border-box;
        }

        [hidden] {
            display: none !important;
        }

        html {
            scroll-behavior: smooth;
        }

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

        .circle:nth-child(1)  { width: 6px;  height: 6px;  left: 8%;  top: 20%; animation-duration: 12s; animation-delay: -3s;  }
        .circle:nth-child(2)  { width: 4px;  height: 4px;  left: 18%; top: 75%; animation-duration: 17s; animation-delay: -8s;  }
        .circle:nth-child(3)  { width: 8px;  height: 8px;  left: 28%; top: 15%; animation-duration: 20s; animation-delay: -10s; }
        .circle:nth-child(4)  { width: 5px;  height: 5px;  left: 38%; top: 85%; animation-duration: 14s; animation-delay: -5s;  }
        .circle:nth-child(5)  { width: 6px;  height: 6px;  left: 48%; top: 10%; animation-duration: 18s; animation-delay: -7s;  }
        .circle:nth-child(6)  { width: 4px;  height: 4px;  left: 58%; top: 80%; animation-duration: 15s; animation-delay: -4s;  }
        .circle:nth-child(7)  { width: 7px;  height: 7px;  left: 68%; top: 25%; animation-duration: 22s; animation-delay: -12s; }
        .circle:nth-child(8)  { width: 5px;  height: 5px;  left: 78%; top: 70%; animation-duration: 16s; animation-delay: -6s;  }
        .circle:nth-child(9)  { width: 9px;  height: 9px;  left: 88%; top: 15%; animation-duration: 19s; animation-delay: -9s;  }
        .circle:nth-child(10) { width: 4px;  height: 4px;  left: 93%; top: 85%; animation-duration: 13s; animation-delay: -2s;  }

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

            background: rgba(255, 255, 255, 0.82);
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
            gap: 12px;
        }

        .nav-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            padding: 7px 14px;
            border-radius: 50px;

            background: var(--blue-50);
            border: 1px solid var(--line);

            color: var(--blue-700);
            font-size: 12px;
            font-weight: 600;
        }

        .nav-pill .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.2);
        }


        .btn-nav {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 50px;
            border: 1px solid var(--line-strong);
            background: #ffffff;
            color: var(--blue-700);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .btn-nav:hover {
            background: var(--blue-50);
            border-color: var(--blue-500);
            color: var(--blue-800);
        }

        /* ✅ Bouton de la page active : en bleu */
        .btn-nav.active {
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(13, 99, 214, 0.3);
        }

        .btn-nav.active:hover {
            background: linear-gradient(135deg, var(--blue-800), var(--blue-500));
            border-color: transparent;
            color: #ffffff;
        }

        .nav-sep {
            width: 1px;
            height: 26px;
            background: var(--line-strong);
        }

        .btn-nav.b2b {
            background: #eef2ff;
            border-color: rgba(67, 56, 202, 0.35);
            color: #4338ca;
        }

        .btn-nav.b2b:hover {
            background: #4338ca;
            border-color: #4338ca;
            color: #ffffff;
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.07);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #c62828;

            padding: 8px 18px;
            border-radius: 50px;

            font-size: 13px;
            font-weight: 600;

            transition: all 0.25s ease;

            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-logout:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;

            box-shadow: 0 8px 20px rgba(220, 38, 38, 0.3);
            transform: translateY(-1px);
        }


        /* =====================================================
           CARTE PRINCIPALE
        ===================================================== */

        .main-wrap {
            padding-top: 32px;
            padding-bottom: 32px;
        }

        .card-custom {
            position: relative;

            border: 1px solid var(--line);
            border-radius: 28px;

            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);

            box-shadow:
                0 30px 70px rgba(13, 79, 179, 0.15),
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

        .reveal {
            animation: riseIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .reveal.d1 { animation-delay: 0.10s; }
        .reveal.d2 { animation-delay: 0.20s; }
        .reveal.d3 { animation-delay: 0.30s; }
        .reveal.d4 { animation-delay: 0.40s; }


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
           ÉTAPES
        ===================================================== */

        .stepper {
            list-style: none;
            margin: 26px auto 30px;
            padding: 0;

            display: flex;
            align-items: flex-start;

            max-width: 560px;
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

        .step:first-child::before {
            display: none;
        }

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

        .step-dot .ck {
            display: none;
            font-size: 12px;
        }

        .step.is-active,
        .step.is-done {
            color: var(--blue-800);
        }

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
           ZONES DE DÉPÔT DES FICHIERS
        ===================================================== */

        .file-upload-box {
            position: relative;

            height: 100%;
            min-height: 168px;

            padding: 16px;

            border: 1.5px dashed var(--line-strong);
            border-radius: 18px;

            background: linear-gradient(180deg, #ffffff, var(--blue-50));

            display: flex;
            flex-direction: column;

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
            box-shadow: 0 14px 30px rgba(13, 99, 214, 0.16);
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

        .file-upload-label {
            color: var(--ink-700);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .file-upload-label .badge-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            width: 22px;
            height: 22px;

            border-radius: 7px;

            font-size: 11px;
            font-weight: 700;

            background: var(--blue-100);
            color: var(--blue-700);

            border: 1px solid rgba(13, 99, 214, 0.3);
        }

        .file-upload-label .optional {
            color: var(--ink-400);
            font-size: 11px;
            font-weight: 500;
            margin-left: auto;

            padding: 2px 8px;
            border-radius: 50px;
            background: var(--blue-50);
            border: 1px solid var(--line);
        }

        .file-upload-label .required-tag {
            color: #dc2626;
            font-size: 11px;
            font-weight: 600;
            margin-left: auto;

            padding: 2px 8px;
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

            gap: 4px;
            padding-top: 8px;
        }

        .drop-icon {
            width: 44px;
            height: 44px;

            border-radius: 14px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: var(--blue-100);
            color: var(--blue-600);

            font-size: 19px;

            margin-bottom: 6px;

            transition: all 0.3s ease;
        }

        .file-upload-box:hover .drop-icon,
        .file-upload-box.is-drag .drop-icon {
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(13, 99, 214, 0.3);
        }

        .drop-text {
            color: var(--ink-700);
            font-size: 12.5px;
            font-weight: 600;
        }

        .drop-text span {
            color: var(--blue-600);
        }

        .drop-sub {
            color: var(--ink-400);
            font-size: 11px;
        }

        .file-upload-box.has-file .drop-zone {
            display: none;
        }

        .file-chip {
            position: relative;
            z-index: 3;

            margin: auto 0 4px;

            display: flex;
            align-items: center;
            gap: 10px;

            padding: 10px 12px;

            border-radius: 14px;

            background: var(--blue-50);
            border: 1px solid var(--line);

            animation: riseIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .file-chip-icon {
            width: 36px;
            height: 36px;
            flex-shrink: 0;

            border-radius: 10px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            color: #ffffff;
            font-size: 15px;
        }

        .file-chip-info {
            min-width: 0;
            flex: 1;
        }

        .file-chip-name {
            color: var(--ink-900);
            font-size: 12.5px;
            font-weight: 700;

            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .file-chip-size {
            color: var(--ink-500);
            font-size: 11px;
        }

        .file-chip-clear {
            flex-shrink: 0;

            width: 26px;
            height: 26px;

            border: none;
            border-radius: 50%;

            background: #ffffff;
            color: var(--ink-500);
            border: 1px solid var(--line);

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 11px;

            cursor: pointer;
            transition: all 0.2s ease;
        }

        .file-chip-clear:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }


        /* =====================================================
           CHOIX DU TYPE DE FACTURE
        ===================================================== */

        .mode-title {
            color: var(--ink-700);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .mode-title i {
            color: var(--blue-600);
        }

        .mode-option {
            position: relative;
            display: block;
            height: 100%;
            cursor: pointer;
        }

        .mode-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .mode-card {
            position: relative;

            display: flex;
            align-items: center;
            gap: 14px;

            padding: 16px 18px;

            border: 1.5px solid var(--line);
            border-radius: 16px;

            background: #ffffff;

            transition: all 0.25s ease;

            height: 100%;
        }

        .mode-card .mode-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;

            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: var(--blue-100);
            border: 1px solid rgba(13, 99, 214, 0.28);
            color: var(--blue-600);

            font-size: 17px;

            transition: all 0.25s ease;
        }

        .mode-card .mode-name {
            color: var(--ink-900);
            font-size: 14px;
            font-weight: 700;
            line-height: 1.2;
        }

        .mode-card .mode-desc {
            color: var(--ink-500);
            font-size: 11.5px;
            margin-top: 3px;
        }

        .mode-check {
            position: absolute;
            top: 12px;
            right: 14px;

            width: 20px;
            height: 20px;

            border-radius: 50%;
            border: 1.5px solid var(--line-strong);

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 10px;
            color: transparent;

            transition: all 0.25s ease;
        }

        .mode-option:hover .mode-card {
            border-color: var(--blue-400);
            background: var(--blue-50);
            transform: translateY(-2px);
        }

        .mode-option input:checked + .mode-card {
            border-color: var(--blue-600);
            background: var(--blue-50);
            box-shadow: 0 10px 24px rgba(13, 99, 214, 0.18);
        }

        .mode-option input:checked + .mode-card .mode-icon {
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 8px 16px rgba(13, 99, 214, 0.3);
        }

        .mode-option input:checked + .mode-card .mode-check {
            background: var(--blue-600);
            border-color: var(--blue-600);
            color: #ffffff;
        }

        .mode-option input:focus-visible + .mode-card {
            box-shadow: 0 0 0 4px rgba(26, 122, 240, 0.28);
        }


        /* =====================================================
           BOUTONS
        ===================================================== */

        .actions {
            border-top: 1px solid var(--line);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--blue-700) 0%, var(--blue-500) 50%, var(--blue-400) 100%);
            background-size: 200% 200%;

            border: none;
            color: #ffffff;

            padding: 13px 30px;

            border-radius: 50px;

            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.2px;

            box-shadow:
                0 12px 26px rgba(13, 99, 214, 0.36),
                0 0 0 1px rgba(255, 255, 255, 0.25) inset;

            transition: all 0.3s ease;

            position: relative;
            overflow: hidden;
        }

        .btn-primary-custom::after {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.4),
                transparent
            );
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

        .btn-primary-custom:hover::after {
            left: 100%;
        }

        .btn-primary-custom:disabled {
            color: #ffffff;
            opacity: 0.85;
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
            margin-top: 18px;

            color: var(--ink-400);
            font-size: 11.5px;
            text-align: center;
        }

        .foot-note i {
            color: var(--blue-500);
            margin-right: 4px;
        }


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

        .alert-modern .btn-close {
            opacity: 0.6;
        }

        .alert-success-modern {
            border-radius: 14px;
            font-size: 13px;
            padding: 12px 16px;
            margin-bottom: 20px;

            border: 1px solid rgba(22, 163, 74, 0.35);
            background: #f0fdf4;
            color: #166534;

            animation: successAppear 0.5s cubic-bezier(0.16, 1, 0.3, 1);

            box-shadow: 0 6px 18px rgba(22, 163, 74, 0.12);
        }

        .alert-success-modern .btn-close {
            opacity: 0.6;
        }

        .alert-success-modern i {
            color: #16a34a;
        }

        @keyframes successAppear {
            from {
                opacity: 0;
                transform: translateY(-10px) scale(0.98);
                filter: blur(4px);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
                filter: blur(0);
            }
        }


        /* =====================================================
           LOADING OVERLAY
        ===================================================== */

        #loading-overlay {
            display: none;

            position: fixed;
            top: 0;
            left: 0;

            width: 100%;
            height: 100%;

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
           SCROLLBAR
        ===================================================== */

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--blue-50);
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(13, 99, 214, 0.35);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(13, 99, 214, 0.55);
        }


        /* =====================================================
           RESPONSIVE + MOUVEMENT RÉDUIT
        ===================================================== */

        @media (max-width: 768px) {

            .navbar-custom {
                padding: 10px 16px !important;
            }

            .navbar-brand .brand-text {
                font-size: 14px;
            }

            .nav-pill,
            .nav-sep {
                display: none;
            }

            .dashboard-title {
                font-size: 22px;
            }

            .card-custom {
                border-radius: 22px;
            }

            .step {
                font-size: 10.5px;
            }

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

    <div class="background-circles">
        <span class="circle"></span><span class="circle"></span><span class="circle"></span>
        <span class="circle"></span><span class="circle"></span><span class="circle"></span>
        <span class="circle"></span><span class="circle"></span><span class="circle"></span>
        <span class="circle"></span>
    </div>

    <!-- LOADER -->
    <div id="loading-overlay">
        <div class="spinner-border" role="status"></div>
        <h6>Traitement des fichiers en cours...</h6>
        <div class="progress-track"><div class="progress-ind"></div></div>
        <p class="mb-3">Veuillez patienter quelques instants</p>
        <div class="elapsed">
            <i class="fa-regular fa-clock"></i>
            <span id="elapsed-time">00:00</span>
        </div>
    </div>

    <!-- NAVBAR -->
    <nav class="navbar navbar-custom">
        <div class="container-fluid">

            <span class="navbar-brand">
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
    <div class="container my-auto position-relative main-wrap" style="z-index: 10;">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">

                <div class="card card-custom p-4 p-md-5">

                    <!-- TITRE -->
                    <div class="text-center">
                        <div class="hero-icon">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </div>
                        <h3 class="dashboard-title">Tableau de Bord</h3>
                        <p class="dashboard-subtitle mb-0">
                            Importez l'Export 1 (fichier principal).<br>
                            Les 4 autres exports sont optionnels.
                        </p>
                    </div>

                    <!-- ÉTAPES -->
                    <ol class="stepper" id="stepper">
                        <li class="step is-active" data-step="1">
                            <div class="step-dot"><span class="n">1</span><i class="fa-solid fa-check ck"></i></div>
                            Importer
                        </li>
                        <li class="step" data-step="2">
                            <div class="step-dot"><span class="n">2</span><i class="fa-solid fa-check ck"></i></div>
                            Type de facture
                        </li>
                        <li class="step" data-step="3">
                            <div class="step-dot"><span class="n">3</span><i class="fa-solid fa-check ck"></i></div>
                            Télécharger
                        </li>
                    </ol>

                    @if(session('error'))
                        <div class="alert alert-modern alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-triangle-exclamation me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success-modern alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-circle-check me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- FORMULAIRE -->
                    <form
                        id="upload-form"
                        action="{{ route('process.excel') }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        <div class="row g-3 mb-4">

                            <!-- 1. EXPORT 1 · FACTURES -->
                            <div class="col-md-4 reveal d1">
                                <div class="file-upload-box" data-box>
                                    <label for="excel_file" class="file-upload-label">
                                        <span class="badge-num">1</span>
                                        Export 1 · Factures
                                        <span class="required-tag">requis</span>
                                    </label>

                                    <input
                                        type="file"
                                        name="excel_file"
                                        id="excel_file"
                                        required
                                        accept=".xlsx,.xls,.csv"
                                    >

                                    <div class="drop-zone">
                                        <div class="drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                        <div class="drop-text">Glissez ou <span>parcourez</span></div>
                                        <div class="drop-sub">.xlsx · .csv</div>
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
                            </div>

                            <!-- 2. EXPORT 2 · ISC SAV -->
                            <div class="col-md-4 reveal d2">
                                <div class="file-upload-box" data-box>
                                    <label for="isc_file" class="file-upload-label">
                                        <span class="badge-num">2</span>
                                        Export 2 · ISC SAV
                                        <span class="optional">optionnel</span>
                                    </label>

                                    <input
                                        type="file"
                                        name="isc_file"
                                        id="isc_file"
                                        
                                        accept=".xlsx,.xls,.csv"
                                    >

                                    <div class="drop-zone">
                                        <div class="drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                        <div class="drop-text">Glissez ou <span>parcourez</span></div>
                                        <div class="drop-sub">.xlsx · .csv</div>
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
                            </div>

                            <!-- 3. EXPORT 3 · GTI -->
                            <div class="col-md-4 reveal d3">
                                <div class="file-upload-box" data-box>
                                    <label for="gti_file" class="file-upload-label">
                                        <span class="badge-num">3</span>
                                        Export 3 · GTI
                                        <span class="optional">optionnel</span>
                                    </label>

                                    <input
                                        type="file"
                                        name="gti_file"
                                        id="gti_file"
                                        
                                        accept=".xlsx,.xls,.csv"
                                    >

                                    <div class="drop-zone">
                                        <div class="drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                        <div class="drop-text">Glissez ou <span>parcourez</span></div>
                                        <div class="drop-sub">.xlsx · .csv</div>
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
                            </div>

                            <!-- 4. EXPORT 4 · SAV MC -->
                            <div class="col-md-6 reveal d4">
                                <div class="file-upload-box" data-box>
                                    <label for="sav_mc_file" class="file-upload-label">
                                        <span class="badge-num">4</span>
                                        Export 4 · SAV MC
                                        <span class="optional">optionnel</span>
                                    </label>

                                    <input
                                        type="file"
                                        name="sav_mc_file"
                                        id="sav_mc_file"
                                        
                                        accept=".xlsx,.xls,.csv"
                                    >

                                    <div class="drop-zone">
                                        <div class="drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                        <div class="drop-text">Glissez ou <span>parcourez</span></div>
                                        <div class="drop-sub">.xlsx · .csv</div>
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
                            </div>

                            <!-- 5. EXPORT 5 · PBO PHOTO NACELLE -->
                            <div class="col-md-6 reveal d4">
                                <div class="file-upload-box" data-box>
                                    <label for="third_file" class="file-upload-label">
                                        <span class="badge-num">5</span>
                                        Export 5 · PBO Photo Nacelle
                                        <span class="optional">optionnel</span>
                                    </label>

                                    <input
                                        type="file"
                                        name="third_file"
                                        id="third_file"
                                        
                                        accept=".xlsx,.xls,.csv"
                                    >

                                    <div class="drop-zone">
                                        <div class="drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                        <div class="drop-text">Glissez ou <span>parcourez</span></div>
                                        <div class="drop-sub">.xlsx · .csv</div>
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
                            </div>

                        </div>

                        <!-- TYPE DE FACTURE -->
                        <div class="mb-4 reveal d4">

                            <div class="mode-title">
                                <i class="fa-solid fa-file-invoice"></i>
                                Facture à télécharger
                            </div>

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="mode-option">
                                        <input type="radio" name="facture_mode" value="kyntus" checked>
                                        <span class="mode-card">
                                            <span class="mode-icon"><i class="fa-solid fa-file-excel"></i></span>
                                            <span>
                                                <span class="mode-name d-block">Facture Kyntus</span>
                                                <span class="mode-desc d-block">Un seul fichier Excel</span>
                                            </span>
                                            <span class="mode-check"><i class="fa-solid fa-check"></i></span>
                                        </span>
                                    </label>
                                </div>

                                <div class="col-md-6">
                                    <label class="mode-option">
                                        <input type="radio" name="facture_mode" value="tisseo">
                                        <span class="mode-card">
                                            <span class="mode-icon"><i class="fa-solid fa-file-excel"></i></span>
                                            <span>
                                                <span class="mode-name d-block">Facture Tisseo</span>
                                                <span class="mode-desc d-block">Un seul fichier Excel</span>
                                            </span>
                                            <span class="mode-check"><i class="fa-solid fa-check"></i></span>
                                        </span>
                                    </label>
                                </div>

                            </div>
                        </div>

                        <!-- BOUTONS -->
                        <div class="actions d-flex justify-content-between align-items-center pt-3">

                            <button type="reset" id="reset-btn" class="btn-reset">
                                <i class="fa-solid fa-rotate-left me-1"></i>
                                Réinitialiser
                            </button>

                            <button type="submit" id="submit-btn" class="btn-primary-custom">
                                <i class="fa-solid fa-gears me-1"></i>
                                Traiter et Télécharger
                            </button>

                        </div>

                        <div class="foot-note">
                            <i class="fa-solid fa-lock"></i>
                            Vos fichiers sont traités uniquement pour générer la facture.
                        </div>

                    </form>

                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    <!-- =========================================
         SCRIPT DE TRAITEMENT
    ========================================== -->

    <script>

        const uploadForm = document.getElementById('upload-form');
        const loadingOverlay = document.getElementById('loading-overlay');
        const submitBtn = document.getElementById('submit-btn');
        const resetBtn = document.getElementById('reset-btn');


        /* =====================================================
           FONCTION TOAST SUCCÈS
        ===================================================== */

        function showSuccessToast(message) {

            let container = document.getElementById('toast-container');

            if (!container) {

                container = document.createElement('div');
                container.id = 'toast-container';

                container.style.cssText = `
                    position: fixed;
                    top: 90px;
                    right: 24px;
                    z-index: 99999;
                    display: flex;
                    flex-direction: column;
                    gap: 12px;
                    pointer-events: none;
                `;

                document.body.appendChild(container);
            }


            const toast = document.createElement('div');

            toast.style.cssText = `
                background: #ffffff;
                backdrop-filter: blur(20px);
                border: 1px solid rgba(22, 163, 74, 0.35);
                border-left: 4px solid #16a34a;
                border-radius: 14px;
                padding: 14px 20px;
                color: #0f1f3d;
                font-size: 13.5px;
                font-weight: 600;
                display: flex;
                align-items: center;
                gap: 10px;
                min-width: 300px;
                box-shadow:
                    0 15px 40px rgba(13, 79, 179, 0.18),
                    0 0 20px rgba(22, 163, 74, 0.12);
                pointer-events: auto;
                opacity: 0;
                transform: translateX(120%);
                transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            `;

            toast.innerHTML = `
                <i class="fa-solid fa-circle-check"
                   style="color:#16a34a;font-size:18px;"
                ></i>
                <span>${message}</span>
            `;

            container.appendChild(toast);


            requestAnimationFrame(() => {
                toast.style.opacity = '1';
                toast.style.transform = 'translateX(0)';
            });


            setTimeout(() => {

                toast.style.opacity = '0';
                toast.style.transform = 'translateX(120%)';

                setTimeout(() => toast.remove(), 500);

            }, 4000);
        }


        /* =====================================================
           SOUMISSION DU FORMULAIRE
        ===================================================== */

        uploadForm.addEventListener('submit', async function(event) {

            event.preventDefault();

            loadingOverlay.style.display = 'flex';

            submitBtn.disabled = true;

            submitBtn.innerHTML = `
                <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                Traitement...
            `;


            try {

                const formData = new FormData(uploadForm);

                const response = await fetch(
                    uploadForm.action,
                    {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }
                );


                const contentType = response.headers.get('content-type') || '';


                if (contentType.includes('text/html')) {

                    const html = await response.text();

                    document.open();
                    document.write(html);
                    document.close();

                    return;
                }


                if (!response.ok) {

                    throw new Error(
                        'Une erreur est survenue pendant le traitement.'
                    );
                }


                const blob = await response.blob();


                const contentDisposition =
                    response.headers.get('Content-Disposition');


                let fileName = 'facture.xlsx';


                if (contentDisposition) {

                    const match = contentDisposition.match(
                        /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/
                    );

                    if (match && match[1]) {

                        fileName = match[1].replace(/['"]/g, '');
                    }
                }


                const url = window.URL.createObjectURL(blob);

                const downloadLink = document.createElement('a');

                downloadLink.href = url;
                downloadLink.download = fileName;

                document.body.appendChild(downloadLink);

                downloadLink.click();

                downloadLink.remove();

                window.URL.revokeObjectURL(url);


                /* =========================================
                   ✅ AFFICHER LE TOAST DE SUCCÈS
                ========================================= */

                if (response.headers.get('X-Archived') === '0') {
                    showSuccessToast('Téléchargement lancé — mais la facture n\'a PAS été archivée (voir storage/logs/laravel.log)');
                } else {
                    showSuccessToast('Fichier traité avec succès — Téléchargement lancé et facture archivée !');
                }


            } catch (error) {

                console.error(error);

                alert(
                    'Une erreur est survenue pendant le traitement du fichier.'
                );


            } finally {

                loadingOverlay.style.display = 'none';

                submitBtn.disabled = false;

                submitBtn.innerHTML = `
                    <i class="fa-solid fa-gears me-1"></i>
                    Traiter et Télécharger
                `;

            }

        });


        /* =====================================================
           BOUTON RÉINITIALISER
        ===================================================== */

        resetBtn.addEventListener('click', function() {

            loadingOverlay.style.display = 'none';

            submitBtn.disabled = false;

            submitBtn.innerHTML = `
                <i class="fa-solid fa-gears me-1"></i>
                Traiter et Télécharger
            `;

        });

    </script>


    <!-- =========================================
         INTERACTIONS UI (fichiers, étapes, chrono)
    ========================================== -->
    <script>
        (function () {

            const form = document.getElementById('upload-form');
            const steps = document.querySelectorAll('#stepper .step');

            function fmtSize(b) {
                if (b < 1024) return b + ' o';
                if (b < 1048576) return (b / 1024).toFixed(1) + ' Ko';
                return (b / 1048576).toFixed(1) + ' Mo';
            }

            function setSteps(n) {
                steps.forEach(function (s) {
                    const i = parseInt(s.dataset.step, 10);
                    s.classList.toggle('is-done', i < n);
                    s.classList.toggle('is-active', i === n);
                });
            }

            function refreshSteps() {
                const main = document.getElementById('excel_file');
                if (!main.files.length) { setSteps(1); return; }
                setSteps(2);
            }

            function refreshBox(box) {
                const input = box.querySelector('input[type="file"]');
                const chip = box.querySelector('.file-chip');
                if (input.files.length) {
                    const f = input.files[0];
                    chip.querySelector('.file-chip-name').textContent = f.name;
                    chip.querySelector('.file-chip-size').textContent = fmtSize(f.size);
                    chip.hidden = false;
                    box.classList.add('has-file');
                } else {
                    chip.hidden = true;
                    box.classList.remove('has-file');
                }
                refreshSteps();
            }

            document.querySelectorAll('[data-box]').forEach(function (box) {
                const input = box.querySelector('input[type="file"]');

                input.addEventListener('change', function () { refreshBox(box); });

                ['dragenter', 'dragover'].forEach(function (ev) {
                    box.addEventListener(ev, function () { box.classList.add('is-drag'); });
                });
                ['dragleave', 'drop'].forEach(function (ev) {
                    box.addEventListener(ev, function () { box.classList.remove('is-drag'); });
                });

                box.querySelector('.file-chip-clear').addEventListener('click', function (e) {
                    e.preventDefault();
                    input.value = '';
                    refreshBox(box);
                });
            });

            document.getElementById('reset-btn').addEventListener('click', function () {
                setTimeout(function () {
                    document.querySelectorAll('[data-box]').forEach(refreshBox);
                }, 0);
            });

            /* Chronomètre pendant le traitement */
            const overlay = document.getElementById('loading-overlay');
            const timeEl = document.getElementById('elapsed-time');
            let timer = null, t0 = 0;

            function tick() {
                const s = Math.floor((Date.now() - t0) / 1000);
                timeEl.textContent =
                    String(Math.floor(s / 60)).padStart(2, '0') + ':' +
                    String(s % 60).padStart(2, '0');
            }

            new MutationObserver(function () {
                const visible = overlay.style.display === 'flex';
                if (visible && !timer) {
                    t0 = Date.now(); tick();
                    timer = setInterval(tick, 500);
                    setSteps(3);
                } else if (!visible && timer) {
                    clearInterval(timer); timer = null;
                    refreshSteps();
                }
            }).observe(overlay, { attributes: true, attributeFilter: ['style'] });

            refreshSteps();
        })();
    </script>

</body>
</html>