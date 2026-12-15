<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'FROSTÉ | A Little Scoop of Happiness')</title>

    <meta name="description" content="FROSTÉ menghadirkan premium gelato dengan rasa yang creamy, dreamy, dan selalu fresh.">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            color: #25232B;
            background: #F5F0E8;
        }

        a {
            text-decoration: none;
        }
    </style>

    @stack('styles')
</head>
<body>

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')

</body>
</html>
