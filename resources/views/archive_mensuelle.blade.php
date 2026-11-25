<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Archive mensuelle - {{ config('app.name') }}</title>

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

        /* =====================================================
           PAGE ARCHIVE
        ===================================================== */

        .page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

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

        .page-sub {
            color: var(--ink-500);
            font-size: 13px;
            margin: 0;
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

        .btn-nav.primary {
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 10px 22px rgba(13, 99, 214, 0.32);
        }

        .btn-nav.primary:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(13, 99, 214, 0.42);
        }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 18px;
            height: 100%;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 12px 30px rgba(13, 79, 179, 0.09);
            animation: riseIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #ffffff;
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            box-shadow: 0 8px 18px rgba(13, 99, 214, 0.3);
        }

        .stat-value {
            font-size: 22px;
            font-weight: 800;
            line-height: 1.1;
            color: var(--ink-900);
            font-variant-numeric: tabular-nums;
        }

        .stat-label {
            font-size: 11.5px;
            color: var(--ink-500);
            font-weight: 600;
            margin-top: 2px;
        }

        .toolbar {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
            padding: 18px 22px;
            border-bottom: 1px solid var(--line);
        }

        .search-box {
            position: relative;
            flex: 1;
            min-width: 220px;
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--ink-400);
            font-size: 13px;
            pointer-events: none;
        }

        .search-box input {
            width: 100%;
            height: 42px;
            padding: 0 14px 0 38px;
            border-radius: 50px;
            border: 1.5px solid var(--line);
            background: var(--blue-50);
            font-size: 13px;
            color: var(--ink-900);
            outline: none;
            transition: all 0.25s ease;
        }

        .search-box input:focus {
            border-color: var(--blue-500);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(26, 122, 240, 0.14);
        }

        .filter-group {
            display: inline-flex;
            gap: 6px;
            padding: 4px;
            border-radius: 50px;
            background: var(--blue-50);
            border: 1px solid var(--line);
        }

        .filter-chip {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            color: var(--ink-500);
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .filter-chip:hover {
            color: var(--blue-700);
        }

        .filter-chip.active {
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(13, 99, 214, 0.3);
        }

        .archive-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .archive-table th {
            padding: 12px 18px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: var(--ink-500);
            background: var(--blue-50);
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }

        .archive-table td {
            padding: 14px 18px;
            font-size: 13px;
            color: var(--ink-700);
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
        }

        .archive-table tbody tr {
            transition: background 0.2s ease;
        }

        .archive-table tbody tr:hover {
            background: var(--blue-50);
        }

        .archive-table tbody tr:last-child td {
            border-bottom: none;
        }

        .cell-file {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 220px;
        }

        .file-ico {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            background: var(--blue-100);
            color: var(--blue-600);
            border: 1px solid rgba(13, 99, 214, 0.25);
        }

        .file-main {
            font-weight: 700;
            color: var(--ink-900);
            word-break: break-all;
            line-height: 1.3;
        }

        .file-sub {
            font-size: 11.5px;
            color: var(--ink-500);
            margin-top: 2px;
        }

        .badge-mode {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 50px;
            font-size: 11.5px;
            font-weight: 700;
            white-space: nowrap;
            border: 1px solid transparent;
        }

        .badge-mode.kyntus { background: var(--blue-100); color: var(--blue-700); border-color: rgba(13, 99, 214, 0.25); }
        .badge-mode.tisseo { background: #ecfdf5; color: #047857; border-color: rgba(4, 120, 87, 0.25); }
        .badge-mode.both   { background: #f3efff; color: #5b3fc4; border-color: rgba(91, 63, 196, 0.25); }

        .num {
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .amount-line {
            font-size: 12px;
            white-space: nowrap;
        }

        .amount-line b {
            color: var(--ink-900);
            font-variant-numeric: tabular-nums;
        }

        .row-actions {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            border: 1px solid var(--line-strong);
            background: #ffffff;
            color: var(--blue-700);
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-icon:hover {
            background: var(--blue-600);
            border-color: var(--blue-600);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-icon.danger {
            color: #c62828;
            border-color: rgba(239, 68, 68, 0.35);
        }

        .btn-icon.danger:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        .missing {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 600;
            color: #b45309;
        }

        .empty-state {
            text-align: center;
            padding: 56px 20px;
        }

        .empty-state .hero-icon {
            margin-bottom: 18px;
        }

        .empty-state h5 {
            font-weight: 800;
            color: var(--ink-900);
        }

        .empty-state p {
            color: var(--ink-500);
            font-size: 13px;
        }

        .table-foot {
            padding: 14px 22px;
            border-top: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            font-size: 12px;
            color: var(--ink-500);
        }

        .pagination {
            margin: 0;
        }

        .pagination .page-link {
            border-radius: 50px !important;
            margin: 0 2px;
            border: 1px solid var(--line);
            color: var(--blue-700);
            font-size: 12.5px;
        }

        .pagination .page-item.active .page-link {
            background: var(--blue-600);
            border-color: var(--blue-600);
            color: #ffffff;
        }

        @media (max-width: 768px) {
            .navbar-custom { padding: 10px 16px !important; }
            .navbar-brand .brand-text { font-size: 14px; }
            .nav-pill { display: none; }
            .page-title { font-size: 21px; }
            .toolbar { padding: 14px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }

        /* ===== ARCHIVE MENSUELLE ===== */
        .month-card {
            position: relative;
            border: 1px solid var(--line);
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 18px 44px rgba(13, 79, 179, 0.10);
            padding: 20px 22px;
            margin-bottom: 18px;
            animation: riseIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .month-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .month-title {
            font-size: 18px;
            font-weight: 800;
            color: var(--ink-900);
            margin: 0;
            text-transform: capitalize;
        }

        .month-count {
            font-size: 12px;
            font-weight: 600;
            color: var(--ink-500);
        }

        .type-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            height: 100%;
            padding: 14px 16px;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: var(--blue-50);
        }

        .type-name { font-weight: 800; font-size: 14px; margin-bottom: 2px; }
        .type-meta { font-size: 12px; color: var(--ink-500); }

        .btn-dl {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 50px;
            border: none;
            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 8px 18px rgba(13, 99, 214, 0.28);
            transition: all 0.2s ease;
        }

        .btn-dl:hover { color: #ffffff; transform: translateY(-1px); }

        .btn-dl.disabled {
            background: #e5eaf5;
            color: var(--ink-400);
            box-shadow: none;
            pointer-events: none;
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
                <a href="{{ route('home') }}" class="btn-nav">
                    <i class="fa-solid fa-house"></i> Accueil
                </a>
                <a href="{{ route('factures.index') }}" class="btn-nav">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                    Traitement
                </a>
                

                <a href="{{ route('archive.index') }}" class="btn-nav primary">
                    <i class="fa-solid fa-box-archive"></i>
                    Archive
                </a>
                


                <a href="{{ route('eps.check') }}" class="btn-nav">
                    <i class="fa-solid fa-magnifying-glass-dollar"></i>
                    Vérification EP
                </a>
                <a href="{{ url('/verification-eps-export') }}" class="btn-nav">
                    <i class="fa-solid fa-file-import"></i>
                    Vérification (Export)
                </a>

                <a href="{{ route('eps.enrich') }}" class="btn-nav">
                    <i class="fa-solid fa-table-list"></i> Complétion Contestation
                </a>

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

    <!-- CONTENU -->
    <div class="container my-auto position-relative main-wrap" style="z-index: 10;">

        <div class="page-head">
            <div>
                <h1 class="page-title">Archive mensuelle</h1>
                <p class="page-sub">Une archive générale par mois, pour chaque type de facture (Kyntus et Tisseo).</p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('archive.index') }}" class="btn-nav">
                    <i class="fa-solid fa-box-archive"></i>
                    Archive des factures
                </a>

                <a href="{{ route('home') }}" class="btn-nav primary">
                    <i class="fa-solid fa-plus"></i>
                    Nouveau traitement
                </a>
            </div>
        </div>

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

        @forelse($months as $ym => $m)

            <div class="month-card">

                <div class="month-head">
                    <h2 class="month-title">
                        <i class="fa-solid fa-calendar-days me-2" style="color: var(--blue-600);"></i>{{ $m['label'] }}
                    </h2>
                    <span class="month-count">{{ $m['total'] }} facture(s) archivée(s)</span>
                </div>

                <div class="row g-3">

                    @foreach(['kyntus' => 'Kyntus', 'tisseo' => 'Tisseo'] as $type => $typeLabel)
                        <div class="col-md-6">
                            <div class="type-box">
                                <div>
                                    <div class="type-name">
                                        <span class="badge-mode {{ $type }}">{{ $typeLabel }}</span>
                                    </div>
                                    <div class="type-meta mt-2">
                                        {{ $m[$type]['n'] }} facture(s)
                                        · {{ number_format($m[$type]['rows'], 0, ',', ' ') }} ligne(s)
                                    </div>
                                </div>

                                @if($m[$type]['n'] > 0)
                                    <a href="{{ route('archive.monthly.download', ['month' => $ym, 'type' => $type]) }}"
                                       class="btn-dl">
                                        <i class="fa-solid fa-download"></i>
                                        Archive générale
                                    </a>
                                @else
                                    <span class="btn-dl disabled">Aucune facture</span>
                                @endif
                            </div>
                        </div>
                    @endforeach

                </div>

            </div>

        @empty

            <div class="card card-custom">
                <div class="empty-state">
                    <div class="hero-icon">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>

                    <h5>Aucune archive mensuelle</h5>

                    <p class="mb-4">Les factures que vous générez seront regroupées ici, mois par mois.</p>

                    <a href="{{ route('home') }}" class="btn-nav primary">
                        <i class="fa-solid fa-gears"></i>
                        Lancer un traitement
                    </a>
                </div>
            </div>

        @endforelse

    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>