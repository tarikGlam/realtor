@extends('frontend.themes.default.layouts.master')

@section('title', $story->title . ' | {{ config('cms.company_name') }}')
@section('meta_description', Str::limit(strip_tags($story->description), 160))

@section('content')

<div id="content-scroll">
    <div id="main">

        {{-- ── Hero Banner ─────────────────────────────────── --}}
        <div id="hero">
            <div id="hero-styles">
                <div id="hero-caption"
                     class="parallax-onscroll text-align-center"
                     style="background-image: url('{{ asset('frontend/images/bg/1650952539.jpg') }}');
                            background-size: cover;">
                    <div class="inner">
                        <h1 class="hero-title">Stories</h1>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Main Content ────────────────────────────────── --}}
        <div id="main-content" class="row_padding_top">
            <div id="main-page-content" class="portfolio-page">
                <div class="portfolio news">
                    <div class="white-section-container">
                        <div class="vc_row change-header-color row_padding_bottom">

                            {{-- ── Story Body ──────────────────────── --}}
                            <div class="two_third">

                                {{-- Featured Image --}}
                                @if($story->image)
                                <figure class="has-parallax has-animation has-scale-vertical text-align-center">
                                    <img src="{{ asset($story->image) }}"
                                         alt="{{ $story->title }}">
                                </figure>
                                @endif

                                {{-- Title --}}
                                <h1 class="hero-title">{{ $story->title }}</h1>

                                {{-- Description --}}
                                <div class="story-description">
                                    {!! $story->description !!}
                                </div>

                            </div>

                            {{-- ── Sidebar: Categories ─────────────── --}}
                            <div class="one_third last light-content">
                                <h3>Categories</h3>

                                @forelse($categories as $category)
                                    <p>
                                        <a href="{{ route('stories.category', $category->id) }}">
                                            {{ $category->name }}
                                        </a>
                                    </p>
                                    <hr class="white-line has-animation">
                                @empty
                                    <p>No categories found.</p>
                                @endforelse
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
