@extends('admin.layouts.app')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">Freelancers</h2>

        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Username</th>
                <th>Location</th>
                <th>Created</th>
            </tr>
            </thead>
            <tbody>
            @forelse($freelancers as $freelancer)
                <tr>
                    <td>{{ $freelancer->id }}</td>
                    <td>{{ $freelancer->first_name }}</td>
                    <td>{{ $freelancer->last_name }}</td>
                    <td>{{ $freelancer->username }}</td>
                    <td>{{ $freelancer->location->name ?? 'N/A' }}</td>
                    <td>{{ $freelancer->created_at->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No freelancers found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center">
            {{ $freelancers->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
