@extends('layouts.app')

@section('content')
<section class="min-h-screen flex items-center justify-center bg-gradient-to-tr from-green-50 via-white to-green-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 transition-colors duration-500 px-6 py-16">
    <div class="relative w-full max-w-lg">
        <!-- Background Glow -->
        <div class="absolute inset-0 bg-green-500/20 blur-3xl rounded-3xl"></div>

        <div class="relative bg-white/70 dark:bg-gray-900/70 backdrop-blur-xl border border-green-200/30 dark:border-gray-700 shadow-2xl rounded-2xl p-8 md:p-10 transition duration-500">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold text-green-700 dark:text-green-400 mb-2">Formulir Pendaftaran Santri</h2>
                <p class="text-gray-600 dark:text-gray-300 text-sm">Isi data dengan benar untuk melanjutkan ke tahap pembayaran.</p>
            </div>

            {{-- ✅ Tampilkan Notifikasi Error --}}
            @if ($errors->any())
                <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg" role="alert">
                    <p class="font-semibold mb-1">Terjadi kesalahan:</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ✅ Tampilkan Notifikasi Sukses --}}
            @if (session('success'))
                <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg" role="alert">
                    <p class="font-semibold">{{ session('success') }}</p>
                </div>
            @endif

            <form action="{{ route('pendaftaran.bayar') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1">Nama Lengkap</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-green-500">
                            <i class="mdi mdi-account"></i>
                        </span>
                        <input type="text" name="nama"
                            value="{{ old('nama') }}"
                            class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-green-500 focus:outline-none"
                            placeholder="Masukkan nama lengkap" required>
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1">Email</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-green-500">
                            <i class="mdi mdi-email"></i>
                        </span>
                        <input type="email" name="email"
                            value="{{ old('email') }}"
                            class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-green-500 focus:outline-none"
                            placeholder="contoh: santri@email.com" required>
                    </div>
                </div>

                <!-- Nomor HP -->
                <div>
                    <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1">Nomor HP</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-green-500">
                            <i class="mdi mdi-phone"></i>
                        </span>
                        <input type="text" name="telepon"
                            value="{{ old('telepon') }}"
                            class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-green-500 focus:outline-none"
                            placeholder="contoh: 081234567890" required>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Isi dengan <strong>08…</strong> tanpa +62, sistem akan otomatis mengubah ke format internasional.
                    </p>
                </div>

                <!-- Tombol -->
                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 active:scale-95 transition-transform text-white py-3 rounded-lg font-semibold flex items-center justify-center gap-2 shadow-lg">
                        <i class="mdi mdi-arrow-right-bold-circle-outline text-xl"></i>
                        Lanjut ke Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Tambahkan link icon MDI -->
<link href="https://cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css" rel="stylesheet">
@endsection
