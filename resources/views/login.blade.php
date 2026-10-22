<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion - System Facturation</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- FontAwesome Icons -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    <style>

        /* =====================================================
           PALETTE : fond blanc + accents bleus
        ===================================================== */

        :root {
            --blue-900: #0b2a6f;
            --blue-800: #0a3d91;
            --blue-700: #0b4fb3;
            --blue-600: #0d63d6;
            --blue-500: #1a7af0;
            --blue-400: #3b95ff;
            --blue-300: #7cb8ff;
            --blue-100: #e4efff;
            --blue-50:  #f2f7ff;

            --ink-900: #0f1f3d;
            --ink-700: #34466b;
            --ink-500: #5a6b8f;
            --ink-400: #66779a;

            --line:        rgba(13, 99, 214, 0.16);
            --line-strong: rgba(13, 99, 214, 0.42);
        }

        * {
            box-sizing: border-box;
        }

        [hidden] {
            display: none !important;
        }

        html {
            scroll-behavior: smooth;
        }

        html, body {
            min-height: 100vh;
            background: #ffffff;
            color: var(--ink-900);
            font-family: 'Inter', 'Segoe UI', -apple-system, Tahoma, sans-serif;
            position: relative;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }


        /* =====================================================
           FOND ANIMÉ
        ===================================================== */

        .aurora {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .aurora::before,
        .aurora::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            filter: blur(110px);
            opacity: 0.38;
        }

        .aurora::before {
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, #8cc0ff, transparent 70%);
            top: -250px;
            left: -250px;
            animation: aurora1 18s ease-in-out infinite alternate;
        }

        .aurora::after {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, #b9d8ff, transparent 70%);
            bottom: -200px;
            right: -200px;
            animation: aurora2 22s ease-in-out infinite alternate;
        }

        @keyframes aurora1 {
            0%   { transform: translate(0, 0) scale(1); }
            50%  { transform: translate(200px, 150px) scale(1.2); }
            100% { transform: translate(100px, 300px) scale(0.9); }
        }

        @keyframes aurora2 {
            0%   { transform: translate(0, 0) scale(1); }
            50%  { transform: translate(-180px, -120px) scale(1.15); }
            100% { transform: translate(-80px, -250px) scale(0.95); }
        }

        .grid-overlay {
            position: fixed;
            inset: 0;
            z-index: 1;
            pointer-events: none;

            background-image:
                linear-gradient(rgba(13, 99, 214, 0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(13, 99, 214, 0.07) 1px, transparent 1px);

            background-size: 60px 60px;

            mask-image: radial-gradient(circle at 50% 50%, black 30%, transparent 80%);
            -webkit-mask-image: radial-gradient(circle at 50% 50%, black 30%, transparent 80%);
        }

        .background-circles {
            position: fixed;
            inset: 0;
            overflow: hidden;
            z-index: 2;
            pointer-events: none;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: var(--blue-400);
            box-shadow:
                0 0 10px rgba(59, 149, 255, 0.55),
                0 0 22px rgba(59, 149, 255, 0.25);
            animation: floatCircle linear infinite;
        }

        .circle:nth-child(1)  { width: 6px;  height: 6px;  left: 8%;  top: 20%; animation-duration: 12s; animation-delay: -3s;  }
        .circle:nth-child(2)  { width: 4px;  height: 4px;  left: 18%; top: 75%; animation-duration: 17s; animation-delay: -8s;  }
        .circle:nth-child(3)  { width: 8px;  height: 8px;  left: 28%; top: 15%; animation-duration: 20s; animation-delay: -10s; }
        .circle:nth-child(4)  { width: 5px;  height: 5px;  left: 38%; top: 85%; animation-duration: 14s; animation-delay: -5s;  }
        .circle:nth-child(5)  { width: 6px;  height: 6px;  left: 48%; top: 10%; animation-duration: 18s; animation-delay: -7s;  }
        .circle:nth-child(6)  { width: 4px;  height: 4px;  left: 58%; top: 80%; animation-duration: 15s; animation-delay: -4s;  }
        .circle:nth-child(7)  { width: 7px;  height: 7px;  left: 68%; top: 25%; animation-duration: 22s; animation-delay: -12s; }
        .circle:nth-child(8)  { width: 5px;  height: 5px;  left: 78%; top: 70%; animation-duration: 16s; animation-delay: -6s;  }
        .circle:nth-child(9)  { width: 9px;  height: 9px;  left: 88%; top: 15%; animation-duration: 19s; animation-delay: -9s;  }
        .circle:nth-child(10) { width: 4px;  height: 4px;  left: 93%; top: 85%; animation-duration: 13s; animation-delay: -2s;  }

        @keyframes floatCircle {
            0%   { transform: translate(0, 0) scale(1);            opacity: 0.2; }
            25%  { transform: translate(60px, -80px) scale(1.3);   opacity: 0.7; }
            50%  { transform: translate(-40px, -150px) scale(0.8); opacity: 0.35; }
            75%  { transform: translate(90px, -60px) scale(1.2);   opacity: 0.6; }
            100% { transform: translate(0, 0) scale(1);            opacity: 0.2; }
        }


        
.hero-icon {
            position: relative;

            width: 68px;
            height: 68px;
            margin: 0 auto 16px;

            border-radius: 22px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 28px;
            color: #ffffff;

            background: linear-gradient(135deg, var(--blue-700), var(--blue-400));

            box-shadow:
                0 14px 30px rgba(13, 99, 214, 0.35),
                0 0 0 6px rgba(26, 122, 240, 0.10);
        }

        .hero-icon::after {
            content: "";
            position: absolute;
            inset: -10px;
            border-radius: 28px;
            border: 1.5px solid rgba(26, 122, 240, 0.3);
            animation: ring 3s ease-out infinite;
        }

        @keyframes ring {
            0%   { transform: scale(0.92); opacity: 0.9; }
            100% { transform: scale(1.25); opacity: 0; }
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .login-card {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 460px;
            padding: 42px 42px 30px;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid var(--line);
            box-shadow: 0 30px 70px rgba(13, 79, 179, 0.16), 0 0 0 1px rgba(255,255,255,0.8) inset;
            overflow: hidden;
            animation: riseIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .login-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--blue-700), var(--blue-400), var(--blue-700));
            background-size: 200% 100%;
            animation: shimmer 6s linear infinite;
        }

        @keyframes shimmer { from { background-position: 0% 0; } to { background-position: 200% 0; } }
        @keyframes riseIn {
            from { opacity: 0; transform: translateY(24px) scale(0.985); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        .login-title {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.4px;
            text-align: center;
            margin-bottom: 8px;
            background: linear-gradient(135deg, var(--blue-900), var(--blue-600));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .login-subtitle {
            font-size: 13px;
            color: var(--ink-500);
            text-align: center;
            line-height: 1.6;
            margin-bottom: 26px;
        }

        .secure-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            margin-bottom: 6px;
            border-radius: 50px;
            background: var(--blue-50);
            border: 1px solid var(--line);
            color: var(--blue-700);
            font-size: 11.5px;
            font-weight: 600;
        }

        .form-label {
            color: var(--ink-700);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
            display: block;
        }

        .input-wrapper { position: relative; }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 15px;
            color: var(--ink-400);
            z-index: 3;
            pointer-events: none;
            transition: color 0.25s;
        }

        .input-wrapper:focus-within .input-icon { color: var(--blue-600); }

        .form-control {
            height: 52px;
            border-radius: 14px;
            border: 1.5px solid var(--line);
            background: var(--blue-50);
            padding-left: 46px;
            padding-right: 46px;
            font-size: 14px;
            color: var(--ink-900);
            transition: all 0.25s ease;
            outline: none;
        }

        .form-control::placeholder { color: #8d9bb8; opacity: 1; }

        .form-control:focus {
            border-color: var(--blue-500);
            background: #ffffff;
            color: var(--ink-900);
            box-shadow: 0 0 0 4px rgba(26, 122, 240, 0.16);
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 32px;
            height: 32px;
            border: none;
            background: transparent;
            color: var(--ink-400);
            border-radius: 8px;
            cursor: pointer;
            z-index: 5;
            transition: 0.25s;
        }

        .password-toggle:hover { color: var(--blue-600); background: var(--blue-100); }

        .login-button {
            height: 52px;
            width: 100%;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, var(--blue-700) 0%, var(--blue-500) 50%, var(--blue-400) 100%);
            background-size: 200% 200%;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.3px;
            box-shadow: 0 12px 26px rgba(13, 99, 214, 0.36), 0 0 0 1px rgba(255,255,255,0.25) inset;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .login-button::after {
            content: "";
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: 0.6s;
        }

        .login-button:hover {
            transform: translateY(-2px);
            background-position: 100% 50%;
            box-shadow: 0 18px 34px rgba(13, 99, 214, 0.46);
        }

        .login-button:hover::after { left: 100%; }
        .login-button:active { transform: translateY(0); }

        .footer {
            margin-top: 26px;
            padding-top: 18px;
            text-align: center;
            font-size: 11px;
            line-height: 1.7;
            color: var(--ink-400);
            border-top: 1px solid var(--line);
        }

        .alert-modern {
            border-radius: 14px;
            font-size: 12.5px;
            padding: 12px 16px;
            margin-bottom: 20px;
            border: 1px solid rgba(220, 38, 38, 0.3);
            background: #fef2f2;
            color: #b91c1c;
        }

        @media (max-width: 550px) {
            .login-card { padding: 32px 22px 24px; border-radius: 22px; }
            .login-title { font-size: 21px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }

    </style>

</head>


<body>

    <div class="aurora"></div>
    <div class="grid-overlay"></div>

    <div class="background-circles">
        <span class="circle"></span><span class="circle"></span><span class="circle"></span>
        <span class="circle"></span><span class="circle"></span><span class="circle"></span>
        <span class="circle"></span><span class="circle"></span><span class="circle"></span>
        <span class="circle"></span>
    </div>


    <div class="login-card">

        <div class="text-center">

            <div class="hero-icon">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>

            <h3 class="login-title">Gestion des Factures SAV</h3>

            <span class="secure-pill">
                <i class="fa-solid fa-lock"></i> Espace sécurisé
            </span>

            <p class="login-subtitle">
                Connectez-vous pour accéder au système
            </p>

        </div>


        @if(session('error'))
            <div class="alert alert-modern alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif


        <form action="{{ route('login.submit') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label for="username" class="form-label">Nom d'utilisateur</label>

                <div class="input-wrapper">
                    <input
                        type="text"
                        name="username"
                        id="username"
                        class="form-control"
                        placeholder="Entrez votre nom d'utilisateur"
                        required
                        autofocus
                    >
                    <i class="fa-solid fa-user input-icon"></i>
                </div>
            </div>


            <div class="mb-4">
                <label for="password" class="form-label">Mot de passe / Code</label>

                <div class="input-wrapper">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="••••••••"
                        required
                    >
                    <i class="fa-solid fa-lock input-icon"></i>

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword()"
                        aria-label="Afficher le mot de passe"
                    >
                        <i class="fa-solid fa-eye" id="eye-icon"></i>
                    </button>
                </div>
            </div>


            <div class="d-grid">
                <button type="submit" class="login-button">
                    <i class="fa-solid fa-right-to-bracket me-2"></i>
                    Se connecter
                </button>
            </div>

        </form>


        <div class="footer">
            © 2026 Gestion des Factures SAV<br>
            Tous droits réservés
        </div>

    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Show / Hide password -->
    <script>
        function togglePassword() {
            const password = document.getElementById("password");
            const icon = document.getElementById("eye-icon");

            if (password.type === "password") {
                password.type = "text";
                icon.className = "fa-solid fa-eye-slash";
            } else {
                password.type = "password";
                icon.className = "fa-solid fa-eye";
            }
        }
    </script>

</body>

</html>