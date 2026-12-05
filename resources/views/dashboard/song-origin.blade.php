@extends('layouts.app')

@section('title', 'Song Origin Breakdown - JKT48 Database')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chartjs-chart-treemap@3"></script>
<style>
    .origin-card { border: 3px solid #000; box-shadow: 6px 6px 0 #000; background: #fff; margin-bottom: 20px; overflow: hidden; }
    .origin-header { padding: 12px 16px; border-bottom: 3px solid #000; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
    .origin-stat { padding: 4px 12px; border: 2px solid #000; font-weight: 900; font-size: .85rem; background: #fff; }
    .drill-btn {
        padding: 6px 14px; border: 3px solid #000; font-weight: 700; font-size: .8rem;
        cursor: pointer; font-family: inherit; box-shadow: 3px 3px 0 #000;
        transition: transform .08s, box-shadow .08s;
    }
    .drill-btn:active { transform: translate(3px,3px); box-shadow: 0 0 0 #000; }
    .drill-btn.active { background: #000; color: #fff; }
    .single-row { display: flex; align-items: center; gap: 8px; padding: 6px 16px; border-bottom: 1px solid #eee; }
    .single-row:last-child { border-bottom: none; }
    .single-bar { height: 20px; border: 2px solid #000; }
</style>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="display text-3xl sm:text-4xl font-black mb-1">Song Origin Breakdown</h1>
        <p class="text-sm font-bold" style="color:#666;">Proporsi lagu berdasarkan asal grup — klik kategori untuk drill-down per single.</p>
    </div>

    {{-- Treemap --}}
    <div class="origin-card">
        <div class="origin-header" style="background:#fef2d0;">
            <span class="display text-lg">Treemap — {{ $totalSongs }} Lagu</span>
        </div>
        <div class="p-4" style="height:400px;">
            <canvas id="treemapChart"></canvas>
        </div>
    </div>

    {{-- Donut --}}
    <div class="origin-card">
        <div class="origin-header" style="background:#ffd23f;">
            <span class="display text-lg">Proporsi</span>
        </div>
        <div class="p-4 flex justify-center" style="height:350px;">
            <canvas id="donutChart"></canvas>
        </div>
    </div>

    {{-- Drill-down per origin --}}
    <div class="mb-4 flex flex-wrap gap-2">
        @foreach ($byOrigin as $i => $origin)
        <button class="drill-btn no-neo {{ $i === 0 ? 'active' : '' }}" onclick="showDrillDown({{ $i }}, this)">
            {{ $origin['name'] }} ({{ $origin['count'] }})
        </button>
        @endforeach
    </div>

    <div id="drillDownContainer">
        @foreach ($byOrigin as $i => $origin)
        <div class="origin-card drill-panel" style="{{ $i > 0 ? 'display:none;' : '' }}" data-panel="{{ $i }}">
            <div class="origin-header" style="background:{{ ['#ff6b9d','#ffd23f','#a3e635','#22d3ee','#c084fc','#fb923c','#94a3b8'][$i % 7] }};">
                <span class="display text-lg">{{ $origin['name'] }}</span>
                <div class="flex gap-2">
                    <span class="origin-stat">{{ $origin['count'] }} lagu</span>
                    <span class="origin-stat">{{ $origin['released'] }} dirilis</span>
                </div>
            </div>
            <div class="p-2">
                @php $maxSingle = max(1, max(array_values($origin['singles']))); @endphp
                @foreach ($origin['singles'] as $singleTitle => $count)
                <div class="single-row">
                    <div style="min-width:140px;max-width:200px;font-size:.8rem;font-weight:700;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $singleTitle }}">{{ $singleTitle }}</div>
                    <div style="flex:1;">
                        <div class="single-bar" style="width:{{ ($count / $maxSingle) * 100 }}%;background:{{ ['#ff6b9d','#ffd23f','#a3e635','#22d3ee','#c084fc','#fb923c','#94a3b8'][$i % 7] }};"></div>
                    </div>
                    <div style="min-width:30px;text-align:right;font-weight:800;font-size:.8rem;">{{ $count }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
const originData = {!! json_encode($byOrigin) !!};
const colors = ['#ff6b9d','#ffd23f','#a3e635','#22d3ee','#c084fc','#fb923c','#94a3b8','#f87171','#38bdf8'];

// Treemap
const treemapCtx = document.getElementById('treemapChart');
new Chart(treemapCtx, {
    type: 'treemap',
    data: {
        datasets: [{
            tree: originData.map((o, i) => ({ name: o.name, value: o.count, color: colors[i % colors.length] })),
            key: 'value',
            groups: ['name'],
            backgroundColor: function(ctx) {
                if (ctx.type !== 'data') return 'transparent';
                return ctx.raw._data?.color || '#ccc';
            },
            borderColor: '#000',
            borderWidth: 3,
            spacing: 2,
            labels: {
                display: true,
                align: 'center',
                position: 'middle',
                font: { size: 13, weight: 'bold', family: "'Space Grotesk', sans-serif" },
                formatter: function(ctx) {
                    if (ctx.type !== 'data') return '';
                    return ctx.raw._data?.name + '\n' + ctx.raw.v;
                }
            }
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    title: function(items) { return items[0].raw._data?.name || ''; },
                    label: function(item) { return item.raw.v + ' lagu'; }
                }
            }
        }
    }
});

// Donut
const donutCtx = document.getElementById('donutChart');
new Chart(donutCtx, {
    type: 'doughnut',
    data: {
        labels: originData.map(o => o.name),
        datasets: [{
            data: originData.map(o => o.count),
            backgroundColor: originData.map((_, i) => colors[i % colors.length]),
            borderColor: '#000',
            borderWidth: 3,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '55%',
        plugins: {
            legend: { position: 'right', labels: { font: { weight: 'bold', size: 12 }, usePointStyle: true, pointStyle: 'rectRounded' } },
            tooltip: {
                callbacks: {
                    label: function(item) {
                        const total = item.dataset.data.reduce((a, b) => a + b, 0);
                        const pct = ((item.raw / total) * 100).toFixed(1);
                        return item.label + ': ' + item.raw + ' (' + pct + '%)';
                    }
                }
            }
        }
    }
});

function showDrillDown(idx, btn) {
    document.querySelectorAll('.drill-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.drill-panel').forEach(p => p.style.display = 'none');
    document.querySelector('[data-panel="' + idx + '"]').style.display = '';
}
</script>
@endsection
