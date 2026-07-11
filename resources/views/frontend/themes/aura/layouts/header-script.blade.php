<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">

{!! SEO::generate() !!}

<!-- Google Fonts: Inter -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<!-- Theme CSS -->
<link rel="stylesheet" href="{{ asset('themes/aura/css/aura.css') }}">
<style>
    :root {
        --primary-color: {{ setting('theme_colors.primary', '#111111') }};
    }
</style>

<!-- Custom Header Scripts -->
{!! setting('scripts.header') !!}
