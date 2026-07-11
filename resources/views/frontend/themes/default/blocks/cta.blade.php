<section class="cta-block py-5" style="background-color: var(--primary-color); color: #fff;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8 text-center text-md-left mb-4 mb-md-0">
                <h2 class="font-weight-bold" style="color: #fff;">{{ $content['heading'] ?? 'Ready to start your journey?' }}</h2>
                @if(!empty($content['subheading']))
                    <p class="lead mb-0" style="color: rgba(255,255,255,0.8);">{{ $content['subheading'] }}</p>
                @endif
            </div>
            <div class="col-md-4 text-center text-md-right">
                @if(!empty($content['button_text']) && !empty($content['button_url']))
                    <a href="{{ url($content['button_url']) }}" class="btn btn-light btn-lg px-5 font-weight-bold" style="border-radius: var(--button-radius); color: var(--primary-color);">
                        {{ $content['button_text'] }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
