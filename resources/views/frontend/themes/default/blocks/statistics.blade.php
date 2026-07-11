<section class="statistics-block py-5" style="background-color: {{ $settings['bg_color'] ?? '#f8f9fa' }};">
    <div class="container">
        @if(!empty($content['heading']))
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 style="color: {{ $settings['text_color'] ?? '#333' }}">{{ $content['heading'] }}</h2>
            </div>
        </div>
        @endif
        
        <div class="row text-center">
            @php
                $stats = $content['stats'] ?? [];
            @endphp
            @forelse($stats as $stat)
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-item">
                    @if(!empty($stat['icon']))
                        <i class="{{ $stat['icon'] }} fa-3x mb-3" style="color: var(--primary-color);"></i>
                    @endif
                    <h3 class="display-4 fw-bold" style="color: {{ $settings['text_color'] ?? '#333' }}">{{ $stat['number'] ?? '0' }}</h3>
                    <p class="text-muted text-uppercase fw-bold">{{ $stat['label'] ?? '' }}</p>
                </div>
            </div>
            @empty
            <div class="col-12"><p>No statistics added.</p></div>
            @endforelse
        </div>
    </div>
</section>
