@php
    $settings = is_string($block->settings) ? json_decode($block->settings, true) : ($block->settings ?? []);
    
    $title = $settings['title'] ?? 'Journal';
    
    $news = [
        ['title' => 'The Future of Minimalist Living', 'date' => 'Oct 12, 2026', 'image' => 'news-1.jpg'],
        ['title' => 'Designing for the Senses', 'date' => 'Sep 28, 2026', 'image' => 'news-2.jpg'],
        ['title' => 'Sustainable Concrete Innovations', 'date' => 'Sep 15, 2026', 'image' => 'news-3.jpg'],
    ];
@endphp

<section class="aura-section">
    <div class="aura-container">
        <div class="gsap-mask" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 4rem;">
            <h2>{{ $title }}</h2>
            <a href="#" style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.85rem; border-bottom: 1px solid var(--aura-text); padding-bottom: 4px;">View All Articles</a>
        </div>
        
        <div class="aura-grid">
            @foreach($news as $index => $item)
                <a href="#" class="gsap-reveal" style="grid-column: span 4; display: block; text-decoration: none; transition-delay: {{ $index * 0.1 }}s;">
                    <div style="aspect-ratio: 4/3; background: var(--aura-border); margin-bottom: 1.5rem; overflow: hidden;">
                        <img src="{{ asset('demo/'.$item['image']) }}" alt="{{ $item['title'] }}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='{{ asset('demo/project-'.(($index%3)+1).'.jpg') }}'">
                    </div>
                    <div style="font-size: 0.85rem; color: var(--aura-text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">{{ $item['date'] }}</div>
                    <h4 style="font-size: 1.5rem; line-height: 1.3;">{{ $item['title'] }}</h4>
                </a>
            @endforeach
        </div>
    </div>
</section>
