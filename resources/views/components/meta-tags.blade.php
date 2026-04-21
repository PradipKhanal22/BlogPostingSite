@props(['title' => null, 'description' => null, 'image' => null, 'url' => null])

@php
    $siteName = config('app.name', 'BlogSite');
    $fullTitle = $title ? "$title | $siteName" : $siteName;
    $defaultDesc = 'A modern platform for developers and creators to share knowledge.';
    $finalDesc = $description ?? $defaultDesc;
    $finalImage = $image ?? asset('images/og-default.png');
    $finalUrl = $url ?? request()->url();
@endphp

<!-- Primary Meta Tags -->
<title>{{ $fullTitle }}</title>
<meta name="title" content="{{ $fullTitle }}">
<meta name="description" content="{{ $finalDesc }}">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="{{ $finalUrl }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $finalDesc }}">
<meta property="og:image" content="{{ $finalImage }}">

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="{{ $finalUrl }}">
<meta property="twitter:title" content="{{ $fullTitle }}">
<meta property="twitter:description" content="{{ $finalDesc }}">
<meta property="twitter:image" content="{{ $finalImage }}">
