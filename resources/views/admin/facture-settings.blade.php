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
        :root { --navy:#0a1f44; --blue:#1e63e9; --blue-50:#eff6ff; --blue-100:#dbeafe; --muted:#64748b; --line:rgba(6,46,43,.09); }
        body { background:#f8faff; color:#0f1f3d; font-family:'Inter',sans-serif; min-height:100vh; }
        .top { background:#fff; border-bottom:1px solid var(--line); padding:13px 24px; position:sticky; top:0; z-index:50; }
        .brand { font-family:'Manrope',sans-serif; font-weight:800; color:var(--head); display:flex; align-items:center; gap:10px; }
        .brand i { width:38px; height:38px; border-radius:11px; display:grid; place-items:center; color:#fff; background:linear-gradient(135deg,var(--navy),var(--blue)); }
        .btn-nav { border:1px solid var(--line); background:#fff; color:#334155; border-radius:999px; padding:8px 15px; font-size:12.5px; font-weight:600; text-decoration:none; }
        .btn-nav:hover { background:var(--blue-50); color:var(--head); }
        .wrap { max-width:1040px; margin:32px auto 70px; padding:0 16px; }
        h1 { font-family:'Manrope',sans-serif; font-weight:800; font-size:28px; color:var(--head); }
        .cardx { background:#fff; border:1px solid var(--line); border-radius:20px; box-shadow:0 12px 30px -8px rgba(6,46,43,.08); padding:24px 26px; margin-bottom:22px; }
        .cardx h2 { font-family:'Manrope',sans-serif; font-size:16px; font-weight:800; color:var(--head); margin-bottom:16px; }
        label { font-size:12.5px; font-weight:700; color:var(--head); }
        .help { font-size:11.5px; color:var(--muted); margin-top:3px; }
        .form-control, .form-select { border-radius:12px; background:var(--blue-50); border:1.5px solid var(--line); font-size:13.5px; }
        textarea.form-control, .mono-input { font-family:ui-monospace,Menlo,Consolas,monospace; font-size:12.5px; }
        .form-control:focus, .form-select:focus { background:#fff; border-color:var(--blue); box-shadow:0 0 0 4px rgba(13,148,136,.13); }
        .mod { font-size:10.5px; font-weight:800; background:#fef3c7; color:#92400e; border-radius:999px; padding:2px 8px; margin-left:6px; }
        .btn-save { background:linear-gradient(135deg,var(--navy),var(--blue)); color:#fff; border:0; border-radius:14px; padding:12px 26px; font-weight:700; box-shadow:0 10px 22px rgba(13,148,136,.28); }
        .btn-save:hover { color:#fff; filter:brightness(1.08); }
        .alert { border-radius:14px; font-size:13.5px; }
        table { font-size:12.5px; }
        .tabs { display:flex; flex-wrap:wrap; gap:8px; margin:0 0 22px; padding:6px; background:#fff; border:1px solid var(--line); border-radius:16px; width:fit-content; box-shadow:0 8px 22px -10px rgba(6,46,43,.12); }
        .tab-btn { border:0; background:transparent; padding:10px 22px; border-radius:11px; font-weight:700; font-size:13.5px; color:#475569; display:flex; align-items:center; gap:8px; cursor:pointer; transition:all .2s; }
        .tab-btn:hover { background:var(--blue-50); color:var(--head); }
        .tab-btn.active { background:linear-gradient(135deg,var(--navy),var(--blue)); color:#fff; box-shadow:0 8px 18px rgba(13,148,136,.28); }
        .tab-btn.b2b.active { background:linear-gradient(135deg,#065f46,#10b981); box-shadow:0 8px 18px rgba(16,185,129,.28); }
        .tab-btn.bundle.active { background:linear-gradient(135deg,#b45309,#f59e0b); box-shadow:0 8px 18px rgba(245,158,11,.28); }
        .tab-pane-x[hidden] { display:none !important; }
        .cardx.b2b { border-top:4px solid #10b981; }
        .cardx.sav { border-top:4px solid var(--blue); }
        .cardx.bundle { border-top:4px solid #f59e0b; }
        .cardx.b2b h2 i, .cardx.sav h2 i, .cardx.bundle h2 i { margin-right:6px; }
        .grille th { font-size:11.5px; text-transform:uppercase; letter-spacing:.5px; color:var(--muted); font-weight:800; white-space:nowrap; }
        .grille td .form-control { min-width:92px; text-align:right; }
        .grille .cat { font-weight:800; color:var(--head); white-space:nowrap; }
        .grille .sub { font-size:11px; color:var(--muted); font-weight:600; }
        .bundle-table th { font-size:11.5px; text-transform:uppercase; letter-spacing:.4px; color:var(--muted); font-weight:800; white-space:nowrap; }
        .bundle-table td .form-control { min-width:110px; }
        .bundle-table tr[hidden] { display:none !important; }
        .nl-toolbar { display:flex; flex-wrap:wrap; align-items:center; gap:8px; margin:6px 0 10px; }
        .nl-count { font-size:11.5px; font-weight:800; background:#fef3c7; color:#92400e; border:1px solid #fcd34d; border-radius:999px; padding:4px 11px; }
        .nl-chips { display:flex; flex-wrap:wrap; gap:6px; padding:12px; border:1.5px solid var(--line); border-radius:14px; background:#f8faff; max-height:240px; overflow-y:auto; }
        .nl-chip { display:inline-flex; align-items:center; gap:6px; background:#fff; border:1px solid #cbd5e1; color:var(--head); border-radius:999px; padding:4px 10px; font-size:12.5px; font-weight:700; font-variant-numeric:tabular-nums; }
        .nl-chip.is-hit { background:#fef3c7; border-color:#f59e0b; color:#92400e; }
        .nl-chip button { border:0; background:transparent; color:#94a3b8; font-size:12px; line-height:1; padding:0; cursor:pointer; }
        .nl-chip button:hover { color:#dc2626; }
        .nl-chip[hidden] { display:none !important; }
        .nl-feedback { font-size:12px; color:#b45309; font-weight:600; min-height:18px; margin-bottom:6px; }
        .paid-pill { display:inline-flex; align-items:center; gap:8px; background:#eff6ff; border:1px solid #bfdbfe; color:#1e40af; border-radius:12px; padding:8px 13px; font-size:12.5px; margin-bottom:12px; }
        .section-note { font-size:12.5px; color:var(--muted); margin:-8px 0 14px; }
        .savebar { position:sticky; bottom:14px; z-index:40; }
    </style>
    @include('partials.theme')
    <style>
        /* Couleurs de la page alignées sur partials.theme */
        :root { --navy:#062e2b; --blue:#0f766e; --head:#062e2b; --muted:var(--ink-500); }
        .paid-pill { background:var(--teal-50); border-color:var(--line-strong); color:var(--teal-700); }

        html[data-theme="dark"] { --head:#ecfdf5; }
        html[data-theme="dark"] .cardx,
        html[data-theme="dark"] .tabs { background:var(--d-card); border-color:var(--line); }
        html[data-theme="dark"] .tab-btn:not(.active) { color:var(--ink-700); }
        html[data-theme="dark"] .form-control,
        html[data-theme="dark"] .form-select,
        html[data-theme="dark"] .nl-chips,
        html[data-theme="dark"] .nl-chip:not(.is-hit) { background-color:var(--d-surface); border-color:var(--line); color:var(--ink-900); }
        html[data-theme="dark"] .paid-pill { color:var(--teal-300); }
        html[data-theme="dark"] .bundle-table thead { --bs-table-bg:var(--d-surface); --bs-table-color:var(--ink-900); }
    </style>
</head>
<body>
@include('partials.navbar')

<div class="wrap">
    <h1>Paramétrage des prix</h1>
    <p class="text-secondary mb-4">Modifiez ici les prix et règles de chaque calcul. Aucun code à toucher : les changements s'appliquent à la <b>prochaine facture ou analyse générée</b>.</p>

    @if(session('success')) <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div> @endif
    @if($errors->any())
        <div class="alert alert-danger"><b>Corrigez les erreurs :</b>
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.facture.settings.update') }}" id="settingsForm">
        @csrf
        @php
            $flat = [];
            foreach ($groups as $g => $its) { foreach ($its as $k => $v) { $flat[$k] = $v; } }
            $isB2b = fn ($g) => str_starts_with($g, 'B2B');
            $isGrille = fn ($g) => str_starts_with($g, 'B2B RACC · Grille');
            $isPresta = fn ($g) => str_starts_with($g, 'PRESTA');
            $isBundle = fn ($g) => str_starts_with($g, 'ID BUNDLE');
            $paneOf = fn ($g) => $isPresta($g)
                ? 'presta'
                : ($isBundle($g)
                    ? 'bundle'
                    : (str_starts_with($g, 'B2B SAV') ? 'b2b-sav' : (str_starts_with($g, 'B2B') ? 'b2b-racc' : 'sav')));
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
            $colClass = function ($key, $type) {
                if (in_array($type, ['bundle_rows', 'numlist'], true) || $key === 'bundle_msg_valide') return 'col-12';
                if ($type === 'tiers') return 'col-md-8';
                if (in_array($type, ['list', 'map'], true) || in_array($key, ['bundle_msg_contestable', 'bundle_msg_no_bundle'], true)) return 'col-md-6';
                return 'col-md-4';
            };
        @endphp

        <div class="tabs" id="tabs">
            <button type="button" class="tab-btn active" data-tab="sav"><i class="fa-solid fa-screwdriver-wrench"></i> Facture SAV</button>
            <button type="button" class="tab-btn b2b" data-tab="b2b-racc"><i class="fa-solid fa-building"></i> Facture B2B RACC</button>
            <button type="button" class="tab-btn b2b" data-tab="b2b-sav"><i class="fa-solid fa-screwdriver-wrench"></i> Facture B2B SAV</button>
            <button type="button" class="tab-btn" data-tab="presta"><i class="fa-solid fa-toolbox"></i> Facture PRESTA</button>
            <button type="button" class="tab-btn bundle" data-tab="bundle"><i class="fa-solid fa-layer-group"></i> ID BUNDLE</button>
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

            <div class="cardx {{ $isBundle($group) ? 'bundle' : ($isB2b($group) ? 'b2b' : 'sav') }} tab-pane-x" data-pane="{{ $paneOf($group) }}" @if($paneOf($group) !== 'sav') hidden @endif>
                <h2>
                    @if($isBundle($group))<i class="fa-solid fa-layer-group"></i>@endif
                    {{ ($isB2b($group) || $isPresta($group) || $isBundle($group)) ? trim(preg_replace('/^(B2B (RACC|SAV)|PRESTA|ID BUNDLE) ·/u', '', $group)) : $group }}
                </h2>
                <div class="row g-3">
                    @foreach($items as $key => $it)
                        <div class="{{ $colClass($key, $it['type']) }}">
                            <label for="{{ $it['type'] === 'bundle_rows' ? 'bundleSearch_'.$key : 's_'.$key }}">{{ $it['label'] }} @if($it['modified'])<span class="mod">modifié</span>@endif</label>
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
                            @elseif($it['type'] === 'numlist')
                                <div class="nl-widget" data-nl-key="{{ $key }}" data-nl-has-err="{{ $errors->has("s.$key") ? '1' : '0' }}">
                                    <div class="nl-toolbar">
                                        <span class="nl-count" data-nl-count>0 tarifs</span>
                                        <input type="text" class="form-control form-control-sm" style="max-width:210px" placeholder="Rechercher un prix..." data-nl-filter>
                                        <div class="input-group input-group-sm" style="max-width:230px">
                                            <input type="text" inputmode="decimal" class="form-control" placeholder="Ex: 155,50" data-nl-new>
                                            <button type="button" class="btn btn-outline-primary" data-nl-add><i class="fa-solid fa-plus"></i> Ajouter</button>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill ms-auto" data-nl-toggle>
                                            <i class="fa-solid fa-pen"></i> Mode texte
                                        </button>
                                    </div>
                                    <div class="nl-feedback" data-nl-msg></div>
                                    <div class="nl-chips" data-nl-chips></div>
                                    <textarea id="s_{{ $key }}" name="s[{{ $key }}]" rows="10" class="form-control @error("s.$key") is-invalid @enderror" data-nl-text hidden>{{ $it['text'] }}</textarea>
                                </div>
                            @elseif($it['type'] === 'bool')
                                <select id="s_{{ $key }}" name="s[{{ $key }}]" class="form-select @error("s.$key") is-invalid @enderror">
                                    @if($key === 'bundle_exclude_self')
                                        <option value="1" @selected($it['text'] === '1')>Oui — une AUTRE intervention du bundle</option>
                                        <option value="0" @selected($it['text'] === '0')>Non — l'intervention elle-même peut valider</option>
                                    @elseif($key === 'bundle_manual_override')
                                        <option value="0" @selected($it['text'] === '0')>Non — Excel prioritaire (comble les Introuvables)</option>
                                        <option value="1" @selected($it['text'] === '1')>Oui — les saisies remplacent Excel</option>
                                    @else
                                        <option value="1" @selected($it['text'] === '1')>Oui</option>
                                        <option value="0" @selected($it['text'] === '0')>Non</option>
                                    @endif
                                </select>
                            @elseif($it['type'] === 'bundle_rows')
                                @if(($manualPaidCount ?? 0) > 0)
                                    <div class="paid-pill mt-1">
                                        <i class="fa-solid fa-database"></i>
                                        <span><b>{{ $manualPaidCount }}</b> saisie(s) rapide(s) active(s) dans <code>storage/app/garantie_manual/paid.json</code> (enregistrées depuis la page Garanties). Les lignes ci-dessous s'ajoutent par-dessus.</span>
                                    </div>
                                @endif
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-1 mb-2">
                                    <input type="text" id="bundleSearch_{{ $key }}" class="form-control form-control-sm" style="max-width:280px" placeholder="Rechercher ID BUNDLE / Id RDV..." data-bundle-search="{{ $key }}">
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" data-add-bundle="{{ $key }}">
                                        <i class="fa-solid fa-plus"></i> Ajouter une ligne
                                    </button>
                                </div>
                                <div class="table-responsive border rounded-3 @error("s.$key") border-danger is-invalid @enderror" style="max-height:420px; overflow:auto;">
                                    <table class="table table-sm align-middle mb-0 bundle-table" id="bundleTable_{{ $key }}" data-bundle-table="{{ $key }}">
                                        <thead class="table-light" style="position:sticky; top:0; z-index:2;">
                                            <tr>
                                                <th>ID BUNDLE</th>
                                                <th>Id RDV (EPS)</th>
                                                <th style="width:130px;">MT (€)</th>
                                                <th style="width:140px;">Période</th>
                                                <th style="width:44px;"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($it['rows'] as $n => $row)
                                            <tr data-bundle-row data-idx="{{ $n }}">
                                                <td><input type="text" class="form-control form-control-sm" name="b[{{ $key }}][{{ $n }}][bundle]" value="{{ $row['bundle'] }}" placeholder="ex: 08p..."></td>
                                                <td><input type="text" class="form-control form-control-sm" name="b[{{ $key }}][{{ $n }}][eps]" value="{{ $row['eps'] }}" placeholder="ex: EPS-123456"></td>
                                                <td><input type="text" inputmode="decimal" class="form-control form-control-sm text-end" name="b[{{ $key }}][{{ $n }}][mt]" value="{{ $row['mt'] }}" placeholder="ex: 92,93"></td>
                                                <td><input type="text" class="form-control form-control-sm" name="b[{{ $key }}][{{ $n }}][periode]" value="{{ $row['periode'] }}" placeholder="ex: 2026-M12"></td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-outline-danger border-0 px-2" data-del-bundle title="Supprimer la ligne">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @elseif(in_array($it['type'], ['list', 'map'], true))
                                <textarea id="s_{{ $key }}" name="s[{{ $key }}]" rows="{{ max(4, substr_count($it['text'], "\n") + 2) }}" class="form-control @error("s.$key") is-invalid @enderror">{{ $it['text'] }}</textarea>
                            @else
                                <input id="s_{{ $key }}" type="text" name="s[{{ $key }}]" value="{{ $it['text'] }}" class="form-control {{ $it['type'] === 'regex' ? 'mono-input' : '' }} @error("s.$key") is-invalid @enderror">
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
        // si une erreur concerne un onglet précis, ouvrir cet onglet
        ['b2b-racc', 'b2b-sav', 'presta', 'bundle', 'sav'].forEach(function (p) {
            if (document.querySelector('.tab-pane-x[data-pane="' + p + '"] .is-invalid')) saved = p;
        });
        if (saved === 'b2b') saved = 'b2b-racc';
        show(saved);

        // Gestionnaire chips pour numlist (85 montants déplacement ID BUNDLE)
        document.querySelectorAll('.nl-widget').forEach(function (w) {
            var ta = w.querySelector('[data-nl-text]');
            var chipsEl = w.querySelector('[data-nl-chips]');
            var countEl = w.querySelector('[data-nl-count]');
            var filterEl = w.querySelector('[data-nl-filter]');
            var newEl = w.querySelector('[data-nl-new]');
            var addBtn = w.querySelector('[data-nl-add]');
            var toggleBtn = w.querySelector('[data-nl-toggle]');
            var msgEl = w.querySelector('[data-nl-msg]');
            var textMode = w.dataset.nlHasErr === '1';

            function parseNum(s) {
                var norm = String(s || '').replace(/\u00A0/g, '').replace(/\s+/g, '').replace(',', '.');
                if (!norm || isNaN(norm)) return null;
                var n = Number(norm);
                return Number.isFinite(n) && n >= 0 ? Math.round(n * 10000) / 10000 : null;
            }

            function fmtNum(n) {
                return Number.isInteger(n) ? String(n) : String(parseFloat(n.toFixed(4)));
            }

            function readNums() {
                var seen = {};
                var out = [];
                ta.value.split(/\r\n|\r|\n/).forEach(function (line) {
                    var n = parseNum(line);
                    if (n === null) return;
                    var k = fmtNum(n);
                    if (!seen[k]) {
                        seen[k] = true;
                        out.push(n);
                    }
                });
                out.sort(function (a, b) { return a - b; });
                return out;
            }

            function writeNums(arr) {
                arr.sort(function (a, b) { return a - b; });
                ta.value = arr.map(fmtNum).join('\n');
            }

            function render(highlightVal) {
                var arr = readNums();
                var q = (filterEl.value || '').trim().replace(',', '.');
                countEl.textContent = arr.length + ' tarif' + (arr.length > 1 ? 's' : '');
                chipsEl.innerHTML = '';

                if (!arr.length) {
                    var empty = document.createElement('span');
                    empty.className = 'text-muted small';
                    empty.textContent = 'Aucun montant défini.';
                    chipsEl.appendChild(empty);
                    return;
                }

                arr.forEach(function (n) {
                    var label = fmtNum(n);
                    var chip = document.createElement('span');
                    chip.className = 'nl-chip';
                    if (highlightVal !== undefined && label === highlightVal) {
                        chip.classList.add('is-hit');
                    }
                    if (q && label.indexOf(q) === -1) {
                        chip.hidden = true;
                    }
                    var txt = document.createElement('span');
                    txt.textContent = label + ' €';
                    var del = document.createElement('button');
                    del.type = 'button';
                    del.title = 'Retirer ' + label + ' €';
                    del.textContent = '×';
                    del.addEventListener('click', function () {
                        var next = readNums().filter(function (x) { return fmtNum(x) !== label; });
                        writeNums(next);
                        msgEl.textContent = 'Tarif ' + label + ' € retiré (cliquez Enregistrer pour valider).';
                        render();
                    });
                    chip.appendChild(txt);
                    chip.appendChild(del);
                    chipsEl.appendChild(chip);
                });
            }

            function applyMode() {
                ta.hidden = !textMode;
                chipsEl.hidden = textMode;
                toggleBtn.innerHTML = textMode
                    ? '<i class="fa-solid fa-tags"></i> Mode badges'
                    : '<i class="fa-solid fa-pen"></i> Mode texte';
                if (!textMode) render();
            }

            function addPrice() {
                var n = parseNum(newEl.value);
                if (n === null) {
                    msgEl.textContent = 'Saisissez un montant numérique positif (ex: 155,50).';
                    newEl.focus();
                    return;
                }
                var label = fmtNum(n);
                var arr = readNums();
                if (arr.some(function (x) { return fmtNum(x) === label; })) {
                    msgEl.textContent = 'Le montant ' + label + ' € est déjà dans la liste.';
                    filterEl.value = '';
                    textMode = false;
                    applyMode();
                    render(label);
                    return;
                }
                arr.push(n);
                writeNums(arr);
                newEl.value = '';
                filterEl.value = '';
                msgEl.textContent = 'Montant ' + label + ' € ajouté (cliquez Enregistrer pour valider).';
                textMode = false;
                applyMode();
                render(label);
            }

            addBtn.addEventListener('click', addPrice);
            newEl.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    addPrice();
                }
            });
            filterEl.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') e.preventDefault();
            });
            filterEl.addEventListener('input', function () {
                if (textMode) return;
                render();
            });
            toggleBtn.addEventListener('click', function () {
                textMode = !textMode;
                msgEl.textContent = '';
                applyMode();
            });
            ta.addEventListener('input', function () {
                var c = readNums().length;
                countEl.textContent = c + ' tarif' + (c > 1 ? 's' : '');
            });

            applyMode();
        });

        // Tableau ID BUNDLE : ajouter / supprimer / rechercher
        function addBundleRow(key) {
            var table = document.getElementById('bundleTable_' + key);
            if (!table) return;
            var tbody = table.querySelector('tbody');
            var maxIdx = -1;
            tbody.querySelectorAll('tr[data-idx]').forEach(function (tr) {
                var n = parseInt(tr.dataset.idx, 10);
                if (!isNaN(n) && n > maxIdx) maxIdx = n;
            });
            var idx = maxIdx + 1;
            var tr = document.createElement('tr');
            tr.setAttribute('data-bundle-row', '');
            tr.dataset.idx = String(idx);

            var cols = [
                { name: 'bundle', placeholder: 'ex: 08p...', cls: 'form-control form-control-sm', decimal: false },
                { name: 'eps', placeholder: 'ex: EPS-123456', cls: 'form-control form-control-sm', decimal: false },
                { name: 'mt', placeholder: 'ex: 92,93', cls: 'form-control form-control-sm text-end', decimal: true },
                { name: 'periode', placeholder: 'ex: 2026-M12', cls: 'form-control form-control-sm', decimal: false }
            ];
            cols.forEach(function (c) {
                var td = document.createElement('td');
                var inp = document.createElement('input');
                inp.type = 'text';
                if (c.decimal) inp.setAttribute('inputmode', 'decimal');
                inp.className = c.cls;
                inp.name = 'b[' + key + '][' + idx + '][' + c.name + ']';
                inp.placeholder = c.placeholder;
                td.appendChild(inp);
                tr.appendChild(td);
            });

            var tdAct = document.createElement('td');
            tdAct.className = 'text-center';
            var del = document.createElement('button');
            del.type = 'button';
            del.className = 'btn btn-sm btn-outline-danger border-0 px-2';
            del.setAttribute('data-del-bundle', '');
            del.title = 'Supprimer la ligne';
            var icon = document.createElement('i');
            icon.className = 'fa-solid fa-trash-can';
            del.appendChild(icon);
            tdAct.appendChild(del);
            tr.appendChild(tdAct);

            tbody.appendChild(tr);
            var first = tr.querySelector('input');
            if (first) first.focus();
        }

        document.addEventListener('click', function (e) {
            var addBtn = e.target.closest('[data-add-bundle]');
            if (addBtn) {
                addBundleRow(addBtn.getAttribute('data-add-bundle'));
                return;
            }
            var delBtn = e.target.closest('[data-del-bundle]');
            if (delBtn) {
                var tr = delBtn.closest('tr[data-bundle-row]');
                if (tr) tr.remove();
            }
        });

        document.querySelectorAll('[data-bundle-search]').forEach(function (inp) {
            inp.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') e.preventDefault();
            });
            inp.addEventListener('input', function () {
                var key = inp.getAttribute('data-bundle-search');
                var q = inp.value.trim().toLowerCase();
                var table = document.getElementById('bundleTable_' + key);
                if (!table) return;
                table.querySelectorAll('tbody tr[data-bundle-row]').forEach(function (tr) {
                    var vals = Array.prototype.map.call(tr.querySelectorAll('input'), function (el) {
                        return el.value.trim().toLowerCase();
                    });
                    var isEmpty = vals.every(function (v) { return v === ''; });
                    tr.hidden = !!q && !isEmpty && vals.join(' ').indexOf(q) === -1;
                });
            });
        });

        var form = document.getElementById('settingsForm');
        if (form) {
            form.addEventListener('submit', function () {
                // Désactive les lignes ID BUNDLE totalement vides (limite max_input_vars)
                form.querySelectorAll('tr[data-bundle-row]').forEach(function (tr) {
                    var inputs = tr.querySelectorAll('input');
                    var allEmpty = Array.prototype.every.call(inputs, function (el) { return !el.value.trim(); });
                    if (allEmpty) {
                        inputs.forEach(function (el) { el.disabled = true; });
                    }
                });
            });
        }
    })();
</script>
</body>
</html>