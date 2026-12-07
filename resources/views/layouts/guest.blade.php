<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Shopping')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
        }
        .auth-card {
            border: 0;
            border-radius: 1.25rem;
        }
        .brand-badge {
            width: 72px;
            height: 72px;
            margin: -36px auto 1rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            box-shadow: 0 6px 18px rgba(13, 110, 253, .45);
        }
        .btn-gradient {
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #0d6efd, #6610f2);
        }
        .btn-gradient:hover {
            color: #fff;
            filter: brightness(1.1);
        }
    </style>
</head>
<body class="d-flex align-items-center py-5">
    <main class="container">
        <div class="mx-auto" style="max-width: 440px;">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>