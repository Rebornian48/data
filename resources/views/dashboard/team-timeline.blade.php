@extends('layouts.app')

@section('title', 'Team Composition Timeline - JKT48 Database')

@section('content')
<style>
    .timeline-container { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .gantt-row { display: flex; align-items: center; min-height: 32px; }
    .gantt-label { min-width: 140px; max-width: 140px; padding: 4px 8px; font-size: .75rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--jkt-text); }
    .gantt-track { position: relative; height: 28px; flex: 1; }
    .gantt-bar {
        position: absolute; height: 22px; top: 3px;
        border: none; border-radius: 6px; cursor: pointer;
        font-size: .65rem; font-weight: 600; color: #fff;
        display: flex; align-items: center; padding: 0 6px;
        overflow: hidden; white-space: nowrap; text-overflow: ellipsis;
        transition: opacity .15s;
    }
    .gantt-bar:hover { opacity: .85; z-index: 10; }
    .gantt-bar.is-active { box-shadow: 0 1px 3px rgba(0,0,0,0.2); }
    .gantt-axis { display: flex; border-top: 1px solid var(--jkt-border); }
    .gantt-axis-label { font-size: .7rem; font-weight: 600; text-align: center; border-left: 1px solid var(--jkt-border); color: var(--jkt-muted); }
    .team-section { background: var(--jkt-white); margin-bottom: 20px; border-radius: 12px; border: 1px solid var(--jkt-border); box-shadow: 0 1px 3px rgba(0,0,0,0.08); overflow: hidden; }
    .team-header { padding: 14px 20px; border-bottom: 1px solid var(--jkt-border); display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .team-badge { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 10px; font-weight: 800; font-size: 1rem; color: #fff; }
    .stat-chip { display: inline-flex; align-items: center; gap: 4px; padding: 4px 12px; border-radius: 9999px; font-size: .75rem; font-weight: 600; background: var(--jkt-bg); color: var(--jkt-muted); }
    .filter-btn {
        padding: 6px 16px; border: 1px solid var(--jkt-border); border-radius: 9999px; font-weight: 600; font-size: .8rem;
        cursor: pointer; font-family: inherit; transition: all .15s;
        box-shadow: none; background: var(--jkt-white); color: var(--jkt-text);
    }
    .filter-btn:hover { background: var(--jkt-red-light); color: var(--jkt-red); border-color: var(--jkt-red); }
    .filter-btn.active { background: var(--jkt-red); color: #fff; border-color: var(--jkt-red); }
    .tooltip-box {
        display: none; position: fixed; z-index: 100; padding: 10px 14px;
        background: var(--jkt-white); border: 1px solid var(--jkt-border); border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        font-size: .8rem; font-weight: 500; max-width: 280px; pointer-events: none;
        color: var(--jkt-text);
    }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-3xl sm:text-4xl font-extrabold mb-2" style="color:var(--jkt-text);letter-spacing:-0.025em;">Team Composition Timeline</h1>
        <p class="text-sm" style="color:var(--jkt-muted);">Visualisasi komposisi setiap team dari waktu ke waktu — member masuk dan keluar.</p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-{{ min(count($teamStats), 6) }} gap-4 mb-8">
        @foreach ($teamStats as $stat)
        <div class="p-4 rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="text-sm font-bold" style="color:{{ $stat['color'] ?? 'var(--jkt-muted)' }};">{{ $stat['code'] }}</div>
            <div class="text-2xl font-extrabold" style="color:var(--jkt-text);">{{ $stat['currentCount'] }}</div>
            <div class="text-xs" style="color:var(--jkt-muted);">aktif / {{ $stat['totalCount'] }} total</div>
        </div>
        @endforeach
    </div>

    <div class="flex flex-wrap gap-2 mb-6">
        <button class="filter-btn no-neo active" data-filter="all" onclick="filterTeam('all', this)">Semua</button>
        @foreach ($teams as $team)
        <button class="filter-btn no-neo" data-filter="{{ $team->code }}" onclick="filterTeam('{{ $team->code }}', this)">
            {{ $team->code }}
        </button>
        @endforeach
    </div>

    <div id="timelineSections">
    @foreach ($teams as $team)
        @php
            $teamMemberships = $timelineData->where('teamCode', $team->code)->values();
            $members = $teamMemberships->groupBy('member')->sortKeys();
        @endphp
        @if ($teamMemberships->count() > 0)
        <div class="team-section" data-team="{{ $team->code }}">
            <div class="team-header" style="background:{{ $team->color ?? '#F8FAFC' }}20;">
                <div class="team-badge" style="background:{{ $team->color ?? '#94A3B8' }};">{{ $team->code }}</div>
                <div>
                    <div class="text-lg font-bold" style="color:var(--jkt-text);">{{ $team->name }}</div>
                    <div class="text-xs" style="color:var(--jkt-muted);">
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
                <div class="gantt-chart" style="min-width:800px;"></div>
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
            const color = d.teamColor || '#94A3B8';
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
        const dot = isActive ? '<span style="display:inline-block;width:6px;height:6px;background:#10B981;border-radius:50%;margin-right:4px;"></span>' : '';

        rowsHtml += '<div class="gantt-row" style="border-bottom:1px solid var(--jkt-border, #E2E8F0);">' +
            '<div class="gantt-label">' + dot + name + '</div>' +
            '<div class="gantt-track" style="width:' + trackWidth + 'px;">' + barsHtml + '</div>' +
            '</div>';
    });

    const gridHtml = '<div style="position:absolute;top:0;left:0;width:100%;height:100%;pointer-events:none;">' +
        years.map(y => {
            const x = dateToX(new Date(y, 0, 1), minDate, maxDate, trackWidth);
            return '<div style="position:absolute;left:' + x + 'px;top:0;bottom:0;border-left:1px dashed #E2E8F0;"></div>';
        }).join('') + '</div>';

    chart.innerHTML = axisHtml +
        '<div style="position:relative;">' + gridHtml + rowsHtml + '</div>';
}

const tooltip = document.getElementById('ganttTooltip');
document.addEventListener('mouseover', function(e) {
    const bar = e.target.closest('.gantt-bar');
    if (!bar) { tooltip.style.display = 'none'; return; }
    const member = bar.dataset.member;
    const gen = bar.dataset.gen ? ' (Gen ' + bar.dataset.gen + ')' : '';
    const start = new Date(bar.dataset.start).toLocaleDateString('id-ID', {day:'numeric', month:'short', year:'numeric'});
    const end = bar.dataset.active === '1' ? 'Sekarang' : new Date(bar.dataset.end).toLocaleDateString('id-ID', {day:'numeric', month:'short', year:'numeric'});
    tooltip.innerHTML = '<strong>' + member + gen + '</strong><br><span style="color:var(--jkt-muted);">' + start + ' — ' + end + '</span>';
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

function filterTeam(code, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.team-section').forEach(el => {
        el.style.display = (code === 'all' || el.dataset.team === code) ? '' : 'none';
    });
}

document.querySelectorAll('.timeline-container').forEach(container => {
    renderGantt(container, container.dataset.teamCode);
});
</script>
@endsection
