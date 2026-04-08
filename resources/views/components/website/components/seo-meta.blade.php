@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'type' => 'website'
])

@php
    $siteName = tenant_setting('site_name', 'TicketGoo');
    $defaultTitle = __('Buy Tickets for the Best matches and Events');
    $pageTitle = $title ? $title . ' - ' . $siteName : $siteName . ' - ' . $defaultTitle;
    $pageDesc = $description ?? __(':siteName is your trusted platform to secure sports, concerts, and exclusive event tickets instantly.', ['siteName' => $siteName]);
    $pageImage = $image ?? asset('website-assets/images/og-image.jpg');
    $currentUrl = url()->current();
@endphp

<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDesc }}">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $currentUrl }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDesc }}">
<meta property="og:image" content="{{ $pageImage }}">
<meta property="og:site_name" content="{{ $siteName }}">

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="{{ $currentUrl }}">
<meta property="twitter:title" content="{{ $pageTitle }}">
<meta property="twitter:description" content="{{ $pageDesc }}">
<meta property="twitter:image" content="{{ $pageImage }}">

<!-- Schema.org Data (for events if provided) -->
@if(isset($event) && $type === 'event')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Event",
  "name": "{{ $event->match_title ?? $pageTitle }}",
  "startDate": "{{ $event->date ? \Carbon\Carbon::parse($event->date)->toIso8601String() : '' }}",
  "location": {
    "@type": "Place",
    "name": "{{ $event->stadium->name ?? 'TBA' }}",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "{{ preg_replace('/<[^>]*>/', '', $event->stadium->address ?? '') }}"
    }
  },
  "image": [
    "{{ $pageImage }}"
  ],
  "description": "{{ $pageDesc }}",
  "offers": {
    "@type": "Offer",
    "url": "{{ $currentUrl }}",
    "price": "{{ $event->starting_price ?? 0 }}",
    "priceCurrency": "{{ $event->currency_code ?? 'EGP' }}",
    "availability": "{{ ($event->stock ?? 1) > 0 ? 'https://schema.org/InStock' : 'https://schema.org/SoldOut' }}",
    "validFrom": "{{ now()->toIso8601String() }}"
  }
}
</script>
@endif
