@extends('layouts.app')

@section('title', 'Song Origin Breakdown - JKT48 Database')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-chart-treemap@3"></script>
@endpush

@section('content')
<style>
    .origin-card { background: var(--jkt-white); margin-bottom: 16px; overflow: hidden; border-radius: 12px; border: 1px solid var(--jkt-border); box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
    .origin-header { padding: 14px 20px; border-bottom: 1px solid var(--jkt-border); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
    .origin-stat { padding: 4px 14px; border-radius: 9999px; font-weight: 700; font-size: .85rem; background: var(--jkt-white); color: var(--jkt-text); border: 1px solid var(--jkt-border); }
    .drill-btn {
        padding: 6px 16px; border: 1px solid var(--jkt-border); border-radius: 9999px; font-weight: 600; font-size: .8rem;
        cursor: pointer; font-family: inherit; background: var(--jkt-white); color: var(--jkt-text);
        transition: background .15s, color .15s, border-color .15s;
    }
    .drill-btn:hover { background: var(--jkt-red-light); color: var(--jkt-red); border-color: var(--jkt-red); }
    .drill-btn.active { background: var(--jkt-red); color: #fff; border-color: var(--jkt-red); }
    .single-row { display: flex; align-items: center; gap: 8px; padding: 6px 16px; border-bottom: 1px solid var(--jkt-border); }
    .single-row:last-child { border-bottom: none; }
    .single-bar { height: 20px; border: none; border-radius: 6px; }
</style>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-3xl sm:text-4xl font-extrabold mb-2" style="color:var(--jkt-text);letter-spacing:-0.025em;">Song Origin Breakdown</h1>
        <p class="text-sm" style="color:var(--jkt-muted);">Proporsi lagu berdasarkan asal grup — klik kategori untuk drill-down per single.</p>
    </div>

    <div class="origin-card">
        <div class="origin-header" style="background:var(--jkt-red-light);">
            <span class="text-lg font-bold" style="color:var(--jkt-red);">Treemap — {{ $totalSongs }} Lagu</span>
        </div>
        <div class="p-4" style="height:400px;">
            <canvas id="treemapChart"></canvas>
        </div>
    </div>

    <div class="origin-card">
        <div class="origin-header" style="background:#FEF3C7;">
            <span class="text-lg font-bold" style="color:#92400E;">Proporsi</span>
        </div>
        <div class="p-4 flex justify-center" style="height:350px;">
            <canvas id="donutChart"></canvas>
        </div>
    </div>

    <div class="mb-4 flex flex-wrap gap-2">
        @foreach ($byOrigin as $i => $origin)
        <button class="drill-btn no-neo {{ $i === 0 ? 'active' : '' }}" onclick="showDrillDown({{ $i }}, this)">
            {{ $origin['name'] }} ({{ $origin['count'] }})
        </button>
        @endforeach
    </div>

    <div id="drillDownContainer">
        @php $cardColors = ['#FCE6E8','#FEF3C7','#D1FAE5','#DBEAFE','#EDE9FE','#FFF7ED','#F1F5F9']; @endphp
        @php $accentColors = ['#E20514','#92400E','#065F46','#1E40AF','#6D28D9','#C2410C','#475569']; @endphp
        @foreach ($byOrigin as $i => $origin)
        <div class="origin-card drill-panel" style="{{ $i > 0 ? 'display:none;' : '' }}" data-panel="{{ $i }}">
            <div class="origin-header" style="background:{{ $cardColors[$i % 7] }};">
                <span class="text-lg font-bold" style="color:{{ $accentColors[$i % 7] }};">{{ $origin['name'] }}</span>
                <div class="flex gap-2">
                    <span class="origin-stat">{{ $origin['count'] }} lagu</span>
                    <span class="origin-stat">{{ $origin['released'] }} dirilis</span>
                </div>
            </div>
            <div class="p-2">
                @php $maxSingle = max(1, max(array_values($origin['singles']))); @endphp
                @foreach ($origin['singles'] as $singleTitle => $count)
                <div class="single-row">
                    <div style="min-width:140px;max-width:200px;font-size:.8rem;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--jkt-text);" title="{{ $singleTitle }}">{{ $singleTitle }}</div>
                    <div style="flex:1;">
                        <div class="single-bar" style="width:{{ ($count / $maxSingle) * 100 }}%;background:{{ $cardColors[$i % 7] }};"></div>
                    </div>
                    <div style="min-width:30px;text-align:right;font-weight:700;font-size:.8rem;color:var(--jkt-text);">{{ $count }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
const originData = {!! json_encode($byOrigin) !!};
const colors = ['#E20514','#F59E0B','#10B981','#3B82F6','#8B5CF6','#F97316','#94A3B8','#EF4444','#06B6D4'];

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
            borderColor: '#fff',
            borderWidth: 3,
            borderRadius: 6,
            spacing: 2,
            labels: {
                display: true,
                align: 'center',
                position: 'middle',
                font: { size: 13, weight: 'bold', family: "'Plus Jakarta Sans', sans-serif" },
                color: '#fff',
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

const donutCtx = document.getElementById('donutChart');
new Chart(donutCtx, {
    type: 'doughnut',
    data: {
        labels: originData.map(o => o.name),
        datasets: [{
            data: originData.map(o => o.count),
            backgroundColor: originData.map((_, i) => colors[i % colors.length]),
            borderColor: '#fff',
            borderWidth: 3,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '55%',
        plugins: {
            legend: { position: 'right', labels: { font: { weight: '600', size: 12 }, usePointStyle: true, pointStyle: 'circle' } },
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
