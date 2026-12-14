<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garanties &amp; reprises - {{ config('app.name') }}</title>
    <style>
        :root {
            --navy: #1f2f5c;
            --blue: #1a47d6;
            --blue-light: #eef3ff;
            --line: #dbe3f3;
            --ink: #0f172a;
            --mut: #64748b;
            --success: #15803d;
            --success-light: #ecfdf5;
            --danger: #be123c;
            --danger-light: #fff1f2;
            --bg: #f4f8fe;
            --radius: 16px;
            --shadow: 0 14px 30px -20px rgba(10,31,82,.35);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            overflow-x: hidden;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--ink);
            background-image: radial-gradient(circle at 10% 20%, rgba(26,71,214,.04) 0%, transparent 40%),
                              radial-gradient(circle at 90% 80%, rgba(26,71,214,.04) 0%, transparent 40%);
        }

        .wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 36px 24px 70px;
        }

        h1 {
            margin: 0 0 6px;
            font-size: 28px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -.02em;
        }

        .sub {
            color: var(--mut);
            font-size: 14px;
            margin-bottom: 28px;
        }

        .sub a {
            color: var(--blue);
            text-decoration: none;
            font-weight: 600;
            transition: opacity .15s;
        }
        .sub a:hover { opacity: .75; }

        /* Cartes */
        .card {
            background: #fff;
            border: 1.5px solid var(--line);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow);
            margin-bottom: 20px;
        }

        .card h2 {
            margin: 0 0 6px;
            font-size: 17px;
            font-weight: 700;
            color: var(--navy);
        }

        .card p {
            margin: 0 0 16px;
            font-size: 13px;
            color: var(--mut);
            line-height: 1.55;
        }

        /* Zone d'upload */
        .up {
            display: flex;
            gap: 14px;
            align-items: stretch;
            flex-wrap: wrap;
            margin-top: 6px;
        }

        .up input[type=file] {
            display: block;
            flex: 1;
            min-width: 260px;
            border: 1.5px solid var(--line);
            border-radius: 12px;
            padding: 10px 14px;
            background: var(--blue-light);
            font-size: 14px;
            color: var(--mut);
            transition: border-color .15s, background .15s;
        }
        .up input[type=file]:hover {
            border-color: var(--blue);
            background: #e8f0ff;
        }
        .up input[type=file]::file-selector-button {
            border: 0;
            border-radius: 8px;
            background: var(--blue);
            color: #fff;
            font-weight: 700;
            padding: 8px 14px;
            margin-right: 12px;
            cursor: pointer;
            transition: background .15s;
        }
        .up input[type=file]::file-selector-button:hover {
            background: #1539b8;
        }

        .btn {
            margin-top: 0;
            width: 100%;
            height: 48px;
            border: 0;
            border-radius: 12px;
            background: var(--navy);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background .15s, transform .1s, box-shadow .15s;
            box-shadow: 0 10px 22px -12px rgba(31,47,92,.7);
        }
        .btn:hover:not(:disabled) {
            background: #17254a;
            transform: translateY(-1px);
        }
        .btn:active:not(:disabled) { transform: translateY(0); }
        .btn:disabled { opacity: .5; cursor: not-allowed; }

        .up .btn {
            margin: 0;
            width: auto;
            min-width: 260px;
            padding: 0 24px;
        }

        .hint {
            margin-top: 12px;
            font-size: 12.5px;
            color: var(--mut);
        }

        /* Erreurs */
        .err {
            background: var(--danger-light);
            border: 1.5px solid #fecdd3;
            color: var(--danger);
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 18px;
            font-size: 13.5px;
            line-height: 1.6;
        }

        /* Tableaux génériques */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13px;
            margin-top: 6px;
        }
        th {
            background: var(--navy);
            color: #fff;
            text-align: left;
            padding: 9px 11px;
            font-weight: 600;
        }
        td {
            padding: 9px 11px;
            border-bottom: 1px solid var(--line);
            vertical-align: top;
        }

        /* Tableau règles (carte Conditions) */
        .rules { margin-top: 20px; }
        .rules table {
            border: 1.5px solid var(--line);
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
        }
        .rules table th {
            background: #f1f5fd;
            color: var(--navy);
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .03em;
            padding: 12px 14px;
            border-bottom: 1.5px solid var(--line);
        }
        .rules table td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--line);
            color: var(--ink);
            font-size: 13px;
        }
        .rules table tr:last-child td { border-bottom: 0; }
        .rules table tbody tr:hover td { background: #f8fbff; }

        /* Badges sens */
        .tag {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            padding: 3px 10px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 12px;
        }
        .tag.minus {
            background: var(--danger-light);
            color: var(--danger);
            border: 1px solid #fecdd3;
        }
        .tag.plus {
            background: var(--success-light);
            color: var(--success);
            border: 1px solid #a7e3c8;
        }

        .note-rule {
            margin-top: 14px;
            font-size: 12.5px;
            color: var(--mut);
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            align-items: center;
        }
        .note-rule span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Résultats */
        .res {
            margin-top: 28px;
            width: 97vw;
            position: relative;
            left: 50%;
            transform: translateX(-50%);
        }
        .res-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }
        .res-head h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: var(--navy);
        }
        .res-head p {
            margin: 6px 0 0;
            font-size: 13px;
            color: var(--mut);
        }

        /* Bouton download */
        .dl {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--success);
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            padding: 12px 22px;
            border-radius: 12px;
            font-size: 15px;
            box-shadow: 0 10px 22px -12px rgba(21,128,61,.7);
            transition: background .15s, transform .1s;
        }
        .dl:hover { background: #127030; transform: translateY(-1px); }

        /* Tabs */
        .tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            background: #f1f5fd;
            border: 1.5px solid var(--line);
            border-radius: var(--radius);
            padding: 10px;
            margin-bottom: 14px;
        }
        .tab {
            border: 0;
            cursor: pointer;
            background: #7cc242;
            color: #1b3a0a;
            font-weight: 700;
            font-size: 12.5px;
            padding: 9px 14px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: filter .15s, box-shadow .15s;
        }
        .tab:hover { filter: brightness(.96); }
        .tab .n {
            background: rgba(15,23,42,.16);
            border-radius: 999px;
            padding: 1px 8px;
            font-size: 11px;
        }
        .tab.on {
            background: #d9f2c2;
            box-shadow: inset 0 -3px 0 var(--success);
        }

        /* Chips */
        .chips {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin: 14px 0 10px;
            align-items: center;
        }
        .chip {
            border: 1.5px solid;
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            background: #fff;
            transition: box-shadow .15s, transform .1s;
        }
        .chip:hover { transform: translateY(-1px); }
        .chip.t { color: var(--blue); border-color: #bcd0fb; background: var(--blue-light); }
        .chip.v { color: var(--success); border-color: #a7e3c8; background: var(--success-light); }
        .chip.c { color: var(--danger); border-color: #fecdd3; background: var(--danger-light); }
        .chip.on { outline: 2.5px solid rgba(26,71,214,.35); }

        /* Recherche */
        .find {
            margin-left: auto;
            height: 38px;
            border: 1.5px solid var(--line);
            border-radius: 10px;
            padding: 0 14px;
            min-width: 240px;
            font-size: 13px;
            background: #fff;
            transition: border-color .15s, box-shadow .15s;
        }
        .find:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(26,71,214,.12);
        }

        /* Tableau résultats */
        .tw {
            background: #fff;
            border: 1.5px solid var(--line);
            border-radius: var(--radius);
            overflow: auto;
            max-height: calc(100vh - 210px);
            min-height: 520px;
            box-shadow: var(--shadow);
        }
        .tw table { margin: 0; min-width: 100%; border-collapse: collapse; }
        .tw th {
            position: sticky;
            top: 0;
            z-index: 2;
            white-space: nowrap;
            font-size: 13px;
            padding: 12px 14px;
            background: var(--navy);
        }
        .tw th.g { background: #2e7d32; }
        .tw th.o { background: #c55a11; }
        .tw td {
            white-space: nowrap;
            max-width: 320px;
            overflow: hidden;
            text-overflow: ellipsis;
            font-size: 13.5px;
            padding: 11px 14px;
            border-bottom: 1px solid var(--line);
        }
        .tw td:last-child { max-width: 760px; }
        .tw tr.ko td { background: #fff1ec; }
        .tw td.ok {
            color: var(--success);
            font-weight: 700;
            background: var(--success-light);
        }
        .tw td.bad {
            color: var(--danger);
            font-weight: 700;
        }

        .note {
            font-size: 12px;
            color: var(--mut);
            margin-top: 10px;
        }

        /* Responsive */
        @media (max-width: 760px) {
            .wrap { padding: 24px 16px 50px; }
            h1 { font-size: 22px; }
            .res-head { flex-direction: column; align-items: flex-start; }
            .up .btn { width: 100%; min-width: 0; }
            .find { margin-left: 0; width: 100%; }
            .tabs { padding: 8px; }
            .tab { font-size: 12px; padding: 8px 10px; }
            .rules table { font-size: 12px; }
            .rules table th, .rules table td { padding: 9px 10px; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Gestion des Garanties</h1>
    <div class="sub"><a href="{{ route('home') }}">← Accueil</a></div>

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
            <a class="dl" href="{{ route('garanties.download', ['token' => $result['token']]) }}">⬇ Télécharger le fichier Excel ({{ count($result['tabs']) }} onglets)</a>
        </div>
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
            <thead>
                <tr>
                    <th>Catégorie</th>
                    <th>Sens</th>
                    <th>Statut</th>
                    <th>Typologie</th>
                    <th>Ticket</th>
                    <th>Code clôture</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Garantie RACC</td>
                    <td><span class="tag minus">-1</span></td>
                    <td>OK</td>
                    <td>Racc</td>
                    <td>—</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td>Garantie SAV</td>
                    <td><span class="tag minus">-1</span></td>
                    <td>OK / NOK</td>
                    <td>PRESTA / SAV</td>
                    <td>différent</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td>Suivi par reprise Racc</td>
                    <td><span class="tag plus">+1</span></td>
                    <td>OK / NOK</td>
                    <td>PRESTA / SAV</td>
                    <td>même</td>
                    <td>RET1b</td>
                </tr>
                <tr>
                    <td>NOK COMPLEXE</td>
                    <td><span class="tag minus">-1</span></td>
                    <td>OK / NOK</td>
                    <td>PRESTA / SAV</td>
                    <td>même</td>
                    <td>SNR3H, INR2F, INR4b</td>
                </tr>
                <tr>
                    <td>NOK POST RET</td>
                    <td><span class="tag plus">+1</span></td>
                    <td>OK / NOK</td>
                    <td>PRESTA / SAV</td>
                    <td>même</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td>Problème d'accès PM-PBO</td>
                    <td><span class="tag plus">+1</span></td>
                    <td>OK</td>
                    <td>PRESTA / SAV</td>
                    <td>même</td>
                    <td>RET*</td>
                </tr>
                <tr>
                    <td>Répétition d'accès</td>
                    <td><span class="tag minus">-1</span></td>
                    <td>—</td>
                    <td>PRESTA / SAV</td>
                    <td>même</td>
                    <td>INR*</td>
                </tr>
            </tbody>
        </table>
        <div class="note-rule">
            <span><span class="tag minus">-1</span> intervention précédente la plus proche du même FYT</span>
            <span><span class="tag plus">+1</span> suivante la plus proche</span>
        </div>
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