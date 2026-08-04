@extends('layouts.app')

@section('content')
<section class="max-w-6xl mx-auto px-6 py-20">
    <!-- Judul -->
    <div class="text-center mb-12">
        <h1 class="text-4xl md:text-5xl font-extrabold text-yellow-600 dark:text-yellow-400 mb-4">
            Sejarah Pondok Pesantren Al-Fattah
        </h1>
        <div class="w-24 h-1 bg-yellow-500 mx-auto rounded"></div>
    </div>

    <!-- Konten -->
    <div class="grid md:grid-cols-2 gap-10 items-center">
        <!-- Gambar -->
        <div class="overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition duration-300">
            <img src="{{ asset('images/logo/sejarah.jpg') }}"
                 alt="Sejarah Pondok Pesantren Al-Fattah"
                 class="w-full h-[400px] object-cover transform hover:scale-105 transition duration-500">
        </div>

        <!-- Teks -->
        <div class="text-lg leading-relaxed space-y-4 text-gray-700 dark:text-gray-300">
            <p>
                Pondok Pesantren <span class="font-semibold text-yellow-600 dark:text-yellow-400">Al-Fattah</span> berdiri pada tahun <span class="italic">2010</span>
               tanah ini diwakafkan oleh "KH. Abdul Fattah bin Sulaeman" dengan luas tanah  Hektar.
               Sekolah ini juga dikenal sebagai salah satu Sekolah Favorit di Kabupaten Tangerang dan saat ini dipimpin oleh KH. Iskandar Zulkanaen,MM.Pd.
            </p>
            <p>
                Sejak berdiri, pesantren ini telah melahirkan banyak alumni yang berkiprah di berbagai bidang,
                baik di dunia pendidikan, sosial, maupun dakwah.
            </p>
            <p>
                Dengan semangat kebersamaan, Pondok Pesantren Al-Fattah terus berkembang dan berkomitmen
                untuk mencetak generasi yang siap menghadapi tantangan zaman serta membawa nilai-nilai Islam
                ke dalam kehidupan modern.
            </p>
        </div>
    </div>

    <!-- Tambahan hiasan bawah -->
    <div class="mt-16 text-center">
        <p class="text-gray-600 dark:text-gray-400 italic">
            “Membangun generasi berilmu dan berakhlak mulia untuk masa depan bangsa.”
        </p>
    </div>
</section>
@endsection
