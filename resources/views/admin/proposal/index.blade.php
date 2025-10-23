<?php
@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl">
        @foreach ($proposals as $proposal)
            <div class="proposal mb-4 p-3 border rounded">
                <div><strong>ID:</strong> {{ $proposal->id }}</div>
                <div><strong>UUID:</strong> {{ $proposal->uuid }}</div>
                <div><strong>Work ID:</strong> {{ $proposal->work_id }}</div>
                <div><strong>Freelancer ID:</strong> {{ $proposal->freelancer_id }}</div>
                <div><strong>Profile ID:</strong> {{ $proposal->profile_id }}</div>
                <div><strong>Cover Letter:</strong> {{ $proposal->cover_letter }}</div>
                <div><strong>Status:</strong> {{ $proposal->status }}</div>
            </div>
        @endforeach
    </div>
@endsection

