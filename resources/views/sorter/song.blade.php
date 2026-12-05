@extends('layouts.app')

@section('title', $sorterTitle . ' - JKT48 Database')

@section('content')
<style>
    .neo {
        color: var(--jkt-text, #020817);
        min-height: calc(100vh - 4rem);
    }
    .neo h1, .neo h2, .neo .display { font-weight: 800; letter-spacing: -0.025em; }
    .neo-card { border: 1px solid var(--jkt-border); border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); background: var(--jkt-white); }
    .neo-chip { border: 1px solid var(--jkt-border); border-radius: 10px; background: var(--jkt-white); font-weight: 600; transition: all .15s; }
    .neo-chip:hover { border-color: var(--jkt-red); background: var(--jkt-red-light); }
    .neo-btn {
        border: none; border-radius: 9999px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        font-weight: 700; color: var(--jkt-text); background: var(--jkt-white); border: 1px solid var(--jkt-border);
        transition: all .15s ease;
        display: inline-flex; align-items: center; justify-content: center;
    }
    .neo-btn:hover { background: var(--jkt-red-light); color: var(--jkt-red); border-color: var(--jkt-red); }
    .neo-btn:active, .neo-btn.is-pressed { transform: scale(0.97); }
    .neo-btn:focus-visible { outline: 2px solid var(--jkt-red); outline-offset: 2px; }
    .neo-btn:disabled { opacity: .45; cursor: not-allowed; transform: none; }
    .neo-btn:disabled:hover { transform: none; background: var(--jkt-white); color: var(--jkt-text); border-color: var(--jkt-border); }

    .neo-btn-yellow { background: #FEF3C7; color: #92400E; border-color: #FDE68A; }
    .neo-btn-yellow:hover { background: #FDE68A; }
    .neo-btn-pink { background: var(--jkt-red); color: #fff; border-color: var(--jkt-red); }
    .neo-btn-pink:hover { background: var(--jkt-red-dark, #B8040F); color: #fff; border-color: var(--jkt-red-dark); }
    .neo-btn-lime { background: #D1FAE5; color: #065F46; border-color: #A7F3D0; }
    .neo-btn-lime:hover { background: #A7F3D0; }
    .neo-btn-red { background: #FEE2E2; color: #991B1B; border-color: #FECACA; }
    .neo-btn-red:hover { background: #FECACA; }
    .neo-btn-black { background: var(--jkt-text); color: #fff; border-color: var(--jkt-text); }

    .neo-tile {
        border: 1px solid var(--jkt-border); border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        background: var(--jkt-white); transition: all .15s ease;
        cursor: pointer;
    }
    .neo-tile:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); border-color: var(--jkt-red); }
    .neo-tile:active, .neo-tile.is-pressed { transform: scale(0.98); }
    .neo-tile:focus-visible { outline: 2px solid var(--jkt-red); outline-offset: 2px; }

    .neo-avatar { border: 3px solid #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.12); background: var(--jkt-red-light); }
    .neo-input { border: 1px solid var(--jkt-border); border-radius: 10px; background: var(--jkt-white); font-weight: 600; color: var(--jkt-text); padding: .6rem .8rem; transition: all .15s; }
    .neo-input:focus-visible { outline: none; border-color: var(--jkt-red); box-shadow: 0 0 0 3px rgba(226,5,20,0.15); }

    .neo-check { appearance: none; width: 22px; height: 22px; border: 2px solid var(--jkt-border); border-radius: 6px; background: var(--jkt-white); display: inline-grid; place-content: center; cursor: pointer; flex-shrink: 0; transition: all .15s; }
    .neo-check:checked { background: var(--jkt-red); border-color: var(--jkt-red); }
    .neo-check:checked::before { content: ''; width: 10px; height: 10px; background: var(--jkt-white); border-radius: 2px; }
    .neo-check:focus-visible { outline: 2px solid var(--jkt-red); outline-offset: 2px; }

    .neo-progress-outer { border: 1px solid var(--jkt-border); border-radius: 9999px; background: var(--jkt-bg); height: 22px; padding: 3px; overflow: hidden; }
    .neo-progress-inner { background: var(--jkt-red); border-radius: 9999px; height: 100%; transition: width .2s ease; }

    .neo-kbd { border: 1px solid var(--jkt-border); border-radius: 6px; background: var(--jkt-bg); padding: 2px 8px; font-weight: 700; font-size: 11px; box-shadow: 0 1px 2px rgba(0,0,0,0.06); }

    .neo-rank-toggle { border: 1px solid var(--jkt-border); font-weight: 700; background: var(--jkt-white); padding: .4rem .8rem; border-radius: 8px; transition: all .15s; }
    .neo-rank-toggle.is-active { background: var(--jkt-red); color: #fff; border-color: var(--jkt-red); }
    .neo-rank-toggle:hover:not(.is-active) { background: var(--jkt-red-light); color: var(--jkt-red); border-color: var(--jkt-red); }
    .neo-rank-toggle:focus-visible { outline: 2px solid var(--jkt-red); outline-offset: 2px; }

    .neo-badge-aktif { background: #D1FAE5; border: none; border-radius: 9999px; font-weight: 700; padding: 2px 10px; color: #065F46; }
    .neo-badge-lulus { background: var(--jkt-bg); border: none; border-radius: 9999px; font-weight: 700; padding: 2px 10px; color: #64748B; }

    @media (prefers-reduced-motion: reduce) {
        .neo-tile, .neo-tile:hover, .neo-tile:active, .neo-tile.is-pressed,
        .neo-btn, .neo-btn:hover, .neo-btn:active, .neo-btn.is-pressed,
        .neo-progress-inner {
            transition: none; transform: none;
        }
    }
</style>

<div class="neo">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        <div class="text-xs font-bold mb-2">
            <a href="{{ route('sorter.index') }}" class="underline">SORTER</a>
            <span class="mx-1">/</span>
            <span>SONG</span>
        </div>
        <h1 class="text-4xl sm:text-5xl mb-2">{{ $sorterTitle }}</h1>
        <p class="font-medium">{{ $sorterSubtitle }}</p>
    </div>

    {{-- ============ STAGE: FILTER ============ --}}
    <section id="stage-filter" class="neo-card p-6">
        <h2 class="text-xl mb-5">PILIH LAGU YANG IKUT DI-SORT</h2>

        <div class="mb-5">
            <div class="display text-sm mb-3">STATUS RILIS</div>
            <div class="flex flex-wrap gap-3">
                <label class="inline-flex items-center gap-2 cursor-pointer neo-chip px-3 py-2">
                    <input type="checkbox" class="filter-released neo-check" value="released" checked>
                    <span class="font-bold">SUDAH RILIS</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer neo-chip px-3 py-2">
                    <input type="checkbox" class="filter-released neo-check" value="unreleased">
                    <span class="font-bold">BELUM RILIS</span>
                </label>
            </div>
        </div>

        <div class="mb-5">
            <div class="flex items-center justify-between mb-3">
                <div class="display text-sm">ASAL GRUP</div>
                <div class="flex gap-2">
                    <button type="button" id="origin-all" class="neo-btn neo-btn-lime px-3 py-1 text-xs">PILIH SEMUA</button>
                    <button type="button" id="origin-none" class="neo-btn px-3 py-1 text-xs">KOSONGKAN</button>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                @foreach ($originGroups as $og)
                    <label class="inline-flex items-center gap-2 cursor-pointer neo-chip px-3 py-2">
                        <input type="checkbox" class="filter-origin neo-check" value="{{ $og }}" checked>
                        <span class="truncate font-bold">{{ $og }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="mb-5">
            <div class="display text-sm mb-3">CARI JUDUL</div>
            <input type="text" id="filter-search" class="neo-input w-full" placeholder="Cari lagu (contoh: Heavy Rotation)">
        </div>

        <div class="flex items-center justify-between border-t border-slate-200 pt-4">
            <div class="font-bold">
                <span id="filter-count" class="display text-2xl">0</span> LAGU TERPILIH
                <span id="filter-hint" class="text-xs font-medium ml-2">(minimal 2)</span>
            </div>
            <button type="button" id="btn-start" class="neo-btn neo-btn-pink px-6 py-3 text-sm" disabled>
                MULAI SORTER
            </button>
        </div>
    </section>

    {{-- ============ STAGE: SORTING ============ --}}
    <section id="stage-sort" class="hidden">
        <div class="neo-card p-6">
            <div class="flex items-center justify-between mb-4 flex-wrap gap-2">
                <div class="display text-sm">
                    PERBANDINGAN #<span id="battle-num">1</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" id="btn-undo" class="neo-btn px-3 py-1.5 text-xs" disabled>UNDO</button>
                    <button type="button" id="btn-restart" class="neo-btn neo-btn-red px-3 py-1.5 text-xs">RESTART</button>
                </div>
            </div>

            <div class="mb-6">
                <div class="flex justify-between text-xs font-bold mb-2">
                    <span>PROGRESS</span>
                    <span><span id="progress-pct">0</span>%</span>
                </div>
                <div class="neo-progress-outer">
                    <div id="progress-bar" class="neo-progress-inner" style="width: 0%"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-[1fr_auto_1fr] gap-6 items-stretch">
                <button type="button" id="card-left" class="neo-tile p-5 flex flex-col items-center">
                    <div class="w-32 h-32 sm:w-40 sm:h-40 overflow-hidden neo-avatar mb-3">
                        <img id="img-left" alt="" class="w-full h-full object-cover hidden">
                        <div id="ph-left" class="w-full h-full flex items-center justify-center text-4xl display text-black"></div>
                    </div>
                    <div id="name-left" class="display text-lg text-center"></div>
                    <div id="sub-left" class="text-xs font-bold mt-1 text-center"></div>
                </button>

                <div class="flex md:flex-col items-center justify-center gap-3">
                    <button type="button" id="card-tie" class="neo-btn neo-btn-yellow px-5 py-2.5 text-sm">SERI</button>
                    <div class="display text-xs hidden md:block">VS</div>
                </div>

                <button type="button" id="card-right" class="neo-tile p-5 flex flex-col items-center">
                    <div class="w-32 h-32 sm:w-40 sm:h-40 overflow-hidden neo-avatar mb-3">
                        <img id="img-right" alt="" class="w-full h-full object-cover hidden">
                        <div id="ph-right" class="w-full h-full flex items-center justify-center text-4xl display text-black"></div>
                    </div>
                    <div id="name-right" class="display text-lg text-center"></div>
                    <div id="sub-right" class="text-xs font-bold mt-1 text-center"></div>
                </button>
            </div>

            <div class="mt-5 text-center text-xs font-bold">
                Tip: <kbd class="neo-kbd">←</kbd> <kbd class="neo-kbd">→</kbd> <kbd class="neo-kbd">↓</kbd> (seri) <kbd class="neo-kbd">U</kbd> (undo)
            </div>
        </div>
    </section>

    {{-- ============ STAGE: RESULT ============ --}}
    <section id="stage-result" class="hidden">
        <div class="neo-card p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-2xl">HASIL PERINGKAT</h2>
                    <p class="text-xs font-bold mt-1">Berdasarkan pilihan yang kamu buat.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex text-xs">
                        <button type="button" data-rank="unique" class="rank-toggle neo-rank-toggle is-active">UNIK</button>
                        <button type="button" data-rank="seq"    class="rank-toggle neo-rank-toggle" style="border-left: 0;">TIE 1,1,2,3</button>
                        <button type="button" data-rank="skip"   class="rank-toggle neo-rank-toggle" style="border-left: 0;">TIE 1,1,3,4</button>
                    </div>
                    <button type="button" id="btn-copy" class="neo-btn neo-btn-lime px-3 py-1.5 text-xs">SALIN TEKS</button>
                    <button type="button" id="btn-shot" class="neo-btn neo-btn-yellow px-3 py-1.5 text-xs">SCREENSHOT</button>
                    <button type="button" id="btn-again" class="neo-btn neo-btn-pink px-3 py-1.5 text-xs">SORT LAGI</button>
                </div>
            </div>

            <div id="result-list" class="space-y-3"></div>
        </div>
    </section>

</div>
</div>

<script>
    window.SORTER_ITEMS = @json($items);
</script>
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js" defer></script>
<script src="{{ asset('js/sorter-core.js') }}?v=1"></script>
<script src="{{ asset('js/sorter-song.js') }}?v=1"></script>
@endsection
