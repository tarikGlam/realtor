@extends('admin.layouts.master')

@section('title', 'Amenities')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="page-title-box mb-3 d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Amenities</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createAmenityModal">
                <x-tabler-plus class="me-1" /> Add Amenity
            </button>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <x-tabler-circle-check class="me-2" />{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- ===== AMENITY TABLE ===== --}}
@if($amenities->count() > 0)
<div class="amenity-table-card">
    <div class="amenity-table-header">
        <div class="d-flex align-items-center gap-3">
            <span class="amenity-total-badge">{{ $amenities->total() }} Total</span>
            <input type="text" id="tableSearch" placeholder="Search amenities..."
                   class="table-search-input">
        </div>
    </div>

    <div class="table-responsive">
        <table class="amenity-table" id="amenityTable">
            <thead>
                <tr>
                    <th style="width:60px;">#</th>
                    <th style="width:80px;">Icon</th>
                    <th>Title</th>
                    <th style="width:160px;">Projects Using</th>
                    <th style="width:180px;">Created At</th>
                    <th style="width:140px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($amenities as $index => $amenity)
                <tr class="amenity-row" data-title="{{ strtolower($amenity->title) }}">
                    <td><span class="row-num">{{ $amenities->firstItem() + $index }}</span></td>
                    <td>
                        <div class="amenity-icon-cell">
                            @if($amenity->icon)
                                <img src="{{ asset($amenity->icon) }}" alt="{{ $amenity->title }}" class="amenity-icon-img">
                            @else
                                <div class="amenity-icon-placeholder"><x-tabler-star /></div>
                            @endif
                        </div>
                    </td>
                    <td><span class="amenity-name">{{ $amenity->title }}</span></td>
                    <td>
                        @php $projectCount = $amenity->projects->count(); @endphp
                        @if($projectCount > 0)
                            <span class="projects-badge projects-badge-active">
                                <x-tabler-building class="me-1" />{{ $projectCount }} Project{{ $projectCount > 1 ? 's' : '' }}
                            </span>
                        @else
                            <span class="projects-badge projects-badge-none">
                                <x-tabler-minus class="me-1" />Not used
                            </span>
                        @endif
                    </td>
                    <td>
                        <span class="date-text">
                            <x-tabler-clock class="me-1" />
                            {{ $amenity->created_at->format('d M Y') }}
                        </span>
                    </td>
                    <td>
                        <div class="action-btns">
                            <button class="action-btn action-btn-edit"
                                data-bs-toggle="modal" data-bs-target="#editAmenityModal"
                                data-id="{{ $amenity->id }}"
                                data-title="{{ $amenity->title }}"
                                data-description="{{ $amenity->description }}"
                                data-icon="{{ $amenity->icon ? asset($amenity->icon) : '' }}"
                                title="Edit">
                                <x-tabler-pencil />
                            </button>
                            <button class="action-btn action-btn-delete"
                                data-bs-toggle="modal" data-bs-target="#deleteAmenityModal"
                                data-id="{{ $amenity->id }}"
                                data-title="{{ $amenity->title }}"
                                title="Delete">
                                <x-tabler-trash />
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($amenities->hasPages())
        <div class="mt-4 d-flex justify-content-center paginate table-pagination">
            {{ $amenities->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@else
<div class="empty-state">
    <x-tabler-layout-dashboard />
    <h4>No Amenities Yet</h4>
    <p>Create your first amenity template to use across projects.</p>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createAmenityModal">
        <x-tabler-plus class="me-1" /> Add First Amenity
    </button>
</div>
@endif


{{-- ==================== CREATE MODAL ==================== --}}
<div class="modal fade" id="createAmenityModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content admin-modal">
            <div class="modal-header">
                <h5 class="modal-title"><x-tabler-circle-plus class="me-2" />Add New Amenity</h5>
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><x-tabler-x /></button>
            </div>
            <form action="{{ route('amenities.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label-admin">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control-admin"
                               placeholder="e.g. Swimming Pool" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-admin">Short Description <small class="text-muted">(Optional)</small></label>
                        <textarea name="description" class="form-control-admin" rows="3" placeholder="Brief description of the amenity..."></textarea>
                    </div>
                    <div class="mb-1">
                        <label class="form-label-admin">Icon <small class="text-muted">(PNG only, max 512KB)</small></label>
                        <div class="icon-upload-wrap">
                            <input type="file" name="icon" id="createIconInput" class="file-input" accept=".png">
                            <label for="createIconInput" class="icon-upload-label">
                                <div class="icon-upload-preview" id="createIconPreview">
                                    <x-tabler-cloud-upload />
                                    <span>Click to upload PNG</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><x-tabler-device-floppy class="me-1" /> Save Amenity</button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- ==================== EDIT MODAL ==================== --}}
<div class="modal fade" id="editAmenityModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content admin-modal">
            <div class="modal-header">
                <h5 class="modal-title"><x-tabler-pencil class="me-2" />Edit Amenity</h5>
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><x-tabler-x /></button>
            </div>
            <form id="editAmenityForm" action="" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label-admin">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="editAmenityTitle" class="form-control-admin" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-admin">Short Description <small class="text-muted">(Optional)</small></label>
                        <textarea name="description" id="editAmenityDescription" class="form-control-admin" rows="3"></textarea>
                    </div>
                    <div class="mb-1">
                        <label class="form-label-admin">Icon <small class="text-muted">(Leave empty to keep current)</small></label>
                        <div class="icon-upload-wrap">
                            <input type="file" name="icon" id="editIconInput" class="file-input" accept=".png">
                            <label for="editIconInput" class="icon-upload-label">
                                <div class="icon-upload-preview" id="editIconPreview"></div>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><x-tabler-device-floppy class="me-1" /> Update Amenity</button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- ==================== DELETE MODAL ==================== --}}
<div class="modal fade" id="deleteAmenityModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content admin-modal">
            <div class="modal-header" style="background:rgba(239,68,68,0.08); border-bottom-color:rgba(239,68,68,0.2);">
                <h5 class="modal-title" style="color:var(--danger)">
                    <x-tabler-trash class="me-2" />Delete Amenity
                </h5>
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><x-tabler-x /></button>
            </div>
            <div class="modal-body text-center py-4">
                <x-tabler-alert-triangle class="mb-3" />
                <p class="mb-1">Are you sure you want to delete</p>
                <strong id="deleteAmenityTitle" style="color:var(--text-primary); font-size:1rem;"></strong>?
                <br><small class="text-muted mt-2 d-block">This will remove it from all projects.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteAmenityForm" action="" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"><x-tabler-trash class="me-1" /> Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>


{{-- ==================== STYLES ==================== --}}
<style>
    .amenity-table-card {
        background: var(--surface); border: 2px solid var(--border);
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 4px 20px rgba(15,90,158,0.07);
    }
    .amenity-table-header {
        padding: 1rem 1.5rem; border-bottom: 2px solid var(--border);
        background: linear-gradient(90deg, rgba(15,90,158,0.05), transparent);
        display: flex; align-items: center; justify-content: space-between;
    }
    .amenity-total-badge {
        background: rgba(15,90,158,0.12); color: var(--primary);
        padding: 0.3rem 0.85rem; border-radius: 20px;
        font-size: 0.8rem; font-weight: 700;
    }
    .table-search-input {
        padding: 0.5rem 1rem; border: 2px solid var(--border); border-radius: 10px;
        background: var(--surface-light); color: var(--text-primary);
        font-size: 0.85rem; outline: none; width: 220px; transition: all 0.2s;
    }
    .table-search-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(15,90,158,0.1); }

    .amenity-table { width: 100%; border-collapse: collapse; }
    .amenity-table thead tr { background: linear-gradient(135deg, rgba(15,58,94,0.06), rgba(26,77,122,0.03)); }
    .amenity-table thead th {
        padding: 1rem 1.25rem; font-size: 0.78rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.06em;
        color: var(--text-secondary); border-bottom: 2px solid var(--border); white-space: nowrap;
    }
    .amenity-table tbody tr { border-bottom: 1px solid var(--divider); transition: background 0.15s; }
    .amenity-table tbody tr:last-child { border-bottom: none; }
    .amenity-table tbody tr:hover { background: rgba(15,90,158,0.03); }
    .amenity-table td { padding: 1rem 1.25rem; vertical-align: middle; }

    .row-num {
        display: inline-flex; align-items: center; justify-content: center;
        width: 28px; height: 28px; border-radius: 8px;
        background: rgba(15,90,158,0.08); color: var(--text-secondary);
        font-size: 0.78rem; font-weight: 700;
    }
    .amenity-icon-cell { display: flex; align-items: center; justify-content: center; }
    .amenity-icon-img {
        width: 44px; height: 44px; object-fit: contain; border-radius: 10px;
        border: 2px solid var(--border); background: var(--surface-light); padding: 4px;
    }
    .amenity-icon-placeholder {
        width: 44px; height: 44px; border-radius: 10px;
        border: 2px dashed var(--border); background: var(--surface-light);
        display: flex; align-items: center; justify-content: center;
        color: var(--text-muted); font-size: 1rem;
    }
    .amenity-name { font-weight: 600; color: var(--text-primary); font-size: 0.92rem; }
    .projects-badge {
        display: inline-flex; align-items: center; padding: 0.3rem 0.75rem;
        border-radius: 20px; font-size: 0.78rem; font-weight: 600;
    }
    .projects-badge-active { background: rgba(16,185,129,0.12); color: #059669; border: 1px solid rgba(16,185,129,0.25); }
    .projects-badge-none { background: rgba(107,114,128,0.08); color: var(--text-muted); border: 1px solid var(--divider); }
    .date-text { font-size: 0.82rem; color: var(--text-secondary); }

    .action-btns { display: flex; gap: 0.4rem; }
    .action-btn {
        width: 32px; height: 32px; border-radius: 8px; border: none; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.8rem; transition: all 0.2s;
    }
    .action-btn-edit  { background: rgba(15,90,158,0.1); color: var(--primary); }
    .action-btn-edit:hover  { background: rgba(15,90,158,0.2); transform: scale(1.1); }
    .action-btn-delete { background: rgba(239,68,68,0.1); color: var(--danger); }
    .action-btn-delete:hover { background: rgba(239,68,68,0.2); transform: scale(1.1); }

    .table-pagination { padding: 1rem 1.5rem; border-top: 1px solid var(--divider); }

    .empty-state {
        text-align: center; padding: 5rem 2rem; background: var(--surface);
        border: 2px dashed var(--border); border-radius: 16px;
    }
    .empty-state i { font-size: 3.5rem; color: var(--text-muted); margin-bottom: 1rem; display: block; }
    .empty-state h4 { color: var(--text-primary); margin-bottom: 0.5rem; }
    .empty-state p { color: var(--text-secondary); margin-bottom: 1.5rem; }

    .admin-modal { border: 2px solid var(--border); border-radius: 16px; overflow: hidden; box-shadow: 0 24px 60px rgba(15,90,158,0.18); }
    .admin-modal .modal-header { background: linear-gradient(90deg, rgba(15,90,158,0.07), transparent); border-bottom: 2px solid var(--border); padding: 1.25rem 1.5rem; }
    .admin-modal .modal-title { font-weight: 700; color: var(--text-primary); }
    .admin-modal .modal-body  { padding: 1.5rem; }
    .admin-modal .modal-footer { border-top: 1px solid var(--divider); padding: 1rem 1.5rem; }

    .btn-close-modal {
        background: none; border: none; color: var(--text-muted); cursor: pointer;
        width: 32px; height: 32px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center; transition: all 0.2s;
    }
    .btn-close-modal:hover { background: rgba(239,68,68,0.1); color: var(--danger); }

    .form-label-admin { font-size: 0.84rem; font-weight: 600; color: var(--text-secondary); margin-bottom: 0.4rem; display: block; }
    .form-control-admin {
        width: 100%; padding: 0.65rem 1rem; border: 2px solid var(--border); border-radius: 10px;
        background: var(--surface-light); color: var(--text-primary);
        font-size: 0.9rem; transition: all 0.2s; outline: none; font-family: inherit;
    }
    .form-control-admin:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(15,90,158,0.12); background: white; }

    .file-input { display: none; }
    .icon-upload-label { display: block; cursor: pointer; }
    .icon-upload-preview {
        width: 100%; min-height: 110px; border: 2px dashed rgba(15,90,158,0.3);
        border-radius: 12px; background: rgba(15,90,158,0.04);
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        gap: 0.5rem; transition: all 0.2s; color: var(--text-secondary); font-size: 0.82rem;
    }
    .icon-upload-preview img { max-width: 80px; max-height: 80px; object-fit: contain; border-radius: 8px; }
    .icon-upload-label:hover .icon-upload-preview { border-color: var(--primary); background: rgba(15,90,158,0.08); }
    .amenity-row.hidden { display: none; }
</style>


{{-- ==================== SCRIPTS ==================== --}}
@push('scripts')
<script>
$(document).ready(function () {

    function setupIconPreview(inputId, previewId) {
        $('#' + inputId).on('change', function () {
            const file = this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = e => {
                $('#' + previewId).html(`<img src="${e.target.result}" alt="preview">`);
            };
            reader.readAsDataURL(file);
        });
    }
    setupIconPreview('createIconInput', 'createIconPreview');
    setupIconPreview('editIconInput',   'editIconPreview');

    // ✅ Edit Modal populate — #editAmenityForm action সঠিকভাবে set হচ্ছে
    $('#editAmenityModal').on('show.bs.modal', function (e) {
        const btn   = $(e.relatedTarget);
        const id    = btn.data('id');
        const title = btn.data('title');
        const icon  = btn.data('icon');
        const description = btn.data('description');

        $('#editAmenityTitle').val(title);
        $('#editAmenityDescription').val(description);
        $('#editAmenityForm').attr('action', '{{ url("admin/amenities") }}/' + id); // ✅ ঠিক

        const preview = $('#editIconPreview');
        if (icon) {
            preview.html(`<img src="${icon}" alt="current icon">`);
        } else {
            preview.html(`
                <x-tabler-cloud-upload />
                <span>Click to upload PNG</span>
            `);
        }
    });

    // ✅ Delete Modal populate
    $('#deleteAmenityModal').on('show.bs.modal', function (e) {
        const btn = $(e.relatedTarget);
        $('#deleteAmenityTitle').text(btn.data('title'));
        $('#deleteAmenityForm').attr('action', '{{ url("admin/amenities") }}/' + btn.data('id')); // ✅ ঠিক
    });

    // Live search
    $('#tableSearch').on('input', function () {
        const q = $(this).val().toLowerCase().trim();
        $('.amenity-row').each(function () {
            $(this).toggleClass('hidden', !$(this).data('title').includes(q));
        });
    });

});
</script>
@endpush

@endsection
