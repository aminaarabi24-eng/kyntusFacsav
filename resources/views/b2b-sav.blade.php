<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture B2B SAV - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root{--blue-900:#0b2a6f;--blue-800:#0a3d91;--blue-700:#0b4fb3;--blue-600:#0d63d6;--blue-100:#e4efff;--blue-50:#f2f7ff;--ink:#0f1f3d;--muted:#5a6b8f;--line:rgba(13,99,214,.16);--green:#16a34a}
        *{box-sizing:border-box}html,body{min-height:100%;margin:0;background:#f4f7fd;color:var(--ink);font-family:Inter,'Segoe UI',Arial,sans-serif}
        body:before{content:"";position:fixed;inset:0;z-index:0;pointer-events:none;background:radial-gradient(circle at 0 0,rgba(140,192,255,.2),transparent 45%),radial-gradient(circle at 100% 100%,rgba(185,216,255,.25),transparent 45%)}
        .topbar{position:sticky;top:0;z-index:10;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;padding:12px 28px;background:rgba(255,255,255,.94);border-bottom:1px solid var(--line)}
        .brand{display:flex;align-items:center;gap:12px;font-weight:800;color:var(--blue-900);font-size:17px}.brand i{width:40px;height:40px;border-radius:12px;display:grid;place-items:center;color:white;background:linear-gradient(135deg,var(--blue-800),var(--blue-600))}
        .btn-nav{display:inline-flex;align-items:center;gap:7px;padding:8px 16px;border-radius:999px;border:1px solid var(--line);background:white;color:var(--blue-800);font-size:12.5px;font-weight:700;text-decoration:none;cursor:pointer}
        .btn-logout{color:#dc2626}.wrap{position:relative;z-index:1;max-width:960px;margin:auto;padding:34px 20px 70px}
        .hero{border-radius:22px;padding:30px 34px;color:white;margin-bottom:22px;background:linear-gradient(135deg,var(--blue-900),var(--blue-700) 60%,#3b95ff);box-shadow:0 18px 40px -16px rgba(11,42,111,.5)}
        .hero-in{display:flex;align-items:center;gap:22px}.hero .ico{width:68px;height:68px;border-radius:18px;display:grid;place-items:center;font-size:30px;background:rgba(255,255,255,.16);flex-shrink:0}.hero h1{margin:0;font-size:27px;font-weight:800}.hero p{margin:6px 0 0;font-size:14px;color:rgba(255,255,255,.88)}.badge-pill{display:inline-flex;margin-top:12px;padding:5px 12px;border-radius:999px;background:rgba(255,255,255,.16);font-size:11.5px;font-weight:700}
        .card-custom{background:white;border-radius:20px;border:1px solid var(--line);box-shadow:0 10px 30px -12px rgba(13,99,214,.14);padding:28px 30px;margin-bottom:22px}
        .stepper{display:flex;align-items:center;margin-bottom:26px}.st{display:flex;align-items:center;gap:12px;flex:1}.st-num{width:36px;height:36px;border-radius:50%;display:grid;place-items:center;font-weight:800;background:var(--blue-100);color:var(--blue-800)}.st.active .st-num,.st.done .st-num{background:var(--blue-600);color:white}.st.done .st-num{background:var(--green)}.st-text h4{margin:0;font-size:13.5px;font-weight:800}.st-text p{margin:1px 0 0;font-size:11.5px;color:var(--muted)}.st-line{height:2px;background:var(--line);flex:0 0 70px;margin:0 14px}
        .upload-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px;margin-bottom:24px}.upload-box>label{display:flex;align-items:center;gap:8px;font-weight:800;font-size:13px;color:var(--blue-900);margin-bottom:10px}.upload-box>label i{color:var(--blue-600)}.num{display:inline-grid;place-items:center;width:22px;height:22px;border-radius:50%;background:var(--blue-100);color:var(--blue-800);font-size:11px}
        .drop-zone{position:relative;border:2px dashed rgba(13,99,214,.42);border-radius:14px;background:var(--blue-50);padding:26px 16px;text-align:center;min-height:170px;display:flex;flex-direction:column;align-items:center;justify-content:center;cursor:pointer}.drop-zone:hover,.drop-zone.dragover{border-color:var(--blue-600);background:#e4efff}.drop-zone.has-file{border-style:solid;border-color:var(--green);background:#f0fdf4}.drop-zone input[type=file]{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer;z-index:2}.drop-icon{width:54px;height:54px;border-radius:50%;display:grid;place-items:center;font-size:22px;color:var(--blue-600);background:white;margin-bottom:10px}.has-file .drop-icon{color:white;background:var(--green)}.drop-text{font-size:13.5px;font-weight:800}.drop-hint{font-size:11.5px;color:var(--muted);margin-top:4px}.file-info{display:none;margin-top:10px;font-size:12.5px;font-weight:700;color:#166534;word-break:break-all}.file-info small{display:block;color:var(--muted)}.has-file .file-info{display:block}.has-file .drop-hint{display:none}.btn-clear{position:absolute;top:9px;right:9px;z-index:4;display:none;width:28px;height:28px;border-radius:50%;border:1px solid #fecaca;background:white;color:#dc2626;cursor:pointer}.has-file .btn-clear{display:grid;place-items:center}
        .action-bar{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;padding-top:20px;border-top:1px solid var(--line)}.action-hint{font-size:12.5px;color:var(--muted);display:flex;align-items:center;gap:8px}.action-hint i{color:var(--blue-600)}.btn-primary-custom{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-width:270px;height:52px;padding:0 26px;border:0;border-radius:12px;background:linear-gradient(135deg,#0b4fb3,#3b95ff);color:white;font-weight:800;font-size:15px;cursor:pointer}.btn-primary-custom:disabled{opacity:.55;cursor:not-allowed}.btn-primary-custom.loading{cursor:progress}
        .alert-box{display:flex;align-items:center;gap:10px;padding:12px 16px;border-radius:12px;margin-bottom:20px;font-size:13px;font-weight:600}.alert-err{background:#fef2f2;color:#9f1239;border:1px solid rgba(220,38,38,.25)}.info-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}.info-item{display:flex;gap:12px;padding:14px 16px;border-radius:14px;background:var(--blue-50);border:1px solid var(--line)}.info-item>i{width:34px;height:34px;border-radius:10px;display:grid;place-items:center;background:white;color:var(--blue-600);flex-shrink:0}.info-item h5{margin:0;font-size:12.5px;font-weight:800;color:var(--blue-900)}.info-item p{margin:3px 0 0;font-size:11.5px;color:var(--muted)}
        @media(max-width:768px){.upload-grid,.info-grid{grid-template-columns:1fr}.hero-in{align-items:flex-start}.topbar{padding:12px 16px}}@media(max-width:640px){.st-line{flex-basis:22px;margin:0 8px}.st-text p{display:none}.btn-primary-custom{width:100%}.hero-in{flex-direction:column}.hero{padding:24px}}
    </style>
</head>
<body>
<div class="topbar">
    <span class="brand"><i class="fa-solid fa-file-invoice"></i> Gestion des Factures B2B</span>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('home') }}" class="btn-nav"><i class="fa-solid fa-house"></i> Accueil</a>
        <a href="{{ route('b2b.index') }}" class="btn-nav"><i class="fa-solid fa-building"></i> Espace B2B</a>
        <form action="{{ route('logout') }}" method="POST" class="m-0">@csrf<button type="submit" class="btn-nav btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button></form>
    </div>
</div>

<div class="wrap">
    <div class="hero"><div class="hero-in"><div class="ico"><i class="fa-solid fa-screwdriver-wrench"></i></div><div>
        <h1>Facture B2B SAV</h1>
        <p>Importez les exports <strong>ID RDV</strong> et <strong>SAV B2B</strong> : les données sont fusionnées automatiquement puis la facture Excel est générée.</p>
        <span class="badge-pill"><i class="fa-solid fa-bolt"></i> Téléchargement direct</span>
    </div></div></div>

    <div class="card-custom">
        <div class="stepper">
            <div class="st active" id="st1"><div class="st-num">1</div><div class="st-text"><h4>Importer</h4><p>Les deux fichiers Excel</p></div></div>
            <div class="st-line"></div>
            <div class="st" id="st2"><div class="st-num">2</div><div class="st-text"><h4>Générer</h4><p>Calcul et export Excel</p></div></div>
        </div>

        @if($errors->any())
            <div class="alert-box alert-err"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $errors->first() }}</span></div>
        @endif

        {{-- IMPORTANT : soumission HTML classique pour laisser le navigateur télécharger le XLSX --}}
        <form action="{{ route('b2b.sav.generate') }}" method="POST" enctype="multipart/form-data" id="savForm">
            @csrf
            <input type="hidden" name="download_token" id="downloadToken">
            <div class="upload-grid">
                <div class="upload-box">
                    <label><span class="num">1</span><i class="fa-solid fa-file-excel"></i> Export « ID RDV » <span class="text-danger">*</span></label>
                    <div class="drop-zone" id="drop1">
                        <input type="file" name="intervention" accept=".xlsx,.xls,.csv" required id="file1">
                        <button type="button" class="btn-clear" data-clear="file1" title="Retirer le fichier"><i class="fa-solid fa-xmark"></i></button>
                        <div class="drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div><div class="drop-text">Glissez le fichier ici</div>
                        <div class="drop-hint">ou cliquez pour parcourir · .xlsx, .xls, .csv</div><div class="file-info" id="name1"></div>
                    </div>
                </div>
                <div class="upload-box">
                    <label><span class="num">2</span><i class="fa-solid fa-file-excel"></i> Export « SAV B2B » <span class="text-danger">*</span></label>
                    <div class="drop-zone" id="drop2">
                        <input type="file" name="validation_cr" accept=".xlsx,.xls,.csv" required id="file2">
                        <button type="button" class="btn-clear" data-clear="file2" title="Retirer le fichier"><i class="fa-solid fa-xmark"></i></button>
                        <div class="drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div><div class="drop-text">Glissez le fichier ici</div>
                        <div class="drop-hint">ou cliquez pour parcourir · .xlsx, .xls, .csv</div><div class="file-info" id="name2"></div>
                    </div>
                </div>
            </div>
            <div class="action-bar">
                <div class="action-hint"><i class="fa-solid fa-circle-info"></i><span>Les EP sont reliés par leur numéro. Aucun métrage requis pour le SAV.</span></div>
                <button type="submit" class="btn-primary-custom" id="btnSubmit" disabled><i class="fa-solid fa-wand-magic-sparkles"></i><span>Importer et générer</span></button>
            </div>
        </form>
    </div>

    <div class="info-grid">
        <div class="info-item"><i class="fa-solid fa-link"></i><div><h5>Fusion automatique</h5><p>Les deux exports sont rapprochés par numéro d'EP.</p></div></div>
        <div class="info-item"><i class="fa-solid fa-calculator"></i><div><h5>Calcul des prix</h5><p>Installation, déplacement et règles SAV appliqués.</p></div></div>
        <div class="info-item"><i class="fa-solid fa-file-arrow-down"></i><div><h5>Export Excel</h5><p>Feuilles LIE, WSF et AUTRES téléchargées directement.</p></div></div>
    </div>
</div>

<script>
(function () {
    const form = document.getElementById('savForm');
    const btn = document.getElementById('btnSubmit');
    const btnTxt = btn.querySelector('span');
    const btnIco = btn.querySelector('i');
    const st1 = document.getElementById('st1');
    const st2 = document.getElementById('st2');
    const original = { icon: btnIco.className, text: btnTxt.textContent };

    function formatSize(bytes) {
        if (bytes < 1024) return bytes + ' o';
        if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' Ko';
        return (bytes / 1048576).toFixed(2) + ' Mo';
    }

    function refresh() {
        const ready = document.getElementById('file1').files.length > 0 && document.getElementById('file2').files.length > 0;
        if (!btn.classList.contains('loading')) btn.disabled = !ready;
        st1.classList.toggle('done', ready);
        st1.classList.toggle('active', !ready);
        st2.classList.toggle('active', ready);
    }

    function showFile(input, infoId, zoneId) {
        const info = document.getElementById(infoId);
        const zone = document.getElementById(zoneId);
        if (input.files && input.files.length) {
            const file = input.files[0];
            const name = document.createElement('span');
            name.textContent = file.name;
            info.replaceChildren();
            const check = document.createElement('i');
            check.className = 'fa-solid fa-circle-check';
            const small = document.createElement('small');
            small.textContent = formatSize(file.size);
            info.append(check, document.createTextNode(' '), name, small);
            zone.classList.add('has-file');
        } else {
            info.textContent = '';
            zone.classList.remove('has-file');
        }
        refresh();
    }

    [['file1','name1','drop1'], ['file2','name2','drop2']].forEach(function (item) {
        const input = document.getElementById(item[0]);
        const zone = document.getElementById(item[2]);
        input.addEventListener('change', function () { showFile(input, item[1], item[2]); });
        ['dragenter','dragover'].forEach(function (eventName) {
            zone.addEventListener(eventName, function (event) { event.preventDefault(); event.stopPropagation(); zone.classList.add('dragover'); });
        });
        ['dragleave','drop'].forEach(function (eventName) {
            zone.addEventListener(eventName, function (event) { event.preventDefault(); event.stopPropagation(); zone.classList.remove('dragover'); });
        });
        zone.addEventListener('drop', function (event) {
            if (event.dataTransfer && event.dataTransfer.files.length) {
                try { input.files = event.dataTransfer.files; showFile(input, item[1], item[2]); }
                catch (error) { alert('Veuillez cliquer sur la zone pour sélectionner le fichier.'); }
            }
        });
    });

    document.querySelectorAll('[data-clear]').forEach(function (clearButton) {
        clearButton.addEventListener('click', function (event) {
            event.preventDefault(); event.stopPropagation();
            const input = document.getElementById(clearButton.dataset.clear);
            input.value = '';
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });

    // Remet le bouton à l'état normal
    function resetButton(done) {
        btn.classList.remove('loading');
        btnIco.className = done ? 'fa-solid fa-circle-check' : original.icon;
        btnTxt.textContent = done ? 'Facture téléchargée' : original.text;
        if (done) {
            st2.classList.add('done');
            setTimeout(function () {
                btnIco.className = original.icon;
                btnTxt.textContent = original.text;
                st2.classList.remove('done');
                refresh();
            }, 3000);
        }
        refresh();
    }

    function readCookie(name) {
        return document.cookie.split('; ').some(function (c) { return c.indexOf(name + '=') === 0; });
    }

    function deleteCookie(name) {
        document.cookie = name + '=; Max-Age=0; path=/';
    }

    // Pas de fetch/AJAX : la réponse XLSX arrive directement au navigateur.
    // Un téléchargement ne recharge pas la page : le serveur renvoie un cookie
    // « b2b_dl_<jeton> » et on le surveille pour débloquer le bouton.
    form.addEventListener('submit', function () {
        if (!form.checkValidity()) return;

        const token = Date.now().toString(36) + Math.random().toString(36).slice(2, 10);
        const cookieName = 'b2b_dl_' + token;
        document.getElementById('downloadToken').value = token;

        btn.disabled = true;
        btn.classList.add('loading');
        btnIco.className = 'fa-solid fa-spinner fa-spin';
        btnTxt.textContent = 'Génération en cours...';
        st2.classList.add('active');

        const started = Date.now();
        const timer = setInterval(function () {
            if (readCookie(cookieName)) {
                clearInterval(timer);
                deleteCookie(cookieName);
                resetButton(true);
            } else if (Date.now() - started > 10 * 60 * 1000) {
                // Sécurité : après 10 min, on débloque quand même
                clearInterval(timer);
                resetButton(false);
            }
        }, 500);
    });

    // Retour arrière du navigateur : on ne garde pas un bouton bloqué
    window.addEventListener('pageshow', function () { resetButton(false); });

    refresh();
})();
</script>
</body>
</html>