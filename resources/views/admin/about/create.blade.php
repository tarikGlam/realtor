@extends('admin.layouts.master')

@section('content')
<style>
    :root {
        --primary: #0066cc;
        --primary-light: #3399ff;
        --secondary: #00d4ff;
        --success: #10b981;
        --danger: #ef4444;
        --dark: #0f172a;
        --dark-secondary: #1e293b;
        --bg-primary: #f8f9fc;
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --border-color: #e5e7eb;
    }

    * {
        font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    body {
        background: linear-gradient(135deg, var(--bg-primary) 0%, #f3f4f8 100%);
    }

    .about-form-container {
        min-height: 100vh;
        padding: 3rem 0;
    }

    /* Page Header */
    .form-header {
        margin-bottom: 3rem;
        animation: fadeInDown 0.6s ease forwards;
    }

    .form-header h1 {
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -1px;
        margin-bottom: 0.5rem;
    }

    .form-header p {
        font-size: 1.1rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    /* Main Card */
    .form-card {
        background: var(--white);
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        border: 1px solid rgba(0, 102, 204, 0.08);
        animation: fadeInUp 0.7s ease forwards;
        position: relative;
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
    }

    .form-body {
        padding: 3rem;
    }

    /* Form Groups */
    .form-group {
        margin-bottom: 2rem;
        animation: fadeInUp 0.8s ease forwards;
    }

    .form-group:nth-child(1) { animation-delay: 0.1s; }
    .form-group:nth-child(2) { animation-delay: 0.2s; }
    .form-group:nth-child(3) { animation-delay: 0.3s; }
    .form-group:nth-child(4) { animation-delay: 0.4s; }
    .form-group:nth-child(5) { animation-delay: 0.5s; }

    .form-group label {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 1rem;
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

    .required-star {
        color: var(--danger);
        margin-left: 0.3rem;
    }

    /* Input Styling */
    .form-control,
    .custom-file-input,
    textarea {
        height: 50px;
        padding: 0.8rem 1rem;
        border: 2px solid var(--border-color);
        border-radius: 10px;
        font-size: 0.95rem;
        color: var(--text-primary);
        background: var(--white);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-family: inherit;
    }

    textarea {
        height: auto;
        resize: vertical;
        min-height: 120px;
    }

    .form-control:focus,
    textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(0, 102, 204, 0.1);
        outline: none;
    }

    .form-control::placeholder {
        color: var(--text-secondary);
    }

    /* Custom File Input */
    .custom-file {
        position: relative;
        display: block;
        margin-bottom: 1rem;
    }

    .custom-file-input {
        display: none;
    }

    .custom-file-label {
        display: block;
        padding: 0.8rem 1rem;
        background: linear-gradient(135deg, rgba(0, 102, 204, 0.05) 0%, rgba(0, 212, 255, 0.05) 100%);
        border: 2px dashed var(--primary);
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        font-weight: 600;
        color: var(--primary);
        position: relative;
    }

    .custom-file-label::before {
        content: '📁';
        font-size: 1.5rem;
        display: block;
        margin-bottom: 0.5rem;
    }

    .custom-file-input:focus ~ .custom-file-label {
        border-color: var(--primary);
        background: linear-gradient(135deg, rgba(0, 102, 204, 0.1) 0%, rgba(0, 212, 255, 0.1) 100%);
        box-shadow: 0 0 0 4px rgba(0, 102, 204, 0.1);
    }

    .custom-file-input ~ .custom-file-label::after {
        content: '';
    }

    /* Image Preview */
    .image-preview-container {
        margin-top: 1.5rem;
        padding: 1.5rem;
        background: linear-gradient(135deg, rgba(0, 102, 204, 0.05) 0%, rgba(0, 212, 255, 0.05) 100%);
        border-radius: 12px;
        border: 1px solid rgba(0, 102, 204, 0.2);
    }

    .image-preview-label {
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .image-preview-label i {
        color: var(--primary);
    }

    .preview-image {
        max-width: 350px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 102, 204, 0.15);
        transition: transform 0.3s ease;
    }

    .preview-image:hover {
        transform: scale(1.02);
    }

    /* Helper Text */
    .form-text {
        display: block;
        margin-top: 0.5rem;
        font-size: 0.85rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    /* Error Messages */
    .invalid-feedback {
        display: block;
        color: var(--danger);
        font-size: 0.85rem;
        margin-top: 0.5rem;
        font-weight: 600;
    }

    .is-invalid {
        border-color: var(--danger) !important;
    }

    .is-invalid:focus {
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1) !important;
    }

    /* Toggle Switch */
    .custom-control-input {
        width: 60px;
        height: 32px;
        cursor: pointer;
        appearance: none;
        border-radius: 16px;
        background: var(--border-color);
        border: none;
        position: relative;
        transition: all 0.3s ease;
        outline: none;
    }

    .custom-control-input::before {
        content: '';
        position: absolute;
        width: 28px;
        height: 28px;
        background: var(--white);
        border-radius: 14px;
        top: 2px;
        left: 2px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .custom-control-input:checked {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
    }

    .custom-control-input:checked::before {
        left: 30px;
    }

    .custom-control-label {
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.8rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-left: 0.5rem;
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2.5rem;
        padding-top: 2rem;
        border-top: 2px solid var(--border-color);
        animation: fadeInUp 0.9s ease forwards;
    }

    .btn {
        padding: 0.9rem 2rem;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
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
        box-shadow: 0 10px 30px rgba(0, 102, 204, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(0, 102, 204, 0.4);
    }

    .btn-primary:active {
        transform: translateY(-1px);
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
    }

    /* Sidebar */
    .form-sidebar {
        animation: fadeInRight 0.8s ease forwards;
    }

    .sidebar-card {
        background: var(--white);
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        border: 1px solid rgba(0, 102, 204, 0.08);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .sidebar-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 40px rgba(15, 23, 42, 0.1);
    }

    .sidebar-card-header {
        padding: 1rem 1.5rem;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: var(--white);
        font-weight: 700;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

    .sidebar-card-body {
        padding: 1.5rem;
        font-size: 0.9rem;
        line-height: 1.8;
    }

    .sidebar-card-body ul {
        list-style: none;
        padding: 0;
    }

    .sidebar-card-body li {
        margin-bottom: 1rem;
        color: var(--text-secondary);
    }

    .sidebar-card-body li strong {
        color: var(--text-primary);
    }

    .sidebar-badge {
        display: inline-block;
        background: linear-gradient(135deg, var(--danger), #ff6b6b);
        color: var(--white);
        padding: 0.4rem 0.7rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        margin-right: 0.5rem;
    }

    /* Header Navigation */
    .header-nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        gap: 1rem;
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
    }

    /* Animations */
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInRight {
        from { opacity: 0; transform: translateX(20px); }
        to   { opacity: 1; transform: translateX(0); }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-body { padding: 1.5rem; }
        .form-header h1 { font-size: 1.8rem; }
        .form-actions { flex-direction: column; }
        .btn { width: 100%; justify-content: center; }
        .header-nav { flex-direction: column-reverse; }
        .back-button { width: 100%; justify-content: center; }
    }

    @media (max-width: 480px) {
        .form-header h1 { font-size: 1.4rem; }
        .form-body { padding: 1rem; }
        .btn { font-size: 0.85rem; padding: 0.7rem 1.2rem; }
    }
</style>

<div class="about-form-container">
    <div class="container-fluid">
        <!-- Header Navigation -->
        <div class="header-nav">
            <div class="form-header">
                <h1>
                    <i class="fas fa-{{ isset($about) ? 'edit' : 'plus-circle' }}"></i>
                    {{ isset($about) ? 'Edit About Section' : 'Create About Section' }}
                </h1>
                <p>{{ isset($about) ? 'Update your about section details' : 'Add information about your company' }}</p>
            </div>
            <a href="{{ route('about.index') }}" class="back-button">
                <i class="fas fa-arrow-left"></i> Back to About
            </a>
        </div>

        <!-- Form Layout -->
        <div class="row">
            <!-- Main Form -->
            <div class="col-lg-8">
                <div class="form-card">
                    <div class="form-body">
                        <form action="{{ isset($about) ? route('about.update', $about->id) : route('about.store') }}"
                              method="POST"
                              enctype="multipart/form-data"
                              id="aboutForm">
                            @csrf
                            @if (isset($about))
                                @method('PUT')
                            @endif

                            <!-- Title Field -->
                            <div class="form-group">
                                <label for="title">
                                    <i class="fas fa-heading"></i> Title
                                    <span class="required-star">*</span>
                                </label>
                                <input type="text"
                                       class="form-control @error('title') is-invalid @enderror"
                                       id="title"
                                       name="title"
                                       placeholder="e.g., Who We Are"
                                       value="{{ old('title', $about->title ?? '') }}"
                                       required>
                                @error('title')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                                <span class="form-text">The main heading for your about section</span>
                            </div>

                            <!-- Subtitle Field -->
                            <div class="form-group">
                                <label for="subtitle">
                                    <i class="fas fa-quote-right"></i> Subtitle
                                    <span class="required-star">*</span>
                                </label>
                                <input type="text"
                                       class="form-control @error('subtitle') is-invalid @enderror"
                                       id="subtitle"
                                       name="subtitle"
                                       placeholder="e.g., What We Do"
                                       value="{{ old('subtitle', $about->subtitle ?? '') }}"
                                       required>
                                @error('subtitle')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                                <span class="form-text">Secondary heading (shown in green highlight)</span>
                            </div>

                            <!-- Image Field -->
                            <div class="form-group">
                                <label for="image">
                                    <i class="fas fa-image"></i> Image
                                    <span class="required-star">{{ isset($about) ? '' : '*' }}</span>
                                    @if(isset($about))
                                        <span class="form-text" style="margin-left: auto;">(Leave empty to keep current)</span>
                                    @endif
                                </label>
                                <div class="custom-file">
                                    <input type="file"
                                           class="custom-file-input @error('image') is-invalid @enderror"
                                           id="image"
                                           name="image"
                                           accept="image/*"
                                           {{ isset($about) ? '' : 'required' }}>
                                    <label class="custom-file-label" for="image">
                                        Click to upload or drag and drop
                                    </label>
                                </div>
                                @error('image')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                                <span class="form-text">Supported: JPEG, PNG, GIF, WebP • Max size: 5MB</span>

                                <!-- Current Image Preview -->
                                @if (isset($about) && $about->image)
                                    <div class="image-preview-container">
                                        <div class="image-preview-label">
                                            <i class="fas fa-check-circle"></i> Current Image
                                        </div>
                                        <img src="{{ asset('storage/' . $about->image) }}"
                                             alt="{{ $about->title }}"
                                             class="preview-image">
                                    </div>
                                @endif

                                <!-- New Image Preview -->
                                <div id="imagePreview" class="image-preview-container" style="display: none;">
                                    <div class="image-preview-label">
                                        <i class="fas fa-sparkles"></i> Preview
                                    </div>
                                    <img id="previewImg" src="" alt="Preview" class="preview-image">
                                </div>
                            </div>

                            <!-- Description Field -->
                            <div class="form-group">
                                <label for="description">
                                    <i class="fas fa-align-left"></i> Description
                                    <span class="required-star">*</span>
                                </label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          id="description"
                                          name="description"
                                          placeholder="Enter your company description..."
                                          required>{{ old('description', $about->description ?? '') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                                <span class="form-text">Use multiple paragraphs. Separate with line breaks.</span>
                            </div>

                            <!-- Active Status Field -->
                            <div class="form-group">
                                <input type="checkbox"
                                       class="custom-control-input"
                                       id="is_active"
                                       name="is_active"
                                       value="1"
                                       {{ old('is_active', $about->is_active ?? true) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_active">
                                    <i class="fas fa-check-circle"></i> Active (Show on website)
                                </label>
                                <span class="form-text">Only active sections will be displayed on your website</span>
                            </div>

                            <!-- Form Actions -->
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i>
                                    {{ isset($about) ? 'Update About' : 'Create About' }}
                                </button>
                                <a href="{{ route('about.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 form-sidebar">
                <!-- Quick Tips -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <i class="fas fa-lightbulb"></i> Quick Tips
                    </div>
                    <div class="sidebar-card-body">
                        <ul>
                            <li><strong>Title:</strong> Usually "Who We Are"</li>
                            <li><strong>Subtitle:</strong> Often "What We Do"</li>
                            <li><strong>Image:</strong> Use professional photos (600×600px)</li>
                            <li><strong>Active:</strong> Inactive sections won't show</li>
                        </ul>
                    </div>
                </div>

                <!-- Required Fields -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <i class="fas fa-star"></i> Required Fields
                    </div>
                    <div class="sidebar-card-body">
                        <div style="margin-bottom: 1rem;">
                            <span class="sidebar-badge">*</span>
                            <strong>Title</strong> — Main heading
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <span class="sidebar-badge">*</span>
                            <strong>Subtitle</strong> — Secondary heading
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <span class="sidebar-badge">*</span>
                            <strong>Image</strong> — About image
                        </div>
                        <div>
                            <span class="sidebar-badge">*</span>
                            <strong>Description</strong> — Main content
                        </div>
                    </div>
                </div>

                <!-- Image Recommendations -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <i class="fas fa-ruler"></i> Image Recommendations
                    </div>
                    <div class="sidebar-card-body">
                        <div style="margin-bottom: 1rem;">
                            <strong>Recommended:</strong><br>
                            <code style="background: var(--border-color); padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.85rem;">600 × 600px</code>
                        </div>
                        <div>
                            <strong>Aspect Ratio:</strong><br>
                            <code style="background: var(--border-color); padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.85rem;">1:1 (Square)</code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        const customFileLabel = document.querySelector('.custom-file-label');

        // Image preview on selection
        imageInput.addEventListener('change', function(e) {
            const fileName = this.files[0]?.name || 'Click to upload or drag and drop';
            customFileLabel.textContent = fileName;

            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    previewImg.src = event.target.result;
                    imagePreview.style.display = 'block';
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        // Drag and drop
        const customFile = document.querySelector('.custom-file');
        customFile.addEventListener('dragover', (e) => {
            e.preventDefault();
            customFile.style.borderColor = 'var(--primary)';
            customFile.style.background = 'rgba(0, 102, 204, 0.05)';
        });

        customFile.addEventListener('dragleave', () => {
            customFile.style.borderColor = 'var(--primary)';
            customFile.style.background = 'linear-gradient(135deg, rgba(0, 102, 204, 0.05) 0%, rgba(0, 212, 255, 0.05) 100%)';
        });

        customFile.addEventListener('drop', (e) => {
            e.preventDefault();
            imageInput.files = e.dataTransfer.files;
            imageInput.dispatchEvent(new Event('change'));
        });

        // Form validation
        document.getElementById('aboutForm').addEventListener('submit', function(e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            this.classList.add('was-validated');
        });
    });
</script>

@endsection
