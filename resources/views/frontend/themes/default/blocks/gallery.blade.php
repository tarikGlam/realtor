@php
    $content = $content ?? ($block->content ?? []);
    $settings = $settings ?? ($block->settings ?? []);
    $title = $content['title'] ?? $content['heading'] ?? 'Gallery';
    $images = collect($content['images'] ?? [])->filter();

    if ($images->isEmpty()) {
        $images = \App\Models\GalleryImage::getActive()->take(6)->pluck('image');
    }
@endphp

<section class="dark-section-container" style="padding-top:80px; padding-bottom:80px; background-color: {{ $settings['bg_color'] ?? '#202020' }};">
    <div class="container">
        <h2 style="color: {{ $settings['text_color'] ?? '#ffffff' }}">{{ $title }}</h2>
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:18px; margin-top:28px;">
            @forelse($images as $image)
                <img src="{{ asset($image) }}" alt="{{ $title }}" loading="lazy" style="width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:12px;">
            @empty
                <p style="color: {{ $settings['text_color'] ?? '#ffffff' }}">No gallery images have been published yet.</p>
            @endforelse
        </div>
    </div>
</section>
