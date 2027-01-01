<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Member;
use App\Models\Setlist;
use App\Models\Single;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = collect();

        $urls->push(['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily']);
        $urls->push(['loc' => url('/members'), 'priority' => '0.9', 'changefreq' => 'weekly']);
        $urls->push(['loc' => url('/singles'), 'priority' => '0.8', 'changefreq' => 'monthly']);
        $urls->push(['loc' => url('/albums'), 'priority' => '0.8', 'changefreq' => 'monthly']);
        $urls->push(['loc' => url('/setlists'), 'priority' => '0.8', 'changefreq' => 'monthly']);
        $urls->push(['loc' => url('/captains'), 'priority' => '0.7', 'changefreq' => 'monthly']);
        $urls->push(['loc' => url('/statistik'), 'priority' => '0.7', 'changefreq' => 'weekly']);
        $urls->push(['loc' => url('/restrukturisasi'), 'priority' => '0.6', 'changefreq' => 'monthly']);
        $urls->push(['loc' => url('/kalender'), 'priority' => '0.6', 'changefreq' => 'daily']);
        $urls->push(['loc' => url('/on-this-day'), 'priority' => '0.6', 'changefreq' => 'daily']);
        $urls->push(['loc' => url('/team-timeline'), 'priority' => '0.6', 'changefreq' => 'monthly']);
        $urls->push(['loc' => url('/generation-survival'), 'priority' => '0.6', 'changefreq' => 'monthly']);
        $urls->push(['loc' => url('/song-origin'), 'priority' => '0.6', 'changefreq' => 'monthly']);
        $urls->push(['loc' => url('/discography-timeline'), 'priority' => '0.6', 'changefreq' => 'monthly']);
        $urls->push(['loc' => url('/network-graph'), 'priority' => '0.6', 'changefreq' => 'monthly']);
        $urls->push(['loc' => url('/peta'), 'priority' => '0.6', 'changefreq' => 'monthly']);
        $urls->push(['loc' => url('/sorter'), 'priority' => '0.5', 'changefreq' => 'monthly']);
        $urls->push(['loc' => url('/aplikasi'), 'priority' => '0.6', 'changefreq' => 'monthly']);
        $urls->push(['loc' => url('/about'), 'priority' => '0.5', 'changefreq' => 'yearly']);
        $urls->push(['loc' => url('/changelog'), 'priority' => '0.4', 'changefreq' => 'monthly']);
        $urls->push(['loc' => url('/privacy'), 'priority' => '0.3', 'changefreq' => 'yearly']);
        $urls->push(['loc' => url('/license'), 'priority' => '0.3', 'changefreq' => 'yearly']);

        Member::select('id')->orderBy('id')->chunk(200, function ($members) use ($urls) {
            foreach ($members as $member) {
                $urls->push(['loc' => url("/members/{$member->id}"), 'priority' => '0.7', 'changefreq' => 'weekly']);
            }
        });

        Single::select('id')->orderBy('id')->chunk(200, function ($singles) use ($urls) {
            foreach ($singles as $single) {
                $urls->push(['loc' => url("/singles/{$single->id}"), 'priority' => '0.6', 'changefreq' => 'monthly']);
            }
        });

        Album::select('id')->orderBy('id')->chunk(200, function ($albums) use ($urls) {
            foreach ($albums as $album) {
                $urls->push(['loc' => url("/albums/{$album->id}"), 'priority' => '0.6', 'changefreq' => 'monthly']);
            }
        });

        Setlist::select('id')->orderBy('id')->chunk(200, function ($setlists) use ($urls) {
            foreach ($setlists as $setlist) {
                $urls->push(['loc' => url("/setlists/{$setlist->id}"), 'priority' => '0.5', 'changefreq' => 'monthly']);
            }
        });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $entry) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($entry['loc']) . "</loc>\n";
            $xml .= "    <changefreq>{$entry['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$entry['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function about()
    {
        return view('dashboard.about');
    }

    public function changelog()
    {
        return view('dashboard.changelog');
    }

    public function privacy()
    {
        return view('dashboard.privacy');
    }

    public function license()
    {
        return view('dashboard.license');
    }

}
