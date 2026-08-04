@extends('admin.layouts.app')

@section('title', 'Detail Pendaftar')

@section('content')
<div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-200">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-3xl font-bold text-gray-800 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-500" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 2a6 6 0 016 6v1h1a1 1 0 010 2h-1v1a6 6 0 11-12 0v-1H3a1 1 0 010-2h1V8a6 6 0 016-6z" />
            </svg>
            Detail Pendaftar
        </h2>
        <a href="{{ route('admin.pendaftar.arsip') }}"
           class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200">
           ← Kembali ke Arsip
        </a>
    </div>

    <div class="grid md:grid-cols-2 gap-6 text-gray-700">
        <div>
            <p class="text-lg font-semibold mb-2 text-gray-900">{{ $pendaftar->nama_lengkap }}</p>
            <div class="space-y-2">
                <p><strong class="text-gray-800">NIK:</strong> {{ $pendaftar->nik }}</p>
                <p><strong class="text-gray-800">Tempat Lahir:</strong> {{ $pendaftar->tempat_lahir }}</p>
                <p><strong class="text-gray-800">Tanggal Lahir:</strong> {{ \Carbon\Carbon::parse($pendaftar->tanggal_lahir)->translatedFormat('d F Y') }}</p>
                <p><strong class="text-gray-800">Jenis Kelamin:</strong> {{ $pendaftar->jenis_kelamin }}</p>
                <p><strong class="text-gray-800">Alamat:</strong> {{ $pendaftar->alamat }}</p>
            </div>
        </div>

        <div>
            <div class="space-y-2">
                <p><strong class="text-gray-800">Nama Ayah:</strong> {{ $pendaftar->nama_ayah }}</p>
                <p><strong class="text-gray-800">Nama Ibu:</strong> {{ $pendaftar->nama_ibu }}</p>
                <p><strong class="text-gray-800">Status:</strong>
                    @if ($pendaftar->status === 'Pending')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                            <span class="w-2 h-2 mr-1 bg-yellow-500 rounded-full"></span> Pending
                        </span>
                    @elseif ($pendaftar->status === 'Terverifikasi')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                            <span class="w-2 h-2 mr-1 bg-green-500 rounded-full"></span> Terverifikasi
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                            <span class="w-2 h-2 mr-1 bg-red-500 rounded-full"></span> Ditolak
                        </span>
                    @endif
                </p>

                <p><strong class="text-gray-800">Dibuat Pada:</strong> {{ $pendaftar->created_at->format('d M Y H:i') }}</p>
            </div>
        </div>
    </div>

    <hr class="my-6 border-gray-300">

    <h3 class="text-xl font-semibold text-gray-800 mb-4">📎 Dokumen Pendukung</h3>
    <div class="grid md:grid-cols-3 gap-4">
        @if($pendaftar->akta)
            <a href="{{ asset('storage/' . $pendaftar->akta) }}" target="_blank"
               class="group border border-gray-200 rounded-xl p-4 flex flex-col items-center hover:shadow-md hover:bg-blue-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-blue-500 mb-2 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m-2-10V4m0 0a2 2 0 00-2-2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8a2 2 0 00-.586-1.414l-4-4A2 2 0 0014 2z" />
                </svg>
                <span class="text-sm font-medium text-blue-600">Akta</span>
            </a>
        @endif

        @if($pendaftar->ijazah)
            <a href="{{ asset('storage/' . $pendaftar->ijazah) }}" target="_blank"
               class="group border border-gray-200 rounded-xl p-4 flex flex-col items-center hover:shadow-md hover:bg-green-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-green-500 mb-2 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m-2-10V4m0 0a2 2 0 00-2-2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8a2 2 0 00-.586-1.414l-4-4A2 2 0 0014 2z" />
                </svg>
                <span class="text-sm font-medium text-green-600">Ijazah</span>
            </a>
        @endif

        @if($pendaftar->kk)
            <a href="{{ asset('storage/' . $pendaftar->kk) }}" target="_blank"
               class="group border border-gray-200 rounded-xl p-4 flex flex-col items-center hover:shadow-md hover:bg-purple-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-purple-500 mb-2 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m-2-10V4m0 0a2 2 0 00-2-2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8a2 2 0 00-.586-1.414l-4-4A2 2 0 0014 2z" />
                </svg>
                <span class="text-sm font-medium text-purple-600">Kartu Keluarga (KK)</span>
            </a>
        @endif
    </div>

    @if(!$pendaftar->akta && !$pendaftar->ijazah && !$pendaftar->kk)
        <p class="text-gray-500 italic mt-2">Tidak ada dokumen yang diunggah.</p>
    @endif
</div>
@endsection
