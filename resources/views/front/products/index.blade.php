@extends('layouts.front')

@section('title', 'Produk - ApoteKita')

@section('main')
    <!-- Page Header -->
    <div class="bg-white border-b border-stone-200">
        <div class="container mx-auto px-6 lg:px-8 py-12">
            <div class="max-w-2xl">
                <h1 class="text-3xl font-semibold text-stone-900 tracking-tight">Produk Kesehatan</h1>
                <p class="mt-3 text-stone-600">
                    Temukan obat-obatan dan vitamin berkualitas untuk kebutuhan kesehatan Anda
                </p>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 lg:px-8 py-12">
        <div class="lg:flex gap-10">
            <!-- Sidebar Filters -->
            <div class="lg:w-1/4 mb-10 lg:mb-0">
                <form action="{{ route('products.index') }}" method="GET" id="filterForm">
                    @if(request('jenis'))
                        <input type="hidden" name="jenis" value="{{ request('jenis') }}">
                    @endif

                    <div class="bg-white rounded-2xl border border-stone-200 p-6 sticky top-24">
                        <!-- Search -->
                        <div class="mb-7">
                            <h3 class="text-sm font-semibold text-stone-900 mb-3 uppercase tracking-wide">Cari Produk</h3>
                            <div class="relative">
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Cari obat..."
                                    class="w-full px-4 py-3 pl-10 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent text-sm">
                                <svg class="absolute left-3.5 top-3.5 h-5 w-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>

                        <!-- Categories -->
                        <div class="mb-7">
                            <h3 class="text-sm font-semibold text-stone-900 mb-3 uppercase tracking-wide">Kategori</h3>
                            <div class="space-y-1.5">
                                <a href="{{ route('products.index', array_merge(request()->except('jenis', 'page'), ['jenis' => ''])) }}"
                                    class="block px-3.5 py-2 rounded-lg text-sm {{ !request('jenis') ? 'bg-stone-900 text-white' : 'text-stone-700 hover:bg-stone-50' }}">
                                    Semua Kategori
                                </a>
                                @foreach ($categories as $category)
                                    <a href="{{ route('products.index', array_merge(request()->except('jenis', 'page'), ['jenis' => $category->id])) }}"
                                        class="block px-3.5 py-2 rounded-lg text-sm {{ request('jenis') == $category->id ? 'bg-stone-900 text-white' : 'text-stone-700 hover:bg-stone-50' }}">
                                        {{ $category->jenis }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Stock Filter -->
                        <div class="mb-7">
                            <h3 class="text-sm font-semibold text-stone-900 mb-3 uppercase tracking-wide">Status Stok</h3>
                            <div class="space-y-2.5">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" name="stock[]" value="aman" 
                                        class="h-4 w-4 rounded border-stone-300 text-stone-900 focus:ring-stone-900"
                                        {{ in_array('aman', request('stock', [])) ? 'checked' : '' }} onchange="this.form.submit()">
                                    <span class="ml-2.5 text-sm text-stone-700">Aman (Stok > 10)</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" name="stock[]" value="rendah" 
                                        class="h-4 w-4 rounded border-stone-300 text-stone-900 focus:ring-stone-900"
                                        {{ in_array('rendah', request('stock', [])) ? 'checked' : '' }} onchange="this.form.submit()">
                                    <span class="ml-2.5 text-sm text-stone-700">Terbatas (Stok < 10)</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" name="stock[]" value="habis" 
                                        class="h-4 w-4 rounded border-stone-300 text-stone-900 focus:ring-stone-900"
                                        {{ in_array('habis', request('stock', [])) ? 'checked' : '' }} onchange="this.form.submit()">
                                    <span class="ml-2.5 text-sm text-stone-700">Habis</span>
                                </label>
                            </div>
                        </div>

                        <!-- Price Range -->
                        <div class="mb-7">
                            <h3 class="text-sm font-semibold text-stone-900 mb-3 uppercase tracking-wide">Harga</h3>
                            <div class="space-y-2.5">
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="price" value="all" class="h-4 w-4 border-stone-300 text-stone-900 focus:ring-stone-900"
                                        {{ request('price', 'all') == 'all' ? 'checked' : '' }} onchange="this.form.submit()">
                                    <span class="ml-2.5 text-sm text-stone-700">Semua Harga</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="price" value="low" class="h-4 w-4 border-stone-300 text-stone-900 focus:ring-stone-900"
                                        {{ request('price') == 'low' ? 'checked' : '' }} onchange="this.form.submit()">
                                    <span class="ml-2.5 text-sm text-stone-700">Dibawah Rp 50.000</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="price" value="medium" class="h-4 w-4 border-stone-300 text-stone-900 focus:ring-stone-900"
                                        {{ request('price') == 'medium' ? 'checked' : '' }} onchange="this.form.submit()">
                                    <span class="ml-2.5 text-sm text-stone-700">Rp 50.000 - Rp 200.000</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="price" value="high" class="h-4 w-4 border-stone-300 text-stone-900 focus:ring-stone-900"
                                        {{ request('price') == 'high' ? 'checked' : '' }} onchange="this.form.submit()">
                                    <span class="ml-2.5 text-sm text-stone-700">Diatas Rp 200.000</span>
                                </label>
                            </div>
                        </div>

                        <!-- Reset Filters -->
                        <a href="{{ route('products.index') }}"
                            class="block w-full py-3 text-center border border-stone-300 text-stone-700 rounded-xl text-sm font-medium hover:bg-stone-50 transition-colors">
                            Reset Filter
                        </a>
                    </div>
                </form>
            </div>

            <!-- Products Grid -->
            <div class="lg:w-3/4">
                <!-- Filter Tags & Sort -->
                <div class="flex flex-wrap items-center justify-between mb-8 pb-6 border-b border-stone-200">
                    <div class="flex flex-wrap items-center gap-2 mb-4 sm:mb-0">
                        @if (request('jenis'))
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-stone-900 text-white">
                                {{ $categories->find(request('jenis'))->jenis ?? '' }}
                                <a href="{{ route('products.index', request()->except('jenis', 'page')) }}" class="ml-2 hover:text-stone-300">&times;</a>
                            </span>
                        @endif
                        @if (request('search'))
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-stone-900 text-white">
                                "{{ request('search') }}"
                                <a href="{{ route('products.index', request()->except('search', 'page')) }}" class="ml-2 hover:text-stone-300">&times;</a>
                            </span>
                        @endif
                        @foreach(request('stock', []) as $stock)
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-stone-900 text-white">
                                {{ ucfirst($stock) }}
                                <a href="#" onclick="removeStock('{{ $stock }}'); return false;" class="ml-2 hover:text-stone-300">&times;</a>
                            </span>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="text-sm text-stone-600">{{ $products->total() }} produk</span>
                        <select name="sort" form="filterForm" onchange="this.form.submit()" 
                            class="border border-stone-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-stone-900">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga: Rendah → Tinggi</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga: Tinggi → Rendah</option>
                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama: A-Z</option>
                        </select>
                    </div>
                </div>

                <!-- Products -->
                @if ($products->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                        @foreach ($products as $product)
                            <div class="group bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-all duration-300">
                                <!-- Image -->
                                <div class="relative h-52 overflow-hidden bg-stone-100">
                                    <a href="{{ route('products.show', $product->id) }}">
                                        <img src="{{ $product->foto1 ? asset('storage/' . $product->foto1) : 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80' }}"
                                            alt="{{ $product->nama_obat }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    </a>

                                    <!-- Category Badge -->
                                    <div class="absolute top-3 left-3">
                                        <span class="px-2.5 py-1 text-xs font-medium bg-stone-900 text-white rounded-full">
                                            {{ $product->jenis->jenis ?? 'Obat' }}
                                        </span>
                                    </div>

                                    <!-- Stock Badge -->
                                    <div class="absolute top-3 right-3">
                                        @if ($product->stok > 10)
                                            <span class="px-2.5 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Tersedia</span>
                                        @elseif($product->stok > 0)
                                            <span class="px-2.5 py-1 text-xs font-medium bg-amber-100 text-amber-800 rounded-full">Hampir Habis</span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-medium bg-rose-100 text-rose-800 rounded-full">Habis</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Content -->
                                <div class="p-5">
                                    <h3 class="font-medium text-stone-900 group-hover:text-stone-600 transition-colors">
                                        <a href="{{ route('products.show', $product->id) }}">{{ $product->nama_obat }}</a>
                                    </h3>
                                    <p class="mt-2 text-sm text-stone-600 line-clamp-2">{{ Str::limit($product->deskripsi_obat, 70) }}</p>
                                    
                                    <div class="mt-4 flex items-center justify-between">
                                        <span class="text-base font-semibold text-stone-900">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</span>
                                        
                                        <div class="flex items-center gap-2">
                                            @auth('pelanggan')
                                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="jumlah" value="1">
                                                    <button type="submit"
                                                        class="w-9 h-9 bg-stone-900 text-white rounded-lg hover:bg-stone-800 transition-colors flex items-center justify-center {{ $product->stok <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                        {{ $product->stok <= 0 ? 'disabled' : '' }}>
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ route('login') }}" class="w-9 h-9 bg-stone-100 text-stone-600 rounded-lg hover:bg-stone-200 transition-colors flex items-center justify-center">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                                    </svg>
                                                </a>
                                            @endauth
                                        </div>
                                    </div>

                                    <!-- Stock Info -->
                                    @if ($product->stok <= 10 && $product->stok > 0)
                                        <div class="mt-3 text-xs text-amber-600 font-medium">Segera habis!</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-12">
                        {{ $products->links() }}
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="text-center py-16 bg-stone-50 rounded-2xl border border-stone-200">
                        <svg class="mx-auto h-14 w-14 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-stone-900">Produk tidak ditemukan</h3>
                        <p class="mt-2 text-stone-600">Coba gunakan kata kunci lain atau reset filter.</p>
                        <div class="mt-6">
                            <a href="{{ route('products.index') }}" class="inline-flex items-center px-5 py-2.5 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 transition-colors">
                                Lihat Semua Produk
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function removeStock(value) {
            const checkbox = document.querySelector(`input[name="stock[]"][value="${value}"]`);
            if(checkbox) {
                checkbox.checked = false;
                document.getElementById('filterForm').submit();
            }
        }
    </script>
@endpush