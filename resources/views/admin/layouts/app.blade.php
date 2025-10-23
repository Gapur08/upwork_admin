{{--<!DOCTYPE html>--}}
{{--<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">--}}
{{--<head>--}}
{{--    <meta charset="utf-8">--}}
{{--    <meta name="viewport" content="width=device-width, initial-scale=1">--}}
{{--    <title>@yield('title')</title>--}}
{{--    <link rel="shortcut icon" href="{{ asset('img/favicon.ico') }}">--}}
{{--    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">--}}
{{--    <link href="{{ asset('css/bootstrap-icons.min.css') }}" rel="stylesheet">--}}
{{--    <script type="text/javascript" src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>--}}
{{--    <link href="{{ asset('css/splide.min.css') }}" rel="stylesheet">--}}
{{--    <script type="text/javascript" src="{{ asset('js/splide.min.js') }}"></script>--}}
{{--</head>--}}
{{--<body class="bg-body-secondary">--}}
{{--@include('admin.app.nav')--}}
{{--<div class="container-fluid py-3">--}}
{{--    @include('admin.app.alert')--}}
{{--</div>--}}
{{--</body>--}}
{{--</html>--}}

    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    {{-- Bootstrap (optional) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Admin Panel</a>
    </div>
</nav>

<main class="container">
    @yield('content')
</main>

{{-- Bootstrap JS (optional) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
