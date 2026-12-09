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
        .tabs { display:flex; gap:8px; margin:0 0 22px; padding:6px; background:#fff; border:1px solid var(--line); border-radius:16px; width:fit-content; box-shadow:0 8px 22px -10px rgba(10,31,68,.12); }
        .tab-btn { border:0; background:transparent; padding:10px 22px; border-radius:11px; font-weight:700; font-size:13.5px; color:#475569; display:flex; align-items:center; gap:8px; cursor:pointer; transition:all .2s; }
        .tab-btn:hover { background:var(--blue-50); color:var(--navy); }
        .tab-btn.active { background:linear-gradient(135deg,var(--navy),var(--blue)); color:#fff; box-shadow:0 8px 18px rgba(30,99,233,.28); }
        .tab-btn.b2b.active { background:linear-gradient(135deg,#065f46,#10b981); box-shadow:0 8px 18px rgba(16,185,129,.28); }
        .tab-pane-x[hidden] { display:none !important; }
        .cardx.b2b { border-top:4px solid #10b981; }
        .cardx.sav { border-top:4px solid var(--blue); }
        .cardx.b2b h2 i, .cardx.sav h2 i { margin-right:6px; }
        .grille th { font-size:11.5px; text-transform:uppercase; letter-spacing:.5px; color:var(--muted); font-weight:800; white-space:nowrap; }
        .grille td .form-control { min-width:92px; text-align:right; }
        .grille .cat { font-weight:800; color:var(--navy); white-space:nowrap; }
        .grille .sub { font-size:11px; color:var(--muted); font-weight:600; }
        .section-note { font-size:12.5px; color:var(--muted); margin:-8px 0 14px; }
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
    <h1>Paramétrage des prix</h1>
    <p class="text-secondary mb-4">Modifiez ici les prix de chaque étape du calcul. Aucun code à toucher : les changements s'appliquent à la <b>prochaine facture générée</b>.</p>

    @if(session('success')) <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div> @endif
    @if($errors->any())
        <div class="alert alert-danger"><b>Corrigez les erreurs :</b>
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.facture.settings.update') }}">
        @csrf
        @php
            $flat = [];
            foreach ($groups as $g => $its) { foreach ($its as $k => $v) { $flat[$k] = $v; } }
            $isB2b = fn ($g) => str_starts_with($g, 'B2B');
            $isGrille = fn ($g) => str_starts_with($g, 'B2B RACC · Grille');
            $isPresta = fn ($g) => str_starts_with($g, 'PRESTA');
            $paneOf = fn ($g) => $isPresta($g) ? 'presta' : (str_starts_with($g, 'B2B SAV') ? 'b2b-sav' : (str_starts_with($g, 'B2B') ? 'b2b-racc' : 'sav'));
            $hasB2bSav = collect($groups)->keys()->contains(fn ($g) => str_starts_with($g, 'B2B SAV'));
            $cell = function ($key) use ($flat, $errors) {
                $it = $flat[$key] ?? null;
                if (!$it) return '';
                $bad = $errors->has("s.$key") ? ' is-invalid' : '';
                return '<input type="text" inputmode="decimal" name="s['.$key.']" value="'.e($it['text']).'" class="form-control form-control-sm'.$bad.'">'
                     . ($it['modified'] ? '<span class="mod">modifié</span>' : '');
            };
            $grilleRows = [
                ['IMMEUBLE', 'même prix quelle que soit la longueur', 'b2b_imm_inst', 'b2b_imm_mat', null, null],
                ['AÉRIEN', '', 'b2b_aer_inst_p', 'b2b_aer_mat_p', 'b2b_aer_inst_g', 'b2b_aer_mat_g'],
                ['FAÇADE', '', 'b2b_fac_inst_p', 'b2b_fac_mat_p', 'b2b_fac_inst_g', 'b2b_fac_mat_g'],
                ['SOUTERRAIN', '', 'b2b_sou_inst_p', 'b2b_sou_mat_p', 'b2b_sou_inst_g', 'b2b_sou_mat_g'],
            ];
            $nbSav = collect($groups)->keys()->reject(fn ($g) => $isB2b($g) || $isPresta($g))->count();
        @endphp

        <div class="tabs" id="tabs">
            <button type="button" class="tab-btn active" data-tab="sav"><i class="fa-solid fa-screwdriver-wrench"></i> Facture SAV</button>
            <button type="button" class="tab-btn b2b" data-tab="b2b-racc"><i class="fa-solid fa-building"></i> Facture B2B RACC</button>
            <button type="button" class="tab-btn b2b" data-tab="b2b-sav"><i class="fa-solid fa-screwdriver-wrench"></i> Facture B2B SAV</button>
            <button type="button" class="tab-btn" data-tab="presta"><i class="fa-solid fa-toolbox"></i> Facture PRESTA</button>
        </div>

        @foreach($groups as $group => $items)
            @if($isGrille($group))
                @if($group === 'B2B RACC · Grille IMMEUBLE')
                    <div class="cardx b2b tab-pane-x" data-pane="b2b-racc" hidden>
                        <h2><i class="fa-solid fa-table-cells"></i> Grille des prix par catégorie</h2>
                        <p class="section-note">Le « seuil » (longueur de tirage) est dans la carte « Prix fixes ». Au-dessus du seuil, la colonne « &gt; seuil » s'applique.</p>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0 grille">
                                <thead>
                                    <tr>
                                        <th>Catégorie</th>
                                        <th>Installation (€)<div class="sub">≤ seuil</div></th>
                                        <th>Matériel (€)<div class="sub">≤ seuil</div></th>
                                        <th>Installation (€)<div class="sub">&gt; seuil</div></th>
                                        <th>Matériel (€)<div class="sub">&gt; seuil</div></th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($grilleRows as [$cat, $note, $ip, $mp, $ig, $mg])
                                    <tr>
                                        <td class="cat">{{ $cat }}@if($note)<div class="sub">{{ $note }}</div>@endif</td>
                                        <td>{!! $cell($ip) !!}</td>
                                        <td>{!! $cell($mp) !!}</td>
                                        @if($ig)
                                            <td>{!! $cell($ig) !!}</td>
                                            <td>{!! $cell($mg) !!}</td>
                                        @else
                                            <td colspan="2" class="text-muted small">idem</td>
                                        @endif
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
                @continue
            @endif

            <div class="cardx {{ $isB2b($group) ? 'b2b' : 'sav' }} tab-pane-x" data-pane="{{ $paneOf($group) }}" @if($paneOf($group) !== 'sav') hidden @endif>
                <h2>{{ ($isB2b($group) || $isPresta($group)) ? trim(preg_replace('/^(B2B (RACC|SAV)|PRESTA) ·/u', '', $group)) : $group }}</h2>
                <div class="row g-3">
                    @foreach($items as $key => $it)
                        @php $multi = in_array($it['type'], ['list','map','tiers']); @endphp
                        <div class="{{ $it['type'] === 'tiers' ? 'col-md-8' : ($multi ? 'col-md-6' : 'col-md-4') }}">
                            <label for="s_{{ $key }}">{{ $it['label'] }} @if($it['modified'])<span class="mod">modifié</span>@endif</label>
                            @if($it['type'] === 'tiers')
                                <table class="table table-sm align-middle mb-1" style="max-width:520px">
                                    <thead><tr><th>{{ $key === 'presta_tranches' ? 'Nombre de' : 'SAV MC de' }}</th><th>à</th><th>INSTALLATION (€)</th></tr></thead>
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

        @unless($hasB2bSav)
            <div class="cardx b2b tab-pane-x" data-pane="b2b-sav" hidden>
                <h2><i class="fa-solid fa-screwdriver-wrench"></i> Facture B2B SAV</h2>
                <p class="mb-0 text-muted">Aucun paramètre pour le moment. Les prix et règles de la facture B2B SAV s'afficheront ici dès qu'ils seront configurés.</p>
            </div>
        @endunless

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
<script>
    (function () {
        var btns = document.querySelectorAll('#tabs .tab-btn');
        function show(tab) {
            btns.forEach(function (b) { b.classList.toggle('active', b.dataset.tab === tab); });
            document.querySelectorAll('.tab-pane-x').forEach(function (p) { p.hidden = p.dataset.pane !== tab; });
            try { sessionStorage.setItem('paramTab', tab); } catch (e) {}
        }
        btns.forEach(function (b) { b.addEventListener('click', function () { show(b.dataset.tab); }); });
        var saved = 'sav';
        try { saved = sessionStorage.getItem('paramTab') || 'sav'; } catch (e) {}
        // si une erreur concerne le B2B, ouvrir cet onglet
        ['b2b-racc', 'b2b-sav', 'presta', 'sav'].forEach(function (p) {
            if (document.querySelector('.tab-pane-x[data-pane="' + p + '"] .is-invalid')) saved = p;
        });
        if (saved === 'b2b') saved = 'b2b-racc';
        show(saved);
    })();
</script>
</body>
</html>