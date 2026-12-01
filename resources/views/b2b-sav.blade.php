<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture B2B SAV - {{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --blue-900:#0b2a6f; --blue-800:#0a3d91; --blue-700:#0b4fb3; --blue-600:#0d63d6; --blue-400:#3b95ff;
            --blue-100:#e4efff; --blue-50:#f2f7ff; --ink-900:#0f1f3d; --ink-600:#3d4f73; --ink-500:#5a6b8f;
            --green:#16a34a; --green-bg:#f0fdf4; --green-line:#bbf7d0;
            --line:rgba(13,99,214,.16); --line-strong:rgba(13,99,214,.42);
        }
        * { box-sizing:border-box; }
        html, body { min-height:100vh; margin:0; background:#f4f7fd; color:var(--ink-900);
            font-family:'Inter','Segoe UI',-apple-system,Tahoma,sans-serif; -webkit-font-smoothing:antialiased; overflow-x:hidden; }
        body::before { content:""; position:fixed; inset:0; z-index:0; pointer-events:none;
            background: radial-gradient(circle at 0% 0%, rgba(140,192,255,.22), transparent 45%),
                        radial-gradient(circle at 100% 100%, rgba(185,216,255,.28), transparent 45%),
                        linear-gradient(rgba(13,99,214,.035) 1px, transparent 1px),
                        linear-gradient(90deg, rgba(13,99,214,.035) 1px, transparent 1px);
            background-size:auto,auto,56px 56px,56px 56px; }

        /* TOPBAR */
        .topbar { position:sticky; top:0; z-index:100; display:flex; align-items:center; justify-content:space-between;
            flex-wrap:wrap; gap:10px; padding:12px 28px; background:rgba(255,255,255,.92); backdrop-filter:blur(14px);
            border-bottom:1px solid var(--line); }
        .brand { display:flex; align-items:center; gap:12px; font-weight:800; color:var(--blue-900); font-size:17px; }
        .brand i { width:40px; height:40px; border-radius:12px; display:grid; place-items:center; color:#fff;
            background:linear-gradient(135deg,var(--blue-800),var(--blue-600)); box-shadow:0 8px 18px rgba(13,99,214,.3); }
        .btn-nav { display:inline-flex; align-items:center; gap:7px; padding:8px 16px; border-radius:999px; border:1px solid var(--line);
            background:#fff; color:var(--blue-800); font-size:12.5px; font-weight:700; text-decoration:none; cursor:pointer; transition:.2s; }
        .btn-nav:hover { background:var(--blue-50); border-color:var(--line-strong); }
        .btn-logout { color:#dc2626; border-color:rgba(220,38,38,.3); }
        .btn-logout:hover { background:#dc2626; color:#fff; }

        /* LAYOUT */
        .wrap { position:relative; z-index:5; max-width:960px; margin:0 auto; padding:34px 20px 70px; }

        /* HERO */
        .hero { position:relative; overflow:hidden; border-radius:22px; padding:30px 34px; color:#fff; margin-bottom:22px;
            background:linear-gradient(135deg,var(--blue-900) 0%,var(--blue-700) 55%,var(--blue-400) 120%);
            box-shadow:0 18px 40px -16px rgba(11,42,111,.55); }
        .hero::after { content:""; position:absolute; right:-60px; top:-60px; width:240px; height:240px; border-radius:50%;
            background:rgba(255,255,255,.08); }
        .hero::before { content:""; position:absolute; right:70px; bottom:-90px; width:200px; height:200px; border-radius:50%;
            background:rgba(255,255,255,.06); }
        .hero-in { position:relative; z-index:1; display:flex; align-items:center; gap:22px; }
        .hero .ico { width:68px; height:68px; border-radius:18px; display:grid; place-items:center; font-size:30px; flex-shrink:0;
            background:rgba(255,255,255,.16); border:1px solid rgba(255,255,255,.28); }
        .hero h1 { margin:0; font-size:27px; font-weight:800; letter-spacing:-.4px; }
        .hero p { margin:6px 0 0; font-size:14px; color:rgba(255,255,255,.86); max-width:560px; line-height:1.5; }
        .hero p strong { color:#fff; font-weight:800; }
        .badge-pill { display:inline-flex; align-items:center; gap:6px; margin-top:12px; padding:5px 12px; border-radius:999px;
            background:rgba(255,255,255,.16); border:1px solid rgba(255,255,255,.28); font-size:11.5px; font-weight:700; }

        /* CARD */
        .card-custom { background:#fff; border-radius:20px; border:1px solid var(--line);
            box-shadow:0 10px 30px -12px rgba(13,99,214,.14); padding:28px 30px; margin-bottom:22px; }
        .card-title { display:flex; align-items:center; gap:10px; margin:0 0 20px; font-size:15px; font-weight:800; color:var(--blue-900); }
        .card-title i { color:var(--blue-600); }

        /* STEPPER */
        .stepper { display:flex; align-items:center; gap:0; margin-bottom:26px; }
        .st { display:flex; align-items:center; gap:12px; flex:1; }
        .st-num { width:36px; height:36px; border-radius:50%; display:grid; place-items:center; font-weight:800; font-size:14px;
            background:var(--blue-100); color:var(--blue-800); flex-shrink:0; transition:.25s; }
        .st.active .st-num, .st.done .st-num { background:var(--blue-600); color:#fff; box-shadow:0 6px 14px rgba(13,99,214,.35); }
        .st.done .st-num { background:var(--green); box-shadow:0 6px 14px rgba(22,163,74,.3); }
        .st-text h4 { margin:0; font-size:13.5px; font-weight:800; }
        .st-text p { margin:1px 0 0; font-size:11.5px; color:var(--ink-500); }
        .st-line { flex:0 0 70px; height:2px; background:var(--line); margin:0 14px; border-radius:2px; }
        @media (max-width:640px) { .st-line { flex:0 0 22px; margin:0 8px; } .st-text p { display:none; } }

        /* UPLOAD */
        .upload-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:20px; margin-bottom:24px; }
        @media (max-width:768px) { .upload-grid { grid-template-columns:1fr; } .hero-in { flex-direction:column; align-items:flex-start; } }
        .upload-box > label { display:flex; align-items:center; gap:8px; font-weight:800; font-size:13px; color:var(--blue-900); margin-bottom:10px; }
        .upload-box > label i { color:var(--blue-600); }
        .upload-box .num { display:inline-grid; place-items:center; width:22px; height:22px; border-radius:50%;
            background:var(--blue-100); color:var(--blue-800); font-size:11.5px; font-weight:800; }

        .drop-zone { position:relative; border:2px dashed var(--line-strong); border-radius:14px; background:var(--blue-50);
            padding:26px 16px; text-align:center; transition:.2s; cursor:pointer; min-height:170px;
            display:flex; flex-direction:column; align-items:center; justify-content:center; }
        .drop-zone:hover { border-color:var(--blue-600); background:#fff; box-shadow:0 8px 20px -10px rgba(13,99,214,.35); }
        .drop-zone.dragover { border-color:var(--blue-600); background:var(--blue-100); transform:scale(1.015); }
        .drop-zone.has-file { border-style:solid; border-color:var(--green); background:var(--green-bg); }
        .drop-zone input[type=file] { position:absolute; inset:0; width:100%; height:100%; opacity:0; cursor:pointer; z-index:2; }
        .drop-icon { width:54px; height:54px; border-radius:50%; display:grid; place-items:center; font-size:22px;
            color:var(--blue-600); background:#fff; border:1px solid var(--line); margin-bottom:10px; transition:.2s; }
        .drop-zone.has-file .drop-icon { color:#fff; background:var(--green); border-color:var(--green); }
        .drop-text { font-size:13.5px; font-weight:800; color:var(--ink-900); }
        .drop-hint { font-size:11.5px; color:var(--ink-500); margin-top:4px; }
        .file-info { display:none; margin-top:10px; font-size:12.5px; font-weight:700; color:#166534; word-break:break-all; }
        .file-info small { display:block; font-weight:600; color:var(--ink-500); margin-top:2px; }
        .drop-zone.has-file .file-info { display:block; }
        .drop-zone.has-file .drop-hint { display:none; }
        .btn-clear { position:absolute; top:10px; right:10px; z-index:3; display:none; width:28px; height:28px; border-radius:50%;
            border:1px solid rgba(220,38,38,.3); background:#fff; color:#dc2626; font-size:12px; cursor:pointer; transition:.2s; }
        .btn-clear:hover { background:#dc2626; color:#fff; }
        .drop-zone.has-file .btn-clear { display:grid; place-items:center; }

        /* ACTION */
        .action-bar { display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;
            padding-top:20px; border-top:1px solid var(--line); }
        .action-hint { font-size:12.5px; color:var(--ink-500); display:flex; align-items:center; gap:8px; }
        .action-hint i { color:var(--blue-600); }
        .btn-primary-custom { display:inline-flex; align-items:center; justify-content:center; gap:10px; min-width:270px;
            height:52px; padding:0 26px; border:0; border-radius:12px; background:linear-gradient(135deg,#0b4fb3,#3b95ff); color:#fff;
            font-weight:800; font-size:15px; cursor:pointer; transition:transform .2s, box-shadow .2s, opacity .2s;
            box-shadow:0 10px 20px -6px rgba(13,99,214,.4); }
        .btn-primary-custom:hover:not(:disabled) { transform:translateY(-2px); box-shadow:0 14px 28px -8px rgba(13,99,214,.5); }
        .btn-primary-custom:disabled { opacity:.55; cursor:not-allowed; box-shadow:none; }
        .btn-primary-custom.loading { cursor:progress; }
        @media (max-width:640px) { .btn-primary-custom { width:100%; } }

        /* ALERTS */
        .alert-box { display:none; align-items:center; gap:10px; padding:12px 16px; border-radius:12px; margin-bottom:20px;
            font-size:13px; font-weight:600; }
        .alert-box.show, .alert-box.static { display:flex; }
        .alert-err { background:#fef2f2; color:#9f1239; border:1px solid rgba(220,38,38,.25); }
        .alert-ok { background:var(--green-bg); color:#166534; border:1px solid var(--green-line); }

        /* INFO */
        .info-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; }
        @media (max-width:768px) { .info-grid { grid-template-columns:1fr; } }
        .info-item { display:flex; gap:12px; padding:14px 16px; border-radius:14px; background:var(--blue-50); border:1px solid var(--line); }
        .info-item i { width:34px; height:34px; border-radius:10px; display:grid; place-items:center; flex-shrink:0;
            background:#fff; color:var(--blue-600); border:1px solid var(--line); font-size:14px; }
        .info-item h5 { margin:0; font-size:12.5px; font-weight:800; color:var(--blue-900); }
        .info-item p { margin:3px 0 0; font-size:11.5px; color:var(--ink-600); line-height:1.45; }
    </style>
</head>
<body>

<div class="topbar">
    <span class="brand"><i class="fa-solid fa-file-invoice"></i> Gestion des Factures B2B</span>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('home') }}" class="btn-nav"><i class="fa-solid fa-house"></i> Accueil</a>
        @includeIf('b2b-nav', ['active' => 'sav'])
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn-nav btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button>
        </form>
    </div>
</div>

<div class="wrap">

    <!-- HERO -->
    <div class="hero">
        <div class="hero-in">
            <div class="ico"><i class="fa-solid fa-screwdriver-wrench"></i></div>
            <div>
                <h1>Facture B2B SAV</h1>
                <p>Importez les exports <strong>ID RDV</strong> et <strong>SAV B2B</strong> : les données sont fusionnées automatiquement puis la facture Excel est générée.</p>
                <span class="badge-pill"><i class="fa-solid fa-bolt"></i> Téléchargement direct</span>
            </div>
        </div>
    </div>

    <!-- FORMULAIRE -->
    <div class="card-custom">

        <div class="stepper">
            <div class="st active" id="st1">
                <div class="st-num">1</div>
                <div class="st-text"><h4>Importer</h4><p>Les deux fichiers Excel</p></div>
            </div>
            <div class="st-line"></div>
            <div class="st" id="st2">
                <div class="st-num">2</div>
                <div class="st-text"><h4>Générer</h4><p>Calcul et export Excel</p></div>
            </div>
        </div>

        @if($errors->any())
            <div class="alert-box alert-err static"><i class="fa-solid fa-circle-exclamation"></i> <span>{{ $errors->first() }}</span></div>
        @endif
        <div class="alert-box alert-err" id="jsError"><i class="fa-solid fa-circle-exclamation"></i> <span></span></div>
        <div class="alert-box alert-ok" id="jsOk"><i class="fa-solid fa-circle-check"></i> <span></span></div>

        <form action="{{ route('b2b.sav.generate') }}" method="POST" enctype="multipart/form-data" id="savForm">
            @csrf

            <div class="upload-grid">
                <!-- Export 1 -->
                <div class="upload-box">
                    <label><span class="num">1</span> <i class="fa-solid fa-file-excel"></i> Export « ID RDV » <span class="text-danger">*</span></label>
                    <div class="drop-zone" id="drop1">
                        <input type="file" name="intervention" accept=".xlsx,.xls,.csv" required id="file1">
                        <button type="button" class="btn-clear" data-clear="file1" title="Retirer le fichier"><i class="fa-solid fa-xmark"></i></button>
                        <div class="drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                        <div class="drop-text">Glissez le fichier ici</div>
                        <div class="drop-hint">ou cliquez pour parcourir · .xlsx, .xls, .csv</div>
                        <div class="file-info" id="name1"></div>
                    </div>
                </div>

                <!-- Export 2 -->
                <div class="upload-box">
                    <label><span class="num">2</span> <i class="fa-solid fa-file-excel"></i> Export « SAV B2B » <span class="text-danger">*</span></label>
                    <div class="drop-zone" id="drop2">
                        <input type="file" name="validation_cr" accept=".xlsx,.xls,.csv" required id="file2">
                        <button type="button" class="btn-clear" data-clear="file2" title="Retirer le fichier"><i class="fa-solid fa-xmark"></i></button>
                        <div class="drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                        <div class="drop-text">Glissez le fichier ici</div>
                        <div class="drop-hint">ou cliquez pour parcourir · .xlsx, .xls, .csv</div>
                        <div class="file-info" id="name2"></div>
                    </div>
                </div>
            </div>

            <div class="action-bar">
                <div class="action-hint">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>Les EP sont reliés par leur numéro. Aucun métrage requis pour le SAV.</span>
                </div>
                <button type="submit" class="btn-primary-custom" id="btnSubmit" disabled>
                    <i class="fa-solid fa-wand-magic-sparkles"></i> <span>Importer et générer</span>
                </button>
            </div>
        </form>
    </div>

    <!-- INFOS -->
    <div class="info-grid">
        <div class="info-item">
            <i class="fa-solid fa-link"></i>
            <div><h5>Fusion automatique</h5><p>Les deux exports sont rapprochés par numéro d'EP.</p></div>
        </div>
        <div class="info-item">
            <i class="fa-solid fa-calculator"></i>
            <div><h5>Calcul des prix</h5><p>Installation, déplacement et règles SAV appliqués.</p></div>
        </div>
        <div class="info-item">
            <i class="fa-solid fa-file-arrow-down"></i>
            <div><h5>Export Excel</h5><p>Feuilles LIE, WSF et AUTRES téléchargées directement.</p></div>
        </div>
    </div>
</div>

<script>
(function () {
    const form   = document.getElementById('savForm');
    const btn    = document.getElementById('btnSubmit');
    const btnTxt = btn.querySelector('span');
    const btnIco = btn.querySelector('i');
    const jsErr  = document.getElementById('jsError');
    const jsOk   = document.getElementById('jsOk');
    const st1    = document.getElementById('st1');
    const st2    = document.getElementById('st2');
    const BTN_HTML = { ico: btnIco.className, txt: btnTxt.textContent };

    function fmtSize(b) {
        if (b < 1024) return b + ' o';
        if (b < 1048576) return (b / 1024).toFixed(1) + ' Ko';
        return (b / 1048576).toFixed(2) + ' Mo';
    }

    function refresh() {
        const ok = document.getElementById('file1').files.length > 0 && document.getElementById('file2').files.length > 0;
        btn.disabled = !ok;
        st1.classList.toggle('done', ok);
        st1.classList.toggle('active', !ok);
        st2.classList.toggle('active', ok);
    }

    function showFile(input, infoId, zoneId) {
        const info = document.getElementById(infoId);
        const zone = document.getElementById(zoneId);
        if (input.files && input.files.length > 0) {
            const f = input.files[0];
            info.innerHTML = '<i class="fa-solid fa-circle-check"></i> ' + f.name.replace(/</g, '&lt;') + '<small>' + fmtSize(f.size) + '</small>';
            zone.classList.add('has-file');
        } else {
            info.innerHTML = '';
            zone.classList.remove('has-file');
        }
        refresh();
    }

    [['file1', 'name1', 'drop1'], ['file2', 'name2', 'drop2']].forEach(function (c) {
        const input = document.getElementById(c[0]);
        const zone  = document.getElementById(c[2]);

        input.addEventListener('change', function () { showFile(input, c[1], c[2]); });

        ['dragenter', 'dragover'].forEach(function (ev) {
            zone.addEventListener(ev, function () { zone.classList.add('dragover'); });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            zone.addEventListener(ev, function () { zone.classList.remove('dragover'); });
        });
        zone.addEventListener('drop', function (e) {
            if (e.dataTransfer && e.dataTransfer.files.length > 0) {
                input.files = e.dataTransfer.files;
                showFile(input, c[1], c[2]);
            }
        });
    });

    document.querySelectorAll('[data-clear]').forEach(function (b) {
        b.addEventListener('click', function (e) {
            e.preventDefault(); e.stopPropagation();
            const input = document.getElementById(b.dataset.clear);
            input.value = '';
            input.dispatchEvent(new Event('change'));
        });
    });

    function setLoading(on) {
        btn.classList.toggle('loading', on);
        if (on) {
            btn.disabled = true;
            btnIco.className = 'fa-solid fa-spinner fa-spin';
            btnTxt.textContent = 'Génération en cours...';
        } else {
            btnIco.className = BTN_HTML.ico;
            btnTxt.textContent = BTN_HTML.txt;
            refresh();
        }
    }

    function showMsg(el, msg) {
        jsErr.classList.remove('show'); jsOk.classList.remove('show');
        document.querySelectorAll('.alert-box.static').forEach(function (a) { a.style.display = 'none'; });
        if (!msg) return;
        el.querySelector('span').textContent = msg;
        el.classList.add('show');
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // Soumission en AJAX : le fichier est téléchargé directement
    // et le bouton revient à son état normal une fois terminé.
    form.addEventListener('submit', async function (e) {
        if (!window.fetch || !window.FormData) return;   // repli : envoi classique
        e.preventDefault();
        showMsg(null, null);
        setLoading(true);

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });

            const type = (res.headers.get('content-type') || '').toLowerCase();

            if (res.ok && (type.indexOf('spreadsheet') !== -1 || type.indexOf('octet-stream') !== -1 || type.indexOf('excel') !== -1)) {
                let name = 'B2B_SAV.xlsx';
                const cd = res.headers.get('content-disposition') || '';
                const m = /filename\*?=(?:UTF-8'')?"?([^";]+)"?/i.exec(cd);
                if (m) name = decodeURIComponent(m[1]);

                const blob = await res.blob();
                const url  = URL.createObjectURL(blob);
                const a    = document.createElement('a');
                a.href = url; a.download = name;
                document.body.appendChild(a); a.click(); a.remove();
                setTimeout(function () { URL.revokeObjectURL(url); }, 4000);

                showMsg(jsOk, 'Facture générée : ' + name);
                st2.classList.add('done');
            } else {
                // Réponse HTML : on récupère le message d'erreur renvoyé par le serveur
                const html = await res.text();
                const doc  = new DOMParser().parseFromString(html, 'text/html');
                const err  = doc.querySelector('.alert-err span');
                let msg = err ? err.textContent.trim() : '';
                if (!msg) {
                    msg = res.status === 419 ? 'Session expirée : rechargez la page et réessayez.'
                        : res.status === 413 ? 'Fichiers trop volumineux.'
                        : 'Erreur lors de la génération (code ' + res.status + ').';
                }
                showMsg(jsErr, msg);
            }
        } catch (err) {
            showMsg(jsErr, 'Erreur réseau : impossible de générer la facture.');
        } finally {
            setLoading(false);
        }
    });

    refresh();
})();
</script>

</body>
</html>