<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            {{ __('Berita :') }} <span class="text-blue-200">{{ Str::limit($post->title, 17) }}</span>
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-lg p-8">
                
                <div class="flex flex-col sm:flex-row justify-between items-center mb-6 border-b pb-4">
                    <div class="mb-4 sm:mb-0">
                        @if ($post->status == 'Arsip')
                            <span class="inline-flex items-center font-semibold bg-orange-100 text-orange-800 px-4 py-1.5 rounded-full shadow-sm text-sm border border-orange-300">
                                <span class="h-2 w-2 rounded-full bg-orange-500 mr-2"></span>
                                {{ $post->status }}
                            </span>
                        @elseif($post->status == 'Terbit')
                            <span class="inline-flex items-center font-semibold bg-green-100 text-green-800 px-4 py-1.5 rounded-full shadow-sm text-sm border border-green-300">
                                <span class="h-2 w-2 rounded-full bg-green-500 mr-2"></span>
                                {{ $post->status }}
                            </span>
                        @endif
                    </div>
                    
                    <div class="flex space-x-2">
                        <a href="{{ route('berita.index') }}"
                            class="inline-flex items-center bg-gray-600 text-white px-4 py-2 rounded-lg shadow hover:bg-gray-700 text-sm font-medium transition duration-200 ease-in-out">
                            Kembali
                        </a>
                        <a href="{{ route('berita.edit', $post->slug) }}"
                            class="inline-flex items-center bg-yellow-600 text-white px-4 py-2 rounded-lg shadow hover:bg-yellow-700 text-sm font-medium transition duration-200 ease-in-out">
                            Ubah
                        </a>
                        <form action="{{ route('berita.destroy', $post->slug) }}" method="POST" class="inline-flex" onsubmit="return confirm('Yakin ingin menghapus berita ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="inline-flex items-center bg-red-600 text-white px-4 py-2 rounded-lg shadow hover:bg-red-700 text-sm font-medium transition duration-200 ease-in-out">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <article class="prose max-w-none">
                    
                    <div class="w-full mb-6 overflow-hidden rounded-lg shadow-md bg-gray-100">
                        @if($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                                class="w-full max-h-[500px] object-cover block mx-auto">
                        @else
                            <div class="w-full h-64 flex items-center justify-center bg-gray-200 text-gray-400">
                                <span>Tidak ada gambar</span>
                            </div>
                        @endif
                    </div>

                    <h1 class="text-3xl font-extrabold text-gray-900 mb-2 leading-tight">
                        {{ $post->title }}
                    </h1>
                    
                    <div class="text-sm text-gray-500 mb-6 flex items-center space-x-2">
                        <span>Penulis: <strong class="text-gray-700">{{ $post->user->name ?? 'Admin' }}</strong></span>
                        <span>•</span>
                        <span>{{ $post->created_at->diffForHumans() }}</span>
                    </div>
                    
                    <div class="text-gray-800 leading-relaxed text-lg space-y-4 whitespace-pre-line">
                        {!! $post->body !!}
                    </div>

                </article>
            </div>
        </div>
    </div>

</x-app-layout>