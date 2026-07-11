@foreach($items as $item)
    <div class="list-group-item nested-1" data-id="{{ $item->id }}" style="margin-bottom: 5px; border: 1px solid #ddd; background: #fafafa;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-arrows-alt text-muted me-2" style="cursor: grab;"></i>
                <strong>{{ $item->title }}</strong>
                <span class="badge bg-secondary ms-2">{{ ucfirst($item->type) }}</span>
                <small class="text-muted ms-2 d-block">{{ $item->url }}</small>
            </div>
            <div>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteItem({{ $item->id }})"><i class="fas fa-trash"></i></button>
            </div>
        </div>
        
        <div class="list-group nested-sortable mt-2" style="min-height: 10px;">
            @if($item->children->count() > 0)
                @include('admin.menus.partials.tree', ['items' => $item->children])
            @endif
        </div>
    </div>
@endforeach
