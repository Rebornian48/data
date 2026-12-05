@extends('layouts.app')

@section('title', 'Team Composition Timeline - JKT48 Database')

@section('content')
<style>
    .timeline-container { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .gantt-row { display: flex; align-items: center; min-height: 32px; }
    .gantt-label { min-width: 140px; max-width: 140px; padding: 4px 8px; font-size: .75rem; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .gantt-track { position: relative; height: 28px; flex: 1; }
    .gantt-bar {
        position: absolute; height: 22px; top: 3px;
        border: 2px solid #000; cursor: pointer;
        font-size: .65rem; font-weight: 700; color: #000;
        display: flex; align-items: center; padding: 0 4px;
        overflow: hidden; white-space: nowrap; text-overflow: ellipsis;
        transition: filter .1s;
    }
    .gantt-bar:hover { filter: brightness(1.15); z-index: 10; }
    .gantt-bar.is-active { box-shadow: 2px 2px 0 #000; }
    .gantt-axis { display: flex; border-top: 2px solid #000; }
    .gantt-axis-label { font-size: .7rem; font-weight: 700; text-align: center; border-left: 1px solid #ccc; }
    .team-section { border: 3px solid #000; box-shadow: 6px 6px 0 #000; background: #fff; margin-bottom: 24px; }
    .team-header { padding: 12px 16px; border-bottom: 3px solid #000; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .team-badge { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border: 3px solid #000; font-weight: 900; font-size: 1rem; }
    .stat-chip { display: inline-flex; align-items: center; gap: 4px; padding: 2px 10px; border: 2px solid #000; font-size: .75rem; font-weight: 700; background: #fef2d0; }
    .filter-btn {
        padding: 6px 14px; border: 3px solid #000; font-weight: 700; font-size: .8rem;
        cursor: pointer; font-family: inherit; transition: transform .08s, box-shadow .08s;
        box-shadow: 3px 3px 0 #000;
    }
    .filter-btn:active { transform: translate(3px,3px); box-shadow: 0 0 0 #000; }
    .filter-btn.active { background: #000; color: #fff; }
    .tooltip-box {
        display: none; position: fixed; z-index: 100; padding: 8px 12px;
        background: #fff; border: 3px solid #000; box-shadow: 4px 4px 0 #000;
        font-size: .8rem; font-weight: 600; max-width: 280px; pointer-events: none;
    }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="display text-3xl sm:text-4xl font-black mb-1">Team Composition Timeline</h1>
        <p class="text-sm font-bold" style="color:#666;">Visualisasi komposisi setiap team dari waktu ke waktu — member masuk dan keluar.</p>
    </div>

    {{-- Stats overview --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-{{ min(count($teamStats), 6) }} gap-4 mb-8">
        @foreach ($teamStats as $stat)
        <div class="p-4" style="border:3px solid #000;box-shadow:4px 4px 0 #000;background:{{ $stat['color'] ?? '#fff' }};">
            <div class="display text-lg">{{ $stat['code'] }}</div>
            <div class="text-2xl font-black">{{ $stat['currentCount'] }}</div>
            <div class="text-xs font-bold">aktif / {{ $stat['totalCount'] }} total</div>
        </div>
        @endforeach
    </div>

    {{-- Filter --}}
    <div class="flex flex-wrap gap-2 mb-6">
        <button class="filter-btn no-neo active" data-filter="all" onclick="filterTeam('all', this)">SEMUA</button>
        @foreach ($teams as $team)
        <button class="filter-btn no-neo" data-filter="{{ $team->code }}" onclick="filterTeam('{{ $team->code }}', this)"
                style="background:{{ $team->color ?? '#fff' }};">
            {{ $team->code }}
        </button>
        @endforeach
    </div>

    {{-- Timeline sections per team --}}
    <div id="timelineSections">
    @foreach ($teams as $team)
        @php
            $teamMemberships = $timelineData->where('teamCode', $team->code)->values();
            $members = $teamMemberships->groupBy('member')->sortKeys();
        @endphp
        @if ($teamMemberships->count() > 0)
        <div class="team-section" data-team="{{ $team->code }}">
            <div class="team-header" style="background:{{ $team->color ?? '#fef2d0' }};">
                <div class="team-badge" style="background:#fff;">{{ $team->code }}</div>
                <div>
                    <div class="display text-xl">{{ $team->name }}</div>
                    <div class="text-xs font-bold">
                        @if ($team->formed_at)
                            Dibentuk {{ $team->formed_at->format('d M Y') }}
                        @endif
                        @if ($team->disbanded_at)
                            · Dibubarkan {{ $team->disbanded_at->format('d M Y') }}
                        @endif
                    </div>
                </div>
                <div class="ml-auto flex gap-2">
                    <span class="stat-chip">{{ $teamMemberships->where('active', true)->count() }} aktif</span>
                    <span class="stat-chip">{{ $members->count() }} member</span>
                </div>
            </div>
            <div class="timeline-container p-4" data-team-code="{{ $team->code }}">
                <div class="gantt-chart" style="min-width:800px;">
                    {{-- Rendered by JS --}}
                </div>
            </div>
        </div>
        @endif
    @endforeach
    </div>
</div>

<div class="tooltip-box" id="ganttTooltip"></div>

<script>
const allData = {!! json_encode($timelineData) !!};
const today = new Date('{{ now()->format('Y-m-d') }}');

function getTeamData(teamCode) {
    return allData.filter(d => d.teamCode === teamCode);
}

function dateToX(date, minDate, maxDate, width) {
    const total = maxDate - minDate;
    if (total <= 0) return 0;
    return ((date - minDate) / total) * width;
}

function renderGantt(container, teamCode) {
    const data = getTeamData(teamCode);
    if (!data.length) return;

    const memberMap = {};
    data.forEach(d => {
        if (!memberMap[d.member]) memberMap[d.member] = [];
        memberMap[d.member].push(d);
    });

    const memberNames = Object.keys(memberMap).sort();
    const allDates = data.flatMap(d => [new Date(d.start), new Date(d.end)]);
    const minDate = new Date(Math.min(...allDates));
    const maxDate = new Date(Math.max(...allDates));

    const minYear = minDate.getFullYear();
    const maxYear = maxDate.getFullYear();
    const years = [];
    for (let y = minYear; y <= maxYear; y++) years.push(y);

    const trackWidth = Math.max(800, years.length * 100);
    const chart = container.querySelector('.gantt-chart');
    chart.style.minWidth = trackWidth + 140 + 'px';
    chart.innerHTML = '';

    // Axis
    const axisHtml = '<div class="gantt-row"><div class="gantt-label"></div><div class="gantt-axis" style="flex:1;">' +
        years.map(y => {
            const yStart = new Date(y, 0, 1);
            const yEnd = new Date(y + 1, 0, 1);
            const left = dateToX(yStart, minDate, maxDate, trackWidth);
            const width = dateToX(yEnd, minDate, maxDate, trackWidth) - left;
            return '<div class="gantt-axis-label" style="width:' + Math.max(width, 0) + 'px;">' + y + '</div>';
        }).join('') + '</div></div>';

    let rowsHtml = '';
    memberNames.forEach(name => {
        const entries = memberMap[name];
        let barsHtml = '';
        entries.forEach(d => {
            const start = new Date(d.start);
            const end = new Date(d.end);
            const left = dateToX(start, minDate, maxDate, trackWidth);
            const width = Math.max(dateToX(end, minDate, maxDate, trackWidth) - left, 4);
            const color = d.teamColor || '#ffd23f';
            const activeClass = d.active ? 'is-active' : '';
            barsHtml += '<div class="gantt-bar ' + activeClass + '" ' +
                'style="left:' + left + 'px;width:' + width + 'px;background:' + color + ';" ' +
                'data-member="' + d.member + '" data-gen="' + (d.generation || '') + '" ' +
                'data-start="' + d.start + '" data-end="' + (d.active ? 'sekarang' : d.end) + '" ' +
                'data-active="' + (d.active ? '1' : '0') + '">' +
                (width > 50 ? d.member : '') +
                '</div>';
        });

        const isActive = entries.some(e => e.active);
        const dot = isActive ? '<span style="display:inline-block;width:6px;height:6px;background:#22c55e;border:1px solid #000;margin-right:3px;"></span>' : '';

        rowsHtml += '<div class="gantt-row" style="border-bottom:1px solid #eee;">' +
            '<div class="gantt-label">' + dot + name + '</div>' +
            '<div class="gantt-track" style="width:' + trackWidth + 'px;">' + barsHtml + '</div>' +
            '</div>';
    });

    // Year grid lines
    const gridHtml = '<div style="position:absolute;top:0;left:0;width:100%;height:100%;pointer-events:none;">' +
        years.map(y => {
            const x = dateToX(new Date(y, 0, 1), minDate, maxDate, trackWidth);
            return '<div style="position:absolute;left:' + x + 'px;top:0;bottom:0;border-left:1px dashed #ddd;"></div>';
        }).join('') + '</div>';

    chart.innerHTML = axisHtml +
        '<div style="position:relative;">' + gridHtml + rowsHtml + '</div>';
}

// Tooltip
const tooltip = document.getElementById('ganttTooltip');
document.addEventListener('mouseover', function(e) {
    const bar = e.target.closest('.gantt-bar');
    if (!bar) { tooltip.style.display = 'none'; return; }
    const member = bar.dataset.member;
    const gen = bar.dataset.gen ? ' (Gen ' + bar.dataset.gen + ')' : '';
    const start = new Date(bar.dataset.start).toLocaleDateString('id-ID', {day:'numeric', month:'short', year:'numeric'});
    const end = bar.dataset.active === '1' ? 'Sekarang' : new Date(bar.dataset.end).toLocaleDateString('id-ID', {day:'numeric', month:'short', year:'numeric'});
    tooltip.innerHTML = '<strong>' + member + gen + '</strong><br>' + start + ' — ' + end;
    tooltip.style.display = 'block';
});
document.addEventListener('mousemove', function(e) {
    if (tooltip.style.display === 'block') {
        tooltip.style.left = (e.clientX + 12) + 'px';
        tooltip.style.top = (e.clientY - 10) + 'px';
    }
});
document.addEventListener('mouseout', function(e) {
    if (e.target.closest('.gantt-bar')) tooltip.style.display = 'none';
});

// Filter
function filterTeam(code, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.team-section').forEach(el => {
        el.style.display = (code === 'all' || el.dataset.team === code) ? '' : 'none';
    });
}

// Render all on load
document.querySelectorAll('.timeline-container').forEach(container => {
    renderGantt(container, container.dataset.teamCode);
});
</script>
@endsection
