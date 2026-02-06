@extends('layouts.front')

@section('title', 'Checkout')

@section('main')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        <!-- Order Summary -->
        <div>
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <h2 class="text-xl font-semibold mb-4">Ringkasan Pesanan</h2>
                <div class="divide-y divide-gray-200">
                    @foreach ($cartItems as $item)
                    <div class="py-4 flex justify-between">
                        <div>
                            <p class="font-medium text-gray-900">{{ $item->obat->nama_obat }}</p>
                            <p class="text-sm text-gray-500">{{ $item->jumlah_order }} x Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                        </div>
                        <p class="font-medium text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                    </div>
                    @endforeach
                    <div class="py-4 flex justify-between border-t border-gray-200">
                        <span class="text-gray-600">Ongkos Kirim</span>
                        <span id="display_ongkir" class="font-medium text-gray-900">Rp {{ number_format($ongkosKirim, 0, ',', '.') }}</span>
                    </div>
                    <div class="py-4 flex justify-between border-t border-gray-200">
                        <span class="text-gray-600">Biaya Layanan</span>
                        <span class="font-medium text-gray-900">Rp {{ number_format($biayaApp, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="border-t border-gray-200 pt-4 mt-4">
                    <div class="flex justify-between font-bold text-lg">
                        <span>Total Pembayaran</span>
                        <span id="display_total" class="text-blue-600">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Checkout Form -->
        <div>
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <h2 class="text-xl font-semibold mb-6">Informasi Pengiriman & Pembayaran</h2>
                
                @if ($errors->any())
                    <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">Terdapat kesalahan pada inputan Anda:</h3>
                                <div class="mt-2 text-sm text-red-700">
                                    <ul class="list-disc pl-5 space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('checkout.store') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Alamat -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Pengiriman</label>
                        
                        <!-- Saved Address Selection -->
                        @php 
                            $hasSavedAddress = false; 
                            $savedAddressCount = 0;
                            // Check how many addresses exist
                            for($i = 1; $i <= 3; $i++) {
                                if(Auth::guard('pelanggan')->user()->{"alamat{$i}"}) $savedAddressCount++;
                            }
                        @endphp

                        <div class="mb-4 space-y-3">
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
                                    <div class="flex items-start">
                                        <div class="flex items-center h-5">
                                            <input id="addr{{$i}}" name="alamat_pengiriman" type="radio" 
                                                value="{{ $fullAddress }}"
                                                class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300"
                                                onchange="toggleNewAddress(false)"
                                                {{ $i == 1 ? 'checked' : '' }}>
                                        </div>
                                        <label for="addr{{$i}}" class="ml-3 text-sm">
                                            <span class="block font-medium text-gray-700">Alamat {{ $i }}</span>
                                            <span class="block text-gray-500">{{ $fullAddress }}</span>
                                        </label>
                                    </div>
                                    @if($i==1) <script>document.addEventListener('DOMContentLoaded', () => toggleNewAddress(false))</script> @endif
                                @endif
                            @endfor
                            
                            @if($savedAddressCount < 3)
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input id="addr_new" name="alamat_pengiriman" type="radio" 
                                        value="new"
                                        class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300"
                                        onchange="toggleNewAddress(true)"
                                        {{ !$hasSavedAddress ? 'checked' : '' }}>
                                </div>
                                <label for="addr_new" class="ml-3 text-sm font-medium text-gray-700">
                                    Gunakan Alamat Baru / Lainnya
                                </label>
                            </div>
                            @endif
                        </div>

                        <!-- New Address Container (Starts Hidden) -->
                        <div id="new_address_container" class="hidden transition-all duration-300 ease-in-out">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Detail Alamat Baru</label>
                            <textarea name="alamat_baru" id="alamat_baru" rows="3" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-all duration-200" 
                                placeholder="Masukkan alamat lengkap (Jalan, Kota, Provinsi, Kode Pos)"></textarea>
                        </div>

                    </div>

                    <!-- Upload Resep -->
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                        <label class="block text-sm font-medium text-blue-900 mb-2">Upload Resep Dokter <span class="text-red-600">*</span></label>
                        <p class="text-xs text-blue-700 mb-3">Wajib upload foto resep dokter untuk melanjutkan pemesanan.</p>
                        <input type="file" name="foto_resep" accept="image/*" required
                            class="block w-full text-sm text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-full file:border-0
                            file:text-sm file:font-semibold
                            file:bg-blue-100 file:text-blue-700
                            hover:file:bg-blue-200">
                    </div>

                    <script>
                        function toggleNewAddress(isNew) {
                            const container = document.getElementById('new_address_container');
                            const textarea = document.getElementById('alamat_baru');

                            if (isNew) {
                                container.classList.remove('hidden');
                                textarea.required = true;
                                textarea.focus();
                            } else {
                                container.classList.add('hidden');
                                textarea.required = false;
                            }
                        }
                    </script>

                    <!-- Pengiriman -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Metode Pengiriman</label>
                        <select name="id_jenis_kiriman" id="shipping_method" onchange="updateTotal()" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            <option value="" data-cost="0">Pilih Pengiriman</option>
                            @foreach ($jenisPengiriman as $kiriman)
                                @php
                                    $cost = $shippingCosts[$kiriman->jenis] ?? 12000;
                                    if ($kiriman->nama_ekspedisi === 'Ambil di Toko') {
                                        $cost = 0;
                                    }
                                @endphp
                                <option value="{{ $kiriman->id }}" data-cost="{{ $cost }}" data-nama="{{ $kiriman->nama_ekspedisi }}">
                                    {{ $kiriman->nama_ekspedisi }} - {{ ucfirst($kiriman->jenis) }} (Rp {{ number_format($cost, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Pembayaran -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Metode Pembayaran</label>
                        <select name="id_metode_pembayaran" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            <option value="">Pilih Pembayaran</option>
                            @foreach ($metodeBayar as $bayar)
                                <option value="{{ $bayar->id }}">{{ $bayar->metode_pembayaran }} - {{ $bayar->tempat_bayar }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-200">
                        Buat Pesanan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const totalBelanja = {{ $totalBelanja }};
    const biayaApp = {{ $biayaApp }};

    function updateTotal() {
        const shippingSelect = document.getElementById('shipping_method');
        const selectedOption = shippingSelect.options[shippingSelect.selectedIndex];
        const shippingCost = parseInt(selectedOption.getAttribute('data-cost')) || 0;
        const shippingName = selectedOption.getAttribute('data-nama');

        // Update Ongkos Kirim text
        document.getElementById('display_ongkir').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(shippingCost);

        // Calculate and Update Grand Total
        const grandTotal = totalBelanja + biayaApp + shippingCost;
        document.getElementById('display_total').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(grandTotal);

        // Dynamic Payment Logic
        const paymentSelect = document.querySelector('select[name="id_metode_pembayaran"]');
        const paymentOptions = paymentSelect.options;
        const isPickup = shippingName && shippingName.includes('Ambil di Toko');

        for (let i = 0; i < paymentOptions.length; i++) {
            const option = paymentOptions[i];
            const methodText = option.text;
            
            // Skip the placeholder "Pilih Pembayaran" if it exists (usually value "")
            if (option.value === "") continue;

            if (isPickup) {
                // Scenario: Ambil di Toko -> ONLY Tunai allowed
                if (methodText.includes('Tunai')) {
                    option.style.display = 'block'; 
                    option.disabled = false;
                    paymentSelect.value = option.value; // Force select Tunai
                } else {
                    option.style.display = 'none'; 
                    option.disabled = true;
                }
            } else {
                // Scenario: Delivery -> Tunai FORBIDDEN, others allowed
                if (methodText.includes('Tunai')) {
                    option.style.display = 'none'; 
                    option.disabled = true;
                    // If Tunai was selected, reset selection
                    if (paymentSelect.value === option.value) {
                        paymentSelect.value = ""; 
                    }
                } else {
                    option.style.display = 'block'; 
                    option.disabled = false;
                }
            }
        }
    }
</script>
@endsection
