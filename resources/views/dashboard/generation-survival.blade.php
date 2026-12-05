@extends('layouts.app')

@section('title', 'Generation Survival - JKT48 Database')

@section('content')
<style>
    .funnel-bar { position: relative; height: 36px; border: 2px solid #000; display: flex; align-items: center; padding: 0 8px; font-size: .75rem; font-weight: 700; transition: width .4s ease; }
    .funnel-row { display: flex; align-items: center; gap: 12px; margin-bottom: 6px; }
    .funnel-label { min-width: 100px; font-weight: 800; font-size: .85rem; text-align: right; }
    .funnel-track { flex: 1; position: relative; }
    .survival-card { border: 3px solid #000; box-shadow: 6px 6px 0 #000; background: #fff; margin-bottom: 20px; overflow: hidden; }
    .survival-header { padding: 12px 16px; border-bottom: 3px solid #000; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
    .rate-badge { padding: 4px 12px; border: 2px solid #000; font-weight: 900; font-size: .85rem; }
    .legend-dot { display: inline-block; width: 12px; height: 12px; border: 2px solid #000; margin-right: 4px; vertical-align: middle; }
</style>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="display text-3xl sm:text-4xl font-black mb-1">Generation Survival</h1>
        <p class="text-sm font-bold" style="color:#666;">Funnel chart — berapa member join vs bertahan vs lulus per generasi.</p>
    </div>

    <div class="flex flex-wrap gap-4 mb-8">
        <div class="flex items-center gap-1"><span class="legend-dot" style="background:#a3e635;"></span><span class="text-sm font-bold">Aktif</span></div>
        <div class="flex items-center gap-1"><span class="legend-dot" style="background:#94a3b8;"></span><span class="text-sm font-bold">Lulus</span></div>
        <div class="flex items-center gap-1"><span class="legend-dot" style="background:#ef4444;"></span><span class="text-sm font-bold">Diberhentikan</span></div>
    </div>

    {{-- Overview stacked bar chart --}}
    <div class="survival-card">
        <div class="survival-header" style="background:#fef2d0;">
            <span class="display text-lg">Semua Generasi</span>
        </div>
        <div class="p-4" style="min-height:300px;">
            <canvas id="survivalChart"></canvas>
        </div>
    </div>

    {{-- Per-generation funnel cards --}}
    @foreach ($survivalData as $gen)
    <div class="survival-card">
        <div class="survival-header" style="background:{{ $gen['survivalRate'] >= 50 ? '#a3e635' : ($gen['survivalRate'] >= 25 ? '#ffd23f' : '#ff6b9d') }};">
            <div>
                <span class="display text-lg">{{ $gen['name'] }}</span>
                <span class="text-sm font-bold ml-2">({{ $gen['total'] }} member)</span>
            </div>
            <span class="rate-badge" style="background:#fff;">{{ $gen['survivalRate'] }}% bertahan</span>
        </div>
        <div class="p-4">
            @php
                $maxWidth = $gen['total'];
                $pctJoin = 100;
                $pctActive = $maxWidth > 0 ? ($gen['active'] / $maxWidth) * 100 : 0;
                $pctGrad = $maxWidth > 0 ? ($gen['graduated'] / $maxWidth) * 100 : 0;
                $pctCancel = $maxWidth > 0 ? ($gen['cancelled'] / $maxWidth) * 100 : 0;
            @endphp
            <div class="funnel-row">
                <div class="funnel-label">Bergabung</div>
                <div class="funnel-track">
                    <div class="funnel-bar" style="width:100%;background:#ffd23f;">{{ $gen['total'] }}</div>
                </div>
            </div>
            <div class="funnel-row">
                <div class="funnel-label">Aktif</div>
                <div class="funnel-track">
                    <div class="funnel-bar" style="width:{{ max($pctActive, 2) }}%;background:#a3e635;">{{ $gen['active'] }}</div>
                </div>
            </div>
            <div class="funnel-row">
                <div class="funnel-label">Lulus</div>
                <div class="funnel-track">
                    <div class="funnel-bar" style="width:{{ max($pctGrad, 2) }}%;background:#94a3b8;">{{ $gen['graduated'] }}</div>
                </div>
            </div>
            @if ($gen['cancelled'] > 0)
            <div class="funnel-row">
                <div class="funnel-label">Diberhentikan</div>
                <div class="funnel-track">
                    <div class="funnel-bar" style="width:{{ max($pctCancel, 2) }}%;background:#ef4444;">{{ $gen['cancelled'] }}</div>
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
            { label: 'Aktif', data: survivalData.map(g => g.active), backgroundColor: '#a3e635', borderColor: '#000', borderWidth: 2 },
            { label: 'Lulus', data: survivalData.map(g => g.graduated), backgroundColor: '#94a3b8', borderColor: '#000', borderWidth: 2 },
            { label: 'Diberhentikan', data: survivalData.map(g => g.cancelled), backgroundColor: '#ef4444', borderColor: '#000', borderWidth: 2 },
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: { stacked: true, grid: { display: false }, ticks: { font: { weight: 'bold' } } },
            y: { stacked: true, beginAtZero: true, ticks: { font: { weight: 'bold' } } }
        },
        plugins: {
            legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'rectRounded', font: { weight: 'bold' } } },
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
