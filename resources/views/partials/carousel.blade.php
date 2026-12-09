<section class="banner" aria-label="Banner" aria-roledescription="carousel" x-data="{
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