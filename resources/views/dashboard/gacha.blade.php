@extends('layouts.app')

@section('title', 'Gacha Member Simulator - JKT48 Database')

@section('content')
<style>
    .gc-wrap { max-width: 72rem; margin: 0 auto; padding: 2rem 1rem; }
    .gc-head { margin-bottom: 1.5rem; }
    .gc-title { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; font-size: 2rem; line-height: 1.15; color: var(--jkt-text, #020817); font-weight: 800; letter-spacing: -0.025em; margin: 0 0 .35rem; }
    .gc-sub { color: var(--jkt-muted, #64748B); font-size: .95rem; font-weight: 500; margin: 0; }

    .gc-rates { display: flex; gap: .6rem; flex-wrap: wrap; margin: 1rem 0 1.25rem; }
    .gc-rate { font-size: .78rem; font-weight: 700; padding: .3rem .7rem; border-radius: 999px; display: inline-flex; gap: .35rem; align-items: center; }
    .gc-rate.ssr { background: #FEF3C7; color: #92400E; }
    .gc-rate.sr  { background: #EDE9FE; color: #6D28D9; }
    .gc-rate.r   { background: #DBEAFE; color: #1E40AF; }

    .gc-controls { display: flex; gap: .75rem; flex-wrap: wrap; align-items: center; margin-bottom: 1.25rem; }
    .gc-btn {
        border: none; border-radius: 12px; padding: .75rem 1.4rem; font-weight: 800; font-size: 1rem; cursor: pointer;
        font-family: inherit; transition: transform .1s, box-shadow .12s; box-shadow: 0 4px 14px rgba(226,5,20,0.25);
    }
    .gc-btn:active { transform: translateY(1px); }
    .gc-btn.primary { background: var(--jkt-red, #E20514); color: #fff; }
    .gc-btn.gold { background: linear-gradient(135deg,#F59E0B,#D97706); color: #fff; box-shadow: 0 4px 14px rgba(217,119,6,0.3); }
    .gc-btn.ghost { background: var(--jkt-white,#fff); color: var(--jkt-text,#020817); border: 1px solid var(--jkt-border,#E2E8F0); box-shadow: 0 1px 2px rgba(0,0,0,.05); font-weight: 600; font-size: .9rem; }
    .gc-btn:disabled { opacity: .5; cursor: not-allowed; }

    /* Stats bar */
    .gc-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(110px,1fr)); gap: .75rem; margin-bottom: 1.5rem; }
    .gc-stat { background: var(--jkt-white,#fff); border: 1px solid var(--jkt-border,#E2E8F0); border-radius: 14px; padding: .8rem; text-align: center; box-shadow: 0 1px 2px rgba(0,0,0,.05); }
    .gc-stat .n { font-size: 1.5rem; font-weight: 800; color: var(--jkt-text,#020817); font-variant-numeric: tabular-nums; line-height: 1; }
    .gc-stat .l { font-size: .68rem; text-transform: uppercase; letter-spacing: .06em; color: var(--jkt-muted,#64748B); font-weight: 700; margin-top: .3rem; }
    .gc-stat .n.ssr { color: #D97706; } .gc-stat .n.sr { color: #7C3AED; }

    /* Results */
    .gc-results { display: grid; grid-template-columns: repeat(auto-fill, minmax(130px,1fr)); gap: .9rem; min-height: 60px; margin-bottom: 1.5rem; }
    .gc-card { border-radius: 16px; overflow: hidden; position: relative; background: var(--jkt-white,#fff); border: 2px solid var(--jkt-border,#E2E8F0); text-decoration: none; color: inherit; opacity: 0; transform: scale(.7) rotateY(90deg); animation: gcReveal .45s ease forwards; }
    @keyframes gcReveal { to { opacity: 1; transform: scale(1) rotateY(0); } }
    .gc-card.ssr { border-color: #F59E0B; box-shadow: 0 0 0 3px #FEF3C7, 0 8px 22px rgba(217,119,6,.3); }
    .gc-card.sr  { border-color: #8B5CF6; box-shadow: 0 0 0 3px #EDE9FE, 0 6px 16px rgba(124,58,237,.22); }
    .gc-card.r   { border-color: #93C5FD; }
    .gc-card-img { width: 100%; aspect-ratio: 3/4; object-fit: cover; object-position: top; background: var(--jkt-red-light,#FCE6E8); display: block; }
    .gc-card-fallback { width: 100%; aspect-ratio: 3/4; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 800; color: var(--jkt-red,#E20514); background: var(--jkt-red-light,#FCE6E8); }
    .gc-badge { position: absolute; top: .5rem; left: .5rem; font-size: .72rem; font-weight: 800; padding: .15rem .5rem; border-radius: 6px; color: #fff; }
    .gc-badge.ssr { background: #D97706; } .gc-badge.sr { background: #7C3AED; } .gc-badge.r { background: #2563EB; }
    .gc-card-body { padding: .55rem .6rem; }
    .gc-card-name { font-size: .85rem; font-weight: 700; line-height: 1.15; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .gc-card-gen { font-size: .72rem; color: var(--jkt-muted,#64748B); font-weight: 600; }
    .gc-empty { grid-column: 1/-1; text-align: center; color: var(--jkt-muted,#64748B); font-weight: 500; padding: 1.5rem 0; }

    .gc-section-title { font-size: 1.1rem; font-weight: 800; margin: 0 0 .85rem; color: var(--jkt-text,#020817); }
    .gc-hist { display: flex; flex-direction: column; gap: .4rem; max-height: 320px; overflow-y: auto; }
    .gc-hist-row { display: flex; align-items: center; gap: .6rem; padding: .5rem .7rem; background: var(--jkt-white,#fff); border: 1px solid var(--jkt-border,#E2E8F0); border-radius: 10px; font-size: .85rem; }
    .gc-hist-row .rr { font-weight: 800; font-size: .72rem; padding: .1rem .45rem; border-radius: 5px; color: #fff; }
    .gc-hist-row .rr.ssr { background:#D97706; } .gc-hist-row .rr.sr { background:#7C3AED; } .gc-hist-row .rr.r { background:#2563EB; }
    .gc-hist-row .nm { font-weight: 600; flex: 1; }
    .gc-hist-row .tm { color: var(--jkt-muted,#64748B); font-size: .72rem; }

    .gc-note { font-size: .78rem; color: var(--jkt-muted,#64748B); margin-top: .5rem; }

    @media (max-width: 640px) { .gc-title { font-size: 1.5rem; } }
</style>

<div class="gc-wrap" data-pool='@json($pool)'>
    <div class="gc-head">
        <h1 class="gc-title">Gacha Member Simulator</h1>
        <p class="gc-sub">Tarik member JKT48 secara acak. Rarity ditentukan dari rekam jejak senbatsu &amp; center — cuma simulasi seru, bukan event resmi.</p>
    </div>

    <div class="gc-rates">
        <span class="gc-rate ssr">SSR 3% &middot; {{ $counts['SSR'] }} member</span>
        <span class="gc-rate sr">SR 12% &middot; {{ $counts['SR'] }} member</span>
        <span class="gc-rate r">R 85% &middot; {{ $counts['R'] }} member</span>
    </div>

    <div class="gc-controls">
        <button type="button" class="gc-btn primary" id="pull1">Tarik 1&times;</button>
        <button type="button" class="gc-btn gold" id="pull10">Tarik 10&times; (jamin SR+)</button>
        <button type="button" class="gc-btn ghost" id="resetBtn">Reset riwayat</button>
    </div>

    <div class="gc-stats">
        <div class="gc-stat"><div class="n" id="stTotal">0</div><div class="l">Total Tarik</div></div>
        <div class="gc-stat"><div class="n ssr" id="stSsr">0</div><div class="l">SSR</div></div>
        <div class="gc-stat"><div class="n sr" id="stSr">0</div><div class="l">SR</div></div>
        <div class="gc-stat"><div class="n" id="stR">0</div><div class="l">R</div></div>
        <div class="gc-stat"><div class="n" id="stUniq">0</div><div class="l">Koleksi Unik</div></div>
    </div>

    <div class="gc-results" id="results">
        <div class="gc-empty">Tekan tombol tarik untuk mulai gacha! 🎰</div>
    </div>

    <h2 class="gc-section-title">Riwayat Tarikan</h2>
    <div class="gc-hist" id="history"></div>
    <p class="gc-note" id="emptyHist">Belum ada riwayat.</p>
</div>

<script>
(function () {
    const HIST_KEY = 'rebornian.gacha.history';
    const STAT_KEY = 'rebornian.gacha.stats';
    const wrap = document.querySelector('.gc-wrap');
    const pool = JSON.parse(wrap.dataset.pool || '[]');
    if (!pool.length) return;

    const byRarity = { SSR: [], SR: [], R: [] };
    pool.forEach(m => { (byRarity[m.rarity] || byRarity.R).push(m); });
    // Fallbacks so weighting never dead-ends on an empty tier.
    const tierPool = r => (byRarity[r] && byRarity[r].length) ? byRarity[r] : pool;

    const RATES = [['SSR', 0.03], ['SR', 0.12], ['R', 0.85]];
    function rollRarity() {
        const x = Math.random();
        let acc = 0;
        for (const [r, p] of RATES) { acc += p; if (x < acc) return r; }
        return 'R';
    }
    const pick = arr => arr[Math.floor(Math.random() * arr.length)];
    function drawOne(rarity) {
        const r = rarity || rollRarity();
        return { ...pick(tierPool(r)), rarity: r };
    }

    let history = [];
    let stats = { total: 0, SSR: 0, SR: 0, R: 0, uniq: {} };
    try { history = JSON.parse(localStorage.getItem(HIST_KEY) || '[]'); } catch (e) {}
    try { stats = JSON.parse(localStorage.getItem(STAT_KEY)) || stats; } catch (e) {}
    if (!stats.uniq) stats.uniq = {};

    const $ = id => document.getElementById(id);
    function save() {
        try { localStorage.setItem(HIST_KEY, JSON.stringify(history.slice(-200))); } catch (e) {}
        try { localStorage.setItem(STAT_KEY, JSON.stringify(stats)); } catch (e) {}
    }
    function renderStats() {
        $('stTotal').textContent = stats.total;
        $('stSsr').textContent = stats.SSR;
        $('stSr').textContent = stats.SR;
        $('stR').textContent = stats.R;
        $('stUniq').textContent = Object.keys(stats.uniq).length + ' / ' + pool.length;
    }
    function cardHtml(m, i) {
        const r = m.rarity.toLowerCase();
        const img = m.photo_url
            ? `<img src="${m.photo_url}" alt="${m.name}" class="gc-card-img" loading="lazy">`
            : `<div class="gc-card-fallback">${m.name.charAt(0).toUpperCase()}</div>`;
        return `<a href="${m.url}" class="gc-card ${r}" style="animation-delay:${i * 60}ms">
            <span class="gc-badge ${r}">${m.rarity}</span>
            ${img}
            <div class="gc-card-body">
                <div class="gc-card-name">${m.nickname || m.name}</div>
                <div class="gc-card-gen">${m.generation_name || ''}</div>
            </div>
        </a>`;
    }
    function renderHistory() {
        const el = $('history');
        if (!history.length) { el.innerHTML = ''; $('emptyHist').style.display = 'block'; return; }
        $('emptyHist').style.display = 'none';
        el.innerHTML = history.slice().reverse().slice(0, 100).map(h => {
            const r = h.rarity.toLowerCase();
            return `<div class="gc-hist-row"><span class="rr ${r}">${h.rarity}</span><span class="nm">${h.name}</span><span class="tm">${h.t}</span></div>`;
        }).join('');
    }
    function commit(cards) {
        const now = new Date();
        const t = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        cards.forEach(m => {
            stats.total++; stats[m.rarity]++; stats.uniq[m.id] = 1;
            history.push({ id: m.id, name: m.name, rarity: m.rarity, t });
        });
        save(); renderStats(); renderHistory();
    }
    function show(cards) {
        $('results').innerHTML = cards.map((m, i) => cardHtml(m, i)).join('');
    }

    function pull(n) {
        const cards = [];
        for (let i = 0; i < n; i++) cards.push(drawOne());
        // 10x guarantee at least one SR+
        if (n === 10 && !cards.some(c => c.rarity !== 'R')) {
            cards[Math.floor(Math.random() * 10)] = drawOne(Math.random() < 0.2 ? 'SSR' : 'SR');
        }
        show(cards); commit(cards);
    }

    $('pull1').addEventListener('click', () => pull(1));
    $('pull10').addEventListener('click', () => pull(10));
    $('resetBtn').addEventListener('click', () => {
        if (!confirm('Hapus semua riwayat gacha?')) return;
        history = []; stats = { total: 0, SSR: 0, SR: 0, R: 0, uniq: {} };
        save(); renderStats(); renderHistory();
        $('results').innerHTML = '<div class="gc-empty">Riwayat direset. Tarik lagi! 🎰</div>';
    });

    renderStats(); renderHistory();
})();
</script>
@endsection
