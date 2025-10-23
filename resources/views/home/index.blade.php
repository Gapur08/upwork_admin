@extends('layouts.app')
@section('title')
    Upwork
@endsection
@section('content')
    @if(isset($works))
        @foreach($works as $work)
            <div class="col">
                <div class="border">
                    <div>{{ $work->uuid }}</div>
                    <div>{!! QrCode::size(200)->generate($work->uuid) !!}</div>
                </div>
            </div>
        @endforeach
    @endif
@endsection

