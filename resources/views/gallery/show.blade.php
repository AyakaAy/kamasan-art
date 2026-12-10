<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri — KAMASAN ART</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body.kamasan-body {
            background-color: #171411;
            color: #F5F2EB;
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            margin: 0;
        }
    </style>
</head>
<body class="kamasan-body">
    @if (\Illuminate\Support\Facades\View::exists('layouts.navbar'))
        @include('layouts.navbar')
    @endif

    <main class="container py-5" style="max-width: 1120px;">
    </main>

    @if (\Illuminate\Support\Facades\View::exists('layouts.footer'))
        @include('layouts.footer')
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>