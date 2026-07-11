@extends('frontend.themes.aura.layouts.master')

@section('title', 'Projects')

@section('content')
<section class="aura-section" style="padding-top: 150px;">
    <div class="aura-container">
        <div class="gsap-mask" style="margin-bottom: 4rem;">
            <h1>Selected<br>Works</h1>
        </div>

        <!-- Filters (Minimalist) -->
        <div style="margin-bottom: 4rem; border-bottom: 1px solid var(--aura-border); padding-bottom: 1rem; display: flex; gap: 2rem;" class="gsap-reveal">
            <a href="#" style="text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em; border-bottom: 1px solid var(--aura-text);">All Projects</a>
            <a href="#" style="text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em; color: var(--aura-text-muted);">Residential</a>
            <a href="#" style="text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em; color: var(--aura-text-muted);">Commercial</a>
        </div>

        <div class="aura-projects-grid">
            @forelse($projects as $index => $project)
                <a href="{{ route('frontend.projects.show', $project->slug) }}" class="aura-project-card gsap-reveal" style="transition-delay: {{ ($index % 4) * 0.1 }}s;">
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
                <p>No projects found.</p>
            @endforelse
        </div>
        
        <div style="margin-top: 4rem;" class="gsap-reveal">
            {{ $projects->links('pagination::simple-default') }}
        </div>
    </div>
</section>
@endsection
