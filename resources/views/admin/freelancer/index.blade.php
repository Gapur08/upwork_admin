@extends('admin.layouts.app')

@section('content')
    <h2>Freelancers</h2>
    <table class="table table-striped">
        <thead>
        <tr>
            <th>ID</th><th>First Name</th><th>Last Name</th><th>Username</th><th>Location</th><th>Created</th>
        </tr>
        </thead>
        <tbody>
        @foreach($freelancers as $freelancer)
            <tr>
                <td>{{ $freelancer->id }}</td>
                <td>{{ $freelancer->first_name }}</td>
                <td>{{ $freelancer->last_name }}</td>
                <td>{{ $freelancer->username }}</td>
                <td>{{ $freelancer->location->name }}</td>
                <td>{{ $freelancer->created_at->format('Y-m-d') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $freelancers->links() }}
@endsection
