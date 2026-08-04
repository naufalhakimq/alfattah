<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Al Fattah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('user.dashboard') }}" class="flex items-center space-x-2">
                        <img src="{{ asset('images/logo/logo.png') }}" alt="Logo" class="h-10 w-10 rounded-full">
                        <span class="font-bold text-gray-800 text-lg">Al Fattah</span>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('user.dashboard') }}" class="text-gray-700 hover:text-green-600">Home</a>
                    <a href="{{ route('user.data') }}" class="text-gray-700 hover:text-green-600">Lengkapi Data</a>
                    <a href="{{ route('user.status') }}" class="text-gray-700 hover:text-green-600">Status</a>
                    <a href="{{ route('user.bukti') }}" class="text-gray-700 hover:text-green-600">Cetak Bukti</a>
                </div>

                <!-- Profil + Hamburger -->
                <div class="flex items-center gap-2 relative">
                    <!-- Nama -->
                    <span class="hidden sm:block text-gray-700">👋 {{ Auth::user()->name }}</span>
<!-- Dropdown Profil -->
<div class="relative" x-data="{ openDropdown: false }">
    <!-- Foto Profil -->
    <button @click="openDropdown = !openDropdown"
            @click.away="openDropdown = false"
            class="flex items-center cursor-pointer focus:outline-none">
        @if(Auth::user()->profile)
            <img src="{{ asset('storage/' . Auth::user()->profile) }}"
                 alt="Foto Profil"
                 class="h-10 w-10 rounded-full border object-cover">
        @else
            <div class="h-10 w-10 rounded-full border bg-gray-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-6 w-6 text-gray-400"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M5.121 17.804A9 9 0 1112 21a9 9 0 01-6.879-3.196zM15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
        @endif
    </button>

    <!-- Dropdown -->
    <div x-show="openDropdown"
         x-transition
         class="absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow-md">
        <a href="{{ route('profile.edit') }}"
           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
           Profil
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                Keluar
            </button>
        </form>
    </div>
</div>


                    <!-- Hamburger -->
                    <div class="md:hidden flex items-center">
                        <button @click="open = !open" type="button"
                                class="text-gray-600 hover:text-green-600 focus:outline-none">
                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path :class="{'hidden': open, 'block': !open }" class="block"
                                      stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 6h16M4 12h16M4 18h16"/>
                                <path :class="{'block': open, 'hidden': !open }" class="hidden"
                                      stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="md:hidden" x-show="open" @click.away="open = false">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('user.dashboard') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">Home</a>
                <a href="{{ route('user.data') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">Lengkapi Data</a>
                <a href="{{ route('user.status') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">Status</a>
                <a href="{{ route('user.bukti') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">Cetak Bukti</a>
            </div>
        </div>
    </nav>

    <!-- Konten -->
    <main class="p-6">
        @yield('content')
    </main>
</body>
</html>
