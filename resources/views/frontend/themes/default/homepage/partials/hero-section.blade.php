<div style="position: relative;">
            {{-- ==================== HERO SLIDER (WebGL) ==================== --}}
            <div id="showcase-slider-webgl-holder" class="disable-drag"
                data-pattern-img="{{ asset('frontend/images/displacement/1.jpg') }}">
                <div id="slider-webgl" class="swiper-container">
                    <div id="trigger-slides" class="swiper-wrapper">

                        @forelse($sliders as $index => $slider)
                            <div class="swiper-slide">
                                <div class="slide-wrap {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}">
                                </div>
                                <div class="outer" data-swiper-parallax="0" data-swiper-parallax-opacity="0.1">
                                    <div class="inner">
                                        <div class="slide-title-wrapper">
                                            <div class="slide-title" data-fill-img="{{ $slider->image_url }}">
                                                <span>‎</span>
                                            </div>
                                        </div>
                                        <div class="subtitle" data-swiper-parallax-opacity="0">
                                            <span>‎</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            {{-- Fallback: no sliders uploaded yet --}}
                            <div class="swiper-slide">
                                <div class="slide-wrap active" data-slide="0"></div>
                                <div class="outer" data-swiper-parallax="0" data-swiper-parallax-opacity="0.1">
                                    <div class="inner">
                                        <div class="slide-title-wrapper">
                                            <div class="slide-title" data-fill-img="{{ asset('images/placeholder.png') }}">
                                                <span>‎</span>
                                            </div>
                                        </div>
                                        <div class="subtitle" data-swiper-parallax-opacity="0">
                                            <span>‎</span>
                                        </div>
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
                        <img class="slide-img" src="{{ $slider->image_url }}" alt="Slide {{ $index + 1 }}">
                    </div>
                @empty
                    <div class="slider-img" data-slide="0">
                        <img class="slide-img" src="{{ asset('images/placeholder.png') }}" alt="Slide">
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
