@extends('admin.layouts.master')

@section('title', 'Projects')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="page-title-box mb-3 d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Projects</h4>
            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                <x-tabler-plus class="me-1" /> Add Project
            </a>
        </div>
    </div>
</div>

@if($projects->count() > 0)
<div class="row g-4">
    @foreach($projects as $project)
    <div class="col-md-6 col-lg-4">
        <div class="proj-card">
            <div class="proj-img-wrap">
                @if($project->featured_image)
                    <img src="{{ asset($project->featured_image) }}" alt="{{ $project->title }}">
                @else
                    <div class="proj-img-placeholder"><x-tabler-building /></div>
                @endif

                @if($project->is_featured)
                    <span class="proj-badge-featured"><x-tabler-star class="me-1" />Featured</span>
                @endif

                <span class="proj-status-badge proj-status-{{ $project->status }}">
                    {{ ucfirst($project->status) }}
                </span>

                <div class="proj-overlay-actions">
                    <a href="{{ route('projects.edit', $project->id) }}" class="soa-btn soa-edit" title="Edit">
                        <x-tabler-pencil />
                    </a>
                    <button class="soa-btn soa-delete" data-bs-toggle="modal" data-bs-target="#deleteProjectModal"
                        data-id="{{ $project->id }}" data-title="{{ $project->title }}" title="Delete">
                        <x-tabler-trash />
                    </button>
                </div>
            </div>

            <div class="proj-body">
                <h5 class="proj-title">{{ $project->title }}</h5>
                <div class="proj-meta">
                    @if($project->location)
                        <span><x-tabler-map-pin class="me-1" />{{ $project->location }}</span>
                    @endif
                    @if($project->type)
                        <span><x-tabler-tag class="me-1" />{{ $project->type }}</span>
                    @endif
                </div>
                <div class="proj-specs">
    @if($project->building_height)
        <span><x-tabler-building class="me-1" />{{ $project->building_height }}</span>
    @endif

    @if($project->number_of_units)
        <span><x-tabler-layers-difference class="me-1" />{{ $project->number_of_units }}</span>
    @endif

    @if($project->unit_per_floor)
        <span><x-tabler-layout-dashboard class="me-1" />{{ $project->unit_per_floor }}</span>
    @endif

    @if($project->bedroom_option)
        <span><x-tabler-bed class="me-1" />{{ $project->bedroom_option }}</span>
    @endif
</div>
                <div class="proj-amenity-count">
                    <x-tabler-list class="me-1" />
                    {{ $project->amenities_count }} amenities
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Pagination --}}
@if($projects->hasPages())
    <div class="mt-4 d-flex justify-content-center paginate">
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>
@endif

@else
<div class="empty-state">
    <x-tabler-building />
    <h4>No Projects Yet</h4>
    <p>Start by creating your first project.</p>
    <a href="{{ route('projects.create') }}" class="btn btn-primary">
        <x-tabler-plus /> Create First Project
    </a>
</div>
@endif


{{-- DELETE MODAL --}}
<div class="modal fade" id="deleteProjectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content admin-modal">
            <div class="modal-header" style="background:rgba(239,68,68,0.1); border-bottom-color:rgba(239,68,68,0.2);">
                <h5 class="modal-title" style="color:var(--danger)"><x-tabler-trash class="me-2" />Delete Project</h5>
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><x-tabler-x /></button>
            </div>
            <div class="modal-body text-center py-4">
                <x-tabler-alert-triangle class="mb-3" />
                <p class="mb-1">Delete <strong id="deleteProjectTitle"></strong>?</p>
                <small class="text-muted">All images, files and amenities will be permanently deleted.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteProjectForm" action="" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger"><x-tabler-trash class="me-1" />Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .proj-card { background: var(--surface); border: 2px solid var(--border); border-radius: 16px; overflow: hidden; transition: all 0.35s ease; box-shadow: 0 2px 12px rgba(15,90,158,0.07); }
    .proj-card:hover { transform: translateY(-6px); box-shadow: 0 16px 40px rgba(15,90,158,0.15); border-color: rgba(15,90,158,0.3); }
    .proj-img-wrap { position: relative; height: 210px; overflow: hidden; background: var(--surface-light); }
    .proj-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s; }
    .proj-card:hover .proj-img-wrap img { transform: scale(1.05); }
    .proj-img-placeholder { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: var(--text-muted); }
    .proj-badge-featured { position: absolute; top: 10px; left: 10px; background: linear-gradient(135deg,#f59e0b,#d97706); color: white; padding: 0.25rem 0.65rem; border-radius: 20px; font-size: 0.72rem; font-weight: 700; }
    .proj-status-badge { position: absolute; bottom: 10px; left: 10px; padding: 0.25rem 0.65rem; border-radius: 20px; font-size: 0.72rem; font-weight: 700; }
    .proj-status-upcoming  { background: rgba(245,158,11,0.85); color: white; }
    .proj-status-ongoing   { background: rgba(15,90,158,0.85); color: white; }
    .proj-status-completed { background: rgba(16,185,129,0.85); color: white; }
    .proj-overlay-actions { position: absolute; top: 10px; right: 10px; display: flex; flex-direction: column; gap: 8px; opacity: 0; transition: opacity 0.3s; z-index: 5; }
    .proj-card:hover .proj-overlay-actions { opacity: 1; }
    .soa-btn { width: 36px; height: 36px; border-radius: 50%; border: none; color: white; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 0.85rem; box-shadow: 0 2px 8px rgba(0,0,0,0.2); transition: transform 0.2s; text-decoration: none; }
    .soa-btn:hover { transform: scale(1.15); }
    .soa-edit { background: #007bff; }
    .soa-delete { background: #dc3545; }
    .proj-body { padding: 1.25rem; }
    .proj-title { font-size: 1rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .proj-meta { display: flex; gap: 1rem; flex-wrap: wrap; font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 0.5rem; }
    .proj-amenity-count { font-size: 0.8rem; color: var(--text-muted); }
    .empty-state { text-align: center; padding: 5rem 2rem; background: var(--surface); border: 2px dashed var(--border); border-radius: 16px; }
    .empty-state i { font-size: 3.5rem; color: var(--text-muted); margin-bottom: 1rem; display: block; }
    .empty-state h4 { color: var(--text-primary); margin-bottom: 0.5rem; }
    .empty-state p { color: var(--text-secondary); margin-bottom: 1.5rem; }
    /* Modal shared */
    .admin-modal { border: 2px solid var(--border); border-radius: 16px; overflow: hidden; box-shadow: 0 24px 60px rgba(15,90,158,0.2); }
    .admin-modal .modal-header { background: linear-gradient(90deg,rgba(15,90,158,0.08),transparent); border-bottom: 2px solid var(--border); padding: 1.25rem 1.5rem; }
    .admin-modal .modal-title { font-weight: 700; color: var(--text-primary); }
    .admin-modal .modal-body { padding: 1.5rem; }
    .admin-modal .modal-footer { border-top: 1px solid var(--divider); padding: 1rem 1.5rem; }
    .btn-close-modal { background: none; border: none; color: var(--text-muted); cursor: pointer; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; transition: all 0.2s; }
    .btn-close-modal:hover { background: rgba(239,68,68,0.1); color: var(--danger); }
    .proj-specs {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem 1rem;
    font-size: 0.75rem;
    color: var(--text-muted);
    margin-bottom: 0.5rem;
}

.proj-specs span {
    display: flex;
    align-items: center;
    gap: 4px;
}
</style>

@push('scripts')
<script>
$('#deleteProjectModal').on('show.bs.modal', function (e) {
    const btn = $(e.relatedTarget);
    $('#deleteProjectTitle').text(btn.data('title'));
    $('#deleteProjectForm').attr('action', '/admin/projects/' + btn.data('id'));
});
</script>
@endpush

@endsection
