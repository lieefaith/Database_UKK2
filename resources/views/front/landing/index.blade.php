@extends('layouts.front')

@section('title', 'Apotek Sehat - Layanan Kesehatan Terpercaya')

@section('main')
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-blue-50 to-cyan-50 overflow-hidden">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Hero Content -->
                <div>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight">
                        Kesehatan Terbaik
                        <span class="text-blue-600 block">Dalam Genggaman Anda</span>
                    </h1>
                    <p class="mt-6 text-lg text-gray-600">
                        Dapatkan obat-obatan berkualitas dengan harga terbaik.
                        Layanan 24 jam, pengiriman cepat, dan konsultasi gratis dengan apoteker profesional.
                    </p>
                    <div class="mt-8 flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('products.index') }}"
                            class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 shadow-lg hover:shadow-xl transition-all duration-300">
                            Belanja Sekarang
                            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 shadow-sm hover:shadow transition-all duration-300">
                            Daftar Gratis
                        </a>
                    </div>

                    <!-- Trust Badges -->
                    <div class="mt-12 grid grid-cols-2 md:grid-cols-4 gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600">24/7</div>
                            <div class="text-sm text-gray-600 mt-1">Layanan</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600">1000+</div>
                            <div class="text-sm text-gray-600 mt-1">Produk</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600">50K+</div>
                            <div class="text-sm text-gray-600 mt-1">Pelanggan</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600">100%</div>
                            <div class="text-sm text-gray-600 mt-1">Original</div>
                        </div>
                    </div>
                </div>

                <!-- Hero Image -->
                <div class="relative">
                    <div class="relative z-10">
                        <img src="https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=800&q=80"
                            alt="Apotek Sehat" class="rounded-2xl shadow-2xl">
                    </div>
                    <div
                        class="absolute -bottom-6 -right-6 w-64 h-64 bg-gradient-to-br from-blue-200 to-cyan-200 rounded-2xl -z-10">
                    </div>
                </div>
            </div>
        </div>

        <!-- Wave Divider -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full">
                <path
                    d="M0 60L60 55C120 50 240 40 360 35C480 30 600 30 720 40C840 50 960 70 1080 75C1200 80 1320 70 1380 65L1440 60V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0V60Z"
                    fill="white" fill-opacity="1" />
            </svg>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-gray-900">Produk Unggulan</h2>
                <p class="mt-4 text-gray-600 max-w-2xl mx-auto">
                    Temukan obat-obatan berkualitas yang telah teruji dan direkomendasikan oleh ahli
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($featuredProducts as $product)
                    <div
                        class="group bg-white rounded-xl shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 overflow-hidden">
                        <!-- Product Image -->
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ $product->foto1 ? asset('storage/' . $product->foto1) : 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}"
                                alt="{{ $product->nama_obat }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">

                            <!-- Category Badge -->
                            <div class="absolute top-3 left-3">
                                <span class="px-3 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                                    {{ $product->jenis->jenis ?? 'Obat' }}
                                </span>
                            </div>

                            <!-- Stock Status -->
                            <div class="absolute top-3 right-3">
                                @if ($product->stok > 10)
                                    <span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                                        Tersedia
                                    </span>
                                @elseif($product->stok > 0)
                                    <span class="px-3 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">
                                        Hampir Habis
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">
                                        Habis
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Product Info -->
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">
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

                                <!-- Add to Cart Button -->
                                @auth('pelanggan')
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="jumlah" value="1">
                                        <button type="submit"
                                            class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors"
                                            {{ $product->stok <= 0 ? 'disabled' : '' }}>
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                            </svg>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}"
                                        class="p-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                    </a>
                                @endauth
                            </div>

                            <!-- Stock Info -->
                            <div class="mt-3 text-xs text-gray-500">
                                Stok: {{ $product->stok }} unit
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- View All Button -->
            <div class="mt-12 text-center">
                <a href="{{ route('products.index') }}"
                    class="inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 shadow-sm hover:shadow transition-all duration-300">
                    Lihat Semua Produk
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-gradient-to-b from-white to-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-gray-900">Kenapa Memilih Kami?</h2>
                <p class="mt-4 text-gray-600 max-w-2xl mx-auto">
                    Kami memberikan pelayanan terbaik untuk kesehatan Anda
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="text-center">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-100 text-blue-600 mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900">Obat Berkualitas</h3>
                    <p class="mt-2 text-gray-600">
                        Semua obat berasal dari distributor resmi dengan sertifikat BPOM
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="text-center">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 text-green-600 mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900">Pengiriman Cepat</h3>
                    <p class="mt-2 text-gray-600">
                        Pengiriman obat dalam 1-2 jam untuk area Jakarta dan sekitarnya
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="text-center">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-purple-100 text-purple-600 mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900">Konsultasi Gratis</h3>
                    <p class="mt-2 text-gray-600">
                        Konsultasi dengan apoteker profesional secara gratis 24/7
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-r from-blue-600 to-cyan-600">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-white">Siap Memulai?</h2>
                <p class="mt-4 text-blue-100 max-w-2xl mx-auto">
                    Daftar sekarang dan dapatkan akses ke semua layanan kami
                </p>
                <div class="mt-8">
                    @if (Auth::guard('pelanggan')->check() || Auth::check())
                        <a href="{{ route('products.index') }}"
                            class="inline-flex items-center px-6 py-3 border-2 border-white text-base font-medium rounded-lg text-white bg-transparent hover:bg-white hover:text-blue-600 transition-all duration-300">
                            Mulai Belanja
                            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    @else
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="{{ route('register') }}"
                                class="inline-flex items-center justify-center px-6 py-3 border-2 border-white text-base font-medium rounded-lg text-white bg-transparent hover:bg-white hover:text-blue-600 transition-all duration-300">
                                Daftar Sekarang
                            </a>
                            <a href="{{ route('products.index') }}"
                                class="inline-flex items-center justify-center px-6 py-3 border-2 border-transparent text-base font-medium rounded-lg text-blue-600 bg-white hover:bg-blue-50 transition-all duration-300">
                                Lihat Produk
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- JavaScript for animations -->
    @push('scripts')
        <script>
            // Intersection Observer for animations
            document.addEventListener('DOMContentLoaded', function() {
                const observerOptions = {
                    threshold: 0.1,
                    rootMargin: '0px 0px -50px 0px'
                };

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('animate-fade-in-up');
                        }
                    });
                }, observerOptions);

                // Observe elements to animate
                document.querySelectorAll('.featured-product, .feature-card').forEach((el) => {
                    observer.observe(el);
                });
            });
        </script>

        <style>
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .animate-fade-in-up {
                animation: fadeInUp 0.6s ease-out forwards;
            }

            .line-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        </style>
    @endpush
@endsection
