<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AboodProg')</title>
    <meta name="description" content="@yield('meta_description', 'منصة AboodProg التعليمية والخدماتية - كورسات، مشاريع، مقالات، خدمات احترافية')">
    <meta name="keywords" content="@yield('meta_keywords', 'AboodProg, كورسات, مشاريع, خدمات, مقالات, تعليم, تطوير')">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Cairo:400,700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/app.css">
    <link rel="shortcut icon" href="/favicon.png" type="image/png">
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; background: #f7f8fa; }
        .container { width: 95%; max-width: 1200px; margin: auto; }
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
<body>
    <main style="flex:1 0 auto;">
        @yield('content')
    </main>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
