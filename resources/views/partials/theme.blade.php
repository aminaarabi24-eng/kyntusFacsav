@include('partials.favicon')
{{--
    resources/views/partials/theme.blade.php
    Thème partagé aligné sur l'Accueil (Alabaster + Deep Forest / Teal Émeraude
    en mode clair, Obsidian Teal en mode sombre — clé localStorage : sav_theme).
    À inclure UNE fois dans le <head> APRÈS </style> et AVANT </head> :
      @include('partials.theme')
    Bouton dans la navbar (avant Déconnexion) :
      <button type="button" class="theme-toggle" data-theme-toggle title="Mode sombre / clair" aria-label="Changer de thème"><i class="fa-solid fa-moon"></i></button>
--}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">

<script>
    /* Appliqué AVANT l'affichage de la page : pas de flash blanc ni double navbar */
    (function () {
        try {
            if (localStorage.getItem('sav_theme') === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
                document.documentElement.setAttribute('data-bs-theme', 'dark');
            }
            if (window.self !== window.top && window.name === 'savAppFrame') {
                document.documentElement.classList.add('sav-in-frame');
            }
        } catch (e) {}
    })();
</script>

<style>
    /* Cache la navbar en double dans le panneau interne (shell fixe) */
    html.sav-in-frame .sav-nb {
        display: none !important;
    }

    /* =====================================================
       MODE CLAIR — ALABASTER + DEEP FOREST / TEAL ÉMERAUDE
       (Remplace aussi la palette bleue existante des pages)
    ===================================================== */
    :root {
        --white: #ffffff;
        --bg-base: #f4f8f7;
        --forest-950: #041f1e;
        --forest-900: #062e2b;
        --forest-800: #0c4440;
        --teal-700: #0f766e;
        --teal-600: #0d9488;
        --teal-500: #14b8a6;
        --teal-400: #2dd4bf;
        --teal-300: #5eead4;
        --teal-100: #ccfbf1;
        --teal-50: #f0fdfa;

        /* Remappage des anciennes variables --blue-* des pages */
        --blue-900: var(--forest-900);
        --blue-800: var(--forest-800);
        --blue-700: var(--teal-700);
        --blue-600: var(--teal-600);
        --blue-500: var(--teal-500);
        --blue-400: var(--teal-400);
        --blue-300: var(--teal-300);
        --blue-100: var(--teal-100);
        --blue-50: var(--teal-50);

        --ink-900: #0b1f1e;
        --ink-700: #2c4745;
        --ink-600: #3d5c5a;
        --ink-500: #55706e;
        --ink-400: #809997;

        --line: rgba(6, 46, 43, 0.09);
        --line-strong: rgba(13, 148, 136, 0.28);
        --shadow-sm: 0 8px 24px -12px rgba(6, 46, 43, 0.14);
        --shadow-md: 0 18px 40px -18px rgba(6, 46, 43, 0.18);
        --glass: rgba(255, 255, 255, 0.84);
    }

    html, body {
        background: var(--bg-base);
        color: var(--ink-900);
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
    }

    /* ---------- Fond clair : Dot Matrix + Orbs Émeraude ---------- */
    .aurora::before {
        background: radial-gradient(circle, #99f6e4, transparent 70%);
        opacity: 0.42;
    }
    .aurora::after {
        background: radial-gradient(circle, #a7f3d0, transparent 70%);
        opacity: 0.36;
    }
    .grid-overlay {
        background-image: radial-gradient(rgba(13, 148, 136, 0.18) 1.2px, transparent 1.2px);
        background-size: 28px 28px;
        -webkit-mask-image: radial-gradient(ellipse 85% 75% at 50% 25%, #000 30%, transparent 100%);
        mask-image: radial-gradient(ellipse 85% 75% at 50% 25%, #000 30%, transparent 100%);
    }
    .circle {
        background: var(--teal-400);
        box-shadow: 0 0 10px rgba(13, 148, 136, 0.28);
    }
    /* Fond b2b-choice */
    body::before {
        background:
            radial-gradient(circle at 0% 0%, rgba(153, 246, 228, 0.42), transparent 45%),
            radial-gradient(circle at 100% 100%, rgba(167, 243, 208, 0.42), transparent 45%),
            radial-gradient(rgba(13, 148, 136, 0.14) 1.2px, transparent 1.2px);
        background-size: auto, auto, 28px 28px;
    }

    /* ---------- Navbar / Topbar (style Accueil) ---------- */
    .navbar-custom,
    .topbar {
        background: var(--glass);
        backdrop-filter: saturate(180%) blur(18px);
        -webkit-backdrop-filter: saturate(180%) blur(18px);
        border-bottom: 1px solid var(--line);
    }
    .navbar-brand,
    .brand {
        font-family: 'Outfit', 'Inter', sans-serif;
        color: var(--ink-900);
    }
    .navbar-brand .brand-icon,
    .brand > i {
        background: linear-gradient(135deg, var(--forest-900), var(--teal-600));
        box-shadow: 0 8px 18px -6px rgba(13, 148, 136, 0.45);
    }
    .navbar-brand .brand-text,
    .brand-text,
    .page-title {
        background: linear-gradient(135deg, var(--forest-900), var(--teal-600));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    /* ---------- Bouton lune / soleil (aligné sur Accueil) ---------- */
    .theme-toggle {
        width: 38px;
        height: 38px;
        padding: 0;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        border: 1px solid var(--line);
        background: var(--white);
        color: var(--teal-600);
        font-size: 14px;
        cursor: pointer;
        box-shadow: var(--shadow-sm);
        transition: all 0.25s cubic-bezier(.34, 1.56, .64, 1);
    }
    .theme-toggle:hover {
        background: var(--teal-50);
        border-color: var(--line-strong);
        color: var(--forest-900);
        transform: translateY(-2px) rotate(-10deg);
    }
    .theme-toggle:focus-visible { outline: 2px solid var(--teal-600); outline-offset: 2px; }

    /* ---------- Boutons principaux (contraste net blanc sur émeraude foncé) ---------- */
    .btn-nav {
        border-color: var(--line);
        color: var(--ink-700);
        box-shadow: var(--shadow-sm);
    }
    .btn-nav:hover {
        background: var(--teal-50);
        border-color: var(--line-strong);
        color: var(--ink-900);
    }
    .btn-nav.primary,
    .btn-nav.active,
    .btn-primary-custom,
    .btn-go:not(.btn-dl),
    .btn-dl:not(.disabled):not(.btn-go),
    .filter-chip.active,
    .st.active .st-num,
    .bsm-btn,
    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, var(--forest-900), var(--teal-700));
        border-color: transparent;
        color: #ffffff;
        box-shadow: 0 10px 22px -8px rgba(13, 148, 136, 0.48);
    }
    .btn-nav.primary:hover,
    .btn-nav.active:hover,
    .btn-primary-custom:hover:not(:disabled),
    .btn-go:not(.btn-dl):hover,
    .btn-dl:not(.disabled):not(.btn-go):hover,
    .bsm-btn:hover {
        background: linear-gradient(135deg, var(--teal-700), var(--teal-500));
        color: #ffffff;
        box-shadow: 0 14px 26px -8px rgba(13, 148, 136, 0.56);
    }

    /* ---------- Cartes & Héros (mode clair émeraude) ---------- */
    .hero-card,
    .card-custom,
    .stat-card,
    .month-card,
    .choice {
        border-color: var(--line);
        box-shadow: var(--shadow-md);
    }
    .card-custom::before,
    .hero-card::before {
        background: linear-gradient(90deg, var(--forest-900), var(--teal-600), #34d399, var(--teal-400));
    }
    .hero-icon,
    .stat-icon:not(.green):not(.amber),
    .drop-icon,
    .file-ico {
        background: linear-gradient(135deg, var(--forest-900), var(--teal-600));
        box-shadow: 0 10px 22px -8px rgba(13, 148, 136, 0.45);
    }
    /* Hero bannière b2b-sav */
    .hero {
        background: linear-gradient(135deg, var(--forest-950) 0%, var(--forest-800) 52%, var(--teal-600) 125%);
        box-shadow: 0 24px 55px -16px rgba(6, 46, 43, 0.42), 0 0 0 1px rgba(255, 255, 255, 0.16) inset;
    }
    /* Cartes b2b-choice */
    .choice.racc { --acc: linear-gradient(135deg, var(--forest-900), var(--teal-700)); }
    .choice.sav  { --acc: linear-gradient(135deg, var(--teal-600), #10b981); }
    .choice.racc .ico,
    .choice.sav .ico {
        box-shadow: 0 14px 28px -8px rgba(13, 148, 136, 0.42);
    }
    .choice:hover {
        border-color: var(--line-strong);
        box-shadow: 0 28px 54px -18px rgba(6, 46, 43, 0.32);
    }
    .choice h2,
    .wrap h1 {
        font-family: 'Outfit', 'Inter', sans-serif;
        color: var(--ink-900);
    }
    /* B2B SAV suivi du mois (.bsm) — mode clair */
    .bsm {
        border-color: var(--line);
        box-shadow: var(--shadow-md);
    }
    .bsm-head {
        background: linear-gradient(180deg, var(--teal-50), #ffffff);
        border-bottom-color: var(--line);
    }
    .bsm-kpi {
        border-color: var(--line);
        box-shadow: 0 10px 26px -18px rgba(6, 46, 43, 0.4);
    }
    .bsm-kpi::before { background: var(--c, var(--teal-600)); }
    .bsm-kpi.main {
        background: linear-gradient(135deg, var(--forest-900), var(--teal-700));
        color: #ffffff;
    }
    .bsm-kpi.main::before { background: var(--teal-400); }
    .bsm-chip.on {
        background: var(--teal-50);
        border-color: var(--teal-600);
        color: var(--teal-700);
    }
    .bsm th {
        background: var(--teal-50);
        color: var(--ink-900);
    }
    .bsm td { border-top-color: var(--line); }

    /* ---------- Cartes de contrôle sombres (.dg-card : admin-users, b2b, eps-check) ---------- */
    .dg-card {
        border-color: rgba(45, 212, 191, 0.28);
        background:
            radial-gradient(circle at 0% 0%, rgba(13, 148, 136, 0.2), transparent 46%),
            linear-gradient(180deg, #0b2422 0%, #051211 100%);
        box-shadow: 0 30px 70px rgba(4, 31, 30, 0.48), 0 0 0 1px rgba(255, 255, 255, 0.04) inset;
        color: #e6fffb;
    }
    .dg-head { border-bottom-color: rgba(45, 212, 191, 0.18); }
    .dg-title i {
        background: linear-gradient(135deg, var(--teal-700), var(--teal-400));
        box-shadow: 0 6px 16px rgba(13, 148, 136, 0.45);
    }
    .dg-badge {
        border-color: rgba(45, 212, 191, 0.4);
        background: rgba(20, 184, 166, 0.12);
        color: #5eead4;
    }
    .dg-badge b { color: #99f6e4; }
    .dg-badge .dot {
        background: #2dd4bf;
        box-shadow: 0 0 0 0 rgba(45, 212, 191, 0.7);
    }
    .dg-search i { color: #7ca3a0; }
    .dg-search input {
        border-color: rgba(45, 212, 191, 0.28);
        color: #ecfdf5;
    }
    .dg-search input::placeholder { color: #7ca3a0; }
    .dg-search input:focus {
        border-color: #2dd4bf;
        box-shadow: 0 0 0 3px rgba(45, 212, 191, 0.2);
    }
    .dg-table th {
        color: #99f6e4;
        background: #081c1a;
        border-bottom-color: rgba(45, 212, 191, 0.22);
    }
    .dg-foot {
        color: #8ea8a6;
        border-top-color: rgba(45, 212, 191, 0.18);
    }

    /* ---------- Scrollbar (clair) ---------- */
    ::-webkit-scrollbar-track { background: var(--teal-50); }
    ::-webkit-scrollbar-thumb { background: rgba(13, 148, 136, 0.35); border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: rgba(13, 148, 136, 0.55); }

    /* =====================================================
       MODE SOMBRE — OBSIDIAN TEAL (identique à home.blade.php)
    ===================================================== */
    html[data-theme="dark"] {
        color-scheme: dark;

        --white: #0b1a19;
        --bg-base: #050d0d;
        --teal-50: rgba(20, 184, 166, 0.15);
        --teal-100: rgba(45, 212, 191, 0.24);

        --blue-900: #ecfdf5;
        --blue-800: #99f6e4;
        --blue-700: #0f766e;
        --blue-600: #14b8a6;
        --blue-500: #14b8a6;
        --blue-400: #2dd4bf;
        --blue-100: rgba(45, 212, 191, 0.24);
        --blue-50: rgba(20, 184, 166, 0.15);

        --ink-900: #ecfdf5;
        --ink-700: #cbd5e1;
        --ink-600: #a7c2c0;
        --ink-500: #8ea8a6;
        --ink-400: #5f7a78;

        --green-bg: rgba(16, 185, 129, 0.12);
        --green-line: rgba(52, 211, 153, 0.4);

        --line: rgba(148, 184, 180, 0.14);
        --line-strong: rgba(45, 212, 191, 0.42);
        --shadow-sm: 0 12px 28px -12px rgba(0, 0, 0, 0.62);
        --shadow-md: 0 22px 46px -18px rgba(0, 0, 0, 0.72);
        --glass: rgba(6, 17, 17, 0.86);

        --d-page: #050d0d;
        --d-surface: #0b1a19;
        --d-card: rgba(11, 26, 25, 0.92);
        --d-nav: rgba(6, 17, 17, 0.86);
    }

    /* ---------- Fond sombre ---------- */
    html[data-theme="dark"],
    html[data-theme="dark"] body {
        background: var(--d-page);
        color: var(--ink-900);
    }
    html[data-theme="dark"] .aurora::before {
        background: radial-gradient(circle, rgba(13, 148, 136, 0.42), transparent 70%);
        opacity: 0.42;
    }
    html[data-theme="dark"] .aurora::after {
        background: radial-gradient(circle, rgba(16, 185, 129, 0.32), transparent 70%);
        opacity: 0.36;
    }
    html[data-theme="dark"] .grid-overlay {
        background-image: radial-gradient(rgba(45, 212, 191, 0.16) 1.2px, transparent 1.2px);
    }
    html[data-theme="dark"] body::before {
        background:
            radial-gradient(circle at 0% 0%, rgba(13, 148, 136, 0.24), transparent 46%),
            radial-gradient(circle at 100% 100%, rgba(16, 185, 129, 0.18), transparent 46%),
            radial-gradient(rgba(45, 212, 191, 0.14) 1.2px, transparent 1.2px);
        background-size: auto, auto, 28px 28px;
    }

    /* ---------- Navbar sombre ---------- */
    html[data-theme="dark"] .navbar-custom,
    html[data-theme="dark"] .topbar {
        background: var(--d-nav);
        border-bottom-color: var(--line);
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.52);
    }
    html[data-theme="dark"] .navbar-brand,
    html[data-theme="dark"] .brand { color: var(--ink-900) !important; }
    html[data-theme="dark"] .navbar-brand .brand-text,
    html[data-theme="dark"] .brand-text,
    html[data-theme="dark"] .page-title {
        background: linear-gradient(135deg, #ecfdf5, #2dd4bf);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    html[data-theme="dark"] .theme-toggle {
        background: var(--d-surface);
        border-color: var(--line);
        color: #2dd4bf;
    }
    html[data-theme="dark"] .theme-toggle:hover {
        background: rgba(20, 184, 166, 0.16);
        border-color: var(--line-strong);
        color: #fbbf24;
    }

    /* ---------- Cartes / panneaux sombres ---------- */
    html[data-theme="dark"] .card-custom,
    html[data-theme="dark"] .hero-card,
    html[data-theme="dark"] .stat-card,
    html[data-theme="dark"] .info-item,
    html[data-theme="dark"] .choice,
    html[data-theme="dark"] .month-card,
    html[data-theme="dark"] .type-box,
    html[data-theme="dark"] .bsm {
        background: var(--d-card);
        color: var(--ink-900);
        border-color: var(--line);
        box-shadow: 0 30px 70px rgba(0, 0, 0, 0.58), 0 0 0 1px rgba(45, 212, 191, 0.05) inset;
    }
    html[data-theme="dark"] .choice:hover {
        border-color: var(--line-strong);
        box-shadow: 0 26px 52px -16px rgba(4, 31, 30, 0.72), 0 0 26px -8px rgba(45, 212, 191, 0.35);
    }
    html[data-theme="dark"] .choice p,
    html[data-theme="dark"] .wrap .sub,
    html[data-theme="dark"] .page-sub { color: var(--ink-500); }
    html[data-theme="dark"] .rules { background: rgba(11, 26, 25, 0.8); border-color: var(--line); }
    html[data-theme="dark"] .rules summary { color: var(--teal-400); }
    html[data-theme="dark"] .rules td b { color: var(--ink-900); }
    html[data-theme="dark"] .rules th { color: var(--ink-500); }
    html[data-theme="dark"] .rules th,
    html[data-theme="dark"] .rules td { border-bottom-color: var(--line); }
    html[data-theme="dark"] .presta-legend { color: var(--ink-600); }
    html[data-theme="dark"] .presta-legend i { border-color: rgba(255, 255, 255, 0.25); }
    html[data-theme="dark"] .guide-card.bundle-guide { background: rgba(20, 184, 166, 0.08); }
    html[data-theme="dark"] .manual-box { background: rgba(245, 158, 11, 0.08); }
    html[data-theme="dark"] .cols-req { background: var(--d-surface); border-color: var(--line); }
    html[data-theme="dark"] .col-chip:hover { background: rgba(20, 184, 166, 0.22); }
    html[data-theme="dark"] .tbl th { background: rgba(20, 184, 166, 0.12); color: var(--ink-500); border-bottom-color: var(--line); }
    html[data-theme="dark"] .archive-table th { background: rgba(20, 184, 166, 0.12); color: var(--ink-500); border-bottom-color: var(--line); }
    html[data-theme="dark"] .archive-table td { border-bottom-color: var(--line); }
    html[data-theme="dark"] .archive-table tbody tr:hover { background: rgba(20, 184, 166, 0.1); }
    html[data-theme="dark"] .filter-group { background: var(--d-surface); border-color: var(--line); }
    html[data-theme="dark"] .btn-dl.disabled { background: rgba(148, 184, 180, 0.14); color: var(--ink-400); }

    /* ---------- Boutons / pastilles sombres ---------- */
    html[data-theme="dark"] .btn-nav:not(.primary):not(.active),
    html[data-theme="dark"] .btn-reset,
    html[data-theme="dark"] .file-chip-clear,
    html[data-theme="dark"] .btn-clear,
    html[data-theme="dark"] .btn-icon,
    html[data-theme="dark"] .part-pill,
    html[data-theme="dark"] .chip:not(.t):not(.v):not(.c):not(.o),
    html[data-theme="dark"] .col-block,
    html[data-theme="dark"] .step-dot,
    html[data-theme="dark"] .step:not(.active) .num-b,
    html[data-theme="dark"] .tab:not(.on),
    html[data-theme="dark"] .btn-copy-all {
        background: var(--d-surface);
        color: var(--ink-700);
        border-color: var(--line);
    }
    html[data-theme="dark"] .btn-nav:not(.primary):not(.active):hover,
    html[data-theme="dark"] .btn-reset:hover,
    html[data-theme="dark"] .tab:not(.on):hover {
        background: rgba(20, 184, 166, 0.16);
        border-color: var(--line-strong);
        color: var(--ink-900);
    }
    html[data-theme="dark"] .btn-icon:hover,
    html[data-theme="dark"] .part-pill:hover,
    html[data-theme="dark"] .btn-copy-all:hover {
        background: var(--teal-600);
        border-color: var(--teal-600);
        color: #ffffff;
    }
    html[data-theme="dark"] .btn-clear:hover,
    html[data-theme="dark"] .file-chip-clear:hover,
    html[data-theme="dark"] .btn-icon.danger:hover { background: #dc2626; color: #ffffff; }
    html[data-theme="dark"] .btn-logout { color: #f87171; border-color: rgba(248, 113, 113, 0.35); }
    html[data-theme="dark"] .btn-logout:hover { background: #dc2626; border-color: #dc2626; color: #ffffff; }
    html[data-theme="dark"] .btn-clear,
    html[data-theme="dark"] .btn-icon.danger { color: #f87171; }
    html[data-theme="dark"] .btn-nav.b2b { background: rgba(20, 184, 166, 0.16); }
    html[data-theme="dark"] .btn-export:disabled { background: rgba(255, 255, 255, 0.08); }
    html[data-theme="dark"] .btn-nav.primary,
    html[data-theme="dark"] .btn-nav.active,
    html[data-theme="dark"] .btn-primary-custom,
    html[data-theme="dark"] .btn-go:not(.btn-dl),
    html[data-theme="dark"] .btn-dl:not(.disabled):not(.btn-go),
    html[data-theme="dark"] .filter-chip.active,
    html[data-theme="dark"] .st.active .st-num,
    html[data-theme="dark"] .bsm-btn {
        background: linear-gradient(135deg, #0f766e, #0d9488);
        color: #ffffff;
    }
    html[data-theme="dark"] .btn-nav.primary:hover,
    html[data-theme="dark"] .btn-nav.active:hover,
    html[data-theme="dark"] .btn-primary-custom:hover:not(:disabled),
    html[data-theme="dark"] .btn-go:not(.btn-dl):hover,
    html[data-theme="dark"] .btn-dl:not(.disabled):not(.btn-go):hover,
    html[data-theme="dark"] .bsm-btn:hover {
        background: linear-gradient(135deg, #0d9488, #14b8a6);
        color: #ffffff;
    }

    /* ---------- Zones d'upload sombres ---------- */
    html[data-theme="dark"] .file-upload-box,
    html[data-theme="dark"] .drop,
    html[data-theme="dark"] .upload-box {
        background: linear-gradient(180deg, var(--d-surface), rgba(20, 184, 166, 0.06));
        border-color: var(--line-strong);
        color: var(--ink-900);
    }
    html[data-theme="dark"] .file-upload-box:hover,
    html[data-theme="dark"] .file-upload-box.is-drag,
    html[data-theme="dark"] .file-upload-box.has-file,
    html[data-theme="dark"] .drop:hover,
    html[data-theme="dark"] .drop.has-file,
    html[data-theme="dark"] .drop-zone:hover,
    html[data-theme="dark"] .drop-zone.dragover {
        background: rgba(20, 184, 166, 0.12);
        border-color: var(--teal-400);
    }
    html[data-theme="dark"] .drop-zone {
        background: rgba(20, 184, 166, 0.06);
        border-color: var(--line-strong);
    }
    html[data-theme="dark"] .drop-zone.has-file { background: var(--green-bg); border-color: #34d399; }
    html[data-theme="dark"] .file-info { color: #6ee7b7; }
    html[data-theme="dark"] .mode-card { background: var(--d-surface); border-color: var(--line); }
    html[data-theme="dark"] .step.active { background: rgba(20, 184, 166, 0.12); }

    /* ---------- Champs sombres ---------- */
    html[data-theme="dark"] .search-box input,
    html[data-theme="dark"] .find,
    html[data-theme="dark"] .manual-input,
    html[data-theme="dark"] .bsm-month {
        background: var(--d-surface);
        border-color: var(--line);
        color: var(--ink-900);
    }
    html[data-theme="dark"] .search-box input:focus {
        background: var(--d-surface);
        border-color: var(--teal-400);
        box-shadow: 0 0 0 4px rgba(45, 212, 191, 0.16);
    }
    html[data-theme="dark"] ::placeholder { color: var(--ink-400); opacity: 1; }
    html[data-theme="dark"] .manual-wrap,
    html[data-theme="dark"] .tw { background: var(--d-surface); }

    /* ---------- B2B SAV suivi du mois (.bsm) — mode sombre ---------- */
    html[data-theme="dark"] .bsm-head {
        background: linear-gradient(180deg, rgba(20, 184, 166, 0.1), rgba(11, 26, 25, 0.92));
        border-bottom-color: var(--line);
    }
    html[data-theme="dark"] .bsm-kpi {
        background: var(--d-surface);
        border-color: var(--line);
    }
    html[data-theme="dark"] .bsm-kpi.main {
        background: linear-gradient(135deg, var(--forest-900), var(--teal-700));
        color: #ffffff;
    }
    html[data-theme="dark"] .bsm-chip {
        background: var(--d-surface);
        border-color: var(--line);
        color: var(--ink-700);
    }
    html[data-theme="dark"] .bsm-chip.on {
        background: rgba(20, 184, 166, 0.18);
        border-color: var(--teal-400);
        color: #99f6e4;
    }
    html[data-theme="dark"] .bsm th {
        background: rgba(20, 184, 166, 0.12);
        color: #ecfdf5;
    }
    html[data-theme="dark"] .bsm td { border-top-color: var(--line); }
    html[data-theme="dark"] .bsm td.cum { color: #6ee7b7; }
    html[data-theme="dark"] .bsm .act button,
    html[data-theme="dark"] .bsm .act a {
        background: var(--d-surface);
        border-color: var(--line);
        color: var(--ink-700);
    }
    html[data-theme="dark"] .bsm-ecarts {
        background: rgba(245, 158, 11, 0.1);
        border-color: rgba(251, 191, 36, 0.38);
    }
    html[data-theme="dark"] .bsm-ecarts-h,
    html[data-theme="dark"] .bsm-ecarts-h small { color: #fcd34d; }
    html[data-theme="dark"] .bsm-ecarts-b {
        background: var(--d-surface);
        border-top-color: rgba(251, 191, 36, 0.3);
    }
    html[data-theme="dark"] .bsm-ecarts table th { background: rgba(245, 158, 11, 0.18); color: #fde68a; }
    html[data-theme="dark"] .bsm .why { background: rgba(245, 158, 11, 0.18); color: #fcd34d; }
    html[data-theme="dark"] .bsm-dbl {
        background: rgba(139, 92, 246, 0.1);
        border-color: rgba(167, 139, 250, 0.35);
    }
    html[data-theme="dark"] .bsm-dbl > summary,
    html[data-theme="dark"] .bsm-dbl > summary small { color: #c4b5fd; }
    html[data-theme="dark"] .bsm-dbl .bsm-ecarts-b { border-top-color: rgba(167, 139, 250, 0.25); }
    html[data-theme="dark"] .bsm-dbl table th { background: rgba(139, 92, 246, 0.18); color: #ddd6fe; }
    html[data-theme="dark"] .bsm .tag.same { background: rgba(16, 185, 129, 0.18); color: #6ee7b7; }
    html[data-theme="dark"] .bsm .tag.diff { background: rgba(245, 158, 11, 0.18); color: #fcd34d; }

    /* ---------- Alertes / badges sombres ---------- */
    html[data-theme="dark"] .alert-modern,
    html[data-theme="dark"] .alert-err,
    html[data-theme="dark"] .required-tag,
    html[data-theme="dark"] .tag.req {
        background: rgba(239, 68, 68, 0.12);
        color: #fca5a5;
        border-color: rgba(239, 68, 68, 0.38);
    }
    html[data-theme="dark"] .alert-warn,
    html[data-theme="dark"] .soon {
        background: rgba(245, 158, 11, 0.14);
        color: #fcd34d;
        border-color: rgba(251, 191, 36, 0.35);
    }
    html[data-theme="dark"] .alert-success-modern,
    html[data-theme="dark"] .alert-modern.alert-success-modern,
    html[data-theme="dark"] .alert-ok {
        background: rgba(16, 185, 129, 0.12);
        color: #6ee7b7;
        border-color: rgba(52, 211, 153, 0.4);
    }
    html[data-theme="dark"] .alert-ok i,
    html[data-theme="dark"] .alert-success-modern i { color: #34d399; }
    html[data-theme="dark"] .alert-box {
        background: var(--d-surface);
        border-color: var(--line);
        color: var(--ink-900);
    }
    html[data-theme="dark"] .badge-mode.kyntus {
        background: rgba(20, 184, 166, 0.18);
        color: #5eead4;
        border-color: rgba(45, 212, 191, 0.35);
    }
    html[data-theme="dark"] .badge-mode.tisseo,
    html[data-theme="dark"] .mode-pill.live { background: rgba(16, 185, 129, 0.14); color: #6ee7b7; }
    html[data-theme="dark"] .badge-mode.both { background: rgba(139, 92, 246, 0.16); color: #c4b5fd; }
    html[data-theme="dark"] .mode-pill.sim { background: rgba(245, 158, 11, 0.14); color: #fcd34d; }
    html[data-theme="dark"] .ras-bar { background: rgba(239, 68, 68, 0.2); }
    html[data-theme="dark"] .missing { color: #fbbf24; }
    html[data-theme="dark"] .chip.t { background: rgba(20, 184, 166, 0.14); border-color: rgba(45, 212, 191, 0.4); }
    html[data-theme="dark"] .chip.v { background: rgba(16, 185, 129, 0.14); border-color: rgba(16, 185, 129, 0.4); color: #6ee7b7; }
    html[data-theme="dark"] .chip.c { background: rgba(244, 63, 94, 0.14); border-color: rgba(244, 63, 94, 0.4); color: #fda4af; }
    html[data-theme="dark"] .chip.o { background: rgba(245, 158, 11, 0.14); border-color: rgba(245, 158, 11, 0.4); color: #fcd34d; }

    /* ---------- Tableaux Garanties ---------- */
    html[data-theme="dark"] .tw th,
    html[data-theme="dark"] .manual-table th { background: var(--forest-900); color: #ffffff; }
    html[data-theme="dark"] .tw th.g  { background: #15803d; }
    html[data-theme="dark"] .tw th.o  { background: #c2410c; }
    html[data-theme="dark"] .tw th.bn { background: #041f1e; }
    html[data-theme="dark"] .tw th.by { background: #ffc000; color: #0b1f1e; }
    html[data-theme="dark"] .tw tr.ko td { background: rgba(239, 68, 68, 0.14); }
    html[data-theme="dark"] .tw tr.ko:hover td { background: rgba(239, 68, 68, 0.22); }
    html[data-theme="dark"] .tw td.ok { background: rgba(16, 185, 129, 0.16) !important; color: #6ee7b7; }
    html[data-theme="dark"] .tw td.bad { color: #fda4af; }
    html[data-theme="dark"] .tw td.introuvable { background: rgba(245, 158, 11, 0.18) !important; color: #fcd34d; }
    html[data-theme="dark"] .tw.bd tr.grp td { border-top-color: #2dd4bf; }
    html[data-theme="dark"] .rules-table th { background: linear-gradient(135deg, var(--forest-900), var(--teal-700)); color: #ffffff; }

    /* ---------- Hero b2b-sav sombre ---------- */
    html[data-theme="dark"] .hero {
        background: linear-gradient(135deg, #0b1f1e 0%, #071414 60%, #0e2c2a 100%);
        border: 1px solid rgba(45, 212, 191, 0.22);
    }

    /* ---------- Chargement ---------- */
    html[data-theme="dark"] #loading-overlay { background: rgba(5, 13, 13, 0.88); }

    /* ---------- Modales Bootstrap ---------- */
    html[data-theme="dark"] .rules-modal .modal-content {
        background: var(--d-surface);
        box-shadow: 0 30px 70px rgba(0, 0, 0, 0.65);
    }
    html[data-theme="dark"] .modal-content { background-color: var(--d-surface); color: var(--ink-900); }
    html[data-theme="dark"] .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }
    html[data-theme="dark"] .text-muted { color: var(--ink-500) !important; }

    /* ---------- Pagination Bootstrap ---------- */
    html[data-theme="dark"] .pagination .page-link {
        background: var(--d-surface);
        border-color: var(--line);
        color: #99f6e4;
    }
    html[data-theme="dark"] .pagination .page-item.active .page-link {
        background: var(--teal-700);
        border-color: var(--teal-700);
        color: #ffffff;
    }
    html[data-theme="dark"] .pagination .page-item.disabled .page-link {
        background: transparent;
        color: var(--ink-400);
    }

    /* ---------- Toasts générés en JS ---------- */
    html[data-theme="dark"] #toast-container > div {
        background: var(--d-surface) !important;
        color: var(--ink-900) !important;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.58) !important;
    }

    /* ---------- Scrollbar sombre ---------- */
    html[data-theme="dark"] ::-webkit-scrollbar-track { background: #050d0d; }
    html[data-theme="dark"] ::-webkit-scrollbar-thumb { background: rgba(45, 212, 191, 0.34); }
    html[data-theme="dark"] ::-webkit-scrollbar-thumb:hover { background: rgba(45, 212, 191, 0.54); }

    /* Transition douce au changement de thème */
    html.theme-anim, html.theme-anim body,
    html.theme-anim .navbar-custom, html.theme-anim .topbar,
    html.theme-anim .card-custom, html.theme-anim .month-card,
    html.theme-anim .choice, html.theme-anim .bsm {
        transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var root = document.documentElement;
        var buttons = document.querySelectorAll('[data-theme-toggle]');

        function isDark() { return root.getAttribute('data-theme') === 'dark'; }

        function sync() {
            buttons.forEach(function (b) {
                var i = b.querySelector('i');
                if (i) i.className = isDark() ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
            });
        }

        function syncFrame(dark) {
            var frame = document.getElementById('savAppFrame');
            if (!frame) return;
            try {
                var fRoot = frame.contentDocument && frame.contentDocument.documentElement;
                if (!fRoot) return;
                fRoot.classList.add('theme-anim');
                if (dark) {
                    fRoot.setAttribute('data-theme', 'dark');
                    fRoot.setAttribute('data-bs-theme', 'dark');
                } else {
                    fRoot.removeAttribute('data-theme');
                    fRoot.removeAttribute('data-bs-theme');
                }
                setTimeout(function () { fRoot.classList.remove('theme-anim'); }, 400);
            } catch (e) {}
        }

        function apply(dark) {
            if (dark) {
                root.setAttribute('data-theme', 'dark');
                root.setAttribute('data-bs-theme', 'dark');
            } else {
                root.removeAttribute('data-theme');
                root.removeAttribute('data-bs-theme');
            }
            try { localStorage.setItem('sav_theme', dark ? 'dark' : 'light'); } catch (e) {}
            sync();
            syncFrame(dark);
        }

        buttons.forEach(function (b) {
            b.addEventListener('click', function () {
                root.classList.add('theme-anim');
                apply(!isDark());
                setTimeout(function () { root.classList.remove('theme-anim'); }, 400);
            });
        });

        /* Synchronise les autres onglets ouverts */
        window.addEventListener('storage', function (e) {
            if (e.key !== 'sav_theme') return;
            var dark = e.newValue === 'dark';
            if (dark !== isDark()) apply(dark);
        });

        sync();
    });
</script>