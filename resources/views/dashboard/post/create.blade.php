<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            {{ __('Tambah Berita Baru') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50" x-data="imagePreviewer()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-2xl p-8 border border-gray-100">
                
                <form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-5">
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Judul Berita</label>
                        <input type="text" name="title" id="title" required
                            class="mt-1 block w-full border border-gray-300 rounded-xl shadow-sm p-3 text-gray-800 focus:border-[#141652] focus:ring-1 focus:ring-[#141652] transition duration-200"
                            placeholder="Masukkan judul berita utama" value="{{ old('title') }}">

                        @error('title')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status Publikasi</label>
                        <select name="status" id="status" required
                            class="text-gray-600 mt-1 block w-full border border-gray-300 rounded-xl shadow-sm p-3 focus:border-[#141652] focus:ring-1 focus:ring-[#141652] transition duration-200 bg-white">
                            <option value="" selected disabled>Pilih status postingan</option>
                            <option value="Terbit" {{ old('status') === 'Terbit' ? 'selected' : '' }}>Terbit (Publikasikan)</option>
                            <option value="Arsip" {{ old('status') === 'Arsip' ? 'selected' : '' }}>Arsip (Simpan Draf)</option>
                        </select>

                        @error('status')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">Gambar Sampul Berita</label>
                        <input id="image" type="file" name="image" required
                            class="block w-full text-sm text-gray-500 mt-1 border border-gray-300 rounded-xl shadow-sm focus:border-[#141652] file:mr-4 file:py-3 file:px-5 file:border-0 file:text-sm file:font-semibold file:bg-[#141652] file:text-white hover:file:bg-blue-800 transition ease-in-out duration-200 cursor-pointer"
                            @change="previewImage($event)">

                        <div class="mt-4" x-show="imageUrl" style="display: none;">
                            <div class="overflow-hidden max-w-xs h-48 rounded-xl shadow-md border border-gray-200 bg-gray-50">
                                <img :src="imageUrl" class="w-full h-full object-cover" alt="Pratinjau Gambar">
                            </div>
                        </div>

                        @error('image')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="body" class="block text-sm font-semibold text-gray-700 mb-2">Refleksi Isi Konten Berita</label>
                        <textarea name="body" id="body" rows="8" required
                            class="mt-1 block w-full border border-gray-300 rounded-xl shadow-sm p-4 text-gray-800 leading-relaxed focus:border-[#141652] focus:ring-1 focus:ring-[#141652] transition duration-200"
                            placeholder="Tuliskan isi berita atau artikel lengkap di sini...">{{ old('body') }}</textarea>

                        @error('body')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-3 border-t pt-5 border-gray-100">
                        <a href="{{ route('berita.index') }}"
                            class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl shadow-sm text-sm font-semibold transition duration-200">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex items-center justify-center px-6 py-2.5 bg-green-600 text-white rounded-xl shadow-sm hover:bg-green-700 text-sm font-semibold transition duration-200 cursor-pointer">
                            Simpan Berita
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function imagePreviewer() {
            return {
                imageUrl: null,
                previewImage(event) {
                    const files = event.target.files;
                    if (files.length === 0) {
                        this.imageUrl = null;
                        return;
                    }
                    this.imageUrl = URL.createObjectURL(files[0]);
                }
            }
        }
    </script>
</x-app-layout>