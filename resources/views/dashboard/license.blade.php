@extends('layouts.app')

@section('title', 'Lisensi - JKT48 Database')

@push('head')
<meta name="description" content="Lisensi JKT48 Database — lisensi kode sumber (MIT), ketentuan penggunaan data, dan hak atas gambar.">
<link rel="canonical" href="{{ url('/license') }}">
@endpush

@section('content')
<style>
    .legal-body h2 { font-size: 1.25rem; font-weight: 700; color: var(--jkt-text); margin-bottom: .5rem; }
    .legal-body p { color: var(--jkt-muted); line-height: 1.7; }
    .legal-body ul { list-style: disc; padding-left: 1.25rem; color: var(--jkt-muted); line-height: 1.7; }
    .legal-body ul li { margin-bottom: .4rem; }
    .legal-body ul li::marker { color: var(--jkt-red); }
    .legal-body a { color: var(--jkt-red); font-weight: 600; }
    .legal-body a:hover { text-decoration: underline; }
    .legal-body code { font-size: .85em; }
</style>
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 legal-body">
    <header class="mb-10">
        <span aria-hidden="true" style="display:block;width:44px;height:4px;background:var(--jkt-red);border-radius:2px;margin-bottom:1.25rem;"></span>
        <h1 class="font-black tracking-tight" style="font-size:clamp(2rem,4.5vw,3rem);line-height:1.1;color:var(--jkt-text);margin:0;">Lisensi</h1>
        <p class="mt-3 text-base md:text-lg" style="color:var(--jkt-muted);max-width:42rem;">
            Kode sumbernya terbuka; datanya bebas dipakai dengan atribusi. Gambar tetap milik pemiliknya.
        </p>
    </header>

    <div class="p-6 md:p-8 space-y-6" style="background:var(--jkt-white);border-radius:var(--jkt-radius, 12px);box-shadow:var(--jkt-shadow);">
        <div>
            <h2>Kode sumber — MIT License</h2>
            <p>Kode sumber JKT48 Database dirilis di bawah lisensi MIT: bebas dipakai, disalin, dimodifikasi, dan didistribusikan, selama pemberitahuan hak cipta dan lisensi disertakan. Perangkat lunak disediakan "apa adanya", tanpa jaminan. Teks lengkap ada di berkas <a href="https://github.com/Rebornian48/data/blob/main/LICENSE" target="_blank" rel="noopener noreferrer">LICENSE</a> pada repositori.</p>
        </div>

        <div>
            <h2>Data</h2>
            <p>Data di situs ini disediakan apa adanya untuk keperluan informasi dan edukasi penggemar. Anda boleh mengambil data lewat <a href="{{ url('/api/docs') }}">API</a> dan mereferensikannya secara bebas. Mohon sertakan kredit <strong>"JKT48 Database"</strong> saat memakai data ini di karya yang dipublikasikan.</p>
        </div>

        <div>
            <h2>Gambar & materi pihak ketiga</h2>
            <p>Foto, logo, dan materi terkait bersumber dari bahan yang tersedia untuk publik dan tetap menjadi milik pemiliknya masing-masing. Lisensi MIT di atas hanya berlaku untuk kode sumber, bukan untuk gambar atau materi milik pihak lain.</p>
        </div>

        <div>
            <h2>Pelatihan model otomatis</h2>
            <p>Pelatihan model secara otomatis atas konten situs ini tidak diizinkan, sesuai sinyal <code>Content-Signal: ai-train=no</code> pada <code>robots.txt</code>. Pengindeksan untuk pencarian dan kutipan dengan atribusi tetap diperbolehkan.</p>
        </div>

        <div>
            <h2>Afiliasi</h2>
            <p>Proyek ini adalah karya penggemar dan tidak berafiliasi resmi dengan JKT48 maupun manajemennya. Semua merek dagang adalah milik pemiliknya masing-masing.</p>
        </div>
    </div>
</div>
@endsection
