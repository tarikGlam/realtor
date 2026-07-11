@php
    $settings = is_string($block->settings) ? json_decode($block->settings, true) : ($block->settings ?? []);
    
    $title = $settings['title'] ?? 'We build the future.';
    $subtitle = $settings['subtitle'] ?? 'Studio';
    $content = $settings['content'] ?? 'Aura is an avant-garde real estate development studio. We believe in the power of minimalist architecture to elevate the human experience. Our spaces are designed with strict grid alignments, immense whitespace, and a focus on raw materials.';
@endphp

<section class="aura-section">
    <div class="aura-container">
        <div class="aura-grid" style="align-items: center;">
            <div style="grid-column: 1 / 9;" class="gsap-mask">
                <p style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--aura-text-muted); margin-bottom: 2rem;">{{ $subtitle }}</p>
                <h2 style="font-size: clamp(2.5rem, 5vw, 4.5rem); margin-bottom: 2rem; max-width: 900px; line-height: 1.1;">{{ $title }}</h2>
                <p style="font-size: 1.125rem; color: var(--aura-text-muted); max-width: 600px; margin-bottom: 3rem;">{{ $content }}</p>
                <a href="{{ route('frontend.about') }}" class="aura-btn outline">Learn More</a>
            </div>
            
            <div style="grid-column: 9 / 13;" class="gsap-reveal">
                @if(!empty($settings['image_id']))
                    <img src="{{ media_url($settings['image_id']) }}" alt="About" style="width: 100%; height: auto;">
                @else
                    <div style="width: 100%; aspect-ratio: 3/4; background: var(--aura-border); display: flex; align-items: center; justify-content: center;">
                        <span style="color: var(--aura-text-muted); text-transform: uppercase; font-size: 0.85rem;">Abstract</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
