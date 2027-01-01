@extends('layouts.app')

@section('title', 'About - JKT48 Database')

@push('head')
<meta name="description" content="About JKT48 Database — a data-driven fan project cataloging all JKT48 members, discography, and history since 2011.">
<link rel="canonical" href="{{ url('/about') }}">
@endpush

@section('content')
<style>
    .about-list { list-style: disc; padding-left: 1.25rem; }
    .about-list li { margin-bottom: .5rem; }
    .about-list li::marker { color: var(--jkt-red); }
</style>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <header class="mb-10">
        <span aria-hidden="true" style="display:block;width:44px;height:4px;background:var(--jkt-red);border-radius:2px;margin-bottom:1.25rem;"></span>
        <h1 class="font-black tracking-tight" style="font-size:clamp(2rem,4.5vw,3rem);line-height:1.1;color:var(--jkt-text);margin:0;">About JKT48 Database</h1>
        <p class="mt-3 text-base md:text-lg" style="color:var(--jkt-muted);max-width:40rem;">
            A data-driven fan project cataloging every JKT48 member, the full discography, and the group's history since 2011.
        </p>
    </header>

    <div class="bg-white dark:bg-slate-800 rounded-xl p-6 border border-slate-200 dark:border-slate-700 mb-6">
        <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-3">What is this?</h2>
        <p class="text-slate-600 dark:text-slate-400 leading-relaxed mb-4">
            JKT48 Database is a comprehensive, data-driven fan project that catalogs every JKT48 member since the group's founding in 2011.
            It tracks member profiles, career data, single discography, album releases, setlists, team history, captain appointments, and more.
        </p>
        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
            This site is not affiliated with JKT48 or its management. All data is collected from public sources for educational and fan reference purposes.
        </p>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl p-6 border border-slate-200 dark:border-slate-700 mb-6">
        <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-3">Features</h2>
        <ul class="about-list text-slate-600 dark:text-slate-400">
            <li>Complete member database across all 12+ generations</li>
            <li>Full discography: singles, albums, setlists, coupling songs</li>
            <li>Team timeline and restructuring history</li>
            <li>Captain appointment records</li>
            <li>Interactive visualizations: generation survival, network graph, song origin map</li>
            <li>Event calendar and "On This Day" feature</li>
            <li>Member/song preference sorter</li>
            <li>MV filming locations map</li>
            <li>Open REST API for developers</li>
        </ul>
    </div>

    <div id="contact" class="bg-white dark:bg-slate-800 rounded-xl p-6 border border-slate-200 dark:border-slate-700 mb-6">
        <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-3">Contact</h2>
        <p class="text-slate-600 dark:text-slate-400 mb-3">
            For questions, corrections, or feature requests:
        </p>
        <ul class="about-list text-slate-600 dark:text-slate-400">
            <li>
                Email: <a href="mailto:jkt48newfans@gmail.com" class="hover:underline" style="color:var(--jkt-red);font-weight:600;">jkt48newfans@gmail.com</a>
            </li>
            <li>
                GitHub: <a href="https://github.com/Rebornian48" class="hover:underline" style="color:var(--jkt-red);font-weight:600;" rel="noopener noreferrer" target="_blank">Rebornian48</a>
            </li>
        </ul>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl p-6 border border-slate-200 dark:border-slate-700 mb-6">
        <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-3">API Access</h2>
        <p class="text-slate-600 dark:text-slate-400 mb-3">
            Free JSON REST API available at <code class="text-sm bg-slate-100 dark:bg-slate-700 px-1.5 py-0.5 rounded">/api/v1</code>.
            No authentication required. See the <a href="{{ url('/api/docs') }}" class="hover:underline" style="color:var(--jkt-red);font-weight:600;">API documentation</a> for details.
        </p>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl p-6 border border-slate-200 dark:border-slate-700">
        <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-3">Terms of Use</h2>
        <p class="text-slate-600 dark:text-slate-400 leading-relaxed mb-3">
            All data on this site is provided as-is for informational and educational purposes.
            Images are sourced from publicly available material and belong to their respective owners.
        </p>
        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
            You may query the API and reference the data freely. Please credit "JKT48 Database" when using data from this site in published work.
            Automated training on site content is not permitted (see robots.txt).
        </p>
    </div>
</div>
@endsection
