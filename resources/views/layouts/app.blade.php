<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title')</title>
  <meta name="description" content="@yield('description')">

  <meta name="theme-color" content="#0E3B2E">

  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_US">
  <meta property="og:site_name" content="Consilium Partners">
  <meta property="og:title" content="@yield('title')">
  <meta property="og:description" content="@yield('description')">
  <meta name="twitter:card" content="summary_large_image">
  {{-- TODO (go-live): add og:url, og:image (1200x630) and <link rel="canonical"> with the final domain name --}}

  <link rel="icon" href="{{ asset('assets/img/logo/favicon.svg') }}" type="image/svg+xml">
  <link rel="icon" href="{{ asset('assets/img/logo/favicon-32.png') }}" sizes="32x32" type="image/png">
  <link rel="apple-touch-icon" href="{{ asset('assets/img/logo/apple-touch-icon-180.png') }}">
  <link rel="manifest" href="{{ asset('site.webmanifest') }}">

  <link rel="preload" href="{{ Vite::asset('resources/fonts/manrope-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="{{ Vite::asset('resources/fonts/source-serif-4-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  @stack('head')
</head>
<body data-header-over="{{ trim($__env->yieldContent('header_over')) === 'true' ? 'true' : 'false' }}">
  <a class="skip-link" href="#main">Skip to content</a>
  @include('partials.header')

  @yield('content')

@include('partials.footer')
</body>
</html>
