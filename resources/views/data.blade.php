@extends('layouts.app')

@section('content')

    <section>
        <header>
            <h1>NOAH</h1>
            <p>Dashboard Data</p>
        </header>
            @include('partials.carousel', ['banners' => $banners])
    </section>

    <section>
        <h2>karakter</h2>
        <div class="gerid">
            @foreach ($karakters as $karakter)
            <div class="charactercard">
                <img class="h-56 w-full rounded-t-lg object-cover"
                    src="{{ !empty($karakter['gambar']) ? $karakter['gambar'] : 'https://images.unsplash.com/photo-1559825481-12a05cc00344?w=600&h=400&fit=crop' }}"
                    alt="{{ $karakter['nama'] }}">
                <div class="teks">
                    <span><strong>{{ $karakter['nama'] }}</strong></span>
                </div>
                <div>
                    <div class="tekskecil">
                        <small>{{ $karakter['jabatan'] }}</small>
                    </div>
                    <div class="deskripsi"><p>{{ $karakter['deskripsi'] }}</p></div>
                </div>
                <div class="px-6 pb-4">
                    <a href="{{ $karakter['url'] }}" target="_blank" class="detail">Kunjungi</a>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <section>
        <h2>Ruang Berita</h2>
        @foreach ($beritas as $berita)
            <div class="card">
                <small>{{ $berita['tanggal'] }}</small>
                <p><strong>{{ $berita['judul'] }}</strong></p>
            </div>
        @endforeach
    </section>

    <section>
            <h2>Pengumuman</h2>
            @foreach ($pengumumans as $pengumuman)
                <div class="card">
                    <small>{{ $pengumuman['tanggal'] }}</small>
                    <p><strong>{{ $pengumuman['judul'] }}</strong></p>
                </div>
            @endforeach
    </section>

    <section>
        <h2>Galeri</h2>
        <!-- <div class="max-w-sm p-4 m-10 mx-auto border border-gray-300 rounded-md shadow max-h-md">
            <div class="flex space-x-4 animate-pulse">
                <div class="flex-1 py-1 space-y-4">
                    <div class="w-full h-40 bg-gray-400 rounded"></div>
                    <div class="space-y-2">
                        <div class="h-4 bg-gray-400 rounded"></div>
                        <div class="w-5/6 h-4 bg-gray-400 rounded"></div>
                    </div>
                </div>
            </div>
        </div> -->
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;">
            @foreach ($galeris as $galeri)
                <figure>
                    <img src="{{ $galeri['gambar'] }}" alt="{{ $galeri['keterangan'] }}" style="width: 100%; border-radius: 8px;">
                    <figcaption><small>{{ $galeri['keterangan'] }}</small></figcaption>
                </figure>
            @endforeach
        </div>
        <p><a href="#">Lihat Galeri</a></p>
    </section>

    <section>
        <h2>Galeri Video</h2>
        <iframe width="560" height="315" src="https://www.youtube.com/embed/9pjI2XkmoL0" title="Video NOAH" frameborder="0" allowfullscreen></iframe>
        <p><small>Ganti <code>VIDEO_ID</code> di atas dengan ID video YouTube yang kamu pilih (bagian setelah <code>watch?v=</code> di alamat video itu).</small></p>
    </section>

    <section>
        <h2>Our Location</h2>
        <iframe src="https://www.google.com/maps?q=25,-71&output=embed" loading="lazy"></iframe>
        <!-- Kalau iframe kosong, ganti dengan cara resmi: buka Google Maps → cari kantor DCKTRP → Share → Embed a map → salin kodenya ke sini. -->
    </section>

@endsection