@extends('layouts.user')

@section('content')
<div class="container my-5">
    <div class="bg-white shadow-lg rounded-4 overflow-hidden border-0">

        <!-- Header Modern -->
        <div class="bg-gradient-primary text-white py-4 px-5 d-flex align-items-center">
            <div>
                <h3 class="fw-bold mb-0">Bukti Pendaftaran</h3>
                <small class="opacity-75">Calon Santri Baru Pondok Pesantren Al-Fattah</small>
            </div>
        </div>

        <!-- Body -->
        <div class="p-5">
            <!-- Alert Modern -->
            <div class="alert alert-success border-0 shadow-sm d-flex align-items-center gap-3 rounded-3">
                <i class="bi bi-check-circle-fill fs-3"></i>
                <div>
                    <h6 class="fw-bold mb-1">Selamat!</h6>
                    <span>Anda telah resmi terdaftar sebagai calon santri baru. Berikut detail data pendaftaran Anda:</span>
                </div>
            </div>

            <!-- Detail Data -->
            <div class="row g-4 mt-3">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 shadow-sm h-100">
                        <p class="text-muted mb-1">Nama Lengkap</p>
                        <h6 class="fw-semibold">{{ $dataPendaftar->nama_lengkap }}</h6>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 shadow-sm h-100">
                        <p class="text-muted mb-1">NIK</p>
                        <h6 class="fw-semibold">{{ $dataPendaftar->nik }}</h6>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 shadow-sm h-100">
                        <p class="text-muted mb-1">Tempat, Tanggal Lahir</p>
                        <h6 class="fw-semibold">
                            {{ $dataPendaftar->tempat_lahir }},
                            {{ \Carbon\Carbon::parse($dataPendaftar->tanggal_lahir)->translatedFormat('d F Y') }}
                        </h6>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 shadow-sm h-100">
                        <p class="text-muted mb-1">Jenis Kelamin</p>
                        <h6 class="fw-semibold">{{ $dataPendaftar->jenis_kelamin }}</h6>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="p-3 bg-light rounded-3 shadow-sm h-100">
                        <p class="text-muted mb-1">Alamat</p>
                        <h6 class="fw-semibold">{{ $dataPendaftar->alamat }}</h6>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 shadow-sm h-100">
                        <p class="text-muted mb-1">Nama Ayah</p>
                        <h6 class="fw-semibold">{{ $dataPendaftar->nama_ayah }}</h6>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 shadow-sm h-100">
                        <p class="text-muted mb-1">Nama Ibu</p>
                        <h6 class="fw-semibold">{{ $dataPendaftar->nama_ibu }}</h6>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-between flex-wrap gap-3 mt-5">
                <a href="{{ route('user.bukti.cetak') }}"
                   class="btn btn-gradient px-4 py-2 rounded-pill shadow-sm">
                    <i class="bi bi-file-earmark-arrow-down me-2"></i> Download PDF
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-light text-center text-muted small py-3">
            Simpan bukti ini sebagai referensi pendaftaran Anda.<br>
            Jika ada pertanyaan, silakan hubungi admin Pondok Pesantren Al-Fattah.
        </div>
    </div>
</div>

{{-- Custom CSS --}}
<style>
    .bg-gradient-primary {
        background: linear-gradient(90deg, #0d6efd, #4dabf7);
    }

    .btn-gradient {
        background: linear-gradient(90deg, #0d6efd, #4dabf7);
        color: #fff;
        transition: all 0.3s ease;
    }

    .btn-gradient:hover {
        background: linear-gradient(90deg, #0b5ed7, #339af0);
        transform: translateY(-2px);
        box-shadow: 0px 6px 16px rgba(0, 0, 0, 0.2);
    }

    .custom-hover {
        transition: all 0.3s ease;
    }

    .custom-hover:hover {
        background-color: #0d6efd;
        color: #fff !important;
        transform: translateY(-2px);
    }
</style>
@endsection
