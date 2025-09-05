<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
        <!-- Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', 'G-XXXXXXXXXX');
        </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AboodProg')</title>
    <meta name="description" content="@yield('meta_description', 'منصة AboodProg التعليمية والخدماتية - كورسات، مشاريع، مقالات، خدمات احترافية')">
    <meta name="keywords" content="@yield('meta_keywords', 'AboodProg, كورسات, مشاريع, خدمات, مقالات, تعليم, تطوير')">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Cairo:400,700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/app.css">
    <link rel="shortcut icon" href="favicon.png" type="image/png">
    <style>
        body{
        min-height: 70vh;
        padding: 2rem 0 1rem 0;
    }
    .container {
        width: 95%;
        max-width: 1200px;
        margin: auto;
    }
    @media (max-width: 600px) {
        .container { width: 99%; padding: 0 2px; }
        }
        .fade-in {
            animation: fadeIn 0.7s cubic-bezier(.4,0,.2,1);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        </style>
    @stack('styles')
</head>
<body style="min-height:100vh;display:flex;flex-direction:column;">
    <div style="position:fixed;top:0;right:0;left:0;z-index:1050;">
        @include('partials.header')
    </div>
    <main style="margin-top:80px;flex:1 0 auto;">
        @yield('content')
    </main>
    <footer style="flex-shrink:0;">
        @include('partials.footer')
    </footer>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
{{-- <body>
    @include('partials.header')
    <div class="main-content fade-in">
        @yield('content')
    </div>
    @include('partials.footer')
    @stack('scripts')
</body> --}}
</html>
