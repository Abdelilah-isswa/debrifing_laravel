<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard')</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100">

    {{-- Navbar --}}
    @include('layouts.navbar')

    {{-- Main container --}}
    <div class="max-w-6xl mx-auto mt-6 bg-white shadow-md rounded-xl p-6">
        @yield('content')
    </div>

    {{-- Footer --}}
    @include('layouts.footer')
    
</body>
</html>
