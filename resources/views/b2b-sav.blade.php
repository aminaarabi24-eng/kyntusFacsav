<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture B2B SAV - {{ config('app.name') }}</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* =====================================================
           PALETTE ARCHIVE : fond blanc + accents bleus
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
            --ink-600: #3d4f73;
            --ink-500: #5a6b8f;
            --ink-400: #66779a;

            --green:      #16a34a;
            --green-bg:   #f0fdf4;
            --green-line: rgba(22, 163, 74, 0.35);

            --line:        rgba(13, 99, 214, 0.16);
            --line-strong: rgba(13, 99, 214, 0.42);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        html, body {
            min-height: 100vh;
            margin: 0;
            background: #ffffff;
            color: var(--ink-900);
            font-family: 'Inter', 'Segoe UI', -apple-system, Tahoma, sans-serif;
            position: relative;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* =====================================================
           FOND ANIMÉ (identique à Archive)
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

        .circle:nth-child(1)  { width: 6px; height: 6px; left: 8%;  top: 20%; animation-duration: 12s; animation-delay: -3s;  }
        .circle:nth-child(2)  { width: 4px; height: 4px; left: 18%; top: 75%; animation-duration: 17s; animation-delay: -8s;  }
        .circle:nth-child(3)  { width: 8px; height: 8px; left: 28%; top: 15%; animation-duration: 20s; animation-delay: -10s; }
        .circle:nth-child(4)  { width: 5px; height: 5px; left: 38%; top: 85%; animation-duration: 14s; animation-delay: -5s;  }
        .circle:nth-child(5)  { width: 6px; height: 6px; left: 48%; top: 10%; animation-duration: 18s; animation-delay: -7s;  }
        .circle:nth-child(6)  { width: 4px; height: 4px; left: 58%; top: 80%; animation-duration: 15s; animation-delay: -4s;  }
        .circle:nth-child(7)  { width: 7px; height: 7px; left: 68%; top: 25%; animation-duration: 22s; animation-delay: -12s; }
        .circle:nth-child(8)  { width: 5px; height: 5px; left: 78%; top: 70%; animation-duration: 16s; animation-delay: -6s;  }
        .circle:nth-child(9)  { width: 9px; height: 9px; left: 88%; top: 15%; animation-duration: 19s; animation-delay: -9s;  }
        .circle:nth-child(10) { width: 4px; height: 4px; left: 93%; top: 85%; animation-duration: 13s; animation-delay: -2s;  }

        @keyframes floatCircle {
            0%   { transform: translate(0, 0) scale(1);            opacity: 0.2; }
            25%  { transform: translate(60px, -80px) scale(1.3);   opacity: 0.7; }
            50%  { transform: translate(-40px, -150px) scale(0.8); opacity: 0.35; }
            75%  { transform: translate(90px, -60px) scale(1.2);   opacity: 0.6; }
            100% { transform: translate(0, 0) scale(1);            opacity: 0.2; }
        }

        /* =====================================================
           TOPBAR / NAVBAR (style Archive)
        ===================================================== */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 12px 24px;
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid var(--line);
            box-shadow: 0 4px 24px rgba(13, 79, 179, 0.07);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            letter-spacing: -0.3px;
            font-size: 18px;
        }

        .brand i {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #ffffff;
            background: linear-gradient(135deg, var(--blue-700) 0%, var(--blue-400) 100%);
            box-shadow:
                0 6px 18px rgba(13, 99, 214, 0.35),
                0 0 0 1px rgba(255, 255, 255, 0.35) inset;
        }

        .brand-text {
            background: linear-gradient(135deg, var(--blue-900), var(--blue-600));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .btn-nav:hover {
            background: var(--blue-50);
            border-color: var(--blue-500);
            color: var(--blue-800);
        }

        .btn-nav.primary,
        .btn-nav.active {
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 10px 22px rgba(13, 99, 214, 0.32);
        }

        .btn-nav.primary:hover,
        .btn-nav.active:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(13, 99, 214, 0.42);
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
           LAYOUT
        ===================================================== */
        .wrap {
            position: relative;
            z-index: 10;
            max-width: 1080px;
            margin: 0 auto;
            padding: 34px 20px 64px;
        }

        /* =====================================================
           HERO (compatible avec b2b-sav-month)
        ===================================================== */
        .hero {
            position: relative;
            overflow: hidden;
            border-radius: 28px;
            padding: 30px 34px;
            color: #ffffff;
            margin-bottom: 24px;
            background: linear-gradient(135deg, var(--blue-900) 0%, var(--blue-700) 55%, var(--blue-400) 120%);
            box-shadow:
                0 24px 55px rgba(13, 79, 179, 0.26),
                0 0 0 1px rgba(255, 255, 255, 0.25) inset;
            animation: riseIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .hero::after {
            content: "";
            position: absolute;
            right: -60px;
            top: -60px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.09);
        }

        .hero::before {
            content: "";
            position: absolute;
            right: 70px;
            bottom: -90px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
        }

        .hero-in {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .hero .ico {
            width: 68px;
            height: 68px;
            border-radius: 22px;
            display: grid;
            place-items: center;
            font-size: 28px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 12px 26px rgba(11, 42, 111, 0.28);
        }

        .hero h1 {
            margin: 0;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .hero p {
            margin: 6px 0 0;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.88);
            max-width: 580px;
            line-height: 1.5;
        }

        .hero p strong {
            color: #ffffff;
            font-weight: 800;
        }

        .badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 12px;
            padding: 5px 14px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.3);
            font-size: 11.5px;
            font-weight: 700;
        }

        /* =====================================================
           CARTE PRINCIPALE (style Archive)
        ===================================================== */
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
            padding: 32px 34px;
            margin-bottom: 24px;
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

        .card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 20px;
            font-size: 16px;
            font-weight: 800;
            color: var(--blue-900);
        }

        .card-title i {
            color: var(--blue-600);
        }

        /* =====================================================
           STEPPER
        ===================================================== */
        .stepper {
            display: flex;
            align-items: center;
            gap: 0;
            margin-bottom: 26px;
            padding: 16px 20px;
            border-radius: 18px;
            background: var(--blue-50);
            border: 1px solid var(--line);
        }

        .st {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
        }

        .st-num {
            width: 38px;
            height: 38px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 14px;
            background: var(--blue-100);
            color: var(--blue-700);
            border: 1px solid rgba(13, 99, 214, 0.22);
            flex-shrink: 0;
            transition: all 0.25s ease;
        }

        .st.active .st-num {
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            color: #ffffff;
            border-color: transparent;
            box-shadow: 0 8px 18px rgba(13, 99, 214, 0.32);
        }

        .st.done .st-num {
            background: linear-gradient(135deg, #15803d, #22c55e);
            color: #ffffff;
            border-color: transparent;
            box-shadow: 0 8px 18px rgba(22, 163, 74, 0.28);
        }

        .st-text h4 {
            margin: 0;
            font-size: 13.5px;
            font-weight: 800;
            color: var(--ink-900);
        }

        .st-text p {
            margin: 2px 0 0;
            font-size: 11.5px;
            color: var(--ink-500);
        }

        .st-line {
            flex: 0 0 70px;
            height: 2px;
            background: var(--line-strong);
            opacity: 0.45;
            margin: 0 14px;
            border-radius: 2px;
        }

        @media (max-width: 640px) {
            .st-line { flex: 0 0 22px; margin: 0 8px; }
            .st-text p { display: none; }
        }

        /* =====================================================
           ZONES D'UPLOAD
        ===================================================== */
        .upload-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 24px;
        }

        @media (max-width: 768px) {
            .upload-grid { grid-template-columns: 1fr; }
            .hero-in { flex-direction: column; align-items: flex-start; }
        }

        .upload-box > label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: 13px;
            color: var(--blue-900);
            margin-bottom: 10px;
        }

        .upload-box > label i {
            color: var(--blue-600);
        }

        .upload-box .num {
            display: inline-grid;
            place-items: center;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--blue-100);
            color: var(--blue-700);
            border: 1px solid rgba(13, 99, 214, 0.22);
            font-size: 11.5px;
            font-weight: 800;
        }

        .drop-zone {
            position: relative;
            border: 2px dashed var(--line-strong);
            border-radius: 20px;
            background: var(--blue-50);
            padding: 28px 18px;
            text-align: center;
            transition: all 0.25s ease;
            cursor: pointer;
            min-height: 185px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .drop-zone:hover {
            border-color: var(--blue-500);
            background: #ffffff;
            box-shadow: 0 12px 28px rgba(13, 99, 214, 0.14);
            transform: translateY(-2px);
        }

        .drop-zone.dragover {
            border-color: var(--blue-600);
            background: var(--blue-100);
            transform: scale(1.015);
            box-shadow: 0 0 0 4px rgba(26, 122, 240, 0.14);
        }

        .drop-zone.has-file {
            border-style: solid;
            border-color: var(--green);
            background: var(--green-bg);
            box-shadow: 0 10px 24px rgba(22, 163, 74, 0.12);
        }

        .drop-zone input[type=file] {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
        }

        .drop-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            font-size: 22px;
            color: #ffffff;
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            box-shadow: 0 10px 22px rgba(13, 99, 214, 0.3);
            margin-bottom: 12px;
            transition: all 0.25s ease;
        }

        .drop-zone.has-file .drop-icon {
            background: linear-gradient(135deg, #15803d, #22c55e);
            box-shadow: 0 10px 22px rgba(22, 163, 74, 0.28);
        }

        .drop-text {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--ink-900);
        }

        .drop-hint {
            font-size: 11.5px;
            color: var(--ink-500);
            margin-top: 4px;
        }

        .file-info {
            display: none;
            margin-top: 10px;
            font-size: 12.5px;
            font-weight: 700;
            color: #166534;
            word-break: break-all;
        }

        .file-info small {
            display: block;
            font-weight: 600;
            color: var(--ink-500);
            margin-top: 2px;
        }

        .drop-zone.has-file .file-info { display: block; }
        .drop-zone.has-file .drop-hint { display: none; }

        .btn-clear {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 3;
            display: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 1px solid rgba(239, 68, 68, 0.35);
            background: #ffffff;
            color: #c62828;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-clear:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .drop-zone.has-file .btn-clear {
            display: grid;
            place-items: center;
        }

        /* =====================================================
           BARRE D'ACTION & BOUTON PRINCIPAL
        ===================================================== */
        .action-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding-top: 22px;
            border-top: 1px solid var(--line);
        }

        .action-hint {
            font-size: 12.5px;
            color: var(--ink-500);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .action-hint i {
            color: var(--blue-600);
        }

        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-width: 260px;
            height: 48px;
            padding: 0 28px;
            border: 0;
            border-radius: 50px;
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            color: #ffffff;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 10px 22px rgba(13, 99, 214, 0.32);
        }

        .btn-primary-custom:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(13, 99, 214, 0.42);
        }

        .btn-primary-custom:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            box-shadow: none;
        }

        .btn-primary-custom.loading {
            cursor: progress;
        }

        @media (max-width: 640px) {
            .btn-primary-custom { width: 100%; }
        }

        /* =====================================================
           ALERTES (style Archive)
        ===================================================== */
        .alert-box {
            display: none;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .alert-box.show,
        .alert-box.static {
            display: flex;
        }

        .alert-err {
            border: 1px solid rgba(220, 38, 38, 0.3);
            background: #fef2f2;
            color: #b91c1c;
        }

        .alert-ok {
            border: 1px solid var(--green-line);
            background: var(--green-bg);
            color: #166534;
            box-shadow: 0 6px 18px rgba(22, 163, 74, 0.12);
            animation: successAppear 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .alert-ok i {
            color: var(--green);
        }

        @keyframes successAppear {
            from { opacity: 0; transform: translateY(-10px) scale(0.98); filter: blur(4px); }
            to   { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
        }

        /* =====================================================
           CARTES INFO (si utilisées par b2b-sav-month)
        ===================================================== */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        @media (max-width: 768px) {
            .info-grid { grid-template-columns: 1fr; }
        }

        .info-item {
            display: flex;
            gap: 14px;
            padding: 16px 18px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--line);
            box-shadow: 0 12px 30px rgba(13, 79, 179, 0.09);
        }

        .info-item i {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            color: #ffffff;
            box-shadow: 0 8px 18px rgba(13, 99, 214, 0.3);
            font-size: 16px;
        }

        .info-item h5 {
            margin: 0;
            font-size: 13px;
            font-weight: 800;
            color: var(--ink-900);
        }

        .info-item p {
            margin: 3px 0 0;
            font-size: 12px;
            color: var(--ink-500);
            line-height: 1.45;
        }

        /* =====================================================
           SCROLLBAR & ACCESSIBILITÉ
        ===================================================== */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--blue-50); }
        ::-webkit-scrollbar-thumb {
            background: rgba(13, 99, 214, 0.35);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover { background: rgba(13, 99, 214, 0.55); }

        .btn-nav:focus-visible,
        .btn-logout:focus-visible,
        .btn-primary-custom:focus-visible,
        .btn-clear:focus-visible {
            outline: 2px solid var(--blue-600);
            outline-offset: 2px;
        }

        @media (max-width: 768px) {
            .topbar { padding: 10px 16px; }
            .brand { font-size: 15px; }
            .wrap { padding: 22px 14px 48px; }
            .card-custom { padding: 22px 18px; border-radius: 22px; }
            .hero { padding: 24px 20px; border-radius: 22px; }
            .hero h1 { font-size: 21px; }
            .stepper { padding: 14px 12px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
@include('partials.theme')
</head>
<body>

<div class="aurora"></div>
<div class="grid-overlay"></div>
<div class="background-circles">
    <span class="circle"></span><span class="circle"></span><span class="circle"></span>
    <span class="circle"></span><span class="circle"></span><span class="circle"></span>
    <span class="circle"></span><span class="circle"></span><span class="circle"></span>
    <span class="circle"></span>
</div>

<div class="topbar">
    <span class="brand">
        <i class="fa-solid fa-file-invoice"></i>
        <span class="brand-text">Gestion des Factures B2B</span>
    </span>
    <div class="d-flex gap-2 flex-wrap align-items-center">
        <a href="{{ route('home') }}" class="btn-nav"><i class="fa-solid fa-house"></i> Accueil</a>
        @includeIf('b2b-nav', ['active' => 'sav'])
        <button type="button" class="theme-toggle" data-theme-toggle title="Mode sombre / clair" aria-label="Changer de thème"><i class="fa-solid fa-moon"></i></button>

        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button>
        </form>
    </div>
</div>

<div class="wrap">

    @include('b2b-sav-month', ['part' => 'top'])

    <!-- FORMULAIRE -->
    <div class="card-custom">

        <div class="stepper">
            <div class="st active" id="st1">
                <div class="st-num">1</div>
                <div class="st-text"><h4>Importer</h4><p>Les deux fichiers Excel</p></div>
            </div>
            <div class="st-line"></div>
            <div class="st" id="st2">
                <div class="st-num">2</div>
                <div class="st-text"><h4>Générer</h4><p>Calcul et export Excel</p></div>
            </div>
        </div>

        @if($errors->any())
            <div class="alert-box alert-err static"><i class="fa-solid fa-circle-exclamation"></i> <span>{{ $errors->first() }}</span></div>
        @endif
        <div class="alert-box alert-err" id="jsError"><i class="fa-solid fa-circle-exclamation"></i> <span></span></div>
        <div class="alert-box alert-ok" id="jsOk"><i class="fa-solid fa-circle-check"></i> <span></span></div>

        <form action="{{ route('b2b.sav.generate') }}" method="POST" enctype="multipart/form-data" id="savForm">
            @csrf

            <div class="upload-grid">
                <!-- Export 1 -->
                <div class="upload-box">
                    <label><span class="num">1</span> <i class="fa-solid fa-file-excel"></i> Export « ID RDV » <span class="text-danger">*</span></label>
                    <div class="drop-zone" id="drop1">
                        <input type="file" name="intervention" accept=".xlsx,.xls,.csv" required id="file1">
                        <button type="button" class="btn-clear" data-clear="file1" title="Retirer le fichier" aria-label="Retirer le fichier 1"><i class="fa-solid fa-xmark"></i></button>
                        <div class="drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                        <div class="drop-text">Glissez le fichier ici</div>
                        <div class="drop-hint">ou cliquez pour parcourir · .xlsx, .xls, .csv</div>
                        <div class="file-info" id="name1"></div>
                    </div>
                </div>

                <!-- Export 2 -->
                <div class="upload-box">
                    <label><span class="num">2</span> <i class="fa-solid fa-file-excel"></i> Export « SAV B2B » <span class="text-danger">*</span></label>
                    <div class="drop-zone" id="drop2">
                        <input type="file" name="validation_cr" accept=".xlsx,.xls,.csv" required id="file2">
                        <button type="button" class="btn-clear" data-clear="file2" title="Retirer le fichier" aria-label="Retirer le fichier 2"><i class="fa-solid fa-xmark"></i></button>
                        <div class="drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                        <div class="drop-text">Glissez le fichier ici</div>
                        <div class="drop-hint">ou cliquez pour parcourir · .xlsx, .xls, .csv</div>
                        <div class="file-info" id="name2"></div>
                    </div>
                </div>
            </div>

            <div class="action-bar">
                <div class="action-hint">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>Les EP sont reliés par leur numéro. Aucun métrage requis pour le SAV.</span>
                </div>
                <button type="submit" class="btn-primary-custom" id="btnSubmit" disabled>
                    <i class="fa-solid fa-wand-magic-sparkles"></i> <span>Importer et générer</span>
                </button>
            </div>
        </form>
    </div>

    <!-- DÉTAIL DU MOIS (passages, doublons, écarts) -->
    @include('b2b-sav-month', ['part' => 'detail'])
</div>

<script>
(function () {
    const form   = document.getElementById('savForm');
    const btn    = document.getElementById('btnSubmit');
    const btnTxt = btn.querySelector('span');
    const btnIco = btn.querySelector('i');
    const jsErr  = document.getElementById('jsError');
    const jsOk   = document.getElementById('jsOk');
    const st1    = document.getElementById('st1');
    const st2    = document.getElementById('st2');
    const BTN_HTML = { ico: btnIco.className, txt: btnTxt.textContent };

    function fmtSize(b) {
        if (b < 1024) return b + ' o';
        if (b < 1048576) return (b / 1024).toFixed(1) + ' Ko';
        return (b / 1048576).toFixed(2) + ' Mo';
    }

    function refresh() {
        const ok = document.getElementById('file1').files.length > 0 && document.getElementById('file2').files.length > 0;
        btn.disabled = !ok;
        st1.classList.toggle('done', ok);
        st1.classList.toggle('active', !ok);
        st2.classList.toggle('active', ok);
    }

    function showFile(input, infoId, zoneId) {
        const info = document.getElementById(infoId);
        const zone = document.getElementById(zoneId);
        if (input.files && input.files.length > 0) {
            const f = input.files[0];
            info.textContent = '';
            const ico = document.createElement('i');
            ico.className = 'fa-solid fa-circle-check';
            info.appendChild(ico);
            info.appendChild(document.createTextNode(' ' + f.name));
            const small = document.createElement('small');
            small.textContent = fmtSize(f.size);
            info.appendChild(small);
            zone.classList.add('has-file');
        } else {
            info.textContent = '';
            zone.classList.remove('has-file');
        }
        refresh();
    }

    [['file1', 'name1', 'drop1'], ['file2', 'name2', 'drop2']].forEach(function (c) {
        const input = document.getElementById(c[0]);
        const zone  = document.getElementById(c[2]);

        input.addEventListener('change', function () { showFile(input, c[1], c[2]); });

        ['dragenter', 'dragover'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add('dragover'); });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.remove('dragover'); });
        });
        zone.addEventListener('drop', function (e) {
            if (e.dataTransfer && e.dataTransfer.files.length > 0) {
                input.files = e.dataTransfer.files;
                showFile(input, c[1], c[2]);
            }
        });
    });

    document.querySelectorAll('[data-clear]').forEach(function (b) {
        b.addEventListener('click', function (e) {
            e.preventDefault(); e.stopPropagation();
            const input = document.getElementById(b.dataset.clear);
            input.value = '';
            input.dispatchEvent(new Event('change'));
        });
    });

    function setLoading(on) {
        btn.classList.toggle('loading', on);
        if (on) {
            btn.disabled = true;
            btnIco.className = 'fa-solid fa-spinner fa-spin';
            btnTxt.textContent = 'Génération en cours...';
        } else {
            btnIco.className = BTN_HTML.ico;
            btnTxt.textContent = BTN_HTML.txt;
            refresh();
        }
    }

    function showMsg(el, msg) {
        jsErr.classList.remove('show'); jsOk.classList.remove('show');
        document.querySelectorAll('.alert-box.static').forEach(function (a) { a.style.display = 'none'; });
        if (!msg) return;
        el.querySelector('span').textContent = msg;
        el.classList.add('show');
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    form.addEventListener('submit', function () {
        const token = Date.now().toString(36) + Math.random().toString(36).slice(2, 10);
        let hidden = form.querySelector('input[name="download_token"]');
        if (!hidden) {
            hidden = document.createElement('input');
            hidden.type = 'hidden'; hidden.name = 'download_token';
            form.appendChild(hidden);
        }
        hidden.value = token;
        showMsg(null, null);
        setLoading(true);

        const cname = 'b2b_dl_' + token;
        const started = Date.now();
        const timer = setInterval(function () {
            if (document.cookie.indexOf(cname + '=') !== -1) {
                clearInterval(timer);
                document.cookie = cname + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
                setLoading(false);
                showMsg(jsOk, 'Facture générée : le téléchargement a démarré.');
                st2.classList.add('done');
            } else if (Date.now() - started > 300000) {
                clearInterval(timer);
                setLoading(false);
            }
        }, 400);
    });

    refresh();
})();
</script>

</body>
</html>