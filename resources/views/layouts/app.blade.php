<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Staff Panel DUMAS')</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">


    @stack('styles')
</head>

<body>

    {{-- TOPBAR --}}
    @include('partials.topbar')

    <div class="content-body">
        <div class="container">

            {{-- SIDEBAR --}}
            @include('partials.sidebar')

            {{-- MAIN CONTENT --}}
            <div class="main-content">
                @yield('content')
            </div>

        </div>
    </div>

    @stack('scripts')
</body>

</html>
