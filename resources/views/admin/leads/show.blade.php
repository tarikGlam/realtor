@extends('admin.layouts.master')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box mb-3 d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-0 font-size-18">Lead Details</h4>
                <a href="{{ route('leads.index') }}" class="btn btn-outline-secondary">
                    <x-tabler-arrow-left class="me-1" /> Back to Leads
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <h5 class="fw-bold">Contact Information</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Name:</strong> {{ $lead->name }}</li>
                        <li class="list-group-item"><strong>Email:</strong> <a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a></li>
                        <li class="list-group-item"><strong>Phone:</strong> <a href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a></li>
                        <li class="list-group-item"><strong>Date:</strong> {{ $lead->created_at->format('d M Y, h:i A') }}</li>
                    </ul>
                </div>
                <div class="col-md-6 mb-3">
                    <h5 class="fw-bold">Inquiry Details</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Source:</strong> {{ $lead->source }}</li>
                        <li class="list-group-item"><strong>Subject:</strong> {{ $lead->subject ?? 'N/A' }}</li>
                        <li class="list-group-item">
                            <strong>Project:</strong> 
                            @if($lead->project)
                                <a href="{{ route('projects.show', $lead->project->id) }}" target="_blank">{{ $lead->project->title }}</a>
                            @else
                                N/A
                            @endif
                        </li>
                        <li class="list-group-item">
                            <strong>Status:</strong>
                            <span class="badge {{ $lead->status == 'new' ? 'bg-danger' : ($lead->status == 'contacted' ? 'bg-warning text-dark' : 'bg-success') }}">
                                {{ ucfirst($lead->status) }}
                            </span>
                        </li>
                    </ul>
                </div>
                <div class="col-md-12 mt-4">
                    <h5 class="fw-bold">Message</h5>
                    <div class="p-4 bg-light rounded border">
                        {!! nl2br(e($lead->message)) !!}
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top">
                <form action="{{ route('leads.update', $lead->id) }}" method="POST" class="d-inline-block me-2">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="contacted">
                    <button type="submit" class="btn btn-warning" {{ $lead->status == 'contacted' ? 'disabled' : '' }}>
                        <x-tabler-phone /> Mark as Contacted
                    </button>
                </form>

                <form action="{{ route('leads.update', $lead->id) }}" method="POST" class="d-inline-block">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="closed">
                    <button type="submit" class="btn btn-success" {{ $lead->status == 'closed' ? 'disabled' : '' }}>
                        <x-tabler-check /> Mark as Closed
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
