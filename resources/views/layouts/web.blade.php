<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>{{ \Helper::getSetting()->software_name }}</title>

        <meta name="robots" content="index, follow">
        <meta name="author" content="Victormsalatiel">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">
        <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">

        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" type="text/css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

        <link rel="stylesheet" href="{{ asset('assets/css/iziModal.min.css') }}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('assets/css/iziToast.min.css') }}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}" type="text/css" />

        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

        @livewireStyles
        @stack('styles')

        <style>
            :root {
                --primary-color: {{ \Helper::getCustomLayout()->primary_color ?? '#4e33ff' }};
            }
            body {
                background-color: {{ \Helper::getCustomLayout()->background_color ?? '#000' }};
                overflow-x: hidden;
            }

            /* --- AJUSTE PROFISSIONAL DO BANNER --- */
            .swiper-slide img {
                width: 100% !important;
                height: 300px !important; /* Altura para PC */
                object-fit: cover !important;
                border-radius: 12px;
                display: block;
            }

            /* Ajuste de Banner para Celular */
            @media (max-width: 768px) {
                .swiper-slide img {
                    height: 180px !important; /* Altura ideal para plataformas mobile */
                    object-fit: fill !important;
                }
            }

            /* --- AJUSTE PARA O LION 777 NÃO ENCAVALAR --- */
            .page__content {
                clear: both !important;
                display: block !important;
                width: 100% !important;
                min-height: 60vh;
            }

            .footer-section {
                clear: both !important;
                display: block !important;
                width: 100% !important;
                text-align: center !important;
            }
        </style>

        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" id="theme-opt" />
    </head>

    <body class="page">
        @include('includes.navbar_top')
        @include('includes.navbar_left')

        <main class="page__content">
            @yield('content')
        </main>

        <div class="footer-section">
            @include('includes.footer')
        </div>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('assets/js/iziModal.min.js') }}"></script>
        <script src="{{ asset('assets/js/iziToast.min.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script src="{{ asset('assets/js/custom.js') }}"></script>

        <script>
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        </script>

        @livewireScripts
        @stack('scripts')
        <x-flash></x-flash>
    </body>
</html>
