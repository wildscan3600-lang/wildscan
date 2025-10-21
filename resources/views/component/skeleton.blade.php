<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> @yield('title')  </title>
   <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icon/logo.png') }}">

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>

    @include('component.header')
    <main>
        @yield('content')
    </main>
    @include('component.footer')
</body>
</html>