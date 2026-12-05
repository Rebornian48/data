<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JKT48 Database')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns/dist/chartjs-adapter-date-fns.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/neo.css') }}?v=1">
</head>
<body class="neo-body min-h-screen">
    <style>
        .nav-dropdown { position: relative; }
        .nav-dropdown-btn {
            display: inline-flex; align-items: center; gap: 4px;
            font-size: .875rem; font-weight: 700; cursor: pointer;
            background: none; border: none; color: #000; padding: 0;
            font-family: inherit;
        }
        .nav-dropdown-btn:hover { text-decoration: underline; }
        .nav-dropdown-btn.is-active { text-decoration: underline; }
        .nav-dropdown-btn svg { width: 12px; height: 12px; transition: transform .15s; }
        .nav-dropdown.open .nav-dropdown-btn svg { transform: rotate(180deg); }
        .nav-dropdown-menu {
            display: none; position: absolute; top: calc(100% + 8px); left: -8px;
            background: #fff; border: 3px solid #000; box-shadow: 4px 4px 0 #000;
            min-width: 180px; z-index: 60; padding: 4px 0;
        }
        .nav-dropdown.open .nav-dropdown-menu { display: block; }
        .nav-dropdown-menu a {
            display: block; padding: 8px 16px; font-size: .875rem; font-weight: 700;
            color: #000; text-decoration: none;
        }
        .nav-dropdown-menu a:hover { background: #ffd23f; }
        .nav-dropdown-menu a.is-active { background: #fef2d0; text-decoration: underline; }

        /* Mobile drawer */
        .mobile-backdrop {
            display: none; position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 90;
        }
        .mobile-backdrop.open { display: block; }
        .mobile-drawer {
            position: fixed; top: 0; right: 0; bottom: 0; width: 280px;
            background: #fff; border-left: 3px solid #000; z-index: 100;
            transform: translateX(100%); transition: transform .2s ease;
            overflow-y: auto; padding: 0;
        }
        .mobile-drawer.open { transform: translateX(0); }
        .mobile-drawer-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px; border-bottom: 3px solid #000;
        }
        .mobile-drawer-close {
            width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;
            background: none; border: 3px solid #000; box-shadow: 2px 2px 0 #000; cursor: pointer;
            font-size: 18px; font-weight: 900; font-family: inherit;
        }
        .mobile-drawer-close:active { transform: translate(2px,2px); box-shadow: 0 0 0 #000; }
        .mobile-nav-section { padding: 8px 0; border-bottom: 2px solid #000; }
        .mobile-nav-section:last-child { border-bottom: none; }
        .mobile-nav-label {
            display: block; padding: 6px 16px; font-size: .7rem; font-weight: 800;
            text-transform: uppercase; letter-spacing: .08em; color: #888;
        }
        .mobile-nav-link {
            display: block; padding: 10px 16px; font-size: .875rem; font-weight: 700;
            color: #000; text-decoration: none;
        }
        .mobile-nav-link:hover { background: #ffd23f; }
        .mobile-nav-link.is-active { background: #fef2d0; text-decoration: underline; }

        .hamburger-btn {
            display: none; width: 40px; height: 40px; align-items: center; justify-content: center;
            background: none; border: 3px solid #000; box-shadow: 3px 3px 0 #000; cursor: pointer;
        }
        .hamburger-btn:active { transform: translate(3px,3px); box-shadow: 0 0 0 #000; }
        .hamburger-bar { display: block; width: 20px; height: 3px; background: #000; margin: 3px auto; }

        @media (max-width: 1023px) {
            .hamburger-btn { display: flex; }
        }
        @media (prefers-reduced-motion: reduce) {
            .mobile-drawer { transition: none; }
        }
    </style>

    <nav class="bg-white sticky top-0 z-50" style="border-bottom: 3px solid #000;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-8">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <div class="w-10 h-10 flex items-center justify-center text-black font-black text-lg" style="background:#ff6b9d;border:3px solid #000;box-shadow:3px 3px 0 #000;">
                            48
                        </div>
                        <span class="display text-xl">JKT48 DB</span>
                    </a>

                    {{-- Desktop nav --}}
                    <div class="hidden lg:flex items-center gap-6">
                        <a href="{{ route('dashboard') }}"
                           class="text-sm font-bold {{ request()->routeIs('dashboard') ? 'underline' : 'hover:underline' }}">
                            BERANDA
                        </a>
                        <a href="{{ route('members.index') }}"
                           class="text-sm font-bold {{ request()->routeIs('members.*') ? 'underline' : 'hover:underline' }}">
                            MEMBER
                        </a>

                        <div class="nav-dropdown" data-dropdown>
                            <button class="nav-dropdown-btn no-neo {{ request()->routeIs('singles.*') || request()->routeIs('albums.*') || request()->routeIs('setlists.*') ? 'is-active' : '' }}"
                                    aria-expanded="false" aria-haspopup="true">
                                DISKOGRAFI
                                <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 4.5L6 7.5L9 4.5"/></svg>
                            </button>
                            <div class="nav-dropdown-menu" role="menu">
                                <a href="{{ route('singles.index') }}" role="menuitem" class="{{ request()->routeIs('singles.*') ? 'is-active' : '' }}">SINGLE</a>
                                <a href="{{ route('albums.index') }}" role="menuitem" class="{{ request()->routeIs('albums.*') ? 'is-active' : '' }}">ALBUM</a>
                                <a href="{{ route('setlists.index') }}" role="menuitem" class="{{ request()->routeIs('setlists.*') ? 'is-active' : '' }}">SETLIST</a>
                            </div>
                        </div>

                        <div class="nav-dropdown" data-dropdown>
                            <button class="nav-dropdown-btn no-neo {{ request()->routeIs('captains.*') || request()->routeIs('statistik.*') || request()->routeIs('restrukturisasi.*') || request()->routeIs('calendar.*') || request()->routeIs('on-this-day.*') ? 'is-active' : '' }}"
                                    aria-expanded="false" aria-haspopup="true">
                                DATA
                                <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 4.5L6 7.5L9 4.5"/></svg>
                            </button>
                            <div class="nav-dropdown-menu" role="menu">
                                <a href="{{ route('captains.index') }}" role="menuitem" class="{{ request()->routeIs('captains.*') ? 'is-active' : '' }}">KAPTEN</a>
                                <a href="{{ route('statistik.index') }}" role="menuitem" class="{{ request()->routeIs('statistik.*') ? 'is-active' : '' }}">STATISTIK</a>
                                <a href="{{ route('restrukturisasi.index') }}" role="menuitem" class="{{ request()->routeIs('restrukturisasi.*') ? 'is-active' : '' }}">RESTRUKTURISASI</a>
                                <a href="{{ route('calendar.index') }}" role="menuitem" class="{{ request()->routeIs('calendar.*') ? 'is-active' : '' }}">KALENDER</a>
                                <a href="{{ route('on-this-day.index') }}" role="menuitem" class="{{ request()->routeIs('on-this-day.*') ? 'is-active' : '' }}">ON THIS DAY</a>
                            </div>
                        </div>

                        <div class="nav-dropdown" data-dropdown>
                            <button class="nav-dropdown-btn no-neo {{ request()->routeIs('team-timeline.*') || request()->routeIs('generation-survival.*') || request()->routeIs('song-origin.*') || request()->routeIs('discography-timeline.*') || request()->routeIs('network-graph.*') ? 'is-active' : '' }}"
                                    aria-expanded="false" aria-haspopup="true">
                                VISUALISASI
                                <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 4.5L6 7.5L9 4.5"/></svg>
                            </button>
                            <div class="nav-dropdown-menu" role="menu">
                                <a href="{{ route('team-timeline.index') }}" role="menuitem" class="{{ request()->routeIs('team-timeline.*') ? 'is-active' : '' }}">TEAM TIMELINE</a>
                                <a href="{{ route('generation-survival.index') }}" role="menuitem" class="{{ request()->routeIs('generation-survival.*') ? 'is-active' : '' }}">GENERATION SURVIVAL</a>
                                <a href="{{ route('song-origin.index') }}" role="menuitem" class="{{ request()->routeIs('song-origin.*') ? 'is-active' : '' }}">SONG ORIGIN</a>
                                <a href="{{ route('discography-timeline.index') }}" role="menuitem" class="{{ request()->routeIs('discography-timeline.*') ? 'is-active' : '' }}">TIMELINE DISKOGRAFI</a>
                                <a href="{{ route('network-graph.index') }}" role="menuitem" class="{{ request()->routeIs('network-graph.*') ? 'is-active' : '' }}">NETWORK GRAPH</a>
                            </div>
                        </div>

                        <a href="{{ route('peta.default') }}"
                           class="text-sm font-bold {{ request()->routeIs('peta.*') ? 'underline' : 'hover:underline' }}">
                            PETA
                        </a>
                        <a href="{{ route('sorter.index') }}"
                           class="text-sm font-bold {{ request()->routeIs('sorter.*') ? 'underline' : 'hover:underline' }}">
                            SORTER
                        </a>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.home') }}"
                       class="text-sm px-4 py-2" style="background:#ffd23f;border:3px solid #000;box-shadow:3px 3px 0 #000;font-weight:700;">
                        ADMIN
                    </a>
                    <button class="hamburger-btn no-neo" onclick="document.getElementById('mobileDrawer').classList.add('open');document.getElementById('mobileBackdrop').classList.add('open');" aria-label="Buka menu navigasi">
                        <span><span class="hamburger-bar"></span><span class="hamburger-bar"></span><span class="hamburger-bar"></span></span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    {{-- Mobile drawer --}}
    <div id="mobileBackdrop" class="mobile-backdrop" onclick="closeMobileNav()"></div>
    <div id="mobileDrawer" class="mobile-drawer" role="dialog" aria-label="Menu navigasi">
        <div class="mobile-drawer-header">
            <span class="display text-lg">MENU</span>
            <button class="mobile-drawer-close no-neo" onclick="closeMobileNav()" aria-label="Tutup menu">&times;</button>
        </div>
        <div class="mobile-nav-section">
            <a href="{{ route('dashboard') }}" class="mobile-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">BERANDA</a>
            <a href="{{ route('members.index') }}" class="mobile-nav-link {{ request()->routeIs('members.*') ? 'is-active' : '' }}">MEMBER</a>
        </div>
        <div class="mobile-nav-section">
            <span class="mobile-nav-label">Diskografi</span>
            <a href="{{ route('singles.index') }}" class="mobile-nav-link {{ request()->routeIs('singles.*') ? 'is-active' : '' }}">SINGLE</a>
            <a href="{{ route('albums.index') }}" class="mobile-nav-link {{ request()->routeIs('albums.*') ? 'is-active' : '' }}">ALBUM</a>
            <a href="{{ route('setlists.index') }}" class="mobile-nav-link {{ request()->routeIs('setlists.*') ? 'is-active' : '' }}">SETLIST</a>
        </div>
        <div class="mobile-nav-section">
            <span class="mobile-nav-label">Data</span>
            <a href="{{ route('captains.index') }}" class="mobile-nav-link {{ request()->routeIs('captains.*') ? 'is-active' : '' }}">KAPTEN</a>
            <a href="{{ route('statistik.index') }}" class="mobile-nav-link {{ request()->routeIs('statistik.*') ? 'is-active' : '' }}">STATISTIK</a>
            <a href="{{ route('restrukturisasi.index') }}" class="mobile-nav-link {{ request()->routeIs('restrukturisasi.*') ? 'is-active' : '' }}">RESTRUKTURISASI</a>
            <a href="{{ route('calendar.index') }}" class="mobile-nav-link {{ request()->routeIs('calendar.*') ? 'is-active' : '' }}">KALENDER</a>
            <a href="{{ route('on-this-day.index') }}" class="mobile-nav-link {{ request()->routeIs('on-this-day.*') ? 'is-active' : '' }}">ON THIS DAY</a>
        </div>
        <div class="mobile-nav-section">
            <span class="mobile-nav-label">Visualisasi</span>
            <a href="{{ route('team-timeline.index') }}" class="mobile-nav-link {{ request()->routeIs('team-timeline.*') ? 'is-active' : '' }}">TEAM TIMELINE</a>
            <a href="{{ route('generation-survival.index') }}" class="mobile-nav-link {{ request()->routeIs('generation-survival.*') ? 'is-active' : '' }}">GENERATION SURVIVAL</a>
            <a href="{{ route('song-origin.index') }}" class="mobile-nav-link {{ request()->routeIs('song-origin.*') ? 'is-active' : '' }}">SONG ORIGIN</a>
            <a href="{{ route('discography-timeline.index') }}" class="mobile-nav-link {{ request()->routeIs('discography-timeline.*') ? 'is-active' : '' }}">TIMELINE DISKOGRAFI</a>
            <a href="{{ route('network-graph.index') }}" class="mobile-nav-link {{ request()->routeIs('network-graph.*') ? 'is-active' : '' }}">NETWORK GRAPH</a>
        </div>
        <div class="mobile-nav-section">
            <a href="{{ route('peta.default') }}" class="mobile-nav-link {{ request()->routeIs('peta.*') ? 'is-active' : '' }}">PETA</a>
            <a href="{{ route('sorter.index') }}" class="mobile-nav-link {{ request()->routeIs('sorter.*') ? 'is-active' : '' }}">SORTER</a>
        </div>
        <div class="mobile-nav-section">
            <a href="{{ route('admin.home') }}" class="mobile-nav-link" style="color:#000;">ADMIN</a>
        </div>
    </div>

    <script>
    function closeMobileNav() {
        document.getElementById('mobileDrawer').classList.remove('open');
        document.getElementById('mobileBackdrop').classList.remove('open');
    }
    document.addEventListener('click', function(e) {
        document.querySelectorAll('[data-dropdown]').forEach(function(dd) {
            if (!dd.contains(e.target)) {
                dd.classList.remove('open');
                dd.querySelector('[aria-expanded]').setAttribute('aria-expanded', 'false');
            }
        });
    });
    document.querySelectorAll('[data-dropdown] .nav-dropdown-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            var dd = btn.closest('[data-dropdown]');
            var wasOpen = dd.classList.contains('open');
            document.querySelectorAll('[data-dropdown]').forEach(function(d) {
                d.classList.remove('open');
                d.querySelector('[aria-expanded]').setAttribute('aria-expanded', 'false');
            });
            if (!wasOpen) {
                dd.classList.add('open');
                btn.setAttribute('aria-expanded', 'true');
            }
        });
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeMobileNav();
            document.querySelectorAll('[data-dropdown]').forEach(function(dd) {
                dd.classList.remove('open');
                dd.querySelector('[aria-expanded]').setAttribute('aria-expanded', 'false');
            });
        }
    });
    </script>

    <main>
        @yield('content')
    </main>

    <footer class="mt-16" style="border-top: 3px solid #000; background:#fff;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-center text-sm font-bold">
            JKT48 DATABASE &copy; {{ date('Y') }}
        </div>
    </footer>
</body>
</html>
