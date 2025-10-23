@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl">
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>UUID</th>
                <th>Freelancer ID</th>
                <th>Client ID</th>
                <th>From</th>
                <th>Rating</th>
                <th>Comment</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($reviews as $review)
                <tr>
                    <td>{{ $review->id }}</td>
                    <td>{{ $review->uuid }}</td>
                    <td>{{ $review->freelancer_id }}</td>
                    <td>{{ $review->client_id }}</td>
                    <td>{{ $review->from }}</td>
                    <td>{{ $review->rating }}</td>
                    <td>{{ $review->comment }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
