
@extends('leads.layout')

@section('title', 'All Leads')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">All Leads</h4>

            <a href="{{ route('leads.create') }}"
               class="btn btn-primary">
                Add New Lead
            </a>
        </div>
    </div>

    <div class="card-body">

        <form action="{{ route('leads.index') }}"
              method="GET"
              class="row g-2 mb-4">

            <div class="col-md-5">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search name, email or company..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-auto">
                <button class="btn btn-dark" type="submit">
                    Search
                </button>

                <a href="{{ route('leads.index') }}"
                   class="btn btn-secondary">
                    Reset
                </a>
            </div>

        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Company</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($leads as $lead)

                        <tr>
                            <td>{{ $leads->firstItem() + $loop->index }}</td>

                            <td>{{ $lead->name }}</td>

                            <td>{{ $lead->email }}</td>

                            <td>{{ $lead->phone ?? 'N/A' }}</td>

                            <td>{{ $lead->company ?? 'N/A' }}</td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ ucfirst($lead->status) }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex gap-1">

                                    <a href="{{ route('leads.show', $lead) }}"
                                       class="btn btn-sm btn-info">
                                        View
                                    </a>

                                    <a href="{{ route('leads.edit', $lead) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('leads.destroy', $lead) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this lead?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-4">
                                No leads found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $leads->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>

@endsection
