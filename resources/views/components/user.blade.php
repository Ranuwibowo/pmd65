<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>USER</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <div>
        @include('includes.navbar')
        {{-- <div class="mt-20 p-4 mb-12">
            logika alert --}}
            {{-- @if(session('step1'))
            <div class="">
                {{session('step1')}}
            </div>
            @elseif(session('error'))
            <div class="">
                {{session('error')}}
            </div>
            @endif
            </div> --}}
         @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
