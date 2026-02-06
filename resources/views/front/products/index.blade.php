@extends('layouts.front')

@section('title', 'Produk - Apotek Sehat')

@section('main')
    <div class="bg-white">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-blue-50 to-cyan-50">
            <div class="container mx-auto px-4 py-12">
                <div class="max-w-3xl">
                    <h1 class="text-4xl font-bold text-gray-900">Produk Kesehatan</h1>
                    <p class="mt-4 text-lg text-gray-600">
                        Solusi Belanja Kesehatan Online untuk Produk OTC dan Vitamin
                    </p>
                </div>
            </div>
        </div>

        <div class="container mx-auto px-4 py-8">
            <div class="lg:flex gap-8">
                <!-- Sidebar Filters -->
                <div class="lg:w-1/4 mb-8 lg:mb-0">
                    <form action="{{ route('products.index') }}" method="GET" id="filterForm">
                        <!-- Preserve Category if selected -->
                        @if(request('jenis'))
                            <input type="hidden" name="jenis" value="{{ request('jenis') }}">
                        @endif

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24">
                            <!-- Search -->
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Cari Produk</h3>
                                <div class="relative">
                                    <input type="text" name="search" value="{{ request('search') }}"
                                        placeholder="Cari obat..."
                                        class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <svg class="absolute left-4 top-3.5 h-5 w-5 text-gray-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                            </div>

                            <!-- Categories -->
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Kategori</h3>
                                <div class="space-y-2">
                                    <a href="{{ route('products.index', array_merge(request()->except('jenis', 'page'), ['jenis' => ''])) }}"
                                        class="block px-3 py-2 rounded-lg {{ !request('jenis') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                                        Semua Kategori
                                    </a>
                                    @foreach ($categories as $category)
                                        <a href="{{ route('products.index', array_merge(request()->except('jenis', 'page'), ['jenis' => $category->id])) }}"
                                            class="block px-3 py-2 rounded-lg {{ request('jenis') == $category->id ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                                            {{ $category->jenis }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Stock Filter -->
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Stok</h3>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="stock[]" value="aman" 
                                            class="h-4 w-4 text-blue-600 rounded"
                                            {{ in_array('aman', request('stock', [])) ? 'checked' : '' }} onchange="this.form.submit()">
                                        <span class="ml-2 text-gray-700">Aman (Stok > 10)</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="stock[]" value="rendah" 
                                            class="h-4 w-4 text-blue-600 rounded"
                                            {{ in_array('rendah', request('stock', [])) ? 'checked' : '' }} onchange="this.form.submit()">
                                        <span class="ml-2 text-gray-700">Terbatas (Stok < 10)</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="stock[]" value="habis" 
                                            class="h-4 w-4 text-blue-600 rounded"
                                            {{ in_array('habis', request('stock', [])) ? 'checked' : '' }} onchange="this.form.submit()">
                                        <span class="ml-2 text-gray-700">Habis</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Price Range -->
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Harga</h3>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="radio" name="price" value="all" class="h-4 w-4 text-blue-600"
                                            {{ request('price', 'all') == 'all' ? 'checked' : '' }} onchange="this.form.submit()">
                                        <span class="ml-2 text-gray-700">Semua Harga</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="price" value="low" class="h-4 w-4 text-blue-600"
                                            {{ request('price') == 'low' ? 'checked' : '' }} onchange="this.form.submit()">
                                        <span class="ml-2 text-gray-700">Dibawah Rp 50.000</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="price" value="medium" class="h-4 w-4 text-blue-600"
                                            {{ request('price') == 'medium' ? 'checked' : '' }} onchange="this.form.submit()">
                                        <span class="ml-2 text-gray-700">Rp 50.000 - Rp 200.000</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="price" value="high" class="h-4 w-4 text-blue-600"
                                            {{ request('price') == 'high' ? 'checked' : '' }} onchange="this.form.submit()">
                                        <span class="ml-2 text-gray-700">Diatas Rp 200.000</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Reset Filters -->
                            <a href="{{ route('products.index') }}"
                                class="block w-full py-3 text-center border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                                Reset Filter
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Products Grid -->
                <div class="lg:w-3/4">
                    <!-- Filter Tags -->
                    <div class="flex flex-wrap items-center justify-between mb-6">
                        <div class="flex items-center space-x-2 mb-4 sm:mb-0">
                            @if (request('jenis'))
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">
                                    {{ $categories->find(request('jenis'))->jenis ?? '' }}
                                    <a href="{{ route('products.index', request()->except('jenis', 'page')) }}" class="ml-2 text-blue-600 hover:text-blue-800">
                                        &times;
                                    </a>
                                </span>
                            @endif
                            @if (request('search'))
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">
                                    "{{ request('search') }}"
                                    <a href="{{ route('products.index', request()->except('search', 'page')) }}"
                                        class="ml-2 text-blue-600 hover:text-blue-800">
                                        &times;
                                    </a>
                                </span>
                            @endif
                            <!-- Stock Filters Tags -->
                             @foreach(request('stock', []) as $stock)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-green-100 text-green-800">
                                    {{ ucfirst($stock) }}
                                    <a href="#" onclick="removeStock('{{ $stock }}'); return false;" class="ml-2 text-green-600 hover:text-green-800">&times;</a>
                                </span>
                            @endforeach
                        </div>

                        <div class="flex items-center space-x-4">
                            <span class="text-gray-600">{{ $products->total() }} produk ditemukan</span>
                            <select name="sort" form="filterForm" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
                                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama: A-Z</option>
                            </select>
                        </div>
                    </div>

                    <!-- Products -->
                    @if ($products->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($products as $product)
                                <div
                                    class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition-shadow duration-300">
                                    <!-- Product Image -->
                                    <div class="relative h-48 overflow-hidden">
                                        <a href="{{ route('products.show', $product->id) }}">
                                            <img src="{{ $product->foto1 ? asset('storage/' . $product->foto1) : 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}"
                                                alt="{{ $product->nama_obat }}"
                                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                                        </a>

                                        <!-- Category Badge -->
                                        <div class="absolute top-3 left-3">
                                            <span
                                                class="px-3 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                                                {{ $product->jenis->jenis ?? 'Obat' }}
                                            </span>
                                        </div>

                                        <!-- Stock Badge -->
                                        <div class="absolute top-3 right-3">
                                            @if ($product->stok > 10)
                                                <span
                                                    class="px-3 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                                                    Tersedia
                                                </span>
                                            @elseif($product->stok > 0)
                                                <span
                                                    class="px-3 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">
                                                    Hampir Habis
                                                </span>
                                            @else
                                                <span
                                                    class="px-3 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">
                                                    Habis
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Product Info -->
                                    <div class="p-4">
                                        <h3 class="font-semibold text-gray-900 hover:text-blue-600">
                                            <a href="{{ route('products.show', $product->id) }}" class="hover:underline">
                                                {{ $product->nama_obat }}
                                            </a>
                                        </h3>
                                        <p class="mt-2 text-sm text-gray-600 line-clamp-2">
                                            {{ $product->deskripsi_obat }}
                                        </p>

                                        <div class="mt-4 flex items-center justify-between">
                                            <div>
                                                <span class="text-xl font-bold text-gray-900">
                                                    Rp {{ number_format($product->harga_jual, 0, ',', '.') }}
                                                </span>
                                            </div>

                                            <!-- Action Buttons -->
                                            <div class="flex items-center space-x-2">
                                                @auth('pelanggan')
                                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="jumlah" value="1">
                                                        <button type="submit"
                                                            class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors {{ $product->stok <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                            {{ $product->stok <= 0 ? 'disabled' : '' }}>
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @else
                                                    <a href="{{ route('login') }}"
                                                        class="p-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition-colors">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                                        </svg>
                                                    </a>
                                                @endauth
                                            </div>
                                        </div>

                                        <!-- Stock Info -->
                                        <div class="mt-3 text-xs text-gray-500">
                                            <div class="flex justify-between">
                                                <span>Stok: {{ $product->stok }} unit</span>
                                                @if ($product->stok <= 10 && $product->stok > 0)
                                                    <span class="text-yellow-600">Segera habis!</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-8">
                            {{ $products->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="mt-2 text-lg font-medium text-gray-900">Produk tidak ditemukan</h3>
                            <p class="mt-1 text-gray-500">Coba gunakan kata kunci lain atau filter berbeda.</p>
                            <div class="mt-6">
                                <a href="{{ route('products.index') }}"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                    Lihat Semua Produk
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Filter functionality helper
        function removeStock(value) {
            // Uncheck the box and submit
            const checkbox = document.querySelector(`input[name="stock[]"][value="${value}"]`);
            if(checkbox) {
                checkbox.checked = false;
                document.getElementById('filterForm').submit();
            }
        }
    </script>
@endpush
