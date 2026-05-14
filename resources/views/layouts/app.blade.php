<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>HRIS Dashboard</title>

    <!-- FONT AWESOME -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}"rel="stylesheet">

    <!-- SB ADMIN -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}"rel="stylesheet">

    <!-- VITE / TAILWIND -->
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body id="page-top">

<div id="wrapper">

    {{-- Sidebar --}}
    @include('layouts.sidebar')

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            {{-- Navbar --}}
            @include('layouts.navbar')

            <div class="container-fluid">
                @yield('content')
            </div>

        </div>

        {{-- Footer --}}
        @include('layouts.footer')
    </div>

</div>

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

</body>
</html>