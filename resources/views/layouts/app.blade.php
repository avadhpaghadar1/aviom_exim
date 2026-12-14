<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f8ff">
    <meta name="description" content="@yield('meta_description', 'Explore Indian agricultural products, spices, grocery, and jewellery for export with Aviom Exim. Share your product specifications and destination for a direct enquiry.')">
    <meta property="og:title" content="@yield('title', 'Aviom Exim | Indian products for global buyers')">
    <meta property="og:description" content="@yield('meta_description', 'Agricultural products, spices, grocery, and jewellery from India. Tell us what your market needs.')">
    <meta property="og:type" content="website">
    <title>@yield('title', 'Aviom Exim | Indian products for global buyers')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/aviom-favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/aviom-favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('layouts.partials.header')

    @yield('content')

    @include('layouts.partials.footer')
</body>
</html>
