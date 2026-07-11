<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {!! \App\Models\Setting::getVal('company.rtl') == '1' ? 'dir="rtl"' : '' !!}>
<head>
    @include('frontend.themes.aura.layouts.header-script')
</head>
<body>
    
    @include('frontend.themes.aura.layouts.header')

    <main class="aura-main">
        @yield('content')
    </main>

    @include('frontend.themes.aura.layouts.footer')

    @include('frontend.themes.aura.layouts.footer-script')

    @include('frontend.components.whatsapp-widget')
</body>
</html>
