<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exports RACC / SAV / PRESTA - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --bg-base: #eef4ff;
            --bg-top: #f6f9ff;
            --white: #ffffff;

            --navy-950: #050b1c;
            --navy-900: #0a1430;
            --navy-800: #102046;
            --blue-700: #133c94;
            --blue-600: #1d4ed8;
            --blue-500: #2563eb;
            --blue-400: #60a5fa;
            --blue-100: #dbeafe;
            --blue-50:  #eff6ff;

            --ink-900: #0b1c3f;
            --ink-700: #33486e;
            --ink-500: #64789c;
            --ink-400: #8799ba;

            --emerald: #10b981;
            --emerald-dark: #059669;
            --amber: #f59e0b;
            --teal: #14b8a6;
            --rose: #e11d48;

            --line: rgba(29, 78, 216, 0.12);
            --line-strong: rgba(29, 78, 216, 0.28);

            --ease-spring: cubic-bezier(0.16, 1, 0.3, 1);
            --ease-smooth: cubic-bezier(0.4, 0, 0.2, 1);
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        [hidden] {
            display: none !important;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(180deg, var(--bg-top) 0%, var(--bg-base) 55%, #e6f0ff 100%);
            color: var(--ink-900);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ===== INTERACTIVE BACKGROUND ===== */
        #bg-canvas {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        .aurora-bg {
            position: fixed;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            overflow: hidden;
        }

        .aurora-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(115px);
            opacity: 0.42;
            will-change: transform;
        }

        .aurora-blob.b1 {
            width: 680px;
            height: 680px;
            background: radial-gradient(circle, #93c5fd, transparent 70%);
            top: -240px;
            left: -180px;
            animation: floatBlob1 19s ease-in-out infinite alternate;
        }

        .aurora-blob.b2 {
            width: 620px;
            height: 620px;
            background: radial-gradient(circle, #bfdbfe, transparent 70%);
            bottom: -220px;
            right: -180px;
            animation: floatBlob2 23s ease-in-out infinite alternate;
        }

        .aurora-blob.b3 {
            width: 440px;
            height: 440px;
            background: radial-gradient(circle, #c7d2fe, transparent 70%);
            top: 38%;
            left: 55%;
            opacity: 0.28;
            animation: floatBlob3 26s ease-in-out infinite alternate;
        }

        @keyframes floatBlob1 {
            0%   { transform: translate(0, 0) scale(1); }
            100% { transform: translate(150px, 120px) scale(1.16); }
        }

        @keyframes floatBlob2 {
            0%   { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-140px, -110px) scale(1.14); }
        }

        @keyframes floatBlob3 {
            0%   { transform: translate(-50%, -50%) scale(0.95); }
            100% { transform: translate(-30%, -65%) scale(1.2); }
        }

        .grid-overlay {
            position: fixed;
            inset: 0;
            z-index: 2;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(37, 99, 235, 0.055) 1px, transparent 1px),
                linear-gradient(90deg, rgba(37, 99, 235, 0.055) 1px, transparent 1px);
            background-size: 56px 56px;
            mask-image: radial-gradient(circle at 50% 35%, #000 32%, transparent 82%);
            -webkit-mask-image: radial-gradient(circle at 50% 35%, #000 32%, transparent 82%);
        }

        .cursor-aura {
            position: fixed;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 2;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.11), transparent 65%);
            transform: translate(-50%, -50%);
            opacity: 0;
            transition: opacity 0.35s ease;
            will-change: left, top;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.84);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid var(--line);
            box-shadow: 0 4px 24px rgba(11, 42, 111, 0.06);
        }

        .navbar-inner {
            max-width: 1380px;
            margin: 0 auto;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: var(--ink-900);
            font-weight: 800;
            font-size: 15.5px;
            letter-spacing: -0.3px;
        }

        .brand-ico {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            color: #fff;
            font-size: 16px;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.32);
            transition: transform 0.35s var(--ease-spring), box-shadow 0.35s ease;
        }

        .brand:hover .brand-ico {
            transform: rotate(-7deg) scale(1.08);
            box-shadow: 0 10px 22px rgba(37, 99, 235, 0.45);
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
            gap: 7px;
            padding: 8px 15px;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.9);
            color: var(--ink-700);
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.25s var(--ease-spring);
        }

        .btn-nav:hover {
            color: var(--blue-600);
            border-color: var(--line-strong);
            background: var(--blue-50);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(29, 78, 216, 0.1);
        }

        .btn-nav.active {
            background: linear-gradient(135deg, #12368a, #1d4ed8);
            border-color: transparent;
            color: #fff;
            box-shadow: 0 8px 20px rgba(29, 78, 216, 0.32);
        }

        .btn-nav.active:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(29, 78, 216, 0.42);
        }

        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 15px;
            border-radius: 999px;
            border: 1px solid rgba(225, 29, 72, 0.28);
            background: rgba(255, 241, 242, 0.9);
            color: #be123c;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s var(--ease-spring);
        }

        .btn-logout:hover {
            background: #e11d48;
            border-color: #e11d48;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(225, 29, 72, 0.28);
        }

        /* ===== MAIN WRAP ===== */
        .container {
            position: relative;
            z-index: 10;
            max-width: 1180px;
            margin: 0 auto;
            padding: 36px 22px 72px;
        }

        /* ===== PAGE HEADER & TEXT ANIMATIONS ===== */
        .page-header {
            margin-bottom: 24px;
        }

        .page-title {
            margin: 0 0 8px;
            font-size: clamp(26px, 3vw, 34px);
            font-weight: 900;
            letter-spacing: -0.8px;
            line-height: 1.15;
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .title-word {
            display: inline-block;
            background: linear-gradient(115deg, #091d52 0%, #1d4ed8 48%, #0284c7 72%, #091d52 100%);
            background-size: 240% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            opacity: 0;
            transform: translateY(18px);
            filter: blur(6px);
            animation: wordReveal 0.72s var(--ease-spring) forwards, titleSheen 7s linear infinite;
            animation-delay: calc(var(--w) * 75ms), 0.7s;
        }

        @keyframes wordReveal {
            to {
                opacity: 1;
                transform: translateY(0);
                filter: blur(0);
            }
        }

        @keyframes titleSheen {
            to { background-position: 240% center; }
        }

        .page-meta-row {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            opacity: 0;
            transform: translateY(10px);
            animation: fadeSlideUp 0.65s var(--ease-spring) 0.28s forwards;
        }

        .page-sub {
            margin: 0;
            font-size: 13.5px;
            color: var(--ink-500);
            font-weight: 500;
        }

        .update-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 13px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid var(--line);
            box-shadow: 0 4px 12px rgba(11, 42, 111, 0.05);
            font-size: 12px;
            color: var(--ink-700);
            font-weight: 600;
        }

        .update-pill b {
            color: var(--ink-900);
            font-weight: 700;
        }

        .live-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--emerald);
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.65);
            animation: pulseDot 2s cubic-bezier(0, 0, 0.2, 1) infinite;
        }

        @keyframes pulseDot {
            0%   { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.65); }
            70%  { box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        @keyframes fadeSlideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ===== FLASH MESSAGES ===== */
        .alert-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 18px;
            margin-bottom: 20px;
            border-radius: 14px;
            font-size: 13.5px;
            font-weight: 600;
            animation: alertIn 0.45s var(--ease-spring) both;
        }

        .alert-bar.success {
            background: rgba(236, 253, 245, 0.94);
            border: 1px solid rgba(16, 185, 129, 0.38);
            color: #065f46;
            box-shadow: 0 8px 22px rgba(16, 185, 129, 0.12);
        }

        .alert-bar.error {
            background: rgba(254, 242, 242, 0.94);
            border: 1px solid rgba(225, 29, 72, 0.32);
            color: #9f1239;
            box-shadow: 0 8px 22px rgba(225, 29, 72, 0.1);
        }

        .alert-dismiss {
            background: none;
            border: none;
            color: inherit;
            cursor: pointer;
            font-size: 14px;
            opacity: 0.65;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .alert-dismiss:hover {
            opacity: 1;
            transform: scale(1.15);
        }

        @keyframes alertIn {
            from { opacity: 0; transform: translateY(-10px) scale(0.985); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ===== 3-COLUMN GRIDS ===== */
        .cards-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        /* ===== DARK OBSIDIAN CARDS (ROW 1 & ROW 2) ===== */
        .dark-card {
            position: relative;
            border-radius: 22px;
            padding: 24px 24px 22px;
            background:
                radial-gradient(120% 80% at 15% 0%, rgba(37, 99, 235, 0.22), transparent 55%),
                linear-gradient(165deg, #0d1a3b 0%, #070e24 55%, #040814 100%);
            border: 1px solid rgba(96, 165, 250, 0.16);
            box-shadow:
                0 22px 46px rgba(6, 15, 42, 0.22),
                0 6px 16px rgba(6, 15, 42, 0.12),
                inset 0 1px 0 rgba(255, 255, 255, 0.08);
            color: #f1f5ff;
            overflow: hidden;
            transition: transform 0.38s var(--ease-spring), box-shadow 0.38s var(--ease-spring), border-color 0.3s ease;
            will-change: transform;
        }

        .dark-card[data-type="RACC"]   { --accent: #3b82f6; --accent-glow: rgba(59, 130, 246, 0.22); }
        .dark-card[data-type="SAV"]    { --accent: #f59e0b; --accent-glow: rgba(245, 158, 11, 0.18); }
        .dark-card[data-type="PRESTA"] { --accent: #14b8a6; --accent-glow: rgba(20, 184, 166, 0.20); }

        /* Animated top neon border */
        .dark-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent 5%, var(--accent) 50%, #60a5fa 80%, transparent 95%);
            background-size: 200% 100%;
            opacity: 0.9;
            animation: topLineFlow 5s linear infinite;
        }

        /* Cursor-tracking spotlight */
        .dark-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(
                320px circle at var(--mx, 50%) var(--my, 50%),
                var(--accent-glow),
                transparent 62%
            );
            opacity: 0;
            transition: opacity 0.35s ease;
            pointer-events: none;
        }

        .dark-card:hover::after {
            opacity: 1;
        }

        .dark-card:hover {
            border-color: rgba(147, 197, 253, 0.38);
            box-shadow:
                0 28px 60px rgba(6, 15, 42, 0.32),
                0 0 28px var(--accent-glow),
                inset 0 1px 0 rgba(255, 255, 255, 0.14);
        }

        @keyframes topLineFlow {
            from { background-position: 0% 0; }
            to   { background-position: 200% 0; }
        }

        /* Type Pill Badge inside Dark Cards */
        .type-pill {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 13px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(148, 163, 184, 0.2);
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.8px;
            color: #e2ecff;
            transition: transform 0.25s var(--ease-spring), border-color 0.25s ease;
        }

        .dark-card:hover .type-pill {
            border-color: rgba(148, 163, 184, 0.38);
        }

        .type-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 10px var(--accent);
        }

        /* Row 1: Summary Total Card */
        .summary-card {
            display: flex;
            flex-direction: column;
            min-height: 205px;
        }

        .summary-label {
            position: relative;
            z-index: 1;
            margin-top: 20px;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.65px;
            text-transform: uppercase;
            color: #8ba3d0;
            transition: opacity 0.2s ease;
        }

        .summary-amount {
            position: relative;
            z-index: 1;
            margin: 8px 0 20px;
            font-size: clamp(26px, 2.5vw, 33px);
            font-weight: 900;
            letter-spacing: -0.9px;
            color: #ffffff;
            font-variant-numeric: tabular-nums;
            line-height: 1.1;
            transition: transform 0.3s var(--ease-spring), opacity 0.22s ease, filter 0.22s ease;
        }

        .summary-amount .currency {
            font-size: 0.68em;
            font-weight: 700;
            color: #93c5fd;
            margin-left: 3px;
        }

        .summary-amount.morphing {
            opacity: 0;
            transform: translateY(-6px);
            filter: blur(4px);
        }

        .btn-brut-toggle {
            position: relative;
            z-index: 1;
            margin-top: auto;
            align-self: flex-start;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 14px;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.22);
            background: rgba(255, 255, 255, 0.06);
            color: #cbd9f5;
            font-family: inherit;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.26s var(--ease-spring);
            overflow: hidden;
        }

        .btn-brut-toggle:hover {
            background: rgba(59, 130, 246, 0.2);
            border-color: rgba(96, 165, 250, 0.55);
            color: #fff;
            transform: translateY(-2px);
        }

        .btn-brut-toggle.is-brut {
            background: rgba(37, 99, 235, 0.28);
            border-color: rgba(96, 165, 250, 0.7);
            color: #fff;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.28);
        }

        .btn-brut-toggle i {
            transition: transform 0.3s var(--ease-spring);
        }

        .btn-brut-toggle:hover i {
            transform: scale(1.18);
        }

        /* ===== SECTION HEADING ("Contrôle qualité & Delta") ===== */
        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin: 30px 0 16px;
            font-size: 14.5px;
            font-weight: 800;
            color: var(--ink-900);
            letter-spacing: -0.2px;
        }

        .section-label i {
            color: var(--blue-600);
            font-size: 14px;
        }

        /* ===== ROW 2: CQ & DELTA CARDS ===== */
        .cq-card {
            display: flex;
            flex-direction: column;
        }

        .cq-form {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            flex: 1;
            margin-top: 16px;
        }

        .cq-rows {
            display: flex;
            flex-direction: column;
        }

        .cq-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid rgba(148, 163, 184, 0.11);
            font-size: 13px;
            transition: border-color 0.25s ease;
        }

        .cq-row:last-of-type {
            border-bottom: none;
        }

        .cq-row:hover {
            border-bottom-color: rgba(96, 165, 250, 0.26);
        }

        .cq-k {
            color: #a6b9dc;
            font-weight: 600;
        }

        .cq-v {
            font-family: 'JetBrains Mono', monospace;
            font-size: 13.5px;
            font-weight: 800;
            color: #ffffff;
            font-variant-numeric: tabular-nums;
            transition: color 0.25s ease, transform 0.25s var(--ease-spring);
        }

        .cq-v.bump {
            color: #7dd3fc;
            transform: scale(1.06);
        }

        .cq-input {
            width: 126px;
            height: 36px;
            padding: 0 12px;
            border-radius: 10px;
            border: 1px solid rgba(148, 163, 184, 0.22);
            background: rgba(5, 11, 28, 0.72);
            color: #ffffff;
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            font-weight: 700;
            text-align: right;
            outline: none;
            transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        }

        .cq-input:hover {
            border-color: rgba(96, 165, 250, 0.45);
        }

        .cq-input:focus {
            border-color: #60a5fa;
            background: rgba(10, 22, 54, 0.92);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25);
        }

        /* Crisp White Delta Pill Box */
        .delta-box {
            margin-top: 14px;
            padding: 15px 18px;
            border-radius: 14px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.24);
            transition: transform 0.3s var(--ease-spring), box-shadow 0.3s ease;
        }

        .delta-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.32);
        }

        .delta-box.flash {
            animation: deltaPulse 0.45s var(--ease-spring);
        }

        @keyframes deltaPulse {
            0%   { transform: scale(1); }
            45%  { transform: scale(1.025); box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.35), 0 12px 26px rgba(0, 0, 0, 0.28); }
            100% { transform: scale(1); }
        }

        .delta-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--ink-900);
        }

        .delta-val {
            font-family: 'JetBrains Mono', monospace;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.4px;
            font-variant-numeric: tabular-nums;
            color: var(--emerald-dark);
            transition: color 0.25s ease;
        }

        .delta-val.neg {
            color: var(--rose);
        }

        .delta-val.muted {
            color: var(--ink-400);
        }

        /* Enregistrer Button */
        .btn-save {
            position: relative;
            margin-top: 14px;
            width: 100%;
            height: 42px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #1e40af 100%);
            color: #ffffff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(29, 78, 216, 0.38);
            transition: transform 0.26s var(--ease-spring), box-shadow 0.26s ease, filter 0.25s ease;
            overflow: hidden;
        }

        .btn-save::after,
        .btn-import::after {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 70%;
            height: 100%;
            background: linear-gradient(105deg, transparent 20%, rgba(255, 255, 255, 0.28) 50%, transparent 80%);
            transition: left 0.65s var(--ease-spring);
            pointer-events: none;
        }

        .btn-save:hover::after,
        .btn-import:hover::after {
            left: 140%;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(37, 99, 235, 0.52);
            filter: brightness(1.06);
        }

        .btn-save:active,
        .btn-import:active {
            transform: translateY(0) scale(0.985);
        }

        .empty-card-msg {
            position: relative;
            z-index: 1;
            margin: auto 0;
            padding: 28px 12px;
            text-align: center;
            color: #7c93be;
            font-size: 13px;
        }

        /* ===== WHITE CARDS (IMPORT & HISTORY) ===== */
        .white-card {
            position: relative;
            margin-top: 24px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(22px) saturate(160%);
            -webkit-backdrop-filter: blur(22px) saturate(160%);
            border: 1px solid var(--line);
            box-shadow:
                0 20px 50px rgba(11, 42, 111, 0.08),
                0 2px 8px rgba(11, 42, 111, 0.04),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            overflow: hidden;
            transition: box-shadow 0.35s ease, border-color 0.3s ease;
        }

        .white-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #1d4ed8, #38bdf8, #1d4ed8);
            background-size: 200% 100%;
            animation: topLineFlow 6s linear infinite;
        }

        .white-card:hover {
            border-color: rgba(29, 78, 216, 0.24);
            box-shadow:
                0 26px 60px rgba(11, 42, 111, 0.11),
                0 4px 12px rgba(11, 42, 111, 0.05);
        }

        /* Import Section */
        .import-card {
            padding: 24px 26px 26px;
        }

        .import-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .import-title-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .import-ico {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #0b1c3f, #1d4ed8);
            color: #fff;
            font-size: 15px;
            box-shadow: 0 8px 18px rgba(11, 28, 63, 0.24);
            transition: transform 0.3s var(--ease-spring);
        }

        .import-card:hover .import-ico {
            transform: translateY(-2px) scale(1.06);
        }

        .import-title {
            margin: 0;
            font-size: 15.5px;
            font-weight: 800;
            color: var(--ink-900);
        }

        .formats-pill {
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--blue-50);
            border: 1px solid rgba(37, 99, 235, 0.16);
            color: var(--blue-600);
            font-size: 11.5px;
            font-weight: 700;
        }

        .import-grid {
            display: grid;
            grid-template-columns: 240px 1fr 220px;
            gap: 16px;
            align-items: end;
        }

        .field-label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            color: var(--ink-700);
            margin-bottom: 8px;
        }

        .field-label i {
            color: var(--blue-500);
            font-size: 11.5px;
        }

        .select-fx {
            width: 100%;
            height: 44px;
            padding: 0 14px;
            border-radius: 12px;
            border: 1.5px solid var(--line);
            background: #f8fbff;
            color: var(--ink-900);
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            outline: none;
            cursor: pointer;
            transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        }

        .select-fx:focus {
            border-color: var(--blue-500);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .file-picker {
            position: relative;
            display: flex;
            align-items: center;
            height: 44px;
            border-radius: 12px;
            border: 1.5px solid var(--line);
            background: #f8fbff;
            overflow: hidden;
            transition: all 0.26s var(--ease-spring);
            cursor: pointer;
        }

        .file-picker:hover,
        .file-picker.dragover {
            border-color: var(--blue-500);
            background: var(--blue-50);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .file-picker input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
        }

        .file-btn-part {
            height: 100%;
            padding: 0 16px;
            display: inline-flex;
            align-items: center;
            background: #ffffff;
            border-right: 1px solid var(--line);
            color: var(--ink-900);
            font-size: 12.5px;
            font-weight: 700;
            white-space: nowrap;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .file-picker:hover .file-btn-part {
            background: var(--blue-100);
            color: var(--blue-700);
        }

        .file-name-part {
            padding: 0 14px;
            font-size: 12.5px;
            color: var(--ink-500);
            font-weight: 500;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            flex: 1;
        }

        .file-name-part.has-file {
            color: var(--ink-900);
            font-weight: 700;
        }

        .file-size-tag {
            margin-right: 10px;
            padding: 3px 9px;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.12);
            color: var(--emerald-dark);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            display: none;
        }

        .file-size-tag.show {
            display: inline-flex;
            animation: alertIn 0.3s var(--ease-spring) both;
        }

        .btn-import {
            position: relative;
            width: 100%;
            height: 44px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #0b1f52 0%, #1d4ed8 100%);
            color: #ffffff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 10px 22px rgba(11, 31, 82, 0.28);
            transition: transform 0.26s var(--ease-spring), box-shadow 0.26s ease, filter 0.25s ease;
            overflow: hidden;
        }

        .btn-import:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(29, 78, 216, 0.38);
            filter: brightness(1.08);
        }

        /* ===== HISTORY TABLE CARD ===== */
        .history-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            padding: 18px 22px;
            border-bottom: 1px solid var(--line);
        }

        .search-box {
            position: relative;
            flex: 1;
            min-width: 240px;
            max-width: 540px;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--ink-400);
            font-size: 13px;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .search-box input {
            width: 100%;
            height: 40px;
            padding: 0 14px 0 38px;
            border-radius: 999px;
            border: 1.5px solid var(--line);
            background: #f8fbff;
            color: var(--ink-900);
            font-family: inherit;
            font-size: 13px;
            outline: none;
            transition: all 0.25s ease;
        }

        .search-box input:focus {
            border-color: var(--blue-500);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.11);
        }

        .search-box input:focus + i,
        .search-box:focus-within i {
            color: var(--blue-600);
        }

        .filter-group {
            display: inline-flex;
            gap: 5px;
            padding: 4px;
            border-radius: 999px;
            background: #f1f6ff;
            border: 1px solid var(--line);
        }

        .filter-pill {
            border: none;
            background: transparent;
            color: var(--ink-500);
            padding: 6px 14px;
            border-radius: 999px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.25s var(--ease-spring);
        }

        .filter-pill:hover {
            color: var(--ink-900);
        }

        .filter-pill.active {
            background: linear-gradient(135deg, #0b1c3f, #1d4ed8);
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(11, 28, 63, 0.24);
        }

        .table-wrap {
            overflow-x: auto;
        }

        .hist-table {
            width: 100%;
            border-collapse: collapse;
        }

        .hist-table th {
            padding: 13px 20px;
            text-align: left;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            color: var(--ink-500);
            background: #f5f9ff;
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }

        .hist-table td {
            padding: 15px 20px;
            font-size: 13px;
            color: var(--ink-700);
            border-bottom: 1px solid rgba(29, 78, 216, 0.08);
            vertical-align: middle;
            white-space: nowrap;
        }

        .hist-table tbody tr {
            position: relative;
            transition: background 0.22s ease, transform 0.22s var(--ease-spring);
        }

        .hist-table tbody tr:hover {
            background: rgba(239, 246, 255, 0.85);
        }

        .hist-table tbody tr:last-child td {
            border-bottom: none;
        }

        .file-cell {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .file-badge-ico {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            display: grid;
            place-items: center;
            background: var(--blue-50);
            border: 1px solid rgba(37, 99, 235, 0.16);
            color: var(--blue-600);
            font-size: 13px;
            flex-shrink: 0;
            transition: transform 0.25s var(--ease-spring), background 0.25s ease, color 0.25s ease;
        }

        .hist-table tbody tr:hover .file-badge-ico {
            transform: scale(1.1);
            background: var(--blue-600);
            color: #fff;
        }

        .file-name-txt {
            font-weight: 700;
            color: var(--ink-900);
            max-width: 280px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .type-tag {
            display: inline-flex;
            align-items: center;
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.4px;
        }

        .type-tag.RACC   { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .type-tag.SAV    { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .type-tag.PRESTA { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }

        .date-main { font-weight: 600; color: var(--ink-700); font-size: 12.5px; }
        .date-time { font-size: 11px; color: var(--ink-400); margin-top: 2px; }

        .num-col {
            font-variant-numeric: tabular-nums;
            text-align: right;
        }

        .num-bold {
            font-weight: 800;
            color: var(--ink-900);
        }

        .row-acts {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        .act-btn {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--line);
            background: #ffffff;
            color: var(--blue-600);
            display: inline-grid;
            place-items: center;
            font-size: 12.5px;
            text-decoration: none;
            transition: all 0.24s var(--ease-spring);
        }

        .act-btn:hover {
            background: var(--blue-600);
            border-color: var(--blue-600);
            color: #fff;
            transform: translateY(-2px) scale(1.06);
            box-shadow: 0 6px 14px rgba(37, 99, 235, 0.28);
        }

        .hist-footer {
            padding: 14px 22px;
            border-top: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            background: rgba(248, 251, 255, 0.7);
        }

        .btn-more {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 999px;
            border: 1px solid var(--line-strong);
            background: #ffffff;
            color: var(--blue-600);
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.25s var(--ease-spring);
        }

        .btn-more:hover {
            background: var(--blue-50);
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.14);
        }

        .btn-more i {
            transition: transform 0.3s var(--ease-spring);
        }

        .btn-more.expanded i {
            transform: rotate(180deg);
        }

        .pager-row {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            font-size: 12px;
            color: var(--ink-500);
        }

        .pager-links {
            display: flex;
            gap: 6px;
        }

        .pager-links a,
        .pager-links span {
            padding: 5px 12px;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink-700);
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .pager-links a:hover {
            background: var(--blue-600);
            border-color: var(--blue-600);
            color: #fff;
        }

        .pager-links .cur {
            background: var(--blue-600);
            border-color: var(--blue-600);
            color: #fff;
        }

        /* ===== SCROLL REVEAL ===== */
        .reveal {
            opacity: 0;
            transform: translateY(24px) scale(0.985);
            transition: opacity 0.72s var(--ease-spring), transform 0.72s var(--ease-spring);
            transition-delay: var(--d, 0ms);
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        /* ===== RIPPLE EFFECT ===== */
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.38);
            transform: scale(0);
            animation: rippleExpand 0.6s linear;
            pointer-events: none;
        }

        @keyframes rippleExpand {
            to { transform: scale(4); opacity: 0; }
        }

        /* ===== LOADING OVERLAY ===== */
        .loading-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 16px;
            background: rgba(246, 249, 255, 0.88);
            backdrop-filter: blur(12px);
        }

        .loading-overlay.active {
            display: flex;
            animation: alertIn 0.25s ease;
        }

        .spinner-ring {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            border: 3.5px solid rgba(37, 99, 235, 0.16);
            border-top-color: #1d4ed8;
            border-right-color: #38bdf8;
            animation: spin 0.9s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .cards-3 { grid-template-columns: 1fr; }
            .import-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 640px) {
            .container { padding: 24px 14px 56px; }
            .navbar-inner { padding: 10px 14px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .reveal, .title-word, .page-meta-row { opacity: 1 !important; transform: none !important; filter: none !important; }
        }
    </style>
</head>
<body>
@php
    $role = session('role', 'user');
    $isAdmin = $role === 'admin';
    $isManager = $role === 'manager';
    $canCalc = in_array($role, ['admin', 'manager'], true);

    $lastUpdated = $allBatches->first()?->created_at;
    $types = ['RACC', 'SAV', 'PRESTA'];
@endphp

    <!-- Interactive Background -->
    <canvas id="bg-canvas" aria-hidden="true"></canvas>
    <div class="aurora-bg" aria-hidden="true">
        <div class="aurora-blob b1"></div>
        <div class="aurora-blob b2"></div>
        <div class="aurora-blob b3"></div>
    </div>
    <div class="grid-overlay" aria-hidden="true"></div>
    <div class="cursor-aura" id="cursor-aura" aria-hidden="true"></div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loading-overlay">
        <div class="spinner-ring"></div>
        <div style="font-size:15px;font-weight:800;color:var(--ink-900);">Importation en cours…</div>
        <div style="font-size:12.5px;color:var(--ink-500);">Lecture et archivage du fichier, veuillez patienter</div>
    </div>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ $isManager ? route('exports.index') : route('home') }}" class="brand">
                <span class="brand-ico"><i class="fa-solid fa-file-excel"></i></span>
                <span>Gestion des Factures SAV</span>
            </a>

            <div class="nav-right">
                @unless($isManager)
                    <a href="{{ route('home') }}" class="btn-nav">
                        <i class="fa-solid fa-house"></i> Accueil
                    </a>
                    <a href="{{ Route::has('factures.index') ? route('factures.index') : url('/factures') }}" class="btn-nav">
                        <i class="fa-solid fa-file-invoice-dollar"></i> Traitement
                    </a>
                    <a href="{{ route('archive.index') }}" class="btn-nav">
                        <i class="fa-solid fa-box-archive"></i> Archive
                    </a>
                    <a href="{{ url('/verification-eps') }}" class="btn-nav">
                        <i class="fa-solid fa-magnifying-glass-dollar"></i> Vérification EP
                    </a>
                    <a href="{{ url('/verification-eps-export') }}" class="btn-nav">
                        <i class="fa-solid fa-file-import"></i> Vérification (Export)
                    </a>
                    <a href="{{ route('eps.enrich') }}" class="btn-nav">
                        <i class="fa-solid fa-table-list"></i> Complétion Contestation
                    </a>
                @endunless

                <a href="{{ route('exports.index') }}" class="btn-nav active">
                    <i class="fa-solid fa-chart-line"></i> Exports
                </a>

                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="container">

        <!-- Header -->
        <header class="page-header">
            <h1 class="page-title">
                <span class="title-word" style="--w:0">Exports</span>
                <span class="title-word" style="--w:1">RACC</span>
                <span class="title-word" style="--w:2">/</span>
                <span class="title-word" style="--w:3">SAV</span>
                <span class="title-word" style="--w:4">/</span>
                <span class="title-word" style="--w:5">PRESTA</span>
            </h1>

            <div class="page-meta-row">
                <p class="page-sub">Totaux calculés selon les fichiers injectés par période (Année / Mois / Jour)</p>
                <span class="update-pill">
                    <span class="live-dot"></span>
                    @if($lastUpdated)
                        Dernière mise à jour : <b>{{ $lastUpdated->format('d/m/Y') }} à {{ $lastUpdated->format('H:i') }}</b>
                    @else
                        Aucun export importé
                    @endif
                </span>
            </div>
        </header>

        <!-- Alerts -->
        @if(session('success'))
            <div class="alert-bar success">
                <span><i class="fa-solid fa-circle-check" style="margin-right:8px;"></i>{{ session('success') }}</span>
                <button type="button" class="alert-dismiss" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert-bar error">
                <span><i class="fa-solid fa-triangle-exclamation" style="margin-right:8px;"></i>{{ session('error') }}</span>
                <button type="button" class="alert-dismiss" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert-bar error">
                <span><i class="fa-solid fa-triangle-exclamation" style="margin-right:8px;"></i>{{ $errors->first() }}</span>
                <button type="button" class="alert-dismiss" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        <!-- ROW 1: 3 TOTAL CARDS -->
        <section class="cards-3">
            @foreach($types as $type)
                @php
                    $batch = $latest->get($type);
                    $tot = $batch ? (float) $batch->total : 0.0;
                    $brut = $batch ? (float) $batch->total_brut : 0.0;
                @endphp

                <article class="dark-card summary-card js-tilt reveal"
                         data-type="{{ $type }}"
                         data-net="{{ $tot }}"
                         data-brut="{{ $brut }}"
                         style="--d: {{ $loop->index * 90 }}ms">

                    <span class="type-pill">
                        <span class="type-dot"></span>
                        {{ $type }}
                    </span>

                    <div class="summary-label js-sum-label">TOTAL · Dernier export importé</div>

                    <div class="summary-amount">
                        <span class="js-count js-sum-num" data-target="{{ round($tot, 2) }}">0,00</span><span class="currency">€</span>
                    </div>

                    <div class="summary-amount js-sum-brut" hidden style="margin-top:-12px; font-size:clamp(20px, 2vw, 25px);">
                        <span class="js-sum-brut-num">{{ number_format($brut, 2, ',', ' ') }}</span><span class="currency">€</span>
                    </div>

                    <button type="button" class="btn-brut-toggle js-toggle-brut js-ripple">
                        <i class="fa-regular fa-eye"></i>
                        <span>Total brut</span>
                    </button>
                </article>
            @endforeach
        </section>

        <!-- ROW 2: CONTRÔLE QUALITÉ & DELTA -->
        <div class="section-label reveal" style="--d: 80ms">
            <i class="fa-solid fa-calculator"></i>
            <span>Contrôle qualité &amp; Delta</span>
        </div>

        <section class="cards-3">
            @foreach($types as $type)
                @php
                    $batch = $latest->get($type);
                    $tot = $batch ? (float) $batch->total : 0.0;
                    $mat = $batch ? (float) ($batch->materiel ?? 0) : 0.0;
                    $totMinusMat = $tot - $mat;
                    $cq = $batch ? (float) ($batch->cq ?? 100) : 100.0;
                    $mtFac = $batch && $batch->mt_facture !== null ? (float) $batch->mt_facture : null;

                    $mtApresCq = match ($type) {
                        'RACC'  => ($totMinusMat * ($cq / 100)) + $mat,
                        'SAV'   => $tot * ($cq / 100),
                        default => $tot,
                    };

                    $delta = $mtFac !== null ? ($mtApresCq - $mtFac) : null;
                @endphp

                <article class="dark-card cq-card js-cq-card reveal"
                         data-type="{{ $type }}"
                         data-total="{{ $tot }}"
                         data-materiel="{{ $mat }}"
                         style="--d: {{ $loop->index * 100 }}ms">

                    <span class="type-pill">
                        <span class="type-dot"></span>
                        {{ $type }}
                    </span>

                    @if($batch)
                        <form action="{{ route('exports.calc', $batch) }}" method="POST" class="cq-form">
                            @csrf

                            <div class="cq-rows">
                                <div class="cq-row">
                                    <span class="cq-k">Totale</span>
                                    <span class="cq-v">{{ number_format($tot, 2, ',', ' ') }} €</span>
                                </div>

                                @if($type === 'RACC')
                                    <div class="cq-row">
                                        <span class="cq-k">Matériel</span>
                                        <span class="cq-v">{{ number_format($mat, 2, ',', ' ') }} €</span>
                                    </div>

                                    <div class="cq-row">
                                        <span class="cq-k">Totale − Matériel</span>
                                        <span class="cq-v">{{ number_format($totMinusMat, 2, ',', ' ') }} €</span>
                                    </div>
                                @endif

                                @if($type !== 'PRESTA')
                                    <div class="cq-row">
                                        <span class="cq-k">CQ (%)</span>
                                        @if($canCalc)
                                            <input type="text"
                                                   name="cq"
                                                   class="cq-input js-cq-in"
                                                   value="{{ rtrim(rtrim(number_format($cq, 2, '.', ''), '0'), '.') }}"
                                                   required>
                                        @else
                                            <span class="cq-v">{{ number_format($cq, 2, ',', ' ') }} %</span>
                                        @endif
                                    </div>

                                    <div class="cq-row">
                                        <span class="cq-k">MT après CQ</span>
                                        <span class="cq-v js-mt-cq">{{ number_format($mtApresCq, 2, ',', ' ') }} €</span>
                                    </div>
                                @endif

                                <div class="cq-row">
                                    <span class="cq-k">MT facturé</span>
                                    @if($canCalc)
                                        <input type="text"
                                               name="mt_facture"
                                               class="cq-input js-mt-fac"
                                               value="{{ $mtFac !== null ? number_format($mtFac, 2, '.', '') : '' }}"
                                               placeholder="0.00">
                                    @else
                                        <span class="cq-v">{{ $mtFac !== null ? number_format($mtFac, 2, ',', ' ') . ' €' : '—' }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="delta-box js-delta-box" style="margin-top:auto;">
                                <span class="delta-label">Delta</span>
                                <span class="delta-val js-delta-val {{ $delta === null ? 'muted' : ($delta < 0 ? 'neg' : '') }}">
                                    @if($delta !== null)
                                        <span class="js-count" data-target="{{ round($delta, 2) }}">0,00</span> €
                                    @else
                                        —
                                    @endif
                                </span>
                            </div>

                            @if($canCalc)
                                <button type="submit" class="btn-save js-ripple">
                                    <i class="fa-regular fa-floppy-disk"></i>
                                    <span>Enregistrer</span>
                                </button>
                            @endif
                        </form>
                    @else
                        <div class="empty-card-msg">
                            Aucun export <b>{{ $type }}</b> importé pour le calcul.
                        </div>
                    @endif
                </article>
            @endforeach
        </section>

        <!-- SECTION 3: IMPORTER UN NOUVEL EXPORT (ADMIN ONLY) -->
        @if($isAdmin)
            <section class="white-card import-card reveal" style="--d: 90ms">
                <div class="import-head">
                    <div class="import-title-wrap">
                        <span class="import-ico"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                        <h2 class="import-title">Importer un nouvel export</h2>
                    </div>

                    <span class="formats-pill">Formats acceptés : .xlsx, .xls, .csv, .txt</span>
                </div>

                <form id="import-form" action="{{ url('/exports') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="import-grid">
                        <div>
                            <label class="field-label" for="export-type">
                                <i class="fa-solid fa-tag"></i> Type d'export
                            </label>
                            <select id="export-type" name="type" class="select-fx" required>
                                <option value="RACC" {{ old('type', 'RACC') === 'RACC' ? 'selected' : '' }}>RACC</option>
                                <option value="SAV" {{ old('type') === 'SAV' ? 'selected' : '' }}>SAV</option>
                                <option value="PRESTA" {{ old('type') === 'PRESTA' ? 'selected' : '' }}>PRESTA</option>
                            </select>
                        </div>

                        <div>
                            <label class="field-label" for="export-file">
                                <i class="fa-regular fa-file"></i> Fichier à importer
                            </label>
                            <div class="file-picker" id="file-picker">
                                <input type="file" id="export-file" name="file" accept=".xlsx,.xls,.csv,.txt" required>
                                <span class="file-btn-part">Choisir un fichier</span>
                                <span class="file-name-part" id="file-name-part">Aucun fichier choisi</span>
                                <span class="file-size-tag" id="file-size-tag"></span>
                            </div>
                        </div>

                        <div>
                            <button type="submit" class="btn-import js-ripple">
                                <i class="fa-solid fa-upload"></i>
                                <span>Importer</span>
                            </button>
                        </div>
                    </div>
                </form>
            </section>
        @endif

        <!-- SECTION 4: HISTORY TABLE -->
        <section class="white-card reveal" style="--d: 120ms">
            <div class="history-toolbar">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="hist-search" placeholder="Rechercher un fichier...">
                </div>

                <div class="filter-group" id="hist-filters">
                    <button type="button" class="filter-pill active" data-filter="ALL">Tous</button>
                    <button type="button" class="filter-pill" data-filter="RACC">RACC</button>
                    <button type="button" class="filter-pill" data-filter="SAV">SAV</button>
                    <button type="button" class="filter-pill" data-filter="PRESTA">PRESTA</button>
                </div>
            </div>

            <div class="table-wrap">
                <table class="hist-table" id="hist-table">
                    <thead>
                        <tr>
                            <th>Fichier</th>
                            <th>Type</th>
                            <th>Date d'import</th>
                            <th class="num-col">Lignes</th>
                            <th class="num-col">Total</th>
                            <th class="num-col">Total brut</th>
                            @if($isAdmin)
                                <th class="num-col">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($history as $item)
                            <tr class="js-hist-row" data-row-type="{{ $item->type }}">
                                <td>
                                    <div class="file-cell">
                                        <span class="file-badge-ico"><i class="fa-regular fa-file-lines"></i></span>
                                        <span class="file-name-txt" title="{{ $item->original_filename }}">
                                            {{ $item->original_filename }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <span class="type-tag {{ $item->type }}">{{ $item->type }}</span>
                                </td>
                                <td>
                                    <div class="date-main">{{ $item->created_at->format('d/m/Y') }}</div>
                                    <div class="date-time">{{ $item->created_at->format('H:i') }}</div>
                                </td>
                                <td class="num-col">{{ number_format((int) $item->row_count, 0, ',', ' ') }}</td>
                                <td class="num-col num-bold">{{ number_format((float) $item->total, 2, ',', ' ') }} €</td>
                                <td class="num-col">{{ number_format((float) $item->total_brut, 2, ',', ' ') }} €</td>
                                @if($isAdmin)
                                    <td>
                                        <div class="row-acts">
                                            <a href="{{ url('/exports/' . $item->id) }}" class="act-btn" title="Voir les lignes">
                                                <i class="fa-regular fa-eye"></i>
                                            </a>
                                            <a href="{{ url('/exports/' . $item->id . '/original') }}" class="act-btn" title="Télécharger original">
                                                <i class="fa-solid fa-download"></i>
                                            </a>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isAdmin ? 7 : 6 }}" style="text-align:center;padding:38px;color:var(--ink-400);">
                                    Aucun fichier importé pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($history->count() > 3 || $history->hasPages())
                <div class="hist-footer">
                    @if($history->count() > 3)
                        <button type="button" class="btn-more" id="hist-toggle-btn">
                            <i class="fa-solid fa-angles-down"></i>
                            <span>Afficher tout l'historique</span>
                        </button>
                    @endif

                    @if($history->hasPages())
                        <div class="pager-row" id="hist-pager" @if($history->count() > 3) hidden @endif>
                            <span>{{ $history->firstItem() }}–{{ $history->lastItem() }} sur {{ $history->total() }} fichier(s)</span>
                            <div class="pager-links">
                                @if($history->onFirstPage())
                                    <span style="opacity:0.45;">‹ Préc.</span>
                                @else
                                    <a href="{{ $history->previousPageUrl() }}">‹ Préc.</a>
                                @endif
                                <span class="cur">{{ $history->currentPage() }} / {{ $history->lastPage() }}</span>
                                @if($history->hasMorePages())
                                    <a href="{{ $history->nextPageUrl() }}">Suiv. ›</a>
                                @else
                                    <span style="opacity:0.45;">Suiv. ›</span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </section>

    </main>

    <script>
    (function () {
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const fmt = (n) => new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(n);

        /* ===== 1. INTERACTIVE CONSTELLATION BACKGROUND ===== */
        if (!reduced) {
            const canvas = document.getElementById('bg-canvas');
            const ctx = canvas.getContext('2d');
            const aura = document.getElementById('cursor-aura');
            let w, h, nodes = [], rings = [];
            const mouse = { x: -9999, y: -9999, active: false };

            function initCanvas() {
                w = canvas.width = window.innerWidth;
                h = canvas.height = window.innerHeight;
                const count = Math.min(55, Math.max(24, Math.floor((w * h) / 28000)));
                nodes = Array.from({ length: count }, () => ({
                    x: Math.random() * w,
                    y: Math.random() * h,
                    vx: (Math.random() - 0.5) * 0.36,
                    vy: (Math.random() - 0.5) * 0.36,
                    r: Math.random() * 1.8 + 1.1
                }));
            }

            window.addEventListener('resize', initCanvas);
            initCanvas();

            window.addEventListener('mousemove', (e) => {
                mouse.x = e.clientX;
                mouse.y = e.clientY;
                mouse.active = true;
                if (aura) {
                    aura.style.opacity = '1';
                    aura.style.left = e.clientX + 'px';
                    aura.style.top = e.clientY + 'px';
                }
            });

            window.addEventListener('mouseleave', () => {
                mouse.active = false;
                if (aura) aura.style.opacity = '0';
            });

            window.addEventListener('click', (e) => {
                rings.push({ x: e.clientX, y: e.clientY, r: 4, a: 0.28 });
            });

            function frame() {
                ctx.clearRect(0, 0, w, h);

                for (let i = rings.length - 1; i >= 0; i--) {
                    const ring = rings[i];
                    ring.r += 3.8;
                    ring.a *= 0.93;
                    ctx.beginPath();
                    ctx.arc(ring.x, ring.y, ring.r, 0, Math.PI * 2);
                    ctx.strokeStyle = `rgba(37, 99, 235, ${ring.a})`;
                    ctx.lineWidth = 1.4;
                    ctx.stroke();
                    if (ring.a < 0.015) rings.splice(i, 1);
                }

                for (let i = 0; i < nodes.length; i++) {
                    const p = nodes[i];
                    p.x += p.vx;
                    p.y += p.vy;

                    if (p.x < 0 || p.x > w) p.vx *= -1;
                    if (p.y < 0 || p.y > h) p.vy *= -1;

                    if (mouse.active) {
                        const dx = p.x - mouse.x;
                        const dy = p.y - mouse.y;
                        const dist = Math.hypot(dx, dy);
                        if (dist < 130 && dist > 1) {
                            const push = (130 - dist) / 130;
                            p.x += (dx / dist) * push * 1.1;
                            p.y += (dy / dist) * push * 1.1;
                        }
                    }

                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                    ctx.fillStyle = 'rgba(37, 99, 235, 0.26)';
                    ctx.fill();

                    for (let j = i + 1; j < nodes.length; j++) {
                        const q = nodes[j];
                        const d = Math.hypot(p.x - q.x, p.y - q.y);
                        if (d < 135) {
                            ctx.beginPath();
                            ctx.moveTo(p.x, p.y);
                            ctx.lineTo(q.x, q.y);
                            ctx.strokeStyle = `rgba(59, 130, 246, ${(1 - d / 135) * 0.13})`;
                            ctx.lineWidth = 1;
                            ctx.stroke();
                        }
                    }

                    if (mouse.active) {
                        const dm = Math.hypot(p.x - mouse.x, p.y - mouse.y);
                        if (dm < 165) {
                            ctx.beginPath();
                            ctx.moveTo(p.x, p.y);
                            ctx.lineTo(mouse.x, mouse.y);
                            ctx.strokeStyle = `rgba(37, 99, 235, ${(1 - dm / 165) * 0.22})`;
                            ctx.lineWidth = 1;
                            ctx.stroke();
                        }
                    }
                }

                requestAnimationFrame(frame);
            }
            frame();
        }

        /* ===== 2. SCROLL REVEAL + COUNT-UP NUMBERS ===== */
        function runCountUp(el) {
            if (el.dataset.counted) return;
            el.dataset.counted = '1';
            const target = parseFloat(el.dataset.target || '0');
            if (reduced) {
                el.textContent = fmt(target);
                return;
            }
            const duration = 950;
            const start = performance.now();
            function step(now) {
                const p = Math.min(1, (now - start) / duration);
                const ease = 1 - Math.pow(1 - p, 3);
                el.textContent = fmt(target * ease);
                if (p < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        }

        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('visible');
                entry.target.querySelectorAll('.js-count').forEach(runCountUp);
                io.unobserve(entry.target);
            });
        }, { threshold: 0.08 });

        document.querySelectorAll('.reveal').forEach((el) => io.observe(el));

        /* ===== 3. DARK CARDS SPOTLIGHT & SUBTLE 3D TILT ===== */
        document.querySelectorAll('.dark-card').forEach((card) => {
            card.addEventListener('mousemove', (e) => {
                const r = card.getBoundingClientRect();
                const x = e.clientX - r.left;
                const y = e.clientY - r.top;
                card.style.setProperty('--mx', x + 'px');
                card.style.setProperty('--my', y + 'px');

                if (!reduced && card.classList.contains('js-tilt')) {
                    const rx = ((y / r.height) - 0.5) * -5;
                    const ry = ((x / r.width) - 0.5) * 5;
                    card.style.transform = `perspective(800px) rotateX(${rx}deg) rotateY(${ry}deg) translateY(-4px)`;
                }
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });
        });

        /* ===== 4. AFFICHER / MASQUER LE TOTAL BRUT SANS CACHER LE TOTAL ===== */
        document.querySelectorAll('.summary-card').forEach((card) => {
            const btn = card.querySelector('.js-toggle-brut');
            const brutWrap = card.querySelector('.js-sum-brut');
            if (!btn || !brutWrap) return;

            btn.addEventListener('click', () => {
                const showingBrut = brutWrap.hidden;
                brutWrap.hidden = !showingBrut;
                btn.classList.toggle('is-brut', showingBrut);
                btn.querySelector('span').textContent = showingBrut ? 'Masquer total brut' : 'Total brut';
                btn.querySelector('i').className = showingBrut ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
            });
        });

        /* ===== 5. LIVE CQ & DELTA CALCULATOR ===== */
        document.querySelectorAll('.js-cq-card').forEach((card) => {
            const type = card.dataset.type;
            const total = parseFloat(card.dataset.total || '0');
            const mat = parseFloat(card.dataset.materiel || '0');

            const cqIn = card.querySelector('.js-cq-in');
            const facIn = card.querySelector('.js-mt-fac');
            const mtCqOut = card.querySelector('.js-mt-cq');
            const deltaVal = card.querySelector('.js-delta-val');
            const deltaBox = card.querySelector('.js-delta-box');

            const parseVal = (s) => {
                if (s === undefined || s === null || String(s).trim() === '') return null;
                const clean = String(s).replace(/\s+/g, '').replace(',', '.');
                const n = parseFloat(clean);
                return Number.isFinite(n) ? n : null;
            };

            function recalc() {
                const cq = cqIn ? (parseVal(cqIn.value) ?? 100) : 100;
                const fac = facIn ? parseVal(facIn.value) : null;

                let afterCq = total;
                if (type === 'RACC') afterCq = ((total - mat) * (cq / 100)) + mat;
                else if (type === 'SAV') afterCq = total * (cq / 100);

                if (mtCqOut) {
                    mtCqOut.textContent = fmt(afterCq) + ' €';
                    mtCqOut.classList.add('bump');
                    clearTimeout(mtCqOut._t);
                    mtCqOut._t = setTimeout(() => mtCqOut.classList.remove('bump'), 260);
                }

                if (deltaVal) {
                    if (fac === null) {
                        deltaVal.textContent = '—';
                        deltaVal.className = 'delta-val js-delta-val muted';
                    } else {
                        const delta = afterCq - fac;
                        deltaVal.textContent = fmt(delta) + ' €';
                        deltaVal.className = 'delta-val js-delta-val' + (delta < 0 ? ' neg' : '');
                        if (deltaBox) {
                            deltaBox.classList.remove('flash');
                            void deltaBox.offsetWidth;
                            deltaBox.classList.add('flash');
                        }
                    }
                }
            }

            if (cqIn) cqIn.addEventListener('input', recalc);
            if (facIn) facIn.addEventListener('input', recalc);
        });

        /* ===== 6. RIPPLE MICRO-INTERACTION ===== */
        document.querySelectorAll('.js-ripple').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                const r = btn.getBoundingClientRect();
                const s = Math.max(r.width, r.height);
                const wave = document.createElement('span');
                wave.className = 'ripple';
                wave.style.width = wave.style.height = s + 'px';
                wave.style.left = (e.clientX - r.left - s / 2) + 'px';
                wave.style.top = (e.clientY - r.top - s / 2) + 'px';
                btn.appendChild(wave);
                setTimeout(() => wave.remove(), 620);
            });
        });

        /* ===== 7. FILE PICKER + DRAG & DROP + LOADING ===== */
        const picker = document.getElementById('file-picker');
        const fileInput = document.getElementById('export-file');
        const namePart = document.getElementById('file-name-part');
        const sizeTag = document.getElementById('file-size-tag');
        const importForm = document.getElementById('import-form');
        const overlay = document.getElementById('loading-overlay');

        if (picker && fileInput) {
            const syncFile = () => {
                const f = fileInput.files && fileInput.files[0];
                if (!f) {
                    namePart.textContent = 'Aucun fichier choisi';
                    namePart.classList.remove('has-file');
                    sizeTag.classList.remove('show');
                    return;
                }
                namePart.textContent = f.name;
                namePart.classList.add('has-file');
                const mb = f.size / (1024 * 1024);
                sizeTag.textContent = mb >= 1 ? mb.toFixed(1) + ' Mo' : Math.max(1, Math.round(f.size / 1024)) + ' Ko';
                sizeTag.classList.add('show');
            };

            fileInput.addEventListener('change', syncFile);

            ['dragenter', 'dragover'].forEach((ev) => {
                picker.addEventListener(ev, (e) => { e.preventDefault(); picker.classList.add('dragover'); });
            });
            ['dragleave', 'drop'].forEach((ev) => {
                picker.addEventListener(ev, () => picker.classList.remove('dragover'));
            });
            picker.addEventListener('drop', (e) => {
                e.preventDefault();
                if (e.dataTransfer.files && e.dataTransfer.files.length) {
                    fileInput.files = e.dataTransfer.files;
                    syncFile();
                }
            });
        }

        if (importForm && overlay) {
            importForm.addEventListener('submit', () => {
                if (fileInput && fileInput.files && fileInput.files.length) {
                    overlay.classList.add('active');
                }
            });
        }

        /* ===== 8. HISTORY SEARCH, TYPE FILTER & EXPAND/COLLAPSE ===== */
        const rows = Array.from(document.querySelectorAll('.js-hist-row'));
        const searchIn = document.getElementById('hist-search');
        const filterBtns = document.querySelectorAll('#hist-filters .filter-pill');
        const toggleBtn = document.getElementById('hist-toggle-btn');
        const pager = document.getElementById('hist-pager');

        const LIMIT = 3;
        let activeType = 'ALL';
        let expanded = false;

        function renderHistory() {
            const q = (searchIn ? searchIn.value : '').trim().toLowerCase();
            const isFiltering = activeType !== 'ALL' || q !== '';
            let shown = 0;

            rows.forEach((tr) => {
                const matchType = activeType === 'ALL' || tr.dataset.rowType === activeType;
                const matchText = !q || tr.textContent.toLowerCase().includes(q);
                const matches = matchType && matchText;

                if (!matches) {
                    tr.style.display = 'none';
                    return;
                }

                if (!expanded && !isFiltering && shown >= LIMIT) {
                    tr.style.display = 'none';
                } else {
                    tr.style.display = '';
                }
                shown++;
            });

            if (toggleBtn) {
                toggleBtn.hidden = isFiltering || rows.length <= LIMIT;
                toggleBtn.classList.toggle('expanded', expanded);
                toggleBtn.querySelector('span').textContent = expanded
                    ? 'Réduire l\'historique'
                    : 'Afficher tout l\'historique';
            }

            if (pager) {
                pager.hidden = !expanded && !isFiltering;
            }
        }

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                filterBtns.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                activeType = btn.dataset.filter;
                renderHistory();
            });
        });

        if (searchIn) searchIn.addEventListener('input', renderHistory);

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                expanded = !expanded;
                renderHistory();
            });
        }

        renderHistory();
    })();
    </script>
</body>
</html>