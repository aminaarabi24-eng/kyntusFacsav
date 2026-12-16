<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complétion Contestation - {{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --blue-900:#0b2a6f; --blue-800:#0a3d91; --blue-700:#0b4fb3;
            --blue-600:#0d63d6; --blue-500:#1a7af0; --blue-400:#3b95ff;
            --blue-100:#e4efff; --blue-50:#f2f7ff;
            --ink-900:#0f1f3d; --ink-700:#34466b; --ink-500:#5a6b8f;
            --ink-400:#66779a; --line:rgba(13,99,214,.16);
            --line-strong:rgba(13,99,214,.42);
        }

        * { box-sizing:border-box; }
        [hidden] { display:none !important; }

        html,body {
            min-height:100vh; background:#fff; color:var(--ink-900);
            font-family:'Inter','Segoe UI',-apple-system,Tahoma,sans-serif;
            -webkit-font-smoothing:antialiased; position:relative; overflow-x:hidden;
        }

        .aurora { position:fixed; inset:0; z-index:0; overflow:hidden; pointer-events:none; }
        .aurora::before,.aurora::after {
            content:""; position:absolute; border-radius:50%;
            filter:blur(110px); opacity:.38;
        }
        .aurora::before {
            width:700px; height:700px;
            background:radial-gradient(circle,#8cc0ff,transparent 70%);
            top:-250px; left:-250px;
        }
        .aurora::after {
            width:600px; height:600px;
            background:radial-gradient(circle,#b9d8ff,transparent 70%);
            bottom:-200px; right:-200px;
        }

        .grid-overlay {
            position:fixed; inset:0; z-index:1; pointer-events:none;
            background-image:
                linear-gradient(rgba(13,99,214,.07) 1px,transparent 1px),
                linear-gradient(90deg,rgba(13,99,214,.07) 1px,transparent 1px);
            background-size:60px 60px;
            mask-image:radial-gradient(circle at 50% 50%,black 30%,transparent 80%);
            -webkit-mask-image:radial-gradient(circle at 50% 50%,black 30%,transparent 80%);
        }

        @keyframes riseIn {
            from { opacity:0; transform:translateY(22px) scale(.985); }
            to { opacity:1; transform:none; }
        }
        @keyframes shimmer {
            from { background-position:0 0; }
            to { background-position:200% 0; }
        }

        .navbar-custom {
            position:sticky; top:0; z-index:100;
            background:rgba(255,255,255,.85);
            backdrop-filter:blur(20px) saturate(180%);
            border-bottom:1px solid var(--line);
            box-shadow:0 4px 24px rgba(13,79,179,.07);
            padding:12px 24px !important;
        }

        .navbar-brand {
            color:var(--blue-800) !important; font-weight:700;
            display:flex; align-items:center; gap:12px;
        }

        .brand-icon {
            width:40px; height:40px; border-radius:12px;
            display:flex; align-items:center; justify-content:center;
            background:linear-gradient(135deg,var(--blue-700),var(--blue-400));
            box-shadow:0 6px 18px rgba(13,99,214,.35);
            font-size:18px; color:#fff;
        }

        .nav-right { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }

        .btn-nav {
            display:inline-flex; align-items:center; gap:8px;
            padding:8px 18px; border-radius:50px;
            border:1px solid var(--line-strong); background:#fff;
            color:var(--blue-700); font-size:13px; font-weight:600;
            text-decoration:none; transition:all .25s ease;
        }
        .btn-nav:hover { background:var(--blue-50); color:var(--blue-800); }
        .btn-nav.primary {
            background:linear-gradient(135deg,var(--blue-700),var(--blue-400));
            border-color:transparent; color:#fff;
            box-shadow:0 10px 22px rgba(13,99,214,.32);
        }
        .btn-nav.primary:hover { color:#fff; transform:translateY(-1px); }

        .btn-logout {
            background:rgba(239,68,68,.07);
            border:1px solid rgba(239,68,68,.35);
            color:#c62828; padding:8px 18px; border-radius:50px;
            font-size:13px; font-weight:600;
            display:inline-flex; align-items:center; gap:6px;
            transition:all .25s ease;
        }
        .btn-logout:hover { background:#dc2626; border-color:#dc2626; color:#fff; }

        .main-wrap { padding-top:32px; padding-bottom:48px; position:relative; z-index:10; }

        .hero-card {
            position:relative; display:flex; align-items:center; gap:22px;
            flex-wrap:wrap; padding:26px 28px; margin-bottom:22px;
            border:1px solid var(--line); border-radius:28px;
            background:rgba(255,255,255,.94);
            box-shadow:0 30px 70px rgba(13,79,179,.13);
            overflow:hidden; animation:riseIn .7s cubic-bezier(.16,1,.3,1) both;
        }
        .hero-card::before {
            content:""; position:absolute; top:0; left:0; right:0; height:4px;
            background:linear-gradient(90deg,var(--blue-700),var(--blue-400),var(--blue-700));
            background-size:200% 100%; animation:shimmer 6s linear infinite;
        }
        .hero-icon {
            width:64px; height:64px; flex-shrink:0; border-radius:20px;
            display:flex; align-items:center; justify-content:center;
            font-size:26px; color:#fff;
            background:linear-gradient(135deg,var(--blue-700),var(--blue-400));
            box-shadow:0 14px 30px rgba(13,99,214,.35),0 0 0 6px rgba(26,122,240,.10);
        }
        .hero-text { flex:1; min-width:260px; }
        .page-title {
            font-size:26px; font-weight:800; letter-spacing:-.5px; margin:0 0 4px;
            background:linear-gradient(135deg,var(--blue-900),var(--blue-600));
            -webkit-background-clip:text; -webkit-text-fill-color:transparent;
            background-clip:text;
        }
        .page-sub { color:var(--ink-500); font-size:13px; margin:0; }

        .card-custom {
            position:relative; border:1px solid var(--line);
            border-radius:24px; background:rgba(255,255,255,.95);
            box-shadow:0 24px 60px rgba(13,79,179,.12);
            overflow:hidden; margin-bottom:22px;
            animation:riseIn .7s cubic-bezier(.16,1,.3,1) both;
        }
        .card-body-pad { padding:24px 26px; }
        .section-title { font-size:15px; font-weight:800; margin:0 0 14px; }

        .alert-modern {
            border-radius:14px; font-size:13px; padding:12px 16px;
            margin-bottom:20px; border:1px solid rgba(220,38,38,.3);
            background:#fef2f2; color:#b91c1c;
        }
        .alert-warn {
            border-radius:14px; font-size:13px; padding:12px 16px;
            margin-bottom:14px; border:1px solid rgba(180,83,9,.35);
            background:#fffbeb; color:#92400e;
        }

        .drop {
            position:relative; min-height:170px; padding:16px;
            border:1.5px dashed var(--line-strong); border-radius:18px;
            background:linear-gradient(180deg,#fff,var(--blue-50));
            display:flex; flex-direction:column; transition:all .25s ease;
        }
        .drop:hover,.drop.has-file {
            border-color:var(--blue-500); background:#fff;
            box-shadow:0 14px 30px rgba(13,99,214,.14);
        }
        .drop.has-file { border-style:solid; }

        .drop input[type=file] {
            position:absolute; inset:0; width:100%; height:100%;
            opacity:0; cursor:pointer; font-size:0; z-index:2;
        }

        .drop-label {
            font-size:13px; font-weight:700; color:var(--ink-700);
            display:flex; align-items:center; gap:8px;
        }
        .tag {
            margin-left:auto; font-size:11px; font-weight:600;
            padding:2px 8px; border-radius:50px;
        }
        .tag.req { color:#dc2626; background:#fef2f2; border:1px solid rgba(220,38,38,.25); }
        .tag.opt { color:var(--ink-400); background:var(--blue-50); border:1px solid var(--line); }

        .drop-body {
            flex:1; display:flex; flex-direction:column;
            align-items:center; justify-content:center;
            text-align:center; gap:4px;
        }
        .drop-icon {
            width:44px; height:44px; border-radius:14px;
            display:flex; align-items:center; justify-content:center;
            background:var(--blue-100); color:var(--blue-600);
            font-size:19px; margin-bottom:6px;
        }
        .drop-text { font-size:12.5px; font-weight:600; color:var(--ink-700); }
        .drop-text span { color:var(--blue-600); }
        .drop-sub { font-size:11px; color:var(--ink-400); }
        .file-name {
            font-size:12.5px; font-weight:700;
            color:var(--blue-800); word-break:break-all;
        }
        .hint { font-size:11px; color:var(--ink-500); margin-top:8px; }

        /* ✅ Colonnes attendues : sous la zone de dépôt, copiables */
        .cols-req {
            margin-top:8px;
            padding:7px 10px;
            border:1px solid var(--line);
            border-radius:10px;
            background:#fff;
        }
        .cols-req-head {
            display:flex; align-items:center; gap:6px;
            margin-bottom:5px;
        }
        .cols-req-title {
            display:flex; align-items:center; gap:5px;
            font-size:9.5px; font-weight:700;
            text-transform:uppercase; letter-spacing:.4px;
            color:var(--ink-500);
        }
        .cols-req-title i { color:var(--blue-600); font-size:9px; }
        .btn-copy-all {
            margin-left:auto;
            display:inline-flex; align-items:center; gap:4px;
            padding:1px 8px; border-radius:50px;
            border:1px solid var(--line-strong); background:var(--blue-50);
            color:var(--blue-700); font-size:10px; font-weight:600;
            cursor:pointer; transition:all .2s ease;
        }
        .btn-copy-all:hover { background:var(--blue-600); border-color:var(--blue-600); color:#fff; }
        .cols-req-list { display:flex; flex-wrap:wrap; gap:4px; }
        .col-chip {
            display:inline-flex; align-items:center; gap:4px;
            font-family:Consolas,'Courier New',monospace;
            font-size:10.5px; font-weight:600;
            padding:2px 7px; border-radius:6px;
            background:var(--blue-100); color:var(--blue-800);
            border:1px solid var(--line);
            cursor:pointer; user-select:all;
            transition:all .2s ease;
        }
        .col-chip i { font-size:8.5px; opacity:.6; }
        .col-chip:hover { border-color:var(--blue-500); background:#fff; }
        .copied {
            background:#dcfce7 !important; border-color:#16a34a !important; color:#166534 !important;
        }

        /* Bouton pour supprimer un fichier sélectionné */
        .btn-clear-file {
            display:none; position:relative; z-index:5;
            margin:8px auto 0; padding:5px 12px;
            border:1px solid #dc2626; border-radius:20px;
            background:#fef2f2; color:#dc2626;
            font-size:11px; font-weight:600; cursor:pointer;
        }
        .btn-clear-file:hover {
            background:#dc2626; color:#fff;
        }

        .btn-go {
            display:inline-flex; align-items:center; justify-content:center;
            gap:8px; height:46px; padding:0 30px;
            border-radius:50px; border:none;
            background:linear-gradient(135deg,var(--blue-700),var(--blue-400));
            color:#fff; font-size:13px; font-weight:700;
            box-shadow:0 10px 22px rgba(13,99,214,.3);
            transition:all .25s ease;
        }
        .btn-go:hover {
            transform:translateY(-1px);
            box-shadow:0 14px 28px rgba(13,99,214,.4); color:#fff;
        }
        .btn-go:disabled { opacity:.8; transform:none; }
        .btn-dl {
            background:linear-gradient(135deg,#15803d,#4ade80);
            box-shadow:0 10px 22px rgba(22,163,74,.3);
        }
        .btn-dl:hover { box-shadow:0 14px 28px rgba(22,163,74,.4); }

        .stat-card {
            display:flex; align-items:center; gap:14px;
            padding:16px 18px; height:100%;
            border:1px solid var(--line); border-radius:18px;
            background:rgba(255,255,255,.95);
            box-shadow:0 12px 30px rgba(13,79,179,.09);
            animation:riseIn .6s cubic-bezier(.16,1,.3,1) both;
        }
        .stat-icon {
            width:44px; height:44px; flex-shrink:0; border-radius:13px;
            display:flex; align-items:center; justify-content:center;
            font-size:18px; color:#fff;
            background:linear-gradient(135deg,var(--blue-700),var(--blue-400));
        }
        .stat-icon.green { background:linear-gradient(135deg,#15803d,#4ade80); }
        .stat-icon.amber { background:linear-gradient(135deg,#b45309,#fbbf24); }
        .stat-value { font-size:20px; font-weight:800; line-height:1.1; font-variant-numeric:tabular-nums; }
        .stat-label { font-size:11.5px; color:var(--ink-500); font-weight:600; margin-top:2px; }

        .tbl { width:100%; border-collapse:collapse; }
        .tbl th {
            padding:10px 14px; font-size:11px; font-weight:700;
            letter-spacing:.6px; text-transform:uppercase;
            color:var(--ink-500); background:var(--blue-50);
            border-bottom:1px solid var(--line); text-align:left;
        }
        .tbl td {
            padding:10px 14px; font-size:12.5px;
            color:var(--ink-700); border-bottom:1px solid var(--line);
        }
        .tbl tr:last-child td { border-bottom:none; }
        .num { text-align:right; font-variant-numeric:tabular-nums; font-weight:700; }
        code {
            font-size:12px; color:var(--blue-800);
            background:var(--blue-50); padding:2px 6px; border-radius:6px;
        }

        .chips { display:flex; flex-wrap:wrap; gap:6px; max-height:180px; overflow:auto; }
        .chip {
            font-family:Consolas,'Courier New',monospace; font-size:11.5px;
            padding:3px 10px; border-radius:50px;
            background:#fffbeb; color:#92400e;
            border:1px solid rgba(180,83,9,.3);
        }

        #loading-overlay {
            display:none; position:fixed; inset:0;
            background:rgba(255,255,255,.9); z-index:9999;
            justify-content:center; align-items:center;
            flex-direction:column; backdrop-filter:blur(8px);
        }
        #loading-overlay .spinner-border {
            width:3.5rem; height:3.5rem;
            color:var(--blue-600) !important; margin-bottom:18px;
        }
        #loading-overlay h6 { color:var(--blue-900); font-weight:800; }

        @media (max-width:768px) {
            .navbar-custom { padding:10px 16px !important; }
            .page-title { font-size:21px; }
        }
        @media (prefers-reduced-motion:reduce) {
            *,*::before,*::after { animation:none !important; transition:none !important; }
        }
    </style>
</head>

<body class="d-flex flex-column">

    <div class="aurora"></div>
    <div class="grid-overlay"></div>

    <div id="loading-overlay">
        <div class="spinner-border" role="status"></div>
        <h6>Croisement des fichiers en cours...</h6>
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
                <a href="{{ route('archive.index') }}" class="btn-nav"><i class="fa-solid fa-box-archive"></i> Archive</a>
                <a href="{{ route('eps.check') }}" class="btn-nav"><i class="fa-solid fa-magnifying-glass-dollar"></i> Vérification EP</a>
                <a href="{{ route('eps.export') }}" class="btn-nav"><i class="fa-solid fa-file-import"></i> Vérification (Export)</a>
                <a href="{{ route('eps.enrich') }}" class="btn-nav primary"><i class="fa-solid fa-table-list"></i> Complétion Contestation</a>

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
            <div class="hero-icon"><i class="fa-solid fa-table-list"></i></div>
            <div class="hero-text">
                <h1 class="page-title">Complétion du fichier Contestation</h1>
                <p class="page-sub">
                    Importez le fichier <b>Contestation</b> et vos fichiers d'analyse : les colonnes « À compléter »
                    sont remplies automatiquement selon l'anomalie de chaque EP (croisement sur <b>idIntervention</b>).
                </p>
            </div>
        </div>

        @if(session('error'))
            <div class="alert-modern">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-modern">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ $errors->first() }}
            </div>
        @endif

        <!-- FORMULAIRE -->
        <div class="card-custom">
            <div class="card-body-pad">

                <form id="enrich-form" action="{{ route('eps.enrich.run') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    @if(!empty($garantie))
                        <div class="alert-warn" style="background:#eff6ff; border-color:rgba(13,99,214,.35); color:#0b3a8f;">
                            <label class="d-flex align-items-start gap-2 m-0" style="cursor:pointer;">
                                <input type="checkbox" name="use_garantie" value="1" checked style="margin-top:3px;">
                                <span>
                                    <b>Utiliser le résultat « Gestion des Garanties »</b> du {{ $garantie['date'] }}
                                    @if($garantie['n_gsav'] !== null)
                                        — GSAV/GRACC : {{ $garantie['n_gsav'] }} EP · Analyse : {{ $garantie['n_analyse'] }} EP
                                    @endif
                                    <br>
                                    <small>Remplace les fichiers GSAV/GRACC et Analyse (un fichier importé ci-dessous reste prioritaire).</small>
                                </span>
                            </label>
                            <input type="hidden" name="garantie_token" value="{{ $garantie['token'] }}">
                        </div>
                    @endif

                    <div class="row g-3 mb-4">

                        <!-- FICHIER CONTESTATION -->
                        <div class="col-md-4">
                            <div class="drop" data-drop>
                                <label for="contestation_file" class="drop-label">
                                    <i class="fa-solid fa-file-excel" style="color:var(--blue-600)"></i>
                                    Contestation
                                    <span class="tag req">requis</span>
                                </label>

                                <input type="file" name="contestation_file" id="contestation_file" accept=".xlsx" required>

                                <div class="drop-body">
                                    <div class="drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                    <div class="drop-text">Glissez ou <span>parcourez</span></div>
                                    <div class="drop-sub">Fichier généré par « Vérification EP »</div>
                                    <div class="file-name" hidden></div>
                                </div>

                                <button type="button" class="btn-clear-file" data-clear-file>
                                    <i class="fa-solid fa-trash-can"></i> Supprimer le fichier
                                </button>
                            </div>
                        </div>

                        <!-- FICHIER GSAV -->
                        <div class="col-md-4">
                            <div class="drop" data-drop>
                                <label for="gsav_file" class="drop-label">
                                    <i class="fa-solid fa-file-excel" style="color:var(--blue-600)"></i>
                                    GSAV / GRACC
                                    <span class="tag opt">optionnel</span>
                                </label>

                                <input type="file" name="gsav_file" id="gsav_file" accept=".xlsx">

                                <div class="drop-body">
                                    <div class="drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                    <div class="drop-text">Glissez ou <span>parcourez</span></div>
                                    <div class="drop-sub">.xlsx</div>
                                    <div class="file-name" hidden></div>
                                </div>

                                <button type="button" class="btn-clear-file" data-clear-file>
                                    <i class="fa-solid fa-trash-can"></i> Supprimer le fichier
                                </button>
                            </div>

                            <!-- Colonnes attendues (sous le bouton, copiables) -->
                            <div class="cols-req">
                                <div class="cols-req-head">
                                    <span class="cols-req-title">
                                        <i class="fa-solid fa-table-columns"></i>
                                        Colonnes requises
                                    </span>
                                    <button type="button" class="btn-copy-all" data-copy-all>
                                        <i class="fa-regular fa-copy"></i> Copier tout
                                    </button>
                                </div>
                                <div class="cols-req-list">
                                    <span class="col-chip" data-copy title="Cliquer pour copier">idIntervention <i class="fa-regular fa-copy"></i></span>
                                    <span class="col-chip" data-copy title="Cliquer pour copier">nb <i class="fa-regular fa-copy"></i></span>
                                    <span class="col-chip" data-copy title="Cliquer pour copier">etat <i class="fa-regular fa-copy"></i></span>
                                </div>
                            </div>
                        </div>

                        <!-- FICHIER ANALYSE -->
                        <div class="col-md-4">
                            <div class="drop" data-drop>
                                <label for="analyse_file" class="drop-label">
                                    <i class="fa-solid fa-file-excel" style="color:var(--blue-600)"></i>
                                    Analyse
                                    <span class="tag opt">optionnel</span>
                                </label>

                                <input type="file" name="analyse_file" id="analyse_file" accept=".xlsx">

                                <div class="drop-body">
                                    <div class="drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                    <div class="drop-text">Glissez ou <span>parcourez</span></div>
                                    <div class="drop-sub">.xlsx</div>
                                    <div class="file-name" hidden></div>
                                </div>

                                <button type="button" class="btn-clear-file" data-clear-file>
                                    <i class="fa-solid fa-trash-can"></i> Supprimer le fichier
                                </button>
                            </div>

                            <!-- Colonnes attendues (sous le bouton, copiables) -->
                            <div class="cols-req">
                                <div class="cols-req-head">
                                    <span class="cols-req-title">
                                        <i class="fa-solid fa-table-columns"></i>
                                        Colonnes requises
                                    </span>
                                    <button type="button" class="btn-copy-all" data-copy-all>
                                        <i class="fa-regular fa-copy"></i> Copier tout
                                    </button>
                                </div>
                                <div class="cols-req-list">
                                    <span class="col-chip" data-copy title="Cliquer pour copier">idIntervention <i class="fa-regular fa-copy"></i></span>
                                    <span class="col-chip" data-copy title="Cliquer pour copier">analyse <i class="fa-regular fa-copy"></i></span>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <span class="hint m-0">
                            <i class="fa-solid fa-circle-info me-1"></i>
                            Seules les cellules <b>vides</b> sont remplies : rien n'est écrasé.
                            Importez au moins un des deux fichiers d'analyse, ou cochez le résultat Gestion des Garanties.
                        </span>

                        <button type="submit" class="btn-go" id="btn-run">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> Compléter la Contestation
                        </button>
                    </div>
                </form>

            </div>
        </div>

        @if($result)

            <!-- RÉSULTAT -->
            <div class="card-custom">
                <div class="card-body-pad d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <div class="section-title mb-1">
                            <i class="fa-solid fa-circle-check me-2" style="color:#16a34a"></i>
                            Fichier complété
                        </div>
                        <div class="page-sub">
                            {{ number_format($result['nb_rows'], 0, ',', ' ') }} EP traités ·
                            {{ number_format($result['total_filled'], 0, ',', ' ') }} cellule(s) remplie(s)
                        </div>
                    </div>

                    <form action="{{ route('eps.enrich.download') }}" method="POST" class="m-0">
                        @csrf
                        <input type="hidden" name="token" value="{{ $result['token'] }}">
                        <input type="hidden" name="name" value="{{ $result['name'] }}">
                        <button type="submit" class="btn-go btn-dl">
                            <i class="fa-solid fa-file-arrow-down"></i> Télécharger Excel
                        </button>
                    </form>
                </div>
            </div>

            @if(!empty($result['missing_columns']))
                <div class="alert-warn">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                    Colonnes introuvables dans le fichier Contestation (non complétées) :
                    <b>{{ implode(', ', $result['missing_columns']) }}</b>
                </div>
            @endif

            <div class="row g-3 mb-4">

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-list-check"></i></div>
                        <div>
                            <div class="stat-value">{{ number_format($result['nb_rows'], 0, ',', ' ') }}</div>
                            <div class="stat-label">EP dans la Contestation</div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="fa-solid fa-pen"></i></div>
                        <div>
                            <div class="stat-value">{{ number_format($result['total_filled'], 0, ',', ' ') }}</div>
                            <div class="stat-label">Cellules remplies</div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon amber"><i class="fa-solid fa-circle-question"></i></div>
                        <div>
                            <div class="stat-value">{{ $result['used_gsav'] ? $result['n_missing_gsav'] : '—' }}</div>
                            <div class="stat-label">EP absents du fichier GSAV/GRACC</div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon amber"><i class="fa-solid fa-circle-question"></i></div>
                        <div>
                            <div class="stat-value">{{ $result['used_analyse'] ? $result['n_missing_analyse'] : '—' }}</div>
                            <div class="stat-label">EP absents du fichier Analyse</div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card-custom">
                <div class="card-body-pad">
                    <div class="section-title">Cellules remplies par colonne</div>

                    @if(count($result['filled']))
                        <table class="tbl">
                            <thead>
                                <tr>
                                    <th>Colonne</th>
                                    <th class="text-end">Cellules remplies</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($result['filled'] as $col => $n)
                                    <tr>
                                        <td>{{ $col }}</td>
                                        <td class="num">{{ number_format($n, 0, ',', ' ') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="page-sub">
                            Aucune cellule remplie : vérifiez que les EP et les anomalies correspondent.
                        </div>
                    @endif
                </div>
            </div>

            @if($result['used_gsav'] && $result['n_missing_gsav'] > 0)
                <div class="card-custom">
                    <div class="card-body-pad">
                        <div class="section-title">
                            EP NOK_GSAV / NOK_GRACC absents du fichier GSAV/GRACC ({{ $result['n_missing_gsav'] }})
                        </div>
                        <div class="chips">
                            @foreach($result['missing_gsav'] as $ep)
                                <span class="chip">{{ $ep }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

        @endif

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        (function () {

            // Gestion des fichiers sélectionnés et du bouton Supprimer
            document.querySelectorAll('[data-drop]').forEach(function (box) {
                const input = box.querySelector('input[type=file]');
                const name = box.querySelector('.file-name');
                const clearBtn = box.querySelector('[data-clear-file]');

                function resetFile() {
                    input.value = '';
                    name.textContent = '';
                    name.hidden = true;
                    clearBtn.style.display = 'none';
                    box.classList.remove('has-file');
                }

                input.addEventListener('change', function () {
                    if (input.files.length) {
                        name.textContent = input.files[0].name;
                        name.hidden = false;
                        clearBtn.style.display = 'inline-block';
                        box.classList.add('has-file');
                    } else {
                        resetFile();
                    }
                });

                clearBtn.addEventListener('click', function () {
                    resetFile();
                });
            });

            // Copie des noms de colonnes
            function copyText(text) {
                if (navigator.clipboard && window.isSecureContext) {
                    return navigator.clipboard.writeText(text);
                }
                // Repli pour les sites en http
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                ta.remove();
                return Promise.resolve();
            }

            function flash(el, html) {
                const old = el.innerHTML;
                el.classList.add('copied');
                el.innerHTML = html;
                setTimeout(function () {
                    el.classList.remove('copied');
                    el.innerHTML = old;
                }, 1200);
            }

            // Clic sur une colonne : copie son nom
            document.querySelectorAll('[data-copy]').forEach(function (chip) {
                chip.addEventListener('click', function () {
                    const text = chip.textContent.trim();
                    copyText(text).then(function () {
                        flash(chip, '<i class="fa-solid fa-check"></i> Copié');
                    });
                });
            });

            // « Copier tout » : colonnes séparées par tabulation
            // → collées dans Excel, elles remplissent une ligne d'en-têtes (A1, B1, C1…)
            document.querySelectorAll('[data-copy-all]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const box = btn.closest('.cols-req');
                    const names = Array.from(box.querySelectorAll('[data-copy]'))
                        .map(function (c) { return c.textContent.trim(); });
                    copyText(names.join('\t')).then(function () {
                        flash(btn, '<i class="fa-solid fa-check"></i> Copié');
                    });
                });
            });

            // Loading lors de l'envoi du formulaire
            const form = document.getElementById('enrich-form');
            const overlay = document.getElementById('loading-overlay');
            const btn = document.getElementById('btn-run');

            form.addEventListener('submit', function () {
                overlay.style.display = 'flex';
                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Traitement...';
            });

        })();
    </script>

</body>
</html>