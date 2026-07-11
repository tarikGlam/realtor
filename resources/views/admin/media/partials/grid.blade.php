@forelse($media as $m)
    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-4">
        <div class="card h-100 shadow-sm position-relative overflow-hidden" style="cursor: pointer;" onclick='openEditModal(@json($m))'>
            @if(str_starts_with($m->mime_type, 'image/'))
                <div style="height: 150px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                    <img src="{{ asset('storage/' . $m->path) }}" class="img-fluid" style="max-height: 100%; max-width: 100%; object-fit: contain;" alt="{{ $m->alt_text }}">
                </div>
            @else
                <div style="height: 150px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: #adb5bd;">
                    <i class="far fa-file-alt"></i>
                </div>
            @endif
            <div class="card-body p-2 text-center text-truncate" style="font-size: 12px;" title="{{ $m->original_name }}">
                {{ $m->title ?: $m->original_name }}
                <div class="text-muted small">{{ strtoupper(pathinfo($m->original_name, PATHINFO_EXTENSION)) }} • {{ round($m->size / 1024, 1) }} KB</div>
            </div>
        </div>
    </div>
@empty
    <div class="col-12 text-center py-5 text-muted">
        <i class="fas fa-folder-open mb-3" style="font-size: 3rem;"></i>
        <h5>No media found</h5>
        <p>Try adjusting your search or upload new files.</p>
    </div>
@endforelse
