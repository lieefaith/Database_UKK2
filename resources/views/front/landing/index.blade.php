@extends('layouts.front')

@section('title', 'ApoteKita - Layanan Kesehatan Terpercaya')

@section('main')
    <!-- Hero Section - Clean -->
    <section class="bg-white overflow-hidden">
        <div class="container mx-auto px-6 lg:px-8 py-24 lg:py-32">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <!-- Content -->
                <div class="max-w-xl">
                    <h1 class="text-5xl lg:text-6xl font-semibold text-stone-900 leading-tight tracking-tight">
                        Kesehatan<br>
                        <span class="text-stone-400">Untuk Anda</span>
                    </h1>
                    <p class="mt-8 text-lg text-stone-600 leading-relaxed">
                        Apotek online dengan ribuan obat original. Konsultasi gratis, pengiriman cepat ke seluruh Indonesia.
                    </p>
                    
                    <div class="mt-10 flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('products.index') }}" 
                            class="inline-flex items-center justify-center px-7 py-3.5 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 transition-all">
                            Belanja Sekarang
                            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                        <a href="{{ route('about.profil') }}" 
                            class="inline-flex items-center justify-center px-7 py-3.5 border border-stone-300 text-stone-700 text-sm font-medium rounded-xl hover:border-stone-900 hover:text-stone-900 transition-all">
                            Pelajari Lebih
                        </a>
                    </div>

                    <!-- Stats Minimalist -->
                    <div class="mt-16 flex items-center gap-8">
                        <div>
                            <div class="text-2xl font-semibold text-stone-900">1000+</div>
                            <div class="mt-1 text-xs text-stone-500 uppercase tracking-wide">Produk</div>
                        </div>
                        <div class="w-px h-10 bg-stone-200"></div>
                        <div>
                            <div class="text-2xl font-semibold text-stone-900">50K+</div>
                            <div class="mt-1 text-xs text-stone-500 uppercase tracking-wide">Pelanggan</div>
                        </div>
                        <div class="w-px h-10 bg-stone-200"></div>
                        <div>
                            <div class="text-2xl font-semibold text-stone-900">24/7</div>
                            <div class="mt-1 text-xs text-stone-500 uppercase tracking-wide">Layanan</div>
                        </div>
                    </div>
                </div>

                <!-- Image -->
                <div class="relative lg:pl-8">
                    <img src="https://images.unsplash.com/photo-1587854692152-cbe660dbde88?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="Apotek Sehat" 
                        class="rounded-2xl object-cover h-[480px] w-full">
                    
                    <!-- Floating Badge -->
                    <div class="absolute -bottom-5 -left-5 bg-white p-4 rounded-xl border border-stone-200 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-stone-900">100% Original</div>
                                <div class="text-xs text-stone-500">Terjamin Kualitas</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-24 bg-stone-50">
        <div class="container mx-auto px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-16">
                <h2 class="text-2xl font-semibold text-stone-900 tracking-tight">Produk Unggulan</h2>
                <p class="mt-3 text-stone-600">Pilihan obat-obatan terbaik yang paling banyak dicari</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($featuredProducts as $product)
                    <div class="group bg-white rounded-2xl border border-stone-200 overflow-hidden">
                        <!-- Image -->
                        <div class="relative h-52 overflow-hidden bg-stone-100">
                            <img src="{{ $product->foto1 ? asset('storage/' . $product->foto1) : 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80' }}"
                                alt="{{ $product->nama_obat }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            
                            @if ($product->stok <= 0)
                                <div class="absolute inset-0 bg-white/80 flex items-center justify-center">
                                    <span class="px-3 py-1.5 bg-stone-900 text-white text-xs font-medium rounded-lg">Stok Habis</span>
                                </div>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="p-5">
                            <div class="text-xs text-stone-500 mb-1.5">{{ $product->jenis->jenis ?? 'Obat' }}</div>
                            <h3 class="font-medium text-stone-900 group-hover:text-stone-600 transition-colors">
                                <a href="{{ route('products.show', $product->id) }}">{{ $product->nama_obat }}</a>
                            </h3>
                            <p class="mt-2 text-sm text-stone-600 line-clamp-2">{{ Str::limit($product->deskripsi_obat, 70) }}</p>
                            
                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-base font-semibold text-stone-900">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</span>
                                
                                @auth('pelanggan')
                                    @if ($product->stok > 0)
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="jumlah" value="1">
                                            <button type="submit" class="w-9 h-9 bg-stone-900 text-white rounded-lg hover:bg-stone-800 transition-colors flex items-center justify-center">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="w-9 h-9 bg-stone-100 text-stone-600 rounded-lg hover:bg-stone-200 transition-colors flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 text-center">
                <a href="{{ route('products.index') }}" 
                    class="inline-flex items-center text-stone-900 text-sm font-medium hover:text-stone-600 transition-colors">
                    Lihat Semua Produk
                    <svg class="ml-1.5 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <!-- Feature 1 -->
                <div class="text-center">
                    <div class="w-14 h-14 bg-stone-100 rounded-xl flex items-center justify-center mx-auto mb-5">
                        <svg class="w-7 h-7 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-medium text-stone-900 mb-2">Obat Original</h3>
                    <p class="text-stone-600 text-sm leading-relaxed">Semua produk bersertifikat BPOM dari distributor resmi</p>
                </div>

                <!-- Feature 2 -->
                <div class="text-center">
                    <div class="w-14 h-14 bg-stone-100 rounded-xl flex items-center justify-center mx-auto mb-5">
                        <svg class="w-7 h-7 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-medium text-stone-900 mb-2">Pengiriman Cepat</h3>
                    <p class="text-stone-600 text-sm leading-relaxed">Same-day delivery untuk area Jakarta dan sekitarnya</p>
                </div>

                <!-- Feature 3 -->
                <div class="text-center">
                    <div class="w-14 h-14 bg-stone-100 rounded-xl flex items-center justify-center mx-auto mb-5">
                        <svg class="w-7 h-7 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-medium text-stone-900 mb-2">Konsultasi Gratis</h3>
                    <p class="text-stone-600 text-sm leading-relaxed">Tanya jawab dengan apoteker profesional 24 jam</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-24 bg-stone-900">
        <div class="container mx-auto px-6 lg:px-8 text-center">
            <h2 class="text-2xl lg:text-3xl font-semibold text-white tracking-tight mb-5">
                Siap Untuk Hidup Lebih Sehat?
            </h2>
            <p class="text-stone-400 text-base max-w-lg mx-auto mb-8">
                Bergabunglah dengan ribuan pelanggan kami dan rasakan kemudahan berbelanja obat online
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" 
                    class="inline-flex items-center justify-center px-7 py-3.5 bg-white text-stone-900 text-sm font-medium rounded-xl hover:bg-stone-100 transition-all">
                    Daftar Sekarang
                </a>
                <a href="{{ route('products.index') }}" 
                    class="inline-flex items-center justify-center px-7 py-3.5 border border-stone-700 text-white text-sm font-medium rounded-xl hover:border-stone-500 transition-all">
                    Lihat Produk
                </a>
            </div>
        </div>
    </section>
@endsection