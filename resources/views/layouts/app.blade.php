<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JKT48 Database')</title>
    <meta name="description" content="@yield('meta_description', 'Katalog lengkap seluruh member JKT48 sejak 2011 — data karier, single, album, setlist, statistik, dan sejarah kapten.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="{{ asset('css/neo.css') }}?v=5">
    @stack('head')
    @verbatim
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "WebSite",
                "@id": "https://jkt48.rebornian48.my.id/#website",
                "url": "https://jkt48.rebornian48.my.id",
                "name": "JKT48 Database",
                "description": "Comprehensive fan database for JKT48 — all members, discography, team history, and statistics since 2011.",
                "inLanguage": "id",
                "publisher": {
                    "@id": "https://jkt48.rebornian48.my.id/#organization"
                }
            },
            {
                "@type": "Organization",
                "@id": "https://jkt48.rebornian48.my.id/#organization",
                "name": "JKT48 Database",
                "url": "https://jkt48.rebornian48.my.id",
                "description": "Data-driven fan project cataloging all JKT48 members and discography since 2011.",
                "email": "jkt48newfans@gmail.com",
                "sameAs": [
                    "https://github.com/Rebornian48"
                ],
                "contactPoint": {
                    "@type": "ContactPoint",
                    "email": "jkt48newfans@gmail.com",
                    "contactType": "customer support"
                }
            },
            {
                "@type": "WebAPI",
                "@id": "https://jkt48.rebornian48.my.id/#api",
                "name": "JKT48 Database API",
                "url": "https://jkt48.rebornian48.my.id/api/v1",
                "documentation": "https://jkt48.rebornian48.my.id/api/docs",
                "provider": {
                    "@id": "https://jkt48.rebornian48.my.id/#organization"
                }
            }
        ]
    }
    </script>
    @endverbatim
    <script>if(localStorage.getItem('jkt48-dark')==='1')document.documentElement.classList.add('dark');</script>
</head>
<body class="neo-body min-h-screen">
    <a href="#main-content" class="skip-link">Langsung ke konten</a>
    <style>
        .nav-dropdown { position: relative; }
        .nav-dropdown-btn {
            display: inline-flex; align-items: center; gap: 4px;
            font-size: .875rem; font-weight: 600; cursor: pointer;
            background: none; border: none; color: var(--jkt-muted, #64748B); padding: 6px 2px;
            font-family: inherit; transition: color .15s;
        }
        .nav-dropdown-btn:hover { color: var(--jkt-red, #E20514); }
        .nav-dropdown-btn.is-active { color: var(--jkt-red, #E20514); }
        .nav-dropdown-btn svg.nav-chevron { width: 12px; height: 12px; transition: transform .15s; }
        .nav-dropdown.open .nav-dropdown-btn svg.nav-chevron { transform: rotate(180deg); }
        .nav-ico { width: 15px; height: 15px; flex-shrink: 0; }
        .nav-link { display: inline-flex; align-items: center; gap: 6px; }
        .nav-dropdown-menu a { display: flex; align-items: center; gap: 8px; }
        .nav-dropdown-menu a svg { width: 15px; height: 15px; flex-shrink: 0; opacity: .7; }
        .nav-dropdown-menu {
            display: none; position: absolute; top: calc(100% + 8px); left: -12px;
            background: var(--jkt-white);
            border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            min-width: 200px; z-index: 60; padding: 6px; overflow: hidden;
        }
        html.dark .nav-dropdown-menu { border: 1px solid var(--jkt-border); }
        .nav-dropdown.open .nav-dropdown-menu { display: block; }
        .nav-dropdown-menu a {
            display: block; padding: 10px 14px; font-size: .875rem; font-weight: 600;
            color: var(--jkt-text, #020817); text-decoration: none;
            border-radius: 8px; transition: background .12s;
        }
        .nav-dropdown-menu a:hover { background: var(--jkt-red-light, #FCE6E8); color: var(--jkt-red, #E20514); }
        .nav-dropdown-menu a.is-active { background: var(--jkt-red-light, #FCE6E8); color: var(--jkt-red, #E20514); }

        /* Mobile drawer */
        .mobile-backdrop {
            display: none; position: fixed; inset: 0; background: rgba(0,0,0,.3); z-index: 90;
            backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px);
        }
        .mobile-backdrop.open { display: block; }
        .mobile-drawer {
            position: fixed; top: 0; right: 0; bottom: 0; width: 300px;
            background: var(--jkt-white); z-index: 100;
            transform: translateX(100%); transition: transform .25s ease;
            overflow-y: auto; border-radius: 16px 0 0 16px;
            box-shadow: -10px 0 30px rgba(0,0,0,0.1);
        }
        .mobile-drawer.open { transform: translateX(0); }
        .mobile-drawer-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 20px; border-bottom: 1px solid var(--jkt-border, #E2E8F0);
        }
        .mobile-drawer-close {
            width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;
            background: var(--jkt-bg); border: none; border-radius: 50%; cursor: pointer;
            font-size: 18px; font-weight: 600; color: var(--jkt-muted, #64748B);
            transition: background .15s, color .15s;
        }
        .mobile-drawer-close:hover { background: var(--jkt-red-light, #FCE6E8); color: var(--jkt-red, #E20514); }
        .mobile-nav-section { padding: 8px 12px; }
        .mobile-nav-section + .mobile-nav-section { border-top: 1px solid var(--jkt-border, #E2E8F0); }
        .mobile-nav-label {
            display: block; padding: 8px 8px 4px; font-size: .7rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .08em; color: var(--jkt-muted, #64748B);
        }
        .mobile-nav-link {
            display: block; padding: 10px 12px; font-size: .875rem; font-weight: 600;
            color: var(--jkt-text, #020817); text-decoration: none;
            border-radius: 8px; transition: background .12s;
        }
        .mobile-nav-link:hover { background: var(--jkt-red-light, #FCE6E8); color: var(--jkt-red, #E20514); }
        .mobile-nav-link.is-active { background: var(--jkt-red-light, #FCE6E8); color: var(--jkt-red, #E20514); }

        .hamburger-btn {
            display: none; width: 40px; height: 40px; align-items: center; justify-content: center;
            background: none; border: 1px solid var(--jkt-border, #E2E8F0); border-radius: 10px;
            cursor: pointer; transition: background .15s, border-color .15s;
        }
        .hamburger-btn:hover { background: var(--jkt-red-light, #FCE6E8); border-color: var(--jkt-red, #E20514); }
        .hamburger-bar { display: block; width: 18px; height: 2px; background: var(--jkt-text, #020817); margin: 3px auto; border-radius: 2px; }

        @media (max-width: 1023px) {
            .hamburger-btn { display: flex; }
        }
        @media (prefers-reduced-motion: reduce) {
            .mobile-drawer { transition: none; }
        }
    </style>

    <nav class="bg-white sticky top-0 z-50" style="border-bottom: 1px solid var(--jkt-border, #E2E8F0); box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-8">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 no-neo" style="text-decoration:none;">
                        <div class="w-9 h-9 flex items-center justify-center text-white font-extrabold text-sm"
                             style="background:var(--jkt-red, #E20514);border-radius:10px;">
                            48
                        </div>
                        <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.15rem;color:var(--jkt-text, #020817);letter-spacing:-0.02em;">JKT48 <span style="color:var(--jkt-muted, #64748B);font-weight:600;">Database</span></span>
                    </a>

                    {{-- Desktop nav --}}
                    <div class="hidden lg:flex items-center gap-1">
                        <a href="{{ route('dashboard') }}"
                           class="no-neo nav-link text-sm font-semibold px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'text-red-600' : 'text-slate-500 hover:text-red-600' }}"
                           style="text-decoration:none;{{ request()->routeIs('dashboard') ? 'color:var(--jkt-red);background:var(--jkt-red-light);' : '' }}">
                            <svg class="nav-ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 8L8 3l5.5 5M4 7v6h8V7"/></svg>
                            Beranda
                        </a>
                        <div class="nav-dropdown" data-dropdown>
                            <button class="nav-dropdown-btn no-neo {{ request()->routeIs('singles.*') || request()->routeIs('albums.*') || request()->routeIs('setlists.*') ? 'is-active' : '' }}"
                                    aria-expanded="false" aria-haspopup="true">
                                <svg class="nav-ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="8" r="6"/><circle cx="8" cy="8" r="1.5"/></svg>
                                Diskografi
                                <svg class="nav-chevron" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 4.5L6 7.5L9 4.5"/></svg>
                            </button>
                            <div class="nav-dropdown-menu" role="menu">
                                <a href="{{ route('singles.index') }}" role="menuitem" class="{{ request()->routeIs('singles.*') ? 'is-active' : '' }}">Single</a>
                                <a href="{{ route('albums.index') }}" role="menuitem" class="{{ request()->routeIs('albums.*') ? 'is-active' : '' }}">Album</a>
                                <a href="{{ route('setlists.index') }}" role="menuitem" class="{{ request()->routeIs('setlists.*') ? 'is-active' : '' }}">Setlist</a>
                            </div>
                        </div>

                        <div class="nav-dropdown" data-dropdown>
                            <button class="nav-dropdown-btn no-neo {{ request()->routeIs('members.*') || request()->routeIs('captains.*') || request()->routeIs('statistik.*') || request()->routeIs('restrukturisasi.*') || request()->routeIs('calendar.*') || request()->routeIs('on-this-day.*') || request()->routeIs('birthday-countdown.*') ? 'is-active' : '' }}"
                                    aria-expanded="false" aria-haspopup="true">
                                <svg class="nav-ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2.5l5.5 2.5L8 7.5 2.5 5 8 2.5zM2.5 8L8 10.5 13.5 8M2.5 11L8 13.5 13.5 11"/></svg>
                                Data
                                <svg class="nav-chevron" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 4.5L6 7.5L9 4.5"/></svg>
                            </button>
                            <div class="nav-dropdown-menu" role="menu">
                                <a href="{{ route('members.index') }}" role="menuitem" class="{{ request()->routeIs('members.*') ? 'is-active' : '' }}">Member</a>
                                <a href="{{ route('captains.index') }}" role="menuitem" class="{{ request()->routeIs('captains.*') ? 'is-active' : '' }}">Kapten</a>
                                <a href="{{ route('statistik.index') }}" role="menuitem" class="{{ request()->routeIs('statistik.*') ? 'is-active' : '' }}">Statistik</a>
                                <a href="{{ route('restrukturisasi.index') }}" role="menuitem" class="{{ request()->routeIs('restrukturisasi.*') ? 'is-active' : '' }}">Restrukturisasi</a>
                                <a href="{{ route('calendar.index') }}" role="menuitem" class="{{ request()->routeIs('calendar.*') ? 'is-active' : '' }}">Kalender</a>
                                <a href="{{ route('on-this-day.index') }}" role="menuitem" class="{{ request()->routeIs('on-this-day.*') ? 'is-active' : '' }}">On This Day</a>
                                <a href="{{ route('birthday-countdown.index') }}" role="menuitem" class="{{ request()->routeIs('birthday-countdown.*') ? 'is-active' : '' }}">Ulang Tahun</a>
                            </div>
                        </div>

                        <div class="nav-dropdown" data-dropdown>
                            <button class="nav-dropdown-btn no-neo {{ request()->routeIs('peta.*') || request()->routeIs('team-timeline.*') || request()->routeIs('generation-survival.*') || request()->routeIs('song-origin.*') || request()->routeIs('discography-timeline.*') || request()->routeIs('network-graph.*') ? 'is-active' : '' }}"
                                    aria-expanded="false" aria-haspopup="true">
                                <svg class="nav-ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 13V9M6 13V4M9.5 13V7M13 13V5"/></svg>
                                Visualisasi
                                <svg class="nav-chevron" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 4.5L6 7.5L9 4.5"/></svg>
                            </button>
                            <div class="nav-dropdown-menu" role="menu">
                                <a href="{{ route('team-timeline.index') }}" role="menuitem" class="{{ request()->routeIs('team-timeline.*') ? 'is-active' : '' }}">Team Timeline</a>
                                <a href="{{ route('generation-survival.index') }}" role="menuitem" class="{{ request()->routeIs('generation-survival.*') ? 'is-active' : '' }}">Generation Survival</a>
                                <a href="{{ route('song-origin.index') }}" role="menuitem" class="{{ request()->routeIs('song-origin.*') ? 'is-active' : '' }}">Song Origin</a>
                                <a href="{{ route('discography-timeline.index') }}" role="menuitem" class="{{ request()->routeIs('discography-timeline.*') ? 'is-active' : '' }}">Timeline Diskografi</a>
                                <a href="{{ route('network-graph.index') }}" role="menuitem" class="{{ request()->routeIs('network-graph.*') ? 'is-active' : '' }}">Network Graph</a>
                                <a href="{{ route('peta.default') }}" role="menuitem" class="{{ request()->routeIs('peta.*') ? 'is-active' : '' }}">Peta</a>
                            </div>
                        </div>

                        <div class="nav-dropdown" data-dropdown>
                            <button class="nav-dropdown-btn no-neo {{ request()->routeIs('sorter.*') || request()->routeIs('gacha.*') || request()->routeIs('tradelist.*') || request()->routeIs('apps.*') ? 'is-active' : '' }}"
                                    aria-expanded="false" aria-haspopup="true">
                                <svg class="nav-ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5h4M11 5h2M3 11h2M9 11h4"/><circle cx="9" cy="5" r="1.6"/><circle cx="7" cy="11" r="1.6"/></svg>
                                Tools
                                <svg class="nav-chevron" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 4.5L6 7.5L9 4.5"/></svg>
                            </button>
                            <div class="nav-dropdown-menu" role="menu">
                                <a href="{{ route('sorter.index') }}" role="menuitem" class="{{ request()->routeIs('sorter.*') ? 'is-active' : '' }}">Sorter</a>
                                <a href="{{ route('gacha.index') }}" role="menuitem" class="{{ request()->routeIs('gacha.*') ? 'is-active' : '' }}">Gacha Simulator</a>
                                <a href="{{ route('tradelist.index') }}" role="menuitem" class="{{ request()->routeIs('tradelist.*') ? 'is-active' : '' }}">Tradelist</a>
                                <a href="{{ route('apps.index') }}" role="menuitem" class="{{ request()->routeIs('apps.*') ? 'is-active' : '' }}">Aplikasi</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <button id="darkToggle" class="no-neo" onclick="toggleDark()" aria-label="Toggle dark mode"
                            style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;background:none;border:1px solid var(--jkt-border);border-radius:10px;cursor:pointer;font-size:18px;transition:background .15s,border-color .15s;">
                        <span id="darkIcon">🌙</span>
                    </button>
                    <a href="{{ route('admin.home') }}"
                       class="no-neo text-sm px-4 py-2 font-semibold rounded-full transition-colors"
                       style="background:var(--jkt-red, #E20514);color:#fff;text-decoration:none;box-shadow:0 1px 3px rgba(226,5,20,0.3);">
                        Admin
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
            <span style="font-weight:800;font-size:1.05rem;color:var(--jkt-text);">Menu</span>
            <button class="mobile-drawer-close no-neo" onclick="closeMobileNav()" aria-label="Tutup menu">&times;</button>
        </div>
        <div class="mobile-nav-section">
            <a href="{{ route('dashboard') }}" class="mobile-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">Beranda</a>
        </div>
        <div class="mobile-nav-section">
            <span class="mobile-nav-label">Diskografi</span>
            <a href="{{ route('singles.index') }}" class="mobile-nav-link {{ request()->routeIs('singles.*') ? 'is-active' : '' }}">Single</a>
            <a href="{{ route('albums.index') }}" class="mobile-nav-link {{ request()->routeIs('albums.*') ? 'is-active' : '' }}">Album</a>
            <a href="{{ route('setlists.index') }}" class="mobile-nav-link {{ request()->routeIs('setlists.*') ? 'is-active' : '' }}">Setlist</a>
        </div>
        <div class="mobile-nav-section">
            <span class="mobile-nav-label">Data</span>
            <a href="{{ route('members.index') }}" class="mobile-nav-link {{ request()->routeIs('members.*') ? 'is-active' : '' }}">Member</a>
            <a href="{{ route('captains.index') }}" class="mobile-nav-link {{ request()->routeIs('captains.*') ? 'is-active' : '' }}">Kapten</a>
            <a href="{{ route('statistik.index') }}" class="mobile-nav-link {{ request()->routeIs('statistik.*') ? 'is-active' : '' }}">Statistik</a>
            <a href="{{ route('restrukturisasi.index') }}" class="mobile-nav-link {{ request()->routeIs('restrukturisasi.*') ? 'is-active' : '' }}">Restrukturisasi</a>
            <a href="{{ route('calendar.index') }}" class="mobile-nav-link {{ request()->routeIs('calendar.*') ? 'is-active' : '' }}">Kalender</a>
            <a href="{{ route('on-this-day.index') }}" class="mobile-nav-link {{ request()->routeIs('on-this-day.*') ? 'is-active' : '' }}">On This Day</a>
            <a href="{{ route('birthday-countdown.index') }}" class="mobile-nav-link {{ request()->routeIs('birthday-countdown.*') ? 'is-active' : '' }}">Ulang Tahun</a>
        </div>
        <div class="mobile-nav-section">
            <span class="mobile-nav-label">Visualisasi</span>
            <a href="{{ route('team-timeline.index') }}" class="mobile-nav-link {{ request()->routeIs('team-timeline.*') ? 'is-active' : '' }}">Team Timeline</a>
            <a href="{{ route('generation-survival.index') }}" class="mobile-nav-link {{ request()->routeIs('generation-survival.*') ? 'is-active' : '' }}">Generation Survival</a>
            <a href="{{ route('song-origin.index') }}" class="mobile-nav-link {{ request()->routeIs('song-origin.*') ? 'is-active' : '' }}">Song Origin</a>
            <a href="{{ route('discography-timeline.index') }}" class="mobile-nav-link {{ request()->routeIs('discography-timeline.*') ? 'is-active' : '' }}">Timeline Diskografi</a>
            <a href="{{ route('network-graph.index') }}" class="mobile-nav-link {{ request()->routeIs('network-graph.*') ? 'is-active' : '' }}">Network Graph</a>
            <a href="{{ route('peta.default') }}" class="mobile-nav-link {{ request()->routeIs('peta.*') ? 'is-active' : '' }}">Peta</a>
        </div>
        <div class="mobile-nav-section">
            <span class="mobile-nav-label">Tools</span>
            <a href="{{ route('sorter.index') }}" class="mobile-nav-link {{ request()->routeIs('sorter.*') ? 'is-active' : '' }}">Sorter</a>
            <a href="{{ route('gacha.index') }}" class="mobile-nav-link {{ request()->routeIs('gacha.*') ? 'is-active' : '' }}">Gacha Simulator</a>
            <a href="{{ route('tradelist.index') }}" class="mobile-nav-link {{ request()->routeIs('tradelist.*') ? 'is-active' : '' }}">Tradelist</a>
            <a href="{{ route('apps.index') }}" class="mobile-nav-link {{ request()->routeIs('apps.*') ? 'is-active' : '' }}">Aplikasi</a>
        </div>
        <div class="mobile-nav-section">
            <a href="{{ route('admin.home') }}" class="mobile-nav-link" style="color:var(--jkt-red);">Admin</a>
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

    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    <footer class="mt-16" style="border-top: 1px solid var(--jkt-border, #E2E8F0); background:var(--jkt-white);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-3">
                    <div style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;font-weight:800;border-radius:8px;background:var(--jkt-red, #E20514);color:#fff;font-size:.95rem;">48</div>
                    <div>
                        <div style="font-weight:800;font-size:.95rem;color:var(--jkt-text);line-height:1.15;">JKT48 Database</div>
                        <div style="font-size:.8rem;color:var(--jkt-muted, #64748B);">Katalog member &amp; diskografi sejak 2011</div>
                    </div>
                </div>
                <nav aria-label="Tautan footer" style="font-size:.85rem;font-weight:600;display:flex;gap:20px;flex-wrap:wrap;">
                    <a href="{{ route('about') }}" style="color:var(--jkt-muted, #64748B);text-decoration:none;" class="footer-link">About</a>
                    <a href="{{ url('/about#contact') }}" style="color:var(--jkt-muted, #64748B);text-decoration:none;" class="footer-link">Contact</a>
                    <a href="mailto:jkt48newfans@gmail.com" style="color:var(--jkt-muted, #64748B);text-decoration:none;" class="footer-link">Email</a>
                    <a href="{{ url('/api/docs') }}" style="color:var(--jkt-muted, #64748B);text-decoration:none;" class="footer-link">API</a>
                    <a href="{{ route('changelog') }}" style="color:var(--jkt-muted, #64748B);text-decoration:none;" class="footer-link">Changelog</a>
                    <a href="{{ route('privacy') }}" style="color:var(--jkt-muted, #64748B);text-decoration:none;" class="footer-link">Privasi</a>
                    <a href="{{ route('license') }}" style="color:var(--jkt-muted, #64748B);text-decoration:none;" class="footer-link">Lisensi</a>
                </nav>
            </div>
            <div style="border-top:1px solid var(--jkt-border, #E2E8F0);margin-top:24px;padding-top:16px;font-size:.78rem;color:var(--jkt-muted, #64748B);">
                &copy; {{ date('Y') }} JKT48 Database &middot; Data-driven fan project. Proyek penggemar, tidak berafiliasi resmi dengan JKT48.
            </div>
        </div>
    </footer>
    <script>
    function toggleDark() {
        document.documentElement.classList.toggle('dark');
        var isDark = document.documentElement.classList.contains('dark');
        localStorage.setItem('jkt48-dark', isDark ? '1' : '0');
        document.getElementById('darkIcon').textContent = isDark ? '☀️' : '🌙';
    }
    (function() {
        if (localStorage.getItem('jkt48-dark') === '1') {
            document.documentElement.classList.add('dark');
            var icon = document.getElementById('darkIcon');
            if (icon) icon.textContent = '☀️';
        }
    })();
    </script>
    <script>
    (function() {
        if (typeof navigator === 'undefined' || !navigator.modelContext) return;
        var mc = navigator.modelContext;
        if (typeof mc.registerTool !== 'function') return;

        mc.registerTool({
            name: 'search_members',
            description: 'Search JKT48 members by name. Returns JSON array of matching members.',
            inputSchema: {
                type: 'object',
                properties: {
                    query: { type: 'string', description: 'Member name to search for' }
                },
                required: ['query']
            },
            execute: function(input) {
                return fetch('/api/v1/members?search=' + encodeURIComponent(input.query))
                    .then(function(r) { return r.json(); });
            }
        });

        mc.registerTool({
            name: 'get_statistics',
            description: 'Get aggregate JKT48 statistics: total members, active count, generations, singles.',
            inputSchema: { type: 'object', properties: {} },
            execute: function() {
                return fetch('/api/v1/statistics').then(function(r) { return r.json(); });
            }
        });

        mc.registerTool({
            name: 'list_singles',
            description: 'List all JKT48 singles with release dates.',
            inputSchema: { type: 'object', properties: {} },
            execute: function() {
                return fetch('/api/v1/singles').then(function(r) { return r.json(); });
            }
        });
    })();
    </script>
    @stack('scripts')
</body>
</html>
