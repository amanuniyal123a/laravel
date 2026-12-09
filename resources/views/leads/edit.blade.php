
@extends('leads.layout')

@section('title', 'Edit Lead')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-white py-3">
        <h4 class="mb-0">Edit Lead</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('leads.update', $lead) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name *</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $lead->name) }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email *</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', $lead->email) }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone</label>

                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone', $lead->phone) }}"
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Company</label>

                    <input
                        type="text"
                        name="company"
                        class="form-control"
                        value="{{ old('company', $lead->company) }}"
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Lead Status *</label>

                    <select name="status" class="form-select" required>

                        <option value="new" {{ old('status', $lead->status) == 'new' ? 'selected' : '' }}>
                            New
                        </option>

                        <option value="contacted" {{ old('status', $lead->status) == 'contacted' ? 'selected' : '' }}>
                            Contacted
                        </option>

                        <option value="qualified" {{ old('status', $lead->status) == 'qualified' ? 'selected' : '' }}>
                            Qualified
                        </option>

                        <option value="lost" {{ old('status', $lead->status) == 'lost' ? 'selected' : '' }}>
                            Lost
                        </option>

                    </select>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Notes</label>

                    <textarea
                        name="notes"
                        class="form-control"
                        rows="4"
                    >{{ old('notes', $lead->notes) }}</textarea>
                </div>

            </div>

            <button type="submit" class="btn btn-success">
                Update Lead
            </button>

            <a href="{{ route('leads.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>
</div>

@endsection
