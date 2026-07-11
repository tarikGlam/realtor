@php
    $settings = is_string($block->settings) ? json_decode($block->settings, true) : ($block->settings ?? []);
    
    $title = $settings['title'] ?? 'Selected Works';
    $subtitle = $settings['subtitle'] ?? 'Our Portfolio';
    
    // Fetch featured projects
    $projects = \App\Models\Project::where('is_featured', true)
                ->where('status', '!=', 'draft')
                ->latest()
                ->take($settings['limit'] ?? 4)
                ->get();
@endphp

<section class="aura-section" style="background-color: var(--aura-bg-alt);">
    <div class="aura-container">
        <div class="gsap-mask" style="margin-bottom: 6vw;">
            <p style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--aura-text-muted); margin-bottom: 1rem;">{{ $subtitle }}</p>
            <h2>{{ $title }}</h2>
        </div>

        <div class="aura-projects-grid">
            @forelse($projects as $index => $project)
                <a href="{{ route('frontend.projects.show', $project->slug) }}" class="aura-project-card gsap-reveal" style="transition-delay: {{ $index * 0.1 }}s;">
                    <div class="aura-project-image">
                        @if($project->featured_image_id)
                            <img src="{{ media_url($project->featured_image_id) }}" alt="{{ $project->title }}">
                        @else
                            <img src="{{ asset('demo/project-'.(($index % 3) + 1).'.jpg') }}" alt="Demo Project">
                        @endif
                    </div>
                    <div class="aura-project-meta">
                        <h4>{{ $project->title }}</h4>
                        <span>{{ $project->location ?? 'Various Locations' }}</span>
                    </div>
                </a>
            @empty
                <!-- Demo Content -->
                @for($i=1; $i<=4; $i++)
                    <a href="#" class="aura-project-card gsap-reveal">
                        <div class="aura-project-image">
                            <img src="{{ asset('demo/project-'.$i.'.jpg') }}" alt="Demo Project">
                        </div>
                        <div class="aura-project-meta">
                            <h4>Project Alpha {{ $i }}</h4>
                            <span>New York</span>
                        </div>
                    </a>
                @endfor
            @endforelse
        </div>
        
        <div class="gsap-reveal" style="text-align: center; margin-top: 4vw;">
            <a href="{{ route('frontend.projects') }}" class="aura-btn outline">View All Projects</a>
        </div>
    </div>
</section>
