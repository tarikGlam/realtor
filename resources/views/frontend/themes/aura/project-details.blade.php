@extends('frontend.themes.aura.layouts.master')

@section('title', $project->seo_title ?: $project->title)
@section('meta_description', $project->seo_description)

@section('content')

<!-- Hero / Case Study Header -->
<section style="padding-top: 150px; padding-bottom: 50px;">
    <div class="aura-container">
        <div class="aura-grid">
            <div style="grid-column: 1 / 9;" class="gsap-mask">
                <p style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--aura-text-muted); margin-bottom: 2rem;">{{ $project->category->name ?? 'Project' }} &mdash; {{ $project->location ?? 'Various' }}</p>
                <h1 style="margin-bottom: 2rem;">{{ $project->title }}</h1>
            </div>
            
            <div style="grid-column: 9 / 13; align-self: end;" class="gsap-reveal">
                <div style="border-top: 1px solid var(--aura-border); padding-top: 1rem; margin-bottom: 2rem;">
                    <strong style="text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; color: var(--aura-text-muted); display: block;">Status</strong>
                    <span style="font-size: 1.125rem;">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Image -->
<section style="padding: 0;">
    <div class="aura-container gsap-reveal">
        <div style="width: 100%; height: 70vh; overflow: hidden; background: var(--aura-border);">
            @if($project->featured_image_id)
                <img src="{{ media_url($project->featured_image_id) }}" alt="{{ $project->title }}" style="width: 100%; height: 100%; object-fit: cover;">
            @else
                <img src="{{ asset('demo/hero-1.jpg') }}" alt="Demo" style="width: 100%; height: 100%; object-fit: cover;">
            @endif
        </div>
    </div>
</section>

<!-- Overview -->
<section class="aura-section">
    <div class="aura-container">
        <div class="aura-grid">
            <div style="grid-column: 1 / 4;" class="gsap-reveal">
                <h3 style="font-size: 1.5rem;">Concept</h3>
            </div>
            <div style="grid-column: 5 / 11; font-size: 1.25rem; color: var(--aura-text-muted);" class="gsap-reveal">
                {!! $project->description !!}
            </div>
        </div>
    </div>
</section>

<!-- Gallery (Masonry Style) -->
@if($project->media && count($project->media) > 0)
<section class="aura-section" style="padding-top: 0;">
    <div class="aura-container">
        <div style="column-count: 2; column-gap: 2vw;">
            @foreach($project->media as $mediaId)
                <div style="break-inside: avoid; margin-bottom: 2vw;" class="gsap-reveal">
                    <img src="{{ media_url($mediaId) }}" alt="Gallery Image" style="width: 100%; height: auto; display: block;">
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Specs / Details -->
<section class="aura-section" style="background-color: var(--aura-text); color: var(--aura-bg);">
    <div class="aura-container">
        <div class="aura-grid">
            <div style="grid-column: 1 / 4;" class="gsap-reveal">
                <h3 style="color: var(--aura-bg);">Details</h3>
            </div>
            <div style="grid-column: 5 / 13;">
                <ul style="border-top: 1px solid rgba(255,255,255,0.1);" class="gsap-reveal">
                    @if($project->price)
                    <li style="padding: 1.5rem 0; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: space-between;">
                        <span style="color: var(--aura-text-muted); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em;">Price</span>
                        <span>{{ $project->price }}</span>
                    </li>
                    @endif
                    @if($project->bedroom)
                    <li style="padding: 1.5rem 0; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: space-between;">
                        <span style="color: var(--aura-text-muted); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em;">Bedrooms</span>
                        <span>{{ $project->bedroom }}</span>
                    </li>
                    @endif
                    @if($project->bathroom)
                    <li style="padding: 1.5rem 0; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: space-between;">
                        <span style="color: var(--aura-text-muted); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em;">Bathrooms</span>
                        <span>{{ $project->bathroom }}</span>
                    </li>
                    @endif
                    @if($project->area)
                    <li style="padding: 1.5rem 0; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: space-between;">
                        <span style="color: var(--aura-text-muted); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em;">Area</span>
                        <span>{{ $project->area }}</span>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Next Project CTA -->
<section class="aura-section" style="text-align: center;">
    <div class="aura-container gsap-reveal">
        <p style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--aura-text-muted); margin-bottom: 2rem;">Continue Exploring</p>
        <a href="{{ route('frontend.projects') }}" style="font-size: clamp(2.5rem, 5vw, 4rem); letter-spacing: -0.02em; border-bottom: 2px solid var(--aura-text);">View All Works</a>
    </div>
</section>

@endsection
