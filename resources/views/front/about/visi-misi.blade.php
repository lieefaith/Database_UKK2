@extends('layouts.front')

@section('title', 'Visi & Misi - Apotek Sehat')

@section('main')
    <div class="bg-white">
        <!-- Hero -->
        <div class="relative bg-gradient-to-r from-cyan-600 to-blue-600">
            <div class="absolute inset-0">
                <div class="absolute inset-0 bg-black opacity-20"></div>
            </div>
            <div class="relative container mx-auto px-4 py-24">
                <div class="max-w-3xl">
                    <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Visi & Misi</h1>
                    <p class="text-xl text-blue-100">
                        Pedoman kami dalam memberikan layanan kesehatan terbaik
                    </p>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="container mx-auto px-4 py-12">
            <div class="max-w-4xl mx-auto">
                <!-- Vision -->
                <div class="mb-12">
                    <div class="flex items-center mb-6">
                        <div
                            class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-gray-900">Visi Perusahaan</h2>
                    </div>

                    <div class="bg-gradient-to-r from-blue-50 to-cyan-50 rounded-2xl p-8">
                        <div class="text-center">
                            <blockquote class="text-2xl font-semibold text-gray-900 mb-6">
                                "Menjadi platform kesehatan digital terpercaya nomor satu di Indonesia yang memberikan akses
                                kesehatan merata bagi seluruh masyarakat."
                            </blockquote>
                        </div>

                        <div class="mt-6 grid md:grid-cols-2 gap-6">
                            <div class="bg-white p-6 rounded-xl border border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Akses Merata</h3>
                                <p class="text-gray-700">
                                    Memberikan layanan kesehatan yang dapat diakses oleh masyarakat dari berbagai lapisan
                                    dan daerah.
                                </p>
                            </div>
                            <div class="bg-white p-6 rounded-xl border border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Teknologi Terdepan</h3>
                                <p class="text-gray-700">
                                    Mengembangkan solusi teknologi inovatif untuk meningkatkan kualitas layanan kesehatan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mission -->
                <div class="mb-12">
                    <div class="flex items-center mb-6">
                        <div
                            class="w-12 h-12 bg-gradient-to-r from-green-500 to-teal-500 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-gray-900">Misi Perusahaan</h2>
                    </div>

                    <div class="space-y-6">
                        <div
                            class="bg-white border border-gray-200 rounded-xl p-6 hover:border-blue-300 hover:shadow-lg transition-all">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                        <span class="text-blue-600 font-bold">1</span>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Menyediakan Obat Berkualitas</h3>
                                    <p class="text-gray-700">
                                        Menyediakan obat-obatan original dengan kualitas terbaik dari distributor resmi yang
                                        telah terdaftar BPOM,
                                        dengan harga yang terjangkau bagi seluruh masyarakat.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div
                            class="bg-white border border-gray-200 rounded-xl p-6 hover:border-blue-300 hover:shadow-lg transition-all">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                        <span class="text-blue-600 font-bold">2</span>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Layanan Konsultasi 24/7</h3>
                                    <p class="text-gray-700">
                                        Menyediakan layanan konsultasi kesehatan online 24 jam dengan tenaga medis
                                        profesional,
                                        termasuk dokter umum, spesialis, dan apoteker bersertifikat.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div
                            class="bg-white border border-gray-200 rounded-xl p-6 hover:border-blue-300 hover:shadow-lg transition-all">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                        <span class="text-blue-600 font-bold">3</span>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Pengiriman Cepat dan Aman</h3>
                                    <p class="text-gray-700">
                                        Mengembangkan sistem logistik yang efisien untuk memastikan obat sampai ke tangan
                                        konsumen
                                        dengan cepat, aman, dan dalam kondisi terbaik.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div
                            class="bg-white border border-gray-200 rounded-xl p-6 hover:border-blue-300 hover:shadow-lg transition-all">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                        <span class="text-blue-600 font-bold">4</span>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Edukasi Kesehatan</h3>
                                    <p class="text-gray-700">
                                        Memberikan edukasi dan informasi kesehatan yang akurat dan terpercaya kepada
                                        masyarakat
                                        melalui berbagai platform digital.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div
                            class="bg-white border border-gray-200 rounded-xl p-6 hover:border-blue-300 hover:shadow-lg transition-all">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                        <span class="text-blue-600 font-bold">5</span>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Inovasi Teknologi</h3>
                                    <p class="text-gray-700">
                                        Terus berinvestasi dalam penelitian dan pengembangan teknologi kesehatan untuk
                                        menciptakan
                                        solusi yang lebih baik dan efisien.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Strategic Goals -->
                <div class="mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Tujuan Strategis</h2>
                    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div
                            class="bg-white border border-gray-200 rounded-xl p-6 text-center hover:shadow-lg transition-all">
                            <div class="text-3xl font-bold text-blue-600 mb-2">2024</div>
                            <h3 class="font-semibold text-gray-900 mb-2">Ekspansi Nasional</h3>
                            <p class="text-sm text-gray-600">Mencakup 100 kota di seluruh Indonesia</p>
                        </div>
                        <div
                            class="bg-white border border-gray-200 rounded-xl p-6 text-center hover:shadow-lg transition-all">
                            <div class="text-3xl font-bold text-blue-600 mb-2">2025</div>
                            <h3 class="font-semibold text-gray-900 mb-2">Mobile App</h3>
                            <p class="text-sm text-gray-600">Meluncurkan aplikasi mobile dengan fitur lengkap</p>
                        </div>
                        <div
                            class="bg-white border border-gray-200 rounded-xl p-6 text-center hover:shadow-lg transition-all">
                            <div class="text-3xl font-bold text-blue-600 mb-2">2026</div>
                            <h3 class="font-semibold text-gray-900 mb-2">AI Integration</h3>
                            <p class="text-sm text-gray-600">Integrasi AI untuk diagnosis awal</p>
                        </div>
                        <div
                            class="bg-white border border-gray-200 rounded-xl p-6 text-center hover:shadow-lg transition-all">
                            <div class="text-3xl font-bold text-blue-600 mb-2">2027</div>
                            <h3 class="font-semibold text-gray-900 mb-2">Regional Expansion</h3>
                            <p class="text-sm text-gray-600">Ekspansi ke pasar ASEAN</p>
                        </div>
                    </div>
                </div>

                <!-- Values in Action -->
                <div class="bg-gradient-to-r from-blue-600 to-cyan-600 rounded-2xl p-8 text-white">
                    <h2 class="text-2xl font-bold mb-6 text-center">Nilai dalam Aksi</h2>
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="font-semibold mb-2">Quality First</h3>
                            <p class="text-blue-100 text-sm">Selalu mengutamakan kualitas dalam setiap produk dan layanan
                            </p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <h3 class="font-semibold mb-2">Customer Centric</h3>
                            <p class="text-blue-100 text-sm">Mendengarkan dan memahami kebutuhan pelanggan</p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <h3 class="font-semibold mb-2">Collaborative</h3>
                            <p class="text-blue-100 text-sm">Bekerja sama untuk mencapai tujuan bersama</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
