<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Paramétrage des factures - {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --navy:#0a1f44; --blue:#1e63e9; --blue-50:#eff6ff; --blue-100:#dbeafe; --muted:#64748b; --line:rgba(15,31,61,.09); }
        body { background:#f8faff; color:#0f1f3d; font-family:'Inter',sans-serif; min-height:100vh; }
        .top { background:#fff; border-bottom:1px solid var(--line); padding:13px 24px; position:sticky; top:0; z-index:50; }
        .brand { font-family:'Manrope',sans-serif; font-weight:800; color:var(--navy); display:flex; align-items:center; gap:10px; }
        .brand i { width:38px; height:38px; border-radius:11px; display:grid; place-items:center; color:#fff; background:linear-gradient(135deg,var(--navy),var(--blue)); }
        .btn-nav { border:1px solid var(--line); background:#fff; color:#334155; border-radius:999px; padding:8px 15px; font-size:12.5px; font-weight:600; text-decoration:none; }
        .btn-nav:hover { background:var(--blue-50); color:var(--navy); }
        .wrap { max-width:1000px; margin:32px auto 70px; padding:0 16px; }
        h1 { font-family:'Manrope',sans-serif; font-weight:800; font-size:28px; color:var(--navy); }
        .cardx { background:#fff; border:1px solid var(--line); border-radius:20px; box-shadow:0 12px 30px -8px rgba(10,31,68,.08); padding:24px 26px; margin-bottom:22px; }
        .cardx h2 { font-family:'Manrope',sans-serif; font-size:16px; font-weight:800; color:var(--navy); margin-bottom:16px; }
        label { font-size:12.5px; font-weight:700; color:#13316c; }
        .help { font-size:11.5px; color:var(--muted); margin-top:3px; }
        .form-control { border-radius:12px; background:var(--blue-50); border:1.5px solid var(--line); font-size:13.5px; }
        textarea.form-control { font-family:ui-monospace,Menlo,Consolas,monospace; font-size:12.5px; }
        .form-control:focus { background:#fff; border-color:var(--blue); box-shadow:0 0 0 4px rgba(30,99,233,.13); }
        .mod { font-size:10.5px; font-weight:800; background:#fef3c7; color:#92400e; border-radius:999px; padding:2px 8px; margin-left:6px; }
        .btn-save { background:linear-gradient(135deg,var(--navy),var(--blue)); color:#fff; border:0; border-radius:14px; padding:12px 26px; font-weight:700; box-shadow:0 10px 22px rgba(30,99,233,.28); }
        .btn-save:hover { color:#fff; filter:brightness(1.08); }
        .alert { border-radius:14px; font-size:13.5px; }
        table { font-size:12.5px; }
        .savebar { position:sticky; bottom:14px; z-index:40; }
    </style>
</head>
<body>
<div class="top d-flex justify-content-between align-items-center flex-wrap gap-2">
    <span class="brand"><i class="fa-solid fa-sliders"></i> Paramétrage des factures</span>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('home') }}" class="btn-nav"><i class="fa-solid fa-house"></i> Accueil</a>
        <a href="{{ route('admin.users') }}" class="btn-nav"><i class="fa-solid fa-users-gear"></i> Utilisateurs</a>
        <form action="{{ route('logout') }}" method="POST" class="m-0">@csrf
            <button class="btn-nav text-danger" type="submit"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button>
        </form>
    </div>
</div>

<div class="wrap">
    <h1>Prix de la facture par étape</h1>
    <p class="text-secondary mb-4">Modifiez ici les prix de chaque étape du calcul. Aucun code à toucher : les changements s'appliquent à la <b>prochaine facture générée</b>.</p>

    @if(session('success')) <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div> @endif
    @if($errors->any())
        <div class="alert alert-danger"><b>Corrigez les erreurs :</b>
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.facture.settings.update') }}">
        @csrf
        @foreach($groups as $group => $items)
            <div class="cardx">
                <h2>{{ $group }}</h2>
                <div class="row g-3">
                    @foreach($items as $key => $it)
                        @php $multi = in_array($it['type'], ['list','map','tiers']); @endphp
                        <div class="{{ $it['type'] === 'tiers' ? 'col-md-8' : ($multi ? 'col-md-6' : 'col-md-4') }}">
                            <label for="s_{{ $key }}">{{ $it['label'] }} @if($it['modified'])<span class="mod">modifié</span>@endif</label>
                            @if($it['type'] === 'tiers')
                                <table class="table table-sm align-middle mb-1" style="max-width:520px">
                                    <thead><tr><th>SAV MC de</th><th>à</th><th>INSTALLATION (€)</th></tr></thead>
                                    <tbody>
                                    @foreach($it['rows'] as $n => $row)
                                        <tr>
                                            <td><input type="text" inputmode="decimal" class="form-control" name="t[{{ $key }}][{{ $n }}][min]" value="{{ $row['min'] }}"></td>
                                            <td><input type="text" inputmode="decimal" class="form-control" name="t[{{ $key }}][{{ $n }}][max]" value="{{ $row['max'] }}"></td>
                                            <td><input type="text" inputmode="decimal" class="form-control" name="t[{{ $key }}][{{ $n }}][value]" value="{{ $row['value'] }}"></td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            @elseif($multi)
                                <textarea id="s_{{ $key }}" name="s[{{ $key }}]" rows="{{ max(4, substr_count($it['text'], "\n") + 2) }}" class="form-control @error("s.$key") is-invalid @enderror">{{ $it['text'] }}</textarea>
                            @else
                                <input id="s_{{ $key }}" type="text" name="s[{{ $key }}]" value="{{ $it['text'] }}" class="form-control @error("s.$key") is-invalid @enderror">
                            @endif
                            <div class="help">{{ $it['help'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="savebar d-flex gap-2 justify-content-end">
            <button type="submit" class="btn-save"><i class="fa-solid fa-floppy-disk"></i> Enregistrer les paramètres</button>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.facture.settings.reset') }}" class="mt-3 text-end" onsubmit="return confirm('Remettre TOUS les paramètres aux valeurs d\'origine ?');">
        @csrf
        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fa-solid fa-rotate-left"></i> Valeurs d'origine</button>
    </form>

    <div class="cardx mt-4">
        <h2><i class="fa-solid fa-clock-rotate-left"></i> Historique des modifications</h2>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Date</th><th>Paramètre</th><th>Ancienne valeur</th><th>Nouvelle valeur</th><th>Par</th></tr></thead>
                <tbody>
                @forelse($logs as $l)
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::parse($l->created_at)->format('d/m/Y H:i') }}</td>
                        <td><code>{{ $l->setting_key }}</code></td>
                        <td class="text-muted" style="max-width:220px;word-break:break-all">{{ \Illuminate\Support\Str::limit($l->old_value, 80) }}</td>
                        <td style="max-width:220px;word-break:break-all">{{ \Illuminate\Support\Str::limit($l->new_value, 80) }}</td>
                        <td>{{ $l->changed_by ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Aucune modification pour le moment.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
