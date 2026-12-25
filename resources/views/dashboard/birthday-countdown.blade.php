@extends('layouts.app')

@section('title', 'Hitung Mundur Ulang Tahun - JKT48 Database')

@section('content')
<style>
    .bd-wrap { max-width: 88rem; margin: 0 auto; padding: 2rem 1rem; }
    .bd-head { margin-bottom: 1.5rem; }
    .bd-title {
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif; font-size: 2rem; line-height: 1.15;
        color: var(--jkt-text, #020817); font-weight: 800; letter-spacing: -0.025em; margin: 0 0 .35rem;
    }
    .bd-sub { color: var(--jkt-muted, #64748B); font-size: .95rem; font-weight: 500; margin: 0; }

    /* Oshi hero card */
    .oshi-card {
        background: linear-gradient(135deg, var(--jkt-red, #E20514) 0%, #b30410 100%);
        color: #fff; border-radius: 20px; padding: 1.75rem; margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(226,5,20,0.25); position: relative; overflow: hidden;
    }
    .oshi-card::after {
        content: ''; position: absolute; right: -40px; top: -40px; width: 180px; height: 180px;
        background: rgba(255,255,255,0.08); border-radius: 50%;
    }
    .oshi-inner { display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap; position: relative; z-index: 1; }
    .oshi-photo {
        width: 92px; height: 92px; border-radius: 16px; object-fit: cover; object-position: top;
        border: 3px solid rgba(255,255,255,0.65); background: rgba(255,255,255,0.15); flex-shrink: 0;
    }
    .oshi-meta { flex: 1 1 220px; }
    .oshi-eyebrow { font-size: .72rem; text-transform: uppercase; letter-spacing: .1em; opacity: .85; font-weight: 700; margin: 0 0 .15rem; }
    .oshi-name { font-size: 1.6rem; font-weight: 800; margin: 0 0 .1rem; line-height: 1.1; }
    .oshi-when { font-size: .9rem; opacity: .9; font-weight: 500; margin: 0; }
    .oshi-cd { display: flex; gap: .6rem; flex-wrap: wrap; }
    .cd-unit {
        background: rgba(255,255,255,0.14); border-radius: 12px; padding: .55rem .8rem; min-width: 64px; text-align: center;
        backdrop-filter: blur(4px);
    }
    .cd-num { font-size: 1.7rem; font-weight: 800; line-height: 1; font-variant-numeric: tabular-nums; }
    .cd-lbl { font-size: .62rem; text-transform: uppercase; letter-spacing: .08em; opacity: .85; margin-top: .2rem; }
    .oshi-empty { font-size: .95rem; opacity: .92; font-weight: 500; }
    .oshi-today-badge {
        display: inline-block; background: #fff; color: var(--jkt-red, #E20514); font-weight: 800;
        padding: .5rem 1rem; border-radius: 999px; font-size: 1rem; margin-top: .25rem;
    }
    .oshi-picker { margin-top: 1.1rem; position: relative; z-index: 1; display: flex; gap: .5rem; align-items: center; flex-wrap: wrap; }
    .oshi-picker label { font-size: .8rem; font-weight: 600; opacity: .9; }
    .oshi-select {
        border: none; border-radius: 10px; padding: .5rem .75rem; font-weight: 600; font-size: .85rem;
        background: #fff; color: var(--jkt-text, #020817); min-width: 200px;
    }
    .oshi-clear {
        background: rgba(255,255,255,0.18); color: #fff; border: 1px solid rgba(255,255,255,0.4);
        border-radius: 10px; padding: .5rem .8rem; font-weight: 600; font-size: .82rem; cursor: pointer;
    }
    .oshi-clear:hover { background: rgba(255,255,255,0.28); }

    /* Today banner */
    .today-banner {
        background: #FEF3C7; border: 1px solid #FACC15; border-radius: 16px; padding: 1.1rem 1.25rem;
        margin-bottom: 2rem; display: flex; gap: .9rem; align-items: center; flex-wrap: wrap;
    }
    .today-banner .tb-emoji { font-size: 1.9rem; }
    .today-banner .tb-text { font-weight: 700; color: #92400E; font-size: 1.02rem; }
    .today-banner .tb-names { color: #78350F; font-weight: 600; }

    /* Section */
    .bd-section-title {
        font-size: 1.15rem; font-weight: 800; color: var(--jkt-text, #020817); margin: 0 0 1rem;
        display: flex; align-items: center; gap: .5rem;
    }
    .bd-section-title .count { font-size: .78rem; font-weight: 700; color: var(--jkt-red, #E20514); background: var(--jkt-red-light, #FCE6E8); padding: .15rem .6rem; border-radius: 999px; }

    .bd-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1rem; }
    .bd-card {
        background: var(--jkt-white, #fff); border: 1px solid var(--jkt-border, #E2E8F0); border-radius: 16px;
        padding: 1rem; display: flex; gap: .85rem; text-decoration: none; color: inherit;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06); transition: transform .12s, box-shadow .12s, border-color .12s;
    }
    .bd-card:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(0,0,0,0.1); border-color: var(--jkt-red, #E20514); }
    .bd-avatar {
        width: 58px; height: 58px; border-radius: 12px; object-fit: cover; object-position: top; flex-shrink: 0;
        background: var(--jkt-red-light, #FCE6E8);
    }
    .bd-avatar-fallback {
        width: 58px; height: 58px; border-radius: 12px; flex-shrink: 0; display: flex; align-items: center; justify-content: center;
        background: var(--jkt-red-light, #FCE6E8); color: var(--jkt-red, #E20514); font-weight: 800; font-size: 1.2rem;
    }
    .bd-info { min-width: 0; flex: 1; }
    .bd-name { font-weight: 700; font-size: .98rem; color: var(--jkt-text, #020817); line-height: 1.2; margin: 0 0 .1rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .bd-gen { font-size: .72rem; color: var(--jkt-muted, #64748B); font-weight: 600; margin: 0 0 .45rem; }
    .bd-date { font-size: .78rem; color: var(--jkt-text, #334155); font-weight: 600; margin: 0 0 .35rem; }
    .bd-countdown { font-size: .82rem; font-weight: 700; color: var(--jkt-red, #E20514); font-variant-numeric: tabular-nums; }
    .bd-countdown.soon { color: #B45309; }
    .bd-age { font-size: .7rem; color: var(--jkt-muted, #64748B); font-weight: 600; margin-top: .15rem; }

    @media (max-width: 640px) {
        .bd-title { font-size: 1.5rem; }
        .oshi-name { font-size: 1.3rem; }
        .cd-num { font-size: 1.35rem; }
        .cd-unit { min-width: 54px; padding: .45rem .6rem; }
    }
</style>

<div class="bd-wrap"
     data-today='@json($todayBirthdays)'
     data-all='@json($all)'
     data-server-date="{{ $serverDate }}">

    <div class="bd-head">
        <h1 class="bd-title">Hitung Mundur Ulang Tahun</h1>
        <p class="bd-sub">Pilih oshi-mu dan pantau hitung mundur ulang tahun {{ $all->count() }} member aktif JKT48.</p>
    </div>

    {{-- Oshi hero --}}
    <div class="oshi-card" id="oshiCard">
        <div class="oshi-inner" id="oshiInner">
            <div class="oshi-empty">Memuat&hellip;</div>
        </div>
        <div class="oshi-picker">
            <label for="oshiSelect">Oshi kamu:</label>
            <select class="oshi-select" id="oshiSelect">
                <option value="">— Pilih member —</option>
                @foreach ($all as $m)
                    <option value="{{ $m['id'] }}">{{ $m['name'] }}@if($m['nickname']) ({{ $m['nickname'] }})@endif</option>
                @endforeach
            </select>
            <button type="button" class="oshi-clear" id="oshiClear" hidden>Hapus</button>
        </div>
    </div>

    {{-- Today's birthdays --}}
    @if ($todayBirthdays->count())
        <div class="today-banner">
            <span class="tb-emoji">🎂</span>
            <div>
                <div class="tb-text">Hari ini ulang tahun!</div>
                <div class="tb-names">
                    {{ $todayBirthdays->map(fn ($m) => $m['name'].' (ke-'.$m['turning_age'].')')->implode(', ') }}
                </div>
            </div>
        </div>
    @endif

    {{-- Upcoming --}}
    <h2 class="bd-section-title">Ulang Tahun Terdekat <span class="count">{{ $upcoming->count() }}</span></h2>
    @if ($upcoming->count())
        <div class="bd-grid">
            @foreach ($upcoming as $m)
                <a href="{{ $m['url'] }}" class="bd-card">
                    @if ($m['photo_url'])
                        <img src="{{ $m['photo_url'] }}" alt="{{ $m['name'] }}" class="bd-avatar" loading="lazy">
                    @else
                        <div class="bd-avatar-fallback">{{ \Illuminate\Support\Str::of($m['name'])->substr(0, 1)->upper() }}</div>
                    @endif
                    <div class="bd-info">
                        <p class="bd-name">{{ $m['nickname'] ?: $m['name'] }}</p>
                        <p class="bd-gen">{{ $m['generation_name'] }}</p>
                        <p class="bd-date">🎂 {{ $m['birth_day_label'] }}</p>
                        <div class="bd-countdown" data-next="{{ $m['next_birthday'] }}">{{ $m['days_until'] }} hari lagi</div>
                        <div class="bd-age">akan berusia {{ $m['turning_age'] }} tahun</div>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <p class="bd-sub">Tidak ada data ulang tahun mendatang.</p>
    @endif
</div>

<script>
(function () {
    const OSHI_KEY = 'rebornian.oshi';
    const wrap = document.querySelector('.bd-wrap');
    const all = JSON.parse(wrap.dataset.all || '[]');
    const byId = Object.fromEntries(all.map(m => [String(m.id), m]));

    const pad = n => String(n).padStart(2, '0');

    // Milliseconds until local midnight of a YYYY-MM-DD date.
    function msUntil(dateStr) {
        const [y, mo, d] = dateStr.split('-').map(Number);
        const target = new Date(y, mo - 1, d, 0, 0, 0, 0);
        return target.getTime() - Date.now();
    }

    function fmtParts(ms) {
        let s = Math.max(0, Math.floor(ms / 1000));
        const days = Math.floor(s / 86400); s -= days * 86400;
        const hours = Math.floor(s / 3600); s -= hours * 3600;
        const mins = Math.floor(s / 60); const secs = s - mins * 60;
        return { days, hours, mins, secs };
    }

    // ---- Oshi hero ----
    const inner = document.getElementById('oshiInner');
    const select = document.getElementById('oshiSelect');
    const clearBtn = document.getElementById('oshiClear');

    function renderOshi(id) {
        const m = byId[String(id)];
        if (!m) {
            inner.innerHTML = '<div class="oshi-empty">Belum pilih oshi. Pilih member di bawah untuk melihat hitung mundur ulang tahunnya secara khusus. 💖</div>';
            clearBtn.hidden = true;
            return;
        }
        clearBtn.hidden = false;
        const photo = m.photo_url
            ? `<img src="${m.photo_url}" alt="${m.name}" class="oshi-photo">`
            : `<div class="oshi-photo" style="display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:800;">${m.name.charAt(0).toUpperCase()}</div>`;

        const isToday = Number(m.days_until) === 0;
        const cdHtml = isToday
            ? `<div class="oshi-today-badge">🎉 Hari ini ulang tahunnya! Ke-${m.turning_age} 🎂</div>`
            : `<div class="oshi-cd" id="oshiCd"></div>`;

        inner.innerHTML = `
            ${photo}
            <div class="oshi-meta">
                <p class="oshi-eyebrow">Oshi kamu</p>
                <p class="oshi-name">${m.nickname ? m.nickname : m.name}</p>
                <p class="oshi-when">🎂 ${m.birth_day_label} &middot; akan berusia ${m.turning_age} tahun &middot; ${m.generation_name || ''}</p>
            </div>
            ${cdHtml}
        `;
    }

    function tickOshi() {
        const sel = select.value;
        const m = byId[String(sel)];
        const el = document.getElementById('oshiCd');
        if (!m || !el) return;
        const p = fmtParts(msUntil(m.next_birthday));
        el.innerHTML = `
            <div class="cd-unit"><div class="cd-num">${p.days}</div><div class="cd-lbl">Hari</div></div>
            <div class="cd-unit"><div class="cd-num">${pad(p.hours)}</div><div class="cd-lbl">Jam</div></div>
            <div class="cd-unit"><div class="cd-num">${pad(p.mins)}</div><div class="cd-lbl">Menit</div></div>
            <div class="cd-unit"><div class="cd-num">${pad(p.secs)}</div><div class="cd-lbl">Detik</div></div>
        `;
    }

    select.addEventListener('change', function () {
        const v = this.value;
        if (v) { try { localStorage.setItem(OSHI_KEY, v); } catch (e) {} }
        else { try { localStorage.removeItem(OSHI_KEY); } catch (e) {} }
        renderOshi(v);
        tickOshi();
    });

    clearBtn.addEventListener('click', function () {
        select.value = '';
        try { localStorage.removeItem(OSHI_KEY); } catch (e) {}
        renderOshi('');
    });

    // Restore saved oshi.
    let saved = '';
    try { saved = localStorage.getItem(OSHI_KEY) || ''; } catch (e) {}
    if (saved && byId[String(saved)]) { select.value = saved; }
    renderOshi(select.value);

    // ---- Card live countdowns ----
    const cardEls = Array.from(document.querySelectorAll('.bd-countdown[data-next]'));
    function tickCards() {
        cardEls.forEach(el => {
            const p = fmtParts(msUntil(el.dataset.next));
            if (p.days > 0) {
                el.textContent = `${p.days} hari ${pad(p.hours)}:${pad(p.mins)}:${pad(p.secs)}`;
                el.classList.toggle('soon', p.days <= 7);
            } else {
                el.textContent = `${pad(p.hours)}:${pad(p.mins)}:${pad(p.secs)} lagi`;
                el.classList.add('soon');
            }
        });
    }

    function tickAll() { tickOshi(); tickCards(); }
    tickAll();
    setInterval(tickAll, 1000);
})();
</script>
@endsection
