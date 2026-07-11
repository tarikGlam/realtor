@extends('admin.layouts.master')

@section('title', 'Press & Media')

@section('content')

    <div class="page-header">
        <div class="header-content">
            <h1><i class="fas fa-newspaper me-2" style="color:var(--primary)"></i>Press & Media</h1>
            <p>Manage all press releases and media items</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#pmCategoryModal">
                <i class="fas fa-tags"></i> Manage Categories
            </button>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPmModal">
                <i class="fas fa-plus"></i> Add Press Media
            </button>
        </div>
    </div>

    {{-- ===== PRESS MEDIA GRID ===== --}}
    @if ($pressMedias->count() > 0)
        <div class="row g-4">
            @foreach ($pressMedias as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="story-card">
                        <div class="story-img-wrap">
                            @if ($item->image)
                                <img src="{{ asset($item->image) }}" alt="{{ $item->title }}">
                            @else
                                <div class="story-img-placeholder">
                                    <i class="fas fa-newspaper fa-3x"></i>
                                </div>
                            @endif

                            <div class="story-overlay-actions">
                                <button class="soa-btn soa-edit" data-bs-toggle="modal" data-bs-target="#editPmModal"
                                    data-id="{{ $item->id }}" data-title="{{ $item->title }}"
                                    data-link="{{ $item->link }}"
                                    data-description="{{ htmlspecialchars($item->description) }}"
                                    data-category="{{ $item->category_id }}" data-image="{{ asset($item->image) }}"
                                    title="Edit">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                <button class="soa-btn soa-delete" data-bs-toggle="modal" data-bs-target="#deletePmModal"
                                    data-id="{{ $item->id }}" data-title="{{ $item->title }}" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>

                            @if ($item->category)
                                <span class="story-category-badge">{{ $item->category->name }}</span>
                            @endif
                        </div>

                        <div class="story-body">
                            <h5 class="story-title">{{ $item->title }}</h5>
                            <p class="story-desc">{!! Str::limit(strip_tags($item->description), 80) !!}</p>
                            <span class="story-date"><i
                                    class="fas fa-clock me-1"></i>{{ $item->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($pressMedias->hasPages())
            <div class="mt-4 d-flex justify-content-center paginate table-pagination">
                {{ $pressMedias->links('pagination::bootstrap-5') }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <i class="fas fa-newspaper"></i>
            <h4>No Press Media Yet</h4>
            <p>Start by adding your first press or media item.</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPmModal">
                <i class="fas fa-plus"></i> Add First Item
            </button>
        </div>
    @endif

    {{-- ==================== CREATE PRESS MEDIA MODAL ==================== --}}
    <div class="modal fade" id="createPmModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content admin-modal">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Add Press & Media</h5>
                    <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><i
                            class="fas fa-times"></i></button>
                </div>
                <form action="{{ route('press-media.store') }}" method="POST" enctype="multipart/form-data"
                    id="createPmForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-admin">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control-admin" placeholder="Title..."
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-admin">Category <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-control-admin" required>
                                    <option value="">— Select Category —</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label-admin">External Link</label>
                                <input type="url" name="link" class="form-control-admin"
                                    placeholder="https://example.com/article">
                            </div>
                            <div class="col-12">
                                <label class="form-label-admin">Description <span class="text-danger">*</span></label>
                                <textarea name="description" id="createPmDescription" class="form-control-admin" rows="4"
                                    placeholder="Description..."></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label-admin">Image</label>
                                <div class="file-upload-wrap">
                                    <input type="file" name="image" id="createPmImage" class="file-input"
                                        accept="image/*">
                                    <label for="createPmImage" class="file-label"><i
                                            class="fas fa-cloud-upload-alt me-2"></i> Choose Image</label>
                                    <div class="image-preview-wrap" id="createPmPreview" style="display:none;">
                                        <img id="createPmPreviewImg" src="" alt="Preview">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ==================== EDIT PRESS MEDIA MODAL ==================== --}}
    <div class="modal fade" id="editPmModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content admin-modal">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Press & Media</h5>
                    <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><i
                            class="fas fa-times"></i></button>
                </div>
                <form id="editPmForm" action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_method" value="PUT">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-admin">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="editPmTitle" class="form-control-admin"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-admin">Category <span class="text-danger">*</span></label>
                                <select name="category_id" id="editPmCategory" class="form-control-admin" required>
                                    <option value="">— Select Category —</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label-admin">External Link</label>
                                <input type="url" name="link" id="editPmLink" class="form-control-admin"
                                    placeholder="https://example.com/article">
                            </div>
                            <div class="col-12">
                                <label class="form-label-admin">Description <span class="text-danger">*</span></label>
                                <textarea name="description" id="editPmDescription" class="form-control-admin" rows="4"></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label-admin">Image <small class="text-muted">(Leave empty to keep
                                        current)</small></label>
                                <div class="file-upload-wrap">
                                    <input type="file" name="image" id="editPmImage" class="file-input"
                                        accept="image/*">
                                    <label for="editPmImage" class="file-label"><i
                                            class="fas fa-cloud-upload-alt me-2"></i> Choose New Image</label>
                                    <div class="image-preview-wrap" id="editPmPreview">
                                        <img id="editPmPreviewImg" src="" alt="Preview">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ==================== DELETE PRESS MEDIA MODAL ==================== --}}
    <div class="modal fade" id="deletePmModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content admin-modal">
                <div class="modal-header"
                    style="background: rgba(239,68,68,0.1); border-bottom-color: rgba(239,68,68,0.2);">
                    <h5 class="modal-title" style="color:var(--danger)"><i class="fas fa-trash me-2"></i>Delete Item</h5>
                    <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><i
                            class="fas fa-times"></i></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fas fa-exclamation-triangle fa-3x mb-3" style="color:var(--warning)"></i>
                    <p class="mb-0">Delete <strong id="deletePmTitle"></strong>?</p>
                    <small class="text-muted">This action cannot be undone.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <form id="deletePmForm" action="" method="POST">
                        @csrf
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-1"></i> Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== CATEGORY MODAL ==================== --}}
    <div class="modal fade" id="pmCategoryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content admin-modal">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-tags me-2"></i>Press Media Categories</h5>
                    <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><i
                            class="fas fa-times"></i></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('press-media.categories.store') }}" method="POST" class="mb-4">
                        @csrf
                        <label class="form-label-admin">New Category</label>
                        <div class="d-flex gap-2">
                            <input type="text" name="name" class="form-control-admin flex-grow-1"
                                placeholder="Category name..." required>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i></button>
                        </div>
                    </form>

                    <div class="cat-list">
                        @forelse($categories as $cat)
                            <div class="cat-item" id="pm-cat-row-{{ $cat->id }}">
                                <div class="cat-view-mode">
                                    <span class="cat-name"><i class="fas fa-tag me-2"
                                            style="color:var(--primary)"></i>{{ $cat->name }}</span>
                                    <div class="cat-actions">
                                        <button class="cat-btn cat-btn-edit"
                                            onclick="editPmCat({{ $cat->id }}, '{{ addslashes($cat->name) }}')">
                                            <i class="fas fa-pencil-alt"></i>
                                        </button>
                                        <button class="cat-btn cat-btn-delete"
                                            onclick="confirmDeletePmCat({{ $cat->id }}, '{{ addslashes($cat->name) }}')"
                                            title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="cat-edit-mode" style="display:none;">
                                    <form action="{{ route('press-media.categories.update', $cat->id) }}" method="POST"
                                        class="d-flex gap-2 w-100">
                                        @csrf
                                        <input type="hidden" name="_method" value="PUT">
                                        <input type="text" name="name" class="form-control-admin flex-grow-1"
                                            value="{{ $cat->name }}" required>
                                        <button type="submit" class="cat-btn"
                                            style="background:rgba(16,185,129,0.15); color:var(--success)"><i
                                                class="fas fa-check"></i></button>
                                        <button type="button" class="cat-btn"
                                            style="background:rgba(107,114,128,0.1); color:var(--text-muted)"
                                            onclick="cancelPmCat({{ $cat->id }})"><i
                                                class="fas fa-times"></i></button>
                                    </form>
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

    {{-- DELETE CATEGORY MODAL --}}
    <div class="modal fade" id="deletePmCategoryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content admin-modal">
                <div class="modal-header"
                    style="background: rgba(239,68,68,0.1); border-bottom-color: rgba(239,68,68,0.2);">
                    <h5 class="modal-title" style="color:var(--danger)"><i class="fas fa-trash me-2"></i>Delete Category
                    </h5>
                    <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><i
                            class="fas fa-times"></i></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fas fa-exclamation-triangle fa-3x mb-3" style="color:var(--warning)"></i>
                    <p class="mb-0">Delete <strong id="deletePmCatName"></strong>?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <form id="deletePmCategoryForm" action="" method="POST">
                        @csrf
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-1"></i> Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Shared Styles --}}
    <style>
        .story-card {
            background: var(--surface);
            border: 2px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.35s ease;
            box-shadow: 0 2px 12px rgba(15, 90, 158, 0.07);
        }

        .story-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(15, 90, 158, 0.15);
            border-color: rgba(15, 90, 158, 0.3);
        }

        .story-img-wrap {
            position: relative;
            height: 210px;
            overflow: hidden;
            background: var(--surface-light);
        }

        .story-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .story-card:hover .story-img-wrap img {
            transform: scale(1.06);
        }

        .story-img-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
        }

        .story-overlay-actions {
            position: absolute;
            top: 10px;
            right: 10px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 5;
        }

        .story-card:hover .story-overlay-actions {
            opacity: 1;
        }

        .soa-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: none;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.85rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s;
        }

        .soa-btn:hover {
            transform: scale(1.15);
        }

        .soa-edit {
            background: #007bff;
        }

        .soa-delete {
            background: #dc3545;
        }

        .story-category-badge {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: rgba(15, 90, 158, 0.85);
            color: white;
            padding: 0.3rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .story-body {
            padding: 1.25rem;
        }

        .story-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .story-desc {
            font-size: 0.82rem;
            color: var(--text-secondary);
            margin-bottom: 0.75rem;
            line-height: 1.5;
        }

        .story-date {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            background: var(--surface);
            border: 2px dashed var(--border);
            border-radius: 16px;
        }

        .empty-state i {
            font-size: 3.5rem;
            color: var(--text-muted);
            margin-bottom: 1rem;
            display: block;
        }

        .empty-state h4 {
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
        }

        .admin-modal {
            border: 2px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(15, 90, 158, 0.2);
        }

        .admin-modal .modal-header {
            background: linear-gradient(90deg, rgba(15, 90, 158, 0.08), transparent);
            border-bottom: 2px solid var(--border);
            padding: 1.25rem 1.5rem;
        }

        .admin-modal .modal-title {
            font-weight: 700;
            color: var(--text-primary);
        }

        .admin-modal .modal-body {
            padding: 1.5rem;
        }

        .admin-modal .modal-footer {
            border-top: 1px solid var(--divider);
            padding: 1rem 1.5rem;
        }

        .btn-close-modal {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .btn-close-modal:hover {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .form-label-admin {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 0.4rem;
            display: block;
        }

        .form-control-admin {
            width: 100%;
            padding: 0.65rem 1rem;
            border: 2px solid var(--border);
            border-radius: 10px;
            background: var(--surface-light);
            color: var(--text-primary);
            font-size: 0.9rem;
            transition: all 0.2s;
            outline: none;
            font-family: inherit;
        }

        .form-control-admin:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 90, 158, 0.12);
            background: white;
        }

        textarea.form-control-admin {
            resize: vertical;
            min-height: 100px;
        }

        .file-input {
            display: none;
        }

        .file-label {
            display: inline-flex;
            align-items: center;
            padding: 0.6rem 1.25rem;
            background: rgba(15, 90, 158, 0.08);
            border: 2px dashed rgba(15, 90, 158, 0.3);
            border-radius: 10px;
            cursor: pointer;
            color: var(--primary);
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        .file-label:hover {
            background: rgba(15, 90, 158, 0.15);
            border-color: var(--primary);
        }

        .image-preview-wrap {
            margin-top: 0.75rem;
            border-radius: 10px;
            overflow: hidden;
            border: 2px solid var(--border);
            max-height: 180px;
        }

        .image-preview-wrap img {
            width: 100%;
            max-height: 180px;
            object-fit: cover;
            display: block;
        }

        .cat-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .cat-item {
            background: var(--surface-light);
            border: 2px solid var(--border);
            border-radius: 10px;
            padding: 0.65rem 1rem;
        }

        .cat-view-mode {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cat-name {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 0.9rem;
        }

        .cat-actions {
            display: flex;
            gap: 0.4rem;
        }

        .cat-btn {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.78rem;
            transition: all 0.2s;
        }

        .cat-btn-edit {
            background: rgba(15, 90, 158, 0.1);
            color: var(--primary);
        }

        .cat-btn-delete {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        /* CKEditor Styling */
        .ck.ck-editor__main>.ck-editor__editable {
            min-height: 140px;
            border-radius: 0 0 10px 10px !important;
            border: 2px solid var(--border) !important;
            border-top: none !important;
            background: var(--surface-light, #f8fafc) !important;
            color: var(--text-primary, #1f2937) !important;
            font-family: inherit !important;
            font-size: 0.9rem !important;
            line-height: 1.7 !important;
            padding: 0.75rem 1rem !important;
        }

        .ck.ck-editor__main>.ck-editor__editable:focus,
        .ck.ck-editor__main>.ck-editor__editable.ck-focused {
            border-color: var(--primary, #0f5a9e) !important;
            box-shadow: 0 0 0 3px rgba(15, 90, 158, 0.12) !important;
            outline: none !important;
        }

        .ck.ck-toolbar {
            border-radius: 10px 10px 0 0 !important;
            border: 2px solid var(--border) !important;
            border-bottom: 1px solid var(--border) !important;
            background: var(--surface-light, #f8fafc) !important;
            padding: 0.25rem 0.5rem !important;
        }

        .ck.ck-editor {
            border-radius: 10px !important;
            border: none !important;
        }

        .ck.ck-balloon-panel {
            z-index: 99999 !important;
        }

        .ck-rounded-corners .ck.ck-editor__top .ck-sticky-panel .ck-toolbar {
            border-radius: 10px 10px 0 0 !important;
        }
    </style>

    {{-- CKEditor CDN --}}
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

    @push('scripts')
        <script>
            // =====================================================
            // GLOBAL EDITORS
            // =====================================================
            let createPmEditor = null;
            let editPmEditor = null;


            // =====================================================
            // DOCUMENT READY
            // =====================================================
            $(document).ready(function() {

                // ================= CKEDITOR CREATE =================
                if (document.querySelector('#createPmDescription')) {
                    ClassicEditor.create(document.querySelector('#createPmDescription'))
                        .then(editor => {
                            createPmEditor = editor;
                        })
                        .catch(error => console.error(error));
                }

                // ================= CKEDITOR EDIT =================
                if (document.querySelector('#editPmDescription')) {
                    ClassicEditor.create(document.querySelector('#editPmDescription'))
                        .then(editor => {
                            editPmEditor = editor;
                        })
                        .catch(error => console.error(error));
                }


                // =====================================================
                // IMAGE PREVIEW (CREATE)
                // =====================================================
                $('#createPmImage').on('change', function() {

                    const file = this.files[0];

                    if (file) {
                        const reader = new FileReader();

                        reader.onload = function(e) {
                            $('#createPmPreviewImg').attr('src', e.target.result);
                            $('#createPmPreview').fadeIn();
                        };

                        reader.readAsDataURL(file);
                    }
                });


                // =====================================================
                // IMAGE PREVIEW (EDIT)
                // =====================================================
                $('#editPmImage').on('change', function() {

                    const file = this.files[0];

                    if (file) {
                        const reader = new FileReader();

                        reader.onload = function(e) {
                            $('#editPmPreviewImg').attr('src', e.target.result);
                        };

                        reader.readAsDataURL(file);
                    }
                });


                // =====================================================
                // EDIT MODAL LOAD DATA
                // =====================================================
                $('#editPmModal').on('show.bs.modal', function(event) {

                    const button = $(event.relatedTarget);

                    const id = button.data('id');
                    const title = button.data('title');
                    const category = button.data('category');
                    const description = button.data('description') || '';
                    const image = button.data('image');

                    // Set values
                    $('#editPmTitle').val(title);
                    const link = button.data('link') || '';
                    $('#editPmLink').val(link);

                    $('#editPmCategory').val(category);

                    if (image) {
                        $('#editPmPreviewImg').attr('src', image);
                    }

                    // IMPORTANT: only change action (NOT method)
                    $('#editPmForm').attr('action', '/admin/press-media/' + id);

                    // Fix HTML decode
                    const decodedDescription = $('<textarea/>').html(description).text();

                    if (editPmEditor) {
                        editPmEditor.setData(decodedDescription);
                    }
                });


                // =====================================================
                // DELETE PRESS MEDIA MODAL
                // =====================================================
                $('#deletePmModal').on('show.bs.modal', function(event) {

                    const button = $(event.relatedTarget);

                    const id = button.data('id');
                    const title = button.data('title');

                    $('#deletePmTitle').text(title);

                    $('#deletePmForm').attr('action', '/admin/press-media/' + id);
                });


                // =====================================================
                // CREATE FORM SUBMIT
                // =====================================================
                $('#createPmForm').on('submit', function(e) {

                    if (createPmEditor) {

                        const data = createPmEditor.getData();

                        if (!data.trim()) {
                            e.preventDefault();
                            alert('Description is required!');
                            return false;
                        }

                        $('#createPmDescription').val(data);
                    }
                });


                // =====================================================
                // EDIT FORM SUBMIT
                // =====================================================
                $('#editPmForm').on('submit', function(e) {

                    if (editPmEditor) {

                        const data = editPmEditor.getData();

                        if (!data.trim()) {
                            e.preventDefault();
                            alert('Description is required!');
                            return false;
                        }

                        $('#editPmDescription').val(data);
                    }
                });


            });


            // =====================================================
            // CATEGORY EDIT FUNCTION
            // =====================================================
            function editPmCat(id, name) {

                let row = $('#pm-cat-row-' + id);

                row.find('.cat-view-mode').hide();
                row.find('.cat-edit-mode').show();

                row.find('input[name="name"]').val(name).focus();
            }


            // =====================================================
            // CATEGORY CANCEL FUNCTION
            // =====================================================
            function cancelPmCat(id) {

                let row = $('#pm-cat-row-' + id);

                row.find('.cat-view-mode').show();
                row.find('.cat-edit-mode').hide();
            }


            // =====================================================
            // CATEGORY DELETE MODAL
            // =====================================================
            function confirmDeletePmCat(id, name) {

                $('#deletePmCatName').text(name);

                // ONLY change action (NO method change)
                $('#deletePmCategoryForm').attr('action', '/admin/press-media/categories/' + id);

                let modal = new bootstrap.Modal(document.getElementById('deletePmCategoryModal'));
                modal.show();
            }


            // =====================================================
            // MODAL RESETS
            // =====================================================

            // CREATE MODAL RESET
            document.getElementById('createPmModal')?.addEventListener('hidden.bs.modal', function() {

                if (createPmEditor) {
                    createPmEditor.setData('');
                }

                $('#createPmForm')[0].reset();

                $('#createPmPreview').hide();
                $('#createPmPreviewImg').attr('src', '');
            });


            // EDIT MODAL RESET
            document.getElementById('editPmModal')?.addEventListener('hidden.bs.modal', function() {

                $('#editPmPreviewImg').attr('src', '');
            });


            // =====================================================
            // SAFETY (PREVENT MULTIPLE SUBMIT)
            // =====================================================
            $('form').on('submit', function() {
                $(this).find('button[type=submit]').prop('disabled', true);
            });
        </script>
    @endpush

@endsection
