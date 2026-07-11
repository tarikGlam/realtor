<div class="hide-on-mobile">
            <div class="vc_row text-align-center row_padding_top dark-section small" data-bgcolor="#202020">
                <h2 class="has-mask">An array of diverse projects</h2>
            </div>
        </div>

        <div class="vc_row row_padding_top row_padding_bottom dark-section hide-on-mobile" data-bgcolor="#202020">
            <div class="scroll">
                @forelse($galleryImages as $galleryImage)
                    <div class="scroll_item">
                        <img src="{{ $galleryImage->image_url }}" alt="{{ $galleryImage->title ?? 'Gallery' }}">
                    </div>
                @empty
                    {{-- Fallback: no gallery images yet --}}
                    <div class="scroll_item">
                        <img src="{{ asset('images/placeholder.png') }}" alt="Gallery">
                    </div>
                @endforelse
            </div>
        </div>
