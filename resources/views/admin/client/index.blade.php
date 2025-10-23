@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl">
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>UUID</th>
                <th>Location ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Avatar</th>
                <th>Username</th>
                <!-- Password omitted for security -->
                <th>Rating</th>
                <th>Phone Verified</th>
                <th>Payment Method Verified</th>
                <th>Total Jobs</th>
                <th>Total Spent</th>
                <th>Previous Freelancers</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($clients as $client)
                <tr>
                    <td>{{ $client->id }}</td>
                    <td>{{ $client->uuid }}</td>
                    <td>{{ $client->location_id }}</td>
                    <td>{{ $client->first_name }}</td>
                    <td>{{ $client->last_name }}</td>
                    <td>
                        @if ($client->avatar)
                            <img src="{{ asset('storage/avatars/' . $client->avatar) }}" alt="Avatar" width="50" height="50">
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $client->username }}</td>
                    <td>{{ $client->rating }}</td>
                    <td>{{ $client->phone_number_verified ? 'Yes' : 'No' }}</td>
                    <td>{{ $client->payment_method_verified ? 'Yes' : 'No' }}</td>
                    <td>{{ $client->total_jobs }}</td>
                    <td>{{ number_format($client->total_spent, 2) }}</td>
                    <td>
                        {{-- Assuming previous_freelancers is a relation or array --}}
                        @if(!empty($client->previous_freelancers))
                            <ul>
                                @foreach($client->previous_freelancers as $freelancer)
                                    <li>{{ $freelancer->name ?? 'N/A' }}</li>
                                @endforeach
                            </ul>
                        @else
                            None
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
