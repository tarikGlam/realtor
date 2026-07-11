<section class="construction-updates-block py-5" style="background-color: {{ $settings['bg_color'] ?? '#ffffff' }};">
    <div class="container">
        @if(!empty($content['heading']))
        <div class="row mb-5 text-center">
            <div class="col-12">
                <h2 style="color: {{ $settings['text_color'] ?? '#333' }}">{{ $content['heading'] }}</h2>
            </div>
        </div>
        @endif

        <div class="row">
            @php
                $count = $content['count'] ?? 4;
                $updates = \App\Models\ProjectProgressUpdate::with('project')->latest()->take($count)->get();
            @endphp
            
            @forelse($updates as $update)
                <div class="col-md-3 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        @if($update->image)
                            <img src="{{ asset('storage/'.$update->image) }}" class="card-img-top" alt="Update Image" style="height: 150px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title text-primary" style="font-size: 1rem;">{{ $update->project->title ?? 'Project Update' }}</h5>
                            <h6 class="text-muted small">{{ \Carbon\Carbon::parse($update->update_date)->format('M d, Y') }} - {{ $update->progress_percent }}%</h6>
                            <p class="card-text small mt-2">{{ \Illuminate\Support\Str::limit($update->description, 80) }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center"><p>No construction updates found.</p></div>
            @endforelse
        </div>
    </div>
</section>
