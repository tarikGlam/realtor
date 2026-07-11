@php
    $content = $content ?? ($block->content ?? []);
    $settings = $settings ?? ($block->settings ?? []);
    $eyebrow = $content['eyebrow'] ?? 'Our Philosophy';
    $title = $content['title'] ?? $content['heading'] ?? 'Built with purpose, clarity, and care';
    $body = $content['body'] ?? $content['description'] ?? 'We create spaces that balance design, durability, and everyday comfort.';
@endphp

<section class="white-section-container" style="padding-top:80px; padding-bottom:80px; background-color: {{ $settings['bg_color'] ?? '#ffffff' }};">
    <div class="container">
        <p class="title-has-line">{{ $eyebrow }}</p>
        <h2>{{ $title }}</h2>
        <p>{{ $body }}</p>
    </div>
</section>
