@extends('admin.layouts.app')

@section('title', 'Data Pendaftar')

@section('content')
<div class="flex justify-between items-center mb-6">
  <h2 class="text-2xl font-bold text-gray-800">📋 Data Pendaftar</h2>
  <a href="{{ route('admin.pendaftar.create') }}"
     class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition-all duration-200 ease-in-out transform hover:scale-105">
     + Tambah Data
  </a>
</div>

@if(session('success'))
  <div class="p-3 bg-green-100 text-green-700 rounded mb-4 border border-green-300 shadow-sm">
    ✅ {{ session('success') }}
  </div>
@endif

<div class="overflow-x-auto">
  <table class="min-w-full border border-gray-200 rounded-xl overflow-hidden shadow-sm">
    <thead class="bg-green-600 text-white text-sm uppercase">
      <tr>
        <th class="py-3 px-4 text-left font-semibold">Nama Lengkap</th>
        <th class="py-3 px-4 text-left font-semibold">NIK</th>
        <th class="py-3 px-4 text-left font-semibold">Jenis Kelamin</th>
        <th class="py-3 px-4 text-left font-semibold">Status</th>
        <th class="py-3 px-4 text-center font-semibold">Aksi</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-200 bg-white text-sm">
      @forelse ($pendaftar as $data)
        <tr class="hover:bg-green-50 transition-colors duration-200">
          <td class="py-3 px-4">{{ $data->nama_lengkap }}</td>
          <td class="py-3 px-4">{{ $data->nik }}</td>
          <td class="py-3 px-4">{{ $data->jenis_kelamin }}</td>
          <td class="py-3 px-4">
            <span class="px-3 py-1 text-xs font-semibold rounded-full
              {{ $data->status == 'Pending'
                ? 'bg-yellow-100 text-yellow-700 border border-yellow-300'
                : ($data->status == 'Terverifikasi'
                  ? 'bg-green-100 text-green-700 border border-green-300'
                  : 'bg-red-100 text-red-700 border border-red-300') }}">
              {{ $data->status }}
            </span>
          </td>
          <td class="py-3 px-4 text-center">
            <div class="flex justify-center space-x-2">
              <a href="{{ route('admin.pendaftar.edit', $data->id) }}"
                 class="inline-flex items-center px-3 py-1.5 bg-blue-500 text-white text-xs font-semibold rounded-lg hover:bg-blue-600 transition-all duration-200 shadow-sm">
                 ✏️ Edit
              </a>
              <form action="{{ route('admin.pendaftar.destroy', $data->id) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-xs font-semibold rounded-lg hover:bg-red-700 transition-all duration-200 shadow-sm">
                        🗑️ Hapus
                </button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="5" class="py-4 text-center text-gray-500 italic">
            Belum ada data pendaftar.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
