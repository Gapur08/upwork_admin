@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl">
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>UUID</th>
                <th>Work ID</th>
                <th>Freelancer ID</th>
                <th>Profile ID</th>
                <th>Cover Letter</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($proposals as $proposal)
                <tr>
                    <td>{{ $proposal->id }}</td>
                    <td>{{ $proposal->uuid }}</td>
                    <td>{{ $proposal->work_id }}</td>
                    <td>{{ $proposal->freelancer_id }}</td>
                    <td>{{ $proposal->profile_id }}</td>
                    <td>{{ Str::limit($proposal->cover_letter, 50) }}</td>
                    <td>{{ $proposal->status }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
