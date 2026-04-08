<?php

namespace App\Services;

use App\Models\Event;
use App\Models\News;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class SeoService
{
    public function resolve(Request $request, array $overrides = []): array
    {
        $routeName = (string) optional($request->route())->getName();

        $defaults = config('seo.defaults', []);
        $routeMeta = $this->routeMeta($request, $routeName);
        $meta = array_merge($defaults, $routeMeta);

        foreach ($overrides as $key => $value) {
            if (is_string($value) && trim($value) === '') {
                continue;
            }

            if ($value !== null) {
                $meta[$key] = $value;
            }
        }

        $siteName = (string) tenant_setting('site_name', config('app.name', 'TicketGoo'));
        $title = $this->withSiteName($this->stringValue($meta['title'] ?? ''), $siteName);
        $description = $this->descriptionValue($meta['description'] ?? ($defaults['description'] ?? ''));

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $this->keywordsValue($meta['keywords'] ?? []),
            'image' => $this->imageUrl($meta['image'] ?? null),
            'type' => $this->stringValue($meta['type'] ?? 'website'),
            'canonical' => $this->canonicalUrl($request, $routeName, $meta['canonical'] ?? null),
            'robots' => $this->robotsValue($request, $routeName, $meta['robots'] ?? null),
            'siteName' => $siteName,
            'locale' => str_replace('_', '-', app()->getLocale()),
            'schema' => is_array($meta['schema'] ?? null) ? $meta['schema'] : [],
            'publishedTime' => $this->stringValue($meta['published_time'] ?? null),
            'modifiedTime' => $this->stringValue($meta['modified_time'] ?? null),
        ];
    }

    private function routeMeta(Request $request, string $routeName): array
    {
        $meta = $this->metaFromConfig($routeName);

        return array_merge($meta, $this->dynamicRouteMeta($request, $routeName));
    }

    private function metaFromConfig(string $routeName): array
    {
        $all = config('seo.routes', []);

        if (isset($all[$routeName]) && is_array($all[$routeName])) {
            return $all[$routeName];
        }

        foreach ($all as $pattern => $meta) {
            if (!is_array($meta)) {
                continue;
            }

            if (str_contains((string) $pattern, '*') && Str::is((string) $pattern, $routeName)) {
                return $meta;
            }
        }

        return [];
    }

    private function dynamicRouteMeta(Request $request, string $routeName): array
    {
        if ($routeName === 'news.show') {
            return $this->newsMeta($request->route('news'));
        }

        if (in_array($routeName, ['ticket.selection', 'ticket.contact-info'], true)) {
            return $this->eventMeta($request->route('event'));
        }

        if ($routeName === 'pages.show') {
            return $this->pageMeta($request->route('page'));
        }

        return [];
    }

    private function newsMeta(mixed $news): array
    {
        if (!$news instanceof News) {
            return [];
        }

        $title = $this->stringValue($news->title, 'Match News Article');
        $description = Str::limit(strip_tags($this->stringValue($news->description)), 160);
        $image = $news->image ? url($news->image) : null;
        $siteName = (string) tenant_setting('site_name', config('app.name', 'TicketGoo'));

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => [
                $title,
                'football news',
                'match insights',
                'ticket updates',
            ],
            'image' => $image,
            'type' => 'article',
            'published_time' => optional($news->created_at)->toAtomString(),
            'modified_time' => optional($news->updated_at)->toAtomString(),
            'schema' => [[
                '@context' => 'https://schema.org',
                '@type' => 'NewsArticle',
                'headline' => $title,
                'description' => $description,
                'mainEntityOfPage' => url()->current(),
                'datePublished' => optional($news->created_at)->toAtomString(),
                'dateModified' => optional($news->updated_at)->toAtomString(),
                'image' => [$image ?: asset(config('seo.defaults.image'))],
                'author' => [
                    '@type' => 'Organization',
                    'name' => $siteName,
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => $siteName,
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => asset('logo.webp'),
                    ],
                ],
            ]],
        ];
    }

    private function eventMeta(mixed $event): array
    {
        if (!$event instanceof Event) {
            return [];
        }

        $eventName = $this->eventName($event);
        $kickoff = $event->full_date ?: $event->date;
        $stadiumName = $this->stringValue(optional($event->stadium)->name, 'Stadium TBA');
        $description = Str::limit("Book tickets for {$eventName}. Compare categories and secure your seat with fast checkout.", 160);
        $image = optional($event->stadium)->image ? url($event->stadium->image) : null;

        return [
            'title' => $eventName,
            'description' => $description,
            'keywords' => [
                $eventName,
                'match tickets',
                'event ticket booking',
                'secure checkout tickets',
            ],
            'image' => $image,
            'type' => 'event',
            'schema' => [[
                '@context' => 'https://schema.org',
                '@type' => 'SportsEvent',
                'name' => $eventName,
                'description' => $description,
                'startDate' => $kickoff ? Carbon::parse($kickoff)->toAtomString() : null,
                'eventStatus' => 'https://schema.org/EventScheduled',
                'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
                'location' => [
                    '@type' => 'Place',
                    'name' => $stadiumName,
                ],
                'offers' => [
                    '@type' => 'Offer',
                    'url' => url()->current(),
                    'availability' => 'https://schema.org/InStock',
                ],
                'image' => [$image ?: asset(config('seo.defaults.image'))],
            ]],
        ];
    }

    private function pageMeta(mixed $page): array
    {
        if (!$page instanceof Page) {
            return [];
        }

        $title = $this->stringValue($page->title, 'Static Page');
        $description = Str::limit(strip_tags($this->stringValue($page->content)), 160);

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => [
                $title,
                'ticketgoo page',
                'event ticket platform',
            ],
        ];
    }

    private function canonicalUrl(Request $request, string $routeName, ?string $explicit): string
    {
        $explicitCanonical = $this->stringValue($explicit);
        if ($explicitCanonical !== '') {
            return $explicitCanonical;
        }

        $base = url()->current();
        $whitelist = config("seo.canonical_query_whitelist.{$routeName}", []);

        if (!is_array($whitelist) || empty($whitelist)) {
            return $base;
        }

        $query = collect($request->query())
            ->only($whitelist)
            ->filter(function ($value) {
                if (is_array($value)) {
                    return !empty($value);
                }

                return !is_null($value) && $value !== '';
            })
            ->all();

        if (empty($query)) {
            return $base;
        }

        ksort($query);

        return $base.'?'.http_build_query($query);
    }

    private function robotsValue(Request $request, string $routeName, ?string $explicit): string
    {
        $explicitRobots = $this->stringValue($explicit);
        if ($explicitRobots !== '') {
            return $explicitRobots;
        }

        $patterns = config('seo.noindex_route_patterns', []);
        foreach ($patterns as $pattern) {
            if (Str::is((string) $pattern, $routeName)) {
                return 'noindex,nofollow,noarchive';
            }
        }

        if ($routeName === 'news.index' && trim((string) $request->query('q', '')) !== '') {
            return 'noindex,follow';
        }

        return (string) config('seo.defaults.robots', 'index,follow');
    }

    private function withSiteName(string $title, string $siteName): string
    {
        if ($title === '') {
            return $siteName;
        }

        if (Str::contains(Str::lower($title), Str::lower($siteName))) {
            return $title;
        }

        return $title.' | '.$siteName;
    }

    private function keywordsValue(mixed $keywords): array
    {
        if (is_string($keywords)) {
            $keywords = explode(',', $keywords);
        }

        if (!is_array($keywords)) {
            return [];
        }

        return collect($keywords)
            ->map(fn ($keyword) => trim((string) $keyword))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function imageUrl(mixed $imagePath): string
    {
        $path = $this->stringValue($imagePath);

        if ($path === '') {
            return asset(config('seo.defaults.image', 'website-assets/images/og-image.jpg'));
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }

    private function eventName(Event $event): string
    {
        $name = $this->stringValue($event->name);

        if ($name !== '') {
            return $name;
        }

        $team1 = $this->stringValue(optional($event->team1)->name, 'Team 1');
        $team2 = $this->stringValue(optional($event->team2)->name, 'Team 2');

        return trim("{$team1} vs {$team2}");
    }

    private function descriptionValue(mixed $description): string
    {
        return Str::limit(trim(strip_tags($this->stringValue($description))), 160);
    }

    private function stringValue(mixed $value, string $fallback = ''): string
    {
        if (is_string($value)) {
            return trim($value);
        }

        if (is_array($value)) {
            $locale = app()->getLocale();
            $candidate = $value[$locale] ?? $value['en'] ?? reset($value);

            return is_string($candidate) ? trim($candidate) : $fallback;
        }

        if (is_null($value)) {
            return $fallback;
        }

        return trim((string) $value);
    }
}
