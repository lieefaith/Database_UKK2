@extends('layouts.front')

@section('title', 'Profil Perusahaan - Apotek Sehat')

@section('main')
<div class="bg-white">
    <!-- Hero -->
    <div class="relative bg-gradient-to-r from-blue-600 to-cyan-600">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-black opacity-20"></div>
        </div>
        <div class="relative container mx-auto px-4 py-24">
            <div class="max-w-3xl">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Profil Perusahaan</h1>
                <p class="text-xl text-blue-100">
                    Menyediakan layanan kesehatan terpercaya sejak 2010
                </p>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-4xl mx-auto">
            <!-- Company Overview -->
            <div class="mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Tentang Apotek Sehat</h2>
                <div class="prose prose-lg max-w-none">
                    <p class="text-gray-700 mb-4">
                        Apotek Sehat merupakan platform kesehatan digital terdepan di Indonesia yang didirikan pada tahun 2010.
                        Kami berkomitmen untuk menyediakan akses kesehatan yang mudah, cepat, dan terpercaya bagi seluruh masyarakat Indonesia.
                    </p>
                    <p class="text-gray-700 mb-4">
                        Dengan teknologi terkini dan jaringan apotek mitra yang luas, kami menghadirkan solusi kesehatan lengkap
                        mulai dari konsultasi dokter online, pembelian obat resep dan non-resep, hingga pengiriman obat ke seluruh Indonesia.
                    </p>
                </div>
            </div>

            <!-- Vision & Mission -->
            <div class="grid md:grid-cols-2 gap-8 mb-12">
                <div class="bg-blue-50 rounded-xl p-6">
                    <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Visi</h3>
                    <p class="text-gray-700">
                        Menjadi platform kesehatan digital terpercaya nomor satu di Indonesia yang memberikan akses kesehatan
                        merata bagi seluruh masyarakat.
                    </p>
                </div>

                <div class="bg-cyan-50 rounded-xl p-6">
                    <div class="w-12 h-12 bg-cyan-600 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Misi</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-cyan-600 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Menyediakan obat-obatan berkualitas dengan harga terjangkau</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-cyan-600 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Memberikan layanan konsultasi kesehatan profesional 24/7</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-cyan-600 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Mengembangkan teknologi untuk mempermudah akses kesehatan</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Values -->
            <div class="mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Nilai Perusahaan</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="text-center p-6 border border-gray-200 rounded-xl hover:border-blue-300 hover:shadow-lg transition-all">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Integritas</h3>
                        <p class="text-gray-600">Selalu jujur dan transparan dalam setiap layanan</p>
                    </div>

                    <div class="text-center p-6 border border-gray-200 rounded-xl hover:border-blue-300 hover:shadow-lg transition-all">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Inovasi</h3>
                        <p class="text-gray-600">Terus berinovasi untuk layanan kesehatan yang lebih baik</p>
                    </div>

                    <div class="text-center p-6 border border-gray-200 rounded-xl hover:border-blue-300 hover:shadow-lg transition-all">
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Peduli</h3>
                        <p class="text-gray-600">Mengedepankan kepedulian terhadap kesehatan masyarakat</p>
                    </div>
                </div>
            </div>

            <!-- Achievements -->
            <div class="bg-gradient-to-r from-blue-50 to-cyan-50 rounded-2xl p-8 mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Pencapaian Kami</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="text-4xl font-bold text-blue-600 mb-2">50K+</div>
                        <div class="text-gray-700">Pelanggan Aktif</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-blue-600 mb-2">1000+</div>
                        <div class="text-gray-700">Produk Obat</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-blue-600 mb-2">24/7</div>
                        <div class="text-gray-700">Layanan</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-blue-600 mb-2">50+</div>
                        <div class="text-gray-700">Kota Terjangkau</div>
                    </div>
                </div>
            </div>

            <!-- Team -->
            <div class="mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Tim Kami</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="w-32 h-32 bg-gradient-to-br from-blue-400 to-cyan-400 rounded-full mx-auto mb-4"></div>
                        <h3 class="text-lg font-semibold text-gray-900">Dr. Budi Santoso</h3>
                        <p class="text-blue-600 mb-2">Chief Medical Officer</p>
                        <p class="text-gray-600">Dokter spesialis dengan pengalaman 15 tahun</p>
                    </div>

                    <div class="text-center">
                        <div class="w-32 h-32 bg-gradient-to-br from-green-400 to-teal-400 rounded-full mx-auto mb-4"></div>
                        <h3 class="text-lg font-semibold text-gray-900">Siti Rahayu</h3>
                        <p class="text-blue-600 mb-2">Head of Pharmacy</p>
                        <p class="text-gray-600">Apoteker profesional dengan sertifikasi internasional</p>
                    </div>

                    <div class="text-center">
                        <div class="w-32 h-32 bg-gradient-to-br from-purple-400 to-pink-400 rounded-full mx-auto mb-4"></div>
                        <h3 class="text-lg font-semibold text-gray-900">Ahmad Fauzi</h3>
                        <p class="text-blue-600 mb-2">Technology Director</p>
                        <p class="text-gray-600">Ahli teknologi dengan spesialisasi health-tech</p>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="bg-white border border-gray-200 rounded-xl p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Kontak Kami</h2>
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Kantor Pusat</h3>
                        <div class="space-y-3">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-blue-600 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span class="text-gray-700">Jl. Kesehatan No. 123, Jakarta Pusat 10110</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-blue-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <span class="text-gray-700">(021) 1234-5678</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Jam Operasional</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-700">Senin - Jumat</span>
                                <span class="text-gray-900 font-medium">08:00 - 22:00</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700">Sabtu - Minggu</span>
                                <span class="text-gray-900 font-medium">09:00 - 21:00</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700">Layanan Darurat</span>
                                <span class="text-blue-600 font-medium">24/7</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
