<section class="testimonials-block py-5" style="background-color: {{ $settings['bg_color'] ?? '#f8f9fa' }};">
    <div class="container">
        @if(!empty($content['heading']))
        <div class="row mb-5 text-center">
            <div class="col-12">
                <h2 style="color: {{ $settings['text_color'] ?? '#333' }}">{{ $content['heading'] }}</h2>
            </div>
        </div>
        @endif

        <div class="row justify-content-center">
            @php
                $testimonials = $content['testimonials'] ?? [];
            @endphp
            @forelse($testimonials as $testimonial)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0" style="background-color: {{ $settings['card_bg_color'] ?? '#fff' }};">
                        <div class="card-body">
                            <i class="fa fa-quote-left fa-2x mb-3 text-muted" style="opacity: 0.2;"></i>
                            <p class="card-text font-italic text-muted">"{{ $testimonial['quote'] ?? '' }}"</p>
                            <div class="d-flex align-items-center mt-4">
                                @if(!empty($testimonial['image_id']))
                                    <img src="{{ media_url($testimonial['image_id']) }}" alt="{{ $testimonial['name'] ?? '' }}" class="rounded-circle mr-3" style="width: 50px; height: 50px; object-fit: cover;">
                                @endif
                                <div>
                                    <h5 class="mb-0" style="color: {{ $settings['text_color'] ?? '#333' }}">{{ $testimonial['name'] ?? '' }}</h5>
                                    <small class="text-muted">{{ $testimonial['designation'] ?? '' }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center"><p>No testimonials added yet.</p></div>
            @endforelse
        </div>
    </div>
</section>
