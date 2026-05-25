<x-guest-layout>

    <section class="relative flex items-center justify-center h-screen bg-cover bg-center"
        style="background-image: url('https://png.pngtree.com/background/20230424/original/pngtree-bamboo-pathway-in-the-forest-wallpaper-hd-picture-image_2464509.jpg');">
        <div class="absolute inset-0 bg-opacity-100"></div>
        
        <div class="relative z-10 text-center text-white max-w-3xl mx-auto">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight tracking-wider">
                JANGAN TAKUT LAPORKAN KEKERASAN PADA ANAK
            </h1>
            <p class="mt-4 text-lg sm:text-xl lg:text-2xl">
                BERSAMA, KITA LINDUNGI MEREKA!
            </p>
            <a href="#"
                class="mt-6 inline-block border hover:bg-[#141652] font-semibold py-2 px-8 rounded-xl transition duration-300">
                LAPORKAN SEKARANG
            </a>
        </div>

        <div class="absolute bottom-8 left-8 flex items-center">
            <a href="{{ route('ai.chat') }}" class="transition duration-200 hover:scale-105 active:scale-95 inline-block" title="Buka Chat AI">
                <img src="/img/logoAI.png" alt="Chat AI" class="w-16 h-16 rounded-xl shadow-lg object-cover">
            </a>
        </div>
    </section>
    
    <section class="container mx-auto px-4 py-10 sm:px-6 lg:px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <div class="md:col-span-2">
                <div class="bg-white rounded-lg shadow-lg border-2 overflow-hidden">
                    @if(isset($post) && $post)
                        <img src="{{ asset('storage/' . $post->image) }}" alt="Gambar Berita"
                            class="w-full h-64 md:h-80 object-cover">
                        <div class="p-6">
                            <h2 class="text-2xl font-bold mb-2">{{ $post->title }}</h2>
                            <div class="text-sm font-medium mb-4">
                                <span>{{ $post->created_at->diffForHumans() }}</span> &bull;
                                <span>{{ $post->user->name ?? 'Admin' }}</span>
                            </div>
                            <p class="font-normal">{!! substr(strip_tags($post->body), 0, 500) !!}</p>
                        </div>
                    @else
                        <div class="p-6">
                            <h2 class="text-2xl font-bold mb-2">Belum ada berita utama.</h2>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-lg border-2 shadow-lg p-6 flex flex-col space-y-4"
                style="max-height: 500px; overflow-y: auto;">
                <h3 class="text-xl font-bold mb-2">Berita Terbaru</h3>
                <div class="space-y-4">
                    @if ($posts->count())
                        @foreach ($posts as $item)
                            <div class="flex items-center">
                                <img src="{{ asset('storage/' . $item->image) }}" alt="Thumbnail Berita"
                                    class="w-16 h-16 object-cover rounded-lg mr-4 aspect-square">
                                <div>
                                    <h4 class="text-md font-semibold">{{ substr($item->title, 0, 15) }}</h4>
                                    <p class="text-sm text-gray-600">{{ substr(strip_tags($item->body), 0, 50) }}...</p>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="flex items-center">
                            <div>
                                <h4 class="text-md font-semibold">Belum ada berita lainnya.</h4>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
        </div>
    </section>

    <section class="container bg-gray-300 max-w-full">
        <div class="px-4 py-10 sm:px-6 lg:px-14 rounded-lg grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="flex flex-col justify-center">
                <h2 class="text-2xl lg:text-3xl font-bold mb-4 leading-snug">
                    Pantau Perkembangan Laporan Secara Real-Time!
                </h2>
                <p class="mb-6">
                    Angka-angka ini bukan hanya data, mereka adalah cerita nyata di balik setiap laporan. Dengan
                    statistik laporan ini, kita bisa merespon dengan cepat dan tepat, menyesuaikan langkah, and
                    memastikan perlindungan yang lebih baik bagi anak-anak di seluruh negeri.
                </p>
                <div>
                    <a href="#"
                        class="inline-block px-6 py-3 text-white bg-[#141652] rounded-md hover:bg-blue-900 transition duration-300">
                        SELENGKAPNYA
                    </a>
                </div>
            </div>
            <div class="flex items-center justify-center">
                <div class="w-full h-72 bg-gray-300 border-2 border-gray-800 rounded-md"></div>
            </div>
        </div>
    </section>

    <section class="py-12">
        <div x-data="{
            activeSlide: 0,
            slides: ['img/img1.png', 'img/img2.png', 'img/img3.png'],
            autoplay: null,
            startAutoplay() {
                this.autoplay = setInterval(() => {
                    this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                }, 3000);
            },
            stopAutoplay() {
                clearInterval(this.autoplay);
            }
        }" x-init="startAutoplay" @mouseenter="stopAutoplay" @mouseleave="startAutoplay"
            class="relative w-full max-w-4xl mx-auto">

            <div class="overflow-hidden relative">
                <div class="flex transition-transform duration-500"
                    :style="`transform: translateX(-${activeSlide * 100}%)`">
                    <template x-for="(slide, index) in slides" :key="index">
                        <div class="min-w-full flex-shrink-0">
                            <img :src="slide" alt="Slide Image"
                                class="w-full h-64 object-cover rounded-lg shadow-lg">
                        </div>
                    </template>
                </div>
            </div>

            <button @click="activeSlide = activeSlide === 0 ? slides.length - 1 : activeSlide - 1"
                class="absolute left-0 top-1/2 transform -translate-y-1/2 text-2xl bg-white rounded-full shadow-lg p-2 focus:outline-none">
                &#10094;
            </button>

            <button @click="activeSlide = activeSlide === slides.length - 1 ? 0 : activeSlide + 1"
                class="absolute right-0 top-1/2 transform -translate-y-1/2 text-2xl bg-white rounded-full shadow-lg p-2 focus:outline-none">
                &#10095;
            </button>
        </div>
    </section>

</x-guest-layout>