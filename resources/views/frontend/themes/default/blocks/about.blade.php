<section class="page-content py-5" style="background-color: {{ $settings['bg_color'] ?? '#ffffff' }};">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    @if(!empty($content['heading']))
                        <h2 class="display-5 fw-bold" style="color: {{ $settings['text_color'] ?? '#333' }};">
                            {{ $content['heading'] }}
                        </h2>
                    @endif
                    @if(!empty($content['subheading']))
                        <p class="lead text-muted">{{ $content['subheading'] }}</p>
                    @endif
                </div>

                <div class="row align-items-center">
                    @if(!empty($content['image_id']))
                        <div class="col-md-6 mb-4 mb-md-0">
                            <img src="{{ media_url($content['image_id']) }}" class="img-fluid rounded shadow" alt="About Us">
                        </div>
                    @endif
                    
                    <div class="col-md-{{ empty($content['image_id']) ? '12' : '6' }}">
                        <div style="font-family: 'Inter', sans-serif; line-height: 1.8; color: {{ $settings['text_color'] ?? '#4b5563' }};">
                            {!! $content['description'] ?? '' !!}
                        </div>
                        
                        @if(!empty($content['button_text']) && !empty($content['button_url']))
                            <div class="mt-4">
                                <a href="{{ url($content['button_url']) }}" class="btn btn-primary" style="background-color: var(--primary-color); border-color: var(--primary-color);">
                                    {{ $content['button_text'] }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
