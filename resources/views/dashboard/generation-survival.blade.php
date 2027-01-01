@extends('layouts.app')

@section('title', 'Generation Survival - JKT48 Database')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
<style>
    .funnel-bar { --slop-allow: layout-prop-animation; position: relative; height: 36px; border: none; border-radius: 8px; display: flex; align-items: center; padding: 0 10px; font-size: .75rem; font-weight: 600; color: #fff; transition: width .4s ease; }
    .funnel-row { display: flex; align-items: center; gap: 12px; margin-bottom: 6px; }
    .funnel-label { min-width: 100px; font-weight: 700; font-size: .85rem; text-align: right; color: var(--jkt-text); }
    .funnel-track { flex: 1; position: relative; }
    .survival-card { background: var(--jkt-white); margin-bottom: 16px; overflow: hidden; border-radius: 12px; border: 1px solid var(--jkt-border); box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
    .survival-header { padding: 14px 20px; border-bottom: 1px solid var(--jkt-border); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
    .rate-badge { padding: 4px 14px; border-radius: 9999px; font-weight: 700; font-size: .85rem; }
    .legend-dot { display: inline-block; width: 12px; height: 12px; border: none; border-radius: 50%; margin-right: 4px; vertical-align: middle; }
</style>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-3xl sm:text-4xl font-extrabold mb-2" style="color:var(--jkt-text);letter-spacing:-0.025em;">Generation Survival</h1>
        <p class="text-sm" style="color:var(--jkt-muted);">Funnel chart — berapa member join vs bertahan vs lulus per generasi.</p>
    </div>

    <div class="flex flex-wrap gap-4 mb-8">
        <div class="flex items-center gap-1"><span class="legend-dot" style="background:#10B981;"></span><span class="text-sm font-semibold" style="color:var(--jkt-text);">Aktif</span></div>
        <div class="flex items-center gap-1"><span class="legend-dot" style="background:#94A3B8;"></span><span class="text-sm font-semibold" style="color:var(--jkt-text);">Lulus</span></div>
        <div class="flex items-center gap-1"><span class="legend-dot" style="background:#E20514;"></span><span class="text-sm font-semibold" style="color:var(--jkt-text);">Diberhentikan</span></div>
    </div>

    <div class="survival-card">
        <div class="survival-header" style="background:var(--jkt-red-light);">
            <span class="text-lg font-bold" style="color:var(--jkt-red);">Semua Generasi</span>
        </div>
        <div class="p-4" style="min-height:300px;">
            <canvas id="survivalChart"></canvas>
        </div>
    </div>

    @foreach ($survivalData as $gen)
    <div class="survival-card">
        <div class="survival-header" style="background:{{ $gen['survivalRate'] >= 50 ? '#D1FAE5' : ($gen['survivalRate'] >= 25 ? '#FEF3C7' : '#FCE6E8') }};">
            <div>
                <span class="text-lg font-bold" style="color:var(--jkt-text);">{{ $gen['name'] }}</span>
                <span class="text-sm font-medium ml-2" style="color:var(--jkt-muted);">({{ $gen['total'] }} member)</span>
            </div>
            <span class="rate-badge" style="background:var(--jkt-white);color:{{ $gen['survivalRate'] >= 50 ? '#059669' : ($gen['survivalRate'] >= 25 ? '#D97706' : '#E20514') }};">{{ $gen['survivalRate'] }}% bertahan</span>
        </div>
        <div class="p-4">
            @php
                $maxWidth = $gen['total'];
                $pctActive = $maxWidth > 0 ? ($gen['active'] / $maxWidth) * 100 : 0;
                $pctGrad = $maxWidth > 0 ? ($gen['graduated'] / $maxWidth) * 100 : 0;
                $pctCancel = $maxWidth > 0 ? ($gen['cancelled'] / $maxWidth) * 100 : 0;
            @endphp
            <div class="funnel-row">
                <div class="funnel-label">Bergabung</div>
                <div class="funnel-track">
                    <div class="funnel-bar" style="width:100%;background:#F59E0B;">{{ $gen['total'] }}</div>
                </div>
            </div>
            <div class="funnel-row">
                <div class="funnel-label">Aktif</div>
                <div class="funnel-track">
                    <div class="funnel-bar" style="width:{{ max($pctActive, 2) }}%;background:#10B981;">{{ $gen['active'] }}</div>
                </div>
            </div>
            <div class="funnel-row">
                <div class="funnel-label">Lulus</div>
                <div class="funnel-track">
                    <div class="funnel-bar" style="width:{{ max($pctGrad, 2) }}%;background:#94A3B8;">{{ $gen['graduated'] }}</div>
                </div>
            </div>
            @if ($gen['cancelled'] > 0)
            <div class="funnel-row">
                <div class="funnel-label">Diberhentikan</div>
                <div class="funnel-track">
                    <div class="funnel-bar" style="width:{{ max($pctCancel, 2) }}%;background:#E20514;">{{ $gen['cancelled'] }}</div>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endforeach
</div>

<script>
const survivalData = {!! json_encode($survivalData) !!};
const labels = survivalData.map(g => g.code);
const ctx = document.getElementById('survivalChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
            { label: 'Aktif', data: survivalData.map(g => g.active), backgroundColor: '#10B981', borderColor: 'transparent', borderWidth: 0, borderRadius: 4 },
            { label: 'Lulus', data: survivalData.map(g => g.graduated), backgroundColor: '#94A3B8', borderColor: 'transparent', borderWidth: 0, borderRadius: 4 },
            { label: 'Diberhentikan', data: survivalData.map(g => g.cancelled), backgroundColor: '#E20514', borderColor: 'transparent', borderWidth: 0, borderRadius: 4 },
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: { stacked: true, grid: { display: false }, ticks: { font: { weight: '600' } } },
            y: { stacked: true, beginAtZero: true, ticks: { font: { weight: '600' } } }
        },
        plugins: {
            legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', font: { weight: '600' } } },
            tooltip: {
                callbacks: {
                    afterBody: function(items) {
                        const idx = items[0].dataIndex;
                        const g = survivalData[idx];
                        return 'Survival rate: ' + g.survivalRate + '%';
                    }
                }
            }
        }
    }
});
</script>
@endsection
