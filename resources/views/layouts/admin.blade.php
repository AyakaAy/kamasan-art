<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Dashboard') — Kamasan Art Admin</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Inter:wght@400;500;600;700&display=swap"
    rel="stylesheet"
  />

  @vite(['resources/css/layouts/sidebar-admin.css', 'resources/js/admin/sidebar.js'])
</head>
<body class="bg-[#12100E] text-[#EAE2D3] font-sans antialiased">

  <div class="flex min-h-screen">
    <!-- ==================== SIDEBAR ==================== -->
    <aside
      id="sidebar"
      class="sidebar fixed inset-y-0 left-0 z-40 flex w-[260px] flex-col justify-between border-r border-[#2B2620] bg-[#181512] transition-transform duration-300 lg:static lg:translate-x-0"
    >
      <div>
        <!-- Header Brand -->
        <div class="flex items-center gap-3 border-b border-[#2B2620] px-5 py-5">
          <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-[#3E3323] bg-[#2B2318] text-[#E2C275]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 2l1.8 5.2L19 9l-5.2 1.8L12 16l-1.8-5.2L5 9l5.2-1.8L12 2zm7 12l.9 2.6L22.5 17.5l-2.6.9L19 21l-.9-2.6-2.6-.9 2.6-.9L19 14zM5 15l.7 2L7.7 17.7l-2 .7L5 20.4l-.7-2L2.3 17.7l2-.7L5 15z"/>
            </svg>
          </div>
          <div class="leading-tight">
            <h1 class="brand-title text-[16px] font-bold tracking-wider text-[#E2C275]">
              MADE KAMASAN
            </h1>
            <p class="text-[10px] font-semibold tracking-[0.18em] text-[#A89E8E] uppercase">
              Studio Admin
            </p>
          </div>
        </div>

        <!-- Navigasi Utama -->
        <div class="px-3 pt-6">
          <p class="mb-3 px-3 text-[10px] font-semibold tracking-[0.16em] text-[#8E8577] uppercase">
            Navigasi Utama
          </p>

          <nav class="space-y-1.5">
            <!-- Dashboard -->
            <a
              href="{{ route('admin.dashboard') }}"
              class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] font-medium transition {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
              </svg>
              <span>Dashboard Ringkasan</span>
            </a>

            <!-- Manajemen Pesanan -->
            <a
              href="{{ route('admin.orders.index') }}"
              class="nav-item flex items-center justify-between gap-2 rounded-lg px-3 py-2.5 text-[13.5px] font-medium transition {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
            >
              <span class="flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="leading-snug">Manajemen Pesanan</span>
              </span>
            </a>

            <!-- Katalog & Stok -->
            <a
              href="{{ route('admin.products.index') }}"
              class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] font-medium transition {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
              </svg>
              <span>Katalog &amp; Stok Produk</span>
            </a>
          </nav>
        </div>
      </div>

      <!-- Footer Profil Sidebar -->
      <div class="space-y-2.5 border-t border-[#2B2620] p-3.5">
        <div class="flex items-center justify-between rounded-xl border border-[#2C261F] bg-[#1E1A16] px-3 py-2.5">
          <div class="flex items-center gap-2.5">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#E2C275] text-[#181512]">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </div>
            <div class="leading-tight">
              <p class="text-[12.5px] font-semibold text-[#F0E6D2]">Pengelola Studio</p>
              <p class="text-[11px] text-[#B8AE9E]">Admin Tunggal</p>
            </div>
          </div>
          <span class="h-2 w-2 rounded-full bg-[#5BC68D]" title="Online"></span>
        </div>

        <button
          id="logoutBtn"
          type="button"
          class="flex w-full items-center justify-center gap-2 rounded-lg border border-[#322C24] bg-[#211D18] px-3 py-2 text-[12.5px] font-medium text-[#D6CCBC] transition hover:border-[#4A3F2F] hover:bg-[#2B251E] hover:text-white"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
          </svg>
          <span>Keluar Sesi</span>
        </button>
      </div>
    </aside>

    <!-- Overlay untuk mobile -->
    <div id="sidebarOverlay" class="fixed inset-0 z-30 hidden bg-black/60 lg:hidden"></div>

    <!-- ==================== KONTEN UTAMA ==================== -->
    <div class="flex min-w-0 flex-1 flex-col p-4 lg:p-6">

      <!-- TOPBAR -->
      <header class="topbar flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#2C2721] bg-[#0B0A09] px-5 py-3.5 shadow-sm">
        <!-- Kiri: Tombol Menu Mobile + Breadcrumb -->
        <div class="flex items-center gap-3">
          <button
            id="menuToggle"
            type="button"
            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#2C2721] text-[#D6CCBC] hover:bg-[#1E1A16] lg:hidden"
            aria-label="Buka Sidebar"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>

          <div class="leading-tight">
            <p class="text-[11px] font-medium tracking-[0.08em] text-[#A89E8E] uppercase">
              ADMIN / @yield('breadcrumb', 'DASHBOARD')
            </p>
            <h2 class="text-[18px] font-bold text-[#F5EFE6]">
              @yield('title', 'Dashboard')
            </h2>
          </div>
        </div>

        <!-- Kanan: Jam Dinamis + Ikon Aksi + Profil -->
        <div class="flex items-center gap-3 sm:gap-4">
          <!-- Jam Dinamis GMT+8 Makassar / UTC+8 Singapore -->
          <div class="hidden items-center gap-2 rounded-xl border border-[#2C2721] bg-[#161310] px-3.5 py-2 sm:flex">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#E2C275]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="leading-tight">
              <p id="liveClock" class="clock-text text-[13px] font-semibold text-[#F5EFE6]">
                --:--:--
              </p>
              <p id="liveDate" class="text-[10px] text-[#A89E8E]">
                GMT+8 Makassar 
              </p>
            </div>
          </div>

          <!-- Ikon Kalender & Notifikasi -->
          <div class="flex items-center gap-1.5">
            <button
              type="button"
              class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-[#D6CCBC] transition hover:bg-[#1E1A16] hover:text-[#E2C275]"
              title="Kalender"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </button>

            <button
              type="button"
              class="relative inline-flex h-9 w-9 items-center justify-center rounded-lg text-[#D6CCBC] transition hover:bg-[#1E1A16] hover:text-[#E2C275]"
              title="Notifikasi"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
              </svg>
              <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-[#E2C275]"></span>
            </button>
          </div>

          <!-- Divider Vertikal -->
          <div class="hidden h-8 w-px bg-[#2C2721] sm:block"></div>

          <!-- Profil Admin -->
          <button
            type="button"
            class="flex items-center gap-3 rounded-lg px-2 py-1 text-left transition hover:bg-[#1E1A16]"
          >
            <div class="hidden leading-tight sm:block">
              <p class="text-[13.5px] font-bold text-[#F5EFE6]">Administrator</p>
              <p class="text-[11px] text-[#A89E8E]">Pengelola Studio</p>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#A89E8E]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
        </div>
      </header>

      <!-- Konten Dinamis -->
      <main class="mt-6 flex-1 rounded-2xl border border-[#2B2620] bg-[#181512] p-6">
        @yield('content')
      </main>

    </div>
  </div>

  <!-- ==================== MODAL KONFIRMASI KELUAR ==================== -->
  <div
    id="logoutModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
  >
    <div class="w-full max-w-sm rounded-2xl border border-[#2C2721] bg-[#181512] p-6 shadow-2xl">
      <div class="flex items-center gap-3">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-[#4A3C22] bg-[#2B2318] text-[#E2C275]">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
          </svg>
        </div>
        <div>
          <h3 class="text-[15px] font-bold text-[#F5EFE6]">Keluar dari Sesi Admin?</h3>
          <p class="text-[12px] text-[#A89E8E]">Kamu akan diarahkan kembali ke halaman utama.</p>
        </div>
      </div>

      <div class="mt-6 flex items-center justify-end gap-2.5">
        <button
          id="cancelLogout"
          type="button"
          class="rounded-lg border border-[#322C24] bg-[#211D18] px-4 py-2 text-[12.5px] font-medium text-[#D6CCBC] transition hover:bg-[#2B251E] hover:text-white"
        >
          Tidak, Tetap di Sini
        </button>

        <form method="POST" action="{{ Route::has('admin.logout') ? route('admin.logout') : (Route::has('logout') ? route('logout') : url('/home')) }}">
          @csrf
          <button
            type="submit"
            class="rounded-lg bg-[#E2C275] px-4 py-2 text-[12.5px] font-semibold text-[#181512] transition hover:bg-[#ebd08c]"
          >
            Ya, Keluar
          </button>
        </form>
      </div>
    </div>
  </div>

</body>
</html>