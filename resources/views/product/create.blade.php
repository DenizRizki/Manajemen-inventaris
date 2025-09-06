<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Produk') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">

                {{-- Notifikasi error --}}
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Notifikasi sukses --}}
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Form tambah produk --}}
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label for="nama_produk" class="block text-sm font-medium text-gray-700">Nama Produk</label>
                        <input type="text" name="nama_produk" id="nama_produk" value="{{ old('nama_produk') }}"
                               class="w-full mt-1 p-2 border rounded focus:ring focus:ring-blue-300">
                    </div>

                    <div>
                        <label for="kategori" class="block text-sm font-medium text-gray-700">Kategori</label>
                        <input type="text" name="kategori" id="kategori" value="{{ old('kategori') }}"
                               class="w-full mt-1 p-2 border rounded focus:ring focus:ring-blue-300">
                    </div>

                    <div>
                        <label for="stok" class="block text-sm font-medium text-gray-700">Stok</label>
                        <input type="number" name="stok" id="stok" value="{{ old('stok') }}"
                               class="w-full mt-1 p-2 border rounded focus:ring focus:ring-blue-300">
                    </div>

                   <div>
    <label for="gambar" class="block text-sm font-medium text-gray-700">Gambar Produk</label>
    <div class="mt-1 flex items-center">
        <label for="gambar"
               class="cursor-pointer inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded hover:bg-blue-700">
            Pilih Gambar
        </label>
        <span id="file-name" class="ml-3 text-sm text-gray-500">Belum ada file dipilih</span>
    </div>
    <input type="file" name="gambar" id="gambar" accept="image/*" class="hidden" onchange="showFileName(this)">
</div>

                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('products.index') }}" 
                           class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">Batal</a>
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
     <script>
        function showFileName(input) {
            let fileName = input.files[0]?.name || "Belum ada file dipilih";
            document.getElementById("file-name").textContent = fileName;
        }
    </script>
</x-app-layout>
