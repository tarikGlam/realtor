@extends('layouts.admin')

@section('title', 'Edit Menu: ' . $menu->name)

@section('styles')
<style>
    .dd-list { list-style: none; padding-left: 0; }
    .dd-item { display: block; margin: 5px 0; padding: 0; }
    .dd-handle { display: block; height: 40px; margin: 5px 0; padding: 10px 15px; color: #333; text-decoration: none; font-weight: 600; border: 1px solid #ccc; background: #fafafa; border-radius: 3px; box-sizing: border-box; cursor: grab; }
    .dd-handle:hover { background: #fff; }
    .dd-item > button { display: none; } /* hide default nestable buttons for simplicity if using a library, but let's just do a basic styled list */
    .menu-item-actions { float: right; margin-top: -30px; margin-right: 10px; position: relative; z-index: 10; }
    
    /* We'll use a simple approach for UI here, ideally integrate SortableJS or Nestable2 in production */
</style>
<!-- Include SortableJS for nested drag and drop -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4 class="mb-sm-0 font-size-18">Edit Menu: {{ $menu->name }}</h4>
            <a href="{{ route('menus.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Menus</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <!-- Add Menu Items -->
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0">Add Custom Link</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('menus.items.store', $menu->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="custom">
                        <div class="mb-3">
                            <label>Link Text</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>URL</label>
                            <input type="text" name="url" class="form-control" placeholder="https://..." required>
                        </div>
                        <div class="mb-3">
                            <label>Target</label>
                            <select name="target" class="form-select">
                                <option value="_self">Same Window</option>
                                <option value="_blank">New Tab</option>
                            </select>
                        </div>
                        <button class="btn btn-primary w-100">Add to Menu</button>
                    </form>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0">Add Page</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('menus.items.store', $menu->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="page">
                        <div class="mb-3">
                            <label>Select Page</label>
                            <select name="url" class="form-select" id="pageSelect" onchange="document.getElementById('pageTitle').value = this.options[this.selectedIndex].text" required>
                                <option value="">-- Select --</option>
                                @foreach($pages as $page)
                                    <option value="/{{ $page->slug }}">{{ $page->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="hidden" name="title" id="pageTitle">
                        <button class="btn btn-primary w-100">Add to Menu</button>
                    </form>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0">Add Project</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('menus.items.store', $menu->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="project">
                        <div class="mb-3">
                            <label>Select Project</label>
                            <select name="url" class="form-select" id="projectSelect" onchange="document.getElementById('projectTitle').value = this.options[this.selectedIndex].text" required>
                                <option value="">-- Select --</option>
                                @foreach($projects as $project)
                                    <option value="/project/{{ $project->slug }}/{{ $project->id }}">{{ $project->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="hidden" name="title" id="projectTitle">
                        <button class="btn btn-primary w-100">Add to Menu</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Menu Structure -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Menu Structure</h5>
                    <button class="btn btn-sm btn-success" onclick="saveMenuTree()">Save Order</button>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-4">Drag and drop items to reorder them or create nested dropdowns (one level deep recommended).</p>
                    
                    <div id="nestedDemo" class="list-group col nested-sortable">
                        @include('admin.menus.partials.tree', ['items' => $menu->items])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection

@section('scripts')
<script>
    // Initialize Nested Sortable
    var nestedSortables = [].slice.call(document.querySelectorAll('.nested-sortable'));

    for (var i = 0; i < nestedSortables.length; i++) {
        new Sortable(nestedSortables[i], {
            group: 'nested',
            animation: 150,
            fallbackOnBody: true,
            swapThreshold: 0.65
        });
    }

    function deleteItem(id) {
        if(confirm('Are you sure?')) {
            let form = document.getElementById('deleteForm');
            form.action = '/admin/menus/items/' + id;
            form.submit();
        }
    }

    function saveMenuTree() {
        // Simple recursive function to extract Sortable DOM tree into JSON
        function buildTree(container) {
            let result = [];
            let children = container.children;
            for (let i = 0; i < children.length; i++) {
                let li = children[i];
                let id = li.getAttribute('data-id');
                if (id) {
                    let item = { id: id };
                    let sublist = li.querySelector('.nested-sortable');
                    if (sublist && sublist.children.length > 0) {
                        item.children = buildTree(sublist);
                    }
                    result.push(item);
                }
            }
            return result;
        }

        let tree = buildTree(document.getElementById('nestedDemo'));
        
        fetch('{{ route("menus.update_tree", $menu->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ tree: JSON.stringify(tree) })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('Menu order saved successfully!');
            }
        });
    }
</script>
@endsection
