@php
    $settings = is_string($block->settings) ? json_decode($block->settings, true) : ($block->settings ?? []);
    
    $title = $settings['title'] ?? 'Living Amenities';
    
    $amenities = $settings['amenities'] ?? [
        'Private Residents Lounge',
        'Temperature Controlled Pool',
        'State-of-the-art Fitness Center',
        '24/7 Dedicated Concierge',
        'Valet Parking Services',
        'Landscaped Zen Gardens'
    ];
@endphp

<section class="aura-section">
    <div class="aura-container">
        <div class="aura-grid">
            <div style="grid-column: 1 / 5;" class="gsap-mask">
                <p style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--aura-text-muted); margin-bottom: 1rem;">Curated</p>
                <h2>{{ $title }}</h2>
            </div>
            
            <div style="grid-column: 6 / 13;" class="gsap-reveal">
                <ul style="border-top: 1px solid var(--aura-border);">
                    @foreach($amenities as $amenity)
                        <li style="padding: 2rem 0; border-bottom: 1px solid var(--aura-border); font-size: 1.5rem; letter-spacing: -0.01em; display: flex; align-items: center;">
                            <span style="display: inline-block; width: 10px; height: 10px; background-color: var(--aura-text); border-radius: 50%; margin-right: 2rem;"></span>
                            {{ $amenity }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
