@extends('admin.layouts.master')

@section('title', 'Stories')

@section('content')

<div class="page-header">
    <div class="header-content">
        <h1><i class="fas fa-book-open me-2" style="color:var(--primary)"></i>Stories</h1>
        <p>Manage all stories and their categories</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#categoryModal">
            <i class="fas fa-tags"></i> Manage Categories
        </button>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createStoryModal">
            <i class="fas fa-plus"></i> Add Story
        </button>
    </div>
</div>

{{-- ===== STORIES GRID ===== --}}
@if($stories->count() > 0)
    <div class="row g-4">
        @foreach($stories as $story)
        <div class="col-md-6 col-lg-4">
            <div class="story-card">

                <script type="application/json" id="desc-{{ $story->id }}">
                    {!! json_encode($story->description) !!}
                </script>

                <div class="story-img-wrap">
                    @if($story->image)
                        <img src="{{ asset($story->image) }}" alt="{{ $story->title }}">
                    @else
                        <div class="story-img-placeholder">
                            <i class="fas fa-image fa-3x"></i>
                        </div>
                    @endif

                    <div class="story-overlay-actions">
                        <button class="soa-btn soa-edit" data-bs-toggle="modal" data-bs-target="#editStoryModal"
                            data-id="{{ $story->id }}"
                            data-title="{{ $story->title }}"
                            data-category="{{ $story->category_id }}"
                            data-image="{{ asset($story->image) }}"
                            title="Edit">
                            <i class="fas fa-pencil-alt"></i>
                        </button>
                        <button class="soa-btn soa-delete" data-bs-toggle="modal" data-bs-target="#deleteStoryModal"
                            data-id="{{ $story->id }}"
                            data-title="{{ $story->title }}"
                            title="Delete">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>

                    @if($story->category)
                        <span class="story-category-badge">{{ $story->category->name }}</span>
                    @endif
                </div>

                <div class="story-body">
                    <h5 class="story-title">{{ $story->title }}</h5>
                    <p class="story-desc">{!! Str::limit(strip_tags($story->description), 80) !!}</p>
                    <span class="story-date"><i class="fas fa-clock me-1"></i>{{ $story->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($stories->hasPages())
    <div class="mt-4 d-flex justify-content-center paginate table-pagination">
        {{ $stories->links('pagination::bootstrap-5') }}
    </div>
    @endif

@else
    <div class="empty-state">
        <i class="fas fa-book-open"></i>
        <h4>No Stories Yet</h4>
        <p>Start by creating your first story.</p>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createStoryModal">
            <i class="fas fa-plus"></i> Create First Story
        </button>
    </div>
@endif


{{-- ==================== CREATE STORY MODAL ==================== --}}
<div class="modal fade" id="createStoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content admin-modal">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Add New Story</h5>
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><i class="fas fa-times"></i></button>
            </div>
            <form action="{{ route('stories.store') }}" method="POST" enctype="multipart/form-data" id="createStoryForm">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-admin">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control-admin" placeholder="Story title..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-control-admin" required>
                                <option value="">— Select Category —</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label-admin">Description <span class="text-danger">*</span></label>
                            <textarea name="description" id="createDescription" class="form-control-admin" rows="4" placeholder="Story description..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label-admin">Image</label>
                            <div class="drop-zone" id="createDropZone">
                                <input type="file" name="image" id="createStoryImage" class="drop-zone__input" accept="image/*">
                                <div class="drop-zone__content" id="createDropContent">
                                    <i class="fas fa-cloud-upload-alt drop-zone__icon"></i>
                                    <p class="drop-zone__text">Drag & drop image here</p>
                                    <span class="drop-zone__sub">or <label for="createStoryImage" class="drop-zone__browse">browse file</label></span>
                                    <small class="drop-zone__hint">PNG, JPG, WEBP supported</small>
                                </div>
                                <div class="drop-zone__preview" id="createDropPreview" style="display:none;">
                                    <img id="createPreviewImg" src="" alt="Preview">
                                    <button type="button" class="drop-zone__remove" id="createRemoveImg" title="Remove image">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <div class="drop-zone__overlay">
                                        <i class="fas fa-exchange-alt me-1"></i> Click or drop to change
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Save Story</button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- ==================== EDIT STORY MODAL ==================== --}}
<div class="modal fade" id="editStoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content admin-modal">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Story</h5>
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><i class="fas fa-times"></i></button>
            </div>
            <form id="editStoryForm" action="" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-admin">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="editTitle" class="form-control-admin" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="editCategory" class="form-control-admin" required>
                                <option value="">— Select Category —</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label-admin">Description <span class="text-danger">*</span></label>
                            <textarea name="description" id="editDescription" class="form-control-admin" rows="4"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label-admin">Image <small class="text-muted">(Leave empty to keep current)</small></label>
                            <div class="drop-zone" id="editDropZone">
                                <input type="file" name="image" id="editStoryImage" class="drop-zone__input" accept="image/*">
                                <div class="drop-zone__content" id="editDropContent">
                                    <i class="fas fa-cloud-upload-alt drop-zone__icon"></i>
                                    <p class="drop-zone__text">Drag & drop image here</p>
                                    <span class="drop-zone__sub">or <label for="editStoryImage" class="drop-zone__browse">browse file</label></span>
                                    <small class="drop-zone__hint">PNG, JPG, WEBP supported</small>
                                </div>
                                <div class="drop-zone__preview" id="editDropPreview" style="display:none;">
                                    <img id="editPreviewImg" src="" alt="Preview">
                                    <button type="button" class="drop-zone__remove" id="editRemoveImg" title="Remove image">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <div class="drop-zone__overlay">
                                        <i class="fas fa-exchange-alt me-1"></i> Click or drop to change
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Update Story</button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- ==================== DELETE STORY MODAL ==================== --}}
<div class="modal fade" id="deleteStoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content admin-modal">
            <div class="modal-header" style="background: rgba(239,68,68,0.1); border-bottom-color: rgba(239,68,68,0.2);">
                <h5 class="modal-title" style="color:var(--danger)"><i class="fas fa-trash me-2"></i>Delete Story</h5>
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-exclamation-triangle fa-3x mb-3" style="color:var(--warning)"></i>
                <p class="mb-0">Are you sure you want to delete <strong id="deleteStoryTitle"></strong>?</p>
                <small class="text-muted">This action cannot be undone.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteStoryForm" action="" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-1"></i> Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>


{{-- ==================== CATEGORY MANAGE MODAL ==================== --}}
<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content admin-modal">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-tags me-2"></i>Story Categories</h5>
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('stories.categories.store') }}" method="POST" class="mb-4">
                    @csrf
                    <label class="form-label-admin">New Category</label>
                    <div class="d-flex gap-2">
                        <input type="text" name="name" class="form-control-admin flex-grow-1" placeholder="Category name..." required>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i></button>
                    </div>
                </form>

                <div class="cat-list">
                    @forelse($categories as $cat)
                    <div class="cat-item" id="cat-row-{{ $cat->id }}">
                        <div class="cat-view-mode">
                            <span class="cat-name"><i class="fas fa-tag me-2" style="color:var(--primary)"></i>{{ $cat->name }}</span>
                            <div class="cat-actions">
                                <button class="cat-btn cat-btn-edit" onclick="editCatRow({{ $cat->id }}, '{{ addslashes($cat->name) }}')">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                <button class="cat-btn cat-btn-delete" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal"
                                    data-id="{{ $cat->id }}" data-name="{{ $cat->name }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="cat-edit-mode" style="display:none;">
                            <div class="d-flex gap-2 align-items-center mt-2">
                                <input type="text" id="cat-input-{{ $cat->id }}"
                                    class="form-control-admin flex-grow-1"
                                    value="{{ $cat->name }}" required>
                                <button type="button" class="cat-btn"
                                    style="background:rgba(16,185,129,0.15); color:var(--success)"
                                    onclick="updateCategory({{ $cat->id }})">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button type="button" class="cat-btn"
                                    style="background:rgba(107,114,128,0.1); color:var(--text-muted)"
                                    onclick="cancelCatEdit({{ $cat->id }})">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-3 text-muted">
                        <i class="fas fa-inbox me-2"></i>No categories yet.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>


{{-- ==================== DELETE CATEGORY MODAL ==================== --}}
<div class="modal fade" id="deleteCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content admin-modal">
            <div class="modal-header" style="background: rgba(239,68,68,0.1); border-bottom-color: rgba(239,68,68,0.2);">
                <h5 class="modal-title" style="color:var(--danger)"><i class="fas fa-trash me-2"></i>Delete Category</h5>
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-exclamation-triangle fa-3x mb-3" style="color:var(--warning)"></i>
                <p class="mb-0">Delete category <strong id="deleteCatName"></strong>?</p>
                <small class="text-muted">Stories in this category may be affected.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteCategoryForm" action="" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-1"></i> Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>


{{-- ==================== STYLES ==================== --}}
<style>
    /* ---- Story Card ---- */
    .story-card {
        background: var(--surface);
        border: 2px solid var(--border);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.35s ease;
        box-shadow: 0 2px 12px rgba(15,90,158,0.07);
    }
    .story-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(15,90,158,0.15);
        border-color: rgba(15,90,158,0.3);
    }
    .story-img-wrap {
        position: relative; height: 210px;
        overflow: hidden; background: var(--surface-light);
    }
    .story-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
    .story-card:hover .story-img-wrap img { transform: scale(1.06); }
    .story-img-placeholder {
        width: 100%; height: 100%;
        display: flex; align-items: center; justify-content: center;
        color: var(--text-muted);
    }
    .story-overlay-actions {
        position: absolute; top: 10px; right: 10px;
        display: flex; flex-direction: column; gap: 8px;
        opacity: 0; transition: opacity 0.3s ease; z-index: 5;
    }
    .story-card:hover .story-overlay-actions { opacity: 1; }
    .soa-btn {
        width: 36px; height: 36px; border-radius: 50%;
        border: none; color: white;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: 0.85rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        transition: transform 0.2s;
    }
    .soa-btn:hover { transform: scale(1.15); }
    .soa-edit   { background: #007bff; }
    .soa-delete { background: #dc3545; }
    .story-category-badge {
        position: absolute; bottom: 10px; left: 10px;
        background: rgba(15,90,158,0.85); color: white;
        padding: 0.3rem 0.75rem; border-radius: 20px;
        font-size: 0.75rem; font-weight: 600;
        backdrop-filter: blur(4px);
    }
    .story-body { padding: 1.25rem; }
    .story-title {
        font-size: 1rem; font-weight: 700; color: var(--text-primary);
        margin-bottom: 0.5rem;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .story-desc { font-size: 0.82rem; color: var(--text-secondary); margin-bottom: 0.75rem; line-height: 1.5; }
    .story-date { font-size: 0.75rem; color: var(--text-muted); }

    /* ---- Empty State ---- */
    .empty-state {
        text-align: center; padding: 5rem 2rem;
        background: var(--surface); border: 2px dashed var(--border);
        border-radius: 16px;
    }
    .empty-state i { font-size: 3.5rem; color: var(--text-muted); margin-bottom: 1rem; display: block; }
    .empty-state h4 { color: var(--text-primary); margin-bottom: 0.5rem; }
    .empty-state p  { color: var(--text-secondary); margin-bottom: 1.5rem; }

    /* ---- Admin Modal ---- */
    .admin-modal { border: 2px solid var(--border); border-radius: 16px; overflow: hidden; box-shadow: 0 24px 60px rgba(15,90,158,0.2); }
    .admin-modal .modal-header { background: linear-gradient(90deg, rgba(15,90,158,0.08), transparent); border-bottom: 2px solid var(--border); padding: 1.25rem 1.5rem; }
    .admin-modal .modal-title  { font-weight: 700; color: var(--text-primary); }
    .admin-modal .modal-body   { padding: 1.5rem; }
    .admin-modal .modal-footer { border-top: 1px solid var(--divider); padding: 1rem 1.5rem; }
    .btn-close-modal {
        background: none; border: none; color: var(--text-muted); cursor: pointer;
        width: 32px; height: 32px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        transition: all 0.2s;
    }
    .btn-close-modal:hover { background: rgba(239,68,68,0.1); color: var(--danger); }

    /* ---- Form Controls ---- */
    .form-label-admin { font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); margin-bottom: 0.4rem; display: block; }
    .form-control-admin {
        width: 100%; padding: 0.65rem 1rem;
        border: 2px solid var(--border); border-radius: 10px;
        background: var(--surface-light); color: var(--text-primary);
        font-size: 0.9rem; transition: all 0.2s; outline: none; font-family: inherit;
    }
    .form-control-admin:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(15,90,158,0.12); background: white; }
    textarea.form-control-admin { resize: vertical; min-height: 100px; }

    /* ==================== DRAG & DROP ZONE ==================== */
    .drop-zone {
        position: relative;
        width: 100%;
        min-height: 165px;
        border: 2.5px dashed rgba(15,90,158,0.3);
        border-radius: 14px;
        background: rgba(15,90,158,0.025);
        transition: all 0.25s ease;
        overflow: hidden;
        cursor: pointer;
    }
    .drop-zone:hover {
        border-color: rgba(15,90,158,0.55);
        background: rgba(15,90,158,0.05);
    }
    .drop-zone.dragover {
        border-color: var(--primary, #0f5a9e);
        background: rgba(15,90,158,0.09);
        transform: scale(1.012);
        box-shadow: 0 0 0 4px rgba(15,90,158,0.13);
    }
    .drop-zone__input { display: none; }

    /* Drop zone content (empty state) */
    .drop-zone__content {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 165px;
        padding: 1.75rem 1.5rem;
        text-align: center;
        pointer-events: none;
        gap: 0.2rem;
    }
    .drop-zone__icon {
        font-size: 2.4rem;
        color: rgba(15,90,158,0.4);
        margin-bottom: 0.6rem;
        transition: all 0.25s;
    }
    .drop-zone.dragover .drop-zone__icon {
        color: var(--primary, #0f5a9e);
        transform: translateY(-5px) scale(1.12);
    }
    .drop-zone__text {
        font-size: 0.95rem; font-weight: 600;
        color: var(--text-secondary); margin: 0;
    }
    .drop-zone__sub {
        font-size: 0.82rem; color: var(--text-muted);
        pointer-events: all;
    }
    .drop-zone__browse {
        color: var(--primary, #0f5a9e);
        font-weight: 700; cursor: pointer;
        text-decoration: underline; text-underline-offset: 2px;
        transition: opacity 0.2s;
    }
    .drop-zone__browse:hover { opacity: 0.7; }
    .drop-zone__hint {
        font-size: 0.75rem; color: var(--text-muted);
        margin-top: 0.3rem; display: block;
    }

    /* Drop zone preview */
    .drop-zone__preview {
        position: relative;
        width: 100%;
        height: 210px;
    }
    .drop-zone__preview img {
        width: 100%; height: 100%;
        object-fit: cover; display: block;
    }
    /* Remove button */
    .drop-zone__remove {
        position: absolute; top: 9px; right: 9px;
        width: 32px; height: 32px; border-radius: 50%;
        border: none;
        background: rgba(220,53,69,0.92);
        color: white;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: 0.8rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.25);
        transition: transform 0.2s, background 0.2s;
        z-index: 10;
    }
    .drop-zone__remove:hover { background: #dc3545; transform: scale(1.12); }
    /* Hover overlay on preview */
    .drop-zone__overlay {
        position: absolute; bottom: 0; left: 0; right: 0;
        background: linear-gradient(transparent, rgba(0,0,0,0.55));
        color: white; font-size: 0.8rem; font-weight: 600;
        padding: 0.75rem 1rem 0.6rem;
        opacity: 0; transition: opacity 0.25s;
        pointer-events: none;
    }
    .drop-zone__preview:hover .drop-zone__overlay { opacity: 1; }

    /* ---- Category List ---- */
    .cat-list { display: flex; flex-direction: column; gap: 0.5rem; }
    .cat-item { background: var(--surface-light); border: 2px solid var(--border); border-radius: 10px; padding: 0.65rem 1rem; }
    .cat-view-mode { display: flex; align-items: center; justify-content: space-between; }
    .cat-name { font-weight: 600; color: var(--text-primary); font-size: 0.9rem; }
    .cat-actions { display: flex; gap: 0.4rem; }
    .cat-btn { width: 30px; height: 30px; border-radius: 8px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 0.78rem; transition: all 0.2s; }
    .cat-btn-edit   { background: rgba(15,90,158,0.1); color: var(--primary); }
    .cat-btn-edit:hover { background: rgba(15,90,158,0.2); }
    .cat-btn-delete { background: rgba(239,68,68,0.1); color: var(--danger); }
    .cat-btn-delete:hover { background: rgba(239,68,68,0.2); }

    /* ---- CKEditor ---- */
    .ck.ck-editor__main > .ck-editor__editable {
        min-height: 140px;
        border-radius: 0 0 10px 10px !important;
        border: 2px solid var(--border) !important; border-top: none !important;
        background: var(--surface-light, #f8fafc) !important;
        color: var(--text-primary, #1f2937) !important;
        font-family: inherit !important; font-size: 0.9rem !important;
        line-height: 1.7 !important; padding: 0.75rem 1rem !important;
    }
    .ck.ck-editor__main > .ck-editor__editable:focus,
    .ck.ck-editor__main > .ck-editor__editable.ck-focused {
        border-color: var(--primary, #0f5a9e) !important;
        box-shadow: 0 0 0 3px rgba(15,90,158,0.12) !important; outline: none !important;
    }
    .ck.ck-toolbar {
        border-radius: 10px 10px 0 0 !important;
        border: 2px solid var(--border) !important; border-bottom: 1px solid var(--border) !important;
        background: var(--surface-light, #f8fafc) !important; padding: 0.25rem 0.5rem !important;
    }
    .ck.ck-editor { border-radius: 10px !important; border: none !important; }
    .modal .ck.ck-toolbar .ck-toolbar__items { flex-wrap: wrap; }
    .ck.ck-balloon-panel { z-index: 99999 !important; }
    .ck-rounded-corners .ck.ck-editor__top .ck-sticky-panel .ck-toolbar { border-radius: 10px 10px 0 0 !important; }
</style>


{{-- ==================== CKEditor CDN ==================== --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>


{{-- ==================== SCRIPTS ==================== --}}
@push('scripts')
<script>
let createEditor = null;
let editEditor   = null;

$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
});

// ============================================================
// ✅ Drag & Drop Zone Initializer
// ============================================================
function initDropZone(config) {
    const zone      = document.getElementById(config.zoneId);
    const input     = document.getElementById(config.inputId);
    const preview   = document.getElementById(config.previewId);
    const content   = document.getElementById(config.contentId);
    const img       = document.getElementById(config.imgId);
    const removeBtn = document.getElementById(config.removeBtnId);

    if (!zone || !input) return;

    // Zone click = open file picker (label click is handled natively)
    zone.addEventListener('click', function (e) {
        if (e.target.closest('label') || e.target.closest('button')) return;
        input.click();
    });

    // Drag over
    zone.addEventListener('dragover', function (e) {
        e.preventDefault();
        zone.classList.add('dragover');
    });

    // Drag leave
    zone.addEventListener('dragleave', function (e) {
        if (!zone.contains(e.relatedTarget)) {
            zone.classList.remove('dragover');
        }
    });

    // Drop
    zone.addEventListener('drop', function (e) {
        e.preventDefault();
        zone.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            assignFileToInput(input, file);
            renderPreview(file, img, preview, content);
        }
    });

    // File input change
    input.addEventListener('change', function () {
        if (this.files[0]) {
            renderPreview(this.files[0], img, preview, content);
        }
    });

    // Remove / reset
    if (removeBtn) {
        removeBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            input.value = '';
            img.src = '';
            preview.style.display = 'none';
            content.style.display = 'flex';
        });
    }
}

function renderPreview(file, imgEl, previewEl, contentEl) {
    const reader = new FileReader();
    reader.onload = function (e) {
        imgEl.src = e.target.result;
        previewEl.style.display = 'block';
        contentEl.style.display = 'none';
    };
    reader.readAsDataURL(file);
}

// Drag-drop file টা <input type="file"> এ assign করা
function assignFileToInput(input, file) {
    try {
        const dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
    } catch(e) {
        console.warn('DataTransfer not supported:', e);
    }
}

// ============================================================
$(document).ready(function () {

    // ✅ Drop zones initialize
    initDropZone({
        zoneId: 'createDropZone', inputId: 'createStoryImage',
        previewId: 'createDropPreview', contentId: 'createDropContent',
        imgId: 'createPreviewImg', removeBtnId: 'createRemoveImg'
    });
    initDropZone({
        zoneId: 'editDropZone', inputId: 'editStoryImage',
        previewId: 'editDropPreview', contentId: 'editDropContent',
        imgId: 'editPreviewImg', removeBtnId: 'editRemoveImg'
    });

    // ======================================================
    // CKEditor — Create
    // ======================================================
    ClassicEditor
        .create(document.querySelector('#createDescription'), {
            toolbar: { items: ['heading','|','bold','italic','underline','|','bulletedList','numberedList','|','blockQuote','link','|','undo','redo'] },
            placeholder: 'Write your story description here...',
        })
        .then(editor => { createEditor = editor; })
        .catch(error => { console.error('CKEditor (create):', error); });

    // ======================================================
    // CKEditor — Edit
    // ======================================================
    ClassicEditor
        .create(document.querySelector('#editDescription'), {
            toolbar: { items: ['heading','|','bold','italic','underline','|','bulletedList','numberedList','|','blockQuote','link','|','undo','redo'] },
            placeholder: 'Write your story description here...',
        })
        .then(editor => { editEditor = editor; })
        .catch(error => { console.error('CKEditor (edit):', error); });

    // ======================================================
    // Edit Story Modal open
    // ======================================================
    $('#editStoryModal').on('show.bs.modal', function (e) {
        const btn = $(e.relatedTarget);
        const id  = btn.data('id');
        const currentImg = btn.data('image') || '';

        $('#editTitle').val(btn.data('title'));
        $('#editCategory').val(btn.data('category'));
        $('#editStoryForm').attr('action', '/admin/stories/' + id);

        // Current image দেখানো
        if (currentImg) {
            $('#editPreviewImg').attr('src', currentImg);
            $('#editDropPreview').show();
            $('#editDropContent').hide();
        } else {
            $('#editDropPreview').hide();
            $('#editDropContent').show();
        }

        // Description set
        const descEl = document.getElementById('desc-' + id);
        const desc   = descEl ? JSON.parse(descEl.textContent) : '';
        if (editEditor) { editEditor.setData(desc); }
    });

    // ======================================================
    // Create Form Submit
    // ======================================================
    $('#createStoryForm').on('submit', function (e) {
        if (createEditor) {
            const data = createEditor.getData();
            if (!data || data.trim() === '') {
                e.preventDefault();
                alert('Description is required.');
                return false;
            }
            $('#createDescription').val(data);
        }
    });

    // ======================================================
    // Edit Form Submit
    // ======================================================
    $('#editStoryForm').on('submit', function (e) {
        if (editEditor) {
            const data = editEditor.getData();
            if (!data || data.trim() === '') {
                e.preventDefault();
                alert('Description is required.');
                return false;
            }
            $('#editDescription').val(data);
        }
    });

    // ======================================================
    // Delete Story Modal
    // ======================================================
    $('#deleteStoryModal').on('show.bs.modal', function (e) {
        const btn = $(e.relatedTarget);
        $('#deleteStoryTitle').text(btn.data('title'));
        $('#deleteStoryForm').attr('action', '/admin/stories/' + btn.data('id'));
    });

    // ======================================================
    // Delete Category Modal
    // ======================================================
    $('#deleteCategoryModal').on('show.bs.modal', function (e) {
        const btn = $(e.relatedTarget);
        $('#deleteCatName').text(btn.data('name'));
        $('#deleteCategoryForm').attr('action', '/admin/stories/categories/' + btn.data('id'));
    });

    // ======================================================
    // Create Modal reset
    // ======================================================
    $('#createStoryModal').on('hidden.bs.modal', function () {
        if (createEditor) { createEditor.setData(''); }
        $('#createStoryImage').val('');
        $('#createPreviewImg').attr('src', '');
        $('#createDropPreview').hide();
        $('#createDropContent').show();
        $('#createStoryForm')[0].reset();
    });

    // ======================================================
    // Edit Modal reset
    // ======================================================
    $('#editStoryModal').on('hidden.bs.modal', function () {
        $('#editStoryImage').val('');
        $('#editPreviewImg').attr('src', '');
        $('#editDropPreview').hide();
        $('#editDropContent').show();
    });

});

// ======================================================
// ✅ Category AJAX Update
// ======================================================
function updateCategory(id) {
    const name = $('#cat-input-' + id).val().trim();
    if (!name) { alert('Category name is required.'); return; }

    $.ajax({
        url: '/admin/stories/categories/' + id + '/update',
        method: 'POST',
        data: { _token: '{{ csrf_token() }}', name: name },
        success: function () {
            $('#cat-row-' + id + ' .cat-name').html(
                '<i class="fas fa-tag me-2" style="color:var(--primary)"></i>' + $('<div>').text(name).html()
            );
            $('#cat-row-' + id + ' .cat-btn-edit').attr(
                'onclick', "editCatRow(" + id + ", '" + name.replace(/\\/g, '\\\\').replace(/'/g, "\\'") + "')"
            );
            cancelCatEdit(id);
        },
        error: function (xhr) {
            alert('Update failed! Please try again.');
            console.error(xhr.responseText);
        }
    });
}

function editCatRow(id, name) {
    $('#cat-row-' + id + ' .cat-view-mode').hide();
    $('#cat-row-' + id + ' .cat-edit-mode').show();
    $('#cat-input-' + id).val(name).focus();
}

function cancelCatEdit(id) {
    $('#cat-row-' + id + ' .cat-view-mode').show();
    $('#cat-row-' + id + ' .cat-edit-mode').hide();
}
</script>
@endpush

@endsection
