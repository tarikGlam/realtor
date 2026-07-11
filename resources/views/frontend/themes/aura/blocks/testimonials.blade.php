@php
    $settings = is_string($block->settings) ? json_decode($block->settings, true) : ($block->settings ?? []);
    
    $testimonials = $settings['testimonials'] ?? [
        [
            'quote' => 'The attention to detail is uncompromising. A true architectural masterpiece.',
            'author' => 'A. Richards',
            'position' => 'Resident'
        ],
        [
            'quote' => 'Minimalism perfected. Living here feels like living in a modern art gallery.',
            'author' => 'M. Chen',
            'position' => 'Architect'
        ]
    ];
@endphp

<section class="aura-section" style="background-color: var(--aura-text); color: var(--aura-bg);">
    <div class="aura-container" style="text-align: center; max-width: 1000px;">
        <div class="gsap-mask">
            <p style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--aura-text-muted); margin-bottom: 3rem;">Testimonials</p>
        </div>
        
        <!-- Minimalist CSS-only slider for demo purposes -->
        <div style="position: relative; overflow: hidden; padding: 2rem 0;" class="gsap-reveal">
            @foreach($testimonials as $index => $item)
                <div style="display: {{ $index === 0 ? 'block' : 'none' }};">
                    <h3 style="font-size: clamp(2rem, 4vw, 3rem); line-height: 1.3; font-weight: 300; margin-bottom: 2rem; color: var(--aura-bg);">"{{ $item['quote'] }}"</h3>
                    <div>
                        <strong style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.85rem; display: block;">{{ $item['author'] }}</strong>
                        <span style="color: var(--aura-text-muted); font-size: 0.85rem;">{{ $item['position'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
