@extends('layouts.app')

@section('title', 'Kebijakan Privasi - JKT48 Database')

@push('head')
<meta name="description" content="Kebijakan privasi JKT48 Database — data apa yang dikumpulkan, cookie, dan bagaimana informasi ditangani.">
<link rel="canonical" href="{{ url('/privacy') }}">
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
</style>
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 legal-body">
    <header class="mb-10">
        <span aria-hidden="true" style="display:block;width:44px;height:4px;background:var(--jkt-red);border-radius:2px;margin-bottom:1.25rem;"></span>
        <h1 class="font-black tracking-tight" style="font-size:clamp(2rem,4.5vw,3rem);line-height:1.1;color:var(--jkt-text);margin:0;">Kebijakan Privasi</h1>
        <p class="mt-3 text-base md:text-lg" style="color:var(--jkt-muted);max-width:42rem;">
            Ringkas dan jujur: situs ini mengumpulkan sesedikit mungkin data. Berlaku sejak 1 Januari 2027.
        </p>
    </header>

    <div class="p-6 md:p-8 space-y-6" style="background:var(--jkt-white);border-radius:var(--jkt-radius, 12px);box-shadow:var(--jkt-shadow);">
        <div>
            <h2>Tentang situs ini</h2>
            <p>JKT48 Database adalah proyek penggemar non-komersial yang mengkatalogkan member, diskografi, dan sejarah JKT48 dari sumber publik. Situs ini tidak berafiliasi resmi dengan JKT48 atau manajemennya.</p>
        </div>

        <div>
            <h2>Data yang kami kumpulkan</h2>
            <ul>
                <li><strong>Pengunjung umum:</strong> Anda tidak perlu membuat akun. Kami tidak meminta, menyimpan, atau menjual data pribadi Anda.</li>
                <li><strong>Log server standar:</strong> seperti situs web pada umumnya, server hosting dapat mencatat alamat IP, jenis browser, dan halaman yang diakses untuk keamanan dan diagnostik. Log ini tidak kami gunakan untuk melacak individu.</li>
                <li><strong>Area admin:</strong> hanya pengelola yang login. Sesi login disimpan lewat satu cookie sesi untuk menjaga Anda tetap masuk.</li>
            </ul>
        </div>

        <div>
            <h2>Cookie</h2>
            <p>Kami hanya memakai cookie teknis yang diperlukan: cookie sesi Laravel (dan token keamanan CSRF) untuk area admin. Preferensi tampilan seperti mode gelap disimpan di <em>localStorage</em> browser Anda, bukan cookie, dan tidak pernah dikirim ke server. Tidak ada cookie iklan atau pelacakan.</p>
        </div>

        <div>
            <h2>Analitik & pihak ketiga</h2>
            <p>Tidak ada analitik pihak ketiga, piksel pelacak, atau skrip iklan di situs ini. Beberapa aset (font dan pustaka antarmuka dokumentasi) dimuat dari CDN publik; penyedia CDN dapat melihat permintaan aset tersebut sesuai kebijakan mereka sendiri.</p>
        </div>

        <div>
            <h2>API publik</h2>
            <p>JKT48 Database menyediakan REST API publik yang bersifat read-only dan tanpa autentikasi. Permintaan ke API tidak memerlukan data pribadi. Lihat <a href="{{ url('/api/docs') }}">dokumentasi API</a>.</p>
        </div>

        <div>
            <h2>Data & pelatihan otomatis</h2>
            <p>Data di situs ini berasal dari sumber publik untuk keperluan referensi dan edukasi penggemar. Sesuai sinyal di <code>robots.txt</code>, pengindeksan untuk pencarian diizinkan, tetapi pelatihan model otomatis tidak diizinkan.</p>
        </div>

        <div>
            <h2>Perubahan & kontak</h2>
            <p>Kebijakan ini dapat diperbarui sewaktu-waktu; tanggal berlaku di atas akan menyesuaikan. Ada pertanyaan atau permintaan koreksi data? Hubungi <a href="mailto:jkt48newfans@gmail.com">jkt48newfans@gmail.com</a>.</p>
        </div>
    </div>
</div>
@endsection
