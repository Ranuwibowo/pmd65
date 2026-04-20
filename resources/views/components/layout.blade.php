<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>BOMM</title>
    {{-- <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css"> --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-slate-50 text-slate-900">

    @include('includes.nav-layout')

    @if (session('success'))
        <div class="mx-auto mt-6 max-w-6xl rounded-xl bg-emerald-50 px-4 py-3 text-emerald-800 shadow-sm sm:px-6">
            {{ session('success') }}
        </div>
    @elseif (session('error'))
        <div class="mx-auto mt-6 max-w-6xl rounded-xl bg-red-50 px-4 py-3 text-red-800 shadow-sm sm:px-6">
            {{ session('error') }}
    @endif

    @yield('content')

    {{-- @isset($slot)
        {{ $slot }}
    @endisset --}}
</body>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>

</html>
