@extends('frontend.themes.default.layouts.master')

@section('title', 'Press & Media - {{ config('cms.company_name') }}')

@push('style')
<style>
    .scroll { display: none }
    .grid__item { position: relative; width: 100vw; max-width: 1380px; overflow: hidden }
    .grid__item:before { border: 1px solid rgba(255,255,255,0); content: ''; left: 50%; top: 50%; position: absolute; transform: translate(-50%,-50%); height: 100%; width: 100%; transition: all .3s }
    .grid__item:hover:before { border: 1px solid rgba(255,255,255,.5); height: 97%; width: 97% }
    .grid__item:hover .grid__item-img { opacity: .3; transform: scale(1.5) }
    .grid__item-img { opacity: .7; position: absolute; top: 0; left: 0; display: block; height: 100%; width: 100%; margin: 3px; overflow: hidden; transform: scale(1); transition: transform 3s, opacity 1s }
    @media screen and (min-width:50em) { .grid { margin: 0 auto; max-width: 60% } .grid__item { width: 50%; float: left; height: 50vh } }
    @media screen and (max-width:600px) { .grid { max-width: 100% } .grid__item { width: 100%; float: none; height: 70vh } }
</style>
@endpush

@section('content')

    {{-- ==================== HERO ==================== --}}
    <div id="hero">
        <div id="hero-styles">
            <div id="hero-caption" class="parallax-onscroll text-align-center"
                 style="background-image: url('{{ asset('frontend/images/bg/press-media-hero.jpg') }}'); background-size: cover;">
                <div class="inner">
                    <h1 class="hero-title">Press &amp; Media</h1>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== MAIN CONTENT ==================== --}}
    <div id="main-content" class="row_padding_top">
        <div id="main-page-content">

            <div id="itemsWrapperLinks" class="portfolio-wrap classic-grid two-cols fade-scaleout-effect">

                {{-- ==================== FEATURED POST (সবচেয়ে নতুন) ==================== --}}
                @if($featured)
                    @php
                        $featuredImg = $featured->image && file_exists(public_path($featured->image))
                            ? asset($featured->image)
                            : asset('placeholder.jpeg');

                        $featuredUrl = route('press-media-details', $featured->id);
                    @endphp

                    <div class="vc_row change-header-color row_padding_bottom">
                        <div class="dark-section-container" style="max-width:100%; margin:0 20px; padding:0">

                            {{-- Left — featured image --}}
                            <div class="one_half">
                                <a href="{{ $featuredUrl }}">
                                    <figure>
                                        <img src="{{ $featuredImg }}" alt="{{ $featured->title }}">
                                    </figure>
                                </a>
                            </div>

                            {{-- Right — title + description excerpt --}}
                            <div class="one_half last">
                                <a href="{{ $featuredUrl }}">
                                    <h4>{{ $featured->title }}</h4>
                                </a>
                                <div class="item-description">
                                    {!! nl2br(e(\Str::limit(strip_tags($featured->description ?? ''), 600))) !!}
                                </div>
                            </div>

                        </div>
                    </div>
                @endif

                {{-- ==================== NEWS GRID + SIDEBAR ==================== --}}
                <div class="two_third">
                    <div id="itemsWrapper" class="portfolio news">
                        <div class="vc_row change-header-color row_padding_bottom">

                            @forelse($news as $item)
                                @php
                                    $imgUrl  = $item->image && file_exists(public_path($item->image))
                                        ? asset($item->image)
                                        : asset('placeholder.jpeg');

                                    $newsUrl = route('press-media-details', $item->id);
                                @endphp

                                <div class="item">
                                    <a href="{{ $newsUrl }}">
                                        <div class="item-parallax">
                                            <div class="item-appear">
                                                <div class="item-content">
                                                    <div class="item-wrap-image">
                                                        <img src="{{ $imgUrl }}"
                                                             class="item-image grid__item-img"
                                                             alt="{{ $item->title }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="item-caption-wrapper">
                                                <div class="item-caption">
                                                    <div class="item-title">{{ $item->title }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                            @empty
                                <div style="padding:3rem; text-align:center; color:#aaa; width:100%;">
                                    No press &amp; media posts found.
                                </div>
                            @endforelse

                        </div>
                    </div>
                </div>
                {{-- End two_third --}}

                {{-- ==================== CATEGORIES SIDEBAR ==================== --}}
                <div class="one_third last light-content">
                    <h3>Categories</h3>

                    @forelse($categories as $category)
                        <p>
                            <a href="{{ route('press-media.category', ['category' => $category->id]) }}">
                                {{ $category->name }}
                            </a>
                        </p>
                        <hr class="white-line has-animation">
                    @empty
                        <p><a href="{{ url('/press-media/category/events') }}">Events</a></p>
                        <hr class="white-line has-animation">
                        <p><a href="{{ url('/press-media/category/new-project') }}">New Project</a></p>
                        <hr class="white-line has-animation">
                        <p><a href="{{ url('/press-media/category/project-inauguration') }}">Project Inauguration</a></p>
                        <hr class="white-line has-animation">
                        <p><a href="{{ url('/press-media/category/csr') }}">CSR</a></p>
                        <hr class="white-line has-animation">
                        <p><a href="{{ url('/press-media/category/project-handover') }}">Project Handover</a></p>
                        <hr class="white-line has-animation">
                    @endforelse
                </div>
                {{-- End one_third --}}

            </div>
            {{-- End itemsWrapperLinks --}}

        </div>
    </div>

@endsection
