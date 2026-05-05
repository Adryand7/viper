<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viper Casino</title>
    
    <link rel="stylesheet" href="{{ asset('build/assets/app-1aefb37c.css') }}">
    
    @livewireStyles
</head>
<body class="bg-gray-900 text-white">
    
    <div id="app">
        @yield('content')
    </div>

    @livewireScripts
    <script src="{{ asset('build/assets/app-1aefb37c.js') }}"></script>
</body>
</html>
