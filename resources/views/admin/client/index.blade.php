@extends('admin.layouts.app')

@section('content')
    <h2>Clients</h2>
    <table class="table table-striped">
        <thead>
        <tr>
            <th>ID</th><th>First Name</th><th>Last Name</th><th>Username</th><th>Location</th><th>Created</th>
        </tr>
        </thead>
        <tbody>
        @foreach($clients as $client)
            <tr>
                <td>{{ $client->id }}</td>
                <td>{{ $client->first_name }}</td>
                <td>{{ $client->last_name }}</td>
                <td>{{ $client->username }}</td>
                <td>{{ $client->location->name }}</td>
                <td>{{ $client->created_at->format('Y-m-d') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $clients->links() }}
@endsection

