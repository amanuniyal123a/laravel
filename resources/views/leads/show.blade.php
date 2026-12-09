
@extends('leads.layout')

@section('title', 'Lead Details')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-white py-3">
        <h4 class="mb-0">Lead Details</h4>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6 mb-4">
                <strong>Full Name</strong>
                <p>{{ $lead->name }}</p>
            </div>

            <div class="col-md-6 mb-4">
                <strong>Email</strong>
                <p>{{ $lead->email }}</p>
            </div>

            <div class="col-md-6 mb-4">
                <strong>Phone</strong>
                <p>{{ $lead->phone ?? 'N/A' }}</p>
            </div>

            <div class="col-md-6 mb-4">
                <strong>Company</strong>
                <p>{{ $lead->company ?? 'N/A' }}</p>
            </div>

            <div class="col-md-6 mb-4">
                <strong>Status</strong>
                <p>
                    <span class="badge bg-info text-dark">
                        {{ ucfirst($lead->status) }}
                    </span>
                </p>
            </div>

            <div class="col-md-12 mb-4">
                <strong>Notes</strong>
                <p>{{ $lead->notes ?? 'No notes available.' }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <strong>Created At</strong>
                <p>{{ $lead->created_at->format('d M Y, h:i A') }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <strong>Last Updated</strong>
                <p>{{ $lead->updated_at->format('d M Y, h:i A') }}</p>
            </div>

        </div>

        <hr>

        <a href="{{ route('leads.edit', $lead) }}"
           class="btn btn-warning">
            Edit Lead
        </a>

        <a href="{{ route('leads.index') }}"
           class="btn btn-secondary">
            Back
        </a>

    </div>
</div>

@endsection
