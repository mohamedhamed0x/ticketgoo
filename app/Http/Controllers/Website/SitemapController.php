<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\News;
use App\Models\Page;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $tenantId = function_exists('tenant') && tenant() ? (string) tenant('id') : 'central';
        $cacheKey = "seo:sitemap:urls:{$tenantId}";

        $urls = Cache::remember($cacheKey, now()->addMinutes(30), function () {
            $entries = collect();

            $staticRoutes = [
                ['route' => 'home', 'changefreq' => 'daily', 'priority' => '1.0'],
                ['route' => 'football.matches', 'changefreq' => 'hourly', 'priority' => '0.95'],
                ['route' => 'matches.index', 'changefreq' => 'daily', 'priority' => '0.85'],
                ['route' => 'leagues.index', 'changefreq' => 'daily', 'priority' => '0.8'],
                ['route' => 'teams.index', 'changefreq' => 'daily', 'priority' => '0.8'],
                ['route' => 'news.index', 'changefreq' => 'daily', 'priority' => '0.75'],
                ['route' => 'website.contact', 'changefreq' => 'monthly', 'priority' => '0.5'],
            ];

            foreach ($staticRoutes as $item) {
                if (!Route::has($item['route'])) {
                    continue;
                }

                $entries->push([
                    'loc' => route($item['route']),
                    'lastmod' => now()->toAtomString(),
                    'changefreq' => $item['changefreq'],
                    'priority' => $item['priority'],
                ]);
            }

            if (Route::has('pages.show')) {
                Page::query()
                    ->select(['slug', 'updated_at'])
                    ->latest('updated_at')
                    ->limit(250)
                    ->get()
                    ->each(function (Page $page) use ($entries): void {
                        $entries->push([
                            'loc' => route('pages.show', $page),
                            'lastmod' => optional($page->updated_at)->toAtomString(),
                            'changefreq' => 'monthly',
                            'priority' => '0.55',
                        ]);
                    });
            }

            if (Route::has('news.show')) {
                News::query()
                    ->select(['id', 'updated_at'])
                    ->latest('updated_at')
                    ->limit(500)
                    ->get()
                    ->each(function (News $news) use ($entries): void {
                        $entries->push([
                            'loc' => route('news.show', $news),
                            'lastmod' => optional($news->updated_at)->toAtomString(),
                            'changefreq' => 'weekly',
                            'priority' => '0.7',
                        ]);
                    });
            }

            if (Route::has('ticket.selection')) {
                Event::query()
                    ->select(['id', 'date', 'full_date', 'updated_at'])
                    ->where(function ($query) {
                        $query->whereNotNull('full_date')->orWhereNotNull('date');
                    })
                    ->where(function ($query) {
                        $query->whereNull('full_date')
                            ->orWhere('full_date', '>=', Carbon::now()->subMonths(2));
                    })
                    ->orderByRaw('COALESCE(full_date, date) asc')
                    ->limit(1000)
                    ->get()
                    ->each(function (Event $event) use ($entries): void {
                        $entries->push([
                            'loc' => route('ticket.selection', $event),
                            'lastmod' => optional($event->updated_at)->toAtomString(),
                            'changefreq' => 'daily',
                            'priority' => '0.9',
                        ]);
                    });
            }

            return $entries
                ->filter(fn ($item) => !empty($item['loc']))
                ->unique('loc')
                ->values()
                ->all();
        });

        return response()
            ->view('sitemap.xml', ['urls' => $urls], 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
