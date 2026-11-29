<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @if (isset($seo))
        {{ $seo }}
    @else
        <x-public.seo :title="$title ?? null" />
    @endif

    <title>{{ $title ?? config('app.name') }}</title>

    @isset($meta)
        {{ $meta }}
    @endisset

    @php
        $footerPhone = setting('contact.phone', '9717846638');
        $footerEmail = setting('contact.business_email', 'deepaajm01@gmail.com');
        $footerWhatsapp = preg_replace('/\D+/', '', (string) setting('contact.whatsapp', '919717846638'));
        $footerInstagram = setting('social.instagram');
        $footerFacebook = setting('social.facebook');
        $footerYoutube = setting('social.youtube');
    @endphp

    <link rel="icon" href="{{ asset('assests/favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('assests/icon-master.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('assests/favicon-32x32.png') }}" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('assests/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('assests/site.webmanifest') }}">
    <meta name="theme-color" content="#294D40">

    <!-- Typography: Playfair Display & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#FAF8F2] text-stone-900 antialiased selection:bg-[#82977B]/30 selection:text-[#29483C]">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-[#29483C] focus:text-white focus:rounded-lg">
        Skip to content
    </a>

    @include('partials.public.navbar')

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    @include('partials.public.footer')
</body>
</html>
