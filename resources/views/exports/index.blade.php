<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exports RACC / SAV / PRESTA - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --navy: #0A1128;
            --navy-soft: #1E293B;
            --blue: #2563EB;
            --blue-dark: #1E40AF;
            --cyan: #06B6D4;
            --indigo: #4F46E5;
            --ink: #0F172A;
            --muted: #64748B;
            --line: #E2E8F0;
            --line-soft: #F1F5F9;
            --surface: #FFFFFF;
            --bg: #F8FAFC;
            --bg-soft: #F1F5F9;
            --radius: 16px;
            --radius-lg: 20px;
            --shadow-sm: 0 1px 2px 0 rgba(15, 23, 42, 0.04);
            --shadow-md: 0 4px 12px -2px rgba(15, 23, 42, 0.06), 0 2px 6px -2px rgba(15, 23, 42, 0.04);
            --shadow-lg: 0 20px 40px -12px rgba(15, 23, 42, 0.12);
            --shadow-blue: 0 10px 30px -10px rgba(37, 99, 235, 0.35);
        }

        * { box-sizing: border-box; }
        html, body { height: 100%; }

        body {
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--ink);
            background: var(--bg);
            background-image:
                radial-gradient(at 20% 0%, rgba(79, 70, 229, 0.05) 0, transparent 50%),
                radial-gradient(at 80% 100%, rgba(6, 182, 212, 0.04) 0, transparent 50%);
            background-attachment: fixed;
            -webkit-font-smoothing: antialiased;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ===================== NAVBAR ===================== */
        .navbar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: saturate(180%) blur(16px);
            -webkit-backdrop-filter: saturate(180%) blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.6);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .navbar-inner {
            width: 100%; max-width: 1280px; margin: 0 auto; padding: 0 24px;
            display: flex; align-items: center; justify-content: space-between;
        }

        .brand {
            display: inline-flex; align-items: center; gap: 12px;
            color: var(--navy); font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800; font-size: 18px; text-decoration: none; letter-spacing: -0.3px;
        }

        .brand-badge {
            width: 40px; height: 40px; border-radius: 12px; display: grid; place-items: center;
            color: #fff; font-size: 16px;
            background: linear-gradient(135deg, var(--indigo) 0%, var(--blue) 100%);
            box-shadow: 0 8px 16px -6px rgba(79, 70, 229, 0.4);
        }

        .brand-text { display: flex; flex-direction: column; line-height: 1.2; }
        .brand-title { font-weight: 800; letter-spacing: -0.3px; }
        .brand-sub {
            display: block; font-family: 'Inter', sans-serif; font-weight: 500;
            font-size: 10px; color: var(--muted); letter-spacing: 1.2px; text-transform: uppercase; margin-top: 2px;
        }

        .nav-actions { display: flex; align-items: center; gap: 12px; }

        .btn-back {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 9px 16px; border-radius: 10px; font-size: 13px; font-weight: 600;
            color: var(--navy-soft); background: #fff; border: 1px solid var(--line); text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: var(--shadow-sm);
        }

        .btn-back:hover {
            color: var(--blue); border-color: var(--blue);
            transform: translateX(-2px);
        }

        .btn-back i { transition: transform 0.2s; }
        .btn-back:hover i { transform: translateX(-2px); }

        /* ===================== MAIN ===================== */
        .main-container {
            max-width: 1280px; margin: 0 auto; padding: 40px 24px; width: 100%;
        }

        /* Page Header */
        .page-header {
            margin-bottom: 36px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 16px;
        }

        .page-header-text { flex: 1; min-width: 280px; }

        .page-eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 11px; font-weight: 700; color: var(--blue);
            text-transform: uppercase; letter-spacing: 1.5px;
            margin-bottom: 8px;
        }
        .page-eyebrow::before {
            content: ''; width: 24px; height: 2px; background: var(--blue); border-radius: 2px;
        }

        .page-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800; font-size: 32px; color: var(--navy);
            margin: 0 0 6px; letter-spacing: -0.8px; line-height: 1.15;
        }
        .page-sub { font-size: 14px; color: var(--muted); margin: 0; font-weight: 400; }

        .header-pill {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 8px 14px; border-radius: 999px;
            background: #fff; border: 1px solid var(--line);
            font-size: 12px; font-weight: 600; color: var(--navy-soft);
            box-shadow: var(--shadow-sm);
        }
        .header-pill .dot {
            width: 8px; height: 8px; border-radius: 50%; background: #10B981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
            animation: pulseDot 2s ease-in-out infinite;
        }
        @keyframes pulseDot {
            0%, 100% { box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15); }
            50% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0.05); }
        }

        /* ===================== CARDS ===================== */
        .card-premium {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }

        /* Stats Cards */
        .stat-card {
            position: relative;
            padding: 24px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: all 0.35s cubic-bezier(0.2, 0.8, 0.2, 1);
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--accent-color);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: transparent;
        }
        .stat-card:hover::before { transform: scaleX(1); }

        .stat-card.racc { --accent-color: linear-gradient(90deg, #3B82F6, #2563EB); --icon-bg: #EFF6FF; --icon-color: #2563EB; --badge-bg: #DBEAFE; --badge-color: #1E40AF; --glow: rgba(37, 99, 235, 0.12); }
        .stat-card.sav { --accent-color: linear-gradient(90deg, #EF4444, #DC2626); --icon-bg: #FEF2F2; --icon-color: #DC2626; --badge-bg: #FEE2E2; --badge-color: #991B1B; --glow: rgba(220, 38, 38, 0.12); }
        .stat-card.presta { --accent-color: linear-gradient(90deg, #10B981, #059669); --icon-bg: #F0FDF4; --icon-color: #059669; --badge-bg: #D1FAE5; --badge-color: #065F46; --glow: rgba(16, 185, 129, 0.12); }

        .stat-card:hover { box-shadow: 0 20px 40px -12px var(--glow); }

        .stat-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .stat-type {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800; font-size: 14px; color: var(--navy-soft);
            letter-spacing: 0.5px;
        }
        .stat-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: grid; place-items: center; font-size: 17px;
            background: var(--icon-bg); color: var(--icon-color);
            transition: transform 0.3s ease;
        }
        .stat-card:hover .stat-icon { transform: scale(1.08) rotate(-5deg); }

        .stat-value {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 30px; font-weight: 800; color: var(--navy);
            letter-spacing: -1px; line-height: 1;
            font-variant-numeric: tabular-nums;
            margin-bottom: 4px;
        }
        .stat-value.secondary {
            font-size: 15px; font-weight: 700; color: var(--muted);
            letter-spacing: -0.2px; margin-top: 4px;
        }
        .stat-value.secondary .label { font-size: 11px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; margin-right: 4px; }

        .stat-label {
            font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--muted);
            margin-bottom: 8px; letter-spacing: 0.8px;
        }

        .stat-footer {
            margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--line-soft);
            display: flex; justify-content: space-between; align-items: center;
            font-size: 12px; color: var(--muted); font-weight: 500;
        }
        .stat-footer i { color: var(--muted); }

        .stat-badge {
            font-size: 10px; padding: 4px 9px; border-radius: 6px; font-weight: 700;
            background: var(--badge-bg); color: var(--badge-color); letter-spacing: 0.3px;
        }

        /* ===================== FORM ===================== */
        .form-section {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .form-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--line-soft);
            background: linear-gradient(180deg, #FFFFFF 0%, #F8FAFC 100%);
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 12px;
        }
        .form-header h5 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800; font-size: 15px; color: var(--navy);
            margin: 0; display: flex; align-items: center; gap: 10px;
        }
        .form-header .icon-wrap {
            width: 32px; height: 32px; border-radius: 8px;
            background: linear-gradient(135deg, var(--indigo), var(--blue));
            color: #fff; display: grid; place-items: center; font-size: 13px;
        }
        .form-header .hint { font-size: 12px; color: var(--muted); font-weight: 500; }

        .form-body { padding: 24px; }

        .form-label {
            font-size: 12px; font-weight: 600; color: var(--navy-soft);
            margin-bottom: 6px; display: block; letter-spacing: 0.2px;
        }
        .form-control, .form-select {
            border: 1.5px solid var(--line); border-radius: 10px; padding: 11px 14px;
            font-size: 14px; box-shadow: none; background: #fff;
            transition: all 0.2s ease;
        }
        .form-control:hover, .form-select:hover { border-color: #CBD5E1; }
        .form-control:focus, .form-select:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
            background: #fff;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--blue) 0%, var(--blue-dark) 100%);
            border: none; border-radius: 10px; padding: 11px 24px;
            font-weight: 600; font-size: 14px; color: #fff;
            transition: all 0.25s ease;
            box-shadow: var(--shadow-blue);
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 32px -8px rgba(37, 99, 235, 0.5);
            background: linear-gradient(135deg, var(--blue-dark) 0%, var(--indigo) 100%);
        }
        .btn-primary:active { transform: translateY(0); }

        /* ===================== TABLE ===================== */
        .table-section {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .table-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--line-soft);
            display: flex; justify-content: space-between; align-items: center;
            background: linear-gradient(180deg, #FFFFFF 0%, #F8FAFC 100%);
            flex-wrap: wrap; gap: 12px;
        }
        .table-header h5 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800; font-size: 15px; color: var(--navy);
            margin: 0; display: flex; align-items: center; gap: 10px;
        }
        .table-header .icon-wrap {
            width: 32px; height: 32px; border-radius: 8px;
            background: var(--bg-soft); color: var(--navy-soft);
            display: grid; place-items: center; font-size: 13px;
        }
        .table-count {
            font-size: 12px; font-weight: 600; color: var(--muted);
            padding: 4px 10px; border-radius: 6px; background: var(--bg-soft);
        }

        .table { margin: 0; }
        .table thead th {
            background: #F8FAFC; color: var(--muted);
            font-size: 10.5px; text-transform: uppercase; letter-spacing: 0.8px;
            font-weight: 700; padding: 14px 24px;
            border-bottom: 1px solid var(--line); white-space: nowrap;
        }
        .table tbody td {
            padding: 18px 24px; vertical-align: middle; font-size: 14px;
            border-bottom: 1px solid var(--line-soft);
            color: var(--ink);
        }
        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr {
            transition: background 0.2s ease;
        }
        .table tbody tr:hover { background: #F8FAFC; }

        .td-file {
            font-weight: 600; color: var(--navy);
            display: flex; align-items: center; gap: 10px;
        }
        .td-file i { color: var(--muted); font-size: 13px; }

        .td-value {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700; color: var(--navy);
            font-variant-numeric: tabular-nums;
        }
        .td-muted { color: var(--muted); font-variant-numeric: tabular-nums; font-weight: 500; }

        .badge-type {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 10.5px; padding: 5px 10px; border-radius: 6px; font-weight: 700;
            letter-spacing: 0.4px;
        }
        .badge-type::before {
            content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor;
        }
        .badge-racc { background: #EFF6FF; color: #2563EB; }
        .badge-sav { background: #FEF2F2; color: #DC2626; }
        .badge-presta { background: #F0FDF4; color: #059669; }

        .btn-action {
            display: inline-flex; align-items: center; justify-content: center;
            width: 34px; height: 34px; border-radius: 8px; border: 1px solid var(--line);
            color: var(--muted); background: #fff; transition: all 0.2s; text-decoration: none;
        }
        .btn-action:hover {
            color: var(--blue); border-color: var(--blue);
            background: #EFF6FF; transform: translateY(-1px);
            box-shadow: var(--shadow-sm);
        }

        /* ===================== ALERTS ===================== */
        .alert {
            border: none; border-radius: 12px; font-size: 14px;
            padding: 14px 18px; margin-bottom: 24px; font-weight: 500;
            display: flex; align-items: flex-start; gap: 12px;
        }
        .alert i { font-size: 18px; flex-shrink: 0; margin-top: 1px; }
        .alert-success { background: #F0FDF4; color: #166534; border: 1px solid #BBF7D0; }
        .alert-danger { background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA; }

        /* Empty state */
        .empty-state {
            text-align: center; padding: 60px 24px;
        }
        .empty-icon {
            width: 64px; height: 64px; border-radius: 50%;
            background: var(--bg-soft); color: var(--muted);
            display: inline-grid; place-items: center; font-size: 24px;
            margin-bottom: 16px;
        }
        .empty-title { font-weight: 700; color: var(--navy); margin-bottom: 4px; font-size: 15px; }
        .empty-sub { color: var(--muted); font-size: 13px; margin: 0; }

        /* Pagination */
        .pagination-wrap {
            padding: 16px 24px;
            border-top: 1px solid var(--line-soft);
            background: #F8FAFC;
        }

        /* ===================== RESPONSIVE ===================== */
        @media (max-width: 768px) {
            .main-container { padding: 24px 16px; }
            .navbar-inner { padding: 0 16px; }
            .page-title { font-size: 26px; }
            .stat-value { font-size: 26px; }
            .table thead th, .table tbody td { padding: 14px 16px; }
        }

        /* Fade-in animation */
        .fade-up {
            animation: fadeUp 0.5s ease-out both;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="navbar-inner">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-badge"><i class="fa-solid fa-file-export"></i></span>
            <span class="brand-text">
                <span class="brand-title">Exports & Analyses</span>
                <span class="brand-sub">Tableau de bord</span>
            </span>
        </a>
        <div class="nav-actions">
            <div class="header-pill d-none d-md-inline-flex">
                <span class="dot"></span>
                <span>Session active</span>
            </div>
            <a href="{{ route('home') }}" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>
</nav>

<div class="main-container">

    <!-- HEADER -->
    <div class="page-header fade-up">
        <div class="page-header-text">
            <div class="page-eyebrow">Module de gestion</div>
            <h1 class="page-title">Exports RACC / SAV / PRESTA</h1>
            <p class="page-sub">Consultez les derniers totaux et gérez l'historique de vos imports.</p>
        </div>
    </div>

    <!-- ALERTS -->
    @if(session('success'))
        <div class="alert alert-success fade-up">
            <i class="fa-solid fa-circle-check"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger fade-up">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <div>
                @foreach($errors->all() as $error) <div>{{ $error }}</div> @endforeach
            </div>
        </div>
    @endif

    <!-- CARDS -->
    <div class="row g-3 mb-4">
        @foreach(['RACC', 'SAV', 'PRESTA'] as $index => $type)
            @php
                $item = $latest->get($type);
                $iconClass = strtolower($type);
            @endphp
            <div class="col-md-4 fade-up" style="animation-delay: {{ $index * 0.05 + 0.1 }}s">
                <div class="stat-card {{ $iconClass }}">
                    <div class="stat-header">
                        <div class="stat-type">{{ $type }}</div>
                        <div class="stat-icon">
                            @if($type === 'RACC')
                                <i class="fa-solid fa-receipt"></i>
                            @elseif($type === 'SAV')
                                <i class="fa-solid fa-screwdriver-wrench"></i>
                            @else
                                <i class="fa-solid fa-briefcase"></i>
                            @endif
                        </div>
                    </div>

                    <div class="stat-label">Total</div>
                    <div class="stat-value">{{ $item ? number_format((float)$item->total, 2, ',', ' ') : '—' }}</div>

                    <div class="stat-value secondary">
                        <span class="label">Totale Brut :</span>{{ $item ? number_format((float)$item->total_brut, 2, ',', ' ') : '—' }}
                    </div>

                    <div class="stat-footer">
                        <span>
                            <i class="fa-regular fa-clock me-1"></i>
                            {{ $item ? $item->created_at->format('d/m/Y H:i') : 'Aucun import' }}
                        </span>
                        @if($item)
                            <span class="stat-badge">{{ number_format($item->row_count) }} lignes</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- ADMIN IMPORT -->
    @if((auth()->check() && auth()->user()->role === 'admin') || session('role') === 'admin')
    <div class="form-section fade-up" style="animation-delay: 0.25s">
        <div class="form-header">
            <h5>
                <span class="icon-wrap"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                Importer un nouvel export
            </h5>
            <span class="hint">Formats acceptés : .xlsx, .xls, .csv, .txt</span>
        </div>
        <div class="form-body">
            <form method="POST" action="{{ route('exports.store') }}" enctype="multipart/form-data" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-3">
                    <label class="form-label">Type d'export</label>
                    <select name="type" class="form-select" required>
                        <option value="RACC">RACC</option>
                        <option value="SAV">SAV</option>
                        <option value="PRESTA">PRESTA</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Fichier à importer</label>
                    <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv,.txt" required>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary w-100" type="submit">
                        <i class="fa-solid fa-upload me-2"></i> Importer
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- HISTORY TABLE -->
    <div class="table-section fade-up" style="animation-delay: 0.3s">
        <div class="table-header">
            <h5>
                <span class="icon-wrap"><i class="fa-solid fa-clock-rotate-left"></i></span>
                Historique des imports
            </h5>
            @if($history->count())
                <span class="table-count">{{ $history->total() ?? $history->count() }} import(s)</span>
            @endif
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Fichier</th>
                        <th>Lignes</th>
                        <th>TOTAL</th>
                        <th>TOTAL BRUT</th>
                        <th>Date d'import</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($history as $batch)
                        @php
                            $badgeClass = match($batch->type) {
                                'RACC' => 'badge-racc',
                                'SAV' => 'badge-sav',
                                'PRESTA' => 'badge-presta',
                                default => 'bg-light text-dark'
                            };
                        @endphp
                        <tr>
                            <td>
                                <span class="badge-type {{ $badgeClass }}">{{ $batch->type }}</span>
                            </td>
                            <td>
                                <span class="td-file">
                                    <i class="fa-regular fa-file"></i>
                                    {{ $batch->original_filename }}
                                </span>
                            </td>
                            <td class="td-muted">{{ number_format($batch->row_count) }}</td>
                            <td class="td-value">{{ number_format((float)$batch->total, 2, ',', ' ') }}</td>
                            <td class="td-muted">{{ number_format((float)$batch->total_brut, 2, ',', ' ') }}</td>
                            <td class="td-muted">{{ $batch->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a class="btn-action" href="{{ route('exports.show', $batch) }}" title="Détails">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a class="btn-action" href="{{ route('exports.original', $batch) }}" title="Fichier original">
                                        <i class="fa-solid fa-download"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="fa-solid fa-inbox"></i></div>
                                    <div class="empty-title">Aucun import pour le moment</div>
                                    <p class="empty-sub">Importez votre premier fichier pour commencer.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($history->hasPages())
            <div class="pagination-wrap">
                {{ $history->links() }}
            </div>
        @endif
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>