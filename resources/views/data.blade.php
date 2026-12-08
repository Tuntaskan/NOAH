@extends('layouts.app')

@section('content')

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tiruan Beranda DCKTRP</title>
    
</head>
<body>
    <header>
        <h1>NOAH</h1>
        <p>Dashboard Data</p>
    </header>

    <div class="banner">Banner: Welcome To NOAH Ark
        @include('partials.carousel', ['banners' => $banners])
    </div>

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

    <section>
        <h2>Our Location</h2>
        <iframe src="https://www.google.com/maps?q=Dinas+Cipta+Karya+Tata+Ruang+dan+Pertanahan+DKI+Jakarta&output=embed" loading="lazy"></iframe>
        <!-- Kalau iframe kosong, ganti dengan cara resmi: buka Google Maps → cari kantor DCKTRP → Share → Embed a map → salin kodenya ke sini. -->
    </section>
</body>
</html>

@endsection