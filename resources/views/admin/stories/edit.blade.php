@extends('admin.layouts.master')

@section('title', 'Edit Story')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="page-title-box mb-3 d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Edit Story</h4>
            <a href="{{ route('stories.index') }}" class="btn btn-secondary">
                <x-tabler-arrow-left class="me-1" /> Back
            </a>
        </div>
    </div>
</div>

<form action="{{ route('stories.update', $story->id) }}" method="POST" enctype="multipart/form-data" id="storyForm">
    @csrf
    @method('PUT')

    <div class="row g-4">
        {{-- LEFT COLUMN --}}
        <div class="col-lg-8">
            <div class="form-card mb-4">
                <div class="form-card-header">
                    <x-tabler-info-circle /> Basic Information
                </div>
                <div class="form-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-admin">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control-admin" placeholder="Story title..." value="{{ old('title', $story->title) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-control-admin" required>
                                <option value="">— Select Category —</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $story->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label-admin">Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control-admin ckeditor-classic" rows="6" placeholder="Story description..." required>{{ old('description', $story->description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SEO Section --}}
            <div class="form-card mb-4">
                <div class="form-card-header">
                    <x-tabler-search /> SEO Configuration
                </div>
                <div class="form-card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label-admin">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control-admin" value="{{ old('meta_title', $story->meta_title) }}" placeholder="SEO Title">
                        </div>
                        <div class="col-12">
                            <label class="form-label-admin">Meta Description</label>
                            <textarea name="meta_description" class="form-control-admin" rows="3" placeholder="SEO Description">{{ old('meta_description', $story->meta_description) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label-admin">Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control-admin" value="{{ old('meta_keywords', $story->meta_keywords) }}" placeholder="e.g. keywords, separated, by, comma">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN --}}
        <div class="col-lg-4">
            <div class="form-card mb-4">
                <div class="form-card-header">
                    <x-tabler-photo /> Story Image
                </div>
                <div class="form-card-body text-center">
                    <div class="drop-zone" id="editDropZone">
                        <input type="file" name="image" id="editStoryImage" class="drop-zone__input" accept="image/*">
                        
                        @if($story->image)
                            <div class="drop-zone__inner" id="editDropContent" style="display:none;">
                                <div class="drop-zone__icon"><x-tabler-cloud-upload /></div>
                                <p class="drop-zone__text">Drag & drop image here</p>
                                <span class="drop-zone__sub">or <label for="editStoryImage" class="drop-zone__browse">browse file</label></span>
                                <small class="drop-zone__hint">PNG, JPG, WEBP supported</small>
                            </div>
                            <div class="drop-zone__preview" id="editDropPreview" style="display:block;">
                                <img id="editPreviewImg" src="{{ asset($story->image) }}" alt="Preview">
                                <button type="button" class="drop-zone__remove" id="editRemoveImg" title="Remove image">
                                    <x-tabler-x />
                                </button>
                                <div class="drop-zone__overlay">
                                    <x-tabler-arrows-exchange class="me-1" /> Click or drop to change
                                </div>
                            </div>
                        @else
                            <div class="drop-zone__inner" id="editDropContent">
                                <div class="drop-zone__icon"><x-tabler-cloud-upload /></div>
                                <p class="drop-zone__text">Drag & drop image here</p>
                                <span class="drop-zone__sub">or <label for="editStoryImage" class="drop-zone__browse">browse file</label></span>
                                <small class="drop-zone__hint">PNG, JPG, WEBP supported</small>
                            </div>
                            <div class="drop-zone__preview" id="editDropPreview" style="display:none;">
                                <img id="editPreviewImg" src="" alt="Preview">
                                <button type="button" class="drop-zone__remove" id="editRemoveImg" title="Remove image">
                                    <x-tabler-x />
                                </button>
                                <div class="drop-zone__overlay">
                                    <x-tabler-arrows-exchange class="me-1" /> Click or drop to change
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2"><x-tabler-device-floppy class="me-1" /> Update Story</button>

                </div>
            </div>
        </div>
    </div>
</form>

@endsection

@push('styles')
        <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
        <style>
            /* ── Form Card ── */
            .form-card {
                background: var(--surface);
                border: 2px solid var(--border);
                border-radius: 16px;
                overflow: hidden;
            }

            .form-card-header {
                padding: 1rem 1.5rem;
                font-weight: 700;
                color: var(--text-primary);
                font-size: 0.95rem;
                background: linear-gradient(90deg, rgba(15, 90, 158, 0.07), transparent);
                border-bottom: 2px solid var(--border);
                display: flex;
                align-items: center;
                gap: 0.6rem;
            }

            .form-card-header i {
                color: var(--primary);
            }

            .form-card-body {
                padding: 1.5rem;
            }

            /* ── Form Controls ── */
            .form-label-admin {
                font-size: 0.84rem;
                font-weight: 600;
                color: var(--text-secondary);
                margin-bottom: 0.4rem;
                display: block;
            }

            .req {
                color: var(--danger);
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

            .invalid-msg {
                font-size: 0.8rem;
                color: var(--danger);
                margin-top: 0.3rem;
            }

            .form-control-admin.is-invalid {
                border-color: var(--danger);
            }

            select.form-control-admin {
                cursor: pointer;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%230F5A9E' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
                background-repeat: no-repeat;
                background-position: right 0.9rem center;
                padding-right: 2.5rem;
                -webkit-appearance: none;
                -moz-appearance: none;
                appearance: none;
            }

            /* ── Toggle ── */
            .toggle-switch {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                cursor: pointer;
            }

            .toggle-switch input {
                display: none;
            }

            .toggle-slider {
                width: 44px;
                height: 24px;
                background: #d1d5db;
                border-radius: 12px;
                position: relative;
                transition: background 0.3s;
                flex-shrink: 0;
            }

            .toggle-slider::after {
                content: '';
                width: 18px;
                height: 18px;
                background: white;
                border-radius: 50%;
                position: absolute;
                top: 3px;
                left: 3px;
                transition: transform 0.3s;
                box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
            }

            .toggle-switch input:checked~.toggle-slider {
                background: var(--primary);
            }

            .toggle-switch input:checked~.toggle-slider::after {
                transform: translateX(20px);
            }

            .toggle-label {
                font-size: 0.9rem;
                font-weight: 600;
                color: var(--text-primary);
            }

            /* ── Badge ── */
            .badge-count {
                font-size: 0.75rem;
                background: rgba(15, 90, 158, 0.12);
                color: var(--primary);
                padding: 0.2rem 0.6rem;
                border-radius: 20px;
                font-weight: 600;
            }

            /* ════════════════════════════════════════
                           DROP ZONE — universal
                        ════════════════════════════════════════ */
            .drop-zone {
                position: relative;
                border: 2px dashed rgba(15, 90, 158, 0.35);
                border-radius: 14px;
                background: rgba(15, 90, 158, 0.03);
                transition: border-color 0.25s, background 0.25s;
                overflow: hidden;
            }

            .drop-zone.is-dragover {
                border-color: var(--primary);
                background: rgba(15, 90, 158, 0.09);
                box-shadow: 0 0 0 4px rgba(15, 90, 158, 0.08);
            }

            .drop-zone__input {
                display: none !important;
            }

            /* Inner layout */
            .drop-zone__inner {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 0.35rem;
                padding: 2.5rem 1rem;
                text-align: center;
            }

            .drop-zone__inner--pdf {
                padding: 1.25rem 1rem;
            }

            .drop-zone__icon {
                width: 44px;
                height: 44px;
                border-radius: 10px;
                background: rgba(15, 90, 158, 0.1);
                border: 2px solid rgba(15, 90, 158, 0.2);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.25rem;
                color: var(--primary);
                margin: 0 auto 0.5rem auto;
                transition: transform 0.2s;
            }

            .drop-zone.is-dragover .drop-zone__icon {
                transform: scale(1.12);
            }

            .drop-zone__icon--pdf {
                width: 44px;
                height: 44px;
                font-size: 1.2rem;
                border-radius: 10px;
            }

            .drop-zone__text {
                font-size: 0.9rem;
                font-weight: 700;
                color: var(--text-primary);
                margin: 0;
            }

            .drop-zone__sub {
                font-size: 0.78rem;
                color: var(--text-muted);
                margin: 0;
            }

            .drop-zone__hint {
                font-size: 0.75rem;
                color: var(--text-muted);
                margin: 0;
            }

            /* Browse button */
            .drop-zone__btn {
                display: inline-flex;
                align-items: center;
                padding: 0.5rem 1.2rem;
                background: var(--primary);
                color: white !important;
                border-radius: 8px;
                font-size: 0.82rem;
                font-weight: 700;
                cursor: pointer;
                transition: opacity 0.2s;
                border: none;
                text-decoration: none;
            }

            .drop-zone__btn:hover {
                opacity: 0.88;
            }

            .drop-zone__btn--sm {
                padding: 0.35rem 0.9rem;
                font-size: 0.78rem;
            }

            /* ── Single image preview ── */
            .drop-zone--single .drop-zone__preview {
                position: relative;
                width: 100%;
            }

            .drop-zone--single .drop-zone__preview img {
                width: 100%;
                max-height: 200px;
                object-fit: cover;
                display: block;
            }

            .drop-zone__clear {
                position: absolute;
                top: 8px;
                right: 8px;
                width: 28px;
                height: 28px;
                border-radius: 50%;
                background: rgba(239, 68, 68, 0.9);
                color: white;
                border: none;
                cursor: pointer;
                font-size: 0.7rem;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: background 0.2s;
            }

            .drop-zone__clear:hover {
                background: var(--danger);
            }

            /* ── PDF info row ── */
            .drop-zone__pdf-info {
                display: flex;
                align-items: center;
                gap: 0.7rem;
                padding: 0.75rem 1rem;
                background: rgba(15, 90, 158, 0.06);
                border-top: 2px dashed rgba(15, 90, 158, 0.2);
            }

            .pdf-info-icon {
                font-size: 1.6rem;
                color: #e74c3c;
                flex-shrink: 0;
            }

            .pdf-info-body {
                flex: 1;
                overflow: hidden;
            }

            .pdf-info-name {
                display: block;
                font-size: 0.82rem;
                font-weight: 700;
                color: var(--text-primary);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .pdf-info-size {
                display: block;
                font-size: 0.72rem;
                color: var(--text-muted);
                margin-top: 1px;
            }

            .drop-zone__clear--pdf {
                position: static;
                width: 26px;
                height: 26px;
                border-radius: 7px;
                background: rgba(239, 68, 68, 0.12);
                color: var(--danger);
                border: none;
                cursor: pointer;
                font-size: 0.7rem;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                transition: background 0.2s;
            }

            .drop-zone__clear--pdf:hover {
                background: rgba(239, 68, 68, 0.25);
            }

            /* ── Multi image preview grid ── */
            .img-preview-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
                gap: 0.6rem;
            }

            .img-preview-item {
                position: relative;
                border-radius: 10px;
                overflow: hidden;
                border: 2px solid var(--border);
                aspect-ratio: 1;
                background: var(--surface-light);
            }

            .img-preview-item img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }

            .img-preview-remove {
                position: absolute;
                top: 4px;
                right: 4px;
                width: 22px;
                height: 22px;
                border-radius: 50%;
                background: rgba(239, 68, 68, 0.85);
                color: white;
                border: none;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 0.6rem;
                cursor: pointer;
                transition: background 0.2s;
            }

            .img-preview-remove:hover {
                background: var(--danger);
            }

            .img-preview-num {
                position: absolute;
                bottom: 4px;
                left: 4px;
                font-size: 0.65rem;
                font-weight: 700;
                background: rgba(0, 0, 0, 0.55);
                color: white;
                padding: 1px 5px;
                border-radius: 4px;
            }

            /* ── Quill ── */
            .quill-wrapper {
                border: 2px solid var(--border);
                border-radius: 10px;
                overflow: hidden;
                transition: border-color 0.2s;
            }

            .quill-wrapper:focus-within {
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(15, 90, 158, 0.12);
            }

            .quill-wrapper .ql-toolbar {
                border: none !important;
                border-bottom: 2px solid var(--border) !important;
                background: rgba(15, 90, 158, 0.04);
            }

            .quill-wrapper .ql-container {
                border: none !important;
                font-family: inherit;
                font-size: 0.9rem;
            }

            .quill-wrapper .ql-editor {
                min-height: 220px;
                padding: 0.85rem 1rem;
            }

            .quill-wrapper .ql-editor.ql-blank::before {
                color: var(--text-muted);
                font-style: normal;
            }

            /* ── Amenities ── */
            .sortable-selected-wrap {
                display: flex;
                flex-direction: column;
                gap: 0.45rem;
            }

            .sel-amenity-row {
                display: flex;
                align-items: center;
                gap: 0.6rem;
                padding: 0.55rem 0.75rem;
                background: rgba(15, 90, 158, 0.08);
                border: 2px solid rgba(15, 90, 158, 0.28);
                border-radius: 10px;
                transition: all 0.2s;
            }

            .sel-amenity-row:hover {
                border-color: var(--primary);
                background: rgba(15, 90, 158, 0.13);
            }

            .drag-handle {
                cursor: grab;
                color: var(--text-muted);
                font-size: 0.9rem;
                flex-shrink: 0;
            }

            .drag-handle:active {
                cursor: grabbing;
            }

            .sel-icon {
                width: 30px;
                height: 30px;
                border-radius: 7px;
                border: 1.5px solid rgba(15, 90, 158, 0.2);
                background: white;
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                flex-shrink: 0;
            }

            .sel-icon img {
                width: 100%;
                height: 100%;
                object-fit: contain;
            }

            .sel-icon i {
                color: var(--primary);
                font-size: 0.85rem;
            }

            .sel-title {
                flex: 1;
                font-size: 0.875rem;
                font-weight: 600;
                color: var(--primary);
            }

            .sel-pos {
                font-size: 0.7rem;
                color: var(--text-muted);
                background: rgba(0, 0, 0, 0.06);
                border-radius: 5px;
                padding: 0.1rem 0.45rem;
                font-weight: 700;
                flex-shrink: 0;
            }

            .sel-remove {
                width: 26px;
                height: 26px;
                border-radius: 7px;
                border: none;
                background: rgba(239, 68, 68, 0.1);
                color: var(--danger);
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                font-size: 0.75rem;
                flex-shrink: 0;
                transition: background 0.2s;
            }

            .sel-remove:hover {
                background: rgba(239, 68, 68, 0.22);
            }

            .sortable-ghost {
                opacity: 0.35;
            }

            .picker-divider {
                border: none;
                border-top: 2px dashed var(--border);
            }

            .amenity-checkbox-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(125px, 1fr));
                gap: 0.5rem;
                max-height: 280px;
                overflow-y: auto;
                padding: 0.2rem;
            }

            .amenity-check-card {
                position: relative;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.35rem;
                padding: 0.65rem 0.4rem;
                border: 2px solid var(--border);
                border-radius: 12px;
                cursor: pointer;
                background: var(--surface-light);
                transition: all 0.2s;
                text-align: center;
                user-select: none;
            }

            .amenity-check-card:hover {
                border-color: rgba(15, 90, 158, 0.4);
                background: rgba(15, 90, 158, 0.04);
            }

            .amenity-check-card.checked {
                border-color: var(--primary);
                background: rgba(15, 90, 158, 0.1);
                opacity: 0.6;
            }

            .amenity-check-icon {
                width: 38px;
                height: 38px;
                border-radius: 9px;
                background: rgba(15, 90, 158, 0.08);
                border: 2px solid var(--border);
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                flex-shrink: 0;
                transition: border-color 0.2s;
            }

            .amenity-check-card.checked .amenity-check-icon {
                border-color: var(--primary);
            }

            .amenity-check-icon img {
                width: 100%;
                height: 100%;
                object-fit: contain;
            }

            .amenity-check-icon i {
                color: var(--text-muted);
                font-size: 1rem;
            }

            .amenity-check-title {
                font-size: 0.76rem;
                font-weight: 600;
                color: var(--text-secondary);
                line-height: 1.3;
            }

            .amenity-check-card.checked .amenity-check-title {
                color: var(--primary);
            }

            .amenity-check-tick {
                position: absolute;
                top: 4px;
                right: 4px;
                width: 17px;
                height: 17px;
                border-radius: 50%;
                background: var(--primary);
                color: white;
                font-size: 0.5rem;
                display: none;
                align-items: center;
                justify-content: center;
            }

            .amenity-check-card.checked .amenity-check-tick {
                display: flex;
            }

            .amenity-check-card.hidden-by-search {
                display: none;
            }
        </style>
    @endpush

@push('scripts')
<script>
    const dropZone = document.getElementById('editDropZone');
    const fileInput = document.getElementById('editStoryImage');
    const content = document.getElementById('editDropContent');
    const preview = document.getElementById('editDropPreview');
    const img = document.getElementById('editPreviewImg');
    const removeBtn = document.getElementById('editRemoveImg');

    if(dropZone && fileInput) {
        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                    content.style.display = 'none';
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(this.files[0]);
            }
        });

        removeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            fileInput.value = '';
            img.src = '';
            preview.style.display = 'none';
            content.style.display = 'block';
        });
    }
</script>
@endpush
