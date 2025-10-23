@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl">
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>UUID</th>
                <th>Client ID</th>
                <th>Freelancer ID</th>
                <th>Profile ID</th>
                <th>Title</th>
                <th>Body</th>
                <th>Experience Level</th>
                <th>Job Type</th>
                <th>Price</th>
                <th>Number of Proposals</th>
                <th>Project Type</th>
                <th>Project Length</th>
                <th>Hours per Week</th>
                <th>Last Viewed</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($works as $work)
                <tr>
                    <td>{{ $work->id }}</td>
                    <td>{{ $work->uuid }}</td>
                    <td>{{ $work->client_id }}</td>
                    <td>{{ $work->freelancer_id }}</td>
                    <td>{{ $work->profile_id }}</td>
                    <td>{{ $work->title }}</td>
                    <td>{{ $work->body }}</td>
                    <td>{{ $work->experience_level }}</td>
                    <td>{{ $work->job_type }}</td>
                    <td>{{ number_format($work->price, 2) }}</td>
                    <td>{{ $work->number_of_proposals }}</td>
                    <td>{{ $work->project_type }}</td>
                    <td>{{ $work->project_length }}</td>
                    <td>{{ $work->hours_per_week }}</td>
                    <td>{{ $work->last_viewed }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
