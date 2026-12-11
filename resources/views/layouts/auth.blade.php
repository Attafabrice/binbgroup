<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Connexion') — BinB' group</title>
    <link rel="icon" type="image/webp" sizes="32x32" href="{{ asset('assets/icons/favicon-32.webp') }}">
    <link rel="icon" type="image/webp" sizes="192x192" href="{{ asset('assets/icons/favicon-192.webp') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/icons/apple-touch-icon.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ------------------ Reset + variables ------------------ */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
        }

        :root {
            --c-primary: #2563eb;
            --c-primary-dark: #1d4ed8;
            --c-bg: #f3f4f6;
            --c-surface: #fff;
            --c-text: #111827;
            --c-muted: #6b7280;
            --c-border: #e5e7eb;
            --c-danger: #dc2626;
            --radius: 8px;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            color: var(--c-text);
            line-height: 1.5;
            -webkit-text-size-adjust: 100%;
        }

        /* ------------------ Layout Auth ------------------ */
        .auth-shell {
            display: flex;
            min-height: 100vh;
            min-height: 100dvh;
            background: var(--c-surface);
        }

        /* Panneau gauche (image / branding) : desktop uniquement */
        .auth-visual {
            display: none;
            flex: 1 1 45%;
            padding: 3rem;
            flex-direction: column;
            justify-content: space-between;
            color: #fff;
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(135deg, rgba(17, 24, 39, .95), rgba(37, 99, 235, .85)),
                url('{{ asset("images/auth-bg.jpg") }}') center/cover no-repeat;
        }

        .auth-brand {
            display: flex;
            align-items: center;
            gap: .75rem;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -.01em;
            z-index: 1;
        }

        .auth-brand img {
            height: 44px;
            width: auto;
            object-fit: contain;
        }

        .auth-brand .accent {
            color: #93c5fd;
        }

        .auth-quote {
            max-width: 440px;
            z-index: 1;
            margin-block: auto;
        }

        .auth-quote h2 {
            font-size: clamp(1.75rem, 2.4vw, 2.2rem);
            line-height: 1.15;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .auth-quote p {
            color: #d1d5db;
            font-size: 1.05rem;
            line-height: 1.5;
        }

        .auth-footer-visual {
            font-size: .875rem;
            color: #9ca3af;
            z-index: 1;
        }

        /* Panneau droit (formulaire) */
        .auth-form-side {
            flex: 1 1 55%;
            min-width: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1.25rem;
            background: var(--c-surface);
        }

        .auth-card {
            width: 100%;
            max-width: 560px;
        }

        /* Branding mobile (le panneau gauche est masqué) */
        .auth-brand-mobile {
            display: flex;
            align-items: center;
            gap: .6rem;
            margin-bottom: 1.5rem;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--c-text);
        }

        .auth-brand-mobile img {
            height: 36px;
            width: auto;
            object-fit: contain;
        }

        .auth-brand-mobile .accent {
            color: #e20515;
        }

        .auth-back-link {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            min-height: 44px;
            color: var(--c-muted);
            font-size: .875rem;
            text-decoration: none;
            margin-bottom: 1rem;
            transition: color .15s ease;
        }

        .auth-back-link:hover {
            color: var(--c-primary);
        }

        .auth-card-header {
            margin-bottom: 1.5rem;
        }

        .auth-card-header h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--c-text);
            margin-bottom: .35rem;
        }

        .auth-card-header p {
            font-size: .95rem;
            color: var(--c-muted);
        }

        /* --- Statut / erreurs --- */
        .auth-status,
        .auth-errors {
            padding: .75rem 1rem;
            margin-bottom: 1.25rem;
            border-radius: var(--radius);
            font-size: .9rem;
            overflow-wrap: anywhere;
        }

        .auth-status {
            background: #dcfce7;
            color: #166534;
        }

        .auth-errors {
            background: #fee2e2;
            color: #991b1b;
        }

        .auth-errors ul {
            padding-left: 1.1rem;
        }

        /* --- Formulaires --- */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: .4rem;
            font-size: .9rem;
            color: var(--c-text);
        }

        .form-group input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
        .form-group select,
        .form-group textarea {
            width: 100%;
            max-width: 100%;
            padding: .65rem .85rem;
            border: 1px solid var(--c-border);
            border-radius: var(--radius);
            font: inherit;
            font-size: .95rem;
            background: #fff;
            transition: border-color .15s, box-shadow .15s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--c-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #9ca3af;
        }

        .error {
            color: var(--c-danger);
            font-size: .8rem;
            margin-top: .35rem;
            display: block;
        }

        /* Checkbox "Se souvenir de moi" */
        .check {
            display: inline-flex;
            gap: .5rem;
            align-items: center;
            min-height: 24px;
            color: var(--c-muted);
            font-size: .875rem;
            cursor: pointer;
        }

        .check input[type="checkbox"] {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            cursor: pointer;
            accent-color: var(--c-primary);
        }

        /* Honeypot invisible */
        .hp {
            position: absolute;
            left: -9999px;
            width: 1px;
            height: 1px;
            overflow: hidden;
        }

        /* --- Boutons --- */
        .btn {
            display: inline-block;
            border: 0;
            border-radius: var(--radius);
            padding: .55rem 1rem;
            font: inherit;
            cursor: pointer;
            text-decoration: none;
            transition: background-color .15s;
        }

        .btn-primary {
            background: var(--c-primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--c-primary-dark);
        }

        .btn:focus-visible,
        .auth-links a:focus-visible,
        .auth-back-link:focus-visible {
            outline: 2px solid var(--c-primary);
            outline-offset: 2px;
        }

        .auth-card .btn-primary {
            width: 100%;
            min-height: 44px;
            padding: .75rem 1rem;
            font-weight: 600;
            font-size: .95rem;
            margin-top: 1.5rem;
        }

        .auth-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: .5rem 1rem;
            margin-top: 1rem;
        }

        .auth-links a {
            color: var(--c-primary);
            font-weight: 500;
            font-size: .875rem;
            text-decoration: none;
        }

        .auth-links a:hover {
            text-decoration: underline;
        }

        .auth-signup {
            text-align: center;
            margin-top: 2rem;
            font-size: .875rem;
            color: var(--c-muted);
        }

        .auth-signup a {
            color: var(--c-primary);
            font-weight: 600;
            text-decoration: none;
        }

        /* --- Mobile / tablette : 16px mini pour éviter le zoom auto d'iOS --- */
        @media (max-width: 991px) {
            .form-group input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
            .form-group select,
            .form-group textarea {
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .auth-form-side {
                align-items: flex-start;
                padding: 1rem;
            }

            .auth-card-header h1 {
                font-size: 1.35rem;
            }
        }

        /* --- Desktop --- */
        @media (min-width: 992px) {
            .auth-visual {
                display: flex;
            }

            .auth-brand-mobile {
                display: none;
            }

            .auth-form-side {
                padding: 2rem 1.25rem;
                background: var(--c-bg);
            }

            .auth-back-link {
                margin-bottom: 2rem;
            }

            .auth-card-header {
                margin-bottom: 2rem;
            }

            .auth-card-header h1 {
                font-size: 1.75rem;
            }

            .auth-card {
                background: var(--c-surface);
                border: 1px solid var(--c-border);
                border-radius: 12px;
                padding: 3rem 2.5rem;
                box-shadow: 0 10px 30px -10px rgba(17, 24, 39, .08);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body>

    <div class="auth-shell">
        <!-- ============ PANNEAU GAUCHE (VISUEL) ============ -->
        <aside class="auth-visual">
            <div class="auth-brand">
                <img src="{{ asset('assets/icons/apple-touch-icon.png') }}" alt="Logo BinB' group">
                <span>BinB' <span class="accent">group</span></span>
            </div>

            <div class="auth-quote">
                <h2>Votre partenaire pour vos projets immobiliers en Côte d'Ivoire.</h2>
                <p>Connectez-vous pour accéder à votre espace sécurisé et suivre vos projets.</p>
            </div>

            <div class="auth-footer-visual">
                &copy; {{ date('Y') }} BinB' group. Tous droits réservés.
            </div>
        </aside>

        <!-- ============ PANNEAU DROIT (FORMULAIRE) ============ -->
        <main class="auth-form-side">
            <div class="auth-card">

                {{-- Branding visible uniquement en mobile / tablette --}}
                <div class="auth-brand-mobile">
                    <img src="{{ asset('assets/icons/apple-touch-icon.png') }}" alt="Logo BinB' group">
                    <span>BinB' <span class="accent">group</span></span>
                </div>

                <a href="{{ url('/') }}" class="auth-back-link">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Retour à l'accueil
                </a>

                <div class="auth-card-header">
                    <h1>@yield('auth-title', 'Connexion')</h1>
                    <p>@yield('auth-subtitle', 'Entrez vos identifiants pour continuer.')</p>
                </div>

                {{-- Statut de session (ex: mot de passe réinitialisé) --}}
                @if (session('status'))
                    <div class="auth-status" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Contenu injecté par la page login/register/etc. --}}
                @yield('content')

            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>