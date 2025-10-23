@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl">
        <h2 class="mb-4">User Agents</h2>

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>User Agent</th>
                <th>Device</th>
                <th>Platform</th>
                <th>Browser</th>
                <th>Robot</th>
                <th>Disabled</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($useragents as $useragent)
                <tr>
                    <td>{{ $useragent->id }}</td>
                    <td style="word-break: break-all; max-width: 400px;">{{ $useragent->user_agent }}</td>
                    <td>{{ $useragent->device ?? 'N/A' }}</td>
                    <td>{{ $useragent->platform ?? 'N/A' }}</td>
                    <td>{{ $useragent->browser ?? 'N/A' }}</td>
                    <td>
                        @if ($useragent->robot)
                            <span class="badge bg-danger">Yes</span>
                        @else
                            <span class="badge bg-success">No</span>
                        @endif
                    </td>
                    <td>
                        @if ($useragent->disable)
                            <span class="badge bg-danger">Disabled</span>
                        @else
                            <span class="badge bg-success">Active</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No user agents found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>

        {{-- ✅ Show pagination only if it exists --}}
        @if ($useragents instanceof \Illuminate\Pagination\AbstractPaginator)
            <div class="d-flex justify-content-center">
                {{ $useragents->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
