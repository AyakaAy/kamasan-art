
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'KAMASAN ART — Preserving the Heritage of Kamasan Painting')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    @stack('styles')
</head>

<body class="km-body">

    {{-- Navbar --}}
    <div class="relative z-50 bg-[#14110F]">
        @include('layouts.navbar')
    </div>

    {{-- Konten halaman --}}
    <main id="mainContent" class="km-main-content relative z-10">
        @yield('content')
    </main>

    {{-- Footer --}}
    @if (!request()->routeIs('orders.*'))
        <div class="relative z-10">
            @include('layouts.footer')
        </div>
    @endif

    @stack('scripts')

</body>
</html>
