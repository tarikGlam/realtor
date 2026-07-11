@php
    $settings = is_string($block->settings) ? json_decode($block->settings, true) : ($block->settings ?? []);
    
    $stats = $settings['stats'] ?? [
        ['number' => '25+', 'label' => 'Projects Completed'],
        ['number' => '10', 'label' => 'Years Experience'],
        ['number' => '50M', 'label' => 'Square Feet Built'],
        ['number' => '12', 'label' => 'Design Awards']
    ];
@endphp

<section class="aura-section" style="padding: 0;">
    <div class="aura-container">
        <div class="aura-grid aura-stats">
            @foreach($stats as $index => $stat)
                <div class="aura-stat-item gsap-reveal" style="transition-delay: {{ $index * 0.1 }}s;">
                    <div class="aura-stat-number">{{ $stat['number'] }}</div>
                    <div class="aura-stat-label">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
