@extends('admin.layouts.master')

@section('title', 'Languages')

@section('content')

    <div class="page-header">
        <div class="header-content">
            <h1><i class="fas fa-language me-2" style="color:var(--primary)"></i>Languages</h1>
            <p>Manage website languages for multilingual support</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        {{-- Add Language Form --}}
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Add New Language</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('languages.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. English" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Code <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control" placeholder="e.g. en" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Add Language</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Languages List --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Language List</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Code</th>
                                    <th>Default</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($languages as $lang)
                                <tr>
                                    <td>
                                        <strong>{{ $lang->name }}</strong>
                                        @if($lang->is_default)
                                            <span class="badge bg-success ms-2">Default</span>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-secondary">{{ $lang->code }}</span></td>
                                    <td>
                                        @if(!$lang->is_default)
                                            <form action="{{ route('languages.make_default', $lang) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-success">Set Default</button>
                                            </form>
                                        @endif
                                    </td>
                                    <td>
                                        @if(!$lang->is_default)
                                            <form action="{{ route('languages.destroy', $lang) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this language?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                                @if($languages->count() === 0)
                                    <tr>
                                        <td colspan="4" class="text-center py-4">No languages found.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
