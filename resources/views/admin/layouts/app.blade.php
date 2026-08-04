<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel - @yield('title')</title>

  @vite('resources/css/app.css')
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

  <!-- Iconify -->
  <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
</head>

<body class="bg-gray-50 font-sans antialiased">

  <!-- Container Utama -->
  <div class="flex min-h-screen">

   <!-- Sidebar -->
<aside class="w-64 bg-white border-r border-gray-200 shadow-sm flex flex-col">
  <div class="p-6 border-b border-gray-100">
    <h1 class="text-2xl font-extrabold text-green-600 tracking-tight">Al-Fattah Admin</h1>
  </div>

  <!-- Navigasi -->
  <nav class="flex-1 px-4 py-6 space-y-3 text-sm">

    <!-- Kelola Dashboard -->
    <div x-data="{ open: true }" class="space-y-1">
      <button @click="open = !open"
        class="flex items-center justify-between w-full px-4 py-2 font-semibold text-gray-600 hover:text-green-700 rounded-lg hover:bg-green-50 transition-all duration-200">
        <div class="flex items-center gap-2">
          <span class="iconify text-green-600" data-icon="mdi:view-dashboard-outline"></span>
          <span>Kelola Dashboard</span>
        </div>
        <span class="iconify text-gray-500 transition-transform duration-300" :class="open ? 'rotate-180' : ''" data-icon="mdi:chevron-down"></span>
      </button>

      <div x-show="open" class="ml-6 mt-1 space-y-1" x-transition>
        <a href="{{ route('admin.dashboard') }}"
          class="flex items-center gap-2 px-3 py-2 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-700 transition">
          <span class="iconify text-green-600" data-icon="mdi:view-dashboard-outline"></span>
          Dashboard
        </a>
        <a href="{{ route('admin.heroes.index') }}"
          class="flex items-center gap-2 px-3 py-2 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-700 transition">
          <span class="iconify text-green-600" data-icon="mdi:image-multiple-outline"></span>
          Hero Slider
        </a>
        <a href="{{ route('admin.posts.index') }}"
          class="flex items-center gap-2 px-3 py-2 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-700 transition">
          <span class="iconify text-green-600" data-icon="mdi:newspaper-variant-outline"></span>
          Berita
        </a>
        <a href="{{ route('admin.videos.index') }}"
          class="flex items-center gap-2 px-3 py-2 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-700 transition">
          <span class="iconify text-green-600" data-icon="mdi:video-outline"></span>
          Video
        </a>
        <a href="{{ route('admin.alumnis.index') }}"
          class="flex items-center gap-2 px-3 py-2 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-700 transition">
          <span class="iconify text-green-600" data-icon="mdi:account-group-outline"></span>
          Alumni
        </a>
      </div>
    </div>

    <!-- Kelola User -->
    <div x-data="{ open: false }" class="space-y-1">
      <button @click="open = !open"
        class="flex items-center justify-between w-full px-4 py-2 font-semibold text-gray-600 hover:text-green-700 rounded-lg hover:bg-green-50 transition-all duration-200">
        <div class="flex items-center gap-2">
          <span class="iconify text-green-600" data-icon="mdi:account-multiple-outline"></span>
          <span>Kelola User</span>
        </div>
        <span class="iconify text-gray-500 transition-transform duration-300" :class="open ? 'rotate-180' : ''" data-icon="mdi:chevron-down"></span>
      </button>

      <div x-show="open" class="ml-6 mt-1 space-y-1" x-transition>
        <a href="{{ route('admin.users.index') }}"
   class="flex items-center gap-2 px-3 py-2 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-700 transition">
   <span class="iconify text-green-600" data-icon="mdi:account-tie-outline"></span>
   User
        </a>
      </div>
    </div>

    <!-- Kelola Pendaftar -->
    <div x-data="{ open: false }" class="space-y-1">
      <button @click="open = !open"
        class="flex items-center justify-between w-full px-4 py-2 font-semibold text-gray-600 hover:text-green-700 rounded-lg hover:bg-green-50 transition-all duration-200">
        <div class="flex items-center gap-2">
          <span class="iconify text-green-600" data-icon="mdi:clipboard-account-outline"></span>

          <span>Kelola Pendaftar</span>
        </div>
        <span class="iconify text-gray-500 transition-transform duration-300" :class="open ? 'rotate-180' : ''" data-icon="mdi:chevron-down"></span>
      </button>

      <div x-show="open" class="ml-6 mt-1 space-y-1" x-transition>
        <a href="{{ route('admin.pendaftar.index') }}"
          class="flex items-center gap-2 px-3 py-2 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-700 transition">
          <span class="iconify text-green-600" data-icon="mdi:account-details-outline"></span>
          Data Pendaftar
        </a>
       <a href="{{ route('admin.pendaftar.verifikasi') }}"
    class="flex items-center gap-2 px-3 py-2 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-700 transition">
    <span class="iconify text-green-600" data-icon="mdi:check-decagram-outline"></span>
    Verifikasi Pendaftar
  </a>

  <a href="{{ route('admin.pendaftar.arsip') }}"
    class="flex items-center gap-2 px-3 py-2 text-gray-700 rounded-lg hover:bg-green-50 hover:text-green-700 transition">
    <span class="iconify text-green-600" data-icon="mdi:archive-outline"></span>
    Arsip Pendaftar
  </a>

      </div>
    </div>
  </nav>

  <!-- Footer Sidebar -->
  <div class="p-4 border-t border-gray-100 text-xs text-gray-500 text-center">
    © 2025 Pesantren Al-Fattah
  </div>
</aside>


    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col">

      <!-- Navbar -->
      <header class="bg-white border-b border-gray-200 px-6 py-4 flex justify-between items-center sticky top-0 z-20 shadow-sm">
        <h2 class="text-xl font-semibold text-gray-800">@yield('title')</h2>

        <div class="flex items-center space-x-4">
          <span class="flex items-center text-gray-700 font-medium">
            <span class="iconify text-green-600 mr-2" data-icon="mdi:account-circle-outline"></span>
            {{ Auth::user()->name ?? 'Admin' }}
          </span>

          <!-- Tombol Logout -->
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
              type="submit"
              class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-red-500 to-red-600 text-white font-semibold rounded-lg
                     hover:from-red-600 hover:to-red-700 focus:ring-4 focus:ring-red-300 shadow-md hover:shadow-lg
                     transform hover:-translate-y-0.5 transition-all duration-300">
              <span class="iconify text-white" data-icon="mdi:logout"></span>
              Logout
            </button>
          </form>
        </div>
      </header>

      <!-- Isi Konten -->
      <main class="flex-1 overflow-y-auto p-8 bg-gray-50">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-8 transition-all duration-300 hover:shadow-lg">
          @yield('content')
        </div>
      </main>

    </div>
  </div>

</body>
</html>
