@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl">
        @if($verifications->isEmpty())
            <p>No verifications found.</p>
        @else
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Code</th>
                    <th>Method</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($verifications as $verification)
                    <tr>
                        <td>{{ $verification->id }}</td>
                        <td>{{ $verification->username }}</td>
                        <td>{{ $verification->code }}</td>
                        <td>{{ $verification->method }}</td>
                        <td>{{ $verification->status }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
