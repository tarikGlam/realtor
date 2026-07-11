<!DOCTYPE html>
<html lang="en-US" {!! \App\Models\Setting::getVal('company.rtl') == '1' ? 'dir="rtl"' : '' !!}>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="HandheldFriendly" content="true">
    <meta name="MobileOptimized" content="320">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $defaultTitle = setting('company.name', config('app.name'));
        $titleFormat = setting('seo.meta_title_format', '%s');
        $pageTitle = View::hasSection('title') ? View::getSection('title') : $defaultTitle;
        $finalTitle = $pageTitle === $defaultTitle ? $defaultTitle : str_replace('%s', $pageTitle, $titleFormat);
        
        $metaDesc = View::hasSection('meta_description') ? View::getSection('meta_description') : setting('seo.default_meta_description', config('cms.company_name'));
        $metaImg = View::hasSection('og_image') ? View::getSection('og_image') : (setting('seo.default_og_image') ? asset('storage/'.setting('seo.default_og_image')) : asset(config('cms.logo')));
    @endphp

    <meta name="description" content="{{ $metaDesc }}">
    <meta name="keywords" content="@yield('meta_keywords', $defaultTitle . ', Properties, Real Estate')">

    <title>{{ $finalTitle }}</title>

    {{-- Canonical --}}
    <link rel="canonical" href="@yield('canonical_url', url()->current())" />

    {{-- OpenGraph Tags --}}
    <meta property="og:title" content="{{ $finalTitle }}" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="@yield('og_type', 'website')" />
    <meta property="og:image" content="{{ $metaImg }}" />

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $finalTitle }}" />
    <meta name="twitter:description" content="{{ $metaDesc }}" />
    <meta name="twitter:image" content="{{ $metaImg }}" />

    {{-- JSON-LD for Organization --}}
    @if(request()->is('/'))
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "Organization",
      "name": "{{ $defaultTitle }}",
      "url": "{{ url('/') }}",
      "logo": "{{ setting('branding.logo') ? asset('storage/'.setting('branding.logo')) : asset(config('cms.logo')) }}",
      "contactPoint": {
        "@@type": "ContactPoint",
        "telephone": "{{ setting('contact.phone', config('cms.phone')) }}",
        "contactType": "customer service"
      }
    }
    </script>
    @endif

    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ setting('branding.favicon') ? asset('storage/'.setting('branding.favicon')) : asset('frontend/favicon.ico') }}" type="image/x-icon">

    {{-- Global CSS --}}
    <link rel="stylesheet" href="{{ asset('frontend/css/banner-styles.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/iconochive.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">

    <link rel="stylesheet" href="{{ asset('frontend/css/css2.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/css2-1.css') }}">

    @include('frontend.themes.default.layouts.header-script')
    {!! setting('scripts.header') !!}
    @stack('styles')

    @php
        $themeSetting = \App\Models\ThemeSetting::first();
        $primaryColor = $themeSetting->primary_color ?? '#008140';
        $secondaryColor = $themeSetting->secondary_color ?? '#111111';
        $accentColor = $themeSetting->accent_color ?? '#005a2d';
        $fontFamily = $themeSetting->font_family ?? "'Poppins', sans-serif";
        $buttonRadius = $themeSetting->button_radius ?? '4px';
    @endphp
    <style>
        :root {
            --primary-color: {{ $primaryColor }};
            --secondary-color: {{ $secondaryColor }};
            --accent-color: {{ $accentColor }};
            --font-family: {{ $fontFamily }};
            --button-radius: {{ $buttonRadius }};
        }
        
        .primary-color, h3.has-mask.primary-color {
            color: var(--primary-color) !important;
        }
        
        .project-download-btn, .clapat-button {
            background-color: var(--primary-color) !important;
            border-radius: var(--button-radius) !important;
        }

        .project-download-btn:hover {
            background-color: var(--accent-color) !important;
        }
    </style>
</head>

<body class="hidden hidden-ball load-no-ajax" data-primary-color="{{ $primaryColor }}">

<main>

    {{-- Preloader --}}
    <div class="preloader-wrap" data-firstline="Stay" data-secondline="Relaxed">
        <div class="outer">
            <div class="inner">
                <div class="trackbar">
                    <div class="preloader-intro"></div>
                    <div class="loadbar"></div>
                </div>
                <div class="percentage-intro">Loaded</div>
                <div class="percentage-wrapper">
                    <div class="percentage" id="percent"></div>
                </div>
            </div>
        </div>
    </div>

    <div id="page-content" class="light-content" data-bgcolor="{{ $pageBgColor ?? '#202020' }}">

        {{-- Header --}}
        @include('frontend.themes.default.layouts.header')

        {{-- Content --}}
        @yield('content')

        {{-- Footer --}}
        @include('frontend.themes.default.layouts.footer')

    </div>

</main>

{{-- UI overlays --}}
<div class="cd-cover-layer"></div>
<div id="magic-cursor">
    <div id="ball">
        <div id="ball-drag-x"></div>
        <div id="ball-drag-y"></div>
        <div id="ball-loader"></div>
    </div>
</div>

<div id="clone-image"></div>
<div id="rotate-device"></div>

{{-- Facebook chat --}}
<div class="fb-livechat">
    <div class="ctrlq fb-overlay"></div>
    <div class="fb-widget">
        <div class="ctrlq fb-close"></div>
        <div class="fb-page"
             data-href="https://www.facebook.com/RanksfcCTG/"
             data-tabs="messages"
             data-width="360"
             data-height="400"
             data-small-header="true"
             data-hide-cover="true"
             data-show-facepile="false">
        </div>
    </div>


    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ setting('branding.favicon') ? asset('storage/'.setting('branding.favicon')) : asset('frontend/favicon.ico') }}" type="image/x-icon">

    {{-- Global CSS --}}
    <link rel="stylesheet" href="{{ asset('frontend/css/banner-styles.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/iconochive.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">

    <link rel="stylesheet" href="{{ asset('frontend/css/css2.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/css2-1.css') }}">

    @include('frontend.themes.default.layouts.header-script')
    {!! setting('scripts.header') !!}
    @stack('styles')

    @php
        $themeSetting = \App\Models\ThemeSetting::first();
        $primaryColor = $themeSetting->primary_color ?? '#008140';
        $secondaryColor = $themeSetting->secondary_color ?? '#111111';
        $accentColor = $themeSetting->accent_color ?? '#005a2d';
        $fontFamily = $themeSetting->font_family ?? "'Poppins', sans-serif";
        $buttonRadius = $themeSetting->button_radius ?? '4px';
    @endphp
    <style>
        :root {
            --primary-color: {{ $primaryColor }};
            --secondary-color: {{ $secondaryColor }};
            --accent-color: {{ $accentColor }};
            --font-family: {{ $fontFamily }};
            --button-radius: {{ $buttonRadius }};
        }
        
        .primary-color, h3.has-mask.primary-color {
            color: var(--primary-color) !important;
        }
        
        .project-download-btn, .clapat-button {
            background-color: var(--primary-color) !important;
            border-radius: var(--button-radius) !important;
        }

        .project-download-btn:hover {
            background-color: var(--accent-color) !important;
        }
    </style>
</head>

<body class="hidden hidden-ball load-no-ajax" data-primary-color="{{ $primaryColor }}">

<main>

    {{-- Preloader --}}
    <div class="preloader-wrap" data-firstline="Stay" data-secondline="Relaxed">
        <div class="outer">
            <div class="inner">
                <div class="trackbar">
                    <div class="preloader-intro"></div>
                    <div class="loadbar"></div>
                </div>
                <div class="percentage-intro">Loaded</div>
                <div class="percentage-wrapper">
                    <div class="percentage" id="percent"></div>
                </div>
            </div>
        </div>
    </div>

    <div id="page-content" class="light-content" data-bgcolor="{{ $pageBgColor ?? '#202020' }}">

        {{-- Header --}}
        @include('frontend.themes.default.layouts.header')

        {{-- Content --}}
        @yield('content')

        {{-- Footer --}}
        @include('frontend.themes.default.layouts.footer')

    </div>

</main>

{{-- UI overlays --}}
<div class="cd-cover-layer"></div>
<div id="magic-cursor">
    <div id="ball">
        <div id="ball-drag-x"></div>
        <div id="ball-drag-y"></div>
        <div id="ball-loader"></div>
    </div>
</div>

<div id="clone-image"></div>
<div id="rotate-device"></div>

{{-- Facebook chat --}}
<div class="fb-livechat">
    <div class="ctrlq fb-overlay"></div>
    <div class="fb-widget">
        <div class="ctrlq fb-close"></div>
        <div class="fb-page"
             data-href="https://www.facebook.com/RanksfcCTG/"
             data-tabs="messages"
             data-width="360"
             data-height="400"
             data-small-header="true"
             data-hide-cover="true"
             data-show-facepile="false">
        </div>
    </div>
    <a href="https://facebook.com/RFPLCTG/" class="ctrlq fb-button" title="Message us"></a>
</div>

{{-- Scripts --}}
@include('frontend.themes.default.layouts.footer-script')
@stack('scripts')
{!! setting('scripts.footer') !!}

@include('frontend.components.whatsapp-widget')

</body>
</html>
