@extends('admin.layouts.app')

@section('title', 'Verifikasi Pendaftar')

@section('content')
<div x-data="{ showModal: false, selectedData: {} }" class="bg-white shadow-xl rounded-2xl p-6 border border-gray-200">
    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
        🕵️‍♂️ Verifikasi Pendaftar
    </h2>

    {{-- ✅ Notifikasi Sukses --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg animate-fade-in-down">
            {{ session('success') }}
        </div>
    @endif

    @if($pendaftar->count() > 0)
        <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
            <table class="min-w-full text-gray-700">
                <thead class="bg-green-100 text-gray-800">
                    <tr>
                        <th class="py-3 px-4 text-left font-semibold">Nama</th>
                        <th class="py-3 px-4 text-left font-semibold">NIK</th>
                        <th class="py-3 px-4 text-left font-semibold">Status</th>
                        <th class="py-3 px-4 text-left font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($pendaftar as $item)
                    <tr class="hover:bg-gray-50 transition-all duration-200">
                        <td class="py-3 px-4 font-medium">{{ $item->nama_lengkap }}</td>
                        <td class="py-3 px-4">{{ $item->nik }}</td>
                        <td class="py-3 px-4">
                            @if($item->status === 'Terverifikasi')
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Terverifikasi</span>
                            @elseif($item->status === 'Ditolak')
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">Ditolak</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">Pending</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 flex flex-wrap gap-2">
                            {{-- Tombol Lihat Berkas --}}
                            <button
                                @click="
                                    selectedData = {
                                        nama: '{{ $item->nama_lengkap }}',
                                      kk: '{{ $item->kk ? asset('storage/' . $item->kk) : '' }}',
akta: '{{ $item->akta ? asset('storage/' . $item->akta) : '' }}',
ijazah: '{{ $item->ijazah ? asset('storage/' . $item->ijazah) : '' }}',

                                    };
                                    showModal = true;
                                "
                                class="bg-indigo-500 hover:bg-indigo-600 text-white px-3 py-1 rounded-lg text-sm transition transform hover:-translate-y-0.5 shadow-sm">
                                📂 Lihat Berkas
                            </button>

                            <form action="{{ route('admin.pendaftar.updateStatus', $item->id) }}" method="POST" class="inline">
    @csrf
    <input type="hidden" name="status" value="Terverifikasi">
    <button type="submit"
        class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg text-sm">
        ✅ Verifikasi
    </button>
</form>

<form action="{{ route('admin.pendaftar.updateStatus', $item->id) }}" method="POST" class="inline">
    @csrf
    <input type="hidden" name="status" value="Ditolak">
    <button type="submit"
        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg text-sm">
        ❌ Tolak
    </button>
</form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-gray-600 mt-6 text-center">Tidak ada pendaftar yang perlu diverifikasi.</p>
    @endif

    {{-- ✅ Modal Lihat Berkas --}}
    <div x-show="showModal" x-transition class="fixed inset-0 flex items-center justify-center bg-black/50 backdrop-blur-sm z-50">
        <div class="bg-white rounded-2xl shadow-2xl p-6 w-11/12 max-w-4xl relative animate-pop-up">
            <button @click="showModal = false"
                class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 transition text-xl font-bold">
                ✖
            </button>
            <h3 class="text-lg font-semibold mb-4 text-gray-800">📁 Berkas Pendaftar</h3>
            <p class="text-gray-600 mb-4 text-sm">Nama: <span class="font-semibold text-gray-800" x-text="selectedData.nama"></span></p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- KK -->
                <template x-if="selectedData.kk">
                    <div class="bg-gray-50 border rounded-lg p-3 text-center">
                        <h4 class="font-semibold text-sm text-gray-700 mb-2">Kartu Keluarga</h4>
                        <iframe :src="selectedData.kk" class="w-full h-64 rounded-lg border"></iframe>
                        <a :href="selectedData.kk" target="_blank" class="block mt-2 text-blue-600 text-sm hover:underline">⬇️ Lihat / Unduh KK</a>
                    </div>
                </template>

                <!-- Akta -->
                <template x-if="selectedData.akta">
                    <div class="bg-gray-50 border rounded-lg p-3 text-center">
                        <h4 class="font-semibold text-sm text-gray-700 mb-2">Akta Kelahiran</h4>
                        <iframe :src="selectedData.akta" class="w-full h-64 rounded-lg border"></iframe>
                        <a :href="selectedData.akta" target="_blank" class="block mt-2 text-blue-600 text-sm hover:underline">⬇️ Lihat / Unduh Akta</a>
                    </div>
                </template>

                <!-- Ijazah -->
                <template x-if="selectedData.ijazah">
                    <div class="bg-gray-50 border rounded-lg p-3 text-center">
                        <h4 class="font-semibold text-sm text-gray-700 mb-2">Ijazah</h4>
                        <iframe :src="selectedData.ijazah" class="w-full h-64 rounded-lg border"></iframe>
                        <a :href="selectedData.ijazah" target="_blank" class="block mt-2 text-blue-600 text-sm hover:underline">⬇️ Lihat / Unduh Ijazah</a>
                    </div>
                </template>
            </div>

            <div class="mt-6 text-center">
                <button @click="showModal = false"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg transition-all duration-200">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Alpine.js --}}
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

{{-- Animasi tambahan --}}
<style>
    @keyframes fade-in-down {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes pop-up {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }
    .animate-fade-in-down { animation: fade-in-down 0.4s ease-out; }
    .animate-pop-up { animation: pop-up 0.3s ease-out; }
</style>
@endsection
