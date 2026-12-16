<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garanties &amp; reprises - {{ config('app.name') }}</title>
    <style>
        :root { --navy:#1f2f5c; --blue:#1a47d6; --line:#dbe3f3; --ink:#0f172a; --mut:#64748b; }
        * { box-sizing:border-box; }
        body { margin:0; overflow-x:hidden; font-family:'Segoe UI',system-ui,sans-serif; background:#eef2fb; color:var(--ink); }
        .wrap { max-width:980px; margin:0 auto; padding:28px 18px 60px; }
        h1 { margin:0 0 4px; font-size:24px; color:var(--navy); }
        .sub { color:var(--mut); font-size:14px; margin-bottom:22px; }
        .grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        @media (max-width:760px){ .grid{grid-template-columns:1fr;} }
        .card { background:#fff; border:1.5px solid var(--line); border-radius:16px; padding:18px; box-shadow:0 14px 30px -20px rgba(10,31,82,.35); }
        .card h2 { margin:0 0 4px; font-size:16px; color:var(--navy); }
        .card p { margin:0 0 12px; font-size:12.5px; color:var(--mut); }
        .drop { border:2px dashed #9db3ea; border-radius:12px; padding:22px 12px; text-align:center; background:#f6f9ff; cursor:pointer; transition:.15s; }
        .drop:hover, .drop.over { background:#e8f0ff; border-color:var(--blue); }
        .drop b { display:block; color:var(--blue); }
        .drop small { color:var(--mut); }
        .drop .fn { margin-top:8px; font-weight:700; color:#047857; word-break:break-all; }
        input[type=file] { display:none; }
        .up { display:flex; gap:14px; align-items:stretch; flex-wrap:wrap; margin-top:6px; }
        .up input[type=file] { display:block; flex:1; min-width:260px; border:1.5px solid var(--line); border-radius:12px; padding:12px; background:#f6f9ff; font-size:14px; }
        .hint { margin-top:10px; font-size:12.5px; color:var(--mut); }
        .up .btn { margin:0; width:auto; min-width:260px; padding:0 22px; }
        .btn { margin-top:18px; width:100%; height:48px; border:0; border-radius:12px; background:var(--navy); color:#fff; font-size:15px; font-weight:700; cursor:pointer; }
        .btn:disabled { opacity:.5; cursor:not-allowed; }
        .err { background:#fff1f2; border:1.5px solid #fecdd3; color:#be123c; border-radius:12px; padding:12px 14px; margin-bottom:16px; font-size:13.5px; }
        table { width:100%; border-collapse:collapse; font-size:12.5px; margin-top:6px; }
        th { background:var(--navy); color:#fff; text-align:left; padding:7px 9px; }
        td { padding:7px 9px; border-bottom:1px solid var(--line); vertical-align:top; }
        .tag { display:inline-block; padding:1px 7px; border-radius:999px; background:#e8f0ff; color:var(--blue); font-weight:700; font-size:11.5px; }
        .rules { margin-top:18px; }
        .res { margin-top:26px; width:97vw; position:relative; left:50%; transform:translateX(-50%); }
        .res-head { display:flex; justify-content:space-between; align-items:flex-end; gap:12px; flex-wrap:wrap; margin-bottom:12px; }
        .res-head h2 { margin:0; font-size:20px; color:var(--navy); }
        .res-head p { margin:4px 0 0; font-size:13px; color:var(--mut); }
        .dl { display:inline-flex; align-items:center; gap:8px; background:#15803d; color:#fff; text-decoration:none; font-weight:700; padding:12px 20px; border-radius:12px; font-size:15px; box-shadow:0 10px 22px -12px rgba(21,128,61,.7); }
        .tabs { display:flex; gap:8px; flex-wrap:wrap; background:#f1f5fd; border:1.5px solid var(--line); border-radius:16px; padding:10px; }
        .tab { border:0; cursor:pointer; background:#7cc242; color:#1b3a0a; font-weight:700; font-size:12.5px; padding:9px 12px; border-radius:10px; display:flex; align-items:center; gap:8px; }
        .tab .n { background:rgba(15,23,42,.16); border-radius:999px; padding:1px 8px; font-size:11px; }
        .tab.on { background:#d9f2c2; box-shadow:inset 0 -3px 0 #15803d; }
        .chips { display:flex; gap:8px; flex-wrap:wrap; margin:14px 0 10px; align-items:center; }
        .chip { border:1.5px solid; border-radius:999px; padding:5px 12px; font-size:12.5px; font-weight:700; cursor:pointer; background:#fff; }
        .chip.t { color:#1a47d6; border-color:#bcd0fb; background:#eef3ff; }
        .chip.v { color:#047857; border-color:#a7e3c8; background:#ecfdf5; }
        .chip.c { color:#be123c; border-color:#fecdd3; background:#fff1f2; }
        .chip.on { outline:2.5px solid rgba(26,71,214,.35); }
        .find { margin-left:auto; height:34px; border:1.5px solid var(--line); border-radius:10px; padding:0 12px; min-width:220px; font-size:13px; }
        .tw { background:#fff; border:1.5px solid var(--line); border-radius:14px; overflow:auto; max-height:calc(100vh - 210px); min-height:520px; }
        .tw table { margin:0; min-width:100%; }
        .tw th { position:sticky; top:0; z-index:2; white-space:nowrap; font-size:13px; padding:11px 12px; }
        .tw th.g { background:#2e7d32; } .tw th.o { background:#c55a11; }
        .tw td { white-space:nowrap; max-width:320px; overflow:hidden; text-overflow:ellipsis; font-size:13.5px; padding:10px 12px; }
        .tw td:last-child { max-width:760px; }
        .tw tr.ko td { background:#fff1ec; }
        .tw td.ok { color:#047857; font-weight:700; background:#ecfdf5; }
        .tw td.bad { color:#be123c; font-weight:700; }
        .note { font-size:12px; color:var(--mut); margin-top:8px; }

    </style>
</head>
<body>
<div class="wrap">
    <h1>Gestion des Garanties</h1>
    <div class="sub"><a href="{{ route('home') }}" style="color:var(--blue);text-decoration:none;font-weight:600;">← Accueil</a></div>

    @if ($errors->any())
        <div class="err">@foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>
    @endif

    <form method="POST" action="{{ route('garanties.process') }}" enctype="multipart/form-data" id="gForm">
        @csrf
        <div class="card">
            <h2>Traitement automatique par catégorie (7 feuilles Excel)</h2>
            <p>Importez <b>un seul classeur Excel</b> contenant les deux feuilles : <b>1</b> (catégories : FYT + Id RDV sous chaque titre) et <b>2</b> (export des interventions). Les noms <code>donne 1</code> et <code>donner 2</code> sont également reconnus.</p>
            <div class="up">
                <input type="file" name="classeur" id="cls" accept=".xlsx,.xlsm,.xls">
                <button class="btn" id="go" type="submit" disabled>Analyser les 7 catégories</button>
            </div>
            <div class="hint" id="fn">Un seul fichier .xlsx : feuille 1 = listes FYT / Id RDV des catégories ; feuille 2 = export complet des interventions.</div>
        </div>
    </form>


    @isset($result)
    <div class="res" id="resBox">
        <div class="res-head">
            <div>
                <h2>Résultats détaillés par onglet</h2>
                <p>Cliquez sur chaque onglet pour consulter l'aperçu (200 lignes maximum par catégorie). Le fichier Excel téléchargé contient toutes les lignes.</p>
            </div>
            <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                <a class="dl" href="{{ route('garanties.download', ['token' => $result['token']]) }}">⬇ Télécharger le fichier Excel ({{ count($result['tabs']) }} onglets)</a>
                <a class="dl" style="background:#1d4ed8;" href="{{ route('eps.enrich', ['garantie' => $result['token']]) }}">➜ Compléter la contestation</a>
            </div>
        </div>
        <p style="margin:0 0 10px; font-size:12.5px; color:#5a6b8f;">
            Fichiers prêts pour « Complétion Contestation » :
            <a href="{{ route('garanties.download.part', ['token' => $result['token'], 'kind' => 'gsav']) }}">GSAV / GRACC ({{ $result['n_gsav'] }} EP : nb + etat)</a> ·
            <a href="{{ route('garanties.download.part', ['token' => $result['token'], 'kind' => 'analyse']) }}">Analyse ({{ $result['n_analyse'] }} EP)</a>
        </p>
        <div class="tabs" id="tabs"></div>
        <div class="chips" id="chips"></div>
        <div class="tw"><table id="tbl"></table></div>
        <div class="note" id="note"></div>
    </div>
    <script>
    (function () {
        var DATA = @json($result['tabs']);
        var cur = 0, filt = 'all', q = '';
        var tabsEl = document.getElementById('tabs'), chipsEl = document.getElementById('chips'), tbl = document.getElementById('tbl'), note = document.getElementById('note');
        function esc(t) { return String(t == null ? '' : t).replace(/[&<>"]/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]; }); }
        function drawTabs() {
            tabsEl.innerHTML = DATA.map(function (t, i) {
                return '<button type="button" class="tab ' + (i === cur ? 'on' : '') + '" data-i="' + i + '">' + esc(t.title) + ' <span class="n">' + t.total + '</span></button>';
            }).join('');
        }
        function draw() {
            var t = DATA[cur];
            chipsEl.innerHTML =
                '<span class="chip t ' + (filt === 'all' ? 'on' : '') + '" data-f="all">Total : ' + t.total + '</span>' +
                '<span class="chip v ' + (filt === 'v' ? 'on' : '') + '" data-f="v">✔ Validés : ' + t.valide + '</span>' +
                '<span class="chip c ' + (filt === 'c' ? 'on' : '') + '" data-f="c">▲ Contestables : ' + t.contestable + '</span>' +
                (t.autre > 0 ? '<span class="chip ' + (filt === 'o' ? 'on' : '') + '" data-f="o" style="color:#9c5700;border-color:#f3d98a;background:#fffbe6;">Sans intervention liée / à vérifier : ' + t.autre + '</span>' : '') +
                '<input class="find" id="find" placeholder="Filtrer (FYT, Id RDV, ticket…)" value="' + esc(q) + '">';
            var HEAD = t.header, last = HEAD.length - 1, nb = t.nBase, nl = t.nLink;
            var idx = [];
            t.rows.forEach(function (r, j) {
                var k = t.kinds[j];
                if (filt !== 'all' && filt !== k) return;
                if (q && r.join(' ').toLowerCase().indexOf(q) === -1) return;
                idx.push(j);
            });
            var rows = idx.map(function (j) { return t.rows[j]; });
            var h = '<thead><tr>' + HEAD.map(function (x, i) { return '<th class="' + (i >= nb + nl ? 'o' : i >= nb ? 'g' : '') + '">' + esc(x) + '</th>'; }).join('') + '</tr></thead><tbody>';
            idx.forEach(function (j) {
                var r = t.rows[j], k = t.kinds[j];
                h += '<tr class="' + (k === 'c' ? 'ko' : '') + '">' + r.map(function (c, i) {
                    return '<td title="' + esc(c) + '"' + (i === last ? ' class="' + (k === 'v' ? 'ok' : k === 'c' ? 'bad' : '') + '"' : '') + '>' + esc(c) + '</td>';
                }).join('') + '</tr>';
            });
            tbl.innerHTML = h + '</tbody>';
            note.textContent = rows.length + ' ligne(s) affichée(s)' + (t.total > t.rows.length ? ' sur ' + t.rows.length + ' d\'aperçu (' + t.total + ' au total dans le fichier Excel).' : '.');
            var f = document.getElementById('find');
            f.addEventListener('input', function () { q = f.value.trim().toLowerCase(); var pos = f.selectionStart; draw(); var n = document.getElementById('find'); n.focus(); n.setSelectionRange(pos, pos); });
        }
        tabsEl.addEventListener('click', function (e) { var b = e.target.closest('.tab'); if (!b) return; cur = +b.getAttribute('data-i'); filt = 'all'; q = ''; drawTabs(); draw(); });
        chipsEl.addEventListener('click', function (e) { var c = e.target.closest('.chip'); if (!c || !c.getAttribute('data-f')) return; filt = c.getAttribute('data-f'); draw(); });
        drawTabs(); draw();
        document.getElementById('resBox').scrollIntoView({ behavior: 'smooth' });
    })();
    </script>
    @endisset

    <div class="card rules">
        <h2>Conditions appliquées à l'intervention liée</h2>
        <table>
            <tr><th>Catégorie</th><th>Sens</th><th>Statut</th><th>Typologie</th><th>Ticket</th><th>Code clôture</th></tr>
            <tr><td>Garantie RACC</td><td><span class="tag">-1</span></td><td>OK</td><td>Racc</td><td>—</td><td>—</td></tr>
            <tr><td>Garantie SAV</td><td><span class="tag">-1</span></td><td>OK / NOK</td><td>PRESTA / SAV</td><td>différent</td><td>—</td></tr>
            <tr><td>Suivi par reprise Racc</td><td><span class="tag">+1</span></td><td>OK / NOK</td><td>PRESTA / SAV</td><td>même</td><td>RET1b</td></tr>
            <tr><td>NOK COMPLEXE</td><td><span class="tag">-1</span></td><td>OK / NOK</td><td>PRESTA / SAV</td><td>même</td><td>SNR3H, INR2F, INR4b</td></tr>
            <tr><td>NOK POST RET</td><td><span class="tag">+1</span></td><td>OK / NOK</td><td>PRESTA / SAV</td><td>même</td><td>—</td></tr>
            <tr><td>Problème d'accès PM-PBO</td><td><span class="tag">+1</span></td><td>OK</td><td>PRESTA / SAV</td><td>même</td><td>RET*</td></tr>
            <tr><td>Répétition d'accès</td><td><span class="tag">-1</span></td><td>—</td><td>PRESTA / SAV</td><td>même</td><td>INR*</td></tr>
        </table>
        <p style="margin-top:10px;">-1 = intervention précédente la plus proche du même FYT · +1 = suivante la plus proche.</p>
    </div>
</div>
<script>
(function () {
    var inp = document.getElementById('cls'), go = document.getElementById('go'), hint = document.getElementById('fn');
    if (!inp) return;
    inp.addEventListener('change', function () {
        go.disabled = !inp.files.length;
        if (inp.files.length) hint.textContent = 'Fichier choisi : ' + inp.files[0].name;
    });
    document.getElementById('gForm').addEventListener('submit', function () {
        go.disabled = true; go.textContent = 'Traitement en cours…';
        setTimeout(function () { go.disabled = false; go.textContent = 'Analyser les 7 catégories'; }, 60000);
    });
})();
</script>
</body>
</html>