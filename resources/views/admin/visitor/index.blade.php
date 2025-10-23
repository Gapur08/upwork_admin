@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl">
        <h2 class="mb-4">Visitors</h2>

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>IP Address ID</th>
                <th>User Agent ID</th>
                <th>Hits</th>
                <th>Suspect Hits</th>
                <th>Robot</th>
                <th>API</th>
                <th>Disabled</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($visitors as $visitor)
                <tr>
                    <td>{{ $visitor->id }}</td>
                    <td>{{ $visitor->ip_address_id }}</td>
                    <td>{{ $visitor->user_agent_id }}</td>
                    <td>{{ $visitor->hits }}</td>
                    <td>{{ $visitor->suspect_hits }}</td>
                    <td>
                        @if ($visitor->robot)
                            <span class="badge bg-danger">Yes</span>
                        @else
                            <span class="badge bg-success">No</span>
                        @endif
                    </td>
                    <td>
                        @if ($visitor->api)
                            <span class="badge bg-primary">Yes</span>
                        @else
                            <span class="badge bg-secondary">No</span>
                        @endif
                    </td>
                    <td>
                        @if ($visitor->disable)
                            <span class="badge bg-danger">Disabled</span>
                        @else
                            <span class="badge bg-success">Active</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">No visitors found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>

        @if ($visitors instanceof \Illuminate\Pagination\AbstractPaginator)
            <div class="d-flex justify-content-center">
                {{ $visitors->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
