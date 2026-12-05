@extends('layouts.app')

@section('title', 'On This Day - JKT48 Database')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold mb-2" style="color:var(--jkt-text);letter-spacing:-0.025em;">On This Day</h1>
        <p class="text-sm" style="color:var(--jkt-muted);">
            Event JKT48 yang terjadi pada <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-semibold" style="background:var(--jkt-red-light);color:var(--jkt-red);">{{ $today->translatedFormat('d F') }}</span> sepanjang sejarah.
        </p>
    </div>

    @php
        $sections = [
            ['icon' => '🎂', 'title' => 'Ulang Tahun', 'color' => '#FEF3C7', 'accent' => '#92400E', 'items' => $birthdays, 'type' => 'birthday'],
            ['icon' => '🌟', 'title' => 'Debut / Bergabung', 'color' => '#D1FAE5', 'accent' => '#065F46', 'items' => $debuts, 'type' => 'debut'],
            ['icon' => '👋', 'title' => 'Kelulusan', 'color' => '#F1F5F9', 'accent' => '#475569', 'items' => $graduations, 'type' => 'graduation'],
            ['icon' => '💿', 'title' => 'Rilis Single', 'color' => '#FCE6E8', 'accent' => '#E20514', 'items' => $singleReleases, 'type' => 'single'],
            ['icon' => '📀', 'title' => 'Rilis Album', 'color' => '#DBEAFE', 'accent' => '#1E40AF', 'items' => $albumReleases, 'type' => 'album'],
        ];
        $hasAny = collect($sections)->sum(fn($s) => count($s['items']));
    @endphp

    @if ($hasAny === 0)
        <div class="p-8 text-center rounded-xl border border-slate-200 shadow-sm bg-white">
            <div class="text-xl font-extrabold mb-2" style="color:var(--jkt-text);">Tidak ada event</div>
            <p class="text-sm" style="color:var(--jkt-muted);">Tidak ada event JKT48 yang tercatat pada tanggal ini.</p>
        </div>
    @endif

    @foreach ($sections as $section)
        @if (count($section['items']) > 0)
        <div class="mb-5 rounded-xl border border-slate-200 shadow-sm bg-white overflow-hidden">
            <div class="flex items-center gap-3 px-5 py-3" style="background:{{ $section['color'] }};border-bottom:1px solid var(--jkt-border);">
                <span class="text-xl">{{ $section['icon'] }}</span>
                <span class="font-bold text-lg" style="color:{{ $section['accent'] }};">{{ $section['title'] }}</span>
                <span class="ml-auto px-3 py-0.5 text-xs font-bold rounded-full" style="background:var(--jkt-white);color:{{ $section['accent'] }};">{{ count($section['items']) }}</span>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach ($section['items'] as $item)
                <div class="flex items-center gap-4 px-5 py-3">
                    @if ($section['type'] === 'single' || $section['type'] === 'album')
                        <div class="w-11 h-11 flex items-center justify-center shrink-0 font-bold text-sm rounded-lg" style="background:{{ $section['color'] }};color:{{ $section['accent'] }};">
                            {{ $item->sequence ?? '#' }}
                        </div>
                        <div>
                            <a href="{{ $section['type'] === 'single' ? route('singles.show', $item) : route('albums.show', $item) }}" class="font-bold hover:underline" style="color:var(--jkt-text);">{{ $item->title }}</a>
                            <div class="text-xs" style="color:var(--jkt-muted);">{{ $item->release_date->format('d M Y') }}</div>
                        </div>
                    @else
                        @if ($item->photo_url)
                            <img src="{{ asset($item->photo_url) }}" alt="{{ $item->name }}" class="w-11 h-11 object-cover shrink-0 rounded-lg" loading="lazy">
                        @else
                            <div class="w-11 h-11 flex items-center justify-center shrink-0 font-bold text-sm rounded-lg" style="background:var(--jkt-red-light);color:var(--jkt-red);">
                                {{ mb_substr($item->name, 0, 1) }}
                            </div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('members.show', $item) }}" class="font-bold hover:underline" style="color:var(--jkt-text);">{{ $item->name }}</a>
                            <div class="text-xs" style="color:var(--jkt-muted);">
                                Gen {{ $item->generation?->code }}
                                @if ($section['type'] === 'birthday')
                                    · {{ $item->birth_date->format('Y') }} ({{ $item->birth_date->age }} tahun)
                                @elseif ($section['type'] === 'debut')
                                    · Bergabung {{ $item->join_date->format('Y') }}
                                @elseif ($section['type'] === 'graduation')
                                    · Lulus {{ $item->graduation_date->format('Y') }}
                                @endif
                            </div>
                        </div>
                        <div class="ml-auto">
                            @if ($item->status === 'Aktif')
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full" style="background:var(--jkt-green-light);color:#059669;">Aktif</span>
                            @else
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full" style="background:var(--jkt-bg);color:var(--jkt-muted);">Lulus</span>
                            @endif
                        </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
    @endforeach
</div>
@endsection
