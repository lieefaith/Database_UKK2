@extends('layouts.front')

@section('title', 'Detail Obat - ApoteKita')

@section('main')
    <div class="container mx-auto px-6 lg:px-8 py-12">
        <!-- Breadcrumb -->
        <nav class="flex mb-8 text-sm" aria-label="Breadcrumb">
            <ol class="inline-flex items-center gap-1.5">
                <li>
                    <a href="{{ route('landing') }}" class="text-stone-600 hover:text-stone-900 transition-colors">Beranda</a>
                </li>
                <li class="text-stone-400">/</li>
                <li>
                    <a href="{{ route('products.index') }}" class="text-stone-600 hover:text-stone-900 transition-colors">Produk</a>
                </li>
                <li class="text-stone-400">/</li>
                <li class="text-stone-900 font-medium">{{ $product->nama_obat }}</li>
            </ol>
        </nav>

        <!-- Product Detail -->
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">
            <div class="md:flex">
                <!-- Images -->
                <div class="md:w-2/5 p-8">
                    <div class="aspect-square mb-4">
                        <img id="mainImage" src="{{ $product->foto1 ? asset('storage/' . $product->foto1) : 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80' }}" 
                            alt="{{ $product->nama_obat }}"
                            class="w-full h-full object-cover rounded-xl border border-stone-200">
                    </div>

                    @if ($product->foto2 || $product->foto3)
                        <div class="grid grid-cols-3 gap-3">
                            <div class="border-2 border-stone-900 rounded-xl overflow-hidden cursor-pointer" onclick="changeMainImage(this.querySelector('img').src)">
                                <img src="{{ $product->foto1 ? asset('storage/' . $product->foto1) : 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80' }}" class="w-full h-20 object-cover">
                            </div>
                            @if ($product->foto2)
                                <div class="border border-stone-200 rounded-xl overflow-hidden hover:border-stone-400 cursor-pointer transition-colors" onclick="changeMainImage(this.querySelector('img').src)">
                                    <img src="{{ asset('storage/' . $product->foto2) }}" class="w-full h-20 object-cover">
                                </div>
                            @endif
                            @if ($product->foto3)
                                <div class="border border-stone-200 rounded-xl overflow-hidden hover:border-stone-400 cursor-pointer transition-colors" onclick="changeMainImage(this.querySelector('img').src)">
                                    <img src="{{ asset('storage/' . $product->foto3) }}" class="w-full h-20 object-cover">
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Info -->
                <div class="md:w-3/5 p-8 border-t md:border-t-0 md:border-l border-stone-200">
                    <div class="mb-6">
                        <span class="inline-block px-3 py-1.5 text-xs font-medium bg-stone-900 text-white rounded-full mb-3">
                            {{ $product->jenis->jenis ?? 'Obat Umum' }}
                        </span>
                        <h1 class="text-2xl font-semibold text-stone-900 tracking-tight mb-3">{{ $product->nama_obat }}</h1>
                        <div class="text-3xl font-semibold text-stone-900">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</div>
                    </div>

                    <!-- Stock -->
                    <div class="mb-7 p-4 bg-stone-50 rounded-xl border border-stone-200">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-stone-700">Stok Tersedia</span>
                            @if ($product->stok > 20)
                                <span class="px-3 py-1.5 text-sm font-medium bg-green-100 text-green-800 rounded-full">{{ $product->stok }} pcs</span>
                            @elseif($product->stok > 0)
                                <span class="px-3 py-1.5 text-sm font-medium bg-amber-100 text-amber-800 rounded-full">{{ $product->stok }} pcs - Segera habis</span>
                            @else
                                <span class="px-3 py-1.5 text-sm font-medium bg-rose-100 text-rose-800 rounded-full">Stok Habis</span>
                            @endif
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-8">
                        <h3 class="text-sm font-semibold text-stone-900 mb-3 uppercase tracking-wide">Deskripsi</h3>
                        <p class="text-stone-600 leading-relaxed">{{ $product->deskripsi_obat }}</p>
                    </div>

                    <!-- Actions -->
                    <div class="border-t border-stone-200 pt-6">
                        @if ($product->stok > 0)
                            @auth('pelanggan')
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                                    @csrf
                                    <!-- Quantity -->
                                    <div class="flex items-center border border-stone-300 rounded-xl overflow-hidden w-full sm:w-auto">
                                        <button type="button" onclick="decreaseQuantity()" class="w-11 h-11 flex items-center justify-center hover:bg-stone-50 transition-colors">
                                            <svg class="w-5 h-5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" /></svg>
                                        </button>
                                        <input type="number" name="jumlah" id="jumlah" value="1" min="1" max="{{ $product->stok }}" class="w-14 h-11 text-center border-x border-stone-300 focus:outline-none text-sm">
                                        <button type="button" onclick="increaseQuantity({{ $product->stok }})" class="w-11 h-11 flex items-center justify-center hover:bg-stone-50 transition-colors">
                                            <svg class="w-5 h-5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                                        </button>
                                    </div>
                                    <!-- Add to Cart -->
                                    <button type="submit" class="flex-1 px-6 py-3 bg-stone-900 text-white font-medium rounded-xl hover:bg-stone-800 transition-colors flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        Tambah ke Keranjang
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="block w-full sm:w-auto text-center px-6 py-3 bg-stone-900 text-white font-medium rounded-xl hover:bg-stone-800 transition-colors">
                                    Login untuk Membeli
                                </a>
                            @endauth
                        @else
                            <div class="text-center py-4">
                                <p class="text-rose-600 font-medium mb-4">Maaf, stok obat ini sedang habis</p>
                                <a href="{{ route('products.index') }}" class="inline-flex items-center px-5 py-2.5 border border-stone-300 text-stone-700 font-medium rounded-xl hover:bg-stone-50 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18" /></svg>
                                    Kembali ke Daftar Produk
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Meta Info -->
                    <div class="mt-8 pt-6 border-t border-stone-200 grid grid-cols-2 gap-4 text-sm">
                        <div class="flex items-center text-stone-600">
                            <svg class="w-4.5 h-4.5 text-stone-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                            <span>Kategori: <span class="font-medium text-stone-900">{{ $product->jenis->jenis ?? 'Obat Umum' }}</span></span>
                        </div>
                        <div class="flex items-center text-stone-600">
                            <svg class="w-4.5 h-4.5 text-stone-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>Update: <span class="font-medium text-stone-900">{{ $product->updated_at->format('d/m/Y') }}</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div class="mt-16">
            <h2 class="text-xl font-semibold text-stone-900 tracking-tight mb-6">Obat Terkait</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($relatedProducts as $related)
                    <div class="group bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-all">
                        <div class="p-4">
                            <div class="aspect-square mb-4 h-40 overflow-hidden rounded-xl bg-stone-100">
                                <a href="{{ route('products.show', $related->id) }}">
                                    <img src="{{ $related->foto1 ? asset('storage/' . $related->foto1) : 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80' }}"
                                        alt="{{ $related->nama_obat }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </a>
                            </div>
                            <h3 class="font-medium text-stone-900 group-hover:text-stone-600 transition-colors text-sm">
                                <a href="{{ route('products.show', $related->id) }}">{{ $related->nama_obat }}</a>
                            </h3>
                            <div class="mt-2 flex justify-between items-center">
                                <span class="text-sm font-semibold text-stone-900">Rp {{ number_format($related->harga_jual, 0, ',', '.') }}</span>
                                @if ($related->stok > 0)
                                    <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-800">Tersedia</span>
                                @else
                                    <span class="text-xs px-2 py-1 rounded-full bg-rose-100 text-rose-800">Habis</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <script>
        function changeMainImage(src) {
            document.getElementById('mainImage').src = src;
        }
        function decreaseQuantity() {
            const input = document.getElementById('jumlah');
            if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
        }
        function increaseQuantity(maxStock) {
            const input = document.getElementById('jumlah');
            if (parseInt(input.value) < maxStock) input.value = parseInt(input.value) + 1;
        }
    </script>
@endsection