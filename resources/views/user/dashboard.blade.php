@extends('layouts.user')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-100 via-blue-50 to-purple-100 p-4 md:p-8">
    <!-- Header -->
    <div class="bg-white rounded-2xl shadow-lg p-6 md:p-8 mb-8 flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="text-center md:text-left">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                Assalamu'alaikum, {{ Auth::user()->name }} 👋
            </h1>
            <p class="text-gray-600 mt-1">Selamat datang di Dashboard Santri Pesantren Al Fattah</p>
        </div>
        <div>
    @if(Auth::user()->profile)
        <img src="{{ asset('storage/' . Auth::user()->profile) }}"
             alt="Foto Profil"
             class="h-16 w-16 md:h-20 md:w-20 rounded-full shadow-lg border-4 border-green-200 object-cover">
    @else
        <div class="h-16 w-16 md:h-20 md:w-20 rounded-full shadow-lg border-4 border-green-200 flex items-center justify-center bg-gray-100">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-8 w-8 text-gray-400"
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
</div>

    </div>

    <!-- Grid Menu Cepat -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Lengkapi Data -->
        <a href="{{ route('user.data') }}"
           class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl hover:scale-[1.03] transition duration-300 flex flex-col items-center text-center">
            <div class="bg-blue-100 text-blue-600 p-4 rounded-full mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16h8M8 12h8m-6 8h6m2 0a2 2 0 002-2V6a2 2 0 00-2-2H8l-2 2v12a2 2 0 002 2h10z" />
                </svg>
            </div>
            <h2 class="font-semibold text-lg">Lengkapi Data</h2>
            <p class="text-sm text-gray-500 mt-1">Isi data pendaftaran dengan lengkap.</p>
        </a>

        <!-- Status Pendaftaran -->
        <a href="{{ route('user.status') }}"
           class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl hover:scale-[1.03] transition duration-300 flex flex-col items-center text-center">
            <div class="bg-green-100 text-green-600 p-4 rounded-full mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h2 class="font-semibold text-lg">Status Pendaftaran</h2>
            <p class="text-sm text-gray-500 mt-1">Cek status pendaftaran santri.</p>
        </a>

        <!-- Cetak Bukti -->
        <a href="{{ route('user.bukti') }}"
           class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl hover:scale-[1.03] transition duration-300 flex flex-col items-center text-center">
            <div class="bg-purple-100 text-purple-600 p-4 rounded-full mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9V2h12v7M6 18h12v-6H6v6z" />
                </svg>
            </div>
            <h2 class="font-semibold text-lg">Cetak Bukti</h2>
            <p class="text-sm text-gray-500 mt-1">Download atau cetak bukti pendaftaran.</p>
        </a>
    </div>

    <!-- Informasi Pesantren -->
    <div class="mt-10 bg-white rounded-2xl shadow-md p-6 md:p-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
            📢 Informasi Penting
        </h2>
        <div class="space-y-4">
            <div class="flex items-start gap-3">
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-medium">Pendaftaran</span>
                <p class="text-gray-700">Waktu pendaftaran dibuka hingga <span class="font-semibold">30 Juni 2025</span>.</p>
            </div>
            <div class="flex items-start gap-3">
                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-medium">Tes Masuk</span>
                <p class="text-gray-700">Tes masuk dilaksanakan pada <span class="font-semibold">10 Juli 2025</span>.</p>
            </div>
            <div class="flex items-start gap-3">
                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-medium">Kontak</span>
                <p class="text-gray-700">Hubungi admin melalui WhatsApp jika ada kendala.</p>
            </div>
        </div>
    </div>
</div>
@endsection
