@extends('frontend.themes.default.layouts.master')

@section('title', 'Stories — {{ config('cms.company_name') }} Properties Limited')

@push('style')
<style>
    /* ── Active category link ─────────────────────────────── */
    .one_third.last p a.active-cat {
        color: #008140;
    }

    /* ── Pagination ───────────────────────────────────────── */
    .stories-pagination {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 40px;
        flex-wrap: wrap;
    }

    .stories-pagination .page-btn {
        display: inline-block;
        border: 1px solid rgba(255, 255, 255, .18);
        color: rgba(255, 255, 255, .55);
        padding: 5px 13px;
        font-size: 12px;
        letter-spacing: .04em;
        text-decoration: none;
        border-radius: 2px;
        transition: all .2s;
        line-height: 1.6;
        cursor: pointer;
    }

    .stories-pagination a.page-btn:hover,
    .stories-pagination .page-btn.current {
        background: #008140;
        border-color: #008140;
        color: #fff;
    }

    .stories-pagination .page-btn.disabled {
        opacity: .3;
        pointer-events: none;
    }
</style>
@endpush

@section('content')

    {{-- ==================== HERO ==================== --}}
    <div id="hero">
        <div id="hero-styles">
            <div id="hero-caption"
                 class="parallax-onscroll text-align-center"
                 style="background-image: url('{{ asset('frontend/images/bg/1650952539.jpg') }}'); background-size: cover;">
                <div class="inner">
                    <h1 class="hero-title">Stories</h1>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== MAIN CONTENT ==================== --}}
    <div id="main-content" class="row_padding_top">
        <div id="main-page-content" class="portfolio-page" style="opacity: 1;">

            <div id="itemsWrapperLinks" class="portfolio-wrap classic-grid two-cols fade-scaleout-effect">

                {{-- ==================== STORIES GRID (two_third) ==================== --}}
                <div class="two_third">
                    <div id="itemsWrapper" class="portfolio news">
                        <div class="vc_row change-header-color row_padding_bottom">

                            @forelse($stories as $story)
                                @php
                                    $storyImg = $story->image && file_exists(public_path($story->image))
                                        ? asset($story->image)
                                        : asset('placeholder.jpeg');
                                @endphp

                                <div class="item active">
                                    <a href="{{ route('story.details', $story->id) }}">
                                        <div class="item-parallax">
                                            <div class="item-appear">
                                                <div class="item-content">
                                                    <div class="item-wrap-image">
                                                        <img src="{{ $storyImg }}"
                                                             class="item-image grid__item-img"
                                                             alt="{{ $story->title }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="item-caption-wrapper">
                                                <div class="item-caption">
                                                    <div class="item-title">{{ $story->title }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                            @empty
                                <div style="padding: 3rem; text-align: center; color: rgba(255,255,255,.5); width: 100%;">
                                    No stories found.
                                </div>
                            @endforelse

                        </div>
                    </div>{{-- /#itemsWrapper --}}

                    {{-- ==================== PAGINATION ==================== --}}
                    @if($stories->hasPages())
                        <div class="stories-pagination">

                            {{-- Prev --}}
                            @if($stories->onFirstPage())
                                <span class="page-btn disabled">&#8592;</span>
                            @else
                                <a class="page-btn" href="{{ $stories->previousPageUrl() }}">&#8592;</a>
                            @endif

                            {{-- Page numbers --}}
                            @foreach($stories->getUrlRange(1, $stories->lastPage()) as $page => $url)
                                @if($page == $stories->currentPage())
                                    <span class="page-btn current">{{ $page }}</span>
                                @else
                                    <a class="page-btn" href="{{ $url }}">{{ $page }}</a>
                                @endif
                            @endforeach

                            {{-- Next --}}
                            @if($stories->hasMorePages())
                                <a class="page-btn" href="{{ $stories->nextPageUrl() }}">&#8594;</a>
                            @else
                                <span class="page-btn disabled">&#8594;</span>
                            @endif

                        </div>
                    @endif

                </div>{{-- /.two_third --}}

                {{-- ==================== CATEGORIES SIDEBAR (one_third) ==================== --}}
                <div class="one_third last light-content">
                    <h3>Categories</h3>

                    <p>
                        <a href="{{ route('stories') }}"
                           class="{{ !request('category') ? 'active-cat' : '' }}">
                            All
                        </a>
                    </p>
                    <hr class="white-line has-animation animated"
                        style="opacity: 1; transform: translate3d(0px, 0px, 0px);">

                    @foreach($categories as $cat)
                        <p>
                            <a href="{{ route('stories', ['category' => $cat->id]) }}"
                               class="{{ request('category') == $cat->id ? 'active-cat' : '' }}">
                                {{ $cat->name }}
                            </a>
                        </p>
                        @if(!$loop->last)
                            <hr class="white-line has-animation animated"
                                style="opacity: 1; transform: translate3d(0px, 0px, 0px);">
                        @endif
                    @endforeach

                </div>{{-- /.one_third --}}

            </div>{{-- /#itemsWrapperLinks --}}

        </div>{{-- /#main-page-content --}}
    </div>{{-- /#main-content --}}


    {{-- ==================== SOCIAL SECTION ==================== --}}
    <div class="dark-section-wrapper" style="background-color: rgb(32, 32, 32);">
        <div class="dark-section-container">
            <div class="vc_row row_padding_bottom dark-section text-align-center" data-bgcolor="#202020">

                {{-- Facebook --}}
                <div class="one_third row_padding_top">
                    <h3>Facebook</h3>
                    <div class="fb-page"
                         style="margin: 0 auto"
                         data-href="https://www.facebook.com/RanksfcCTG/"
                         data-tabs="timeline"
                         data-width="320"
                         data-height="500"
                         data-small-header="true"
                         data-adapt-container-width="false"
                         data-hide-cover="false"
                         data-show-facepile="true">
                        <blockquote cite="https://www.facebook.com/RanksfcCTG/" class="fb-xfbml-parse-ignore">
                            <a href="https://www.facebook.com/RanksfcCTG/">{{ config('cms.company_name') }} Properties Ltd.</a>
                        </blockquote>
                    </div>
                </div>

                {{-- Instagram --}}
                <div class="one_third row_padding_top">
                    <h3>Instagram</h3>
                    <div style="margin: 0 auto; width: 320px;">
                        <blockquote class="instagram-media"
                                    data-instgrm-captioned
                                    data-instgrm-permalink="https://www.instagram.com/tv/CWTD2I7DKxK/?utm_source=ig_embed&utm_campaign=loading"
                                    data-instgrm-version="14"
                                    style="background:#FFF; border:0; border-radius:3px;
                                           box-shadow:0 0 1px 0 rgba(0,0,0,.5),0 1px 10px 0 rgba(0,0,0,.15);
                                           max-width:320px; min-width:326px; padding:0;
                                           height:500px; margin:0 auto;">
                        </blockquote>
                    </div>
                </div>

                {{-- LinkedIn --}}
                <div class="one_third last row_padding_top">
                    <h3>Linkedin</h3>
                    <iframe style="margin: 0 auto; display: block;"
                            src="https://www.linkedin.com/embed/feed/update/urn:li:ugcPost:6869560799355138048"
                            allowfullscreen
                            title="Embedded post"
                            width="320"
                            height="500"
                            frameborder="0">
                    </iframe>
                </div>

            </div>
        </div>
    </div>

@endsection


@push('scripts')
<script>
    $(document).ready(function () {

        // ── Social embeds ──────────────────────────────────────────
        if (typeof instgrm !== 'undefined') {
            instgrm.Embeds.process();
        } else {
            $.getScript('//www.instagram.com/embed.js');
        }

        if (typeof FB !== 'undefined') {
            FB.XFBML.parse();
        }

    });
</script>
@endpush
