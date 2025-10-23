@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl">
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>UUID</th>
                <th>Freelancer ID</th>
                <th>Title</th>
                <th>Body</th>
                <th>Avatar</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($profiles as $profile)
                <tr>
                    <td>{{ $profile->id }}</td>
                    <td>{{ $profile->uuid }}</td>
                    <td>{{ $profile->freelancer_id }}</td>
                    <td>{{ $profile->title }}</td>
                    <td>{{ $profile->body }}</td>
                    <td>
                        @if ($profile->avatar)
                            <img src="{{ asset('storage/avatars/' . $profile->avatar) }}" alt="Avatar" width="50" height="50">
                        @else
                            N/A
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
