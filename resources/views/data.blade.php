@extends('layouts.app')

@section('content')

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tiruan Beranda DCKTRP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; color: #222; }
        header { background: #0F2540; color: #fff; padding: 20px; }
        header h1 { font-size: 20px; margin: 0; }
        header p { margin: 4px 0 0; color: #9fc3e8; }
        .banner { background: #2F6DB0; color: #fff; padding: 40px 20px; font-size: 22px; }
        section { padding: 20px; border-bottom: 1px solid #ddd; }
        section h2 { color: #0F2540; }
        .kartu { border: 1px solid #ccc; border-radius: 8px; padding: 12px; margin: 10px 0; }
        .kartu small { color: #666; }
        .kartu a { color: #2F6DB0; }
        iframe { width: 100%; height: 300px; border: 0; }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body>
    <header>
        <h1>NOAH</h1>
        <p>Dashboard Data</p>
    </header>

    <div class="banner">Banner: Welcome To NOAH Ark</div>

    <section>
        <h2>karakter</h2>
        @foreach ($karakters as $karakter)
            <div class="kartu">
                <strong>{{ $karakter['nama'] }}</strong>
                <p>{{ $karakter['deskripsi'] }}</p>
                <a href="{{ $karakter['url'] }}" target="_blank">Kunjungi</a>
            </div>
        @endforeach
    </section>

    <section>
        <h2>Ruang Berita</h2>
        @foreach ($beritas as $berita)
            <div class="kartu">
                <small>{{ $berita['tanggal'] }}</small>
                <p><strong>{{ $berita['judul'] }}</strong></p>
            </div>
        @endforeach
    </section>

    <section>
        <h2>Pengumuman</h2>
        @foreach ($pengumumans as $pengumuman)
            <div class="kartu">
                <small>{{ $pengumuman['tanggal'] }}</small>
                <p><strong>{{ $pengumuman['judul'] }}</strong></p>
            </div>
        @endforeach
    </section>

    {{-- Persis pola carousel beranda DCKTRP, tapi 7 slide-nya
         tidak ditulis manual — satu template diulang pakai @foreach. --}}
    <section aria-label="Banner" aria-roledescription="carousel" x-data="{
        activeSlide: 1,
        totalSlides: {{ count($banners) }},
        autoplayInterval: 5000,
        init() {
            if (this.totalSlides > 1) {
                setInterval(() => {
                    this.activeSlide = this.activeSlide === this.totalSlides ? 1 : this.activeSlide + 1;
                }, this.autoplayInterval);
            }
        },
    }">
        <div class="relative overflow-hidden" style="aspect-ratio: 1563 / 647;">

            {{-- SATU blok ini yang diulang 7 kali oleh @foreach --}}
            @foreach ($banners as $index => $banner)
                <div x-cloak x-show="activeSlide === {{ $index + 1 }}" role="group" aria-roledescription="slide" aria-label="{{ $index + 1 }} dari {{ count($banners) }}" class="absolute inset-0">
                    <picture class="block h-full">
                        <img src="{{ $banner['gambar'] }}" alt="{{ $banner['alt'] }}" width="3126" height="1294" loading="{{ $index === 0 ? 'eager' : 'lazy' }}" @if ($index === 0) fetchpriority="high" @endif class="w-full h-full object-contain">
                    </picture>
                </div>
            @endforeach

            {{-- Tombol sebelumnya / berikutnya --}}
            <div class="hidden lg:flex absolute bottom-8 right-8 flex-row space-x-4">
                <button type="button" aria-label="Banner sebelumnya" class="bg-transparent border border-white text-white hover:text-blue-400 hover:border-blue-400 duration-200 font-bold hover:shadow-lg rounded-full w-10 h-10" @click="activeSlide = activeSlide === 1 ? totalSlides : activeSlide - 1">
                    &lt;
                </button>
                <button type="button" aria-label="Banner berikutnya" class="bg-transparent border border-white text-white hover:text-blue-400 hover:border-blue-400 duration-200 font-bold hover:shadow rounded-full w-10 h-10" @click="activeSlide = activeSlide === totalSlides ? 1 : activeSlide + 1">
                    &gt;
                </button>
            </div>

            {{-- Dot indikator — juga diulang pakai @foreach --}}
            <div class="absolute w-full bottom-0 lg:bottom-8 left-0 right-0 mx-auto flex items-center justify-center px-4 py-4 pointer-events-none">
                @foreach ($banners as $index => $banner)
                    <button type="button" aria-label="Tampilkan banner {{ $index + 1 }}: {{ $banner['judul'] }}" :aria-current="activeSlide === {{ $index + 1 }} ? 'true' : 'false'" class="pointer-events-auto w-6 lg:w-12 h-1.5 mx-2 mb-0 rounded-full overflow-hidden transition-colors duration-200 ease-out hover:bg-blue-400 hover:border hover:border-blue-400 hover:shadow-lg border border-white" :class="{
                        'bg-white': activeSlide === {{ $index + 1 }},
                        'border border-white': activeSlide !== {{ $index + 1 }}
                    }" @click="activeSlide = {{ $index + 1 }}">
                    </button>
                @endforeach
            </div>

        </div>
    </section>

    <section>
        <h2>Our Location</h2>
        <iframe src="https://www.google.com/maps?q=Dinas+Cipta+Karya+Tata+Ruang+dan+Pertanahan+DKI+Jakarta&output=embed" loading="lazy"></iframe>
        <!-- Kalau iframe kosong, ganti dengan cara resmi: buka Google Maps → cari kantor DCKTRP → Share → Embed a map → salin kodenya ke sini. -->
    </section>
</body>
</html>

@endsection