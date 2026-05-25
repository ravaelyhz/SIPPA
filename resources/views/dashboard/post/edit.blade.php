<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            {{ __('Ubah Berita :') }} <span class="text-blue-200">{{ Str::limit($post->title, 17) }}</span>
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-lg p-8">
                
                <form action="{{ route('berita.update', $post->slug) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="title" class="block text-md font-medium text-gray-700">Judul Berita</label>
                        <input type="text" name="title" id="title" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border focus:border-[#141652] focus:ring-1 focus:ring-[#141652]"
                            placeholder="Masukkan judul berita"
                            value="{{ old('title', $post->title) }}">

                        @error('title')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="status" class="block text-md font-medium text-gray-700">Status Berita</label>
                        <select name="status" id="status" required
                            class="text-gray-500 mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border focus:border-[#141652] focus:ring-1 focus:ring-[#141652]">
                            <option disabled>Status postingan</option>
                            <option value="Terbit" {{ old('status', $post->status) === 'Terbit' ? 'selected' : '' }}>Terbit</option>
                            <option value="Arsip" {{ old('status', $post->status) === 'Arsip' ? 'selected' : '' }}>Arsip</option>
                        </select>

                        @error('status')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-data="{ imagePreview: '{{ $post->image ? asset('storage/' . $post->image) : null }}' }" class="mb-4">
                        <label for="image" class="block text-md font-medium text-gray-700 mb-2">Gambar Berita</label>
                        <input id="image" type="file" name="image"
                            class="block w-full text-gray-500 mt-1 border border-gray-300 rounded-md shadow-sm focus:border focus:border-[#141652] file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-[#141652] file:text-white hover:file:bg-blue-800 transition ease-in-out duration-200"
                            @change="if ($event.target.files.length) { 
                                const file = $event.target.files[0]; 
                                const reader = new FileReader(); 
                                reader.onload = (e) => { imagePreview = e.target.result; }; 
                                reader.readAsDataURL(file); 
                            } else { imagePreview = '{{ $post->image ? asset('storage/' . $post->image) : null }}'; }">

                        <div class="mt-4" x-show="imagePreview">
                            <div class="overflow-hidden max-w-xs h-48 rounded-md shadow-md border border-gray-300">
                                <img :src="imagePreview" class="w-full h-full object-cover" alt="Gambar Berita">
                            </div>
                        </div>

                        @error('image')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="body" class="block text-md font-medium text-gray-700 mb-1">Isi Berita</label>
                        <textarea name="body" id="body" rows="8" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-3 text-gray-800 focus:border-[#141652] focus:ring-1 focus:ring-[#141652]blank">{{ old('body', $post->body) }}</textarea>

                        @error('body')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-2">
                        <a href="{{ route('berita.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md shadow-sm hover:bg-red-800 text-sm font-semibold transition">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md shadow-sm hover:bg-green-800 text-sm font-semibold transition cursor-pointer">
                            Ubah Berita
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>