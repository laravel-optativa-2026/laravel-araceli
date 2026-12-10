<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
</head>
<body>
    <link rel="stylesheet" href="{{ asset('assets/css/styleEjercicio.css') }}">
    <header>
        @include('_partials.nav')
        @yield('header')
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
       @include('_partials.footer')
    </footer>
</body>
</html>