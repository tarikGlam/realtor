@extends('admin.layouts.master')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 style="font-family: 'Playfair Display', serif; font-weight: 800; color: #0f3a5e;">
                <i class="fas fa-book"></i> Manage About Section
            </h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('about.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Add About Section
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead style="background: linear-gradient(135deg, #0f3a5e 0%, #1a4d7a 100%); color: white;">
                <tr>
                    <th>ID</th>
                    <th>Title & Subtitle</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($abouts as $about)
                    <tr>
                        <td>#{{ $about->id }}</td>
                        <td>
                            <strong>{{ $about->title }}</strong><br>
                            <small class="text-muted">{{ $about->subtitle }}</small>
                        </td>
                        <td>
                            <small>{{ Str::limit($about->description, 50) }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $about->is_active ? 'bg-success' : 'bg-danger' }}">
                                {{ $about->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>

                            <a href="{{ route('about.edit', $about->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#deleteModal{{ $about->id }}">
                                <i class="fas fa-trash"></i> Delete
                            </button>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal{{ $about->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title">Delete About Section</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete this about section?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <form action="{{ route('about.destroy', $about->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="fas fa-inbox" style="font-size: 2rem; color: #ccc;"></i><br>
                            <p class="text-muted mt-2">No about sections found. <a href="{{ route('about.create') }}">Create one</a></p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
