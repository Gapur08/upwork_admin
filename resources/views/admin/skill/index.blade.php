@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl">
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>Skill Name</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($skills as $skill)
                <tr>
                    <td>{{ $skill->id }}</td>
                    <td>{{ $skill->name }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
