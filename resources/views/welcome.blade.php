<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProdukMI</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

    {{-- Navbar --}}
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="text-xl font-bold text-gray-800">ProdukMI</a>
                </div>
                <div class="hidden sm:flex space-x-6 items-center">
                    <a href="{{ url('/') }}" class="text-gray-700 hover:text-blue-500">Home</a>
                    <a href="#" class="text-gray-700 hover:text-blue-500">Produk</a>
                    <a href="#" class="text-gray-700 hover:text-blue-500">Tentang</a>
                    <a href="#" class="text-gray-700 hover:text-blue-500">Kontak</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Content --}}
    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-center mb-8">Produk Tersedia</h1>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($products as $product)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                        @if ($product->gambar)
                            <img src="{{ asset('storage/' . $product->gambar) }}" 
                                 alt="{{ $product->nama_produk }}" 
                                 class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 flex items-center justify-center bg-gray-200 text-gray-500">
                                No Image
                            </div>
                        @endif

                        <div class="p-4">
                            <h2 class="text-lg font-semibold">{{ $product->nama_produk }}</h2>
                            <p class="text-sm text-gray-600">Kategori: {{ $product->kategori }}</p>
                            <p class="text-sm text-gray-600">Stok: {{ $product->stok }}</p>
                        </div>
                    </div>
                @empty
                    <p class="col-span-4 text-center text-gray-500">Belum ada produk.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="bg-white text-gray text-center py-4 mt-10">
        <p>&copy; {{ date('Y') }} My Inventory. All rights reserved.</p>
    </footer>

</body>
</html>
