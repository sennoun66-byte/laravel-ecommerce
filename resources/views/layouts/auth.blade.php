<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Shopping')</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f4f6; margin: 0; }
        .card { max-width: 400px; margin: 60px auto; background: #fff; padding: 28px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        h1 { margin-top: 0; font-size: 24px; }
        label { display: block; margin: 14px 0 4px; font-weight: bold; }
        input[type=text], input[type=email], input[type=password] { width: 100%; padding: 9px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        label.inline { font-weight: normal; }
        button { margin-top: 18px; width: 100%; padding: 10px; background: #2f5496; color: #fff; border: 0; border-radius: 4px; font-size: 16px; cursor: pointer; }
        .alert { background: #fde8e8; color: #9b1c1c; padding: 10px; border-radius: 4px; margin-bottom: 10px; }
        .alert ul { margin: 0; padding-left: 18px; }
        a { color: #2f5496; }
    </style>
</head>
<body>
    <main class="card">
        @yield('content')
    </main>
</body>
</html>