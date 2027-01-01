<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title', 'JKT48 Database')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="{{ asset('css/neo.css') }}?v=5">
    <script>if(localStorage.getItem('jkt48-dark')==='1')document.documentElement.classList.add('dark');</script>
    <style>
        .sidebar-link { color: var(--jkt-text, #020817); }
        .sidebar-link:hover:not(.active) {
            background: var(--jkt-bg, #F8FAFC) !important;
        }
        .sidebar-link.active {
            background: var(--jkt-red-light, #FCE6E8) !important;
            color: var(--jkt-red, #E20514) !important;
            border-right: 3px solid var(--jkt-red, #E20514) !important;
        }
        table.sortable thead th {
            background: var(--jkt-bg, #F8FAFC) !important;
            color: var(--jkt-muted, #64748B) !important;
            font-weight: 700;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            border-bottom: 1px solid var(--jkt-border, #E2E8F0) !important;
        }
        table.sortable thead th[data-sortable="true"] {
            cursor: pointer;
            user-select: none;
        }
        table.sortable thead th[data-sortable="true"]:hover {
            background: var(--jkt-border, #E2E8F0) !important;
            color: var(--jkt-text, #020817) !important;
        }
        table.sortable thead th[data-sortable="true"]::after {
            content: " \2195";
            opacity: .4;
            font-size: .8em;
        }
        table.sortable thead th.sort-asc::after { content: " \25B2"; opacity: 1; }
        table.sortable thead th.sort-desc::after { content: " \25BC"; opacity: 1; }
        .admin-filter-btn {
            background: var(--jkt-red, #E20514);
            color: #fff;
            font-weight: 700;
            border: none;
            border-radius: 9999px;
            padding: 6px 16px;
        }
        .admin-filter-btn:hover { background: var(--jkt-red-dark, #B8040F); }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('table.sortable').forEach(function (table) {
                var ths = table.querySelectorAll('thead th');
                ths.forEach(function (th, idx) {
                    if (th.hasAttribute('data-nosort')) return;
                    th.setAttribute('data-sortable', 'true');
                    th.addEventListener('click', function () {
                        var tbody = table.querySelector('tbody');
                        var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr')).filter(function (r) {
                            return r.children.length === ths.length;
                        });
                        var asc = !th.classList.contains('sort-asc');
                        ths.forEach(function (x) { x.classList.remove('sort-asc', 'sort-desc'); });
                        th.classList.add(asc ? 'sort-asc' : 'sort-desc');
                        rows.sort(function (a, b) {
                            var av = (a.children[idx].getAttribute('data-sort') || a.children[idx].textContent).trim();
                            var bv = (b.children[idx].getAttribute('data-sort') || b.children[idx].textContent).trim();
                            var na = parseFloat(av.replace(/[^\d.\-]/g, ''));
                            var nb = parseFloat(bv.replace(/[^\d.\-]/g, ''));
                            if (!isNaN(na) && !isNaN(nb) && av.match(/\d/) && bv.match(/\d/)) {
                                return asc ? na - nb : nb - na;
                            }
                            return asc ? av.localeCompare(bv, 'id') : bv.localeCompare(av, 'id');
                        });
                        rows.forEach(function (r) { tbody.appendChild(r); });
                    });
                });
            });
        });
    </script>
</head>
<body class="neo-body">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="w-64 flex flex-col" style="background:var(--jkt-white);border-right:1px solid var(--jkt-border, #E2E8F0);">
            <div class="p-5 flex items-center gap-3" style="border-bottom:1px solid var(--jkt-border, #E2E8F0);">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <div class="w-10 h-10 flex items-center justify-center text-white font-extrabold rounded-lg" style="background:var(--jkt-red, #E20514);">
                        48
                    </div>
                    <div>
                        <div class="font-extrabold" style="color:var(--jkt-text, #020817);">JKT48 Admin</div>
                        <div class="text-xs font-medium" style="color:var(--jkt-muted, #64748B);">Database Panel</div>
                    </div>
                </a>
            </div>

            <nav class="flex-1 py-4">
                <div class="px-4 mx-2 mb-2 text-xs font-bold uppercase tracking-wider" style="color:var(--jkt-muted, #64748B);">
                    Management
                </div>
                <a href="{{ route('admin.members.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.members.*') ? 'active' : '' }}" style="color:var(--jkt-text, #020817);">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Member
                </a>
                <a href="{{ route('admin.generations.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.generations.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    Generasi
                </a>
                <a href="{{ route('admin.singles.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.singles.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                    </svg>
                    Single
                </a>
                <a href="{{ route('admin.teams.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.teams.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M9 20H4v-2a3 3 0 015.356-1.857M15 7a3 3 0 11-6 0 3 3 0 016 0zM7 10a2 2 0 100-4 2 2 0 000 4zm10 0a2 2 0 100-4 2 2 0 000 4z"/>
                    </svg>
                    Tim
                </a>
                <a href="{{ route('admin.captains.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.captains.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                    Kapten
                </a>
                <a href="{{ route('admin.maps.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.maps.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                    Peta
                </a>

                <div class="px-4 mx-2 mt-4 mb-2 text-xs font-bold uppercase tracking-wider" style="color:var(--jkt-muted, #64748B);">
                    Diskografi
                </div>
                <a href="{{ route('admin.songs.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.songs.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/></svg>
                    Lagu
                </a>
                <a href="{{ route('admin.albums.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.albums.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><circle cx="12" cy="12" r="9" stroke-linejoin="round"/><circle cx="12" cy="12" r="3"/></svg>
                    Album / EP
                </a>
                <a href="{{ route('admin.setlists.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.setlists.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/></svg>
                    Setlist
                </a>
                <a href="{{ route('admin.coupling-songs.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.coupling-songs.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4zM14 14h6v6h-6zM14 4h6v6h-6zM4 14h6v6H4z"/></svg>
                    Coupling
                </a>
                <a href="{{ route('admin.sub-units.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.sub-units.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M9 7a3 3 0 116 0 3 3 0 01-6 0z"/></svg>
                    Sub-unit
                </a>
                <a href="{{ route('admin.mv-locations.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.mv-locations.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Lokasi MV
                </a>

                <div class="px-4 mx-2 mt-4 mb-2 text-xs font-bold uppercase tracking-wider" style="color:var(--jkt-muted, #64748B);">
                    Komunitas
                </div>
                <a href="{{ route('admin.applications.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.applications.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h5a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM13 5a1 1 0 011-1h5a1 1 0 011 1v5a1 1 0 01-1 1h-5a1 1 0 01-1-1V5zM4 14a1 1 0 011-1h5a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1v-5zM13 14a1 1 0 011-1h5a1 1 0 011 1v5a1 1 0 01-1 1h-5a1 1 0 01-1-1v-5z"/></svg>
                    Aplikasi
                </a>

                <div class="px-4 mx-2 mt-4 mb-2 text-xs font-bold uppercase tracking-wider" style="color:var(--jkt-muted, #64748B);">
                    Dokumentasi
                </div>
                <a href="{{ route('admin.docs.api') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.docs.api') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                    </svg>
                    API
                </a>
                <a href="{{ route('admin.docs.telegram') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.docs.telegram') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/>
                    </svg>
                    Telegram Bot
                </a>
                <a href="{{ route('admin.docs.discord') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.docs.discord') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.87 9.87 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    Discord Bot
                </a>

                <div class="px-4 mx-2 mt-4 mb-2 text-xs font-bold uppercase tracking-wider" style="color:var(--jkt-muted, #64748B);">
                    Akun
                </div>
                <a href="{{ route('admin.password.edit') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-lg mx-2 {{ request()->routeIs('admin.password.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Ubah Password
                </a>
            </nav>

            <div class="p-4 mx-2 space-y-2" style="border-top:1px solid var(--jkt-border, #E2E8F0);">
                <a href="{{ route('dashboard') }}" class="text-sm font-semibold hover:underline flex items-center gap-2" style="color:var(--jkt-muted, #64748B);">
                    &larr; Kembali ke beranda
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-bold flex items-center justify-center gap-2 w-full px-3 py-2 rounded-lg text-white" style="background:var(--jkt-red, #E20514);">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main content --}}
        <div class="flex-1 overflow-x-auto">
            <header class="px-8 py-4" style="background:var(--jkt-white);border-bottom:1px solid var(--jkt-border, #E2E8F0);">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-extrabold" style="color:var(--jkt-text, #020817);">@yield('page_title', 'Beranda')</h1>
                    <button class="no-neo" onclick="toggleDark()" aria-label="Toggle dark mode"
                            style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;background:none;border:1px solid var(--jkt-border);border-radius:10px;cursor:pointer;font-size:18px;">
                        <span id="darkIcon">🌙</span>
                    </button>
                </div>
                @hasSection('page_subtitle')
                    <p class="text-sm font-medium mt-1" style="color:var(--jkt-muted, #64748B);">@yield('page_subtitle')</p>
                @endif
            </header>

            <div class="p-8">
                @if (session('success'))
                    <div class="mb-6 px-4 py-3 flex items-center gap-2 rounded-lg font-bold text-sm" style="background:#D1FAE5;color:#065F46;">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-6 px-4 py-3 rounded-lg font-bold text-sm" style="background:#FEE2E2;color:#991B1B;">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
    <script>
    function toggleDark() {
        document.documentElement.classList.toggle('dark');
        var isDark = document.documentElement.classList.contains('dark');
        localStorage.setItem('jkt48-dark', isDark ? '1' : '0');
        document.getElementById('darkIcon').textContent = isDark ? '☀️' : '🌙';
    }
    (function() {
        if (localStorage.getItem('jkt48-dark') === '1') {
            var icon = document.getElementById('darkIcon');
            if (icon) icon.textContent = '☀️';
        }
    })();
    </script>
</body>
</html>
