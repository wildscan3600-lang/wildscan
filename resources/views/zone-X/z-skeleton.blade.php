<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title')
    </title>
     <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icon/logo.png') }}">
      @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>

<main>
    @yield('content')
</main>
    
</body>
</html>