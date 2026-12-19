<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
@php
    $storeSettings = \App\Models\SiteSetting::current();
    $storeFavicon = $storeSettings['favicon'] ?? null;
@endphp
<meta name="theme-color" content="#111111">
<link rel="manifest" href="{{ route('storefront.manifest') }}">
<link rel="apple-touch-icon" href="{{ asset('assets/level-spl/icon-192.png') }}">
<meta name="storefront-service-worker" content="{{ url('storefront-sw.js') }}">
@if($storeFavicon)
<link rel="icon" href="{{ $storeFavicon }}">
@endif
@php($productSeo = $page['props']['productSeo'] ?? null)
<meta inertia="description" name="description" content="{{ $productSeo['description'] ?? (($page['props']['storeSettings']['company_name'] ?? 'Store').' — Explore our latest collections.') }}">
@if($productSeo)
<title inertia>{{ $productSeo['title'] }}</title>
<link inertia="canonical" rel="canonical" href="{{ $productSeo['url'] }}">
<meta inertia="og:type" property="og:type" content="product">
<meta inertia="og:title" property="og:title" content="{{ $productSeo['title'] }}">
<meta inertia="og:description" property="og:description" content="{{ $productSeo['description'] }}">
<meta inertia="og:url" property="og:url" content="{{ $productSeo['url'] }}">
@if($productSeo['image'])
<meta inertia="og:image" property="og:image" content="{{ $productSeo['image'] }}">
@endif
<meta inertia="twitter:card" name="twitter:card" content="{{ $productSeo['image'] ? 'summary_large_image' : 'summary' }}">
@endif
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" href="{{ asset('assets/fonts/hind-siliguri/bengali-600.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('assets/fonts/hind-siliguri/bengali-700.woff2') }}" as="font" type="font/woff2" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700;800&family=Inter:wght@400;500;600;700;800&family=Figtree:wght@400;500;600;700;800&family=Noto+Sans+Bengali:wght@400;500;600;700;800;900&family=Montserrat:wght@400;500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&display=swap" rel="stylesheet">
@vite('resources/js/storefront.js')
<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
@inertiaHead
<style>
    .store-product-photo,
    img:is([src*="/assets/mehmanmart/products/"], [src*="/assets/chowdhury-leather/"]) {
        background: #fff !important;
        mix-blend-mode: normal !important;
        object-fit: contain !important;
        filter: none !important;
    }
    .store-product-photo::after { display: none; }
    img[src*="/assets/chowdhury-leather/"] {
        filter: url(#leather-white-background) !important;
    }
</style>
</head>
<body>
<svg width="0" height="0" aria-hidden="true" style="position:absolute">
    <defs>
        <!-- Fade the light cream studio backdrop to white, preserving darker leather tones. -->
        <filter id="leather-white-background" color-interpolation-filters="sRGB">
            <feColorMatrix type="matrix" values="1 0 0 0 0
                                                 0 1 0 0 0
                                                 0 0 1 0 0
                                                 -2 -5 -3 0 8.8"/>
            <feComposite in2="SourceGraphic" operator="in" result="subject"/>
            <feFlood flood-color="white"/>
            <feComposite in="subject" operator="over"/>
        </filter>
    </defs>
</svg>
@inertia
</body>
</html>
