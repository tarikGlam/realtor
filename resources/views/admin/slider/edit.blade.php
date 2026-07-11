@extends('admin.layouts.master')

@section('content')
<style>
    :root {
        --primary: #0066cc;
        --primary-light: #3399ff;
        --secondary: #00d4ff;
        --success: #10b981;
        --danger: #ef4444;
        --bg-primary: #f8f9fc;
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --border-color: #e5e7eb;
        --white: #ffffff;
    }

    * {
        font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    body {
        background: linear-gradient(135deg, var(--bg-primary) 0%, #f3f4f8 100%);
    }

    .slider-form-container {
        min-height: 100vh;
        padding: 3rem 0;
    }

    .header-nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        gap: 1rem;
    }

    .form-header h1 {
        font-size: 2.2rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -1px;
        margin-bottom: 0.3rem;
    }

    .form-header p {
        font-size: 1rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.8rem 1.5rem;
        background: var(--border-color);
        color: var(--text-primary);
        text-decoration: none;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 2px solid var(--border-color);
    }

    .back-button:hover {
        background: var(--text-primary);
        color: var(--white);
        transform: translateX(-3px);
        text-decoration: none;
    }

    .form-card {
        background: var(--white);
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(15,23,42,0.08);
        border: 1px solid rgba(0,102,204,0.08);
        position: relative;
        overflow: hidden;
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
    }

    .form-body { padding: 3rem; }

    .form-group { margin-bottom: 2rem; }

    .form-group label {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-group label i {
        font-size: 1.1rem;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Current Image */
    .current-image-box {
        margin-bottom: 1.2rem;
        padding: 1.2rem 1.5rem;
        background: linear-gradient(135deg, rgba(16,185,129,0.07) 0%, rgba(52,211,153,0.07) 100%);
        border: 1px solid rgba(16,185,129,0.25);
        border-radius: 12px;
    }

    .current-image-box .label-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--success);
        margin-bottom: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .current-img {
        max-width: 100%;
        max-height: 260px;
        border-radius: 10px;
        object-fit: cover;
        display: block;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }

    /* Upload Area */
    .upload-area {
        border: 2px dashed var(--primary);
        border-radius: 12px;
        padding: 2rem 1.5rem;
        text-align: center;
        background: linear-gradient(135deg, rgba(0,102,204,0.04) 0%, rgba(0,212,255,0.04) 100%);
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .upload-area:hover {
        background: linear-gradient(135deg, rgba(0,102,204,0.09) 0%, rgba(0,212,255,0.09) 100%);
    }

    .upload-area.dragover {
        background: rgba(0,102,204,0.12);
        border-color: var(--secondary);
    }

    .upload-area input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }

    .upload-icon { font-size: 2.5rem; margin-bottom: 0.6rem; }
    .upload-text { font-size: 0.95rem; font-weight: 600; color: var(--primary); margin-bottom: 0.3rem; }
    .upload-hint { font-size: 0.8rem; color: var(--text-secondary); }

    .upload-filename {
        display: none;
        margin-top: 0.8rem;
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--success);
        word-break: break-all;
    }

    .replace-note {
        display: block;
        margin-top: 0.5rem;
        font-size: 0.82rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    /* New Image Preview */
    .image-preview-container {
        margin-top: 1.2rem;
        padding: 1.2rem 1.5rem;
        background: linear-gradient(135deg, rgba(0,102,204,0.05) 0%, rgba(0,212,255,0.05) 100%);
        border-radius: 12px;
        border: 1px solid rgba(0,102,204,0.2);
    }

    .image-preview-label {
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.7rem;
        font-size: 0.85rem;
    }

    .preview-image {
        max-width: 100%;
        max-height: 260px;
        border-radius: 10px;
        box-shadow: 0 6px 20px rgba(0,102,204,0.15);
        object-fit: cover;
        display: block;
    }

    /* Toggle Switch */
    .toggle-wrapper {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.2rem 1.5rem;
        background: linear-gradient(135deg, rgba(0,102,204,0.04) 0%, rgba(0,212,255,0.04) 100%);
        border-radius: 12px;
        border: 1px solid rgba(0,102,204,0.15);
    }

    .toggle-input {
        width: 56px;
        height: 30px;
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
        border-radius: 15px;
        background: var(--border-color);
        border: none;
        position: relative;
        transition: all 0.3s ease;
        outline: none;
        flex-shrink: 0;
    }

    .toggle-input::before {
        content: '';
        position: absolute;
        width: 24px;
        height: 24px;
        background: var(--white);
        border-radius: 12px;
        top: 3px;
        left: 3px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    }

    .toggle-input:checked {
        background: linear-gradient(135deg, var(--success), #34d399);
    }

    .toggle-input:checked::before { left: 29px; }

    .toggle-label-text {
        display: flex;
        flex-direction: column;
        cursor: pointer;
    }

    .toggle-label-text strong {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .toggle-label-text span {
        font-size: 0.82rem;
        color: var(--text-secondary);
        font-weight: 500;
        margin-top: 0.1rem;
    }

    .toggle-status {
        margin-left: auto;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }

    .toggle-status.active { background: rgba(16,185,129,0.15); color: var(--success); }
    .toggle-status.inactive { background: rgba(107,114,128,0.15); color: var(--text-secondary); }

    .invalid-feedback {
        display: block;
        color: var(--danger);
        font-size: 0.82rem;
        margin-top: 0.5rem;
        font-weight: 600;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2.5rem;
        padding-top: 2rem;
        border-top: 2px solid var(--border-color);
    }

    .btn {
        padding: 0.9rem 2rem;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: var(--white);
        box-shadow: 0 8px 25px rgba(0,102,204,0.3);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(0,102,204,0.4);
        color: var(--white);
        text-decoration: none;
    }

    .btn-secondary {
        background: var(--border-color);
        color: var(--text-primary);
        border: 2px solid var(--border-color);
    }

    .btn-secondary:hover {
        background: var(--text-primary);
        color: var(--white);
        transform: translateY(-3px);
        text-decoration: none;
    }

    .sidebar-card {
        background: var(--white);
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(15,23,42,0.06);
        overflow: hidden;
        border: 1px solid rgba(0,102,204,0.08);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .sidebar-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 35px rgba(15,23,42,0.1);
    }

    .sidebar-card-header {
        padding: 1rem 1.5rem;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: var(--white);
        font-weight: 700;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

    .sidebar-card-body {
        padding: 1.5rem;
        font-size: 0.88rem;
        line-height: 1.9;
        color: var(--text-secondary);
    }

    .sidebar-card-body strong { color: var(--text-primary); }

    .sidebar-tip {
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        margin-bottom: 0.8rem;
    }

    .sidebar-tip i { color: var(--primary); margin-top: 0.2rem; flex-shrink: 0; }

    @media (max-width: 768px) {
        .form-body { padding: 1.5rem; }
        .form-header h1 { font-size: 1.6rem; }
        .form-actions { flex-direction: column; }
        .btn { width: 100%; justify-content: center; }
        .header-nav { flex-direction: column-reverse; }
        .back-button { width: 100%; justify-content: center; }
    }
</style>

<div class="slider-form-container">
    <div class="container-fluid">

        <!-- Header -->
        <!-- Header -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box mb-3 d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">{{ __('Edit Slider') }}</h4>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('sliders.index') }}" class="btn btn-outline-secondary">
                            <x-tabler-arrow-left class="me-1" /> {{ __('Back to Sliders') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Main Form -->
            <div class="col-lg-8">
                <div class="form-card">
                    <div class="form-body">
                        <form action="{{ route('sliders.update', $slider->id) }}"
                              method="POST"
                              enctype="multipart/form-data"
                              id="sliderForm">
                            @csrf
                            @method('PUT')

                            <!-- Image Field -->
                            <div class="form-group">
                                <label for="image">
                                    <x-tabler-photo />
                                    Slider Image
                                </label>

                                {{-- Current Image --}}
                                @if($slider->image && file_exists(storage_path('app/public/' . $slider->image)))
                                    <div class="current-image-box">
                                        <div class="label-row">
                                            <x-tabler-circle-check /> Current Image
                                        </div>
                                        <img src="{{ asset($slider->image) }}"
                                             alt="Current Slider Image"
                                             class="current-img">
                                    </div>
                                @endif

                                {{-- Upload New --}}
                                <div class="upload-area" id="uploadArea">
                                    <input type="file"
                                           id="image"
                                           name="image"
                                           accept="image/*">
                                    <div class="upload-icon">🔄</div>
                                    <div class="upload-text">Click to replace image</div>
                                    <div class="upload-hint">{{ __('Leave empty to keep the current image') }}</div>
                                    <div class="upload-filename" id="uploadFilename"></div>
                                </div>
                                <span class="replace-note">
                                    <x-tabler-info-circle />
                                    Only upload if you want to replace the existing image.
                                </span>

                                @error('image')
                                    <div class="invalid-feedback">
                                        <x-tabler-alert-circle /> {{ $message }}
                                    </div>
                                @enderror

                                {{-- New Image Preview --}}
                                <div id="imagePreview" class="image-preview-container" style="display:none;">
                                    <div class="image-preview-label">
                                        <i class="fas fa-eye"></i> New Image Preview
                                    </div>
                                    <img id="previewImg" src="" alt="Preview" class="preview-image">
                                </div>
                            </div>

                            <!-- Active Status -->
                            <div class="form-group">
                                <label>
                                    <x-tabler-toggle-right />
                                    Visibility Status
                                </label>
                                <div class="toggle-wrapper">
                                    <input type="checkbox"
                                           class="toggle-input"
                                           id="is_active"
                                           name="is_active"
                                           value="1"
                                           {{ old('is_active', $slider->is_active) ? 'checked' : '' }}>
                                    <label class="toggle-label-text" for="is_active">
                                        <strong>{{ __('Show on Website') }}</strong>
                                        <span>{{ __('Only active sliders will be displayed to visitors') }}</span>
                                    </label>
                                    <span class="toggle-status {{ old('is_active', $slider->is_active) ? 'active' : 'inactive' }}" id="toggleStatus">
                                        {{ old('is_active', $slider->is_active) ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <x-tabler-device-floppy /> Update Slider
                                </button>
                                <a href="{{ route('sliders.index') }}" class="btn btn-secondary">
                                    <x-tabler-x /> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <x-tabler-ruler /> Image Guidelines
                    </div>
                    <div class="sidebar-card-body">
                        <div class="sidebar-tip">
                            <x-tabler-circle-check />
                            <div><strong>{{ __('Recommended Size:') }}</strong><br>1920 × 600 pixels</div>
                        </div>
                        <div class="sidebar-tip">
                            <x-tabler-circle-check />
                            <div><strong>Minimum Size:</strong><br>1280 × 400 pixels</div>
                        </div>
                        <div class="sidebar-tip">
                            <x-tabler-circle-check />
                            <div><strong>{{ __('Formats:') }}</strong><br>JPEG, PNG, GIF</div>
                        </div>
                        <div class="sidebar-tip">
                            <x-tabler-circle-check />
                            <div><strong>{{ __('Max File Size:') }}</strong><br>2 Megabytes</div>
                        </div>
                    </div>
                </div>

                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <x-tabler-bulb /> Edit Tips
                    </div>
                    <div class="sidebar-card-body">
                        <div class="sidebar-tip">
                            <x-tabler-info-circle />
                            <span>Leave the upload area empty to <strong>keep the current image</strong>.</span>
                        </div>
                        <div class="sidebar-tip">
                            <x-tabler-info-circle />
                            <span>Toggle <strong>{{ __('Active') }}</strong> to instantly show or hide this slider.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const imageInput   = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg   = document.getElementById('previewImg');
    const uploadArea   = document.getElementById('uploadArea');
    const uploadFilename = document.getElementById('uploadFilename');
    const toggleInput  = document.getElementById('is_active');
    const toggleStatus = document.getElementById('toggleStatus');

    // Image preview
    imageInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            uploadFilename.textContent = '✔ ' + this.files[0].name;
            uploadFilename.style.display = 'block';

            const reader = new FileReader();
            reader.onload = e => {
                previewImg.src = e.target.result;
                imagePreview.style.display = 'block';
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Drag & Drop
    uploadArea.addEventListener('dragover', e => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });
    uploadArea.addEventListener('dragleave', () => uploadArea.classList.remove('dragover'));
    uploadArea.addEventListener('drop', e => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        imageInput.files = e.dataTransfer.files;
        imageInput.dispatchEvent(new Event('change'));
    });

    // Toggle label
    toggleInput.addEventListener('change', function () {
        if (this.checked) {
            toggleStatus.textContent = '{{ __(\'Active\') }}';
            toggleStatus.className = 'toggle-status active';
        } else {
            toggleStatus.textContent = '{{ __(\'Inactive\') }}';
            toggleStatus.className = 'toggle-status inactive';
        }
    });
});
</script>
@endsection
