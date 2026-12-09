
@extends('leads.layout')

@section('title', 'Create Lead')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-white py-3">
        <h4 class="mb-0">Create New Lead</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('leads.store') }}" method="POST">

            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name *</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Enter full name"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email *</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="Enter email"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone</label>

                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone') }}"
                        placeholder="Enter phone number"
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Company</label>

                    <input
                        type="text"
                        name="company"
                        class="form-control"
                        value="{{ old('company') }}"
                        placeholder="Enter company name"
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Lead Status *</label>

                    <select name="status" class="form-select" required>
                        <option value="">Select Status</option>

                        <option value="new" {{ old('status') == 'new' ? 'selected' : '' }}>
                            New
                        </option>

                        <option value="contacted" {{ old('status') == 'contacted' ? 'selected' : '' }}>
                            Contacted
                        </option>

                        <option value="qualified" {{ old('status') == 'qualified' ? 'selected' : '' }}>
                            Qualified
                        </option>

                        <option value="lost" {{ old('status') == 'lost' ? 'selected' : '' }}>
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
                        placeholder="Enter additional notes"
                    >{{ old('notes') }}</textarea>
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Save Lead
            </button>

            <a href="{{ route('leads.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>
</div>

@endsection
