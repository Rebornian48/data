@extends('layouts.app')

@section('title', 'Timeline Diskografi - JKT48 Database')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns/dist/chartjs-adapter-date-fns.bundle.min.js"></script>
@endpush

@section('content')
<style>
    .filter-btn {
        padding: 6px 16px; border: 1px solid var(--jkt-border); border-radius: 9999px; font-weight: 600; font-size: .8rem;
        cursor: pointer; font-family: inherit; background: var(--jkt-white); color: var(--jkt-text);
        transition: background .15s, color .15s, border-color .15s;
    }
    .filter-btn:hover { background: var(--jkt-red-light); color: var(--jkt-red); border-color: var(--jkt-red); }
    .filter-btn.active { background: var(--jkt-red); color: #fff; border-color: var(--jkt-red); }
</style>

<div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-3xl sm:text-4xl font-extrabold mb-2" style="color:var(--jkt-text);letter-spacing:-0.025em;">Timeline Diskografi</h1>
        <p class="text-sm" style="color:var(--jkt-muted);">Kronologi semua rilis JKT48 — single, album, dan EP dalam satu garis waktu.</p>
    </div>

    <div class="flex flex-wrap gap-2 mb-6">
        <button class="filter-btn no-neo active" onclick="filterType('all', this)">Semua ({{ count($releases) }})</button>
        <button class="filter-btn no-neo" onclick="filterType('single', this)">Single ({{ $releases->where('type','single')->count() }})</button>
        <button class="filter-btn no-neo" onclick="filterType('album', this)">Album ({{ $releases->where('type','album')->count() }})</button>
        <button class="filter-btn no-neo" onclick="filterType('ep', this)">EP ({{ $releases->where('type','ep')->count() }})</button>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm mb-6 overflow-hidden">
        <div class="p-4" style="border-bottom:1px solid var(--jkt-border);background:var(--jkt-red-light);">
            <span class="text-lg font-bold" style="color:var(--jkt-red);">Timeline</span>
        </div>
        <div class="p-4" style="height:300px;">
            <canvas id="timelineChart"></canvas>
        </div>
    </div>

    <div id="releaseGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @foreach ($releases as $release)
        <a href="{{ $release['url'] }}" class="release-card group" data-type="{{ $release['type'] }}"
           style="display:block;text-decoration:none;color:var(--jkt-text);background:var(--jkt-white);border:1px solid var(--jkt-border);border-radius:12px;padding:12px;transition:box-shadow .15s, transform .15s;box-shadow:0 1px 3px rgba(0,0,0,0.08);">
            <div style="position:relative;margin-bottom:8px;">
                @if ($release['cover'])
                    <img src="{{ $release['cover'] }}" alt="{{ $release['title'] }}" loading="lazy" style="width:100%;aspect-ratio:1;object-fit:cover;border-radius:8px;">
                @else
                    <div style="width:100%;aspect-ratio:1;background:var(--jkt-red-light);border-radius:8px;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:1.5rem;color:var(--jkt-red);">
                        {{ $release['sequence'] ?? '?' }}
                    </div>
                @endif
                @php $typeColors = ['single' => ['#FCE6E8','#E20514'], 'album' => ['#DBEAFE','#1E40AF'], 'ep' => ['#D1FAE5','#065F46']]; @endphp
                <span style="position:absolute;top:-4px;right:-4px;padding:2px 10px;font-size:.72rem;font-weight:700;border-radius:9999px;text-transform:uppercase;background:{{ $typeColors[$release['type']][0] ?? '#F1F5F9' }};color:{{ $typeColors[$release['type']][1] ?? '#64748B' }};">
                    {{ $release['type'] }}
                </span>
            </div>
            <div style="font-size:.8rem;font-weight:700;line-height:1.2;margin-bottom:2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $release['title'] }}</div>
            <div style="font-size:.7rem;font-weight:500;color:var(--jkt-muted);">{{ $release['date'] ? \Carbon\Carbon::parse($release['date'])->format('d M Y') : '' }}</div>
        </a>
        @endforeach
    </div>
</div>

<script>
const releases = {!! json_encode($releases) !!};
const typeColors = { single: '#E20514', album: '#3B82F6', ep: '#10B981' };

const ctx = document.getElementById('timelineChart');
const datasets = ['single', 'album', 'ep'].map(type => {
    const items = releases.filter(r => r.type === type);
    return {
        label: type.toUpperCase(),
        data: items.map((r, i) => ({ x: r.date, y: type === 'single' ? 2 : (type === 'album' ? 1 : 0), title: r.title })),
        backgroundColor: typeColors[type],
        borderColor: '#fff',
        borderWidth: 2,
        pointRadius: 8,
        pointHoverRadius: 12,
        pointStyle: 'circle',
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
                grid: { color: '#F1F5F9' },
                ticks: { font: { weight: '600' } }
            },
            y: { display: false, min: -0.5, max: 2.5 }
        },
        plugins: {
            legend: { position: 'bottom', labels: { usePointStyle: true, font: { weight: '600' } } },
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
