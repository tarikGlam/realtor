@php
    $settings = is_string($block->settings) ? json_decode($block->settings, true) : ($block->settings ?? []);
    
    $slides = $settings['slides'] ?? [
        [
            'title' => 'Redefining Living',
            'subtitle' => 'Modern Architecture',
            'image_id' => null,
            'button_text' => 'Discover',
            'button_link' => '#'
        ]
    ];

    // For Aura, we just show the first slide in a stark, asymmetrical layout
    $slide = $slides[0];
@endphp

<section class="aura-hero">
    <div class="aura-container">
        <div class="aura-grid">
            <div class="aura-hero-text gsap-mask">
                <h1 style="margin-bottom: 2rem;">{!! str_replace(' ', '<br>', e($slide['title'])) !!}</h1>
                @if(!empty($slide['subtitle']))
                    <p style="font-size: 1.25rem; color: var(--aura-text-muted); margin-bottom: 3rem;">{{ $slide['subtitle'] }}</p>
                @endif
                @if(!empty($slide['button_text']))
                    <a href="{{ $slide['button_link'] ?? '#' }}" class="aura-btn">{{ $slide['button_text'] }}</a>
                @endif
            </div>
            
            <div class="aura-hero-image gsap-reveal">
                @if(!empty($slide['image_id']))
                    <img src="{{ media_url($slide['image_id']) }}" alt="{{ $slide['title'] }}">
                @else
                    <img src="{{ asset('demo/hero-1.jpg') }}" alt="Demo Hero">
                @endif
            </div>
        </div>
    </div>
</section>
