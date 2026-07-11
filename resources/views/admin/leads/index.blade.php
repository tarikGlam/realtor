@extends('admin.layouts.master')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 style="font-family: 'Playfair Display', serif; font-weight: 800; color: #0f3a5e;">
                <i class="fas fa-users"></i> Manage Leads
            </h2>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body bg-light">
            <form action="{{ route('leads.index') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-auto">
                    <label class="form-label fw-bold mb-0">Filter by Status:</label>
                </div>
                <div class="col-auto">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
                        <option value="contacted" {{ request('status') == 'contacted' ? 'selected' : '' }}>Contacted</option>
                        <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead style="background: linear-gradient(135deg, #0f3a5e 0%, #1a4d7a 100%); color: white;">
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Email/Phone</th>
                    <th>Source</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                    <tr>
                        <td>#{{ $lead->id }}</td>
                        <td>{{ $lead->created_at->format('d M Y, h:i A') }}</td>
                        <td><strong>{{ $lead->name }}</strong></td>
                        <td>
                            @if($lead->email)
                                <a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a><br>
                            @endif
                            @if($lead->phone)
                                <a href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a>
                            @endif
                        </td>
                        <td>
                            {{ $lead->source }}
                            @if($lead->project)
                                <br><small class="text-muted">{{ $lead->project->title }}</small>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('leads.update', $lead->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select name="status" class="form-select form-select-sm {{ $lead->status == 'new' ? 'bg-danger text-white' : ($lead->status == 'contacted' ? 'bg-warning text-dark' : 'bg-success text-white') }}" onchange="this.form.submit()">
                                    <option value="new" {{ $lead->status == 'new' ? 'selected' : '' }}>New</option>
                                    <option value="contacted" {{ $lead->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                                    <option value="closed" {{ $lead->status == 'closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <a href="{{ route('leads.show', $lead->id) }}" class="btn btn-sm btn-info text-white">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#deleteModal{{ $lead->id }}">
                                <i class="fas fa-trash"></i> Delete
                            </button>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal{{ $lead->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title">Delete Lead</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete this lead?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <form action="{{ route('leads.destroy', $lead->id) }}" method="POST" style="display: inline;">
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
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-inbox" style="font-size: 2rem; color: #ccc;"></i><br>
                            <p class="text-muted mt-2">No leads found.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="d-flex justify-content-center mt-4">
        {{ $leads->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
