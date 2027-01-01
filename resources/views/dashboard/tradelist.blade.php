@extends('layouts.app')

@section('title', 'Tradelist / Photopack Organizer - JKT48 Database')

@section('content')
<style>
    .tl-wrap { max-width: 82rem; margin: 0 auto; padding: 2rem 1rem; }
    .tl-head { margin-bottom: 1.25rem; }
    .tl-title { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; font-size: 2rem; line-height: 1.15; color: var(--jkt-text,#020817); font-weight: 800; letter-spacing: -0.025em; margin: 0 0 .35rem; }
    .tl-sub { color: var(--jkt-muted,#64748B); font-size: .95rem; font-weight: 500; margin: 0; }

    .tl-toolbar { display: flex; gap: .6rem; flex-wrap: wrap; align-items: center; margin: 1.1rem 0; }
    .tl-search { border: 1px solid var(--jkt-border,#E2E8F0); border-radius: 10px; padding: .55rem .8rem; font-size: .9rem; font-weight: 500; min-width: 200px; flex: 1 1 220px; max-width: 320px; }
    .tl-select { border: 1px solid var(--jkt-border,#E2E8F0); border-radius: 10px; padding: .55rem .7rem; font-weight: 600; font-size: .85rem; background: var(--jkt-white,#fff); }

    .tl-filters { display: flex; gap: .4rem; flex-wrap: wrap; margin-bottom: 1rem; }
    .tl-chip { border: 1px solid var(--jkt-border,#E2E8F0); background: var(--jkt-white,#fff); border-radius: 999px; padding: .4rem .85rem; font-weight: 600; font-size: .82rem; cursor: pointer; color: var(--jkt-text,#334155); display: inline-flex; gap: .4rem; align-items: center; }
    .tl-chip.active { background: var(--jkt-red,#E20514); color: #fff; border-color: var(--jkt-red,#E20514); }
    .tl-chip .ct { font-size: .72rem; opacity: .8; font-variant-numeric: tabular-nums; }

    .tl-legend { font-size: .78rem; color: var(--jkt-muted,#64748B); margin-bottom: 1rem; }
    .tl-legend b { color: var(--jkt-text,#334155); }

    .tl-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(118px,1fr)); gap: .75rem; }
    .tl-card {
        border: 2px solid var(--jkt-border,#E2E8F0); border-radius: 14px; overflow: hidden; cursor: pointer;
        background: var(--jkt-white,#fff); position: relative; transition: border-color .12s, box-shadow .12s, transform .1s; user-select: none;
    }
    .tl-card:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,.1); }
    .tl-card:active { transform: scale(.98); }
    .tl-card.have  { border-color: #16A34A; box-shadow: 0 0 0 2px #DCFCE7; }
    .tl-card.want  { border-color: #D97706; box-shadow: 0 0 0 2px #FEF3C7; }
    .tl-card.trade { border-color: #2563EB; box-shadow: 0 0 0 2px #DBEAFE; }
    .tl-img { width: 100%; aspect-ratio: 3/4; object-fit: cover; object-position: top; display: block; background: var(--jkt-red-light,#FCE6E8); }
    .tl-fallback { width: 100%; aspect-ratio: 3/4; display: flex; align-items: center; justify-content: center; font-size: 2.2rem; font-weight: 800; color: var(--jkt-red,#E20514); background: var(--jkt-red-light,#FCE6E8); }
    .tl-status { position: absolute; top: .4rem; right: .4rem; font-size: .72rem; font-weight: 800; color: #fff; padding: .12rem .45rem; border-radius: 5px; display: none; }
    .tl-card.have .tl-status.s-have { display: block; background: #16A34A; }
    .tl-card.want .tl-status.s-want { display: block; background: #D97706; }
    .tl-card.trade .tl-status.s-trade { display: block; background: #2563EB; }
    .tl-body { padding: .45rem .55rem; }
    .tl-name { font-size: .8rem; font-weight: 700; line-height: 1.15; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .tl-gen { font-size: .72rem; color: var(--jkt-muted,#64748B); font-weight: 600; }
    .tl-grad { opacity: .6; }

    .tl-empty { grid-column: 1/-1; text-align: center; color: var(--jkt-muted,#64748B); font-weight: 500; padding: 2rem 0; }

    /* Export modal */
    .tl-modal-bg { position: fixed; inset: 0; background: rgba(0,0,0,.5); display: none; align-items: center; justify-content: center; z-index: 100; padding: 1rem; }
    .tl-modal-bg.open { display: flex; }
    .tl-modal { background: #fff; border-radius: 16px; max-width: 520px; width: 100%; max-height: 80vh; display: flex; flex-direction: column; overflow: hidden; }
    .tl-modal h3 { margin: 0; padding: 1rem 1.25rem; border-bottom: 1px solid var(--jkt-border,#E2E8F0); font-size: 1.05rem; font-weight: 800; }
    .tl-modal textarea { border: none; resize: none; flex: 1; padding: 1rem 1.25rem; font-family: 'JetBrains Mono', monospace; font-size: .8rem; line-height: 1.5; outline: none; min-height: 240px; }
    .tl-modal-foot { display: flex; gap: .6rem; padding: .9rem 1.25rem; border-top: 1px solid var(--jkt-border,#E2E8F0); }
    .tl-btn { border: none; border-radius: 10px; padding: .6rem 1.1rem; font-weight: 700; font-size: .88rem; cursor: pointer; font-family: inherit; }
    .tl-btn.primary { background: var(--jkt-red,#E20514); color: #fff; }
    .tl-btn.ghost { background: var(--jkt-white,#fff); color: var(--jkt-text,#020817); border: 1px solid var(--jkt-border,#E2E8F0); }

    @media (max-width: 640px) { .tl-title { font-size: 1.5rem; } .tl-grid { grid-template-columns: repeat(auto-fill, minmax(96px,1fr)); } }
</style>

<div class="tl-wrap" data-members='@json($members)'>
    <div class="tl-head">
        <h1 class="tl-title">Tradelist / Photopack Organizer</h1>
        <p class="tl-sub">Tandai koleksi photopack-mu. Data tersimpan lokal di browser ini (LocalStorage), tak dikirim ke mana pun.</p>
    </div>

    <div class="tl-legend">
        Klik kartu untuk ganti status: kosong &rarr; <b style="color:#16A34A">Punya</b> &rarr; <b style="color:#D97706">Mau</b> &rarr; <b style="color:#2563EB">Trade</b> &rarr; kosong.
    </div>

    <div class="tl-toolbar">
        <input type="text" class="tl-search" id="search" placeholder="Cari member&hellip;">
        <select class="tl-select" id="genFilter">
            <option value="">Semua generasi</option>
            @foreach ($generations as $g)
                <option value="{{ $g }}">{{ $g }}</option>
            @endforeach
        </select>
        <button type="button" class="tl-btn ghost" id="exportBtn">Export / Share</button>
        <button type="button" class="tl-btn ghost" id="clearBtn">Reset</button>
    </div>

    <div class="tl-filters" id="filters">
        <span class="tl-chip active" data-f="all">Semua <span class="ct" id="cAll">0</span></span>
        <span class="tl-chip" data-f="have" style="--c:#16A34A">Punya <span class="ct" id="cHave">0</span></span>
        <span class="tl-chip" data-f="want">Mau <span class="ct" id="cWant">0</span></span>
        <span class="tl-chip" data-f="trade">Trade <span class="ct" id="cTrade">0</span></span>
    </div>

    <div class="tl-grid" id="grid"></div>
</div>

<div class="tl-modal-bg" id="modalBg">
    <div class="tl-modal">
        <h3>Export Tradelist</h3>
        <textarea id="exportText" readonly></textarea>
        <div class="tl-modal-foot">
            <button type="button" class="tl-btn primary" id="copyBtn">Salin</button>
            <button type="button" class="tl-btn ghost" id="closeModal">Tutup</button>
        </div>
    </div>
</div>

<script>
(function () {
    const KEY = 'rebornian.tradelist';
    const wrap = document.querySelector('.tl-wrap');
    const members = JSON.parse(wrap.dataset.members || '[]');
    const CYCLE = ['', 'have', 'want', 'trade'];
    const LABEL = { have: 'Punya', want: 'Mau', trade: 'Trade' };

    let state = {};
    try { state = JSON.parse(localStorage.getItem(KEY) || '{}'); } catch (e) {}
    const save = () => { try { localStorage.setItem(KEY, JSON.stringify(state)); } catch (e) {} };

    let filter = 'all';
    let search = '';
    let gen = '';
    const $ = id => document.getElementById(id);
    const grid = $('grid');

    function statusOf(id) { return state[id] || ''; }

    function cardHtml(m) {
        const st = statusOf(m.id);
        const img = m.photo_url
            ? `<img src="${m.photo_url}" alt="${m.name}" class="tl-img" loading="lazy">`
            : `<div class="tl-fallback">${m.name.charAt(0).toUpperCase()}</div>`;
        const grad = m.status === 'Lulus' ? ' tl-grad' : '';
        return `<div class="tl-card ${st}${grad}" data-id="${m.id}">
            ${img}
            <span class="tl-status s-have">PUNYA</span>
            <span class="tl-status s-want">MAU</span>
            <span class="tl-status s-trade">TRADE</span>
            <div class="tl-body">
                <div class="tl-name">${m.nickname || m.name}</div>
                <div class="tl-gen">${m.generation_name || ''}</div>
            </div>
        </div>`;
    }

    function visible() {
        return members.filter(m => {
            if (filter !== 'all' && statusOf(m.id) !== filter) return false;
            if (gen && m.generation_name !== gen) return false;
            if (search) {
                const q = search.toLowerCase();
                if (!((m.name || '').toLowerCase().includes(q) || (m.nickname || '').toLowerCase().includes(q))) return false;
            }
            return true;
        });
    }

    function renderGrid() {
        const vis = visible();
        grid.innerHTML = vis.length
            ? vis.map(cardHtml).join('')
            : '<div class="tl-empty">Tak ada member cocok filter ini.</div>';
    }

    function renderCounts() {
        let have = 0, want = 0, trade = 0;
        members.forEach(m => { const s = statusOf(m.id); if (s === 'have') have++; else if (s === 'want') want++; else if (s === 'trade') trade++; });
        $('cAll').textContent = members.length;
        $('cHave').textContent = have;
        $('cWant').textContent = want;
        $('cTrade').textContent = trade;
    }

    grid.addEventListener('click', function (e) {
        const card = e.target.closest('.tl-card');
        if (!card) return;
        const id = card.dataset.id;
        const cur = statusOf(id);
        const next = CYCLE[(CYCLE.indexOf(cur) + 1) % CYCLE.length];
        if (next) state[id] = next; else delete state[id];
        save();
        // Update this card in place (or re-render if a filter would hide it).
        if (filter !== 'all') { renderGrid(); } else {
            card.classList.remove('have', 'want', 'trade');
            if (next) card.classList.add(next);
        }
        renderCounts();
    });

    $('filters').addEventListener('click', function (e) {
        const chip = e.target.closest('.tl-chip');
        if (!chip) return;
        filter = chip.dataset.f;
        document.querySelectorAll('.tl-chip').forEach(c => c.classList.toggle('active', c === chip));
        renderGrid();
    });

    $('search').addEventListener('input', function () { search = this.value.trim(); renderGrid(); });
    $('genFilter').addEventListener('change', function () { gen = this.value; renderGrid(); });

    $('clearBtn').addEventListener('click', function () {
        if (!confirm('Reset semua tanda koleksi?')) return;
        state = {}; save(); renderGrid(); renderCounts();
    });

    // Export
    function buildExport() {
        const groups = { have: [], want: [], trade: [] };
        members.forEach(m => { const s = statusOf(m.id); if (groups[s]) groups[s].push(m.name); });
        let out = 'JKT48 Photopack Tradelist\n';
        out += '========================\n\n';
        out += `✅ PUNYA (${groups.have.length}):\n` + (groups.have.join(', ') || '-') + '\n\n';
        out += `🔎 MAU (${groups.want.length}):\n` + (groups.want.join(', ') || '-') + '\n\n';
        out += `🔁 TRADE (${groups.trade.length}):\n` + (groups.trade.join(', ') || '-') + '\n';
        return out;
    }
    $('exportBtn').addEventListener('click', function () {
        $('exportText').value = buildExport();
        $('modalBg').classList.add('open');
    });
    $('closeModal').addEventListener('click', () => $('modalBg').classList.remove('open'));
    $('modalBg').addEventListener('click', e => { if (e.target === $('modalBg')) $('modalBg').classList.remove('open'); });
    $('copyBtn').addEventListener('click', function () {
        const ta = $('exportText'); ta.select();
        try { navigator.clipboard.writeText(ta.value); } catch (e) { document.execCommand('copy'); }
        this.textContent = 'Tersalin ✓';
        setTimeout(() => { this.textContent = 'Salin'; }, 1500);
    });

    renderGrid(); renderCounts();
})();
</script>
@endsection
