@extends('frontend.themes.aura.layouts.master')

@section('title', $page->seo_title ?: $page->title)
@section('meta_description', $page->seo_description)

@section('content')

@if($page->blocks && $page->blocks->count() > 0)
    <!-- Dynamic Blocks -->
    @foreach($page->blocks as $block)
        @php
            if (!$block->is_active) continue;
            // Determine the view path using the helper. It will automatically check aura -> shared
            $viewPath = theme_view_path('blocks.' . Str::kebab($block->type));
        @endphp

        @if(view()->exists($viewPath))
            @include($viewPath, ['block' => $block])
        @else
            <!-- Missing view for block type: {{ $block->type }} -->
            <div class="aura-section" style="background: #fee;">
                <div class="aura-container">
                    <p style="color:red">Notice: Missing template for block type '{{ $block->type }}' in Aura theme.</p>
                </div>
            </div>
        @endif
    @endforeach
@else
    <!-- Fallback raw content -->
    <section class="aura-section" style="padding-top: 150px;">
        <div class="aura-container">
            <h1 style="margin-bottom: 2rem;">{{ $page->title }}</h1>
            <div style="max-width: 800px;">
                {!! $page->content !!}
            </div>
        </div>
    </section>
@endif

@endsection
