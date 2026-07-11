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

    /* Page Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .page-title h1 {
        font-size: 2rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -0.5px;
        margin-bottom: 0.2rem;
    }

    .page-title p {
        font-size: 0.95rem;
        color: var(--text-secondary);
        font-weight: 500;
        margin: 0;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.85rem 1.8rem;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: var(--white);
        text-decoration: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 8px 25px rgba(0,102,204,0.3);
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .btn-add:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(0,102,204,0.4);
        color: var(--white);
        text-decoration: none;
    }

    /* Alerts */
    .alert {
        border-radius: 10px;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.7rem;
        font-weight: 600;
        font-size: 0.92rem;
        border: none;
    }

    .alert-success {
        background: rgba(16,185,129,0.12);
        color: #065f46;
        border-left: 4px solid var(--success);
    }

    .alert-danger {
        background: rgba(239,68,68,0.1);
        color: #7f1d1d;
        border-left: 4px solid var(--danger);
    }

    /* Slider Cards Grid */
    .sliders-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .slider-card {
        background: var(--white);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(15,23,42,0.07);
        border: 1px solid rgba(0,102,204,0.08);
        transition: all 0.3s ease;
        position: relative;
    }

    .slider-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(15,23,42,0.13);
    }

    /* Image Area */
    .card-image-wrap {
        position: relative;
        height: 200px;
        overflow: hidden;
        background: #f1f5f9;
    }

    .card-image-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.4s ease;
    }

    .slider-card:hover .card-image-wrap img {
        transform: scale(1.04);
    }

    .no-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--text-secondary);
        gap: 0.5rem;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .no-image-placeholder i { font-size: 2.5rem; opacity: 0.4; }

    /* Status Badge on image */
    .status-badge-img {
        position: absolute;
        top: 10px;
        left: 10px;
        padding: 0.3rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        backdrop-filter: blur(8px);
    }

    .status-badge-img.active {
        background: rgba(16,185,129,0.9);
        color: var(--white);
    }

    .status-badge-img.inactive {
        background: rgba(107,114,128,0.85);
        color: var(--white);
    }

    /* Action Buttons on image */
    .card-actions-overlay {
        position: absolute;
        top: 10px;
        right: 10px;
        display: flex;
        flex-direction: column;
        gap: 7px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .slider-card:hover .card-actions-overlay {
        opacity: 1;
    }

    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        color: var(--white);
        cursor: pointer;
        text-decoration: none;
        font-size: 0.85rem;
        box-shadow: 0 3px 10px rgba(0,0,0,0.25);
        transition: transform 0.2s ease;
    }

    .action-btn:hover {
        transform: scale(1.12);
        color: var(--white);
        text-decoration: none;
    }

    .action-btn.toggle-active   { background: var(--success); }
    .action-btn.toggle-inactive { background: #6b7280; }
    .action-btn.btn-edit        { background: var(--primary); }
    .action-btn.btn-delete      { background: var(--danger); }

    /* Card Footer */
    .card-footer-strip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.9rem 1.2rem;
        background: var(--white);
        border-top: 1px solid var(--border-color);
    }

    .slider-id {
        font-size: 0.78rem;
        color: var(--text-secondary);
        font-weight: 600;
    }

    .slider-id span {
        background: rgba(0,102,204,0.1);
        color: var(--primary);
        padding: 0.2rem 0.5rem;
        border-radius: 5px;
        font-weight: 700;
    }

    .toggle-form-inline { display: inline; }

    /* Empty State */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 5rem 2rem;
        background: var(--white);
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(15,23,42,0.07);
        border: 1px solid rgba(0,102,204,0.08);
    }

    .empty-state i {
        font-size: 5rem;
        color: var(--border-color);
        margin-bottom: 1.5rem;
        display: block;
    }

    .empty-state h4 {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: var(--text-secondary);
        font-size: 0.95rem;
        margin-bottom: 2rem;
    }

    .btn-create-first {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.9rem 2rem;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: var(--white);
        text-decoration: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.95rem;
        box-shadow: 0 8px 25px rgba(0,102,204,0.3);
        transition: all 0.3s ease;
    }

    .btn-create-first:hover {
        transform: translateY(-3px);
        color: var(--white);
        text-decoration: none;
    }

    /* Delete Modal */
    .modal-content { border-radius: 14px; overflow: hidden; border: none; }
    .modal-header { padding: 1.2rem 1.5rem; }
    .modal-body { padding: 2rem 1.5rem; text-align: center; }
    .modal-footer { padding: 1rem 1.5rem; gap: 0.75rem; }

    .modal-delete-img {
        width: 90px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        margin: 0.5rem auto 1rem;
        display: block;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .btn-modal-cancel {
        padding: 0.65rem 1.4rem;
        background: var(--border-color);
        color: var(--text-primary);
        border: none;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-modal-cancel:hover { background: #d1d5db; }

    .btn-modal-delete {
        padding: 0.65rem 1.4rem;
        background: var(--danger);
        color: var(--white);
        border: none;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-modal-delete:hover { background: #dc2626; }

    /* Pagination */
    .pagination-wrap { display: flex; justify-content: center; margin-top: 1.5rem; }

    @media (max-width: 768px) {
        .sliders-grid { grid-template-columns: 1fr; }
        .page-header { flex-direction: column; align-items: flex-start; }
        .btn-add { width: 100%; justify-content: center; }
    }
</style>

<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box mb-3 d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-0 font-size-18">{{ __('Sliders') }}</h4>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('sliders.create') }}" class="btn btn-primary">
                        <x-tabler-plus class="me-1" /> {{ __('Add New Slider') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success">
            <x-tabler-circle-check /> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <x-tabler-alert-circle />
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Sliders Grid -->
    <div class="sliders-grid">
        @forelse($sliders as $slider)
            <div class="slider-card">

                <!-- Image -->
                <div class="card-image-wrap">
                    @if($slider->image)
                        <img src="{{ asset($slider->image) }}"
                             alt="Slider #{{ $slider->id }}">
                    @else
                        <div class="no-image-placeholder">
                            <x-tabler-photo />
                            No Image
                        </div>
                    @endif

                    <!-- Status Badge -->
                    <span class="status-badge-img {{ $slider->is_active ? 'active' : 'inactive' }}">
                        @if($slider->is_active) <x-tabler-eye /> @else <x-tabler-eye-off /> @endif
                        {{ $slider->is_active ? 'Active' : 'Inactive' }}
                    </span>

                    <!-- Action Buttons -->
                    <div class="card-actions-overlay">
                        {{-- Toggle Active/Inactive --}}
                        <form action="{{ route('sliders.toggle', $slider->id) }}"
                              method="POST"
                              class="toggle-form-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="action-btn {{ $slider->is_active ? 'toggle-active' : 'toggle-inactive' }}"
                                    title="{{ $slider->is_active ? 'Deactivate' : 'Activate' }}">
                                @if($slider->is_active) <x-tabler-eye /> @else <x-tabler-eye-off /> @endif
                            </button>
                        </form>

                        {{-- Edit --}}
                        <a href="{{ route('sliders.edit', $slider->id) }}"
                           class="action-btn btn-edit"
                           title="Edit">
                            <x-tabler-pencil />
                        </a>

                        {{-- Delete — Bootstrap 5 attributes --}}
                        <button type="button"
                                class="action-btn btn-delete"
                                title="Delete"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal{{ $slider->id }}">
                            <x-tabler-trash />
                        </button>
                    </div>
                </div>

                <!-- Card Footer -->
                <div class="card-footer-strip">
                    <div class="slider-id">
                        Slider <span>#{{ $slider->id }}</span>
                    </div>
                    <small style="color: var(--text-secondary); font-size: 0.75rem;">
                        {{ $slider->created_at->format('d M Y') }}
                    </small>
                </div>
            </div>

            <!-- Delete Modal — Bootstrap 5 -->
            <div class="modal fade" id="deleteModal{{ $slider->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $slider->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white" style="border-bottom:none;">
                            <h6 class="modal-title fw-bold mb-0" id="deleteModalLabel{{ $slider->id }}">
                                <x-tabler-trash /> Delete Slider
                            </h6>
                            <button type="button"
                                    class="btn-close btn-close-white"
                                    data-bs-dismiss="modal"
                                    aria-label="Close">
                            </button>
                        </div>
                        <div class="modal-body">
                            @if($slider->image)
                                <img src="{{ asset($slider->image) }}"
                                     alt="Slider"
                                     class="modal-delete-img">
                            @else
                                <x-tabler-alert-triangle style="width: 48px; height: 48px; color: var(--warning); margin-bottom: 1rem;" />
                            @endif
                            <p class="mb-0" style="font-size: 0.9rem; color: var(--text-secondary);">
                                Are you sure you want to permanently delete
                                <strong style="color: var(--text-primary);">Slider #{{ $slider->id }}</strong>?
                                This action cannot be undone.
                            </p>
                        </div>
                        <div class="modal-footer" style="border-top: 1px solid var(--border-color);">
                            <button type="button"
                                    class="btn-modal-cancel"
                                    data-bs-dismiss="modal">
                                Cancel
                            </button>
                            <form action="{{ route('sliders.destroy', $slider->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-modal-delete">
                                    <x-tabler-trash /> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        @empty
            <div class="empty-state">
                <x-tabler-photo />
                <h4>{{ __('No Sliders Yet') }}</h4>
                <p>You haven't added any sliders. Create your first one now!</p>
                <a href="{{ route('sliders.create') }}" class="btn-create-first">
                    <x-tabler-circle-plus /> Create First Slider
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($sliders->hasPages())
        <div class="pagination-wrap">
            {{ $sliders->links() }}
        </div>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Auto-hide alerts after 4 seconds
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            el.style.transition = 'opacity 0.5s ease';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);
});
</script>

@endsection
