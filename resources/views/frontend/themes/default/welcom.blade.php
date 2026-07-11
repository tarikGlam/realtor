@extends('frontend.themes.default.layouts.master')
@section('content')
<div id="content-scroll">
                    <div style="position: relative;">

                        {{-- ==================== HERO SLIDER (WebGL) ==================== --}}
                        <div id="showcase-slider-webgl-holder" class="disable-drag"
                            data-pattern-img="{{ asset('frontend/images/displacement/1.jpg') }}">
                            <div id="slider-webgl" class="swiper-container">
                                <div id="trigger-slides" class="swiper-wrapper">

                                    @forelse($sliders as $index => $slider)
                                        <div class="swiper-slide">
                                            <div class="slide-wrap {{ $index === 0 ? 'active' : '' }}"
                                                data-slide="{{ $index }}"></div>
                                            <div class="outer" data-swiper-parallax="0"
                                                data-swiper-parallax-opacity="0.1">
                                                <div class="inner">
                                                    <div class="slide-title-wrapper">
                                                        <div class="slide-title"
                                                            data-fill-img="{{ $slider->image_url }}">
                                                            <span>‎</span>
                                                        </div>
                                                    </div>
                                                    <div class="subtitle" data-swiper-parallax-opacity="0">
                                                        <span>‎</span></div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        {{-- Fallback: no sliders uploaded yet --}}
                                        <div class="swiper-slide">
                                            <div class="slide-wrap active" data-slide="0"></div>
                                            <div class="outer" data-swiper-parallax="0"
                                                data-swiper-parallax-opacity="0.1">
                                                <div class="inner">
                                                    <div class="slide-title-wrapper">
                                                        <div class="slide-title"
                                                            data-fill-img="{{ asset('images/placeholder.png') }}">
                                                            <span>‎</span>
                                                        </div>
                                                    </div>
                                                    <div class="subtitle" data-swiper-parallax-opacity="0">
                                                        <span>‎</span></div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforelse

                                </div>
                            </div>
                        </div>

                        {{-- Canvas slider (mirror of webgl slides) --}}
                        <div id="canvas-slider" class="canvas-slider">
                            @forelse($sliders as $index => $slider)
                                <div class="slider-img" data-slide="{{ $index }}">
                                    <img class="slide-img" src="{{ $slider->image_url }}"
                                        alt="Slide {{ $index + 1 }}">
                                </div>
                            @empty
                                <div class="slider-img" data-slide="0">
                                    <img class="slide-img" src="{{ asset('images/placeholder.png') }}"
                                        alt="Slide">
                                </div>
                            @endforelse
                        </div>

                        <footer class="hidden showcase-footer">
                            <div id="footer-container">
                                <div class="button-wrap left disable-drag swiper-prev">
                                    <div class="icon-wrap parallax-wrap">
                                        <div class="button-icon parallax-element"><i class="fa fa-angle-left"></i>
                                        </div>
                                    </div>
                                    <div class="button-text sticky left"><span data-hover="Prev Slide">Prev
                                            Slide</span></div>
                                </div>
                                <div class="swiper-pagination disable-drag"></div>
                                <div class="button-wrap right disable-drag swiper-next">
                                    <div class="icon-wrap parallax-wrap">
                                        <div class="button-icon parallax-element"><i class="fa fa-angle-right"></i>
                                        </div>
                                    </div>
                                    <div class="button-text sticky right"><span data-hover="Next Slide">Next
                                            Slide</span></div>
                                </div>
                            </div>
                        </footer>

                    </div>

                    {{-- ==================== GALLERY SCROLL STRIP ==================== --}}
                    <div class="hide-on-mobile">
                        <div class="vc_row text-align-center row_padding_top dark-section small"
                            data-bgcolor="#202020">
                            <h2 class="has-mask">An array of diverse projects</h2>
                        </div>
                    </div>

                    <div class="vc_row row_padding_top row_padding_bottom dark-section hide-on-mobile"
                        data-bgcolor="#202020">
                        <div class="scroll">
                            @forelse($galleryImages as $galleryImage)
                                <div class="scroll_item">
                                    <img src="{{ $galleryImage->image_url }}"
                                        alt="{{ $galleryImage->title ?? 'Gallery' }}">
                                </div>
                            @empty
                                {{-- Fallback: no gallery images yet --}}
                                <div class="scroll_item">
                                    <img src="{{ asset('images/placeholder.png') }}" alt="Gallery">
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- ==================== PROJECTS GRID ==================== --}}
                    <div class="vc_row text-align-center row_padding_top dark-section small" data-bgcolor="#202020">
                        <h2 class="has-mask">Reshaping the vertical landscape of Chattogram</h2>
                    </div>

                    <div id="main-content">
                        <div id="main-page-content">
                            <div class="vc_row text-align-center row_padding_top row_padding_bottom">
                                <div class="grid">

                                    @forelse($featuredProjects as $project)
                                        <a
                                            href="{{ url('/project/' . \Str::slug($project->title) . '/' . $project->id) }}">
                                            <div class="grid__item">
                                                <div class="grid__item-img"
                                                    style="background: url('{{ $project->featured_image ? asset($project->featured_image) : asset('images/placeholder.png') }}') 50% 50%; background-size: cover">
                                                </div>
                                                <div class="grid__item-details">
                                                    <h4>{{ $project->title }}</h4>
                                                    <span>{{ $project->location }}</span>
                                                </div>
                                            </div>
                                        </a>
                                    @empty
                                        <p style="color:#fff;text-align:center;padding:2rem;">No featured projects yet.
                                        </p>
                                    @endforelse

                                </div>
                                <hr>
                                <div class="button-box has-animation" data-delay="100">
                                    <a href="{{ url('/projects') }}" class="clapat-button-wrap parallax-wrap bigger">
                                        <div class="clapat-button parallax-element">
                                            <div class="button-border outline parallax-element-second">
                                                <input type="submit" class="send_message" value="All Projects">
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
@endsection
