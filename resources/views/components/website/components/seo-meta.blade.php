@props([
    'title' => null,
    'description' => null,
  'keywords' => [],
    'image' => null,
  'type' => 'website',
  'canonical' => null,
  'robots' => null,
  'siteName' => null,
  'locale' => null,
  'schema' => [],
  'publishedTime' => null,
  'modifiedTime' => null,
])

@php
  $resolvedSiteName = $siteName ?: tenant_setting('site_name', config('app.name', 'TicketGoo'));
  $resolvedTitle = $title ?: $resolvedSiteName;
  $resolvedDescription = $description ?: config('seo.defaults.description', 'Book sports and live event tickets online.');
  $resolvedImage = $image ?: asset(config('seo.defaults.image', 'website-assets/images/og-image.jpg'));
  $resolvedCanonical = $canonical ?: url()->current();
  $resolvedRobots = $robots ?: config('seo.defaults.robots', 'index,follow');
  $resolvedLocale = $locale ?: str_replace('_', '-', app()->getLocale());

  $keywordList = is_array($keywords)
    ? collect($keywords)
    : collect(explode(',', (string) $keywords));

  $keywordsContent = $keywordList
    ->map(fn ($keyword) => trim((string) $keyword))
    ->filter()
    ->unique()
    ->implode(', ');

  $structuredData = [
    [
      '@context' => 'https://schema.org',
      '@type' => 'WebSite',
      'name' => $resolvedSiteName,
      'url' => url('/'),
      'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => url('/search') . '?q={search_term_string}',
        'query-input' => 'required name=search_term_string',
      ],
    ],
    [
      '@context' => 'https://schema.org',
      '@type' => 'Organization',
      'name' => $resolvedSiteName,
      'url' => url('/'),
      'logo' => asset('logo.webp'),
    ],
  ];

  if (is_array($schema)) {
    foreach ($schema as $schemaNode) {
      if (is_array($schemaNode) && !empty($schemaNode)) {
        $structuredData[] = $schemaNode;
      }
    }
  }
@endphp

<title>{{ $resolvedTitle }}</title>
<meta name="description" content="{{ $resolvedDescription }}">
@if($keywordsContent !== '')
<meta name="keywords" content="{{ $keywordsContent }}">
@endif
<meta name="robots" content="{{ $resolvedRobots }}">
<link rel="canonical" href="{{ $resolvedCanonical }}">

<!-- Open Graph -->
<meta property="og:locale" content="{{ $resolvedLocale }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $resolvedCanonical }}">
<meta property="og:title" content="{{ $resolvedTitle }}">
<meta property="og:description" content="{{ $resolvedDescription }}">
<meta property="og:image" content="{{ $resolvedImage }}">
<meta property="og:site_name" content="{{ $resolvedSiteName }}">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:url" content="{{ $resolvedCanonical }}">
<meta name="twitter:title" content="{{ $resolvedTitle }}">
<meta name="twitter:description" content="{{ $resolvedDescription }}">
<meta name="twitter:image" content="{{ $resolvedImage }}">

@if($publishedTime)
<meta property="article:published_time" content="{{ $publishedTime }}">
@endif
@if($modifiedTime)
<meta property="article:modified_time" content="{{ $modifiedTime }}">
@endif

@foreach($structuredData as $schemaNode)
<script type="application/ld+json">
{!! json_encode($schemaNode, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endforeach
