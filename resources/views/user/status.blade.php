@extends('layouts.user')

@section('content')
<div class="bg-white shadow-md rounded-lg p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Status Pendaftaran</h1>

    @if($dataPendaftar)
        @php
            $statusClass = match($dataPendaftar->status) {
                'Pending'       => 'bg-yellow-100 text-yellow-800',
                'Terverifikasi' => 'bg-green-100 text-green-800',
                'Ditolak'       => 'bg-red-100 text-red-800',
                default         => 'bg-gray-100 text-gray-800',
            };
        @endphp

        <p class="text-gray-700">
            Halo <b>{{ $dataPendaftar->nama_lengkap }}</b>, status pendaftaranmu adalah:
        </p>

        <div class="mt-4 p-4 rounded-lg {{ $statusClass }}">
            {{ $dataPendaftar->status }}
        </div>
    @else
        <p class="text-gray-500">Kamu belum melengkapi data pendaftaran.</p>
    @endif
</div>
@endsection
