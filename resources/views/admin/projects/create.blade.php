@extends('admin.layouts.master')

@section('title', 'Add Project')

@section('content')

    <div class="page-header">
        <div class="header-content">
            <h1><i class="fas fa-plus-circle me-2" style="color:var(--primary)"></i>Add New Project</h1>
            <p>Fill in the details to create a new project</p>
        </div>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data" id="projectForm">
        @csrf

        <div class="row g-4">

            {{-- ══════ LEFT COLUMN ══════ --}}
            <div class="col-lg-8">

                {{-- Basic Info --}}
                <div class="form-card mb-4">
                    <div class="form-card-header">
                        <i class="fas fa-info-circle"></i> Basic Information
                    </div>
                    <div class="form-card-body">
                        <div class="row g-3">

                            <div class="col-12">
                                <label class="form-label-admin">Project Title <span class="req">*</span></label>
                                <input type="text" name="title"
                                    class="form-control-admin @error('title') is-invalid @enderror"
                                    value="{{ old('title') }}" placeholder="e.g. Rancon Skyline Tower" required>
                                @error('title')
                                    <div class="invalid-msg">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label-admin">Status <span class="req">*</span></label>
                                <select name="status" class="form-control-admin" required>
                                    <option value="">— Select Status —</option>
                                    @foreach (['upcoming', 'ongoing', 'completed'] as $s)
                                        <option value="{{ $s }}" {{ old('status') == $s ? 'selected' : '' }}>
                                            {{ ucfirst($s) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label-admin">Type</label>
                                <select name="type" class="form-control-admin">
                                    <option value="">— Select Type —</option>
                                    @foreach (['Residential', 'Commercial', 'Mixed'] as $t)
                                        <option value="{{ $t }}" {{ old('type') == $t ? 'selected' : '' }}>
                                            {{ $t }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label-admin">Location</label>
                                <input type="text" name="location" class="form-control-admin"
                                    value="{{ old('location') }}" placeholder="e.g. Gulshan, Dhaka">
                            </div>

                            <div class="col-12">
                                <label class="form-label-admin">Address</label>
                                <input type="text" name="address" class="form-control-admin"
                                    value="{{ old('address') }}" placeholder="Full address">
                            </div>

                            {{-- Details — Quill Editor --}}
                            <div class="col-12">
                                <label class="form-label-admin">Details</label>
                                <textarea name="details" id="detailsHidden" style="display:none;">{{ old('details') }}</textarea>
                                <div class="quill-wrapper">
                                    <div id="quillEditor"></div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Specs --}}
                <div class="form-card mb-4">
                    <div class="form-card-header">
                        <i class="fas fa-ruler-combined"></i> Specifications
                    </div>
                    <div class="form-card-body">
                        <div class="row g-3">

                            <div class="col-md-3">
                                <label class="form-label-admin">Land Area</label>
                                <input type="text" name="land_area" class="form-control-admin"
                                    value="{{ old('land_area') }}" placeholder="e.g. 12 Katha">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label-admin">Building Height</label>
                                <input type="text" name="building_height" class="form-control-admin"
                                    value="{{ old('building_height') }}" placeholder="e.g. 10 Floor">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label-admin">Number of Units</label>
                                <input type="text" name="number_of_units" class="form-control-admin"
                                    value="{{ old('number_of_units') }}" placeholder="e.g. 40 Units">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label-admin">Unit per Floor</label>
                                <input type="text" name="unit_per_floor" class="form-control-admin"
                                    value="{{ old('unit_per_floor') }}" placeholder="e.g. 4 Units">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label-admin">Bedroom Option</label>
                                <input type="text" name="bedroom_option" class="form-control-admin"
                                    value="{{ old('bedroom_option') }}" placeholder="e.g. 3 Bed / 4 Bed">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label-admin">Elevator</label>
                                <input type="text" name="elevator" class="form-control-admin"
                                    value="{{ old('elevator') }}" placeholder="e.g. 2 Units">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label-admin">Stair</label>
                                <input type="text" name="stair" class="form-control-admin"
                                    value="{{ old('stair') }}" placeholder="e.g. 1 Staircase">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label-admin">Consultant</label>
                                <input type="text" name="consultant" class="form-control-admin"
                                    value="{{ old('consultant') }}" placeholder="Consultant name">
                            </div>

                            <div class="col-12">
                                <label class="form-label-admin">Video URL</label>
                                <input type="text" name="video" class="form-control-admin"
                                    value="{{ old('video') }}" placeholder="https://youtube.com/...">
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Amenities --}}
                <div class="form-card mb-4">
                    <div class="form-card-header">
                        <i class="fas fa-th-list"></i> Amenities
                        <span class="ms-auto badge-count" id="amenityCount">0 selected</span>
                    </div>
                    <div class="form-card-body">
                        @if ($amenityTemplates->count() > 0)
                            <div id="selectedAmenityList" style="display:none;" class="mb-3">
                                <p class="form-label-admin mb-2">
                                    <i class="fas fa-grip-vertical me-1" style="color:var(--primary)"></i>
                                    Selected — drag to reorder:
                                </p>
                                <div id="sortableSelected" class="sortable-selected-wrap"></div>
                            </div>
                            <div id="pickerDivider" class="picker-divider mb-3" style="display:none;"></div>
                            <div class="mb-2">
                                <input type="text" id="amenitySearch" class="form-control-admin"
                                    placeholder="🔍 Search amenities...">
                            </div>
                            <div class="amenity-checkbox-grid" id="amenityGrid">
                                @foreach ($amenityTemplates as $tpl)
                                    <div class="amenity-check-card" data-title="{{ strtolower($tpl->title) }}"
                                        data-id="{{ $tpl->id }}">
                                        <input type="checkbox" class="amenity-checkbox d-none"
                                            value="{{ $tpl->id }}" data-title="{{ $tpl->title }}"
                                            data-icon="{{ $tpl->icon ? asset($tpl->icon) : '' }}">
                                        <div class="amenity-check-icon">
                                            @if ($tpl->icon)
                                                <img src="{{ asset($tpl->icon) }}" alt="{{ $tpl->title }}">
                                            @else
                                                <i class="fas fa-star"></i>
                                            @endif
                                        </div>
                                        <span class="amenity-check-title">{{ $tpl->title }}</span>
                                        <div class="amenity-check-tick"><i class="fas fa-check"></i></div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-inbox" style="font-size:2rem; opacity:0.3;"></i>
                                <p class="mt-2 mb-0" style="font-size:0.85rem;">
                                    No amenity templates found.
                                    <a href="{{ route('amenities.index') }}" class="text-primary">Add templates
                                        first.</a>
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Dynamic Features (Tabs) --}}
                <div class="form-card mb-4">
                    <div class="form-card-header">
                        <i class="fas fa-layer-group"></i> Dynamic Features
                    </div>
                    <div class="form-card-body p-0">
                        <ul class="nav nav-tabs admin-tabs" id="dynamicFeaturesTab" role="tablist" style="padding: 0 1.5rem; border-bottom: 2px solid var(--border); background: rgba(15,90,158,0.02);">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs" type="button" role="tab">Specifications</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="approvals-tab" data-bs-toggle="tab" data-bs-target="#approvals" type="button" role="tab">Approvals</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="nearby-tab" data-bs-toggle="tab" data-bs-target="#nearby" type="button" role="tab">Nearby Places</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="progress-tab" data-bs-toggle="tab" data-bs-target="#progress" type="button" role="tab">Progress Updates</button>
                            </li>
                        </ul>
                        
                        <div class="tab-content p-4" id="dynamicFeaturesTabContent">
                            {{-- Specs Tab --}}
                            <div class="tab-pane fade show active" id="specs" role="tabpanel">
                                <div id="specsContainer">
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addSpecRow()"><i class="fas fa-plus"></i> Add Specification</button>
                            </div>
                            
                            {{-- Approvals Tab --}}
                            <div class="tab-pane fade" id="approvals" role="tabpanel">
                                <div id="approvalsContainer">
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addApprovalRow()"><i class="fas fa-plus"></i> Add Approval</button>
                            </div>
                            
                            {{-- Nearby Places Tab --}}
                            <div class="tab-pane fade" id="nearby" role="tabpanel">
                                <div id="nearbyContainer">
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addNearbyRow()"><i class="fas fa-plus"></i> Add Nearby Place</button>
                            </div>
                            
                            {{-- Progress Updates Tab --}}
                            <div class="tab-pane fade" id="progress" role="tabpanel">
                                <div id="progressContainer">
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addProgressRow()"><i class="fas fa-plus"></i> Add Progress Update</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Current Images --}}
                <div class="form-card mb-4">
                    <div class="form-card-header">
                        <i class="fas fa-image"></i> Current Images
                        <span class="ms-auto badge-count" id="currentImgCount">0 selected</span>
                    </div>
                    <div class="form-card-body">
                        <div class="drop-zone" id="currentImgZone" data-input="currentImagesInput">
                            <input type="file" name="current_images[]" id="currentImagesInput"
                                class="drop-zone__input" accept="image/*" multiple>
                            <div class="drop-zone__inner">
                                <div class="drop-zone__icon"><i class="fas fa-cloud-upload-alt"></i></div>
                                <p class="drop-zone__text">Drag & drop images here</p>
                                <p class="drop-zone__sub">or</p>
                                <label for="currentImagesInput" class="drop-zone__btn">
                                    <i class="fas fa-folder-open me-1"></i> Browse Files
                                </label>
                                <p class="drop-zone__hint">JPG, PNG, WEBP — multiple allowed</p>
                            </div>
                        </div>
                        <div id="currentImgPreviews" class="img-preview-grid mt-3"></div>
                    </div>
                </div>

                {{-- Promo Images --}}
                <div class="form-card mb-4">
                    <div class="form-card-header">
                        <i class="fas fa-star"></i> Promo Images
                        <span class="ms-auto badge-count" id="promoImgCount">0 selected</span>
                    </div>
                    <div class="form-card-body">
                        <div class="drop-zone" id="promoImgZone" data-input="promoImagesInput">
                            <input type="file" name="promo_images[]" id="promoImagesInput" class="drop-zone__input"
                                accept="image/*" multiple>
                            <div class="drop-zone__inner">
                                <div class="drop-zone__icon"><i class="fas fa-cloud-upload-alt"></i></div>
                                <p class="drop-zone__text">Drag & drop images here</p>
                                <p class="drop-zone__sub">or</p>
                                <label for="promoImagesInput" class="drop-zone__btn">
                                    <i class="fas fa-folder-open me-1"></i> Browse Files
                                </label>
                                <p class="drop-zone__hint">JPG, PNG, WEBP — multiple allowed</p>
                            </div>
                        </div>
                        <div id="promoImgPreviews" class="img-preview-grid mt-3"></div>
                    </div>
                </div>

            </div>{{-- /col-lg-8 --}}

            {{-- ══════ RIGHT COLUMN ══════ --}}
            <div class="col-lg-4">

                {{-- Hero Image --}}
                <div class="form-card mb-4">
                    <div class="form-card-header"><i class="fas fa-image"></i> Hero Image</div>
                    <div class="form-card-body">
                        <div class="drop-zone drop-zone--single" id="heroZone" data-input="heroImageInput">
                            <input type="file" name="hero_image" id="heroImageInput" class="drop-zone__input"
                                accept="image/*">
                            <div class="drop-zone__inner">
                                <div class="drop-zone__icon"><i class="fas fa-panorama"></i></div>
                                <p class="drop-zone__text">Drag & drop hero image</p>
                                <p class="drop-zone__sub">or</p>
                                <label for="heroImageInput" class="drop-zone__btn">
                                    <i class="fas fa-folder-open me-1"></i> Browse
                                </label>
                                <p class="drop-zone__hint">JPG, PNG, WEBP</p>
                                <p class="drop-zone__hint"
                                    style="color:var(--primary); font-weight:700; margin-top:0.25rem;">
                                    <i class="fas fa-ruler-combined me-1"></i>Recommended: 1500 × 750 px
                                </p>
                            </div>
                            <div class="drop-zone__preview" id="heroPreview" style="display:none;">
                                <img id="heroPreviewImg" src="" alt="Hero Preview">
                                <button type="button" class="drop-zone__clear" data-target="heroImageInput"
                                    data-zone="heroZone">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Featured Image --}}
                <div class="form-card mb-4">
                    <div class="form-card-header"><i class="fas fa-star"></i> Featured Image</div>
                    <div class="form-card-body">
                        <div class="drop-zone drop-zone--single" id="featuredZone" data-input="featuredImageInput">
                            <input type="file" name="featured_image" id="featuredImageInput" class="drop-zone__input"
                                accept="image/*">
                            <div class="drop-zone__inner">
                                <div class="drop-zone__icon"><i class="fas fa-image"></i></div>
                                <p class="drop-zone__text">Drag & drop featured image</p>
                                <p class="drop-zone__sub">or</p>
                                <label for="featuredImageInput" class="drop-zone__btn">
                                    <i class="fas fa-folder-open me-1"></i> Browse
                                </label>
                                <p class="drop-zone__hint">JPG, PNG, WEBP</p>
                                <p class="drop-zone__hint"
                                    style="color:var(--primary); font-weight:700; margin-top:0.25rem;">
                                    <i class="fas fa-ruler-combined me-1"></i>Recommended: 450 × 700 px
                                </p>
                            </div>
                            <div class="drop-zone__preview" id="featuredPreview" style="display:none;">
                                <img id="featuredPreviewImg" src="" alt="Featured Preview">
                                <button type="button" class="drop-zone__clear" data-target="featuredImageInput"
                                    data-zone="featuredZone">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PDFs --}}
                <div class="form-card mb-4">
                    <div class="form-card-header"><i class="fas fa-file-pdf"></i> Documents (PDF)</div>
                    <div class="form-card-body">

                        {{-- Floor Plan --}}
                        <div class="mb-3">
                            <label class="form-label-admin">Floor Plan (PDF)</label>
                            <div class="drop-zone drop-zone--pdf" id="floorPlanZone" data-input="floorPlanInput">
                                <input type="file" name="floor_plan" id="floorPlanInput" class="drop-zone__input"
                                    accept=".pdf">
                                <div class="drop-zone__inner drop-zone__inner--pdf">
                                    <div class="drop-zone__icon drop-zone__icon--pdf">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>
                                    <p class="drop-zone__text">Drag & drop PDF</p>
                                    <label for="floorPlanInput" class="drop-zone__btn drop-zone__btn--sm">
                                        <i class="fas fa-folder-open me-1"></i> Browse
                                    </label>
                                </div>
                                <div class="drop-zone__pdf-info" id="floorPlanInfo" style="display:none;">
                                    <div class="pdf-info-icon"><i class="fas fa-file-pdf"></i></div>
                                    <div class="pdf-info-body">
                                        <span class="pdf-info-name" id="floorPlanName"></span>
                                        <span class="pdf-info-size" id="floorPlanSize"></span>
                                    </div>
                                    <button type="button" class="drop-zone__clear drop-zone__clear--pdf"
                                        data-target="floorPlanInput" data-zone="floorPlanZone">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Features PDF --}}
                        <div>
                            <label class="form-label-admin">Features (PDF)</label>
                            <div class="drop-zone drop-zone--pdf" id="featuresZone" data-input="featuresInput">
                                <input type="file" name="features" id="featuresInput" class="drop-zone__input"
                                    accept=".pdf">
                                <div class="drop-zone__inner drop-zone__inner--pdf">
                                    <div class="drop-zone__icon drop-zone__icon--pdf">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>
                                    <p class="drop-zone__text">Drag & drop PDF</p>
                                    <label for="featuresInput" class="drop-zone__btn drop-zone__btn--sm">
                                        <i class="fas fa-folder-open me-1"></i> Browse
                                    </label>
                                </div>
                                <div class="drop-zone__pdf-info" id="featuresInfo" style="display:none;">
                                    <div class="pdf-info-icon"><i class="fas fa-file-pdf"></i></div>
                                    <div class="pdf-info-body">
                                        <span class="pdf-info-name" id="featuresName"></span>
                                        <span class="pdf-info-size" id="featuresPdfSize"></span>
                                    </div>
                                    <button type="button" class="drop-zone__clear drop-zone__clear--pdf"
                                        data-target="featuresInput" data-zone="featuresZone">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- SEO Fields --}}
                <div class="form-card mb-4">
                    <div class="form-card-header"><i class="fas fa-search"></i> SEO Settings</div>
                    <div class="form-card-body">
                        <div class="mb-3">
                            <label class="form-label-admin">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control-admin" value="{{ old('meta_title') }}" placeholder="SEO Title">
                        </div>
                        <div class="mb-3">
                            <label class="form-label-admin">Meta Description</label>
                            <textarea name="meta_description" class="form-control-admin" rows="3" placeholder="SEO Description">{{ old('meta_description') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-admin">Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control-admin" value="{{ old('meta_keywords') }}" placeholder="e.g. real estate, apartment">
                        </div>
                    </div>
                </div>

                {{-- Settings --}}
                <div class="form-card mb-4">
                    <div class="form-card-header"><i class="fas fa-cog"></i> Settings</div>
                    <div class="form-card-body">
                        <label class="toggle-switch">
                            <input type="checkbox" name="is_featured" value="1"
                                {{ old('is_featured') ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                            <span class="toggle-label">Featured Project</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-save me-2"></i>Save Project
                </button>

            </div>{{-- /col-lg-4 --}}

        </div>{{-- /row --}}
    </form>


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
                width: 56px;
                height: 56px;
                border-radius: 14px;
                background: rgba(15, 90, 158, 0.1);
                border: 2px solid rgba(15, 90, 158, 0.2);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.5rem;
                color: var(--primary);
                margin-bottom: 0.3rem;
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
        <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
        <script>
            (function() {
                'use strict';

                /* ══════════════════════════════════════════
                   QUILL EDITOR
                ══════════════════════════════════════════ */
                var quill = new Quill('#quillEditor', {
                    theme: 'snow',
                    placeholder: 'Write project details here...',
                    modules: {
                        toolbar: [
                            [{
                                header: [1, 2, 3, 4, false]
                            }],
                            ['bold', 'italic', 'underline', 'strike'],
                            [{
                                color: []
                            }, {
                                background: []
                            }],
                            [{
                                align: []
                            }],
                            [{
                                list: 'ordered'
                            }, {
                                list: 'bullet'
                            }],
                            [{
                                indent: '-1'
                            }, {
                                indent: '+1'
                            }],
                            ['link', 'blockquote', 'code-block'],
                            ['clean']
                        ]
                    }
                });

                var oldDetails = document.getElementById('detailsHidden').value;
                if (oldDetails) {
                    quill.clipboard.dangerouslyPasteHTML(oldDetails);
                }


                /* ══════════════════════════════════════════
                   AMENITIES
                ══════════════════════════════════════════ */
                var selectedIds = [];
                var selectedMeta = {};

                var $grid = document.getElementById('amenityGrid');
                var $selList = document.getElementById('selectedAmenityList');
                var $sortable = document.getElementById('sortableSelected');
                var $divider = document.getElementById('pickerDivider');
                var $badge = document.getElementById('amenityCount');
                var $search = document.getElementById('amenitySearch');

                if ($sortable) {
                    Sortable.create($sortable, {
                        handle: '.drag-handle',
                        animation: 150,
                        ghostClass: 'sortable-ghost',
                        onEnd: rebuildOrder
                    });
                }

                if ($grid) {
                    $grid.querySelectorAll('.amenity-check-card').forEach(function(card) {
                        card.addEventListener('click', function() {
                            var id = parseInt(card.dataset.id);
                            var cb = card.querySelector('.amenity-checkbox');
                            var title = cb.dataset.title;
                            var icon = cb.dataset.icon;

                            if (selectedIds.includes(id)) {
                                selectedIds = selectedIds.filter(function(x) {
                                    return x !== id;
                                });
                                delete selectedMeta[id];
                                card.classList.remove('checked');
                                cb.checked = false;
                            } else {
                                selectedIds.push(id);
                                selectedMeta[id] = {
                                    title: title,
                                    icon: icon
                                };
                                card.classList.add('checked');
                                cb.checked = true;
                            }
                            renderSelected();
                            updateBadge();
                        });
                    });
                }

                function renderSelected() {
                    if (!$sortable) return;
                    $sortable.innerHTML = '';
                    selectedIds.forEach(function(id, index) {
                        var meta = selectedMeta[id];
                        var row = document.createElement('div');
                        row.className = 'sel-amenity-row';
                        row.dataset.id = id;
                        var iconHtml = meta.icon ? '<img src="' + meta.icon + '" alt="">' :
                            '<i class="fas fa-star"></i>';
                        row.innerHTML =
                            '<span class="drag-handle"><i class="fas fa-grip-vertical"></i></span>' +
                            '<div class="sel-icon">' + iconHtml + '</div>' +
                            '<span class="sel-title">' + meta.title + '</span>' +
                            '<span class="sel-pos">#' + (index + 1) + '</span>' +
                            '<button type="button" class="sel-remove" data-id="' + id +
                            '"><i class="fas fa-times"></i></button>';
                        $sortable.appendChild(row);
                    });

                    $sortable.querySelectorAll('.sel-remove').forEach(function(btn) {
                        btn.addEventListener('click', function() {
                            var rid = parseInt(btn.dataset.id);
                            selectedIds = selectedIds.filter(function(x) {
                                return x !== rid;
                            });
                            delete selectedMeta[rid];
                            var card = $grid ? $grid.querySelector('[data-id="' + rid + '"]') : null;
                            if (card) {
                                card.classList.remove('checked');
                                card.querySelector('.amenity-checkbox').checked = false;
                            }
                            renderSelected();
                            updateBadge();
                        });
                    });

                    if ($selList) $selList.style.display = selectedIds.length > 0 ? '' : 'none';
                    if ($divider) $divider.style.display = selectedIds.length > 0 ? '' : 'none';
                }

                function rebuildOrder() {
                    var newIds = [];
                    $sortable.querySelectorAll('.sel-amenity-row').forEach(function(r) {
                        newIds.push(parseInt(r.dataset.id));
                    });
                    selectedIds = newIds;
                    renderSelected();
                }

                function updateBadge() {
                    if ($badge) $badge.textContent = selectedIds.length + ' selected';
                }

                if ($search) {
                    $search.addEventListener('input', function() {
                        var q = this.value.toLowerCase().trim();
                        document.querySelectorAll('.amenity-check-card').forEach(function(c) {
                            c.classList.toggle('hidden-by-search', q !== '' && !c.dataset.title.includes(
                                q));
                        });
                    });
                }


                /* ══════════════════════════════════════════
                   DROP ZONE — UTILITY FUNCTIONS
                ══════════════════════════════════════════ */

                /** Format bytes → KB / MB */
                function fmtSize(bytes) {
                    if (bytes < 1024) return bytes + ' B';
                    if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
                    return (bytes / 1048576).toFixed(1) + ' MB';
                }

                /** Add drag-over highlight to any drop zone */
                function addDragHighlight(zone) {
                    zone.addEventListener('dragover', function(e) {
                        e.preventDefault();
                        zone.classList.add('is-dragover');
                    });
                    zone.addEventListener('dragleave', function() {
                        zone.classList.remove('is-dragover');
                    });
                    zone.addEventListener('drop', function(e) {
                        e.preventDefault();
                        zone.classList.remove('is-dragover');
                    });
                }


                /* ══════════════════════════════════════════
                   DROP ZONE — SINGLE IMAGE (Hero / Featured)
                ══════════════════════════════════════════ */
                function initSingleImageZone(cfg) {
                    /* cfg: { zoneId, inputId, previewId, imgId } */
                    var zone = document.getElementById(cfg.zoneId);
                    var input = document.getElementById(cfg.inputId);
                    var preview = document.getElementById(cfg.previewId);
                    var imgEl = document.getElementById(cfg.imgId);
                    if (!zone || !input) return;

                    addDragHighlight(zone);

                    function loadFile(file) {
                        if (!file || !file.type.startsWith('image/')) return;
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            imgEl.src = e.target.result;
                            preview.style.display = '';
                            zone.querySelector('.drop-zone__inner').style.display = 'none';
                        };
                        reader.readAsDataURL(file);
                    }

                    input.addEventListener('change', function() {
                        if (this.files[0]) loadFile(this.files[0]);
                    });

                    zone.addEventListener('drop', function(e) {
                        var file = e.dataTransfer.files[0];
                        if (file) {
                            var dt = new DataTransfer();
                            dt.items.add(file);
                            input.files = dt.files;
                            loadFile(file);
                        }
                    });

                    // Clear button
                    zone.querySelectorAll('.drop-zone__clear').forEach(function(btn) {
                        btn.addEventListener('click', function() {
                            input.value = '';
                            imgEl.src = '';
                            preview.style.display = 'none';
                            zone.querySelector('.drop-zone__inner').style.display = '';
                        });
                    });
                }

                initSingleImageZone({
                    zoneId: 'heroZone',
                    inputId: 'heroImageInput',
                    previewId: 'heroPreview',
                    imgId: 'heroPreviewImg'
                });
                initSingleImageZone({
                    zoneId: 'featuredZone',
                    inputId: 'featuredImageInput',
                    previewId: 'featuredPreview',
                    imgId: 'featuredPreviewImg'
                });


                /* ══════════════════════════════════════════
                   DROP ZONE — PDF
                ══════════════════════════════════════════ */
                function initPdfZone(cfg) {
                    /* cfg: { zoneId, inputId, infoId, nameId, sizeId } */
                    var zone = document.getElementById(cfg.zoneId);
                    var input = document.getElementById(cfg.inputId);
                    var info = document.getElementById(cfg.infoId);
                    var nameEl = document.getElementById(cfg.nameId);
                    var sizeEl = document.getElementById(cfg.sizeId);
                    if (!zone || !input) return;

                    addDragHighlight(zone);

                    function loadFile(file) {
                        if (!file || file.type !== 'application/pdf') return;
                        nameEl.textContent = file.name;
                        sizeEl.textContent = fmtSize(file.size);
                        info.style.display = '';
                        zone.querySelector('.drop-zone__inner').style.display = 'none';
                    }

                    input.addEventListener('change', function() {
                        if (this.files[0]) loadFile(this.files[0]);
                    });

                    zone.addEventListener('drop', function(e) {
                        var file = e.dataTransfer.files[0];
                        if (file) {
                            var dt = new DataTransfer();
                            dt.items.add(file);
                            input.files = dt.files;
                            loadFile(file);
                        }
                    });

                    zone.querySelectorAll('.drop-zone__clear').forEach(function(btn) {
                        btn.addEventListener('click', function() {
                            input.value = '';
                            info.style.display = 'none';
                            zone.querySelector('.drop-zone__inner').style.display = '';
                        });
                    });
                }

                initPdfZone({
                    zoneId: 'floorPlanZone',
                    inputId: 'floorPlanInput',
                    infoId: 'floorPlanInfo',
                    nameId: 'floorPlanName',
                    sizeId: 'floorPlanSize'
                });
                initPdfZone({
                    zoneId: 'featuresZone',
                    inputId: 'featuresInput',
                    infoId: 'featuresInfo',
                    nameId: 'featuresName',
                    sizeId: 'featuresPdfSize'
                });


                /* ══════════════════════════════════════════
                   DROP ZONE — MULTI IMAGE (Current / Promo)
                ══════════════════════════════════════════ */
                function initMultiImageZone(cfg) {
                    /* cfg: { zoneId, inputId, previewId, countId } */
                    var zone = document.getElementById(cfg.zoneId);
                    var input = document.getElementById(cfg.inputId);
                    var previewDiv = document.getElementById(cfg.previewId);
                    var countBadge = document.getElementById(cfg.countId);
                    if (!zone || !input) return;

                    var fileList = [];

                    addDragHighlight(zone);

                    function syncInput() {
                        var dt = new DataTransfer();
                        fileList.forEach(function(f) {
                            dt.items.add(f);
                        });
                        input.files = dt.files;
                    }

                    function updateCount() {
                        if (countBadge) countBadge.textContent = fileList.length + ' selected';
                    }

                    function renderPreviews() {
                        previewDiv.innerHTML = '';
                        fileList.forEach(function(file, i) {
                            var reader = new FileReader();
                            reader.onload = function(e) {
                                var item = document.createElement('div');
                                item.className = 'img-preview-item';
                                item.innerHTML =
                                    '<img src="' + e.target.result + '" alt="">' +
                                    '<button type="button" class="img-preview-remove" data-idx="' + i +
                                    '"><i class="fas fa-times"></i></button>' +
                                    '<span class="img-preview-num">' + (i + 1) + '</span>';
                                item.querySelector('.img-preview-remove').addEventListener('click', function() {
                                    fileList.splice(parseInt(this.dataset.idx), 1);
                                    syncInput();
                                    renderPreviews();
                                    updateCount();
                                });
                                previewDiv.appendChild(item);
                            };
                            reader.readAsDataURL(file);
                        });
                    }

                    function addFiles(files) {
                        Array.from(files).forEach(function(f) {
                            if (f.type.startsWith('image/')) fileList.push(f);
                        });
                        syncInput();
                        renderPreviews();
                        updateCount();
                    }

                    input.addEventListener('change', function() {
                        addFiles(this.files);
                    });
                    zone.addEventListener('drop', function(e) {
                        addFiles(e.dataTransfer.files);
                    });
                }

                initMultiImageZone({
                    zoneId: 'currentImgZone',
                    inputId: 'currentImagesInput',
                    previewId: 'currentImgPreviews',
                    countId: 'currentImgCount'
                });
                initMultiImageZone({
                    zoneId: 'promoImgZone',
                    inputId: 'promoImagesInput',
                    previewId: 'promoImgPreviews',
                    countId: 'promoImgCount'
                });


                /* ══════════════════════════════════════════
                   DYNAMIC FEATURES TABS
                ══════════════════════════════════════════ */
                
                // Initialize remove row buttons
                document.addEventListener('click', function(e) {
                    if(e.target.closest('.remove-row')) {
                        e.target.closest('.dynamic-row').remove();
                    }
                });

                let specIndex = 0;
                window.addSpecRow = function() {
                    const html = `
                        <div class="row g-2 mb-2 dynamic-row">
                            <div class="col-5">
                                <input type="text" name="specifications[${specIndex}][name]" class="form-control-admin" placeholder="Name (e.g. Structure)" required>
                            </div>
                            <div class="col-6">
                                <input type="text" name="specifications[${specIndex}][value]" class="form-control-admin" placeholder="Value (e.g. RCC Frame)" required>
                            </div>
                            <div class="col-1 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-row" style="padding: 0.65rem;"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    `;
                    document.getElementById('specsContainer').insertAdjacentHTML('beforeend', html);
                    specIndex++;
                };

                let approvalIndex = 0;
                window.addApprovalRow = function() {
                    const html = `
                        <div class="row g-2 mb-2 dynamic-row align-items-center">
                            <div class="col-5">
                                <input type="text" name="approvals[${approvalIndex}][name]" class="form-control-admin" placeholder="Name (e.g. RAJUK)" required>
                            </div>
                            <div class="col-6">
                                <input type="file" name="approvals[${approvalIndex}][logo]" class="form-control-admin" accept="image/*" required>
                            </div>
                            <div class="col-1 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-row" style="padding: 0.65rem;"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    `;
                    document.getElementById('approvalsContainer').insertAdjacentHTML('beforeend', html);
                    approvalIndex++;
                };

                let nearbyIndex = 0;
                window.addNearbyRow = function() {
                    const html = `
                        <div class="row g-2 mb-2 dynamic-row">
                            <div class="col-4">
                                <input type="text" name="nearby_places[${nearbyIndex}][type]" class="form-control-admin" placeholder="Type (e.g. School)" required>
                            </div>
                            <div class="col-4">
                                <input type="text" name="nearby_places[${nearbyIndex}][name]" class="form-control-admin" placeholder="Name" required>
                            </div>
                            <div class="col-3">
                                <input type="text" name="nearby_places[${nearbyIndex}][distance]" class="form-control-admin" placeholder="Distance (e.g. 2km)">
                            </div>
                            <div class="col-1 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-row" style="padding: 0.65rem;"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    `;
                    document.getElementById('nearbyContainer').insertAdjacentHTML('beforeend', html);
                    nearbyIndex++;
                };

                let progressIndex = 0;
                window.addProgressRow = function() {
                    const html = `
                        <div class="row g-2 mb-3 dynamic-row border p-2 rounded position-relative">
                            <button type="button" class="btn btn-sm btn-danger remove-row position-absolute top-0 end-0 m-1" style="width:auto; padding: 0.2rem 0.5rem;"><i class="fas fa-times"></i></button>
                            <div class="col-md-6">
                                <label class="form-label-admin">Title <span class="req">*</span></label>
                                <input type="text" name="progress_updates[${progressIndex}][title]" class="form-control-admin" placeholder="Update Title" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-admin">Date <span class="req">*</span></label>
                                <input type="date" name="progress_updates[${progressIndex}][date]" class="form-control-admin" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-admin">Description</label>
                                <textarea name="progress_updates[${progressIndex}][description]" class="form-control-admin" rows="2"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-admin">Image</label>
                                <input type="file" name="progress_updates[${progressIndex}][image]" class="form-control-admin" accept="image/*">
                            </div>
                        </div>
                    `;
                    document.getElementById('progressContainer').insertAdjacentHTML('beforeend', html);
                    progressIndex++;
                };

                /* ══════════════════════════════════════════
                   FORM SUBMIT
                ══════════════════════════════════════════ */
                document.getElementById('projectForm').addEventListener('submit', function() {
                    document.getElementById('detailsHidden').value = quill.root.innerHTML;

                    this.querySelectorAll('.amenity-inject').forEach(function(el) {
                        el.remove();
                    });
                    var form = this;
                    selectedIds.forEach(function(id) {
                        var inp = document.createElement('input');
                        inp.type = 'hidden';
                        inp.name = 'amenity_ids[]';
                        inp.className = 'amenity-inject';
                        inp.value = id;
                        form.appendChild(inp);
                    });
                });

            })();
        </script>
    @endpush

@endsection
