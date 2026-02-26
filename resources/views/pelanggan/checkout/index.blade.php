@extends('layouts.front')

@section('title', 'Checkout - Apotek Sehat')

@section('main')
<div class="min-h-screen bg-gradient-to-br from-stone-50 via-white to-stone-50">
    <!-- Animated Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-72 h-72 bg-stone-200/30 rounded-full blur-3xl animate-float-slow"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-stone-300/20 rounded-full blur-3xl animate-float-slower"></div>
        
        <!-- Floating Particles -->
        <div class="absolute top-1/4 left-1/4 w-1 h-1 bg-stone-400/30 rounded-full animate-ping"></div>
        <div class="absolute top-2/3 right-1/3 w-1.5 h-1.5 bg-stone-400/20 rounded-full animate-ping delay-300"></div>
        <div class="absolute bottom-1/3 left-1/2 w-1 h-1 bg-stone-400/25 rounded-full animate-ping delay-700"></div>
        
        <!-- Medical Icons Floating -->
        <div class="absolute top-40 right-20 opacity-10 animate-rotate-slow">
            <svg class="w-24 h-24 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
            </svg>
        </div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Header dengan Animasi -->
        <div class="mb-10 text-center lg:text-left">
            <div class="flex items-center justify-center lg:justify-start space-x-3">
                <div class="relative">
                    <div class="absolute inset-0 bg-stone-900/20 rounded-xl animate-ping"></div>
                    <div class="relative w-12 h-12 bg-gradient-to-br from-stone-800 to-stone-900 rounded-xl flex items-center justify-center shadow-lg transform transition-all duration-500 hover:scale-110 hover:rotate-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                </div>
                <div>
                    <h1 class="text-3xl font-light text-stone-800 tracking-tight">
                        Complete <span class="font-semibold bg-gradient-to-r from-stone-700 to-stone-900 bg-clip-text text-transparent">Checkout</span>
                    </h1>
                    <p class="text-stone-600 mt-1">Hampir selesai! Lengkapi informasi untuk melanjutkan</p>
                </div>
            </div>
        </div>

        <!-- Progress Steps -->
        <div class="mb-10">
            <div class="flex items-center justify-between max-w-2xl mx-auto">
                <div class="flex items-center group cursor-pointer">
                    <div class="relative">
                        <div class="w-10 h-10 rounded-full bg-stone-900 text-white flex items-center justify-center font-bold shadow-lg transform transition-all duration-300 group-hover:scale-110">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 whitespace-nowrap">
                            <span class="text-xs font-medium text-stone-900">Cart</span>
                        </div>
                    </div>
                </div>

                <div class="flex-1 relative mx-4">
                    <div class="h-1 bg-stone-200 rounded-full overflow-hidden">
                        <div class="w-full h-full bg-gradient-to-r from-stone-800 to-stone-900 rounded-full animate-progress"></div>
                    </div>
                </div>

                <div class="flex items-center group cursor-pointer">
                    <div class="relative">
                        <div class="w-10 h-10 rounded-full bg-stone-900 text-white flex items-center justify-center font-bold shadow-lg transform transition-all duration-300 group-hover:scale-110">
                            2
                        </div>
                        <div class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 whitespace-nowrap">
                            <span class="text-xs font-medium text-stone-900">Checkout</span>
                        </div>
                    </div>
                </div>

                <div class="flex-1 mx-4">
                    <div class="h-1 bg-stone-200 rounded-full"></div>
                </div>

                <div class="flex items-center group cursor-pointer">
                    <div class="relative">
                        <div class="w-10 h-10 rounded-full bg-stone-200 text-stone-600 flex items-center justify-center font-bold transform transition-all duration-300 group-hover:scale-110 group-hover:bg-stone-300">
                            3
                        </div>
                        <div class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 whitespace-nowrap">
                            <span class="text-xs font-medium text-stone-500">Payment</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Error Messages dengan Animasi -->
        @if ($errors->any())
        <div class="mb-6 animate-slideDown">
            <div class="bg-rose-50 border-l-4 border-rose-500 rounded-r-xl p-4 shadow-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-rose-400 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-rose-800">Terdapat kesalahan pada inputan Anda:</h3>
                        <div class="mt-2 text-sm text-rose-700">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li class="animate-shake">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <!-- Order Summary Card -->
            <div class="space-y-6">
                <div class="bg-white/80 backdrop-blur-xl rounded-2xl border border-white/30 shadow-xl p-6 transform transition-all duration-500 hover:shadow-2xl">
                    <h2 class="text-xl font-semibold text-stone-900 mb-4 flex items-center">
                        <span class="w-1 h-6 bg-stone-900 rounded-full mr-2"></span>
                        Ringkasan Pesanan
                    </h2>
                    
                    <div class="divide-y divide-stone-200">
                        @foreach ($cartItems as $item)
                        <div class="py-4 flex justify-between items-center group">
                            <div class="flex items-center space-x-3">
                                <div class="relative w-12 h-12 bg-stone-100 rounded-lg overflow-hidden">
                                    <div class="absolute inset-0 bg-gradient-to-br from-stone-600 to-stone-800 opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                                    <span class="absolute -top-1 -right-1 w-5 h-5 bg-stone-900 text-white text-xs rounded-full flex items-center justify-center transform group-hover:scale-110 transition-transform duration-300">
                                        {{ $item->jumlah_order }}
                                    </span>
                                </div>
                                <div>
                                    <p class="font-medium text-stone-900 group-hover:text-stone-700 transition-colors duration-300">{{ $item->obat->nama_obat }}</p>
                                    <p class="text-sm text-stone-500">Rp {{ number_format($item->harga, 0, ',', '.') }} / item</p>
                                </div>
                            </div>
                            <p class="font-medium text-stone-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-4 space-y-3">
                        <div class="flex justify-between text-stone-600">
                            <span>Subtotal</span>
                            <span class="font-medium">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>Ongkos Kirim</span>
                            <span id="display_ongkir" class="font-medium text-stone-900">Rp {{ number_format($ongkosKirim, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>Biaya Layanan</span>
                            <span class="font-medium text-green-600">Rp {{ number_format($biayaApp, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-stone-200 pt-3">
                            <div class="flex justify-between font-bold text-lg">
                                <span class="text-stone-900">Total Pembayaran</span>
                                <span id="display_total" class="text-stone-900 bg-gradient-to-r from-stone-700 to-stone-900 bg-clip-text text-transparent">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Help Card -->
                <div class="bg-gradient-to-br from-stone-50 to-stone-100 rounded-2xl p-6 transform transition-all duration-300 hover:scale-105">
                    <h3 class="text-sm font-medium text-stone-900 mb-3 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Butuh Bantuan?
                    </h3>
                    <div class="space-y-2">
                        <a href="tel:02112345678" class="flex items-center text-sm text-stone-700 hover:text-stone-900 transition-colors duration-300 group">
                            <svg class="w-4 h-4 mr-2 text-stone-500 group-hover:text-stone-700 transform group-hover:scale-110 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            (021) 1234-5678
                        </a>
                        <a href="mailto:support@apoteksehat.com" class="flex items-center text-sm text-stone-700 hover:text-stone-900 transition-colors duration-300 group">
                            <svg class="w-4 h-4 mr-2 text-stone-500 group-hover:text-stone-700 transform group-hover:scale-110 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            support@apoteksehat.com
                        </a>
                    </div>
                </div>
            </div>

            <!-- Checkout Form -->
            <div>
                <div class="bg-white/80 backdrop-blur-xl rounded-2xl border border-white/30 shadow-xl p-6 transform transition-all duration-500 hover:shadow-2xl">
                    <h2 class="text-xl font-semibold text-stone-900 mb-6 flex items-center">
                        <span class="w-1 h-6 bg-stone-900 rounded-full mr-2"></span>
                        Informasi Pengiriman & Pembayaran
                    </h2>

                    <form action="{{ route('checkout.store') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
                        @csrf

                        <!-- Alamat Section -->
                        <div class="space-y-4">
                            <label class="block text-sm font-medium text-stone-700">Alamat Pengiriman</label>
                            
                            @php 
                                $hasSavedAddress = false; 
                                $savedAddressCount = 0;
                                for($i = 1; $i <= 3; $i++) {
                                    if(Auth::guard('pelanggan')->user()->{"alamat{$i}"}) $savedAddressCount++;
                                }
                            @endphp

                            <div class="space-y-3">
                                @for($i = 1; $i <= 3; $i++)
                                    @php
                                        $alamat = Auth::guard('pelanggan')->user()->{"alamat{$i}"};
                                        $kota = Auth::guard('pelanggan')->user()->{"kota{$i}"};
                                        $propinsi = Auth::guard('pelanggan')->user()->{"propinsi{$i}"};
                                        $kodepos = Auth::guard('pelanggan')->user()->{"kodepos{$i}"};
                                        $fullAddress = $alamat ? "$alamat, $kota, $propinsi $kodepos" : '';
                                    @endphp
                                    @if($alamat)
                                        @php $hasSavedAddress = true; @endphp
                                        <div class="relative group">
                                            <div class="absolute inset-0 bg-stone-900/5 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                            <div class="relative p-4 border-2 border-stone-200 rounded-xl hover:border-stone-900 transition-all duration-300 cursor-pointer">
                                                <div class="flex items-start">
                                                    <div class="relative">
                                                        <input id="addr{{$i}}" name="alamat_pengiriman" type="radio" 
                                                            value="{{ $fullAddress }}"
                                                            class="peer hidden"
                                                            {{ $i == 1 ? 'checked' : '' }}
                                                            onchange="toggleNewAddress(false)">
                                                        <div class="w-5 h-5 rounded-full border-2 border-stone-300 peer-checked:border-stone-900 peer-checked:bg-stone-900 transition-all duration-300"></div>
                                                        <div class="absolute inset-0 peer-checked:animate-ping bg-stone-900 rounded-full opacity-20"></div>
                                                    </div>
                                                    <label for="addr{{$i}}" class="flex-1 ml-3 cursor-pointer">
                                                        <span class="block font-medium text-stone-900">Alamat {{ $i }}</span>
                                                        <span class="block text-sm text-stone-600 mt-1">{{ $fullAddress }}</span>
                                                    </label>
                                                    <span class="text-xs bg-green-100 text-green-600 px-2 py-1 rounded-full">Tersimpan</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endfor
                                
                                @if($savedAddressCount < 3)
                                <div class="relative group">
                                    <div class="relative p-4 border-2 border-dashed border-stone-300 rounded-xl hover:border-stone-900 transition-all duration-300 cursor-pointer">
                                        <div class="flex items-start">
                                            <div class="relative">
                                                <input id="addr_new" name="alamat_pengiriman" type="radio" 
                                                    value="new"
                                                    class="peer hidden"
                                                    {{ !$hasSavedAddress ? 'checked' : '' }}
                                                    onchange="toggleNewAddress(true)">
                                                <div class="w-5 h-5 rounded-full border-2 border-stone-300 peer-checked:border-stone-900 peer-checked:bg-stone-900 transition-all duration-300"></div>
                                            </div>
                                            <label for="addr_new" class="flex-1 ml-3 cursor-pointer">
                                                <span class="block font-medium text-stone-900">Gunakan Alamat Baru</span>
                                                <span class="block text-sm text-stone-600">Klik untuk menambahkan alamat lain</span>
                                            </label>
                                            <svg class="w-5 h-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>

                            <!-- New Address Container -->
                            <div id="new_address_container" class="hidden transition-all duration-500 ease-in-out transform scale-95 opacity-0">
                                <div class="mt-4 p-4 bg-stone-50 rounded-xl border border-stone-200">
                                    <label class="block text-sm font-medium text-stone-700 mb-2">Detail Alamat Baru</label>
                                    <textarea name="alamat_baru" id="alamat_baru" rows="3" 
                                        class="w-full px-4 py-3 bg-white border border-stone-200 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all duration-300"
                                        placeholder="Masukkan alamat lengkap (Jalan, Kota, Provinsi, Kode Pos)"></textarea>
                                </div>
                            </div>
                        </div>


                        <!-- Metode Pengiriman -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-stone-700">Metode Pengiriman</label>
                            <div class="relative">
                                <select name="id_jenis_kiriman" id="shipping_method" onchange="updateTotal()" 
                                    class="w-full px-4 py-3 bg-stone-50 border border-stone-200 rounded-xl text-stone-900 appearance-none focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all duration-300 hover:border-stone-400">
                                    <option value="" data-cost="0" class="py-2">Pilih Pengiriman</option>
                                    @foreach ($jenisPengiriman as $kiriman)
                                        @php
                                            $cost = $shippingCosts[$kiriman->jenis] ?? 12000;
                                            if ($kiriman->nama_ekspedisi === 'Ambil di Toko') {
                                                $cost = 0;
                                            }
                                        @endphp
                                        <option value="{{ $kiriman->id }}" data-cost="{{ $cost }}" data-nama="{{ $kiriman->nama_ekspedisi }}" class="py-2">
                                            {{ $kiriman->nama_ekspedisi }} - {{ ucfirst($kiriman->jenis) }} (Rp {{ number_format($cost, 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Metode Pembayaran -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-stone-700">Metode Pembayaran</label>
                            <div class="relative">
                                <select name="id_metode_pembayaran" id="payment_method" 
                                    class="w-full px-4 py-3 bg-stone-50 border border-stone-200 rounded-xl text-stone-900 appearance-none focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all duration-300 hover:border-stone-400">
                                    <option value="" class="py-2">Pilih Pembayaran</option>
                                    @foreach ($metodeBayar as $bayar)
                                        <option value="{{ $bayar->id }}" class="py-2">{{ $bayar->metode_pembayaran }} - {{ $bayar->tempat_bayar }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                            class="group relative w-full py-4 px-4 bg-gradient-to-r from-stone-800 to-stone-900 text-white text-sm font-medium rounded-xl overflow-hidden transform transition-all duration-300 hover:scale-[1.02] hover:shadow-xl active:scale-95">
                            
                            <!-- Background Animation -->
                            <span class="absolute inset-0 bg-gradient-to-r from-stone-700 to-stone-800 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></span>
                            
                            <!-- Shine Effect -->
                            <span class="absolute inset-0 -translate-x-full group-hover:translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent transition-transform duration-1000"></span>
                            
                            <!-- Button Content -->
                            <span class="relative flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2 transform group-hover:rotate-12 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Buat Pesanan
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS -->
<style>
    @keyframes float-slow {
        0%, 100% { transform: translateY(0px) translateX(0px); }
        50% { transform: translateY(-20px) translateX(10px); }
    }
    
    @keyframes float-slower {
        0%, 100% { transform: translateY(0px) translateX(0px); }
        50% { transform: translateY(20px) translateX(-10px); }
    }
    
    @keyframes rotate-slow {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    @keyframes progress {
        0% { width: 0%; }
        50% { width: 100%; }
        100% { width: 0%; }
    }
    
    @keyframes slideDown {
        0% { opacity: 0; transform: translateY(-20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-2px); }
        20%, 40%, 60%, 80% { transform: translateX(2px); }
    }
    
    .animate-float-slow {
        animation: float-slow 8s ease-in-out infinite;
    }
    
    .animate-float-slower {
        animation: float-slower 12s ease-in-out infinite;
    }
    
    .animate-rotate-slow {
        animation: rotate-slow 20s linear infinite;
    }
    
    .animate-progress {
        animation: progress 2s ease-in-out infinite;
    }
    
    .animate-slideDown {
        animation: slideDown 0.5s ease-out;
    }
    
    .animate-shake {
        animation: shake 0.5s ease-in-out;
    }
    
    /* Smooth Transitions */
    .transition-all {
        transition-property: all;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 300ms;
    }
    
    /* New Address Container Animation */
    #new_address_container:not(.hidden) {
        opacity: 1;
        transform: scale(1);
    }
</style>

<script>
    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        // Set initial state for new address container
        const newAddressRadio = document.getElementById('addr_new');
        if (newAddressRadio && newAddressRadio.checked) {
            toggleNewAddress(true);
        }
    });

    const totalBelanja = {{ $totalBelanja }};
    const biayaApp = {{ $biayaApp }};

    function toggleNewAddress(isNew) {
        const container = document.getElementById('new_address_container');
        const textarea = document.getElementById('alamat_baru');

        if (isNew) {
            container.classList.remove('hidden');
            setTimeout(() => {
                textarea.required = true;
                textarea.focus();
            }, 300);
        } else {
            container.classList.add('hidden');
            textarea.required = false;
        }
    }

    function updateTotal() {
        const shippingSelect = document.getElementById('shipping_method');
        const selectedOption = shippingSelect.options[shippingSelect.selectedIndex];
        const shippingCost = parseInt(selectedOption.getAttribute('data-cost')) || 0;
        const shippingName = selectedOption.getAttribute('data-nama');

        // Animate shipping cost update
        const ongkirElement = document.getElementById('display_ongkir');
        ongkirElement.style.transform = 'scale(1.1)';
        ongkirElement.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(shippingCost);
        setTimeout(() => {
            ongkirElement.style.transform = 'scale(1)';
        }, 200);

        // Calculate and Update Grand Total
        const grandTotal = totalBelanja + biayaApp + shippingCost;
        const totalElement = document.getElementById('display_total');
        
        totalElement.style.transform = 'scale(1.1)';
        totalElement.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(grandTotal);
        setTimeout(() => {
            totalElement.style.transform = 'scale(1)';
        }, 200);

        // Dynamic Payment Logic
        const paymentSelect = document.querySelector('select[name="id_metode_pembayaran"]');
        const paymentOptions = paymentSelect.options;
        const isPickup = shippingName && shippingName.includes('Ambil di Toko');

        for (let i = 0; i < paymentOptions.length; i++) {
            const option = paymentOptions[i];
            const methodText = option.text;
            
            if (option.value === "") continue;

            if (isPickup) {
                if (methodText.includes('Tunai')) {
                    option.style.display = 'block'; 
                    option.disabled = false;
                    paymentSelect.value = option.value;
                    
                    // Add highlight animation
                    option.classList.add('bg-green-50');
                } else {
                    option.style.display = 'none'; 
                    option.disabled = true;
                }
            } else {
                if (methodText.includes('Tunai')) {
                    option.style.display = 'none'; 
                    option.disabled = true;
                    if (paymentSelect.value === option.value) {
                        paymentSelect.value = ""; 
                    }
                } else {
                    option.style.display = 'block'; 
                    option.disabled = false;
                    option.classList.remove('bg-green-50');
                }
            }
        }
        
        // Show notification for pickup selection
        if (isPickup) {
            showNotification('Ambil di Toko: Pembayaran hanya dapat dilakukan dengan Tunai', 'info');
        }
    }

    // File input preview
    document.querySelector('input[type="file"]').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            if (file.size > 2 * 1024 * 1024) { // 2MB limit
                showNotification('Ukuran file maksimal 2MB', 'error');
                this.value = '';
                return;
            }
            
            if (!file.type.startsWith('image/')) {
                showNotification('File harus berupa gambar', 'error');
                this.value = '';
                return;
            }
            
            showNotification('File berhasil diupload: ' + file.name, 'success');
        }
    });

    // Custom Notification
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 px-6 py-3 rounded-xl shadow-lg transform transition-all duration-500 translate-y-0 opacity-100 z-50 ${
            type === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 
            type === 'error' ? 'bg-rose-50 text-rose-800 border border-rose-200' :
            'bg-blue-50 text-blue-800 border border-blue-200'
        }`;
        
        notification.innerHTML = `
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2 ${
                    type === 'success' ? 'text-green-600' : 
                    type === 'error' ? 'text-rose-600' :
                    'text-blue-600'
                }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    ${type === 'success' 
                        ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'
                        : type === 'error'
                        ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>'
                        : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>'
                    }
                </svg>
                <span class="text-sm font-medium">${message}</span>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.classList.add('translate-y-[-100%]', 'opacity-0');
            setTimeout(() => notification.remove(), 500);
        }, 3000);
    }

    // Parallax Effect
    document.addEventListener('mousemove', (e) => {
        const moveX = (e.clientX - window.innerWidth / 2) * 0.01;
        const moveY = (e.clientY - window.innerHeight / 2) * 0.01;
        
        const backgroundElements = document.querySelectorAll('.fixed.inset-0 > div');
        backgroundElements.forEach((el) => {
            if (el.classList.contains('animate-float-slow') || el.classList.contains('animate-float-slower')) {
                el.style.transform = `translate(${moveX}px, ${moveY}px)`;
            }
        });
    });

    // Form validation animation
    document.querySelector('form').addEventListener('submit', function(e) {
        const requiredFields = this.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('border-rose-500', 'animate-shake');
                setTimeout(() => {
                    field.classList.remove('animate-shake');
                }, 500);
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            showNotification('Harap lengkapi semua field yang wajib diisi', 'error');
        }
    });
</script>
@endsection