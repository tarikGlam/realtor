<section class="amenities-block py-5" style="background-color: {{ $settings['bg_color'] ?? '#ffffff' }};">
    <div class="container">
        @if(!empty($content['heading']))
        <div class="row mb-5 text-center">
            <div class="col-12">
                <h2 style="color: {{ $settings['text_color'] ?? '#333' }}">{{ $content['heading'] }}</h2>
                @if(!empty($content['subheading']))
                    <p class="lead text-muted">{{ $content['subheading'] }}</p>
                @endif
            </div>
        </div>
        @endif

        <div class="row">
            @php
                $amenities = $content['amenities'] ?? [];
            @endphp
            @forelse($amenities as $amenity)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0" style="background-color: {{ $settings['card_bg_color'] ?? '#fff' }};">
                        <div class="card-body text-center">
                            @if(!empty($amenity['image_id']))
                                <img src="{{ media_url($amenity['image_id']) }}" alt="{{ $amenity['title'] ?? '' }}" class="img-fluid mb-3" style="max-height: 64px;">
                            @elseif(!empty($amenity['icon']))
                                <i class="{{ $amenity['icon'] }} fa-3x mb-3" style="color: var(--primary-color);"></i>
                            @endif
                            <h4 class="card-title" style="color: {{ $settings['text_color'] ?? '#333' }}">{{ $amenity['title'] ?? '' }}</h4>
                            <p class="card-text text-muted">{{ $amenity['description'] ?? '' }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center"><p>No amenities configured.</p></div>
            @endforelse
        </div>
    </div>
</section>
