@extends('layouts.app')

@section('title', 'Changelog - JKT48 Database')

@push('head')
<meta name="description" content="Riwayat perubahan dan catatan rilis JKT48 Database — fitur baru, perbaikan, dan pembaruan desain.">
<link rel="canonical" href="{{ url('/changelog') }}">
@endpush

@section('content')
<style>
    .cl-list { list-style: disc; padding-left: 1.25rem; }
    .cl-list li { margin-bottom: .4rem; }
    .cl-list li::marker { color: var(--jkt-red); }
</style>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <header class="mb-10">
        <span aria-hidden="true" style="display:block;width:44px;height:4px;background:var(--jkt-red);border-radius:2px;margin-bottom:1.25rem;"></span>
        <h1 class="font-black tracking-tight" style="font-size:clamp(2rem,4.5vw,3rem);line-height:1.1;color:var(--jkt-text);margin:0;">Changelog</h1>
        <p class="mt-3 text-base md:text-lg" style="color:var(--jkt-muted);max-width:42rem;">
            Catatan rilis JKT48 Database — fitur baru, perbaikan, dan pembaruan desain dari waktu ke waktu.
        </p>
    </header>

    @php
        $releases = [
            [
                'date' => '1 Januari 2027',
                'tag' => 'Desain',
                'title' => 'Desain ulang editorial',
                'items' => [
                    'Tema "editorial minimal" menyeluruh: bayangan lembut, kartu membulat, border dikurangi, merah sebagai aksen kecil, dan kontras tipografi lebih tegas.',
                    'Beranda, kartu daftar, halaman detail, filter, dan empty-state dirapikan agar seirama.',
                    'Halaman visualisasi diselaraskan — band header warna diganti header polos, palet kategori chart dipertahankan.',
                    'Footer editorial baru, plus aksesibilitas: skip-to-content, dukungan prefers-reduced-motion, dan ring fokus keyboard.',
                    'Halaman About, dokumentasi API, dashboard admin, form admin, dokumentasi bot, dan login diselaraskan ke tema yang sama.',
                ],
            ],
            [
                'date' => '26 Desember 2026',
                'tag' => 'Fitur',
                'title' => 'Fan tools baru',
                'items' => [
                    'Birthday Countdown — hitung mundur ulang tahun tiap member aktif.',
                    'Gacha Simulator — tarik member dengan rarity SSR/SR/R otomatis.',
                    'Tradelist — alat membuat daftar want/trade photo per generasi.',
                ],
            ],
            [
                'date' => '6 Desember 2026',
                'tag' => 'Fitur',
                'title' => 'Dark mode, agent-readiness & performa',
                'items' => [
                    'Dark mode dengan toggle, disimpan di localStorage.',
                    'Agent-readiness: sitemap.xml, robots.txt, JSON-LD, llms.txt, MCP server card, dan WebMCP tools.',
                    'Fun facts di halaman Statistik.',
                    'Performa: Tailwind CDN diganti build Vite.',
                ],
            ],
            [
                'date' => '5 Desember 2026',
                'tag' => 'Desain',
                'title' => 'Sistem desain modern & visualisasi',
                'items' => [
                    'Desain ulang penuh ke design system JKT48 modern.',
                    'Lima halaman visualisasi baru + dropdown Visualisasi.',
                    'Team Composition Timeline + navbar dengan dropdown.',
                    'Panel admin dan halaman login diselaraskan.',
                ],
            ],
            [
                'date' => '4 September 2026',
                'tag' => 'Fitur',
                'title' => 'Song Sorter & API diskografi',
                'items' => [
                    'Song Sorter dengan core sorter yang digeneralisasi.',
                    'REST API diskografi (lagu, album, coupling, setlist, sub-unit, lokasi MV).',
                ],
            ],
        ];
    @endphp

    <div class="space-y-6">
        @foreach ($releases as $rel)
            <div class="p-6" style="background:var(--jkt-white);border-radius:var(--jkt-radius, 12px);box-shadow:var(--jkt-shadow);">
                <div class="flex items-center gap-3 flex-wrap mb-2">
                    <span class="text-xs font-bold uppercase px-2.5 py-1 rounded-full" style="background:var(--jkt-red-light);color:var(--jkt-red);letter-spacing:.03em;">{{ $rel['tag'] }}</span>
                    <span class="text-sm font-medium" style="color:var(--jkt-muted);">{{ $rel['date'] }}</span>
                </div>
                <h2 class="text-xl font-bold tracking-tight mb-3" style="color:var(--jkt-text);">{{ $rel['title'] }}</h2>
                <ul class="cl-list text-sm" style="color:var(--jkt-muted);line-height:1.6;">
                    @foreach ($rel['items'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>

    <p class="text-sm mt-8" style="color:var(--jkt-muted);">
        Riwayat teknis lengkap tersedia di
        <a href="https://github.com/Rebornian48/data/blob/main/CHANGELOG.md" target="_blank" rel="noopener noreferrer" class="hover:underline" style="color:var(--jkt-red);font-weight:600;">CHANGELOG.md</a>
        di repositori.
    </p>
</div>
@endsection
