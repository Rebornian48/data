@extends('layouts.app')

@section('title', 'Sorter - JKT48 Database')

@section('content')
<style>
    .sorter-tile {
        display: block; background: var(--jkt-white); border: 1px solid var(--jkt-border); border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08); transition: transform .2s ease, box-shadow .2s ease;
        text-decoration: none; color: var(--jkt-text);
    }
    .sorter-tile:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
    .sorter-tile:active { transform: translateY(0); }
    .sorter-tile:focus-visible { outline: 2px solid var(--jkt-red); outline-offset: 2px; }
    .sorter-icon {
        width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 1.25rem; color: #fff; shrink: 0;
    }
</style>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="text-4xl sm:text-5xl font-extrabold mb-2" style="color:var(--jkt-text);letter-spacing:-0.03em;">JKT48 Sorter</h1>
        <p style="color:var(--jkt-muted);">Urutkan berbagai koleksi JKT48 lewat perbandingan berpasangan.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <a href="{{ route('sorter.show', 'member') }}" class="sorter-tile p-6">
            <div class="flex items-start gap-4">
                <div class="sorter-icon" style="background:var(--jkt-red);">M</div>
                <div>
                    <div class="text-lg font-bold" style="color:var(--jkt-text);">Member Sorter</div>
                    <div class="text-sm mt-1" style="color:var(--jkt-muted);">Urutkan member JKT48 favoritmu. Filter per generasi &amp; status.</div>
                </div>
            </div>
        </a>

        <a href="{{ route('sorter.show', 'song') }}" class="sorter-tile p-6">
            <div class="flex items-start gap-4">
                <div class="sorter-icon" style="background:#F59E0B;">S</div>
                <div>
                    <div class="text-lg font-bold" style="color:var(--jkt-text);">Song Sorter</div>
                    <div class="text-sm mt-1" style="color:var(--jkt-muted);">Urutkan lagu-lagu JKT48 favoritmu. Filter per asal grup, status rilis, dan pencarian judul.</div>
                </div>
            </div>
        </a>

        <div class="sorter-tile p-6" style="opacity:.6;cursor:default;">
            <div class="flex items-start gap-4">
                <div class="sorter-icon" style="background:#94A3B8;">?</div>
                <div>
                    <div class="text-lg font-bold" style="color:var(--jkt-text);">Segera Hadir</div>
                    <div class="text-sm mt-1" style="color:var(--jkt-muted);">Sorter setlist, album, dan koleksi lain akan menyusul.</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
