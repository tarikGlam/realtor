@extends('frontend.themes.default.layouts.master')

@section('title', $pressMedia->title . ' | Press & Media - {{ config('cms.company_name') }}')

@push('style')
<style>
/* ══════════════════════════════════════════
   HERO
══════════════════════════════════════════ */
#hero-caption {
    position: relative;
    min-height: 500px;
    display: flex;
    align-items: flex-end;
    padding-bottom: 3rem;
}

.pm-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.3) 55%, transparent 100%);
    z-index: 0;
}

#hero-caption .inner {
    position: relative;
    z-index: 1;
    padding: 0 2rem;
    width: 100%;
    max-width: 900px;
    margin: 0 auto;
    text-align: center;
}

.pm-category-pill {
    display: inline-block;
    background: #008140;
    color: #fff;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 0.35rem 1rem;
    border-radius: 50px;
    margin-bottom: 1rem;
}

.pm-hero-title {
    font-size: clamp(1.6rem, 4vw, 2.8rem) !important;
    color: #fff !important;
    text-shadow: 0 2px 16px rgba(0,0,0,0.55);
    margin-bottom: 1rem !important;
    line-height: 1.3 !important;
}

.pm-meta {
    color: rgba(255,255,255,0.8);
    font-size: 0.88rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.pm-meta i { margin-right: 0.3rem; }
.pm-meta-divider { opacity: 0.5; }

/* ══════════════════════════════════════════
   BACK BUTTON
══════════════════════════════════════════ */
.pm-back-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.55rem;
    color: #008140;
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    margin-bottom: 2rem;
    text-decoration: none;
    border-bottom: 2px solid transparent;
    padding-bottom: 2px;
    transition: border-color 0.2s, color 0.2s;
}

.pm-back-btn:hover {
    color: #005a2d;
    border-bottom-color: #008140;
}

/* ══════════════════════════════════════════
   FEATURED IMAGE
══════════════════════════════════════════ */
.pm-featured-image {
    width: 100%;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 2rem;
    box-shadow: 0 8px 32px rgba(0,0,0,0.18);
}

.pm-featured-image img {
    width: 100%;
    max-height: 480px;
    object-fit: cover;
    display: block;
}

/* ══════════════════════════════════════════
   ARTICLE TITLE
══════════════════════════════════════════ */
.pm-article-title {
    font-size: clamp(1.5rem, 3vw, 2.2rem);
    font-weight: 800;
    line-height: 1.35;
    margin-bottom: 1.25rem;
    color: inherit;
}

/* ══════════════════════════════════════════
   META BAR
══════════════════════════════════════════ */
.pm-meta-bar {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 1.5rem;
}

.pm-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: rgba(0,129,64,0.12);
    color: #008140;
    border: 1.5px solid rgba(0,129,64,0.3);
    padding: 0.3rem 0.85rem;
    border-radius: 50px;
    font-size: 0.78rem;
    font-weight: 700;
    text-decoration: none;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    transition: background 0.2s;
}

.pm-badge:hover {
    background: rgba(0,129,64,0.22);
    color: #008140;
}

.pm-date {
    font-size: 0.85rem;
    color: #888;
    display: flex;
    align-items: center;
    gap: 0.35rem;
}

/* ══════════════════════════════════════════
   DIVIDER
══════════════════════════════════════════ */
.pm-divider {
    border: none;
    border-top: 1px solid rgba(255,255,255,0.12);
    margin: 2rem 0;
}

/* ══════════════════════════════════════════
   BODY CONTENT
══════════════════════════════════════════ */
.pm-body {
    font-size: 1.05rem;
    line-height: 1.85;
    color: inherit;
}

.pm-body p { margin-bottom: 1.25rem; }

.pm-body h2,
.pm-body h3,
.pm-body h4 {
    font-weight: 700;
    margin-top: 2rem;
    margin-bottom: 0.75rem;
}

.pm-body ul,
.pm-body ol {
    padding-left: 1.5rem;
    margin-bottom: 1.25rem;
}

.pm-body li { margin-bottom: 0.4rem; }

.pm-body blockquote {
    border-left: 4px solid #008140;
    padding: 0.75rem 1.25rem;
    margin: 1.5rem 0;
    background: rgba(0,129,64,0.06);
    border-radius: 0 8px 8px 0;
    font-style: italic;
}

.pm-body img {
    max-width: 100%;
    border-radius: 8px;
    margin: 1rem 0;
}

/* ══════════════════════════════════════════
   SHARE ROW
══════════════════════════════════════════ */
.pm-share-row {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
    margin-top: 0.5rem;
}

.pm-share-label {
    font-size: 0.82rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #888;
}

.pm-share-btns { display: flex; gap: 0.5rem; }

.pm-share-btn {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    color: #fff;
    text-decoration: none;
    transition: transform 0.2s, opacity 0.2s;
}

.pm-share-btn:hover {
    transform: scale(1.15);
    opacity: 0.85;
    color: #fff;
}

.pm-share-fb { background: #1877f2; }
.pm-share-tw { background: #1da1f2; }
.pm-share-li { background: #0a66c2; }
.pm-share-copy { background: #555; }

/* ══════════════════════════════════════════
   SIDEBAR — ACTIVE CATEGORY
══════════════════════════════════════════ */
.pm-sidebar-active-cat {
    color: #008140 !important;
    font-weight: 700;
}

/* ══════════════════════════════════════════
   RELATED ARTICLES
══════════════════════════════════════════ */
.pm-related-section { margin-top: 2.5rem; }
.pm-related-section h3 { margin-bottom: 1rem; }

.pm-related-card {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    text-decoration: none;
    margin-bottom: 1rem;
    transition: opacity 0.2s;
}

.pm-related-card:hover { opacity: 0.75; }

.pm-related-img {
    flex-shrink: 0;
    width: 72px;
    height: 56px;
    border-radius: 8px;
    overflow: hidden;
    background: rgba(255,255,255,0.06);
}

.pm-related-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.pm-related-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #666;
    font-size: 1.3rem;
}

.pm-related-body { flex: 1; }

.pm-related-title {
    font-size: 0.85rem;
    font-weight: 600;
    line-height: 1.45;
    color: inherit;
    margin: 0 0 0.3rem;
}

.pm-related-date {
    font-size: 0.75rem;
    color: #888;
}

/* ══════════════════════════════════════════
   COPY TOAST
══════════════════════════════════════════ */
#copy-toast {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    background: #008140;
    color: #fff;
    padding: 0.65rem 1.25rem;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    box-shadow: 0 4px 20px rgba(0,129,64,0.35);
    z-index: 9999;
    opacity: 0;
    transform: translateY(12px);
    transition: opacity 0.3s, transform 0.3s;
    pointer-events: none;
}

#copy-toast.show {
    opacity: 1;
    transform: translateY(0);
}
</style>
@endpush

@section('content')

<div id="page-content" class="light-content" data-bgcolor="#202020">

    {{-- ══════════════════════════════════════════
         HERO SECTION
    ══════════════════════════════════════════ --}}
    <div id="hero">
        <div id="hero-styles">
            @php
                $heroImg = $pressMedia->image && file_exists(public_path($pressMedia->image))
                    ? asset($pressMedia->image)
                    : asset('frontend/images/bg/press-media-hero.jpg');
            @endphp
            <div id="hero-caption" class="parallax-onscroll text-align-center"
                 style="background-image: url('{{ $heroImg }}'); background-size: cover; background-position: center;">
                <div class="pm-hero-overlay"></div>
                <div class="inner">
                    @if($pressMedia->category)
                        <span class="pm-category-pill">
                            <i class="fa fa-tag"></i> {{ $pressMedia->category->name }}
                        </span>
                    @endif
                    <h1 class="hero-title pm-hero-title">{{ $pressMedia->title }}</h1>
                    <div class="pm-meta">
                        <span><i class="fa fa-calendar"></i> {{ $pressMedia->created_at->format('d F, Y') }}</span>
                        <span class="pm-meta-divider">·</span>
                        <span><i class="fa fa-clock-o"></i> {{ $pressMedia->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         MAIN CONTENT
    ══════════════════════════════════════════ --}}
    <div id="main-content" class="row_padding_top">
        <div id="main-page-content">
            <div class="portfolio news">
                <div class="white-section-container">
                    <div class="vc_row change-header-color row_padding_bottom">

                        {{-- ── Article Column ── --}}
                        <div class="two_third">

                            {{-- Back Button --}}
                            <a href="{{ route('press-media') }}" class="pm-back-btn">
                                <i class="fa fa-long-arrow-left"></i>
                                <span>Back to Press &amp; Media</span>
                            </a>

                            {{-- Featured Image --}}
                            @if($pressMedia->image)
                                @php
                                    $articleImg = file_exists(public_path($pressMedia->image))
                                        ? asset($pressMedia->image)
                                        : asset('placeholder.jpeg');
                                @endphp
                                <figure class="pm-featured-image has-animation has-scale-vertical" data-delay="100">
                                    <img src="{{ $articleImg }}" alt="{{ $pressMedia->title }}">
                                </figure>
                            @endif

                            {{-- Article Title --}}
                            <h1 class="pm-article-title">{{ $pressMedia->title }}</h1>

                            {{-- Meta Bar --}}
                            <div class="pm-meta-bar">
                                @if($pressMedia->category)
                                    <a href="{{ url('/press-media/category/' . \Str::slug($pressMedia->category->name)) }}"
                                       class="pm-badge">
                                        <i class="fa fa-tag"></i> {{ $pressMedia->category->name }}
                                    </a>
                                @endif
                                <span class="pm-date">
                                    <i class="fa fa-calendar"></i>
                                    {{ $pressMedia->created_at->format('d F, Y') }}
                                </span>
                            </div>

                            <hr class="pm-divider">

                            {{-- Description / Body --}}
                            <div class="pm-body">
                                {!! $pressMedia->description !!}
                            </div>

                            <hr class="pm-divider">

                            {{-- Share Row --}}
                            <div class="pm-share-row">
                                <span class="pm-share-label">Share this article:</span>
                                <div class="pm-share-btns">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                                       target="_blank" rel="noopener noreferrer"
                                       class="pm-share-btn pm-share-fb" title="Share on Facebook">
                                        <i class="fa fa-facebook"></i>
                                    </a>
                                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($pressMedia->title) }}"
                                       target="_blank" rel="noopener noreferrer"
                                       class="pm-share-btn pm-share-tw" title="Share on Twitter">
                                        <i class="fa fa-twitter"></i>
                                    </a>
                                    <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->url()) }}&title={{ urlencode($pressMedia->title) }}"
                                       target="_blank" rel="noopener noreferrer"
                                       class="pm-share-btn pm-share-li" title="Share on LinkedIn">
                                        <i class="fa fa-linkedin"></i>
                                    </a>
                                    <button class="pm-share-btn pm-share-copy"
                                            onclick="copyLink()" title="Copy Link">
                                        <i class="fa fa-link"></i>
                                    </button>
                                </div>
                            </div>

                        </div>
                        {{-- /.two_third --}}

                        {{-- ── Sidebar ── --}}
                        <div class="one_third last light-content">

                            {{-- Categories --}}
                            <h3>Categories</h3>
                            @forelse($categories as $cat)
                                <p>
                                    <a href="{{ url('/press-media/category/' . \Str::slug($cat->name)) }}"
                                       class="{{ $cat->id == $pressMedia->category_id ? 'pm-sidebar-active-cat' : '' }}">
                                        {{ $cat->name }}
                                    </a>
                                </p>
                                <hr class="white-line has-animation">
                            @empty
                                <p><a href="{{ url('/press-media/category/events') }}">Events</a></p>
                                <hr class="white-line has-animation">
                                <p><a href="{{ url('/press-media/category/new-project') }}">New Project</a></p>
                                <hr class="white-line has-animation">
                                <p><a href="{{ url('/press-media/category/csr') }}">CSR</a></p>
                                <hr class="white-line has-animation">
                            @endforelse

                            {{-- Related Articles --}}
                            @if(isset($related) && $related->count() > 0)
                                <div class="pm-related-section">
                                    <h3>Related Articles</h3>

                                    @foreach($related as $item)
                                        @php
                                            $relImg = $item->image && file_exists(public_path($item->image))
                                                ? asset($item->image)
                                                : null;
                                        @endphp
                                        <a href="{{ route('press-media-details', $item->id) }}"
                                           class="pm-related-card">
                                            <div class="pm-related-img">
                                                @if($relImg)
                                                    <img src="{{ $relImg }}" alt="{{ $item->title }}">
                                                @else
                                                    <div class="pm-related-placeholder">
                                                        <i class="fa fa-newspaper-o"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="pm-related-body">
                                                <p class="pm-related-title">
                                                    {{ \Str::limit($item->title, 55) }}
                                                </p>
                                                <span class="pm-related-date">
                                                    {{ $item->created_at->format('d M, Y') }}
                                                </span>
                                            </div>
                                        </a>

                                        @if(!$loop->last)
                                            <hr class="white-line has-animation">
                                        @endif
                                    @endforeach

                                </div>
                            @endif

                        </div>
                        {{-- /.one_third --}}

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>{{-- /#page-content --}}

{{-- Copy Toast --}}
<div id="copy-toast">
    <i class="fa fa-check" style="margin-right:0.5rem;"></i> Link copied!
</div>

@endsection

@push('scripts')
<script>
function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(function () {
        const toast = document.getElementById('copy-toast');
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 2500);
    }).catch(function () {
        // fallback for older browsers
        const el = document.createElement('textarea');
        el.value = window.location.href;
        document.body.appendChild(el);
        el.select();
        document.execCommand('copy');
        document.body.removeChild(el);
        const toast = document.getElementById('copy-toast');
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 2500);
    });
}
</script>
@endpush
