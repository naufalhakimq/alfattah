@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Pendaftar -->
    <a href="{{ route('admin.pendaftar.index') }}" class="bg-white shadow hover:shadow-lg transition rounded-lg p-6 flex items-center space-x-4">
        <div class="bg-blue-100 p-3 rounded-full">
            <i data-lucide="users" class="w-8 h-8 text-blue-600"></i>
        </div>
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Pendaftar</h2>
            <p class="text-gray-600 text-sm">Kelola data calon siswa</p>
        </div>
    </a>

    <!-- Hero Slider -->
    <a href="{{ route('admin.heroes.index') }}" class="bg-white shadow hover:shadow-lg transition rounded-lg p-6 flex items-center space-x-4">
        <div class="bg-green-100 p-3 rounded-full">
            <i data-lucide="image" class="w-8 h-8 text-green-600"></i>
        </div>
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Hero Slider</h2>
            <p class="text-gray-600 text-sm">Kelola gambar slider hero</p>
        </div>
    </a>

    <!-- Berita -->
    <a href="{{ route('admin.videos.index') }}" class="bg-white shadow hover:shadow-lg transition rounded-lg p-6 flex items-center space-x-4">
        <div class="bg-yellow-100 p-3 rounded-full">
            <i data-lucide="newspaper" class="w-8 h-8 text-yellow-600"></i>
        </div>
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Berita</h2>
            <p class="text-gray-600 text-sm">Kelola artikel & pengumuman</p>
        </div>
    </a>

    <!-- Galeri -->
    <a href="{{ route('admin.alumnis.index')}}" class="bg-white shadow hover:shadow-lg transition rounded-lg p-6 flex items-center space-x-4">
        <div class="bg-pink-100 p-3 rounded-full">
            <i data-lucide="camera" class="w-8 h-8 text-pink-600"></i>
        </div>
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Galeri</h2>
            <p class="text-gray-600 text-sm">Kelola foto & video</p>
        </div>
    </a>
</div>

<script>
    lucide.createIcons();
</script>
@endsection
