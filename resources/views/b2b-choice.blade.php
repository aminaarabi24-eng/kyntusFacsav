<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture B2B - {{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --blue-900:#0b2a6f; --blue-800:#0a3d91; --blue-700:#0b4fb3; --blue-600:#0d63d6; --blue-400:#3b95ff;
            --blue-100:#e4efff; --blue-50:#f2f7ff; --ink-900:#0f1f3d; --ink-500:#5a6b8f;
            --line:rgba(13,99,214,.16); --line-strong:rgba(13,99,214,.42);
        }
        * { box-sizing:border-box; }
        html, body {
            min-height:100vh; margin:0; background:#fff; color:var(--ink-900);
            font-family:'Inter','Segoe UI',-apple-system,Tahoma,sans-serif;
            -webkit-font-smoothing:antialiased; overflow-x:hidden;
        }
        body::before {
            content:""; position:fixed; inset:0; z-index:0; pointer-events:none;
            background:
                radial-gradient(circle at 0% 0%, rgba(140,192,255,.45), transparent 45%),
                radial-gradient(circle at 100% 100%, rgba(185,216,255,.5), transparent 45%),
                linear-gradient(rgba(13,99,214,.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(13,99,214,.06) 1px, transparent 1px);
            background-size:auto,auto,56px 56px,56px 56px;
        }

        .wrap { position:relative; z-index:5; max-width:980px; margin:0 auto; padding:56px 20px 80px; text-align:center; }
        .wrap h1 { font-weight:800; font-size:clamp(26px,3.2vw,36px); color:var(--blue-900); margin:0 0 8px; letter-spacing:-.6px; }
        .wrap .sub { color:var(--ink-500); font-size:14.5px; margin-bottom:38px; }

        .choices { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:22px; }
        @media (max-width:720px) { .choices { grid-template-columns:1fr; } }

        .choice {
            position:relative; display:flex; flex-direction:column; align-items:center; gap:14px;
            padding:38px 28px 32px; border-radius:26px; background:#fff; border:1px solid var(--line);
            text-decoration:none; color:inherit; overflow:hidden;
            box-shadow:0 18px 40px -14px rgba(13,99,214,.22);
            transition:transform .3s cubic-bezier(.22,1,.36,1), box-shadow .3s, border-color .3s;
        }
        .choice::before { content:""; position:absolute; left:0; right:0; top:0; height:5px; background:var(--acc); }
        .choice:hover {
            transform:translateY(-6px); border-color:var(--line-strong);
            box-shadow:0 28px 54px -16px rgba(13,99,214,.34); color:inherit;
        }
        .choice .ico {
            width:76px; height:76px; border-radius:22px; display:grid; place-items:center;
            font-size:32px; color:#fff; background:var(--acc);
            box-shadow:0 14px 28px rgba(13,99,214,.3);
        }
        .choice h2 { margin:0; font-size:24px; font-weight:800; color:var(--blue-900); }
        .choice p { margin:0; color:var(--ink-500); font-size:13.5px; line-height:1.5; max-width:300px; }
        .choice .go {
            margin-top:6px; display:inline-flex; align-items:center; gap:8px;
            padding:10px 22px; border-radius:999px; font-weight:700; font-size:13px;
            color:#fff; background:var(--acc);
        }

        /* ========================================= */
        /* COULEURS DES CARTES                       */
        /* ========================================= */
        /* B2B RACC : Bleu France (Foncé, profond) */
        .choice.racc { --acc:linear-gradient(135deg, #002395, #0055A4); }

        /* B2B SAV : Bleu Clair (Océan, lumineux, moderne) */
        .choice.sav  { --acc:linear-gradient(135deg, #0077b6, #48cae4); }
        .choice.sav .ico { box-shadow:0 14px 28px rgba(72,202,228,.3); }
        .choice.sav:hover { box-shadow:0 28px 54px -16px rgba(72,202,228,.35); }

        .choice.disabled { cursor:not-allowed; }
        .choice.disabled:hover { transform:none; border-color:var(--line); box-shadow:0 18px 40px -14px rgba(13,99,214,.22); }
        .soon {
            position:absolute; top:16px; right:16px; font-size:11px; font-weight:800;
            letter-spacing:.5px; padding:4px 12px; border-radius:999px;
            background:#fef3c7; color:#92400e; border:1px solid #fde68a;
        }

        /* ========================================= */
        /* MODE SOMBRE (compatible partials.theme)   */
        /* ========================================= */
        html[data-theme="dark"] body {
            background:var(--d-page);
            color:var(--ink-900);
        }
        html[data-theme="dark"] body::before {
            opacity:.26;
        }
        html[data-theme="dark"] .choice {
            background:var(--d-card);
            border-color:var(--line);
            box-shadow:0 22px 46px -16px rgba(0,0,0,.55);
        }
        html[data-theme="dark"] .choice:hover {
            border-color:var(--line-strong);
            box-shadow:0 30px 58px -18px rgba(0,0,0,.7), 0 0 0 1px rgba(90,150,255,.2);
            color:var(--ink-900);
        }
        html[data-theme="dark"] .choice.sav:hover {
            box-shadow:0 30px 58px -18px rgba(0,0,0,.7), 0 0 24px -8px rgba(72,202,228,.35);
        }
        html[data-theme="dark"] .choice.disabled:hover {
            border-color:var(--line);
            box-shadow:0 22px 46px -16px rgba(0,0,0,.55);
        }
        html[data-theme="dark"] .choice h2 { color:var(--blue-900); }
        html[data-theme="dark"] .choice p  { color:var(--ink-500); }
        html[data-theme="dark"] .soon {
            background:rgba(245,158,11,.16);
            color:#fcd34d;
            border-color:rgba(245,158,11,.4);
        }
    </style>

    @include('partials.theme')
</head>
<body>

@include('partials.navbar', [
    'mode'     => 'b2b',
    'active'   => 'choice',
    'brand'    => 'Gestion des Factures B2B',
    'subtitle' => 'Module B2B',
])

<div class="wrap">
    <h1>Facture B2B</h1>
    <p class="sub">Choisissez le type de facture à traiter</p>

    <div class="choices">
        <!-- CARTE B2B RACC (Bleu France) -->
        <a href="{{ route('b2b.racc') }}" class="choice racc">
            <div class="ico"><i class="fa-solid fa-network-wired"></i></div>
            <h2>B2B RACC</h2>
            <p>Raccordements : import Tecno, code clôture et métrage, puis génération de la facture.</p>
            <span class="go">Ouvrir <i class="fa-solid fa-arrow-right"></i></span>
        </a>

        <!-- CARTE B2B SAV (Bleu Clair / Océan) -->
        @if(Route::has('b2b.sav'))
            <a href="{{ route('b2b.sav') }}" class="choice sav">
                <div class="ico"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                <h2>B2B SAV</h2>
                <p>Interventions SAV : import des exports et génération de la facture.</p>
                <span class="go">Ouvrir <i class="fa-solid fa-arrow-right"></i></span>
            </a>
        @else
            <div class="choice sav disabled" aria-disabled="true">
                <span class="soon">Bientôt</span>
                <div class="ico"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                <h2>B2B SAV</h2>
                <p>Interventions SAV : import des exports et génération de la facture.</p>
            </div>
        @endif
    </div>
</div>

</body>
</html>