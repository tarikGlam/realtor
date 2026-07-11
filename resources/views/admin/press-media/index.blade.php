@extends('admin.layouts.master')

@section('title', 'Press & Media')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="page-title-box mb-3 d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Press & Media</h4>
            <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#pmCategoryModal">
                    <x-tabler-tags class="me-1" /> Manage Categories
                </button>
                <a href="{{ route('press-media.create') }}" class="btn btn-primary">                   <x-tabler-plus class="me-1" /> Add Press Media                </a>
            </div>
        </div>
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
                                    <x-tabler-news />
                                </div>
                            @endif

                            <div class="story-overlay-actions">
                                <a href="{{ route('press-media.edit', $item->id) }}" class="soa-btn soa-edit" title="Edit">
                                    <x-tabler-pencil />
                                </a>
                                <button class="soa-btn soa-delete" data-bs-toggle="modal" data-bs-target="#deletePmModal"
                                    data-id="{{ $item->id }}" data-title="{{ $item->title }}" title="Delete">
                                    <x-tabler-trash />
                                </button>
                            </div>

                            @if ($item->category)
                                <span class="story-category-badge">{{ $item->category->name }}</span>
                            @endif
                        </div>

                        <div class="story-body">
                            <h5 class="story-title">{{ $item->title }}</h5>
                            <p class="story-desc">{!! Str::limit(strip_tags($item->description), 80) !!}</p>
                            <span class="story-date"><x-tabler-clock class="me-1" />{{ $item->created_at->diffForHumans() }}</span>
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
            <x-tabler-news />
            <h4>No Press Media Yet</h4>
            <p>Start by adding your first press or media item.</p>
            <a href="{{ route('press-media.create') }}" class="btn btn-primary">\n                <x-tabler-plus /> Add First Item\n            </a>
        </div>
    @endif

    
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><x-tabler-device-floppy class="me-1" /> Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><x-tabler-device-floppy class="me-1" /> Update</button>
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
                    <h5 class="modal-title" style="color:var(--danger)"><x-tabler-trash class="me-2" />Delete Item</h5>
                    <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><x-tabler-x /></button>
                </div>
                <div class="modal-body text-center py-4">
                    <x-tabler-alert-triangle class="mb-3" />
                    <p class="mb-0">Delete <strong id="deletePmTitle"></strong>?</p>
                    <small class="text-muted">This action cannot be undone.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <form id="deletePmForm" action="" method="POST">
                        @csrf
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-danger"><x-tabler-trash class="me-1" /> Delete</button>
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
                    <h5 class="modal-title"><x-tabler-tags class="me-2" />Press Media Categories</h5>
                    <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><x-tabler-x /></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('press-media.categories.store') }}" method="POST" class="mb-4">
                        @csrf
                        <label class="form-label-admin">New Category</label>
                        <div class="d-flex gap-2">
                            <input type="text" name="name" class="form-control-admin flex-grow-1"
                                placeholder="Category name..." required>
                            <button type="submit" class="btn btn-primary"><x-tabler-plus /></button>
                        </div>
                    </form>

                    <div class="cat-list">
                        @forelse($categories as $cat)
                            <div class="cat-item" id="pm-cat-row-{{ $cat->id }}">
                                <div class="cat-view-mode">
                                    <span class="cat-name"><x-tabler-tag class="me-2" />{{ $cat->name }}</span>
                                    <div class="cat-actions">
                                        <button class="cat-btn cat-btn-edit"
                                            onclick="editPmCat({{ $cat->id }}, '{{ addslashes($cat->name) }}')">
                                            <x-tabler-pencil />
                                        </button>
                                        <button class="cat-btn cat-btn-delete"
                                            onclick="confirmDeletePmCat({{ $cat->id }}, '{{ addslashes($cat->name) }}')"
                                            title="Delete">
                                            <x-tabler-trash />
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
                                            style="background:rgba(16,185,129,0.15); color:var(--success)"><x-tabler-check /></button>
                                        <button type="button" class="cat-btn"
                                            style="background:rgba(107,114,128,0.1); color:var(--text-muted)"
                                            onclick="cancelPmCat({{ $cat->id }})"><x-tabler-x /></button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-3 text-muted">
                                <x-tabler-inbox class="me-2" />No categories yet.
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
                    <h5 class="modal-title" style="color:var(--danger)"><x-tabler-trash class="me-2" />Delete Category
                    </h5>
                    <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><x-tabler-x /></button>
                </div>
                <div class="modal-body text-center py-4">
                    <x-tabler-alert-triangle class="mb-3" />
                    <p class="mb-0">Delete <strong id="deletePmCatName"></strong>?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <form id="deletePmCategoryForm" action="" method="POST">
                        @csrf
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-danger"><x-tabler-trash class="me-1" /> Delete</button>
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

    {{-- CKEditor CDN removed because it is now globally included in master.blade.php --}}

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
