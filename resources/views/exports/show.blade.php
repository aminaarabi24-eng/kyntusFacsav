<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Archive {{ $batch->type }} - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --navy: #0B132B;
            --blue: #1C4ED8;
            --cyan: #06B6D4;
            --ink: #1E293B;
            --muted: #64748B;
            --line: #E2E8F0;
            --surface: #FFFFFF;
            --bg: #F8FAFC;
            --radius: 16px;
            --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        * { box-sizing: border-box; }
        html, body { height: 100%; }

        body {
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--ink);
            background: var(--bg);
            -webkit-font-smoothing: antialiased;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ===================== NAVBAR ===================== */
        .navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--line);
            padding: 16px 0;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .navbar-inner {
            width: 100%; max-width: 1400px; margin: 0 auto; padding: 0 24px;
            display: flex; align-items: center; justify-content: space-between;
        }

        .brand {
            display: inline-flex; align-items: center; gap: 12px;
            color: var(--navy); font-family: 'Manrope', sans-serif;
            font-weight: 800; font-size: 20px; text-decoration: none; letter-spacing: -0.5px;
        }

        .brand-badge {
            width: 40px; height: 40px; border-radius: 10px; display: grid; place-items: center;
            color: #fff; font-size: 18px; background: var(--navy);
        }

        .brand-sub {
            display: block; font-family: 'Inter', sans-serif; font-weight: 500;
            font-size: 10px; color: var(--muted); letter-spacing: 1px; text-transform: uppercase; margin-top: 2px;
        }

        .btn-back {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600;
            color: var(--muted); background: #fff; border: 1px solid var(--line); text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-back:hover { color: var(--navy); border-color: var(--navy); }

        .btn-primary {
            background: var(--blue); border: none; border-radius: 8px; padding: 8px 16px;
            font-weight: 600; font-size: 13px; color: #fff; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
            transition: all 0.2s;
        }
        .btn-primary:hover { background: var(--navy); color: #fff; }

        /* ===================== MAIN ===================== */
        .main-container {
            max-width: 1400px; margin: 0 auto; padding: 32px 24px; width: 100%;
            display: flex; flex-direction: column; flex: 1;
        }

        .page-header { margin-bottom: 32px; display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 16px; }
        .page-title { font-family: 'Manrope', sans-serif; font-weight: 800; font-size: 28px; color: var(--navy); margin: 0 0 8px; letter-spacing: -0.5px; }
        .page-sub { font-size: 14px; color: var(--muted); margin: 0; }

        /* ===================== CARDS ===================== */
        .card-clean {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .stat-card {
            padding: 24px; height: 100%; display: flex; flex-direction: column; position: relative;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
        
        .stat-label { font-size: 12px; font-weight: 600; text-transform: uppercase; color: var(--muted); margin-bottom: 8px; letter-spacing: 0.5px; }
        .stat-value { font-size: 28px; font-weight: 800; color: var(--navy); font-variant-numeric: tabular-nums; }

        /* ===================== TABLE ===================== */
        .table-header { padding: 20px 24px; border-bottom: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center; background: #F8FAFC; }
        .table-header h5 { font-family: 'Manrope', sans-serif; font-weight: 800; font-size: 16px; color: var(--navy); margin: 0; }

        .table-responsive { max-height: 70vh; overflow-y: auto; overflow-x: auto; }
        
        .table { margin: 0; white-space: nowrap; }
        .table thead th {
            position: sticky; top: 0; z-index: 10;
            background: #F8FAFC; color: var(--muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;
            font-weight: 700; padding: 12px 20px; border-bottom: 2px solid var(--line);
        }
        .table tbody td { padding: 14px 20px; vertical-align: middle; font-size: 13px; border-bottom: 1px solid var(--line); color: var(--ink); }
        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr:hover { background: #F8FAFC; }
        
        /* Ligne numérotée */
        .table tbody td:first-child {
            font-weight: 700; color: var(--muted); background: #F8FAFC;
            position: sticky; left: 0; z-index: 5;
        }

        .empty-state { text-align: center; padding: 60px 20px; color: var(--muted); }
        .empty-state i { font-size: 32px; opacity: 0.3; margin-bottom: 16px; }

        /* ===================== PAGINATION (FIX) ===================== */
        .pagination-wrapper {
            padding: 20px 24px;
            border-top: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            background: #F8FAFC;
        }

        .pagination-info {
            font-size: 13px;
            color: var(--muted);
            font-weight: 500;
        }

        /* Fix pour que la pagination Laravel s'affiche bien */
        .pagination-wrapper nav svg {
            width: 20px !important;
            height: 20px !important;
            display: inline-block;
            vertical-align: middle;
        }

        /* Nettoyage des éléments par défaut de Laravel (Tailwind) */
        .pagination-wrapper nav > div:first-child {
            display: none !important; /* Cache le "Showing X to Y" */
        }

        .pagination-wrapper nav > div:last-child {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .pagination-wrapper nav a, 
        .pagination-wrapper nav span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink);
        }

        .pagination-wrapper nav a:hover {
            border-color: var(--blue);
            color: var(--blue);
            background: #EFF6FF;
        }

        .pagination-wrapper nav span[aria-current="page"] {
            background: var(--navy);
            color: #fff;
            border-color: var(--navy);
        }

        .pagination-wrapper nav span.cursor-default {
            color: var(--muted);
            background: #fff;
            border-color: var(--line);
        }

        /* ===================== RESPONSIVE ===================== */
        @media (max-width: 768px) {
            .main-container { padding: 24px 16px; }
            .navbar-inner { padding: 0 16px; }
            .page-header { flex-direction: column; align-items: flex-start; }
            .pagination-wrapper { flex-direction: column; align-items: center; }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="navbar-inner">
        <a href="#" class="brand">
            <span class="brand-badge"><i class="fa-solid fa-box-archive"></i></span>
            <span>
                Détails de l'Archive
                <span class="brand-sub">{{ $batch->type }}</span>
            </span>
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('exports.index') }}" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i> Retour
            </a>
            <a href="{{ route('exports.original', $batch) }}" class="btn-primary">
                <i class="fa-solid fa-download"></i> Fichier original
            </a>
        </div>
    </div>
</nav>

<div class="main-container">

    <!-- HEADER -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Archive {{ $batch->type }}</h1>
            <p class="page-sub"><i class="fa-solid fa-file-invoice me-2"></i>{{ $batch->original_filename }}</p>
        </div>
        <div class="text-muted small fw-bold">
            Importé le {{ $batch->created_at->format('d/m/Y à H:i') }}
        </div>
    </div>

    <!-- STATS -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card-clean stat-card">
                <div class="stat-label">Total</div>
                <div class="stat-value">{{ number_format((float)$batch->total, 2, ',', ' ') }} <span style="font-size: 16px; color: var(--muted);">€</span></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-clean stat-card">
                <div class="stat-label">Total Brut</div>
                <div class="stat-value">{{ number_format((float)$batch->total_brut, 2, ',', ' ') }} <span style="font-size: 16px; color: var(--muted);">€</span></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-clean stat-card">
                <div class="stat-label">Nombre de lignes</div>
                <div class="stat-value">{{ number_format($batch->row_count) }}</div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card-clean" style="flex: 1;">
        <div class="table-header">
            <h5><i class="fa-solid fa-table me-2 text-muted"></i> Toutes les colonnes archivées</h5>
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">{{ count($columns) }} colonnes</span>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="width: 80px;">N° Ligne</th>
                        @foreach($columns as $column)
                            <th>{{ $column }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td>{{ $row->row_number }}</td>
                            @foreach($columns as $column)
                                <td>{{ data_get($row->data, $column) }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columns) + 1 }}">
                                <div class="empty-state">
                                    <i class="fa-solid fa-inbox d-block"></i>
                                    <div>Aucune ligne archivée pour le moment.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION M9ADA -->
        @if($rows->hasPages())
            <div class="pagination-wrapper">
                <div class="pagination-info">
                    Affichage de <strong>{{ $rows->firstItem() }}</strong> à <strong>{{ $rows->lastItem() }}</strong> sur <strong>{{ number_format($rows->total()) }}</strong> résultats
                </div>
                <div>
                    {{ $rows->links() }}
                </div>
            </div>
        @endif
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>