{{--
    resources/views/partials/navbar.blade.php
    Barre de navigation autonome (Floating Glass Dock + menu déroulant EP).
    Mode shell fixe intégré : le favicon (onglet) reste fixe sans rechargement,
    et la barre se masque automatiquement sur la page d'Accueil (pas de double barre).
--}}
@php
    if (isset($active) && $active !== '') {
        $navActive = $active;
    } elseif (request()->routeIs('home')) {
        $navActive = 'home';
    } elseif (request()->routeIs('factures.*')) {
        $navActive = 'traitement';
    } elseif (request()->routeIs('archive.*')) {
        $navActive = 'archive';
    } elseif (request()->routeIs('eps.check*')) {
        $navActive = 'eps-check';
    } elseif (request()->routeIs('eps.export*')) {
        $navActive = 'eps-export';
    } elseif (request()->routeIs('eps.enrich*')) {
        $navActive = 'eps-enrich';
    } elseif (request()->routeIs('garanties.*')) {
        $navActive = 'garanties';
    } else {
        $navActive = '';
    }

    $navBrand = $brand ?? config('app.name');
    $navSubtitle = $subtitle ?? 'Plateforme SAV';
    $isToolsActive = in_array($navActive, ['eps-check', 'eps-export', 'eps-enrich'], true);
    $homePath = rtrim((string) (parse_url(route('home'), PHP_URL_PATH) ?: '/'), '/') ?: '/';

    $toolsItems = [
        [
            'key'   => 'eps-check',
            'label' => 'Vérification EP',
            'desc'  => 'Contrôle des écarts et statuts EP',
            'icon'  => 'fa-magnifying-glass-dollar',
            'href'  => route('eps.check'),
        ],
        [
            'key'   => 'eps-export',
            'label' => 'Vérification (Export)',
            'desc'  => 'Contrôle à partir du fichier export',
            'icon'  => 'fa-file-import',
            'href'  => route('eps.export'),
        ],
        [
            'key'   => 'eps-enrich',
            'label' => 'Complétion Contestation',
            'desc'  => 'Enrichissement du fichier contestation',
            'icon'  => 'fa-table-list',
            'href'  => route('eps.enrich'),
        ],
    ];
@endphp

<style>
    /* =========================================================
       NAVBAR AUTONOME — préfixe .sav-nb- (zéro conflit CSS)
       Palette synchronisée avec Accueil & partials/theme.blade.php
    ========================================================= */
    .sav-nb {
        --nb-bg: rgba(255, 255, 255, 0.84);
        --nb-bg-solid: #ffffff;
        --nb-track: rgba(6, 46, 43, 0.045);
        --nb-border: rgba(6, 46, 43, 0.09);
        --nb-border-strong: rgba(13, 148, 136, 0.30);
        --nb-ink: #0b1f1e;
        --nb-muted: #4b6765;
        --nb-subtle: #789391;
        --nb-accent: #0f766e;
        --nb-accent-bright: #0d9488;
        --nb-accent-soft: #e6faf6;
        --nb-active-bg: linear-gradient(135deg, #062e2b 0%, #0f766e 100%);
        --nb-active-shadow: 0 8px 18px -6px rgba(6, 46, 43, 0.42);
        --nb-shadow: 0 10px 30px -18px rgba(6, 46, 43, 0.22);
        --nb-drop-shadow: 0 22px 48px -16px rgba(6, 46, 43, 0.22), 0 0 0 1px rgba(6, 46, 43, 0.06);
        --nb-danger: #dc2626;
        --nb-danger-soft: rgba(220, 38, 38, 0.08);
        --nb-danger-border: rgba(220, 38, 38, 0.24);

        position: sticky;
        top: 0;
        z-index: 1030;
        width: 100%;
        background: var(--nb-bg);
        backdrop-filter: saturate(180%) blur(20px);
        -webkit-backdrop-filter: saturate(180%) blur(20px);
        border-bottom: 1px solid var(--nb-border);
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
        transition: background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .sav-nb.is-shell-top {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
    }

    /* Masquée automatiquement sur l'Accueil (ou page ayant sa propre barre) */
    .sav-nb.is-home-hidden {
        display: none !important;
    }

    html[data-theme="dark"] .sav-nb {
        --nb-bg: rgba(6, 17, 17, 0.86);
        --nb-bg-solid: #0b1a19;
        --nb-track: rgba(255, 255, 255, 0.055);
        --nb-border: rgba(148, 184, 180, 0.14);
        --nb-border-strong: rgba(45, 212, 191, 0.40);
        --nb-ink: #ecfdf5;
        --nb-muted: #a7c2c0;
        --nb-subtle: #6e8c8a;
        --nb-accent: #14b8a6;
        --nb-accent-bright: #2dd4bf;
        --nb-accent-soft: rgba(20, 184, 166, 0.16);
        --nb-active-bg: linear-gradient(135deg, #0c4440 0%, #0f766e 100%);
        --nb-active-shadow: 0 8px 20px -6px rgba(13, 148, 136, 0.45), inset 0 0 0 1px rgba(45, 212, 191, 0.35);
        --nb-shadow: 0 12px 32px -12px rgba(0, 0, 0, 0.65);
        --nb-drop-shadow: 0 24px 52px -14px rgba(0, 0, 0, 0.72), 0 0 0 1px rgba(45, 212, 191, 0.16);
        --nb-danger: #f87171;
        --nb-danger-soft: rgba(248, 113, 113, 0.12);
        --nb-danger-border: rgba(248, 113, 113, 0.30);
    }

    .sav-nb *, .sav-nb *::before, .sav-nb *::after {
        box-sizing: border-box;
    }

    .sav-nb.is-scrolled {
        box-shadow: var(--nb-shadow);
    }

    /* Liseré d'accent discret en haut */
    .sav-nb::before {
        content: "";
        position: absolute;
        inset: 0 0 auto 0;
        height: 2px;
        background: linear-gradient(90deg, #062e2b, #0d9488, #2dd4bf, #0d9488, #062e2b);
        opacity: 0.9;
        pointer-events: none;
    }

    /* Fine barre de chargement sous la navbar pendant le changement de page */
    .sav-nb::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        height: 2px;
        background: linear-gradient(90deg, transparent, #14b8a6, #2dd4bf, transparent);
        background-size: 42% 100%;
        background-repeat: no-repeat;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.15s ease;
    }
    .sav-nb.is-loading::after {
        opacity: 1;
        animation: savNbLoad 0.9s ease-in-out infinite;
    }
    @keyframes savNbLoad {
        0%   { background-position: -45% 0; }
        100% { background-position: 145% 0; }
    }

    .sav-nb-inner {
        max-width: 1340px;
        margin: 0 auto;
        padding: 10px 22px;
        min-height: 64px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    /* ---------- Brand (gauche) ---------- */
    .sav-nb-brand {
        display: inline-flex;
        align-items: center;
        gap: 11px;
        text-decoration: none;
        color: var(--nb-ink);
        flex-shrink: 0;
        transition: opacity 0.2s ease;
    }
    .sav-nb-brand:hover {
        color: var(--nb-ink);
        opacity: 0.92;
    }
    .sav-nb-brand-ico {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        display: grid;
        place-items: center;
        font-size: 15px;
        color: #ffffff;
        background: linear-gradient(135deg, #062e2b 0%, #0d9488 100%);
        box-shadow: 0 8px 18px -6px rgba(13, 148, 136, 0.48);
        transition: transform 0.3s cubic-bezier(.34, 1.56, .64, 1);
    }
    .sav-nb-brand:hover .sav-nb-brand-ico {
        transform: rotate(-6deg) scale(1.05);
    }
    .sav-nb-brand-text {
        display: flex;
        flex-direction: column;
        line-height: 1.12;
    }
    .sav-nb-brand-title {
        font-family: 'Outfit', 'Inter', sans-serif;
        font-weight: 800;
        font-size: 16.5px;
        letter-spacing: -0.3px;
        color: var(--nb-ink);
        white-space: nowrap;
    }
    .sav-nb-brand-sub {
        font-family: 'JetBrains Mono', ui-monospace, monospace;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.9px;
        text-transform: uppercase;
        color: var(--nb-accent-bright);
        margin-top: 2px;
        white-space: nowrap;
    }

    /* ---------- Rail de navigation central (dock unifié) ---------- */
    .sav-nb-dock {
        display: flex;
        align-items: center;
        gap: 3px;
        padding: 4px;
        border-radius: 14px;
        background: var(--nb-track);
        border: 1px solid var(--nb-border);
    }

    .sav-nb-link {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        height: 36px;
        padding: 0 13px;
        border-radius: 10px;
        border: none;
        background: transparent;
        color: var(--nb-muted);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: color 0.2s ease, background-color 0.2s ease, box-shadow 0.25s ease, transform 0.2s ease;
    }
    .sav-nb-link i {
        font-size: 12.5px;
        opacity: 0.85;
        transition: transform 0.22s ease, opacity 0.2s ease, color 0.2s ease;
    }
    .sav-nb-link:hover {
        color: var(--nb-ink);
        background: rgba(255, 255, 255, 0.72);
    }
    html[data-theme="dark"] .sav-nb-link:hover {
        background: rgba(255, 255, 255, 0.08);
    }
    .sav-nb-link:hover i {
        opacity: 1;
        color: var(--nb-accent-bright);
    }
    .sav-nb-link:focus-visible {
        outline: 2px solid var(--nb-accent-bright);
        outline-offset: 2px;
    }

    .sav-nb-link.is-active,
    .sav-nb-link.is-active:hover {
        color: #ffffff;
        background: var(--nb-active-bg);
        box-shadow: var(--nb-active-shadow);
    }
    .sav-nb-link.is-active i,
    .sav-nb-link.is-active:hover i {
        color: #99f6e4;
        opacity: 1;
    }
    html[data-theme="dark"] .sav-nb-link.is-active i {
        color: #5eead4;
    }

    .sav-nb-caret {
        font-size: 10px !important;
        margin-left: 1px;
        transition: transform 0.22s ease;
    }
    .sav-nb-drop.is-open .sav-nb-caret {
        transform: rotate(180deg);
    }

    /* ---------- Menu déroulant (Contrôles & EP) ---------- */
    .sav-nb-drop {
        position: relative;
    }
    .sav-nb-menu {
        position: absolute;
        top: calc(100% + 10px);
        left: 50%;
        width: 288px;
        padding: 8px;
        border-radius: 16px;
        background: var(--nb-bg-solid);
        border: 1px solid var(--nb-border);
        box-shadow: var(--nb-drop-shadow);
        opacity: 0;
        visibility: hidden;
        transform: translateX(-50%) translateY(-6px) scale(0.98);
        transform-origin: top center;
        transition: opacity 0.2s ease, transform 0.22s cubic-bezier(.22, 1, .36, 1), visibility 0.2s ease;
        z-index: 1040;
    }
    .sav-nb-drop.is-open .sav-nb-menu {
        opacity: 1;
        visibility: visible;
        transform: translateX(-50%) translateY(0) scale(1);
    }
    .sav-nb-menu-label {
        padding: 5px 10px 7px;
        font-family: 'JetBrains Mono', ui-monospace, monospace;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.9px;
        text-transform: uppercase;
        color: var(--nb-subtle);
    }
    .sav-nb-menu-item {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 9px 10px;
        border-radius: 11px;
        text-decoration: none;
        color: var(--nb-ink);
        transition: background-color 0.18s ease, transform 0.18s ease;
    }
    .sav-nb-menu-item + .sav-nb-menu-item {
        margin-top: 2px;
    }
    .sav-nb-menu-item:hover {
        background: var(--nb-accent-soft);
        color: var(--nb-ink);
        transform: translateX(2px);
    }
    .sav-nb-menu-item.is-active {
        background: var(--nb-accent-soft);
        box-shadow: inset 0 0 0 1px var(--nb-border-strong);
    }
    .sav-nb-menu-ico {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 10px;
        display: grid;
        place-items: center;
        font-size: 13px;
        color: var(--nb-accent);
        background: var(--nb-track);
        border: 1px solid var(--nb-border);
        transition: all 0.2s ease;
    }
    .sav-nb-menu-item:hover .sav-nb-menu-ico,
    .sav-nb-menu-item.is-active .sav-nb-menu-ico {
        background: var(--nb-active-bg);
        border-color: transparent;
        color: #ffffff;
    }
    .sav-nb-menu-txt {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    .sav-nb-menu-txt strong {
        font-size: 13px;
        font-weight: 700;
        line-height: 1.2;
        color: var(--nb-ink);
    }
    .sav-nb-menu-txt small {
        font-size: 11.2px;
        font-weight: 500;
        color: var(--nb-subtle);
        margin-top: 2px;
        line-height: 1.25;
    }

    /* ---------- Actions (droite) ---------- */
    .sav-nb-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }
    .sav-nb-sep {
        width: 1px;
        height: 22px;
        background: var(--nb-border);
        margin: 0 2px;
    }

    .sav-nb .sav-nb-icon-btn,
    .sav-nb .theme-toggle {
        width: 36px;
        height: 36px;
        padding: 0;
        border-radius: 10px;
        border: 1px solid var(--nb-border);
        background: var(--nb-bg-solid);
        color: var(--nb-accent-bright);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13.5px;
        cursor: pointer;
        box-shadow: none;
        transition: all 0.22s cubic-bezier(.34, 1.56, .64, 1);
    }
    .sav-nb .sav-nb-icon-btn:hover,
    .sav-nb .theme-toggle:hover {
        background: var(--nb-accent-soft);
        border-color: var(--nb-border-strong);
        color: var(--nb-ink);
        transform: translateY(-1px) rotate(-10deg);
    }
    html[data-theme="dark"] .sav-nb .theme-toggle {
        background: var(--nb-bg-solid);
        color: #fbbf24;
    }
    html[data-theme="dark"] .sav-nb .theme-toggle:hover {
        background: var(--nb-accent-soft);
        border-color: var(--nb-border-strong);
        color: #fde68a;
    }

    .sav-nb-logout {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        height: 36px;
        padding: 0 13px;
        border-radius: 10px;
        border: 1px solid var(--nb-border);
        background: transparent;
        color: var(--nb-muted);
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.22s ease;
    }
    .sav-nb-logout i {
        font-size: 12.5px;
        color: var(--nb-danger);
        transition: transform 0.22s ease, color 0.2s ease;
    }
    .sav-nb-logout:hover {
        background: var(--nb-danger-soft);
        border-color: var(--nb-danger-border);
        color: var(--nb-danger);
    }
    .sav-nb-logout:hover i {
        transform: translateX(2px);
    }

    /* Burger mobile (masqué sur desktop — spécificité alignée) */
    .sav-nb .sav-nb-burger {
        display: none;
    }
    .sav-nb .sav-nb-burger:hover {
        transform: translateY(-1px) !important;
    }

    /* ---------- Tiroir mobile ---------- */
    .sav-nb-mobile {
        display: none;
        padding: 6px 16px 16px;
        border-top: 1px solid var(--nb-border);
        background: var(--nb-bg-solid);
    }
    .sav-nb.is-mobile-open .sav-nb-mobile {
        display: block;
        animation: savNbSlide 0.22s cubic-bezier(.22, 1, .36, 1);
    }
    @keyframes savNbSlide {
        from { opacity: 0; transform: translateY(-6px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .sav-nb-mobile-group + .sav-nb-mobile-group {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid var(--nb-border);
    }
    .sav-nb-mobile-title {
        font-family: 'JetBrains Mono', ui-monospace, monospace;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.9px;
        text-transform: uppercase;
        color: var(--nb-subtle);
        padding: 0 8px 6px;
    }
    .sav-nb-mobile-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 11px;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--nb-muted);
        transition: background-color 0.18s ease, color 0.18s ease;
    }
    .sav-nb-mobile-link i {
        width: 18px;
        text-align: center;
        font-size: 13px;
    }
    .sav-nb-mobile-link:hover {
        background: var(--nb-accent-soft);
        color: var(--nb-ink);
    }
    .sav-nb-mobile-link.is-active {
        background: var(--nb-active-bg);
        color: #ffffff;
        box-shadow: var(--nb-active-shadow);
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 1060px) {
        .sav-nb-dock,
        .sav-nb-sep {
            display: none;
        }
        .sav-nb .sav-nb-burger {
            display: inline-flex;
        }
    }
    @media (max-width: 600px) {
        .sav-nb-inner {
            padding: 9px 14px;
            min-height: 58px;
        }
        .sav-nb-brand-sub,
        .sav-nb-logout span {
            display: none;
        }
        .sav-nb-logout {
            width: 36px;
            padding: 0;
            justify-content: center;
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .sav-nb, .sav-nb *, .sav-nb *::before, .sav-nb *::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<header class="sav-nb {{ $navActive === 'home' ? 'is-home-hidden' : '' }}" id="savNavbar" data-nav-active="{{ $navActive }}">
    <div class="sav-nb-inner">
        {{-- Identité (ancien logo teal restauré) --}}
        <a href="{{ route('home') }}" class="sav-nb-brand" title="Retour à l'accueil">
            <span class="sav-nb-brand-ico" aria-hidden="true">
                <i class="fa-solid fa-layer-group"></i>
            </span>
            <span class="sav-nb-brand-text">
                <span class="sav-nb-brand-title">{{ $navBrand }}</span>
                <span class="sav-nb-brand-sub">{{ $navSubtitle }}</span>
            </span>
        </a>

        {{-- Navigation centrale unifiée --}}
        <nav class="sav-nb-dock" aria-label="Navigation principale">
            <a href="{{ route('home') }}"
               data-nav-key="home"
               class="sav-nb-link {{ $navActive === 'home' ? 'is-active' : '' }}"
               @if($navActive === 'home') aria-current="page" @endif>
                <i class="fa-solid fa-house"></i>
                <span>Accueil</span>
            </a>

            <a href="{{ route('factures.index') }}"
               data-nav-key="traitement"
               class="sav-nb-link {{ $navActive === 'traitement' ? 'is-active' : '' }}"
               @if($navActive === 'traitement') aria-current="page" @endif>
                <i class="fa-solid fa-file-invoice-dollar"></i>
                <span>Traitement</span>
            </a>

            <a href="{{ route('archive.index') }}"
               data-nav-key="archive"
               class="sav-nb-link {{ $navActive === 'archive' ? 'is-active' : '' }}"
               @if($navActive === 'archive') aria-current="page" @endif>
                <i class="fa-solid fa-box-archive"></i>
                <span>Archive</span>
            </a>

            {{-- Groupe déroulant : Vérification EP / Export / Complétion Contestation --}}
            <div class="sav-nb-drop" data-sav-drop>
                <button type="button"
                        data-nav-key="tools-btn"
                        class="sav-nb-link {{ $isToolsActive ? 'is-active' : '' }}"
                        data-sav-drop-btn
                        aria-haspopup="menu"
                        aria-expanded="false">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span>Contrôles &amp; EP</span>
                    <i class="fa-solid fa-chevron-down sav-nb-caret"></i>
                </button>

                <div class="sav-nb-menu" role="menu">
                    <div class="sav-nb-menu-label">Vérifications &amp; contestations</div>
                    @foreach($toolsItems as $item)
                        <a href="{{ $item['href'] }}"
                           data-nav-key="{{ $item['key'] }}"
                           role="menuitem"
                           class="sav-nb-menu-item {{ $navActive === $item['key'] ? 'is-active' : '' }}"
                           @if($navActive === $item['key']) aria-current="page" @endif>
                            <span class="sav-nb-menu-ico">
                                <i class="fa-solid {{ $item['icon'] }}"></i>
                            </span>
                            <span class="sav-nb-menu-txt">
                                <strong>{{ $item['label'] }}</strong>
                                <small>{{ $item['desc'] }}</small>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            <a href="{{ route('garanties.index') }}"
               data-nav-key="garanties"
               class="sav-nb-link {{ $navActive === 'garanties' ? 'is-active' : '' }}"
               @if($navActive === 'garanties') aria-current="page" @endif>
                <i class="fa-solid fa-shield-halved"></i>
                <span>Garanties</span>
            </a>
        </nav>

        {{-- Utilitaires (droite) --}}
        <div class="sav-nb-actions">
            <button type="button"
                    class="theme-toggle"
                    data-theme-toggle
                    title="Mode sombre / clair"
                    aria-label="Changer de thème">
                <i class="fa-solid fa-moon"></i>
            </button>

            <span class="sav-nb-sep" aria-hidden="true"></span>

            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="sav-nb-logout" title="Déconnexion" aria-label="Déconnexion">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Déconnexion</span>
                </button>
            </form>

            <button type="button"
                    class="sav-nb-icon-btn sav-nb-burger"
                    data-sav-burger
                    aria-expanded="false"
                    aria-controls="savNbMobileMenu"
                    aria-label="Ouvrir le menu">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </div>

    {{-- Menu mobile / tablette --}}
    <div class="sav-nb-mobile" id="savNbMobileMenu">
        <div class="sav-nb-mobile-group">
            <div class="sav-nb-mobile-title">Navigation</div>
            <a href="{{ route('home') }}" data-nav-key="home" class="sav-nb-mobile-link {{ $navActive === 'home' ? 'is-active' : '' }}">
                <i class="fa-solid fa-house"></i> Accueil
            </a>
            <a href="{{ route('factures.index') }}" data-nav-key="traitement" class="sav-nb-mobile-link {{ $navActive === 'traitement' ? 'is-active' : '' }}">
                <i class="fa-solid fa-file-invoice-dollar"></i> Traitement
            </a>
            <a href="{{ route('archive.index') }}" data-nav-key="archive" class="sav-nb-mobile-link {{ $navActive === 'archive' ? 'is-active' : '' }}">
                <i class="fa-solid fa-box-archive"></i> Archive
            </a>
            <a href="{{ route('garanties.index') }}" data-nav-key="garanties" class="sav-nb-mobile-link {{ $navActive === 'garanties' ? 'is-active' : '' }}">
                <i class="fa-solid fa-shield-halved"></i> Garanties
            </a>
        </div>

        <div class="sav-nb-mobile-group">
            <div class="sav-nb-mobile-title">Contrôles &amp; contestations</div>
            @foreach($toolsItems as $item)
                <a href="{{ $item['href'] }}" data-nav-key="{{ $item['key'] }}" class="sav-nb-mobile-link {{ $navActive === $item['key'] ? 'is-active' : '' }}">
                    <i class="fa-solid {{ $item['icon'] }}"></i> {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</header>

<script>
    (function () {
        var nav = document.getElementById('savNavbar');
        if (!nav || nav.dataset.nbInit === '1') return;
        nav.dataset.nbInit = '1';

        /* Si cette page est chargée dans le panneau interne, on ne lance pas de shell */
        var inFrame = false;
        try {
            inFrame = (window.self !== window.top && window.name === 'savAppFrame');
        } catch (e) {}
        if (inFrame) return;

        var homePath = (@json($homePath) || '/').replace(/\/+$/, '') || '/';

        /* Ombre douce au scroll */
        function onScroll() {
            nav.classList.toggle('is-scrolled', window.scrollY > 8);
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        /* Menu déroulant Contrôles & EP */
        var drop = nav.querySelector('[data-sav-drop]');
        var dropBtn = nav.querySelector('[data-sav-drop-btn]');

        function setDrop(open) {
            if (!drop || !dropBtn) return;
            drop.classList.toggle('is-open', open);
            dropBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        if (drop && dropBtn) {
            dropBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                setDrop(!drop.classList.contains('is-open'));
            });
        }

        /* Tiroir mobile */
        var burger = nav.querySelector('[data-sav-burger]');
        function setMobile(open) {
            if (!burger) return;
            nav.classList.toggle('is-mobile-open', open);
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
            var ico = burger.querySelector('i');
            if (ico) ico.className = open ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
        }
        if (burger) {
            burger.addEventListener('click', function (e) {
                e.stopPropagation();
                setMobile(!nav.classList.contains('is-mobile-open'));
            });
        }

        /* Fermeture au clic extérieur & touche Échap */
        document.addEventListener('click', function (e) {
            if (drop && !drop.contains(e.target)) setDrop(false);
            if (!nav.contains(e.target)) setMobile(false);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                setDrop(false);
                setMobile(false);
            }
        });

        /* =========================================================
           SHELL PERSISTANT : favicon fixe + masquage automatique
           de cette barre sur l'Accueil (pas de double navbar)
        ========================================================= */
        var frame = null;
        var shellReady = false;
        var shellNav = false;
        var fromPopState = false;
        var loadTimer = null;

        function setLoading(on) {
            if (loadTimer) { clearTimeout(loadTimer); loadTimer = null; }
            nav.classList.toggle('is-loading', !!on);
            if (on) {
                loadTimer = setTimeout(function () {
                    nav.classList.remove('is-loading');
                }, 4000);
            }
        }

        function syncFrameBounds() {
            if (!frame) return;
            var hidden = nav.classList.contains('is-home-hidden');
            var h = hidden ? 0 : (nav.offsetHeight || 64);
            frame.style.top = h + 'px';
            frame.style.height = Math.max(0, window.innerHeight - h) + 'px';
        }

        function setActiveByKeys(activeKeys) {
            var els = nav.querySelectorAll('[data-nav-key]');
            for (var i = 0; i < els.length; i++) {
                var el = els[i];
                var k = el.getAttribute('data-nav-key');
                var on = !!activeKeys[k];
                el.classList.toggle('is-active', on);
                if (el.tagName === 'A') {
                    if (on) el.setAttribute('aria-current', 'page');
                    else el.removeAttribute('aria-current');
                }
            }
        }

        function highlightClickedLink(a) {
            if (!a || !nav.contains(a)) return;
            var k = a.getAttribute('data-nav-key');
            if (!k) return;
            var map = {};
            map[k] = true;
            if (a.closest('[data-sav-drop]')) map['tools-btn'] = true;
            setActiveByKeys(map);
        }

        function syncActiveFromFrame(frameDoc) {
            var innerNav = frameDoc.getElementById('savNavbar');
            if (!innerNav) return;
            var map = {};
            var actives = innerNav.querySelectorAll('.is-active[data-nav-key]');
            for (var i = 0; i < actives.length; i++) {
                map[actives[i].getAttribute('data-nav-key')] = true;
            }
            setActiveByKeys(map);
        }

        function syncThemeFromStorage() {
            try {
                var dark = localStorage.getItem('sav_theme') === 'dark';
                var root = document.documentElement;
                if (dark) {
                    root.setAttribute('data-theme', 'dark');
                    root.setAttribute('data-bs-theme', 'dark');
                } else {
                    root.removeAttribute('data-theme');
                    root.removeAttribute('data-bs-theme');
                }
                var ico = nav.querySelector('[data-theme-toggle] i');
                if (ico) ico.className = dark ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
            } catch (e) {}
        }

        function syncThemeToFrame(frameDoc) {
            try {
                var fRoot = frameDoc.documentElement;
                if (document.documentElement.getAttribute('data-theme') === 'dark') {
                    fRoot.setAttribute('data-theme', 'dark');
                    fRoot.setAttribute('data-bs-theme', 'dark');
                } else {
                    fRoot.removeAttribute('data-theme');
                    fRoot.removeAttribute('data-bs-theme');
                }
            } catch (e) {}
        }

        function shouldInterceptLink(a, evt, baseUrl) {
            if (!a || evt.defaultPrevented) return false;
            if (evt.button !== 0 || evt.metaKey || evt.ctrlKey || evt.shiftKey || evt.altKey) return false;
            if (a.hasAttribute('download') || a.hasAttribute('data-no-shell')) return false;
            if (a.hasAttribute('data-bs-toggle') || a.hasAttribute('data-toggle')) return false;
            if (a.target && a.target !== '_self') return false;

            var rawHref = a.getAttribute('href');
            if (!rawHref || rawHref.charAt(0) === '#') return false;
            if (/^(mailto:|tel:|javascript:)/i.test(rawHref)) return false;

            var u, cur;
            try {
                cur = new URL(baseUrl, window.location.href);
                u = new URL(a.href, baseUrl);
            } catch (e) {
                return false;
            }
            if (u.origin !== window.location.origin) return false;
            if (u.pathname === cur.pathname && u.search === cur.search && u.hash) return false;
            if (/\.(xlsx|xls|csv|zip|rar|pdf|png|jpe?g|svg|docx?|txt)(\?|$)/i.test(u.pathname)) return false;
            if (/\/(logout|download|telecharg)/i.test(u.pathname)) return false;

            return true;
        }

        function onFrameLoad() {
            setLoading(false);
            if (!frame) return;

            var frameUrl = '';
            var frameDoc = null;
            try {
                frameUrl = frame.contentWindow.location.href;
                frameDoc = frame.contentDocument;
            } catch (e) {
                return;
            }
            if (!frameUrl || frameUrl === 'about:blank' || !frameDoc || !frameDoc.body) return;

            var fPath = '';
            try { fPath = frame.contentWindow.location.pathname || ''; } catch (e) {}
            var innerNav = frameDoc.getElementById('savNavbar');

            /* Si la session expire ou redirige vers /login, on sort du shell */
            var isLogin = /\/login\/?$/i.test(fPath) || (frameDoc.querySelector('input[type="password"]') && !innerNav);
            if (isLogin) {
                window.location.href = frameUrl;
                return;
            }

            /* Première ouverture : on retire l'ancien contenu sans flash */
            frame.style.opacity = '1';
            frame.style.pointerEvents = 'auto';
            if (!shellReady) {
                shellReady = true;
                var children = Array.prototype.slice.call(document.body.children);
                for (var i = 0; i < children.length; i++) {
                    var ch = children[i];
                    if (ch === nav || ch === frame) continue;
                    if (ch.tagName === 'SCRIPT' || ch.tagName === 'STYLE' || ch.tagName === 'LINK') continue;
                    ch.parentNode.removeChild(ch);
                }
                document.documentElement.style.overflow = 'hidden';
                document.body.style.overflow = 'hidden';
                document.body.style.paddingTop = '0';
            }

            /* Masque cette barre sur l'Accueil (ou toute page sans #savNavbar) */
            var normPath = (fPath || '/').replace(/\/+$/, '') || '/';
            var isHome = (normPath === homePath) || (innerNav && innerNav.getAttribute('data-nav-active') === 'home');
            var hideNav = isHome || !innerNav;
            nav.classList.toggle('is-home-hidden', hideNav);
            if (hideNav) nav.classList.remove('is-scrolled');

            syncFrameBounds();
            if (frameDoc.title) document.title = frameDoc.title;
            syncThemeFromStorage();
            syncThemeToFrame(frameDoc);
            if (!hideNav) syncActiveFromFrame(frameDoc);

            /* Ombre navbar au scroll du panneau interne */
            function onFrameScroll() {
                if (nav.classList.contains('is-home-hidden')) return;
                try {
                    nav.classList.toggle('is-scrolled', (frame.contentWindow.scrollY || 0) > 8);
                } catch (e) {}
            }
            onFrameScroll();
            frame.contentWindow.addEventListener('scroll', onFrameScroll, { passive: true });

            /* Fermeture du dropdown + interception des liens internes */
            frameDoc.addEventListener('click', function (e) {
                setDrop(false);
                setMobile(false);
                var t = e.target;
                if (!t || !t.closest) return;
                var a = t.closest('a');
                if (!shouldInterceptLink(a, e, frameUrl)) return;
                e.preventDefault();
                navigate(a.href, false, a);
            });
            /* Sort proprement du frame lors d'un clic sur Déconnexion depuis l'Accueil */
            frameDoc.addEventListener('submit', function (e) {
                var form = e.target;
                if (form && form.action && /\/logout(\?|$)/i.test(form.action)) {
                    form.target = '_top';
                }
            });
            frameDoc.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    setDrop(false);
                    setMobile(false);
                }
            });

            /* Synchronise la barre d'adresse */
            try {
                if (shellNav && !fromPopState) {
                    if (frameUrl !== window.location.href) {
                        history.pushState({ savUrl: frameUrl }, '', frameUrl);
                    }
                } else if (!shellNav && frameUrl !== window.location.href) {
                    history.replaceState({ savUrl: frameUrl }, '', frameUrl);
                }
            } catch (e) {}

            shellNav = false;
            fromPopState = false;
        }

        function ensureFrame() {
            if (frame) return;
            try {
                history.replaceState({ savUrl: window.location.href }, '', window.location.href);
            } catch (e) {}

            var h = nav.classList.contains('is-home-hidden') ? 0 : (nav.offsetHeight || 64);
            document.body.style.paddingTop = h + 'px';
            nav.classList.add('is-shell-top');

            frame = document.createElement('iframe');
            frame.id = 'savAppFrame';
            frame.name = 'savAppFrame';
            frame.title = document.title || 'PiloteFact';
            frame.style.position = 'fixed';
            frame.style.left = '0';
            frame.style.right = '0';
            frame.style.bottom = '0';
            frame.style.width = '100%';
            frame.style.border = '0';
            frame.style.margin = '0';
            frame.style.padding = '0';
            frame.style.background = 'transparent';
            frame.style.opacity = '0';
            frame.style.pointerEvents = 'none';
            frame.style.zIndex = '1000';
            frame.style.transition = 'opacity 0.14s ease';

            frame.addEventListener('load', onFrameLoad);
            document.body.appendChild(frame);
            syncFrameBounds();

            window.addEventListener('resize', syncFrameBounds);
            if (typeof ResizeObserver !== 'undefined') {
                try { new ResizeObserver(syncFrameBounds).observe(nav); } catch (e) {}
            }
        }

        function navigate(url, isPopState, clickedEl) {
            setDrop(false);
            setMobile(false);
            if (!isPopState && clickedEl) highlightClickedLink(clickedEl);

            ensureFrame();
            setLoading(true);
            shellNav = true;
            fromPopState = !!isPopState;

            try {
                frame.contentWindow.location.replace(url);
            } catch (e) {
                frame.src = url;
            }
        }

        /* Intercepte tous les liens internes (navbar + cartes de la page initiale) */
        document.addEventListener('click', function (e) {
            var t = e.target;
            if (!t || !t.closest) return;
            var a = t.closest('a');
            if (!shouldInterceptLink(a, e, window.location.href)) return;
            e.preventDefault();
            navigate(a.href, false, a);
        });

        /* Boutons Précédent / Suivant du navigateur */
        window.addEventListener('popstate', function (e) {
            if (!frame) return;
            var target = (e.state && e.state.savUrl) ? e.state.savUrl : window.location.href;
            navigate(target, true, null);
        });
    })();
</script>