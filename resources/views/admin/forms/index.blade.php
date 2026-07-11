@extends('admin.layouts.master')

@section('title', 'Form Builder')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box mb-3 d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-0 font-size-18">Form Builder</h4>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                    <x-tabler-plus class="me-1" /> Create Form
                </button>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Lead Type</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($forms as $form)
                            <tr>
                                <td>{{ $form->title }}</td>
                                <td><span class="badge bg-secondary">{{ $form->lead_type }}</span></td>
                                <td>
                                    <span class="badge {{ $form->is_active ? 'bg-success' : 'bg-danger' }}">
                                        {{ $form->is_active ? 'Active' : 'Disabled' }}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $form->id }}">
                                        <x-tabler-pencil /> Edit
                                    </button>
                                    <form action="{{ route('forms.destroy', $form->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><x-tabler-trash /></button>
                                    </form>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal{{ $form->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <form action="{{ route('forms.update', $form->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Form: {{ $form->title }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label>Form Title</label>
                                                        <input type="text" name="title" class="form-control" value="{{ $form->title }}" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label>Lead Type</label>
                                                        <input type="text" name="lead_type" class="form-control" value="{{ $form->lead_type }}" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label>Notification Email</label>
                                                        <input type="email" name="notification_email" class="form-control" value="{{ $form->notification_email }}">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label>Success Message</label>
                                                        <input type="text" name="success_message" class="form-control" value="{{ $form->success_message }}">
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label>Fields Configuration (JSON)</label>
                                                        <textarea name="fields" class="form-control text-monospace" rows="6">{{ json_encode($form->fields, JSON_PRETTY_PRINT) }}</textarea>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label>Metadata Mapping (JSON)</label>
                                                        <textarea name="metadata_mapping" class="form-control text-monospace" rows="4">{{ json_encode($form->metadata_mapping, JSON_PRETTY_PRINT) }}</textarea>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $form->is_active ? 'checked' : '' }}>
                                                            <label class="form-check-label">Form is Active</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No forms found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('forms.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Create New Form</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Form Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Lead Type</label>
                            <input type="text" name="lead_type" class="form-control" placeholder="e.g. contact, brochure, callback" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Notification Email</label>
                            <input type="email" name="notification_email" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Success Message</label>
                            <input type="text" name="success_message" class="form-control" value="Thank you! We will get back to you soon.">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label>Fields Configuration (JSON)</label>
                            <textarea name="fields" class="form-control text-monospace" rows="6" placeholder='[{"name": "full_name", "type": "text", "label": "Full Name", "required": true}]'></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label>Metadata Mapping (JSON)</label>
                            <textarea name="metadata_mapping" class="form-control text-monospace" rows="4" placeholder='{"full_name": "metadata.name"}'></textarea>
                        </div>
                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                                <label class="form-check-label">Form is Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create Form</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
