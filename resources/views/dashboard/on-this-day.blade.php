@extends('layouts.app')

@section('title', 'On This Day - JKT48 Database')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="display text-3xl sm:text-4xl font-black mb-1">On This Day</h1>
        <p class="text-sm font-bold" style="color:#666;">
            Event JKT48 yang terjadi pada <span style="background:#ffd23f;padding:2px 8px;border:2px solid #000;">{{ $today->translatedFormat('d F') }}</span> sepanjang sejarah.
        </p>
    </div>

    @php
        $sections = [
            ['icon' => '🎂', 'title' => 'Ulang Tahun', 'color' => '#ff6b9d', 'items' => $birthdays, 'type' => 'birthday'],
            ['icon' => '🌟', 'title' => 'Debut / Bergabung', 'color' => '#a3e635', 'items' => $debuts, 'type' => 'debut'],
            ['icon' => '👋', 'title' => 'Kelulusan', 'color' => '#94a3b8', 'items' => $graduations, 'type' => 'graduation'],
            ['icon' => '💿', 'title' => 'Rilis Single', 'color' => '#ffd23f', 'items' => $singleReleases, 'type' => 'single'],
            ['icon' => '📀', 'title' => 'Rilis Album', 'color' => '#22d3ee', 'items' => $albumReleases, 'type' => 'album'],
        ];
        $hasAny = collect($sections)->sum(fn($s) => count($s['items']));
    @endphp

    @if ($hasAny === 0)
        <div class="p-8 text-center" style="border:3px solid #000;box-shadow:6px 6px 0 #000;background:#fff;">
            <div class="display text-2xl mb-2">Tidak ada event</div>
            <p class="text-sm font-bold" style="color:#666;">Tidak ada event JKT48 yang tercatat pada tanggal ini.</p>
        </div>
    @endif

    @foreach ($sections as $section)
        @if (count($section['items']) > 0)
        <div class="mb-6" style="border:3px solid #000;box-shadow:6px 6px 0 #000;background:#fff;">
            <div class="flex items-center gap-3 px-4 py-3" style="background:{{ $section['color'] }};border-bottom:3px solid #000;">
                <span class="text-2xl">{{ $section['icon'] }}</span>
                <span class="display text-xl">{{ $section['title'] }}</span>
                <span class="ml-auto px-3 py-1 text-sm font-black" style="background:#fff;border:2px solid #000;">{{ count($section['items']) }}</span>
            </div>
            <div class="divide-y" style="border-color:#000;">
                @foreach ($section['items'] as $item)
                <div class="flex items-center gap-4 px-4 py-3" style="border-color:#eee;">
                    @if ($section['type'] === 'single' || $section['type'] === 'album')
                        <div class="w-12 h-12 flex items-center justify-center shrink-0 display text-lg" style="background:{{ $section['color'] }};border:2px solid #000;">
                            {{ $item->sequence ?? '#' }}
                        </div>
                        <div>
                            <a href="{{ $section['type'] === 'single' ? route('singles.show', $item) : route('albums.show', $item) }}" class="font-black hover:underline">{{ $item->title }}</a>
                            <div class="text-xs font-bold" style="color:#666;">{{ $item->release_date->format('d M Y') }}</div>
                        </div>
                    @else
                        @if ($item->photo_url)
                            <img src="{{ asset($item->photo_url) }}" alt="{{ $item->name }}" class="w-12 h-12 object-cover shrink-0" style="border:2px solid #000;">
                        @else
                            <div class="w-12 h-12 flex items-center justify-center shrink-0 display text-lg" style="background:#fef2d0;border:2px solid #000;">
                                {{ mb_substr($item->name, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <a href="{{ route('members.show', $item) }}" class="font-black hover:underline">{{ $item->name }}</a>
                            <div class="text-xs font-bold" style="color:#666;">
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
                                <span class="px-2 py-1 text-xs font-black" style="background:#a3e635;border:2px solid #000;">AKTIF</span>
                            @else
                                <span class="px-2 py-1 text-xs font-black" style="background:#eee;border:2px solid #000;">LULUS</span>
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
