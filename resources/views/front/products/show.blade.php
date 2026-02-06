@extends('layouts.front')

@section('title', 'Detail Obat - Apotek Sehat')

@section('main')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('landing') }}"
                        class="inline-flex items-center text-sm text-gray-700 hover:text-blue-600">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                        </svg>
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        <a href="{{ route('products.index') }}"
                            class="ml-1 text-sm text-gray-700 hover:text-blue-600 md:ml-2">Obat</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="ml-1 text-sm text-gray-500 md:ml-2">Detail</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Product Detail -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="md:flex">
                <!-- Product Images -->
                <div class="md:w-2/5 p-8">
                    <div class="aspect-w-4 aspect-h-3 mb-4">
                        <img src="{{ $product->foto1 ? asset('storage/' . $product->foto1) : 'https://via.placeholder.com/400x300' }}" alt="{{ $product->nama_obat }}"
                            class="object-cover rounded-lg w-full h-64">
                    </div>

                    @if ($product->foto2 || $product->foto3)
                        <div class="grid grid-cols-3 gap-2 mt-4">
                            <div class="border-2 border-blue-500 rounded-lg overflow-hidden">
                                <img src="{{ $product->foto1 ? asset('storage/' . $product->foto1) : 'https://via.placeholder.com/100x75' }}"
                                    class="w-full h-20 object-cover cursor-pointer" onclick="changeMainImage(this.src)">
                            </div>
                            @if ($product->foto2)
                                <div class="border border-gray-200 rounded-lg overflow-hidden hover:border-blue-500">
                                    <img src="{{ asset('storage/' . $product->foto2) }}" class="w-full h-20 object-cover cursor-pointer"
                                        onclick="changeMainImage(this.src)">
                                </div>
                            @endif
                            @if ($product->foto3)
                                <div class="border border-gray-200 rounded-lg overflow-hidden hover:border-blue-500">
                                    <img src="{{ asset('storage/' . $product->foto3) }}" class="w-full h-20 object-cover cursor-pointer"
                                        onclick="changeMainImage(this.src)">
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="md:w-3/5 p-8 border-l border-gray-200">
                    <div class="mb-6">
                        <span
                            class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 mb-2">
                            {{ $product->jenis->jenis ?? 'Obat Umum' }}
                        </span>
                        <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $product->nama_obat }}</h1>
                        <div class="flex items-center mb-4">
                            <div class="text-3xl font-bold text-green-600">Rp
                                {{ number_format($product->harga_jual, 0, ',', '.') }}</div>
                        </div>
                    </div>

                    <!-- Stock Status -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700">Stok Tersedia:</span>
                            @if ($product->stok > 20)
                                <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-800 font-semibold">
                                    {{ $product->stok }} pcs
                                </span>
                            @elseif($product->stok > 0)
                                <span class="px-3 py-1 text-sm rounded-full bg-yellow-100 text-yellow-800 font-semibold">
                                    Hampir Habis ({{ $product->stok }} pcs)
                                </span>
                            @else
                                <span class="px-3 py-1 text-sm rounded-full bg-red-100 text-red-800 font-semibold">
                                    Stok Habis
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Deskripsi</h3>
                        <div class="prose max-w-none text-gray-600">
                            <p>{{ $product->deskripsi_obat }}</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="border-t border-gray-200 pt-6">
                        @if ($product->stok > 0)
                            @auth('pelanggan')
                                <form action="{{ route('cart.add', $product->id) }}" method="POST"
                                    class="flex items-center space-x-4">
                                    @csrf
                                    <div class="flex items-center">
                                        <button type="button" onclick="decreaseQuantity()"
                                            class="w-10 h-10 flex items-center justify-center border border-gray-300 rounded-l-lg hover:bg-gray-50">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 12H4" />
                                            </svg>
                                        </button>
                                        <input type="number" name="jumlah" id="jumlah" value="1" min="1"
                                            max="{{ $product->stok }}"
                                            class="w-16 h-10 text-center border-t border-b border-gray-300 focus:outline-none">
                                        <button type="button" onclick="increaseQuantity({{ $product->stok }})"
                                            class="w-10 h-10 flex items-center justify-center border border-gray-300 rounded-r-lg hover:bg-gray-50">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                            </svg>
                                        </button>
                                    </div>
                                    <button type="submit"
                                        class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-cyan-700 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        Tambah ke Keranjang
                                    </button>
                                </form>
                            @else
                                <div class="text-center">
                                    <a href="{{ route('login') }}"
                                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-cyan-700 transition-all duration-200">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                        </svg>
                                        Login untuk Membeli
                                    </a>
                                </div>
                            @endauth
                        @else
                            <div class="text-center py-4">
                                <p class="text-red-600 font-semibold mb-4">Maaf, stok obat ini sedang habis</p>
                                <a href="{{ route('products.index') }}"
                                    class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition-colors">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 16l-4-4m0 0l4-4m-4 4h18" />
                                    </svg>
                                    Kembali ke Daftar Obat
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Product Info -->
                    <div class="mt-8 grid grid-cols-2 gap-4 text-sm text-gray-600">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                            <span>Kategori: <span
                                    class="font-medium">{{ $product->jenis->jenis ?? 'Obat Umum' }}</span></span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>Update Terakhir: <span
                                    class="font-medium">{{ $product->updated_at->format('d/m/Y') }}</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($relatedProducts->count() > 0)
        <!-- Related Products -->
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Obat Terkait</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($relatedProducts as $related)
                    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                        <div class="p-4">
                            <div class="aspect-w-4 aspect-h-3 mb-4 h-48 overflow-hidden rounded-lg">
                                <a href="{{ route('products.show', $related->id) }}">
                                    <img src="{{ $related->foto1 ? asset('storage/' . $related->foto1) : 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}"
                                        alt="{{ $related->nama_obat }}"
                                        class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-500">
                                </a>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-2 truncate">
                                <a href="{{ route('products.show', $related->id) }}" class="hover:text-blue-600">
                                    {{ $related->nama_obat }}
                                </a>
                            </h3>
                            <div class="flex justify-between items-center">
                                <span class="text-green-600 font-bold">Rp {{ number_format($related->harga_jual, 0, ',', '.') }}</span>
                                @if ($related->stok > 0)
                                    <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-800">Tersedia</span>
                                @else
                                    <span class="text-xs px-2 py-1 rounded-full bg-red-100 text-red-800">Habis</span>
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
            document.querySelector('.aspect-w-4 img').src = src;
        }

        function decreaseQuantity() {
            const input = document.getElementById('jumlah');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        }

        function increaseQuantity(maxStock) {
            const input = document.getElementById('jumlah');
            if (parseInt(input.value) < maxStock) {
                input.value = parseInt(input.value) + 1;
            }
        }
    </script>
@endsection
