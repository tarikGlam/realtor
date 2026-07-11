@extends('admin.layouts.master')

@section('title', 'Media Library')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box mb-3 d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-0 font-size-18">Media Library</h4>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                    <x-tabler-upload class="me-1" /> Upload Media
                </button>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-4">
                    <form action="{{ route('media.index') }}" method="GET">
                        <div class="input-group">
                            <select name="folder" class="form-select" onchange="this.form.submit()">
                                <option value="">All Folders</option>
                                @foreach($folders as $f)
                                    <option value="{{ $f }}" {{ request('folder') == $f ? 'selected' : '' }}>{{ ucfirst($f) }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit"><x-tabler-search /></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row" id="media-grid">
                @include('admin.media.partials.grid')
            </div>

            <div class="mt-3">
                {{ $media->links() }}
            </div>
        </div>
    </div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('media.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Upload New Media</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Folder (Optional)</label>
                        <input type="text" name="folder" class="form-control" placeholder="e.g. projects, blogs, general" value="{{ request('folder') }}">
                    </div>
                    <div class="mb-3">
                        <label>File</label>
                        <input type="file" name="file" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Media Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <img id="editPreview" src="" style="max-height: 150px; max-width: 100%; object-fit: contain;">
                    </div>
                    <div class="mb-3">
                        <label>File URL</label>
                        <div class="input-group">
                            <input type="text" id="editUrl" class="form-control" readonly>
                            <button class="btn btn-outline-secondary" type="button" onclick="copyUrl()">Copy</button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" id="editTitle" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Alt Text</label>
                        <input type="text" name="alt_text" id="editAlt" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Caption</label>
                        <textarea name="caption" id="editCaption" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-danger" onclick="deleteMedia()">Delete</button>
                    <div>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </div>
            </form>
            <form id="deleteForm" method="POST" class="d-none">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openEditModal(media) {
        document.getElementById('editForm').action = '/admin/media/' + media.id;
        document.getElementById('deleteForm').action = '/admin/media/' + media.id;
        
        let url = '/storage/' + media.path;
        document.getElementById('editPreview').src = url;
        document.getElementById('editUrl').value = window.location.origin + url;
        
        document.getElementById('editTitle').value = media.title || '';
        document.getElementById('editAlt').value = media.alt_text || '';
        document.getElementById('editCaption').value = media.caption || '';
        
        new bootstrap.Modal(document.getElementById('editModal')).show();
    }

    function copyUrl() {
        let copyText = document.getElementById('editUrl');
        copyText.select();
        document.execCommand("copy");
        alert("Copied to clipboard!");
    }

    function deleteMedia() {
        if(confirm('Are you sure you want to delete this media?')) {
            document.getElementById('deleteForm').submit();
        }
    }
</script>
@endsection
