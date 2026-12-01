<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exports - Choix de la société - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --blue-900:#0b2a6f; --blue-800:#0a3d91; --blue-600:#0d63d6; --blue-400:#3b95ff; --ink-500:#5a6b8f; --line:rgba(13,99,214,.16); }
        html, body { min-height:100vh; margin:0; background:#f4f7fd; color:#0f1f3d; font-family:'Inter','Segoe UI',Tahoma,sans-serif; }
        body::before { content:""; position:fixed; inset:0; pointer-events:none;
            background:radial-gradient(circle at 0% 0%, rgba(140,192,255,.25), transparent 45%),
                       radial-gradient(circle at 100% 100%, rgba(185,216,255,.3), transparent 45%),
                       linear-gradient(rgba(13,99,214,.04) 1px, transparent 1px),
                       linear-gradient(90deg, rgba(13,99,214,.04) 1px, transparent 1px);
            background-size:auto,auto,56px 56px,56px 56px; }
        .topbar { position:sticky; top:0; z-index:10; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;
            padding:12px 28px; background:rgba(255,255,255,.92); backdrop-filter:blur(14px); border-bottom:1px solid var(--line); }
        .brand { display:flex; align-items:center; gap:12px; font-weight:800; color:var(--blue-900); font-size:17px; }
        .brand i { width:40px; height:40px; border-radius:12px; display:grid; place-items:center; color:#fff;
            background:linear-gradient(135deg,var(--blue-800),var(--blue-600)); }
        .btn-nav { display:inline-flex; align-items:center; gap:7px; padding:8px 16px; border-radius:999px; border:1px solid var(--line);
            background:#fff; color:var(--blue-800); font-size:12.5px; font-weight:700; text-decoration:none; cursor:pointer; }
        .btn-logout { color:#dc2626; border-color:rgba(220,38,38,.3); }
        .btn-logout:hover { background:#dc2626; color:#fff; }
        .wrap { position:relative; z-index:2; max-width:920px; margin:0 auto; padding:56px 20px; text-align:center; }
        h1 { font-size:30px; font-weight:900; color:var(--blue-900); margin:0 0 6px; }
        .sub { color:var(--ink-500); margin-bottom:34px; font-size:14px; }
        .grid { display:grid; grid-template-columns:repeat(2,1fr); gap:24px; }
        @media (max-width:720px){ .grid{ grid-template-columns:1fr; } }
        .soc { position:relative; display:block; text-decoration:none; color:inherit; background:#fff; border-radius:26px; padding:38px 28px 32px;
            border:1px solid var(--line); box-shadow:0 18px 40px -18px rgba(13,99,214,.3); overflow:hidden; transition:.3s; }
        .soc::before { content:""; position:absolute; top:0; left:0; right:0; height:5px; background:linear-gradient(90deg,var(--c1),var(--c2)); }
        .soc:hover { transform:translateY(-6px); box-shadow:0 26px 50px -18px rgba(13,99,214,.4); }
        .soc .ico { width:78px; height:78px; margin:0 auto 18px; border-radius:22px; display:grid; place-items:center; font-size:32px; color:#fff;
            background:linear-gradient(135deg,var(--c1),var(--c2)); box-shadow:0 14px 28px -8px var(--c2); }
        .soc h2 { margin:0 0 8px; font-size:24px; font-weight:900; color:var(--blue-900); }
        .soc p { margin:0 0 22px; font-size:13px; color:var(--ink-500); line-height:1.5; }
        .soc .go { display:inline-flex; align-items:center; gap:8px; padding:10px 22px; border-radius:999px; color:#fff; font-weight:800; font-size:13px;
            background:linear-gradient(135deg,var(--c1),var(--c2)); }
        .kyntus { --c1:#0b3a9a; --c2:#3b95ff; }
        .tesseo { --c1:#9f1239; --c2:#f0687c; }
    </style>
</head>
<body>
<div class="topbar">
    <span class="brand"><i class="fa-solid fa-file-excel"></i> Gestion des Factures SAV</span>
    <div class="d-flex gap-2 flex-wrap">
        @if(session('role') !== 'manager')
            <a href="{{ route('home') }}" class="btn-nav"><i class="fa-solid fa-house"></i> Accueil</a>
        @endif
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn-nav btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button>
        </form>
    </div>
</div>

<div class="wrap">
    <h1>Exports</h1>
    <div class="sub">Choisissez la société dont vous voulez consulter les exports</div>
    <div class="grid">
        <a class="soc kyntus" href="{{ route('exports.index', ['societe' => 'kyntus']) }}">
            <div class="ico"><i class="fa-solid fa-building"></i></div>
            <h2>Kyntus</h2>
            <p>Exports RACC / SAV / PRESTA, contrôle qualité, delta et évolution mensuelle.</p>
            <span class="go">Ouvrir <i class="fa-solid fa-arrow-right"></i></span>
        </a>
        <a class="soc tesseo" href="{{ route('exports.index', ['societe' => 'tesseo']) }}">
            <div class="ico"><i class="fa-solid fa-city"></i></div>
            <h2>Tesseo</h2>
            <p>Exports RACC / SAV / PRESTA, contrôle qualité, delta et évolution mensuelle.</p>
            <span class="go">Ouvrir <i class="fa-solid fa-arrow-right"></i></span>
        </a>
    </div>
</div>
</body>
</html>