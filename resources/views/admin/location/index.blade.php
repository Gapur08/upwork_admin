@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl">
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>Location Name</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($locations as $location)
                <tr>
                    <td>{{ $location->id }}</td>
                    <td>{{ $location->name }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
