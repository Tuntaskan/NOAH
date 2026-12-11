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