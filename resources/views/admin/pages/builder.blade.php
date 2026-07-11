@extends('layouts.admin')

@section('title', 'Page Builder: ' . $page->title)

@section('styles')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4 class="mb-sm-0 font-size-18">Page Builder: {{ $page->title }}</h4>
            <a href="{{ route('pages.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Pages</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <!-- Available Blocks -->
        <div class="col-md-3">
            <div class="card mb-3">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0">Add Block</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('pages.builder.store', $page->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Block Type</label>
                            <select name="type" class="form-select" required>
                                <option value="">-- Select --</option>
                                @foreach($availableBlocks as $type)
                                    <option value="{{ $type }}">{{ preg_replace('/(?<!^)([A-Z])/', ' $1', $type) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button class="btn btn-primary w-100"><i class="fas fa-plus"></i> Add Block</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Page Blocks Structure -->
        <div class="col-md-9">
            <div class="card">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Page Blocks</h5>
                    <button class="btn btn-sm btn-success" onclick="saveBlockOrder()">Save Order</button>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-4">Drag and drop blocks to reorder them. Click "Edit JSON" to modify their content.</p>
                    
                    <div id="blockSortable" class="list-group">
                        @forelse($page->blocks as $block)
                            <div class="list-group-item" data-id="{{ $block->id }}" style="margin-bottom: 10px; border: 1px solid #ddd; background: #fff;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-arrows-alt text-muted me-3" style="cursor: grab;"></i>
                                        <strong>{{ $block->name }}</strong> 
                                        <span class="badge bg-info ms-2">{{ $block->type }}</span>
                                        @if(!$block->is_active)
                                            <span class="badge bg-danger ms-2">Disabled</span>
                                        @endif
                                    </div>
                                    <div>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $block->id }}"><i class="fas fa-code"></i> Edit JSON</button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteBlock({{ $block->id }})"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-cubes mb-2" style="font-size:2rem;"></i>
                                <p>No blocks added to this page yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modals -->
@foreach($page->blocks as $block)
<div class="modal fade" id="editModal{{ $block->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('pages.builder.update', [$page->id, $block->id]) }}" method="POST" onsubmit="return validateJson(this)">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Block: {{ $block->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $block->is_active ? 'checked' : '' }}>
                        <label class="form-check-label">Block is Active</label>
                    </div>

                    <div class="mb-3">
                        <label>Content (JSON format)</label>
                        <p class="text-muted small mb-1">Make sure properties and strings use double quotes (").</p>
                        <textarea name="content" class="form-control text-monospace" rows="12" style="font-family: monospace;">{{ json_encode($block->content, JSON_PRETTY_PRINT) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Settings (JSON format - colors, paddings, etc)</label>
                        <textarea name="settings" class="form-control text-monospace" rows="5" style="font-family: monospace;">{{ json_encode($block->settings, JSON_PRETTY_PRINT) }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save JSON</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<form id="deleteForm" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection

@section('scripts')
<script>
    function validateJson(form) {
        try {
            const content = form.querySelector('[name="content"]').value;
            if(content.trim() !== '') JSON.parse(content);
            
            const settings = form.querySelector('[name="settings"]').value;
            if(settings.trim() !== '') JSON.parse(settings);
            
            return true;
        } catch (e) {
            alert("Invalid JSON format! Please fix the errors before saving.\n\nError: " + e.message);
            return false;
        }
    }

    new Sortable(document.getElementById('blockSortable'), {
        animation: 150,
        handle: '.fa-arrows-alt'
    });

    function deleteBlock(id) {
        if(confirm('Are you sure you want to remove this block from the page?')) {
            let form = document.getElementById('deleteForm');
            form.action = '/admin/pages/{{ $page->id }}/builder/' + id;
            form.submit();
        }
    }

    function saveBlockOrder() {
        let container = document.getElementById('blockSortable');
        let order = [];
        for (let i = 0; i < container.children.length; i++) {
            let id = container.children[i].getAttribute('data-id');
            if(id) order.push(id);
        }
        
        fetch('{{ route("pages.builder.reorder", $page->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ order: JSON.stringify(order) })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('Block order saved successfully!');
            }
        });
    }
</script>
@endsection
