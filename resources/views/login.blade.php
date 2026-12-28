<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion - System Facturation</title>
    @include('partials.favicon')
    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <style>

        :root {
            --blue-900: #0b3d91;
            --blue-700: #1250c4;
            --blue-600: #1a63d8;
            --blue-500: #2f7cf0;
            --blue-100: #e3eeff;
            --blue-50:  #f2f7ff;
            --text:     #1e293b;
            --muted:    #64748b;
            --border:   #dbe5f3;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        /* =====================================================
           BACKGROUND CLAIR (même thème que le Tableau de Bord)
        ===================================================== */

        body {
            min-height: 100vh;

            display: flex;
            align-items: center;
            justify-content: center;

            font-family: "Segoe UI", -apple-system, Arial, sans-serif;

            background:
                radial-gradient(900px 500px at 0% 0%, #dbe9ff 0%, transparent 60%),
                radial-gradient(800px 500px at 100% 100%, #e6f0ff 0%, transparent 60%),
                #f7faff;

            overflow: hidden;
            position: relative;
        }


        /* GRILLE SUBTILE */

        .grid-overlay {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;

            background-image:
                linear-gradient(rgba(47, 124, 240, 0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(47, 124, 240, 0.07) 1px, transparent 1px);

            background-size: 60px 60px;

            mask-image: radial-gradient(circle at 50% 50%, black 20%, transparent 85%);
            -webkit-mask-image: radial-gradient(circle at 50% 50%, black 20%, transparent 85%);
        }


        /* PETITS POINTS BLEUS */

        .background-circles {
            position: fixed;
            inset: 0;
            overflow: hidden;
            z-index: 1;
            pointer-events: none;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: #5aa0ff;
            box-shadow: 0 0 10px rgba(47, 124, 240, 0.45);
            animation: floatCircle linear infinite;
        }

        .circle:nth-child(1)  { width: 7px;  height: 7px;  left: 8%;  top: 20%; animation-duration: 12s; animation-delay: -3s;  }
        .circle:nth-child(2)  { width: 4px;  height: 4px;  left: 18%; top: 75%; animation-duration: 17s; animation-delay: -8s;  }
        .circle:nth-child(3)  { width: 9px;  height: 9px;  left: 28%; top: 15%; animation-duration: 20s; animation-delay: -10s; }
        .circle:nth-child(4)  { width: 5px;  height: 5px;  left: 38%; top: 85%; animation-duration: 14s; animation-delay: -5s;  }
        .circle:nth-child(5)  { width: 6px;  height: 6px;  left: 48%; top: 10%; animation-duration: 18s; animation-delay: -7s;  }
        .circle:nth-child(6)  { width: 4px;  height: 4px;  left: 58%; top: 80%; animation-duration: 15s; animation-delay: -4s;  }
        .circle:nth-child(7)  { width: 8px;  height: 8px;  left: 68%; top: 25%; animation-duration: 22s; animation-delay: -12s; }
        .circle:nth-child(8)  { width: 5px;  height: 5px;  left: 78%; top: 70%; animation-duration: 16s; animation-delay: -6s;  }
        .circle:nth-child(9)  { width: 10px; height: 10px; left: 88%; top: 15%; animation-duration: 19s; animation-delay: -9s;  }
        .circle:nth-child(10) { width: 4px;  height: 4px;  left: 93%; top: 85%; animation-duration: 13s; animation-delay: -2s;  }
        .circle:nth-child(11) { width: 6px;  height: 6px;  left: 13%; top: 45%; animation-duration: 21s; animation-delay: -11s; }
        .circle:nth-child(12) { width: 5px;  height: 5px;  left: 83%; top: 50%; animation-duration: 17s; animation-delay: -5s;  }

        @keyframes floatCircle {
            0%   { transform: translate(0, 0) scale(1);            opacity: 0.25; }
            25%  { transform: translate(40px, -60px) scale(1.3);   opacity: 0.8;  }
            50%  { transform: translate(-30px, -110px) scale(0.8); opacity: 0.4;  }
            75%  { transform: translate(60px, -45px) scale(1.2);   opacity: 0.7;  }
            100% { transform: translate(0, 0) scale(1);            opacity: 0.25; }
        }


        /* =====================================================
           CARTE DE CONNEXION
        ===================================================== */

        .login-card {
            position: relative;
            z-index: 10;

            width: 100%;
            max-width: 460px;

            padding: 44px 42px 30px;

            border-radius: 28px;

            background: #ffffff;
            border: 1px solid var(--border);

            box-shadow:
                0 25px 60px rgba(30, 80, 170, 0.12),
                0 4px 12px rgba(30, 80, 170, 0.06);

            animation: cardAppear 0.7s cubic-bezier(0.16, 1, 0.3, 1);

            overflow: hidden;
        }

        /* Barre bleue en haut de la carte */
        .login-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--blue-700), var(--blue-500));
        }

        @keyframes cardAppear {
            from { opacity: 0; transform: translateY(24px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }


        /* =====================================================
           LOGO (carré bleu + halo)
        ===================================================== */

        .logo-halo {
            width: 96px;
            height: 96px;
            margin: 0 auto 16px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 30px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
        }

        .logo {
            width: 68px;
            height: 68px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 20px;

            font-size: 30px;
            color: #ffffff;

            background: linear-gradient(135deg, var(--blue-700) 0%, var(--blue-500) 100%);

            box-shadow: 0 10px 24px rgba(26, 99, 216, 0.35);
        }


        /* =====================================================
           TITRE
        ===================================================== */

        .login-title {
            font-size: 26px;
            font-weight: 800;

            color: var(--blue-900);

            margin-bottom: 8px;
            text-align: center;

            letter-spacing: -0.3px;
        }

        .login-subtitle {
            font-size: 13.5px;
            color: var(--muted);
            margin-bottom: 30px;
            text-align: center;
            line-height: 1.6;
        }


        /* =====================================================
           LABEL + INPUT
        ===================================================== */

        .form-label {
            color: var(--blue-900);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
            display: block;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            color: var(--blue-600);
            opacity: 0.75;
            z-index: 3;
            pointer-events: none;
            transition: 0.25s;
        }

        .form-control {
            height: 52px;

            border-radius: 14px;
            border: 1px solid var(--border);

            background: var(--blue-50);

            padding-left: 46px;
            padding-right: 46px;

            font-size: 14px;
            color: var(--text);

            transition: all 0.25s ease;
            outline: none;
        }

        .form-control::placeholder {
            color: #94a3b8;
            opacity: 1;
        }

        .form-control:focus {
            border-color: var(--blue-500);
            background: #ffffff;
            color: var(--text);
            box-shadow: 0 0 0 4px rgba(47, 124, 240, 0.15);
        }

        .input-wrapper:focus-within .input-icon {
            opacity: 1;
        }


        /* AFFICHER / MASQUER MOT DE PASSE */

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);

            border: none;
            background: transparent;
            cursor: pointer;

            font-size: 17px;
            color: var(--muted);

            padding: 4px 8px;
            border-radius: 8px;

            z-index: 5;
            transition: 0.25s;
        }

        .password-toggle:hover {
            color: var(--blue-600);
            background: var(--blue-100);
        }


        /* =====================================================
           BOUTON (bleu foncé, arrondi)
        ===================================================== */

        .login-button {
            height: 52px;
            width: 100%;

            border: none;
            border-radius: 999px;

            background: linear-gradient(135deg, #0b4bb8 0%, #1a63d8 60%, #2f7cf0 100%);

            color: #ffffff;

            font-size: 14.5px;
            font-weight: 700;
            letter-spacing: 0.3px;

            box-shadow: 0 12px 26px rgba(26, 99, 216, 0.38);

            transition: all 0.3s ease;
            cursor: pointer;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 34px rgba(26, 99, 216, 0.5);
        }

        .login-button:active {
            transform: translateY(0);
        }


        /* =====================================================
           FOOTER
        ===================================================== */

        .footer {
            margin-top: 26px;
            padding-top: 18px;

            text-align: center;

            font-size: 12px;
            line-height: 1.7;

            color: var(--muted);

            border-top: 1px solid #e8eef8;
        }

        .footer i {
            color: var(--blue-600);
            margin-right: 4px;
        }


        /* =====================================================
           ALERTE
        ===================================================== */

        .alert {
            border-radius: 14px;
            font-size: 13px;
            padding: 12px 16px;
            margin-bottom: 20px;

            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #b91c1c;
        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 550px) {

            .login-card {
                max-width: 92%;
                padding: 34px 24px 24px;
                border-radius: 22px;
            }

            .login-title {
                font-size: 22px;
            }

            .logo-halo {
                width: 84px;
                height: 84px;
            }

            .logo {
                width: 60px;
                height: 60px;
                font-size: 26px;
            }

            .form-control,
            .login-button {
                height: 50px;
            }

        }

    </style>

</head>


<body>

    <!-- Grille -->
    <div class="grid-overlay"></div>

    <!-- Points animés -->
    <div class="background-circles">
        <span class="circle"></span>
        <span class="circle"></span>
        <span class="circle"></span>
        <span class="circle"></span>
        <span class="circle"></span>
        <span class="circle"></span>
        <span class="circle"></span>
        <span class="circle"></span>
        <span class="circle"></span>
        <span class="circle"></span>
        <span class="circle"></span>
        <span class="circle"></span>
    </div>


    <!-- =====================================================
         LOGIN CARD
    ===================================================== -->

    <div class="login-card">

        <!-- Logo + Titre -->
        <div class="text-center">

            <div class="logo-halo">
                <div class="logo">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>

            <h3 class="login-title">
                {{ config('app.name') }}
            </h3>

            <p class="login-subtitle">
                Espace sécurisé<br>
                Connectez-vous pour accéder au système
            </p>

        </div>


        <!-- ERREUR -->
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"
                ></button>
            </div>
        @endif


        <!-- FORMULAIRE -->
        <form action="{{ route('login.submit') }}" method="POST">

            @csrf

            <!-- Nom utilisateur -->
            <div class="mb-3">

                <label for="username" class="form-label">
                    Nom d'utilisateur
                </label>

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

                    <i class="bi bi-person input-icon"></i>

                </div>

            </div>


            <!-- Mot de passe -->
            <div class="mb-4">

                <label for="password" class="form-label">
                    Mot de passe / Code
                </label>

                <div class="input-wrapper">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="••••••••"
                        required
                    >

                    <i class="bi bi-lock input-icon"></i>

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword()"
                        aria-label="Afficher le mot de passe"
                    >
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>

                </div>

            </div>


            <!-- Bouton -->
            <div class="d-grid">

                <button type="submit" class="login-button">
                    <i class="bi bi-box-arrow-in-right"></i> &nbsp; Se connecter
                </button>

            </div>

        </form>


        <!-- Footer -->
        <div class="footer">
            <i class="bi bi-lock-fill"></i>Connexion sécurisée<br>
            © 2026 {{ config('app.name') }} · Tous droits réservés
        </div>

    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    <!-- Show / Hide password -->
    <script>
        function togglePassword() {
            const password = document.getElementById("password");
            const icon = document.getElementById("toggleIcon");

            if (password.type === "password") {
                password.type = "text";
                icon.className = "bi bi-eye-slash";
            } else {
                password.type = "password";
                icon.className = "bi bi-eye";
            }
        }
    </script>

</body>

</html>