@extends('layouts.app')

@section('title', 'Timeline Diskografi - JKT48 Database')

@section('content')
<style>
    .tl-track { position: relative; min-height: 200px; overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .tl-line { position: absolute; top: 50%; left: 0; right: 0; height: 4px; background: #000; transform: translateY(-50%); }
    .tl-items { position: relative; display: flex; align-items: center; padding: 20px 0; }
    .tl-item {
        position: relative; flex-shrink: 0; width: 120px; margin: 0 8px;
        cursor: pointer; transition: transform .1s;
    }
    .tl-item:hover { transform: scale(1.05); z-index: 10; }
    .tl-item.above .tl-card { margin-bottom: 60px; }
    .tl-item.below .tl-card { margin-top: 60px; }
    .tl-card {
        border: 3px solid #000; box-shadow: 4px 4px 0 #000; background: #fff;
        padding: 8px; text-align: center; position: relative;
    }
    .tl-card-title { font-size: .75rem; font-weight: 800; line-height: 1.2; margin-bottom: 2px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .tl-card-date { font-size: .65rem; font-weight: 600; color: #666; }
    .tl-card-type {
        position: absolute; top: -10px; right: -6px; padding: 1px 6px;
        font-size: .6rem; font-weight: 900; border: 2px solid #000; text-transform: uppercase;
    }
    .tl-dot {
        width: 16px; height: 16px; border: 3px solid #000; position: absolute;
        left: 50%; transform: translateX(-50%);
    }
    .tl-item.above .tl-dot { bottom: 40px; }
    .tl-item.below .tl-dot { top: 40px; }
    .tl-stem {
        position: absolute; left: 50%; width: 2px; background: #000;
        transform: translateX(-50%);
    }
    .tl-item.above .tl-stem { bottom: 48px; height: 20px; }
    .tl-item.below .tl-stem { top: 48px; height: 20px; }
    .tl-year-marker {
        position: absolute; top: 50%; transform: translateY(-50%);
        background: #000; color: #fff; padding: 2px 10px; font-size: .75rem;
        font-weight: 900; z-index: 5;
    }
    .filter-btn {
        padding: 6px 14px; border: 3px solid #000; font-weight: 700; font-size: .8rem;
        cursor: pointer; font-family: inherit; box-shadow: 3px 3px 0 #000;
        transition: transform .08s, box-shadow .08s;
    }
    .filter-btn:active { transform: translate(3px,3px); box-shadow: 0 0 0 #000; }
    .filter-btn.active { background: #000; color: #fff; }
</style>

<div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="display text-3xl sm:text-4xl font-black mb-1">Timeline Diskografi</h1>
        <p class="text-sm font-bold" style="color:#666;">Kronologi semua rilis JKT48 — single, album, dan EP dalam satu garis waktu.</p>
    </div>

    <div class="flex flex-wrap gap-2 mb-6">
        <button class="filter-btn no-neo active" onclick="filterType('all', this)">SEMUA ({{ count($releases) }})</button>
        <button class="filter-btn no-neo" style="background:#ff6b9d;" onclick="filterType('single', this)">SINGLE ({{ $releases->where('type','single')->count() }})</button>
        <button class="filter-btn no-neo" style="background:#22d3ee;" onclick="filterType('album', this)">ALBUM ({{ $releases->where('type','album')->count() }})</button>
        <button class="filter-btn no-neo" style="background:#a3e635;" onclick="filterType('ep', this)">EP ({{ $releases->where('type','ep')->count() }})</button>
    </div>

    {{-- Chart.js scatter timeline --}}
    <div style="border:3px solid #000;box-shadow:6px 6px 0 #000;background:#fff;margin-bottom:24px;">
        <div class="p-4" style="border-bottom:3px solid #000;background:#fef2d0;">
            <span class="display text-lg">Timeline</span>
        </div>
        <div class="p-4" style="height:300px;">
            <canvas id="timelineChart"></canvas>
        </div>
    </div>

    {{-- Card grid --}}
    <div id="releaseGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @foreach ($releases as $release)
        <a href="{{ $release['url'] }}" class="release-card" data-type="{{ $release['type'] }}"
           style="border:3px solid #000;box-shadow:4px 4px 0 #000;background:#fff;display:block;padding:12px;transition:transform .08s,box-shadow .08s;text-decoration:none;color:#000;">
            <div style="position:relative;margin-bottom:6px;">
                @if ($release['cover'])
                    <img src="{{ $release['cover'] }}" alt="{{ $release['title'] }}" style="width:100%;aspect-ratio:1;object-fit:cover;border:2px solid #000;">
                @else
                    <div style="width:100%;aspect-ratio:1;background:#fef2d0;border:2px solid #000;display:flex;align-items:center;justify-content:center;" class="display text-2xl">
                        {{ $release['sequence'] ?? '?' }}
                    </div>
                @endif
                <span style="position:absolute;top:-6px;right:-6px;padding:2px 8px;font-size:.65rem;font-weight:900;border:2px solid #000;text-transform:uppercase;background:{{ $release['type'] === 'single' ? '#ff6b9d' : ($release['type'] === 'album' ? '#22d3ee' : '#a3e635') }};">
                    {{ $release['type'] }}
                </span>
            </div>
            <div style="font-size:.8rem;font-weight:800;line-height:1.2;margin-bottom:2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $release['title'] }}</div>
            <div style="font-size:.7rem;font-weight:600;color:#666;">{{ $release['date'] ? \Carbon\Carbon::parse($release['date'])->format('d M Y') : '' }}</div>
        </a>
        @endforeach
    </div>
</div>

<script>
const releases = {!! json_encode($releases) !!};
const typeColors = { single: '#ff6b9d', album: '#22d3ee', ep: '#a3e635' };

const ctx = document.getElementById('timelineChart');
const datasets = ['single', 'album', 'ep'].map(type => {
    const items = releases.filter(r => r.type === type);
    return {
        label: type.toUpperCase(),
        data: items.map((r, i) => ({ x: r.date, y: type === 'single' ? 2 : (type === 'album' ? 1 : 0), title: r.title })),
        backgroundColor: typeColors[type],
        borderColor: '#000',
        borderWidth: 2,
        pointRadius: 8,
        pointHoverRadius: 12,
        pointStyle: 'rectRounded',
    };
});

new Chart(ctx, {
    type: 'scatter',
    data: { datasets },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: {
                type: 'time',
                time: { unit: 'year', displayFormats: { year: 'yyyy' } },
                grid: { color: '#eee' },
                ticks: { font: { weight: 'bold' } }
            },
            y: {
                display: false,
                min: -0.5,
                max: 2.5,
            }
        },
        plugins: {
            legend: { position: 'bottom', labels: { usePointStyle: true, font: { weight: 'bold' } } },
            tooltip: {
                callbacks: {
                    title: function(items) { return items[0].raw.title; },
                    label: function(item) {
                        return item.dataset.label + ' · ' + new Date(item.raw.x).toLocaleDateString('id-ID', {day:'numeric',month:'short',year:'numeric'});
                    }
                }
            }
        }
    }
});

function filterType(type, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.release-card').forEach(card => {
        card.style.display = (type === 'all' || card.dataset.type === type) ? '' : 'none';
    });
}
</script>
@endsection
