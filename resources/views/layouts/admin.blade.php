<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Back-office') · BinB' group</title>
    <link rel="icon" type="image/webp" sizes="32x32" href="{{ asset('assets/icons/favicon-32.webp') }}">
    <link rel="icon" type="image/webp" sizes="192x192" href="{{ asset('assets/icons/favicon-192.webp') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/icons/apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="{{ asset('css/binb-swal.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.min.js"></script>
    <script src="{{ asset('js/binb-alerts.js') }}" defer></script>
</head>
<body>
<div class="shell">
    {{-- Toggle off-canvas (doit être frère de .sidebar et .nav-overlay) --}}
    <input type="checkbox" id="nav-toggle" class="nav-toggle" hidden>
    <label for="nav-toggle" class="nav-overlay" aria-hidden="true"></label>

    <aside class="sidebar">
        <div class="brand">BinB' group</div>
        <nav>@yield('nav')</nav>
    </aside>

    <div class="main">
        <header class="topbar">
            <label for="nav-toggle" class="burger" aria-label="Ouvrir le menu">☰</label>
            <strong class="topbar-title">@yield('title')</strong>

            <div class="topbar-user">
                {{-- Cloche de notifications --}}
                @php $unread = auth()->user()->unreadNotifications()->count(); @endphp
                <a href="{{ route('admin.notifications.index') }}" class="bell" title="Notifications" aria-label="Notifications">
                    🔔<span class="dot" id="dot-notif" @if(!$unread) hidden @endif>{{ $unread }}</span>
                </a>

                {{-- Profil --}}
                <a href="{{ route('admin.profile.edit') }}" class="topbar-profile">
                    @if (auth()->user()->avatar_url)
                        <img class="avatar" src="{{ auth()->user()->avatar_url }}" alt="">
                    @else
                        <span class="avatar">{{ auth()->user()->initials }}</span>
                    @endif
                    <span class="topbar-name">{{ auth()->user()->name }}</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-ghost" type="submit" title="Déconnexion">
                        {{-- <i class="fas fa-sign-out-alt"></i> --}}
                        <span class="logout-text">Déconnexion</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="content">
            @yield('content')
        </main>

        {{-- ========================================================= --}}
        {{-- FOOTER ADMIN (autonome)                                   --}}
        {{-- ========================================================= --}}
        <footer class="admin-footer">
            <div class="admin-footer-grid">
                {{-- Colonne 1 : Brand --}}
                <div class="admin-footer-brand">
                    <div class="admin-footer-logo">
                        <img src="{{ asset('assets/icons/favicon-192.webp') }}" alt="Logo BinB' group" class="logo-img">
                        <span class="logo-text">BinB' <span>group</span></span>
                    </div>
                    <p>Entreprise ivoirienne de construction, de travaux publics, de maintenance informatique et de services aux entreprises.</p>
                </div>

                {{-- Colonne 2 : Navigation --}}
                <div class="admin-footer-col">
                    <h3>Navigation</h3>
                    <ul>
                        <li><a href="{{ route('home') }}#accueil">Accueil</a></li>
                        <li><a href="{{ route('home') }}#a-propos">À propos</a></li>
                        <li><a href="{{ route('home') }}#services">Services</a></li>
                        <li><a href="{{ route('home') }}#realisations">Réalisations</a></li>
                        <li><a href="{{ route('home') }}#contact">Contact</a></li>
                    </ul>
                </div>

                {{-- Colonne 3 : Services --}}
                <div class="admin-footer-col">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="{{ route('home') }}#services" data-tab="tab-le-batiment">Le Bâtiment</a></li>
                        <li><a href="{{ route('home') }}#services" data-tab="tab-evenementiel">Événementiel</a></li>
                        <li><a href="{{ route('home') }}#services" data-tab="tab-foncier">Foncier</a></li>
                        <li><a href="{{ route('home') }}#services" data-tab="tab-fourniture-de-bureaux">Fourniture de bureaux</a></li>
                        <li><a href="{{ route('home') }}#services" data-tab="tab-la-route">La route</a></li>
                    </ul>
                </div>

                {{-- Colonne 4 : Contact --}}
                <div class="admin-footer-col">
                    <h3>Contact</h3>
                    <ul>
                        <li><a href="mailto:direction@binbgroup.com">direction@binbgroup.com</a></li>
                        <li>Abidjan-Gestoci, 26 BP 825 ABIDJAN 26</li>
                        <li><a href="tel:+2252722429980">+225 27 22 429 980</a></li>
                        <li>Lun – Ven, 09h00 – 17h00</li>
                    </ul>
                </div>
            </div>

            <div class="admin-footer-bottom">
                <p>&copy; {{ date('Y') }} BinB' group. Tous droits réservés.</p>
                <a href="{{ route('home') }}#accueil" class="admin-footer-top">
                    Haut de page
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="18 15 12 9 6 15"></polyline>
                    </svg>
                </a>
            </div>
        </footer>
    </div>
</div>

{{-- Notifications en quasi temps réel : polling AJAX toutes les 30 s --}}
<script>
(() => {
    const url = @json(route('admin.notifications.summary'));
    const set = (id, n) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.textContent = n;
        el.hidden = !n;
    };
    let last = null;

    async function poll() {
        if (document.hidden) return;
        try {
            const r = await fetch(url, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
            if (!r.ok) return;
            const d = await r.json();
            set('dot-notif', d.notifications);
            set('dot-msg', d.messages);
            if (last !== null && d.notifications > last) {
                window.BINB?.toast.fire({ icon: 'info', title: 'Nouvelle notification' });
                document.title = '(' + d.notifications + ') ' + document.title.replace(/^\(\d+\) /, '');
            }
            last = d.notifications;
        } catch (e) { /* réseau coupé : on réessaie au prochain cycle */ }
    }

    setInterval(poll, 30000);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) poll(); });
})();

// Ferme le menu mobile au clic sur un lien de la sidebar ou touche Échap
(() => {
    const toggle = document.getElementById('nav-toggle');
    if (!toggle) return;
    document.querySelector('.sidebar')?.addEventListener('click', e => {
        if (e.target.closest('a')) toggle.checked = false;
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') toggle.checked = false;
    });
})();
</script>

@include('partials.flash')
</body>
</html>