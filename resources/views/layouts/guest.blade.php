
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Autentikasi') | SIP-IB</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="sipib-body">
    <main class="guest-container">
        @yield('content')
    </main>
</body>
</html>
