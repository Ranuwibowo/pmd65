<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>BOMM</title>
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
</head>
<body>

@if (session('success'))
    <div style="color: green;">
        {{ session('success') }}
    </div>
@endif
@yield('content')
    {{ $slot }}
</body>
</html>