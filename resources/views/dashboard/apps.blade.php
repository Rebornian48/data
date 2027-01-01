@extends('layouts.app')

@section('title', 'Aplikasi JKT48 - JKT48 Database')
@section('meta_description', 'Direktori aplikasi buatan fans dan aplikasi resmi seputar JKT48: Android, web app, game, portal, dan bot Telegram.')

@section('content')
@php
    $categoryIcons = [
        'Android App' => '<rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/>',
        'Web App'     => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 9h20"/>',
        'Portal'      => '<path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>',
        'Game'        => '<rect x="2" y="7" width="20" height="10" rx="3"/><path d="M7 12h2M8 11v2M15 11h.01M17 13h.01"/>',
        'Bot Telegram'=> '<path d="M21 3L3 10l6 2 2 6 3-4 5 4 2-15z"/>',
        'Bot Discord' => '<circle cx="9" cy="12" r="1"/><circle cx="15" cy="12" r="1"/><path d="M7 18l-2 3C4 19 3.5 15 4 12c.5-3 2-5 2-5l3-1M17 18l2 3c1-2 1.5-6 1-9-.5-3-2-5-2-5l-3-1"/>',
    ];
@endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900 dark:text-slate-100 mb-1">Aplikasi JKT48</h1>
        <p class="text-slate-500 dark:text-slate-400">
            Direktori aplikasi buatan fans dan aplikasi resmi seputar JKT48.
        </p>
    </div>

    @php $total = $apps->flatten()->count(); @endphp

    @forelse ($types as $typeKey => $typeLabel)
        @php $group = ($apps[$typeKey] ?? collect())->groupBy('category'); @endphp
        <section class="mb-10">
            <div class="flex items-center gap-3 mb-4">
                <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100">{{ $typeLabel }}</h2>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $typeKey === 'official' ? 'bg-amber-500 text-white' : 'bg-brand text-white' }}">
                    {{ ($apps[$typeKey] ?? collect())->count() }}
                </span>
            </div>

            @if ($group->isEmpty())
                @include('dashboard.partials.empty-state', [
                    'title' => 'Belum ada data',
                    'subtitle' => $typeKey === 'official'
                        ? 'Daftar aplikasi resmi JKT48 akan muncul di sini.'
                        : 'Daftar aplikasi buatan fans akan muncul di sini.',
                    'icon' => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M9 7h6M9 11h6M9 15h4"/>',
                ])
            @else
                @foreach ($group as $category => $items)
                    <div class="mb-6">
                        <div class="flex items-center gap-2 mb-3 text-slate-600 dark:text-slate-300">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                {!! $categoryIcons[$category] ?? '<rect x="4" y="4" width="16" height="16" rx="2"/>' !!}
                            </svg>
                            <h3 class="text-sm font-bold uppercase tracking-wide">{{ $category }}</h3>
                            <span class="text-xs text-slate-400">({{ $items->count() }})</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach ($items as $app)
                                <a href="{{ $app->url }}" target="_blank" rel="noopener noreferrer"
                                   class="group block bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 hover:shadow-lg hover:-translate-y-0.5 transition">
                                    <div class="flex items-start justify-between gap-2 mb-2">
                                        <h4 class="font-bold text-slate-900 dark:text-slate-100 leading-snug group-hover:text-brand">
                                            {{ $app->name }}
                                        </h4>
                                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M7 17L17 7M8 7h9v9"/>
                                        </svg>
                                    </div>
                                    @if ($app->developer)
                                        <p class="text-sm text-slate-500 dark:text-slate-400">oleh {{ $app->developer }}</p>
                                    @endif
                                    @php
                                        $statusStyle = [
                                            'active' => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                            'maintenance' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
                                            'archived' => 'bg-slate-200 text-slate-600 dark:bg-slate-700 dark:text-slate-300',
                                            'discontinued' => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',
                                        ][$app->status] ?? 'bg-slate-100 text-slate-600';
                                    @endphp
                                    <div class="flex flex-wrap items-center gap-2 mt-2">
                                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $statusStyle }}">{{ $app->status_label }}</span>
                                        @if ($app->last_updated)
                                            <span class="text-xs text-slate-400 dark:text-slate-500">Update: {{ $app->last_updated->translatedFormat('d M Y') }}</span>
                                        @endif
                                    </div>
                                    @if ($app->notes)
                                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">{{ $app->notes }}</p>
                                    @endif
                                    <p class="text-xs text-blue-600 dark:text-blue-400 mt-2 break-all">{{ $app->url }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </section>
    @empty
    @endforelse

    @if ($total === 0)
        @include('dashboard.partials.empty-state', [
            'title' => 'Belum ada aplikasi',
            'subtitle' => 'Data aplikasi akan muncul di sini setelah ditambahkan.',
            'icon' => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M9 7h6M9 11h6M9 15h4"/>',
        ])
    @endif

    <p class="text-xs text-slate-400 dark:text-slate-500 mt-8">
        Aplikasi buatan fans dikembangkan pihak ketiga dan tidak berafiliasi resmi dengan JKT48.
        Cantuman di sini sebagai apresiasi karya komunitas.
    </p>
</div>
@endsection
