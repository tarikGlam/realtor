<div class="vc_row text-align-center row_padding_top row_padding_bottom dark-section small" data-bgcolor="{{ $settings['bg_color'] ?? '#202020' }}">
    <h2 class="has-mask">{{ $content['heading'] ?? 'Latest News' }}</h2>
    @if(!empty($content['subheading']))
        <p class="lead" style="color: {{ $settings['text_color'] ?? '#fff' }}">{{ $content['subheading'] }}</p>
    @endif
</div>

<div class="container py-5">
    <div class="row">
        @php
            $count = $content['count'] ?? 3;
            // Assuming PressMedia is the model for news
            $news = \App\Models\PressMedia::latest()->take($count)->get();
        @endphp

        @forelse($news as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    @if($item->thumbnail_image)
                        <img src="{{ asset($item->thumbnail_image) }}" class="card-img-top" alt="{{ $item->title }}" style="height: 200px; object-fit: cover;">
                    @else
                        <img src="{{ asset('placeholder.jpeg') }}" class="card-img-top" alt="Placeholder" style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body" style="background-color: {{ $settings['card_bg_color'] ?? '#fff' }}">
                        <p class="text-muted small mb-2">{{ $item->created_at->format('M d, Y') }}</p>
                        <h5 class="card-title"><a href="{{ url('/press-media/' . $item->id) }}" style="color: {{ $settings['text_color'] ?? '#333' }}; text-decoration: none;">{{ $item->title }}</a></h5>
                        <p class="card-text text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($item->description), 100) }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p>No news available.</p>
            </div>
        @endforelse
    </div>
    
    @if(!empty($content['button_text']) && !empty($content['button_url']))
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="{{ url($content['button_url']) }}" class="btn btn-outline-dark" style="border-radius: var(--button-radius);">{{ $content['button_text'] }}</a>
            </div>
        </div>
    @endif
</div>
