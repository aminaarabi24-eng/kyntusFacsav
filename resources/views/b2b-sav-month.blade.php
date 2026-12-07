{{-- Suivi du mois — B2B SAV : cumul des factures générées jour par jour --}}
@php $part = $part ?? 'all'; @endphp

@if($part !== 'detail')
<style>
    .bsm { max-width: 100%; margin: 22px 0 0; background: #fff; border: 1.5px solid var(--line, #dbe3f2); border-radius: 20px; box-shadow: 0 18px 40px -24px rgba(11, 42, 111, .35); overflow: hidden; font-family: inherit; }
    .bsm *, .bsm-top * { box-sizing: border-box; }
    .bsm-top { margin: 0 0 22px; }
    .bsm-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; margin: 0 2px 14px; }
    .bsm-toolbar h2 { margin: 0; font-size: 18px; font-weight: 800; color: var(--ink-900, #0f1f3d); display: flex; align-items: center; gap: 10px; }
    .bsm-toolbar h2 i { color: var(--blue-600, #0d63d6); }
    .bsm-tools { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .bsm-tools label { font-size: 12px; font-weight: 700; color: var(--ink-500, #5a6b8f); }
    .bsm-sumline { font-size: 13px; font-weight: 700; color: var(--ink-500, #5a6b8f); }
    .bsm-top .bsm-kpis { margin-bottom: 0; }
    .bsm-kpi { box-shadow: 0 10px 26px -18px rgba(11, 42, 111, .45); }
    .bsm-head { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; padding: 18px 24px; border-bottom: 1px solid var(--line, #dbe3f2); background: linear-gradient(180deg, #f6f9ff, #fff); }
    .bsm-head h2 { margin: 0; font-size: 18px; font-weight: 800; color: var(--ink-900, #0f1f3d); display: flex; align-items: center; gap: 10px; }
    .bsm-head h2 i { color: var(--blue-600, #0d63d6); }
    .bsm-tools { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .bsm-tools label { font-size: 12px; font-weight: 700; color: var(--ink-500, #5a6b8f); }
    .bsm-month { height: 40px; padding: 0 12px; border-radius: 11px; border: 1.5px solid var(--line-strong, #9dbbe8); background: #fff; font-weight: 700; font-size: 14px; font-family: inherit; color: var(--ink-900, #0f1f3d); }
    .bsm-btn { display: inline-flex; align-items: center; gap: 8px; height: 40px; padding: 0 16px; border: 0; border-radius: 11px; cursor: pointer; text-decoration: none;
        background: linear-gradient(135deg, var(--blue-800, #0a3d91), var(--blue-600, #0d63d6)); color: #fff; font-weight: 800; font-size: 13px; font-family: inherit; box-shadow: 0 10px 20px -10px rgba(13, 99, 214, .8); }
    .bsm-btn:hover { filter: brightness(1.08); color: #fff; }
    .bsm-btn[aria-disabled="true"] { opacity: .45; pointer-events: none; }
    .bsm-body { padding: 22px 24px 24px; }
    .bsm-kpis { display: grid; grid-template-columns: 1.5fr 1fr 1fr; gap: 12px; margin-bottom: 8px; }
    .bsm-kpi { position: relative; overflow: hidden; padding: 16px 18px 14px; border: 1.5px solid var(--line, #dbe3f2); border-radius: 14px; background: #fff; }
    .bsm-kpi::before { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background: var(--c, #0d63d6); }
    .bsm-kpi.main { background: linear-gradient(135deg, #0b2a6f, #0d63d6); border-color: transparent; color: #fff; }
    .bsm-kpi.main::before { background: #7dd3fc; }
    .bsm-kpi small { display: block; font-size: 10.5px; font-weight: 800; letter-spacing: 1.2px; text-transform: uppercase; color: var(--ink-500, #5a6b8f); margin-bottom: 6px; }
    .bsm-kpi.main small { color: rgba(255, 255, 255, .75); }
    .bsm-kpi b { display: block; font-size: 22px; font-weight: 800; font-variant-numeric: tabular-nums; letter-spacing: -.4px; }
    .bsm-kpi.main b { font-size: 28px; }
    .bsm-kpi .sub { margin-top: 4px; font-size: 12px; font-weight: 600; color: var(--ink-500, #5a6b8f); }
    .bsm-kpi.main .sub { color: rgba(255, 255, 255, .8); }
    .bsm-chips { display: flex; gap: 8px; flex-wrap: wrap; margin: 14px 0 14px; }
    .bsm-chip { padding: 5px 12px; border-radius: 999px; border: 1.5px solid var(--line, #dbe3f2); background: #fff; font-weight: 700; font-size: 12px; font-family: inherit; color: var(--ink-500, #5a6b8f); cursor: pointer; }
    .bsm-chip.on { background: var(--blue-50, #f2f7ff); border-color: var(--blue-600, #0d63d6); color: var(--blue-600, #0d63d6); }
    .bsm-wrap { overflow: auto; border: 1.5px solid var(--line, #dbe3f2); border-radius: 14px; }
    .bsm table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .bsm th { background: #f1f5fc; padding: 10px 12px; text-align: left; font-size: 11px; font-weight: 800; letter-spacing: .5px; text-transform: uppercase; color: var(--ink-900, #0f1f3d); white-space: nowrap; }
    .bsm td { padding: 10px 12px; border-top: 1px solid var(--line, #dbe3f2); font-weight: 600; white-space: nowrap; }
    .bsm td.num, .bsm th.num { text-align: right; font-variant-numeric: tabular-nums; }
    .bsm td.files { max-width: 260px; overflow: hidden; text-overflow: ellipsis; color: var(--ink-500, #5a6b8f); font-size: 12px; }
    .bsm td.cum { font-weight: 800; color: #047857; }
    .bsm .dup { color: #be123c; font-weight: 800; }
    .bsm .ok0 { color: var(--ink-500, #5a6b8f); }
    .bsm .act { display: inline-flex; gap: 6px; }
    .bsm .act button, .bsm .act a { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border-radius: 9px; border: 1.5px solid var(--line, #dbe3f2); background: #fff; color: var(--ink-500, #5a6b8f); cursor: pointer; text-decoration: none; }
    .bsm .act button:hover { border-color: #e11d48; color: #e11d48; }
    .bsm .act a:hover { border-color: var(--blue-600, #0d63d6); color: var(--blue-600, #0d63d6); }
    .bsm-empty { padding: 28px; text-align: center; color: var(--ink-500, #5a6b8f); font-weight: 600; }
    .bsm-ecarts { margin: 0 0 16px; border: 1.5px solid #fcd34d; border-radius: 14px; background: #fffbeb; overflow: hidden; }
    .bsm-ecarts-h { display: flex; align-items: center; gap: 10px; padding: 12px 16px; font-size: 13.5px; font-weight: 800; color: #92400e; flex-wrap: wrap; }
    .bsm-ecarts-h small { font-weight: 600; color: #b45309; }
    .bsm-ecarts-b { max-height: 320px; overflow: auto; background: #fff; border-top: 1px solid #fde68a; }
    .bsm-ecarts table th { background: #fef3c7; }
    .bsm .why { display: inline-block; margin: 2px 4px 2px 0; padding: 3px 9px; border-radius: 999px; background: #fef3c7; color: #92400e; font-size: 11.5px; font-weight: 700; white-space: normal; }
    .bsm .pos { color: #047857; font-weight: 800; }
    .bsm .neg { color: #be123c; font-weight: 800; }
    .bsm .sm { display: block; font-size: 11px; font-weight: 600; color: var(--ink-500, #5a6b8f); }
    .bsm .sm.kept { color: #047857; font-weight: 700; }
    .bsm-link { color: #7c3aed; text-decoration: none; font-weight: 700; }
    .bsm-link:hover { text-decoration: underline; }
    .bsm-dbl { margin: 0 0 16px; border: 1.5px solid #e9d5ff; border-radius: 14px; background: #faf5ff; overflow: hidden; }
    .bsm-dbl > summary { list-style: none; cursor: pointer; display: flex; align-items: center; gap: 10px; padding: 12px 16px; font-size: 13.5px; font-weight: 800; color: #6d28d9; flex-wrap: wrap; }
    .bsm-dbl > summary::-webkit-details-marker { display: none; }
    .bsm-dbl > summary small { font-weight: 600; color: #7c3aed; }
    .bsm-dbl .bsm-ecarts-b { border-top-color: #e9d5ff; }
    .bsm-dbl table th { background: #f3e8ff; }
    .bsm .tag { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 11.5px; font-weight: 800; }
    .bsm .tag.same { background: #ecfdf5; color: #047857; }
    .bsm .tag.diff { background: #fef3c7; color: #92400e; }
    .bsm-note { margin-top: 12px; font-size: 12px; color: var(--ink-500, #5a6b8f); }
    @media (max-width: 760px) { .bsm-kpis { grid-template-columns: 1fr; } }
</style>

<section class="bsm-top" id="bsm">
    <div class="bsm-toolbar">
        <h2><i class="fa-solid fa-calendar-check"></i> Suivi du mois</h2>
        <div class="bsm-tools">
            <label for="bsmMonth">Mois de facturation</label>
            <input type="month" id="bsmMonth" class="bsm-month" value="{{ now()->format('Y-m') }}">
            <a href="#" class="bsm-btn" id="bsmExport" aria-disabled="true"><i class="fa-solid fa-file-excel"></i> Facture du mois (Excel)</a>
        </div>
    </div>
    <div class="bsm-kpis">
        <div class="bsm-kpi main"><small>Total général du mois</small><b id="bsmTotal">0,00 €</b><div class="sub" id="bsmLast">Aucune facture ce mois</div></div>
        <div class="bsm-kpi" style="--c:#0d63d6"><small>Total LIE</small><b id="bsmLie">0,00 €</b><div class="sub" id="bsmLieN">0 ligne</div></div>
        <div class="bsm-kpi" style="--c:#0d9488"><small>Total WSF</small><b id="bsmWsf">0,00 €</b><div class="sub" id="bsmWsfN">0 ligne</div></div>
    </div>
</section>
@endif

@if($part !== 'top')
<section class="bsm" id="bsmDetail">
    <div class="bsm-head">
        <h2><i class="fa-solid fa-list-check"></i> Détail du mois</h2>
        <div class="bsm-sumline"><b id="bsmRuns">0</b> passage(s) · <a href="#bsmDoublons" id="bsmDupLink" class="bsm-link"><span id="bsmDup">0 ligne ignorée</span> · voir la liste</a></div>
    </div>
    <div class="bsm-body">
        <div class="bsm-chips" id="bsmChips"></div>

        <details class="bsm-dbl" id="bsmDoublons" hidden>
            <summary><i class="fa-solid fa-clone"></i> <span id="bsmDblTxt"></span> <small>(cliquer pour voir où ils se trouvent)</small></summary>
            <div class="bsm-ecarts-b">
                <table>
                    <thead><tr><th>Intervention</th><th>1er passage</th><th>2e passage</th><th class="num">Total compté (max)</th><th>Statut</th></tr></thead>
                    <tbody id="bsmDblRows"></tbody>
                </table>
            </div>
        </details>

        <div class="bsm-ecarts" id="bsmEcarts" hidden>
            <div class="bsm-ecarts-h"><i class="fa-solid fa-triangle-exclamation"></i>
                <span id="bsmEcartsTxt"></span>
                <small>Même intervention dans 2 factures du mois, mais avec un total différent. Le total le plus grand est celui compté.</small>
            </div>
            <div class="bsm-ecarts-b">
                <table>
                    <thead><tr><th>Intervention</th><th>1er passage</th><th>2e passage</th><th class="num">Écart</th><th>Pourquoi</th></tr></thead>
                    <tbody id="bsmEcartsRows"></tbody>
                </table>
            </div>
        </div>

        <div class="bsm-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th><th>Fichiers</th><th class="num">LIE</th><th class="num">WSF</th><th class="num">AUTRES</th>
                        <th class="num">Total du fichier</th><th class="num">Compté</th><th class="num">Ignorées</th><th class="num">Cumul du mois</th><th></th>
                    </tr>
                </thead>
                <tbody id="bsmRows"></tbody>
            </table>
            <div class="bsm-empty" id="bsmEmpty" hidden>Aucune facture générée pour ce mois. Chaque génération sera ajoutée ici automatiquement.</div>
        </div>

        <div class="bsm-note"><i class="fa-solid fa-circle-info"></i> Le mois choisi ci-dessus est aussi le mois enregistré à la prochaine génération. Si une intervention apparaît dans plusieurs passages du même mois, c'est la version avec le total le plus grand qui compte (à total égal, la plus récente est conservée). Si son total diffère, elle apparaît dans « Écarts » avec la raison.</div>
    </div>
</section>

<script>
(function () {
    var URL_MONTH = @json(route('b2b.sav.month'));
    var URL_EXPORT = @json(route('b2b.sav.month.export'));
    var URL_RUN = @json(url('/b2b-sav/passages'));
    var TOKEN = @json(csrf_token());

    var $ = function (id) { return document.getElementById(id); };
    var monthInput = $('bsmMonth');
    var eur = function (n) { return Number(n || 0).toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).replace(/[  ]/g, ' ') + ' €'; };
    var plural = function (n, w) { return n + ' ' + w + (n > 1 ? 's' : ''); };
    var el = function (t, c, x) { var n = document.createElement(t); if (c) n.className = c; if (x !== undefined) n.textContent = x; return n; };
    var lastRuns = -1, poll = null;

    function monthLabel(m) {
        var p = m.split('-'), names = ['', 'janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
        return names[parseInt(p[1], 10)] + ' ' + p[0];
    }

    function render(d) {
        $('bsmTotal').textContent = eur(d.total);
        $('bsmLast').textContent = d.last ? 'Dernière facture : ' + d.last : 'Aucune facture ce mois';
        $('bsmLie').textContent = eur(d.lie.total); $('bsmLieN').textContent = plural(d.lie.nb, 'ligne');
        $('bsmWsf').textContent = eur(d.wsf.total); $('bsmWsfN').textContent = plural(d.wsf.nb, 'ligne');
        $('bsmRuns').textContent = d.nb_runs;
        $('bsmDup').textContent = d.nb_dup + ' ligne' + (d.nb_dup > 1 ? 's' : '') + ' ignorée' + (d.nb_dup > 1 ? 's' : '')
            + (d.nb_ecarts ? ' · ' + d.nb_ecarts + ' écart' + (d.nb_ecarts > 1 ? 's' : '') : '');

        var db = $('bsmDoublons'), dr = $('bsmDblRows'); dr.innerHTML = '';
        var dl = d.doublons || [];
        db.hidden = dl.length === 0;
        if (dl.length) {
            $('bsmDblTxt').textContent = dl.length + ' doublon' + (dl.length > 1 ? 's' : '') + ' : ' + dl.filter(function (x) { return x.same; }).length + ' avec le même total, ' + dl.filter(function (x) { return !x.same; }).length + ' avec un total différent';
            dl.forEach(function (x) {
                var tr = document.createElement('tr');
                var c1 = el('td', '', x.code); if (x.ref) c1.appendChild(el('span', 'sm', 'Réf. ' + x.ref)); tr.appendChild(c1);
                [x.first, x.next].forEach(function (p) {
                    var c = el('td', '', p.date);
                    c.appendChild(el('span', 'sm' + (p.counted ? ' kept' : ''), p.sheet + ' · ' + eur(p.total) + (p.counted ? ' · Compté' : ' · Ignoré')));
                    tr.appendChild(c);
                });
                tr.appendChild(el('td', 'num', eur(x.kept_total)));
                var st = el('td');
                st.appendChild(x.same ? el('span', 'tag same', 'Même total') : el('span', 'tag diff', 'Max retenu (' + eur(x.kept_total) + ')'));
                tr.appendChild(st);
                dr.appendChild(tr);
            });
        }

        var eb = $('bsmEcarts'), er = $('bsmEcartsRows'); er.innerHTML = '';
        eb.hidden = !(d.ecarts && d.ecarts.length);
        if (!eb.hidden) {
            $('bsmEcartsTxt').textContent = d.ecarts.length + ' intervention' + (d.ecarts.length > 1 ? 's' : '') + ' avec un total différent entre 2 jours';
            d.ecarts.forEach(function (e) {
                var tr = document.createElement('tr');
                var c1 = el('td', '', e.code); if (e.ref) c1.appendChild(el('span', 'sm', 'Réf. ' + e.ref)); tr.appendChild(c1);
                [e.first, e.next].forEach(function (x) {
                    var c = el('td', '', eur(x.total));
                    c.appendChild(el('span', 'sm' + (x.counted ? ' kept' : ''), x.date + ' · ' + x.sheet + (x.etat ? ' · ' + x.etat : '') + (x.counted ? ' · Compté' : ' · Ignoré')));
                    tr.appendChild(c);
                });
                tr.appendChild(el('td', 'num ' + (e.diff > 0 ? 'pos' : 'neg'), (e.diff > 0 ? '+' : '') + eur(e.diff)));
                var w = el('td'); e.reasons.forEach(function (t) { w.appendChild(el('span', 'why', t)); }); tr.appendChild(w);
                er.appendChild(tr);
            });
        }

        var exp = $('bsmExport');
        exp.href = URL_EXPORT + '?month=' + encodeURIComponent(d.month);
        exp.setAttribute('aria-disabled', d.nb_runs ? 'false' : 'true');

        var chips = $('bsmChips'); chips.innerHTML = '';
        d.months.forEach(function (m) {
            var c = el('button', 'bsm-chip' + (m.month === d.month ? ' on' : ''), monthLabel(m.month) + ' · ' + eur(m.total));
            c.type = 'button';
            c.addEventListener('click', function () { monthInput.value = m.month; load(); });
            chips.appendChild(c);
        });

        var body = $('bsmRows'); body.innerHTML = '';
        $('bsmEmpty').hidden = d.runs.length > 0;
        d.runs.forEach(function (r) {
            var tr = document.createElement('tr');
            tr.appendChild(el('td', '', r.date));
            var f = el('td', 'files', r.files); f.title = r.files; tr.appendChild(f);
            tr.appendChild(el('td', 'num', r.nb_lie));
            tr.appendChild(el('td', 'num', r.nb_wsf));
            tr.appendChild(el('td', 'num', r.nb_autres));
            tr.appendChild(el('td', 'num', eur(r.total)));
            tr.appendChild(el('td', 'num', eur(r.total_new)));
            tr.appendChild(el('td', 'num ' + (r.nb_dup ? 'dup' : 'ok0'), r.nb_dup ? r.nb_dup + (r.nb_ecarts ? ' (' + r.nb_ecarts + ' écart' + (r.nb_ecarts > 1 ? 's' : '') + ')' : '') + ' · ' + eur(r.total_dup) : '—'));
            tr.appendChild(el('td', 'num cum', eur(r.cumul)));

            var act = el('td'); var box = el('div', 'act');
            var dl = el('a'); dl.href = URL_RUN + '/' + r.id; dl.title = 'Télécharger ce passage'; dl.innerHTML = '<i class="fa-solid fa-download"></i>';
            var del = el('button'); del.type = 'button'; del.title = 'Supprimer ce passage'; del.innerHTML = '<i class="fa-solid fa-trash"></i>';
            del.addEventListener('click', function () {
                if (!window.confirm('Supprimer ce passage du ' + r.date + ' ?\nLe cumul du mois sera recalculé.')) return;
                var fd = new FormData(); fd.append('_method', 'DELETE'); fd.append('_token', TOKEN);
                fetch(URL_RUN + '/' + r.id, { method: 'POST', body: fd, headers: { 'Accept': 'application/json' }, credentials: 'same-origin' }).then(load);
            });
            box.appendChild(dl); box.appendChild(del); act.appendChild(box); tr.appendChild(act);
            body.appendChild(tr);
        });
        lastRuns = d.nb_runs;
    }

    function load() {
        var m = monthInput.value || '';
        return fetch(URL_MONTH + '?month=' + encodeURIComponent(m), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (d) { if (d && d.ok) render(d); })
            .catch(function () {});
    }

    monthInput.addEventListener('change', load);
    $('bsmDupLink').addEventListener('click', function (e) {
        e.preventDefault();
        var box = $('bsmDoublons');
        if (box.hidden) return;
        box.open = true;
        box.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });

    // Le mois choisi est envoyé avec la génération + rafraîchissement après le téléchargement
    var form = document.querySelector('form[action*="b2b-sav/generate"]');
    if (form) {
        form.addEventListener('submit', function () {
            var h = form.querySelector('input[name="month"]');
            if (!h) { h = document.createElement('input'); h.type = 'hidden'; h.name = 'month'; form.appendChild(h); }
            h.value = monthInput.value;

            var before = lastRuns, tries = 0;
            clearInterval(poll);
            poll = setInterval(function () {
                tries++;
                load().then(function () { if (lastRuns > before || tries > 60) clearInterval(poll); });
            }, 4000);
        });
    }

    load();
})();
</script>

@endif