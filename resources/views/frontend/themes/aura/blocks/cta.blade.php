@php
    $settings = is_string($block->settings) ? json_decode($block->settings, true) : ($block->settings ?? []);
    
    $title = $settings['title'] ?? 'Ready to elevate your living?';
    $buttonText = $settings['button_text'] ?? 'Contact Us';
    $buttonLink = $settings['button_link'] ?? route('frontend.contact');
@endphp

<section class="aura-section" style="background-color: var(--aura-bg-alt); text-align: center;">
    <div class="aura-container gsap-reveal">
        <h2 style="font-size: clamp(3rem, 6vw, 5rem); max-width: 900px; margin: 0 auto 3rem; line-height: 1.1;">{{ $title }}</h2>
        <a href="{{ $buttonLink }}" class="aura-btn">{{ $buttonText }}</a>
    </div>
</section>
