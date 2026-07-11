@extends('admin.layouts.master')

@section('title', 'Image Gallery')

@section('content')

{{-- ==================== PAGE HEADER ==================== --}}
<div class="page-header">
    <div class="header-content">
        <h1><i class="fas fa-images me-2" style="color:var(--primary)"></i>Image Gallery</h1>
        <p>Manage and organize your image gallery</p>
    </div>
    <div class="d-flex gap-2 flex-wrap align-items-center">
        <button class="btn btn-danger d-none" id="bulkDeleteBtn" onclick="confirmBulkDelete()">
            <i class="fas fa-trash"></i> Delete Selected (<span id="selectedCount">0</span>)
        </button>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createGalleryModal">
            <i class="fas fa-plus"></i> Upload Images
        </button>
    </div>
</div>

{{-- ==================== ALERTS ==================== --}}
@if(session('success'))
    <div class="gallery-alert gallery-alert-success" id="successAlert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif
@if($errors->any())
    <div class="gallery-alert gallery-alert-danger" id="errorAlert">
        <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
    </div>
@endif

{{-- ==================== FILTER BAR ==================== --}}
<div class="filter-bar">
    <div class="filter-left">
        {{-- Status filter --}}
        <div class="filter-group">
            <i class="fas fa-filter"></i>
            <select class="filter-select" onchange="filterByStatus(this.value)">
                <option value="">All Status</option>
                <option value="active"   {{ request('status') == 'active'   ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        {{-- Select All --}}
        <label class="select-all-label">
            <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this)">
            Select All
        </label>
    </div>
    <div class="filter-right">
        <span class="image-count">
            <i class="fas fa-photo-film"></i>
            {{ $images->total() }} image{{ $images->total() != 1 ? 's' : '' }}
        </span>
    </div>
</div>

{{-- ==================== GALLERY GRID ==================== --}}
@if($images->count() > 0)

<form id="bulkDeleteForm" action="{{ route('gallery.bulk-delete') }}" method="POST">
    @csrf
    <div class="gallery-grid">
        @foreach($images as $image)
        <div class="gallery-item {{ $image->is_active ? '' : 'item-inactive' }}" data-id="{{ $image->id }}">

            {{-- Checkbox --}}
            <div class="gallery-checkbox">
                <input type="checkbox" name="ids[]" value="{{ $image->id }}"
                       class="item-checkbox" onchange="onCheckboxChange()">
            </div>

            {{-- Status Badge --}}
            <span class="status-pill {{ $image->is_active ? 'pill-active' : 'pill-inactive' }}">
                <i class="fas {{ $image->is_active ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                {{ $image->is_active ? 'Active' : 'Inactive' }}
            </span>

            {{-- Image --}}
            <div class="gallery-img-wrap">
                <img src="{{ $image->image_url }}"
                     alt="Gallery Image #{{ $image->id }}"
                     loading="lazy">

                {{-- Hover Overlay: View | Toggle | Delete --}}
                <div class="gallery-overlay">
                    {{-- View / Lightbox --}}
                    <button type="button"
                            class="overlay-btn btn-view"
                            onclick="openLightbox('{{ $image->image_url }}')"
                            title="View Full Size">
                        <i class="fas fa-expand-alt"></i>
                    </button>

                    {{-- Toggle Active / Inactive --}}
                    <form action="{{ route('gallery.toggle', $image->id) }}"
                          method="POST" class="d-inline">
                        @csrf @method('PATCH')
                        <button type="submit"
                                class="overlay-btn {{ $image->is_active ? 'btn-toggle-on' : 'btn-toggle-off' }}"
                                title="{{ $image->is_active ? 'Deactivate' : 'Activate' }}">
                            <i class="fas {{ $image->is_active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                        </button>
                    </form>

                    {{-- Delete --}}
                    <button type="button"
                            class="overlay-btn btn-delete"
                            onclick="openDeleteModal({{ $image->id }})"
                            title="Delete">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            </div>

        </div>
        @endforeach
    </div>
</form>

{{-- Pagination --}}
@if($images->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $images->links('pagination::bootstrap-5') }}
    </div>
@endif

@else
    <div class="gallery-empty">
        <i class="fas fa-images"></i>
        <h4>No Images Yet</h4>
        <p>Upload your first images to get started.</p>
        <button class="btn btn-primary btn-lg"
                data-bs-toggle="modal" data-bs-target="#createGalleryModal">
            <i class="fas fa-upload me-2"></i> Upload Images
        </button>
    </div>
@endif


{{-- ==================== UPLOAD MODAL ==================== --}}
<div class="modal fade" id="createGalleryModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content gallery-modal">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-cloud-upload-alt me-2"></i>Upload Images
                </h5>
                <button type="button" class="gm-close" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="{{ route('gallery.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="createGalleryForm">
                @csrf
                <div class="modal-body">

                    {{-- Drop Zone --}}
                    <div class="dropzone-area" id="dropZone">
                        <input type="file"
                               name="images[]"
                               id="galleryImages"
                               class="dropzone-input"
                               accept="image/*"
                               multiple
                               required>
                        <div class="dropzone-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <p class="dropzone-text">Drag & Drop images here</p>
                        <p class="dropzone-hint">
                            JPEG, PNG, GIF, WebP &bull; Max 4MB each &bull; Multiple files supported
                        </p>
                        <label for="galleryImages" class="dropzone-browse-btn">
                            <i class="fas fa-folder-open me-2"></i> Browse Files
                        </label>
                    </div>

                    {{-- Preview Grid --}}
                    <div class="upload-preview-grid" id="uploadPreviewGrid" style="display:none;"></div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit"
                            class="btn btn-primary"
                            id="uploadSubmitBtn"
                            disabled>
                        <i class="fas fa-upload me-1"></i>
                        Upload <span id="uploadCount"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- ==================== DELETE MODAL ==================== --}}
<div class="modal fade" id="deleteGalleryModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content gallery-modal">
            <div class="modal-header"
                 style="background:rgba(239,68,68,0.08);border-bottom-color:rgba(239,68,68,0.2);">
                <h5 class="modal-title" style="color:#ef4444">
                    <i class="fas fa-trash me-2"></i>Delete Image
                </h5>
                <button type="button" class="gm-close" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-exclamation-triangle fa-3x mb-3" style="color:#f59e0b"></i>
                <p class="mb-1">Are you sure you want to delete this image?</p>
                <small class="text-muted">This action cannot be undone.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteGalleryForm" action="" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


{{-- ==================== LIGHTBOX ==================== --}}
<div class="lightbox-overlay" id="lightboxOverlay" onclick="closeLightbox()">
    <div class="lightbox-inner" onclick="event.stopPropagation()">
        <button class="lightbox-close" onclick="closeLightbox()">
            <i class="fas fa-times"></i>
        </button>
        <img id="lightboxImg" src="" alt="">
    </div>
</div>


{{-- ==================== STYLES ==================== --}}
<style>
    /* ---- Filter Bar ---- */
    .filter-bar {
        display: flex; justify-content: space-between; align-items: center;
        background: var(--surface, #fff); border: 2px solid var(--border, #e5e7eb);
        border-radius: 14px; padding: 0.9rem 1.4rem; margin-bottom: 1.5rem;
        flex-wrap: wrap; gap: 0.75rem;
        box-shadow: 0 2px 10px rgba(15,90,158,0.05);
    }
    .filter-left  { display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; }
    .filter-right { display: flex; align-items: center; }
    .filter-group { display: flex; align-items: center; gap: 0.5rem; }
    .filter-group > i { color: var(--primary, #0f5a9e); }
    .filter-select {
        padding: 0.45rem 1rem; border: 2px solid var(--border, #e5e7eb);
        border-radius: 8px; font-size: 0.85rem; outline: none;
        background: var(--surface-light, #f8fafc); color: var(--text-primary, #1f2937);
        cursor: pointer; transition: border-color 0.2s;
    }
    .filter-select:focus { border-color: var(--primary, #0f5a9e); }
    .select-all-label {
        display: flex; align-items: center; gap: 0.4rem;
        font-size: 0.85rem; font-weight: 600;
        color: var(--text-secondary, #6b7280); cursor: pointer;
    }
    .select-all-label input { width: 16px; height: 16px; accent-color: #0f5a9e; cursor: pointer; }
    .image-count {
        font-size: 0.85rem; font-weight: 600;
        color: var(--text-secondary, #6b7280);
        display: flex; align-items: center; gap: 0.4rem;
    }
    .image-count i { color: var(--primary, #0f5a9e); }

    /* ---- Gallery Grid ---- */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1.1rem;
        margin-bottom: 1.5rem;
    }

    /* ---- Gallery Item ---- */
    .gallery-item {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        border: 2px solid var(--border, #e5e7eb);
        box-shadow: 0 2px 10px rgba(15,90,158,0.06);
        transition: all 0.3s ease;
        background: #f1f5f9;
    }
    .gallery-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 35px rgba(15,90,158,0.15);
        border-color: rgba(15,90,158,0.35);
    }
    .gallery-item.selected {
        border-color: #0f5a9e;
        box-shadow: 0 0 0 3px rgba(15,90,158,0.25);
    }
    /* Inactive items dimmed */
    .gallery-item.item-inactive { opacity: 0.65; }
    .gallery-item.item-inactive:hover { opacity: 1; }

    /* ---- Checkbox ---- */
    .gallery-checkbox {
        position: absolute; top: 9px; left: 9px; z-index: 20;
    }
    .gallery-checkbox input {
        width: 17px; height: 17px;
        accent-color: #0f5a9e; cursor: pointer;
        border-radius: 4px;
    }

    /* ---- Status Pill ---- */
    .status-pill {
        position: absolute; top: 9px; right: 9px; z-index: 20;
        display: inline-flex; align-items: center; gap: 0.3rem;
        padding: 0.22rem 0.6rem; border-radius: 20px;
        font-size: 0.68rem; font-weight: 700;
        backdrop-filter: blur(6px); pointer-events: none;
    }
    .pill-active   { background: rgba(16,185,129,0.88); color: #fff; }
    .pill-inactive { background: rgba(100,116,139,0.82); color: #fff; }

    /* ---- Image Wrap ---- */
    .gallery-img-wrap {
        position: relative;
        width: 100%;
        aspect-ratio: 1 / 1;
        overflow: hidden;
    }
    .gallery-img-wrap img {
        width: 100%; height: 100%;
        object-fit: cover; display: block;
        transition: transform 0.4s ease;
    }
    .gallery-item:hover .gallery-img-wrap img { transform: scale(1.07); }

    /* ---- Hover Overlay ---- */
    .gallery-overlay {
        position: absolute; inset: 0;
        background: rgba(0, 0, 0, 0.48);
        display: flex; align-items: center; justify-content: center; gap: 0.6rem;
        opacity: 0; transition: opacity 0.28s ease;
    }
    .gallery-item:hover .gallery-overlay { opacity: 1; }

    .overlay-btn {
        width: 40px; height: 40px; border-radius: 50%;
        border: none; color: #fff; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.95rem;
        box-shadow: 0 3px 10px rgba(0,0,0,0.3);
        transition: transform 0.2s, opacity 0.2s;
    }
    .overlay-btn:hover { transform: scale(1.15); }

    .btn-view       { background: rgba(16,185,129,0.92);  }
    .btn-toggle-on  { background: rgba(100,116,139,0.88); }  /* eye-slash — deactivate */
    .btn-toggle-off { background: rgba(59,130,246,0.88);  }  /* eye — activate */
    .btn-delete     { background: rgba(239,68,68,0.92);   }

    /* ---- Alerts ---- */
    .gallery-alert {
        display: flex; align-items: center; gap: 0.7rem;
        padding: 0.9rem 1.25rem; border-radius: 10px;
        margin-bottom: 1.25rem; font-weight: 600; font-size: 0.9rem;
    }
    .gallery-alert-success {
        background: rgba(16,185,129,0.1); color: #065f46;
        border-left: 4px solid #10b981;
    }
    .gallery-alert-danger {
        background: rgba(239,68,68,0.08); color: #7f1d1d;
        border-left: 4px solid #ef4444;
    }

    /* ---- Empty State ---- */
    .gallery-empty {
        text-align: center; padding: 5rem 2rem;
        background: var(--surface, #fff);
        border: 2px dashed var(--border, #e5e7eb);
        border-radius: 16px;
    }
    .gallery-empty i  { font-size: 4rem; color: #d1d5db; margin-bottom: 1rem; display: block; }
    .gallery-empty h4 { color: var(--text-primary, #1f2937); margin-bottom: 0.4rem; }
    .gallery-empty p  { color: var(--text-secondary, #6b7280); margin-bottom: 1.5rem; }

    /* ---- Gallery Modal ---- */
    .gallery-modal {
        border: 2px solid var(--border, #e5e7eb);
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 24px 60px rgba(15,90,158,0.18);
    }
    .gallery-modal .modal-header {
        background: linear-gradient(90deg, rgba(15,90,158,0.08), transparent);
        border-bottom: 2px solid var(--border, #e5e7eb);
        padding: 1.2rem 1.5rem;
    }
    .gallery-modal .modal-title { font-weight: 700; color: var(--text-primary, #1f2937); }
    .gallery-modal .modal-body  { padding: 1.5rem; }
    .gallery-modal .modal-footer { border-top: 1px solid #e5e7eb; padding: 1rem 1.5rem; }
    .gm-close {
        background: none; border: none; cursor: pointer;
        width: 32px; height: 32px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        color: #9ca3af; transition: all 0.2s;
    }
    .gm-close:hover { background: rgba(239,68,68,0.1); color: #ef4444; }

    /* ---- Drop Zone ---- */
    .dropzone-area {
        position: relative;
        border: 2px dashed #0f5a9e; border-radius: 14px;
        padding: 3rem 1.5rem; text-align: center;
        background: rgba(15,90,158,0.03);
        transition: all 0.25s ease; cursor: pointer;
    }
    .dropzone-area.dragover {
        background: rgba(15,90,158,0.09); border-color: #3b82f6;
    }
    .dropzone-input {
        position: absolute; inset: 0; opacity: 0;
        cursor: pointer; width: 100%; height: 100%;
    }
    .dropzone-icon {
        font-size: 3.5rem; color: #0f5a9e;
        margin-bottom: 1rem; line-height: 1;
    }
    .dropzone-text  { font-size: 1.05rem; font-weight: 700; color: #1f2937; margin-bottom: 0.35rem; }
    .dropzone-hint  { font-size: 0.82rem; color: #6b7280; margin-bottom: 1.2rem; }
    .dropzone-browse-btn {
        display: inline-flex; align-items: center;
        padding: 0.65rem 1.6rem;
        background: linear-gradient(135deg, #0f5a9e, #3b82f6);
        color: white; border-radius: 9px; font-weight: 600; font-size: 0.9rem;
        cursor: pointer; transition: all 0.2s; border: none;
        position: relative; z-index: 2;
        box-shadow: 0 4px 14px rgba(15,90,158,0.3);
    }
    .dropzone-browse-btn:hover { opacity: 0.88; transform: translateY(-2px); }

    /* ---- Upload Preview Grid ---- */
    .upload-preview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
        gap: 0.65rem;
        margin-top: 1.1rem;
    }
    .preview-thumb {
        position: relative; border-radius: 10px; overflow: hidden;
        aspect-ratio: 1; border: 2px solid #e5e7eb;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .preview-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .preview-thumb .thumb-name {
        position: absolute; bottom: 0; left: 0; right: 0;
        background: rgba(0,0,0,0.55); color: white;
        font-size: 0.62rem; padding: 3px 5px;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }

    /* ---- Lightbox ---- */
    .lightbox-overlay {
        display: none; position: fixed; inset: 0; z-index: 99999;
        background: rgba(0,0,0,0.92);
        align-items: center; justify-content: center;
    }
    .lightbox-overlay.open { display: flex; }
    .lightbox-inner {
        position: relative;
        max-width: 92vw; max-height: 92vh;
        display: flex; align-items: center; justify-content: center;
    }
    .lightbox-inner img {
        max-width: 92vw; max-height: 88vh;
        object-fit: contain; border-radius: 10px;
        box-shadow: 0 24px 70px rgba(0,0,0,0.6);
    }
    .lightbox-close {
        position: absolute; top: -44px; right: 0;
        background: rgba(255,255,255,0.12); border: none; color: white;
        width: 38px; height: 38px; border-radius: 50%; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem; transition: background 0.2s;
    }
    .lightbox-close:hover { background: rgba(239,68,68,0.75); }

    /* ---- Responsive ---- */
    @media (max-width: 768px) {
        .gallery-grid { grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 0.85rem; }
        .filter-bar   { flex-direction: column; align-items: flex-start; }
    }
    @media (max-width: 480px) {
        .gallery-grid { grid-template-columns: repeat(2, 1fr); }
    }
    /* ── Pagination Fix ── */
nav[aria-label="Pagination"] { width: 100%; }
nav[aria-label="Pagination"] > div:first-child { display: none !important; } /* "Showing X to Y" text লুকাও */

.pagination {
    display: flex !important;
    flex-direction: row !important;
    align-items: center;
    justify-content: center;
    gap: 0.3rem;
    flex-wrap: wrap;
}
.pagination .page-item { display: flex; }
.pagination .page-item .page-link {
    width: 36px; height: 36px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 8px !important;
    border: 2px solid #e5e7eb;
    color: #1f2937; font-size: 0.85rem; font-weight: 600;
    background: #fff; transition: all 0.2s;
    padding: 0; line-height: 1;
}
.pagination .page-item .page-link svg {
    width: 14px; height: 14px;
}
.pagination .page-item.active .page-link {
    background: #0f5a9e; border-color: #0f5a9e; color: #fff;
}
.pagination .page-item.disabled .page-link { opacity: 0.4; cursor: not-allowed; }
.pagination .page-item .page-link:hover:not(.active) {
    background: rgba(15,90,158,0.08); border-color: #0f5a9e; color: #0f5a9e;
}
</style>


{{-- ==================== SCRIPTS ==================== --}}
@push('scripts')
<script>
$(document).ready(function () {

    // ── Auto-hide alerts ──────────────────────────────────
    setTimeout(() => {
        ['#successAlert', '#errorAlert'].forEach(id => {
            const el = document.querySelector(id);
            if (!el) return;
            el.style.transition = 'opacity 0.5s';
            el.style.opacity    = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);

    // ── Drag & Drop ───────────────────────────────────────
    const dropZone = document.getElementById('dropZone');
    if (dropZone) {
        dropZone.addEventListener('dragover', e => {
            e.preventDefault();
            dropZone.classList.add('dragover');
        });
        dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
        dropZone.addEventListener('drop', e => {
            e.preventDefault();
            dropZone.classList.remove('dragover');
            const files = e.dataTransfer?.files;
            if (files?.length) {
                document.getElementById('galleryImages').files = files;
                handleFilePreview(files);
            }
        });
    }

    // ── File input → preview ──────────────────────────────
    $('#galleryImages').on('change', function () {
        handleFilePreview(this.files);
    });

    // ── Status filter ─────────────────────────────────────
    window.filterByStatus = function (val) {
        const url = new URL(window.location.href);
        val ? url.searchParams.set('status', val) : url.searchParams.delete('status');
        window.location.href = url.toString();
    };

    // ── Create modal: reset on close ──────────────────────
    $('#createGalleryModal').on('hidden.bs.modal', function () {
        document.getElementById('createGalleryForm').reset();
        const grid = document.getElementById('uploadPreviewGrid');
        grid.innerHTML     = '';
        grid.style.display = 'none';
        document.getElementById('uploadSubmitBtn').disabled  = true;
        document.getElementById('uploadCount').textContent   = '';
    });

});

// ── File Preview ─────────────────────────────────────────
function handleFilePreview(files) {
    if (!files || files.length === 0) return;

    const grid = document.getElementById('uploadPreviewGrid');
    const btn  = document.getElementById('uploadSubmitBtn');
    const cnt  = document.getElementById('uploadCount');

    grid.innerHTML     = '';
    grid.style.display = 'grid';

    Array.from(files).forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
            const thumb = document.createElement('div');
            thumb.className  = 'preview-thumb';
            thumb.innerHTML  = `
                <img src="${e.target.result}" alt="${file.name}">
                <span class="thumb-name">${file.name}</span>
            `;
            grid.appendChild(thumb);
        };
        reader.readAsDataURL(file);
    });

    btn.disabled        = false;
    cnt.textContent     = `(${files.length})`;
}

// ── Delete Modal ─────────────────────────────────────────
function openDeleteModal(id) {
    document.getElementById('deleteGalleryForm').action = '/admin/gallery/' + id;
    new bootstrap.Modal(document.getElementById('deleteGalleryModal')).show();
}

// ── Lightbox ─────────────────────────────────────────────
function openLightbox(src) {
    document.getElementById('lightboxImg').src = src;
    document.getElementById('lightboxOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    document.getElementById('lightboxOverlay').classList.remove('open');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeLightbox();
});

// ── Checkbox / Bulk ──────────────────────────────────────
function onCheckboxChange() {
    const checked   = document.querySelectorAll('.item-checkbox:checked');
    const all       = document.querySelectorAll('.item-checkbox');
    const btn       = document.getElementById('bulkDeleteBtn');
    const cnt       = document.getElementById('selectedCount');
    const selectAll = document.getElementById('selectAllCheckbox');

    cnt.textContent = checked.length;
    btn.classList.toggle('d-none', checked.length === 0);

    document.querySelectorAll('.gallery-item').forEach(item => {
        const cb = item.querySelector('.item-checkbox');
        item.classList.toggle('selected', cb?.checked ?? false);
    });

    selectAll.indeterminate = checked.length > 0 && checked.length < all.length;
    selectAll.checked       = all.length > 0 && checked.length === all.length;
}

function toggleSelectAll(checkbox) {
    document.querySelectorAll('.item-checkbox').forEach(cb => {
        cb.checked = checkbox.checked;
    });
    onCheckboxChange();
}

function confirmBulkDelete() {
    const checked = document.querySelectorAll('.item-checkbox:checked');
    if (!checked.length) return;
    if (confirm(`Delete ${checked.length} selected image(s)? This cannot be undone.`)) {
        document.getElementById('bulkDeleteForm').submit();
    }
}
</script>
@endpush

@endsection
