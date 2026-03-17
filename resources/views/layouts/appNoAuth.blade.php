<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    @vite('resources/js/app.js')
    @yield('js')

    @vite('resources/sass/app.scss')
    @yield('css')
</head>
<body>
@include('elements.headerNoAuth')

<div class="container">
    <div class="app-main-container">
        @include('elements.navbar')
        <div class="app-content-container">
            @yield('content')
        </div>
    </div>
    @include('elements.footer')
</div>
</body>
</html>
