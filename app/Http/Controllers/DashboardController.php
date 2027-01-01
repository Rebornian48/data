<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Application;
use App\Models\Captain;
use App\Models\CouplingSong;
use App\Models\Generation;
use App\Models\Member;
use App\Models\MemberTeam;
use App\Models\Setlist;
use App\Models\Single;
use App\Models\Song;
use App\Models\Team;
use App\Services\CalendarService;
use App\Services\DashboardStatsService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardStatsService $stats,
        private readonly CalendarService $calendar,
    ) {}

    public function index()
    {
        return view('dashboard.index', [
            'stats' => $this->stats->overallStats(),
            'membersByGeneration' => $this->stats->membersByGeneration(),
            'longestTenure' => $this->stats->longestTenure(),
            'topSenbatsu' => $this->stats->topSenbatsu(),
            'topCenter' => $this->stats->topCenter(),
            'activeCaptains' => Captain::with(['member.generation', 'team'])->active()->get(),
            'ageDistribution' => $this->stats->ageDistribution(),
            'birthPlaces' => $this->stats->topBirthPlaces(),
            'memberGrowth' => $this->stats->memberGrowth(),
        ]);
    }

    public function member(Member $member)
    {
        $member->load(['generation', 'singles', 'captains.team', 'teamHistory.team']);

        return view('dashboard.member', compact('member'));
    }

    public function members(Request $request)
    {
        $query = Member::with('generation')->search($request->input('q'));

        if ($request->filled('generation')) {
            $query->where('generation_id', $request->input('generation'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return view('dashboard.members', [
            'members' => $query->orderBy('name')->paginate(24)->withQueryString(),
            'generations' => Generation::orderBy('id')->get(),
        ]);
    }

    public function singles()
    {
        $singles = Single::withCount('members')->orderBy('sequence')->get();

        return view('dashboard.singles', compact('singles'));
    }

    public function single(Single $single)
    {
        $single->load([
            'members' => fn ($q) => $q->with('generation')->orderBy('name'),
            'songs' => fn ($q) => $q->orderBy('external_id'),
            'couplingSongs.members' => fn ($q) => $q->with('generation'),
        ]);

        $centers = $single->members->filter(fn ($m) => $m->pivot->role === 'center')->values();
        $senbatsu = $single->members->filter(fn ($m) => $m->pivot->role !== 'center')->values();

        return view('dashboard.single', compact('single', 'centers', 'senbatsu'));
    }

    public function albums()
    {
        $albums = Album::withCount('tracks')
            ->orderBy('type')
            ->orderBy('sequence')
            ->get();

        return view('dashboard.albums', compact('albums'));
    }

    public function album(Album $album)
    {
        $album->load(['tracks' => fn ($q) => $q->with('song')->orderBy('position')]);

        return view('dashboard.album', compact('album'));
    }

    public function setlists()
    {
        $setlists = Setlist::withCount('songs')
            ->orderBy('type')
            ->orderBy('name')
            ->get()
            ->groupBy('type');

        return view('dashboard.setlists', compact('setlists'));
    }

    public function setlist(Setlist $setlist)
    {
        $setlist->load(['songs' => fn ($q) => $q->with('single')->orderBy('setlist_songs.position')]);

        return view('dashboard.setlist', compact('setlist'));
    }

    public function apps()
    {
        $apps = Application::orderBy('category')
            ->orderBy('position')
            ->orderBy('name')
            ->get()
            ->groupBy('type');

        return view('dashboard.apps', [
            'apps' => $apps,
            'types' => Application::TYPES,
        ]);
    }

    public function restrukturisasi()
    {
        $members = Member::with('generation')
            ->whereBetween('graduation_date', ['2021-03-11', '2021-03-14'])
            ->orderBy('name')
            ->get();

        $generations = $members->groupBy('generation_id')->map(function ($group) {
            $gen = $group->first()->generation;
            $gen->members_count = $group->count();

            return $gen;
        })->sortBy(fn ($gen) => is_numeric($gen->code) ? (int) $gen->code : 999)->values();

        return view('dashboard.restrukturisasi', compact('generations', 'members'));
    }

    public function calendar(Request $request)
    {
        [$year, $month] = $this->calendar->parseInput($request);
        $first = Carbon::create($year, $month, 1)->startOfDay();

        return view('dashboard.calendar', [
            'year' => $year,
            'month' => $month,
            'monthName' => CalendarService::MONTH_NAMES[$month],
            'monthNames' => CalendarService::MONTH_NAMES,
            'weeks' => $this->calendar->buildWeekGrid($first),
            'events' => $this->calendar->collectEvents($year, $month),
            'prev' => $first->copy()->subMonth(),
            'next' => $first->copy()->addMonth(),
            'today' => now()->toDateString(),
        ]);
    }

    public function statistik()
    {
        $newEraDate = '2021-03-14';

        $gens = Generation::orderBy('id')->get()->keyBy('code');

        $activeByGen = Member::where('status', 'Aktif')
            ->where(function ($q) {
                $q->whereNull('graduation_date')->orWhere('graduation_date', '>', now());
            })
            ->selectRaw('generation_id, count(*) as c')
            ->groupBy('generation_id')->pluck('c', 'generation_id');

        $allByGen = Member::selectRaw('generation_id, count(*) as c')
            ->groupBy('generation_id')->pluck('c', 'generation_id');

        $survivorsByGen = Member::whereDate('join_date', '<=', $newEraDate)
            ->where(function ($q) use ($newEraDate) {
                $q->whereNull('graduation_date')->orWhereDate('graduation_date', '>', $newEraDate);
            })
            ->selectRaw('generation_id, count(*) as c')
            ->groupBy('generation_id')->pluck('c', 'generation_id');

        $survivorsStillActiveByGen = Member::where('status', 'Aktif')
            ->where(function ($q) {
                $q->whereNull('graduation_date')->orWhere('graduation_date', '>', now());
            })
            ->whereDate('join_date', '<=', $newEraDate)
            ->selectRaw('generation_id, count(*) as c')
            ->groupBy('generation_id')->pluck('c', 'generation_id');

        $numericCodes = ['1','2','3','4','5','6','7','8','9','10','11','12','13','14'];
        $displayCodes = array_merge($numericCodes, ['V1','V2']);
        $labels = ['V1' => 'Virtual Gen 1', 'V2' => 'Virtual Gen 2'];

        $bucketize = function (\Illuminate\Support\Collection $byGenId) use ($gens, $displayCodes) {
            $out = [];
            foreach ($displayCodes as $code) {
                $gen = $gens->get($code);
                $out[$code] = $gen ? (int) ($byGenId[$gen->id] ?? 0) : 0;
            }

            return $out;
        };

        $current = $bucketize($activeByGen);
        $historical = $bucketize($allByGen);
        $survivors = $bucketize($survivorsByGen);
        $survivorsActive = $bucketize($survivorsStillActiveByGen);

        $rows = [];
        foreach ($displayCodes as $code) {
            $label = $labels[$code] ?? 'Generasi '.$code;
            $rows[$code] = [
                'label' => $label,
                'active' => $current[$code],
                'total' => $historical[$code],
                'survivors' => $survivors[$code],
                'survivorsActive' => $survivorsActive[$code],
            ];
        }

        $totals = [
            'active' => array_sum($current),
            'all' => array_sum($historical),
            'survivors' => array_sum($survivors),
            'survivorsActive' => array_sum($survivorsActive),
        ];

        $formationDates = [
            '1' => '2 November 2011',
            '2' => '3 November 2012',
            '3' => '15 Maret 2014',
            '4' => '16 Mei 2015',
            '5' => '28 Mei 2016',
            '6' => '8 April 2018',
            '7' => '29 September 2018',
            '8' => '27 April 2019',
            '9' => '1 Desember 2019',
            '10' => '27 Agustus 2020, dibubarkan 4 Desember 2020, dibentuk kembali pada 18 Desember 2021',
            '11' => '31 Oktober 2022',
            '12' => '18 November 2023',
            '13' => '31 Oktober 2024',
            'V1' => '30 Juli 2023',
            'V2' => '1 Januari 2024',
        ];

        $bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        foreach ($displayCodes as $code) {
            if (!empty($formationDates[$code])) {
                continue;
            }
            $gen = $gens->get($code);
            $d = $gen?->join_date ?? $gen?->announcement_date ?? null;
            if ($d) {
                $formationDates[$code] = $d->day.' '.$bulan[(int)$d->month].' '.$d->year;
            }
        }

        $kaigaiCodes = ['Kaigai 1', 'Kaigai 2', 'Transfer'];
        $merged = ['label' => 'Kaigai dan Transfer', 'active' => 0, 'total' => 0, 'survivors' => 0, 'survivorsActive' => 0];
        $mergedFormation = [];
        foreach ($kaigaiCodes as $code) {
            $gen = $gens->get($code);
            if (! $gen) {
                continue;
            }
            $merged['active'] += (int) ($activeByGen[$gen->id] ?? 0);
            $merged['total'] += (int) ($allByGen[$gen->id] ?? 0);
            $merged['survivors'] += (int) ($survivorsByGen[$gen->id] ?? 0);
            $merged['survivorsActive'] += (int) ($survivorsStillActiveByGen[$gen->id] ?? 0);
            $d = $gen->join_date;
            if ($d) {
                $mergedFormation[] = $code.': '.$d->day.' '.$bulan[(int)$d->month].' '.$d->year;
            }
        }
        if ($merged['total'] > 0 || $mergedFormation) {
            $rows['KAIGAI_TRANSFER'] = $merged;
            $formationDates['KAIGAI_TRANSFER'] = implode(' · ', $mergedFormation);
            $totals['active'] += $merged['active'];
            $totals['all'] += $merged['total'];
            $totals['survivors'] += $merged['survivors'];
            $totals['survivorsActive'] += $merged['survivorsActive'];
        }

        $ageStats = $this->buildAgeStats($gens, $displayCodes, $labels);
        $kaigaiAgeStat = $this->buildMergedAgeStat($gens, $kaigaiCodes, 'Kaigai dan Transfer');
        if ($kaigaiAgeStat) {
            $ageStats['KAIGAI_TRANSFER'] = $kaigaiAgeStat;
        }

        $funFacts = $this->buildFunFacts();

        return view('dashboard.statistik', compact('rows', 'totals', 'formationDates', 'ageStats', 'funFacts'));
    }

    private function buildMergedAgeStat($gens, array $codes, string $label): ?array
    {
        $genIds = [];
        foreach ($codes as $code) {
            $gen = $gens->get($code);
            if ($gen) {
                $genIds[] = $gen->id;
            }
        }
        if (! $genIds) {
            return null;
        }

        $members = Member::whereIn('generation_id', $genIds)
            ->whereNotNull('birth_date')
            ->whereNotNull('join_date')
            ->get();
        if ($members->isEmpty()) {
            return null;
        }

        $bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        $fmt = fn ($d) => $d ? $d->day.' '.$bulan[(int)$d->month].' '.$d->year : '';
        $ageFmt = fn ($years) => number_format((float) $years, 2, ',', '');
        $ageNowOrGrad = fn ($m) => $ageFmt($m->birth_date->floatDiffInYears($m->graduation_date ?? now()));
        $ageNow = fn ($m) => $ageFmt($m->birth_date->floatDiffInYears(now()));

        $oldest = $members->sortByDesc(fn ($m) => $m->birth_date->timestamp * -1)->first();
        $youngest = $members->sortByDesc(fn ($m) => $m->birth_date->timestamp)->first();

        $now = now();
        $active = $members->filter(fn ($m) => $m->status === 'Aktif' && (! $m->graduation_date || $m->graduation_date->gt($now)));
        $oldestActive = $active->isEmpty() ? null : $active->sortBy(fn ($m) => $m->birth_date->timestamp)->first();
        $youngestActive = $active->isEmpty() ? null : $active->sortByDesc(fn ($m) => $m->birth_date->timestamp)->first();

        $graduated = $members->filter(fn ($m) => $m->graduation_date && $m->join_date);
        $fastest = $graduated->isEmpty() ? null : $graduated->sortBy(fn ($m) => $m->join_date->diffInDays($m->graduation_date))->first();
        $latest = $graduated->isEmpty() ? null : $graduated->sortByDesc(fn ($m) => $m->graduation_date->timestamp)->first();

        $mkAge = fn ($m) => $m ? "{$m->name} ({$ageNowOrGrad($m)} tahun)" : '—';
        $mkAgeActive = fn ($m) => $m ? "{$m->name} ({$ageNow($m)} tahun)" : '—';
        $daysFmt = fn ($m) => number_format((int) $m->join_date->diffInDays($m->graduation_date), 0, ',', '.');
        $mkDate = fn ($m) => $m ? "{$m->name} ({$fmt($m->graduation_date)}. lulus dalam {$daysFmt($m)} hari)" : '—';

        return [
            'label' => $label,
            'oldest' => $mkAge($oldest),
            'youngest' => $mkAge($youngest),
            'oldestActive' => $mkAgeActive($oldestActive),
            'youngestActive' => $mkAgeActive($youngestActive),
            'fastestGrad' => $mkDate($fastest),
            'latestGrad' => $mkDate($latest),
        ];
    }

    private function buildAgeStats($gens, array $displayCodes, array $labels): array
    {
        $members = Member::with('generation')
            ->whereNotNull('birth_date')
            ->whereNotNull('join_date')
            ->get();

        $bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        $fmt = fn ($d) => $d ? $d->day.' '.$bulan[(int)$d->month].' '.$d->year : '';

        $ageFmt = fn ($years) => number_format((float) $years, 2, ',', '');
        $ageNowOrGrad = fn ($m) => $ageFmt($m->birth_date->floatDiffInYears($m->graduation_date ?? now()));
        $ageNow = fn ($m) => $ageFmt($m->birth_date->floatDiffInYears(now()));

        $anyMemberByGen = Member::selectRaw('generation_id, count(*) as c')
            ->groupBy('generation_id')->pluck('c', 'generation_id');

        $out = [];
        foreach ($displayCodes as $code) {
            $gen = $gens->get($code);
            if (! $gen) {
                continue;
            }
            if (($anyMemberByGen[$gen->id] ?? 0) === 0) {
                continue;
            }
            $genMembers = $members->where('generation_id', $gen->id);

            $oldest = $genMembers->isEmpty() ? null : $genMembers->sortByDesc(fn ($m) => $m->birth_date->timestamp * -1)->first();
            $youngest = $genMembers->isEmpty() ? null : $genMembers->sortByDesc(fn ($m) => $m->birth_date->timestamp)->first();

            $nowRef = now();
            $active = $genMembers->filter(fn ($m) => $m->status === 'Aktif' && (! $m->graduation_date || $m->graduation_date->gt($nowRef)));
            $oldestActive = $active->isEmpty() ? null : $active->sortBy(fn ($m) => $m->birth_date->timestamp)->first();
            $youngestActive = $active->isEmpty() ? null : $active->sortByDesc(fn ($m) => $m->birth_date->timestamp)->first();

            $graduated = $genMembers->filter(fn ($m) => $m->graduation_date && $m->join_date);
            $fastest = $graduated->isEmpty() ? null : $graduated->sortBy(fn ($m) => $m->join_date->diffInDays($m->graduation_date))->first();
            $latest = $graduated->isEmpty() ? null : $graduated->sortByDesc(fn ($m) => $m->graduation_date->timestamp)->first();

            $mkAge = fn ($m) => $m ? "{$m->name} ({$ageNowOrGrad($m)} tahun)" : '—';
            $mkAgeActive = fn ($m) => $m ? "{$m->name} ({$ageNow($m)} tahun)" : '—';
            $daysFmt = fn ($m) => number_format((int) $m->join_date->diffInDays($m->graduation_date), 0, ',', '.');
            $mkDate = fn ($m) => $m ? "{$m->name} ({$fmt($m->graduation_date)}. lulus dalam {$daysFmt($m)} hari)" : '—';

            $out[$code] = [
                'label' => $labels[$code] ?? 'Generasi '.$code,
                'oldest' => $mkAge($oldest),
                'youngest' => $mkAge($youngest),
                'oldestActive' => $mkAgeActive($oldestActive),
                'youngestActive' => $mkAgeActive($youngestActive),
                'fastestGrad' => $mkDate($fastest),
                'latestGrad' => $mkDate($latest),
            ];
        }

        return $out;
    }

    private function buildFunFacts(): array
    {
        $excludedCodes = ['V1', 'V2', 'Kaigai 1', 'Kaigai 2', 'Transfer'];
        $excludedGenIds = \App\Models\Generation::whereIn('code', $excludedCodes)->pluck('id');
        $members = Member::with('generation')
            ->whereNotNull('join_date')
            ->whereNotIn('generation_id', $excludedGenIds)
            ->get();
        $now = now();
        $facts = [];

        $graduated = $members->filter(fn ($m) =>
            $m->status === 'Lulus' || ($m->graduation_date && $m->graduation_date->lte($now))
        )->whereNotNull('graduation_date');
        if ($graduated->isNotEmpty()) {
            $avgDays = $graduated->avg(fn ($m) => $m->join_date->diffInDays($m->graduation_date));
            $years = floor($avgDays / 365);
            $months = floor(($avgDays % 365) / 30);
            $facts[] = [
                'icon' => '⏳',
                'label' => 'Rata-rata Lama di JKT48',
                'value' => "{$years} tahun {$months} bulan",
                'detail' => 'Dari '.number_format($graduated->count()).' member yang sudah lulus',
            ];
        }

        $withAnnounce = $graduated->whereNotNull('graduation_announce_date');
        if ($withAnnounce->isNotEmpty()) {
            $avgAnnounceDays = $withAnnounce->avg(fn ($m) => $m->graduation_announce_date->diffInDays($m->graduation_date));
            $facts[] = [
                'icon' => '📢',
                'label' => 'Rata-rata Jarak Pengumuman ke Kelulusan',
                'value' => number_format($avgAnnounceDays, 0).' hari',
                'detail' => 'Rata-rata ≈ '.number_format($avgAnnounceDays / 30, 1).' bulan setelah pengumuman',
            ];
        }

        $active = $members->filter(fn ($m) =>
            $m->status === 'Aktif' && (! $m->graduation_date || $m->graduation_date->gt($now))
        );
        if ($active->isNotEmpty()) {
            $longest = $active->sortBy('join_date')->first();
            $longestDays = $longest->join_date->diffInDays($now);
            $longestYears = floor($longestDays / 365);
            $longestMonths = floor(($longestDays % 365) / 30);
            $facts[] = [
                'icon' => '👑',
                'label' => 'Member Aktif Terlama',
                'value' => $longest->name,
                'detail' => "Sejak {$longest->join_date->format('d M Y')} ({$longestYears} tahun {$longestMonths} bulan)",
            ];
        }

        if ($graduated->isNotEmpty()) {
            $fastest = $graduated->sortBy(fn ($m) => $m->join_date->diffInDays($m->graduation_date))->first();
            $fastDays = $fastest->join_date->diffInDays($fastest->graduation_date);
            $facts[] = [
                'icon' => '⚡',
                'label' => 'Tercepat Lulus',
                'value' => $fastest->name,
                'detail' => "Hanya {$fastDays} hari (".number_format($fastDays / 30, 1)." bulan) di JKT48",
            ];

            $slowest = $graduated->sortByDesc(fn ($m) => $m->join_date->diffInDays($m->graduation_date))->first();
            $slowDays = $slowest->join_date->diffInDays($slowest->graduation_date);
            $slowYears = floor($slowDays / 365);
            $slowMonths = floor(($slowDays % 365) / 30);
            $facts[] = [
                'icon' => '🏅',
                'label' => 'Terlama Sebelum Lulus',
                'value' => $slowest->name,
                'detail' => "{$slowYears} tahun {$slowMonths} bulan di JKT48",
            ];
        }

        $withBirth = $members->whereNotNull('birth_date');
        if ($withBirth->isNotEmpty()) {
            $avgJoinAge = $withBirth->avg(fn ($m) => $m->birth_date->diffInYears($m->join_date));
            $facts[] = [
                'icon' => '🎯',
                'label' => 'Rata-rata Usia Bergabung',
                'value' => number_format($avgJoinAge, 1).' tahun',
                'detail' => 'Dari '.number_format($withBirth->count()).' member dengan data lahir',
            ];

            $youngest = $withBirth->sortBy(fn ($m) => $m->birth_date->diffInYears($m->join_date))->first();
            $youngestAge = $youngest->birth_date->diffInYears($youngest->join_date);
            $facts[] = [
                'icon' => '🌱',
                'label' => 'Termuda Saat Bergabung',
                'value' => $youngest->name,
                'detail' => number_format($youngestAge, 1)." tahun (Gen {$youngest->generation->code})",
            ];

            $oldest = $withBirth->sortByDesc(fn ($m) => $m->birth_date->diffInYears($m->join_date))->first();
            $oldestAge = $oldest->birth_date->diffInYears($oldest->join_date);
            $facts[] = [
                'icon' => '🌳',
                'label' => 'Tertua Saat Bergabung',
                'value' => $oldest->name,
                'detail' => number_format($oldestAge, 1)." tahun (Gen {$oldest->generation->code})",
            ];
        }

        if ($active->isNotEmpty()) {
            $avgActiveDays = $active->avg(fn ($m) => $m->join_date->diffInDays($now));
            $avgActiveYears = floor($avgActiveDays / 365);
            $avgActiveMonths = floor(($avgActiveDays % 365) / 30);
            $facts[] = [
                'icon' => '📊',
                'label' => 'Rata-rata Masa Aktif (Member Saat Ini)',
                'value' => "{$avgActiveYears} tahun {$avgActiveMonths} bulan",
                'detail' => 'Dari '.number_format($active->count()).' member aktif',
            ];
        }

        return $facts;
    }

    public function captains()
    {
        $captains = Captain::with(['member.generation', 'team'])
            ->orderBy('start_date')
            ->get();

        $positions = $captains->groupBy('position')
            ->map(fn ($g) => $g->sortBy('start_date')->values())
            ->sortKeys();

        $timelineData = $captains->map(fn ($c) => [
            'position' => $c->position,
            'member' => $c->member->name,
            'start' => $c->start_date->format('Y-m-d'),
            'end' => $c->end_date ? $c->end_date->format('Y-m-d') : now()->format('Y-m-d'),
            'active' => $c->end_date === null,
        ])->sortBy('start')->values();

        return view('dashboard.captains', compact('captains', 'positions', 'timelineData'));
    }

    public function teamTimeline()
    {
        $teams = Team::orderBy('formed_at')->get();

        $memberships = MemberTeam::with(['member.generation', 'team'])
            ->orderBy('joined_date')
            ->get();

        $nowTl = now();
        $isEffectivelyActive = fn ($mt) => $mt->left_date === null
            && $mt->member->status === 'Aktif'
            && (! $mt->member->graduation_date || $mt->member->graduation_date->gt($nowTl));

        $timelineData = $memberships->map(fn ($mt) => [
            'team' => $mt->team->name,
            'teamCode' => $mt->team->code,
            'teamColor' => $mt->team->color,
            'member' => $mt->member->name,
            'memberId' => $mt->member->id,
            'generation' => $mt->member->generation?->code,
            'start' => $mt->joined_date->format('Y-m-d'),
            'end' => $mt->left_date ? $mt->left_date->format('Y-m-d') : ($mt->member->graduation_date && $mt->member->graduation_date->lte($nowTl) ? $mt->member->graduation_date->format('Y-m-d') : $nowTl->format('Y-m-d')),
            'active' => $isEffectivelyActive($mt),
        ])->sortBy('start')->values();

        $teamStats = $teams->map(fn ($t) => [
            'name' => $t->name,
            'code' => $t->code,
            'color' => $t->color,
            'formed_at' => $t->formed_at?->format('Y-m-d'),
            'disbanded_at' => $t->disbanded_at?->format('Y-m-d'),
            'currentCount' => $memberships->where('team_id', $t->id)->filter($isEffectivelyActive)->count(),
            'totalCount' => $memberships->where('team_id', $t->id)->count(),
        ]);

        return view('dashboard.team-timeline', compact('teams', 'timelineData', 'teamStats'));
    }

    public function onThisDay()
    {
        $today = now();
        $m = $today->month;
        $d = $today->day;

        $birthdays = Member::with('generation')
            ->whereMonth('birth_date', $m)->whereDay('birth_date', $d)
            ->orderBy('name')->get();

        $debuts = Member::with('generation')
            ->whereMonth('join_date', $m)->whereDay('join_date', $d)
            ->orderBy('name')->get();

        $graduations = Member::with('generation')
            ->whereMonth('graduation_date', $m)->whereDay('graduation_date', $d)
            ->orderBy('name')->get();

        $singleReleases = Single::whereMonth('release_date', $m)->whereDay('release_date', $d)
            ->orderBy('release_date')->get();

        $albumReleases = Album::whereMonth('release_date', $m)->whereDay('release_date', $d)
            ->orderBy('release_date')->get();

        return view('dashboard.on-this-day', compact(
            'today', 'birthdays', 'debuts', 'graduations', 'singleReleases', 'albumReleases'
        ));
    }

    public function birthdayCountdown(Request $request)
    {
        $now = now()->startOfDay();

        $members = Member::with('generation')
            ->active()
            ->whereNotNull('birth_date')
            ->orderBy('name')
            ->get();

        $list = $members->map(function (Member $m) use ($now) {
            $bd = $m->birth_date;

            // Next occurrence of month/day on/after today (handle Feb 29 -> Feb 28 in non-leap years).
            $month = (int) $bd->month;
            $day = (int) $bd->day;
            $next = Carbon::create($now->year, $month, min($day, Carbon::create($now->year, $month, 1)->daysInMonth))->startOfDay();
            if ($next->lt($now)) {
                $ny = $now->year + 1;
                $next = Carbon::create($ny, $month, min($day, Carbon::create($ny, $month, 1)->daysInMonth))->startOfDay();
            }

            $daysUntil = (int) $now->diffInDays($next, false);
            $turningAge = $next->year - $bd->year;

            return [
                'id'              => $m->id,
                'name'            => $m->name,
                'nickname'        => $m->nickname,
                'photo_url'       => $m->photo_url,
                'generation_name' => $m->generation?->name,
                'generation_code' => $m->generation?->code,
                'birth_date'      => $bd->toDateString(),
                'birth_day_label' => $bd->translatedFormat('d F'),
                'next_birthday'   => $next->toDateString(),
                'days_until'      => $daysUntil,
                'turning_age'     => $turningAge,
                'url'             => route('members.show', $m->id),
            ];
        })
            ->sortBy([['days_until', 'asc'], ['name', 'asc']])
            ->values();

        $todayBirthdays = $list->where('days_until', 0)->values();
        $upcoming = $list->where('days_until', '>', 0)->values();

        return view('dashboard.birthday-countdown', [
            'todayBirthdays' => $todayBirthdays,
            'upcoming'       => $upcoming,
            'all'            => $list,
            'serverDate'     => $now->toDateString(),
        ]);
    }

    public function gacha()
    {
        $members = Member::active()
            ->with('generation')
            ->withCount(['singles as senbatsu_count', 'centerSingles as center_count'])
            ->orderBy('name')
            ->get();

        $pool = $members->map(function (Member $m) {
            $sen = (int) $m->senbatsu_count;
            $cen = (int) $m->center_count;

            if ($cen >= 1 || $sen >= 10) {
                $rarity = 'SSR';
            } elseif ($sen >= 3) {
                $rarity = 'SR';
            } else {
                $rarity = 'R';
            }

            return [
                'id'              => $m->id,
                'name'            => $m->name,
                'nickname'        => $m->nickname,
                'photo_url'       => $m->photo_url,
                'generation_name' => $m->generation?->name,
                'generation_code' => $m->generation?->code,
                'senbatsu'        => $sen,
                'center'          => $cen,
                'rarity'          => $rarity,
                'url'             => route('members.show', $m->id),
            ];
        })->values();

        $counts = [
            'SSR' => $pool->where('rarity', 'SSR')->count(),
            'SR'  => $pool->where('rarity', 'SR')->count(),
            'R'   => $pool->where('rarity', 'R')->count(),
        ];

        return view('dashboard.gacha', [
            'pool'   => $pool,
            'counts' => $counts,
        ]);
    }

    public function tradelist()
    {
        $members = Member::with('generation')
            ->orderBy('name')
            ->get();

        $list = $members->map(fn (Member $m) => [
            'id'              => $m->id,
            'name'            => $m->name,
            'nickname'        => $m->nickname,
            'photo_url'       => $m->photo_url,
            'generation_name' => $m->generation?->name,
            'generation_code' => $m->generation?->code,
            'status'          => $m->status,
            'url'             => route('members.show', $m->id),
        ])->values();

        $generations = $members->map(fn (Member $m) => $m->generation?->name)
            ->filter()->unique()->values();

        return view('dashboard.tradelist', [
            'members'     => $list,
            'generations' => $generations,
        ]);
    }

    public function generationSurvival()
    {
        $generations = Generation::withCount([
            'members',
            'activeMembers',
            'graduatedMembers',
        ])->orderBy('id')->get();

        $members = Member::with('generation')
            ->whereNotNull('join_date')
            ->orderBy('join_date')
            ->get();

        $survivalData = $generations->map(function ($gen) use ($members) {
            $genMembers = $members->where('generation_id', $gen->id);
            $total = $genMembers->count();
            $nowSurv = now();
            $active = $genMembers->filter(fn ($m) => $m->status === 'Aktif' && (! $m->graduation_date || $m->graduation_date->gt($nowSurv)))->count();
            $graduated = $genMembers->whereNotNull('graduation_date')->count();
            $cancelled = $genMembers->whereNotNull('cancelled_date')->count();

            $timeline = [];
            $genMembers->each(function ($m) use (&$timeline) {
                if ($m->join_date) {
                    $timeline[] = ['date' => $m->join_date->format('Y-m-d'), 'type' => 'join'];
                }
                if ($m->graduation_date) {
                    $timeline[] = ['date' => $m->graduation_date->format('Y-m-d'), 'type' => 'leave'];
                }
                if ($m->cancelled_date) {
                    $timeline[] = ['date' => $m->cancelled_date->format('Y-m-d'), 'type' => 'leave'];
                }
            });
            usort($timeline, fn ($a, $b) => strcmp($a['date'], $b['date']));

            return [
                'code' => $gen->code,
                'name' => $gen->name ?? 'Generasi '.$gen->code,
                'total' => $total,
                'active' => $active,
                'graduated' => $graduated,
                'cancelled' => $cancelled,
                'survivalRate' => $total > 0 ? round(($active / $total) * 100, 1) : 0,
                'timeline' => $timeline,
            ];
        })->filter(fn ($g) => $g['total'] > 0)->values();

        return view('dashboard.generation-survival', compact('survivalData'));
    }

    public function songOrigin()
    {
        $songs = Song::with('single')->get();

        $byOrigin = $songs->groupBy('origin_group')->map(fn ($g, $key) => [
            'name' => $key ?: 'Tidak diketahui',
            'count' => $g->count(),
            'released' => $g->where('released', true)->count(),
            'singles' => $g->groupBy(fn ($s) => $s->single?->title ?? 'Tanpa Single')->map(fn ($sg) => $sg->count())->sortDesc()->all(),
        ])->sortByDesc('count')->values();

        $totalSongs = $songs->count();

        return view('dashboard.song-origin', compact('byOrigin', 'totalSongs'));
    }

    public function discographyTimeline()
    {
        $singles = Single::orderBy('release_date')->get()->map(fn ($s) => [
            'type' => 'single',
            'title' => $s->title,
            'subtitle' => $s->title_jp,
            'date' => $s->release_date?->format('Y-m-d'),
            'year' => $s->release_date?->year ?? $s->release_year,
            'sequence' => $s->sequence,
            'cover' => $s->cover_art_url,
            'url' => route('singles.show', $s),
        ]);

        $albums = Album::orderBy('release_date')->get()->map(fn ($a) => [
            'type' => $a->type,
            'title' => $a->title,
            'subtitle' => $a->title_jp,
            'date' => $a->release_date?->format('Y-m-d'),
            'year' => $a->release_date?->year,
            'sequence' => $a->sequence,
            'cover' => $a->cover_url,
            'url' => route('albums.show', $a),
        ]);

        $releases = $singles->concat($albums)
            ->filter(fn ($r) => $r['date'] !== null)
            ->sortBy('date')->values();

        return view('dashboard.discography-timeline', compact('releases'));
    }

    public function networkGraph()
    {
        $singleMembers = DB::table('member_singles')
            ->select('single_id', 'member_id')
            ->get()
            ->groupBy('single_id');

        $couplingMembers = DB::table('coupling_song_members')
            ->join('coupling_songs', 'coupling_songs.id', '=', 'coupling_song_members.coupling_song_id')
            ->select('coupling_songs.single_id', 'coupling_song_members.member_id')
            ->get()
            ->groupBy('single_id');

        $pairCounts = [];
        $memberAppearances = [];

        $processPairs = function ($grouped) use (&$pairCounts, &$memberAppearances) {
            foreach ($grouped as $members) {
                $ids = $members->pluck('member_id')->unique()->values()->all();
                foreach ($ids as $id) {
                    $memberAppearances[$id] = ($memberAppearances[$id] ?? 0) + 1;
                }
                $count = count($ids);
                for ($i = 0; $i < $count; $i++) {
                    for ($j = $i + 1; $j < $count; $j++) {
                        $a = min($ids[$i], $ids[$j]);
                        $b = max($ids[$i], $ids[$j]);
                        $key = $a.'-'.$b;
                        $pairCounts[$key] = ($pairCounts[$key] ?? 0) + 1;
                    }
                }
            }
        };

        $processPairs($singleMembers);
        $processPairs($couplingMembers);

        arsort($pairCounts);
        $topPairs = array_slice($pairCounts, 0, 200, true);

        $neededIds = [];
        foreach ($topPairs as $key => $count) {
            [$a, $b] = explode('-', $key);
            $neededIds[(int) $a] = true;
            $neededIds[(int) $b] = true;
        }

        $members = Member::with('generation')->whereIn('id', array_keys($neededIds))->get()->keyBy('id');

        $nodes = $members->map(fn ($m) => [
            'id' => $m->id,
            'name' => $m->name,
            'generation' => $m->generation?->code,
            'status' => $m->status,
            'photo' => $m->photo_url,
            'appearances' => $memberAppearances[$m->id] ?? 0,
            'url' => route('members.show', $m),
        ])->values();

        $links = [];
        foreach ($topPairs as $key => $count) {
            [$a, $b] = explode('-', $key);
            $links[] = ['source' => (int) $a, 'target' => (int) $b, 'value' => $count];
        }

        return view('dashboard.network-graph', compact('nodes', 'links'));
    }
}
