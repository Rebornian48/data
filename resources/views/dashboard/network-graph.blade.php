@extends('layouts.app')

@section('title', 'Network Graph - JKT48 Database')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/d3@7"></script>
<style>
    #graphContainer {
        border: 1px solid var(--jkt-border); border-radius: 12px; background: var(--jkt-white);
        position: relative; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    #graphSvg { width: 100%; display: block; }
    .node-label { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 10px; pointer-events: none; fill: var(--jkt-text, #020817); }
    .graph-tooltip {
        display: none; position: fixed; z-index: 100; padding: 12px 16px;
        background: var(--jkt-white); border: 1px solid var(--jkt-border, #E2E8F0); border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        font-size: .8rem; max-width: 280px; pointer-events: none;
        color: var(--jkt-text, #020817);
    }
    .control-panel {
        display: flex; flex-wrap: wrap; gap: 10px; padding: 14px 20px;
        border-bottom: 1px solid var(--jkt-border, #E2E8F0); background: var(--jkt-bg); align-items: center;
        border-radius: 12px 12px 0 0;
    }
    .control-label { font-size: .75rem; font-weight: 700; color: var(--jkt-muted, #64748B); }
    .control-slider { width: 120px; accent-color: var(--jkt-red, #E20514); }
    .stat-box { padding: 4px 14px; border-radius: 9999px; font-weight: 700; font-size: .8rem; background: var(--jkt-white); border: 1px solid var(--jkt-border, #E2E8F0); color: var(--jkt-text, #020817); }
    .legend-item { display: flex; align-items: center; gap: 4px; font-size: .75rem; font-weight: 600; color: var(--jkt-text, #020817); }
    .legend-circle { width: 12px; height: 12px; border-radius: 50%; border: none; }
</style>

<div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-3xl sm:text-4xl font-extrabold mb-2" style="color:var(--jkt-text);letter-spacing:-0.025em;">Network Graph</h1>
        <p class="text-sm" style="color:var(--jkt-muted);">Siapa tampil bersama siapa paling sering di single dan coupling songs — force-directed graph.</p>
    </div>

    <div class="flex flex-wrap gap-4 mb-4">
        <div class="stat-box">{{ count($nodes) }} member</div>
        <div class="stat-box">{{ count($links) }} koneksi</div>
        <div class="flex flex-wrap gap-3 ml-auto">
            <div class="legend-item"><div class="legend-circle" style="background:#10B981;"></div> Aktif</div>
            <div class="legend-item"><div class="legend-circle" style="background:#94A3B8;"></div> Lulus</div>
        </div>
    </div>

    <div id="graphContainer">
        <div class="control-panel">
            <span class="control-label">Min koneksi:</span>
            <input type="range" id="minLinks" class="control-slider no-neo" min="1" max="20" value="3">
            <span id="minLinksVal" class="stat-box">3</span>
            <span class="control-label ml-4">Link opacity:</span>
            <input type="range" id="linkOpacity" class="control-slider no-neo" min="5" max="100" value="30">
        </div>
        <svg id="graphSvg" viewBox="0 0 1200 700"></svg>
    </div>
</div>

<div class="graph-tooltip" id="graphTooltip"></div>

<script>
const rawNodes = {!! json_encode($nodes) !!};
const rawLinks = {!! json_encode($links) !!};
const width = 1200, height = 700;

const svg = d3.select('#graphSvg');
const g = svg.append('g');

svg.call(d3.zoom().scaleExtent([0.3, 5]).on('zoom', (e) => g.attr('transform', e.transform)));

const tooltip = document.getElementById('graphTooltip');
let minLinkValue = 3;

function buildGraph(minVal) {
    const filteredLinks = rawLinks.filter(l => l.value >= minVal);
    const nodeIds = new Set();
    filteredLinks.forEach(l => { nodeIds.add(l.source.id ?? l.source); nodeIds.add(l.target.id ?? l.target); });
    const filteredNodes = rawNodes.filter(n => nodeIds.has(n.id));

    const nodeMap = {};
    filteredNodes.forEach(n => { nodeMap[n.id] = { ...n }; });
    const links = filteredLinks.map(l => ({
        source: l.source.id ?? l.source,
        target: l.target.id ?? l.target,
        value: l.value
    })).filter(l => nodeMap[l.source] && nodeMap[l.target]);
    const nodes = Object.values(nodeMap);

    const maxVal = Math.max(...links.map(l => l.value), 1);
    const maxApp = Math.max(...nodes.map(n => n.appearances), 1);

    g.selectAll('*').remove();

    const linkSel = g.append('g').selectAll('line')
        .data(links).join('line')
        .attr('stroke', '#CBD5E1')
        .attr('stroke-width', d => Math.max(1, (d.value / maxVal) * 5))
        .attr('stroke-opacity', parseFloat(document.getElementById('linkOpacity').value) / 100);

    const nodeSel = g.append('g').selectAll('circle')
        .data(nodes, d => d.id).join('circle')
        .attr('r', d => 5 + (d.appearances / maxApp) * 15)
        .attr('fill', d => d.status === 'Aktif' ? '#10B981' : '#94A3B8')
        .attr('stroke', '#fff')
        .attr('stroke-width', 2)
        .style('cursor', 'pointer')
        .call(d3.drag()
            .on('start', (e, d) => { if (!e.active) sim.alphaTarget(0.3).restart(); d.fx = d.x; d.fy = d.y; })
            .on('drag', (e, d) => { d.fx = e.x; d.fy = e.y; })
            .on('end', (e, d) => { if (!e.active) sim.alphaTarget(0); d.fx = null; d.fy = null; })
        );

    nodeSel.on('mouseover', function(e, d) {
        const conns = links.filter(l => (l.source.id ?? l.source) === d.id || (l.target.id ?? l.target) === d.id);
        const topConns = conns.sort((a, b) => b.value - a.value).slice(0, 5).map(l => {
            const otherId = (l.source.id ?? l.source) === d.id ? (l.target.id ?? l.target) : (l.source.id ?? l.source);
            const other = nodes.find(n => n.id === otherId);
            return (other?.name || '?') + ' (' + l.value + 'x)';
        });
        tooltip.innerHTML = '<strong>' + d.name + '</strong>' +
            (d.generation ? ' <span style="color:var(--jkt-muted);">Gen ' + d.generation + '</span>' : '') +
            '<br><span style="color:var(--jkt-muted);">Tampil di ' + d.appearances + ' single/coupling</span>' +
            '<br><br><strong>Top koneksi:</strong><br>' + topConns.join('<br>');
        tooltip.style.display = 'block';
    }).on('mousemove', function(e) {
        tooltip.style.left = (e.clientX + 12) + 'px';
        tooltip.style.top = (e.clientY - 10) + 'px';
    }).on('mouseout', function() {
        tooltip.style.display = 'none';
    }).on('click', function(e, d) {
        window.open(d.url, '_blank');
    });

    const labelSel = g.append('g').selectAll('text')
        .data(nodes.filter(n => n.appearances > maxApp * 0.3), d => d.id).join('text')
        .attr('class', 'node-label')
        .attr('text-anchor', 'middle')
        .attr('dy', d => -(8 + (d.appearances / maxApp) * 15))
        .text(d => d.name);

    const sim = d3.forceSimulation(nodes)
        .force('link', d3.forceLink(links).id(d => d.id).distance(d => 80 - (d.value / maxVal) * 40).strength(d => 0.3 + (d.value / maxVal) * 0.7))
        .force('charge', d3.forceManyBody().strength(-100))
        .force('center', d3.forceCenter(width / 2, height / 2))
        .force('collision', d3.forceCollide().radius(d => 10 + (d.appearances / maxApp) * 15))
        .on('tick', () => {
            linkSel.attr('x1', d => d.source.x).attr('y1', d => d.source.y)
                   .attr('x2', d => d.target.x).attr('y2', d => d.target.y);
            nodeSel.attr('cx', d => d.x).attr('cy', d => d.y);
            labelSel.attr('x', d => d.x).attr('y', d => d.y);
        });

    return { linkSel, sim };
}

let graph = buildGraph(minLinkValue);

document.getElementById('minLinks').addEventListener('input', function() {
    minLinkValue = parseInt(this.value);
    document.getElementById('minLinksVal').textContent = minLinkValue;
    graph = buildGraph(minLinkValue);
});

document.getElementById('linkOpacity').addEventListener('input', function() {
    const val = parseFloat(this.value) / 100;
    g.selectAll('line').attr('stroke-opacity', val);
});
</script>
@endsection
