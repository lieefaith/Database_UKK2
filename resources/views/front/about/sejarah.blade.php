@extends('layouts.front')

@section('title', 'Sejarah Perusahaan - Apotek Sehat')

@section('main')
    <div class="bg-white">
        <!-- Hero -->
        <div class="relative bg-gradient-to-r from-purple-600 to-blue-600">
            <div class="absolute inset-0">
                <div class="absolute inset-0 bg-black opacity-20"></div>
            </div>
            <div class="relative container mx-auto px-4 py-24">
                <div class="max-w-3xl">
                    <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Sejarah Perusahaan</h1>
                    <p class="text-xl text-purple-100">
                        Perjalanan kami sejak 2010 hingga menjadi platform kesehatan terpercaya
                    </p>
                </div>
            </div>
        </div>

        <!-- Timeline -->
        <div class="container mx-auto px-4 py-12">
            <div class="max-w-4xl mx-auto">
                <!-- Timeline -->
                <div class="relative">
                    <!-- Timeline line -->
                    <div
                        class="absolute left-4 md:left-1/2 transform md:-translate-x-1/2 h-full w-1 bg-gradient-to-b from-blue-500 to-purple-500">
                    </div>

                    <!-- 2010 -->
                    <div class="relative mb-12 md:flex items-center">
                        <div class="md:w-1/2 md:pr-12 md:text-right mb-4 md:mb-0">
                            <div class="inline-block bg-white border border-gray-200 rounded-xl p-6 shadow-lg">
                                <div class="text-sm text-blue-600 font-semibold mb-2">2010</div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">Awal Berdiri</h3>
                                <p class="text-gray-700">
                                    Apotek Sehat didirikan oleh dr. Budi Santoso dengan satu apotek fisik di Jakarta Pusat.
                                    Fokus awal adalah menyediakan obat-obatan berkualitas untuk masyarakat sekitar.
                                </p>
                            </div>
                        </div>

                        <div class="absolute left-4 md:left-1/2 transform -translate-x-1/2 md:-translate-x-1/2">
                            <div
                                class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full border-4 border-white shadow-lg">
                            </div>
                        </div>

                        <div class="md:w-1/2 md:pl-12">
                            <!-- Empty for alignment -->
                        </div>
                    </div>

                    <!-- 2012 -->
                    <div class="relative mb-12 md:flex items-center">
                        <div class="md:w-1/2 md:pr-12">
                            <!-- Empty for alignment -->
                        </div>

                        <div class="absolute left-4 md:left-1/2 transform -translate-x-1/2 md:-translate-x-1/2">
                            <div
                                class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full border-4 border-white shadow-lg">
                            </div>
                        </div>

                        <div class="md:w-1/2 md:pl-12 mt-4 md:mt-0">
                            <div class="inline-block bg-white border border-gray-200 rounded-xl p-6 shadow-lg">
                                <div class="text-sm text-blue-600 font-semibold mb-2">2012</div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">Website Pertama</h3>
                                <p class="text-gray-700">
                                    Meluncurkan website pertama untuk pemesanan obat online.
                                    Menjadi pelopor apotek sehat di Indonesia dengan sistem pemesanan sederhana.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- 2015 -->
                    <div class="relative mb-12 md:flex items-center">
                        <div class="md:w-1/2 md:pr-12 md:text-right mb-4 md:mb-0">
                            <div class="inline-block bg-white border border-gray-200 rounded-xl p-6 shadow-lg">
                                <div class="text-sm text-blue-600 font-semibold mb-2">2015</div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">Ekspansi Regional</h3>
                                <p class="text-gray-700">
                                    Membuka 10 cabang apotek di kota-kota besar Indonesia.
                                    Mulai bekerja sama dengan distributor obat nasional.
                                </p>
                            </div>
                        </div>

                        <div class="absolute left-4 md:left-1/2 transform -translate-x-1/2 md:-translate-x-1/2">
                            <div
                                class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full border-4 border-white shadow-lg">
                            </div>
                        </div>

                        <div class="md:w-1/2 md:pl-12">
                            <!-- Empty for alignment -->
                        </div>
                    </div>

                    <!-- 2018 -->
                    <div class="relative mb-12 md:flex items-center">
                        <div class="md:w-1/2 md:pr-12">
                            <!-- Empty for alignment -->
                        </div>

                        <div class="absolute left-4 md:left-1/2 transform -translate-x-1/2 md:-translate-x-1/2">
                            <div
                                class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full border-4 border-white shadow-lg">
                            </div>
                        </div>

                        <div class="md:w-1/2 md:pl-12 mt-4 md:mt-0">
                            <div class="inline-block bg-white border border-gray-200 rounded-xl p-6 shadow-lg">
                                <div class="text-sm text-blue-600 font-semibold mb-2">2018</div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">Digital Transformation</h3>
                                <p class="text-gray-700">
                                    Melakukan transformasi digital menyeluruh.
                                    Mengembangkan platform e-commerce dengan fitur konsultasi dokter online.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- 2020 -->
                    <div class="relative mb-12 md:flex items-center">
                        <div class="md:w-1/2 md:pr-12 md:text-right mb-4 md:mb-0">
                            <div class="inline-block bg-white border border-gray-200 rounded-xl p-6 shadow-lg">
                                <div class="text-sm text-blue-600 font-semibold mb-2">2020</div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">Pandemi Response</h3>
                                <p class="text-gray-700">
                                    Berkontribusi aktif dalam penanganan pandemi dengan menyediakan obat dan alat kesehatan.
                                    Meluncurkan layanan pengiriman tanpa kontak (contactless delivery).
                                </p>
                            </div>
                        </div>

                        <div class="absolute left-4 md:left-1/2 transform -translate-x-1/2 md:-translate-x-1/2">
                            <div
                                class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full border-4 border-white shadow-lg">
                            </div>
                        </div>

                        <div class="md:w-1/2 md:pl-12">
                            <!-- Empty for alignment -->
                        </div>
                    </div>

                    <!-- 2023 -->
                    <div class="relative md:flex items-center">
                        <div class="md:w-1/2 md:pr-12">
                            <!-- Empty for alignment -->
                        </div>

                        <div class="absolute left-4 md:left-1/2 transform -translate-x-1/2 md:-translate-x-1/2">
                            <div
                                class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full border-4 border-white shadow-lg">
                            </div>
                        </div>

                        <div class="md:w-1/2 md:pl-12 mt-4 md:mt-0">
                            <div
                                class="inline-block bg-gradient-to-r from-blue-500 to-purple-500 text-white rounded-xl p-6 shadow-lg">
                                <div class="text-sm font-semibold mb-2">2023 - Sekarang</div>
                                <h3 class="text-xl font-bold mb-2">Market Leader</h3>
                                <p>
                                    Menjadi platform kesehatan online terbesar di Indonesia dengan 50.000+ pelanggan aktif.
                                    Mengembangkan AI untuk rekomendasi obat dan diagnosis awal.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Milestones -->
                <div class="mt-16">
                    <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Pencapaian Penting</h2>
                    <div class="grid md:grid-cols-3 gap-6">
                        <div
                            class="bg-white border border-gray-200 rounded-xl p-6 text-center hover:shadow-lg transition-all">
                            <div class="text-4xl font-bold text-blue-600 mb-3">2013</div>
                            <h3 class="font-semibold text-gray-900 mb-2">Penghargaan Pertama</h3>
                            <p class="text-gray-600 text-sm">Menerima penghargaan "Best Pharmacy Innovation" dari Kemenkes
                            </p>
                        </div>
                        <div
                            class="bg-white border border-gray-200 rounded-xl p-6 text-center hover:shadow-lg transition-all">
                            <div class="text-4xl font-bold text-blue-600 mb-3">2016</div>
                            <h3 class="font-semibold text-gray-900 mb-2">ISO Certified</h3>
                            <p class="text-gray-600 text-sm">Mendapat sertifikasi ISO 9001:2015 untuk sistem manajemen
                                kualitas</p>
                        </div>
                        <div
                            class="bg-white border border-gray-200 rounded-xl p-6 text-center hover:shadow-lg transition-all">
                            <div class="text-4xl font-bold text-blue-600 mb-3">2021</div>
                            <h3 class="font-semibold text-gray-900 mb-2">Series A Funding</h3>
                            <p class="text-gray-600 text-sm">Mendapat pendanaan Series A sebesar $10 juta untuk ekspansi</p>
                        </div>
                    </div>
                </div>

                <!-- Founders -->
                <div class="mt-16">
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">Pendiri & Tim Awal</h2>
                    <div class="grid md:grid-cols-2 gap-8">
                        <div class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl p-8">
                            <div class="flex items-center mb-6">
                                <div class="w-20 h-20 bg-gradient-to-br from-blue-400 to-cyan-400 rounded-full mr-6"></div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900">Dr. Budi Santoso, Sp.FK</h3>
                                    <p class="text-blue-600">Founder & CEO</p>
                                </div>
                            </div>
                            <p class="text-gray-700 mb-4">
                                "Saya memulai Apotek Sehat dengan satu tujuan sederhana: membuat akses kesehatan menjadi
                                lebih mudah
                                bagi semua orang. Dari satu apotek kecil di Jakarta, kini kami melayani ribuan pelanggan
                                setiap hari."
                            </p>
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Dokter Spesialis Farmakologi dengan pengalaman 20 tahun
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-8">
                            <div class="flex items-center mb-6">
                                <div class="w-20 h-20 bg-gradient-to-br from-purple-400 to-pink-400 rounded-full mr-6">
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900">Siti Rahayu, S.Farm., Apt.</h3>
                                    <p class="text-purple-600">Co-Founder & Head of Pharmacy</p>
                                </div>
                            </div>
                            <p class="text-gray-700 mb-4">
                                "Teknologi adalah masa depan kesehatan. Kami menggabungkan pengetahuan farmasi tradisional
                                dengan teknologi modern untuk memberikan layanan terbaik kepada pasien."
                            </p>
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Apoteker dengan sertifikasi internasional dan pengalaman 15 tahun
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Future Vision -->
                <div class="mt-16 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-8 text-white">
                    <h2 class="text-2xl font-bold mb-6 text-center">Masa Depan Apotek Sehat</h2>
                    <div class="grid md:grid-cols-2 gap-8">
                        <div>
                            <h3 class="text-xl font-semibold mb-4">Teknologi Masa Depan</h3>
                            <ul class="space-y-3">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-300 mt-0.5 mr-3 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>AI-powered diagnosis assistant</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-300 mt-0.5 mr-3 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>IoT untuk monitoring pasien jarak jauh</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-300 mt-0.5 mr-3 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Blockchain untuk keamanan data kesehatan</span>
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold mb-4">Ekspansi Global</h3>
                            <ul class="space-y-3">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-300 mt-0.5 mr-3 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Ekspansi ke negara-negara ASEAN (2025)</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-300 mt-0.5 mr-3 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Kolaborasi dengan rumah sakit internasional</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-300 mt-0.5 mr-3 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Pengembangan telemedicine global</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-8 text-center">
                        <p class="text-blue-100">
                            "Kami berkomitmen untuk terus berinovasi dan memperluas akses kesehatan berkualitas bagi semua
                            orang,
                            tidak hanya di Indonesia tetapi juga di seluruh dunia."
                        </p>
                        <p class="mt-2 text-sm text-blue-200">- Dr. Budi Santoso, Founder & CEO</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
