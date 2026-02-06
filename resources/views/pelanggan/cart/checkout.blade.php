@extends('layouts.front')

@section('title', 'Checkout - Apotek Sehat')

@section('main')
    <div class="bg-gray-50 min-h-screen">
        <div class="container mx-auto px-4 py-8">
            <div class="max-w-6xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Checkout</h1>
                    <p class="text-gray-600 mt-2">Lengkapi informasi untuk menyelesaikan pesanan</p>
                </div>

                <!-- Checkout Steps -->
                <div class="mb-8">
                    <div class="flex items-center justify-between max-w-2xl mx-auto">
                        <div class="flex items-center">
                            <div
                                class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">
                                1</div>
                            <div class="ml-3">
                                <div class="text-sm font-medium text-gray-900">Keranjang</div>
                                <div class="text-xs text-gray-500">Review produk</div>
                            </div>
                        </div>

                        <div class="flex-1 h-1 bg-blue-600 mx-4"></div>

                        <div class="flex items-center">
                            <div
                                class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">
                                2</div>
                            <div class="ml-3">
                                <div class="text-sm font-medium text-gray-900">Informasi</div>
                                <div class="text-xs text-gray-500">Alamat & kontak</div>
                            </div>
                        </div>

                        <div class="flex-1 h-1 bg-gray-300 mx-4"></div>

                        <div class="flex items-center">
                            <div
                                class="w-8 h-8 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center font-bold">
                                3</div>
                            <div class="ml-3">
                                <div class="text-sm font-medium text-gray-600">Pembayaran</div>
                                <div class="text-xs text-gray-500">Pilih metode</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:flex gap-8">
                    <!-- Left Column - Forms -->
                    <div class="lg:w-2/3">
                        <!-- Delivery Address -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Alamat Pengiriman</h2>

                            <div class="space-y-4">
                                <!-- Address Selection -->
                                <div class="flex items-start space-x-3 p-4 border border-gray-200 rounded-lg">
                                    <input type="radio" name="address" id="address1" checked class="mt-1">
                                    <div class="flex-1">
                                        <label for="address1" class="block">
                                            <div class="font-medium text-gray-900">
                                                {{ Auth::guard('pelanggan')->user()->nama_pelanggan }}</div>
                                            <div class="text-gray-600 mt-1">{{ Auth::guard('pelanggan')->user()->alamat1 }}
                                            </div>
                                            <div class="text-gray-600">{{ Auth::guard('pelanggan')->user()->kota1 }},
                                                {{ Auth::guard('pelanggan')->user()->propinsi1 }}
                                                {{ Auth::guard('pelanggan')->user()->kodepos1 }}</div>
                                            <div class="text-gray-600 mt-1">Tel:
                                                {{ Auth::guard('pelanggan')->user()->no_telp }}</div>
                                        </label>
                                    </div>
                                    <div>
                                        <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            Edit
                                        </button>
                                    </div>
                                </div>

                                <!-- Add New Address -->
                                <button
                                    class="w-full py-3 border-2 border-dashed border-gray-300 rounded-lg text-gray-600 hover:text-gray-900 hover:border-gray-400 flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    Tambah Alamat Baru
                                </button>
                            </div>
                        </div>

                        <!-- Shipping Method -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Metode Pengiriman</h2>

                            <div class="space-y-3">
                                @foreach ([['name' => 'Regular Delivery', 'time' => '3-5 hari', 'price' => 'Rp 15.000', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'], ['name' => 'Express Delivery', 'time' => '1-2 hari', 'price' => 'Rp 25.000', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'], ['name' => 'Same Day Delivery', 'time' => 'Hari ini', 'price' => 'Rp 50.000', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z']] as $shipping)
                                    <label
                                        class="flex items-start p-4 border border-gray-200 rounded-lg hover:border-blue-500 cursor-pointer">
                                        <input type="radio" name="shipping" value="{{ $shipping['name'] }}" class="mt-1"
                                            {{ $loop->first ? 'checked' : '' }}>
                                        <div class="ml-3 flex-1">
                                            <div class="flex justify-between">
                                                <div>
                                                    <div class="font-medium text-gray-900">{{ $shipping['name'] }}</div>
                                                    <div class="text-sm text-gray-600 mt-1">{{ $shipping['time'] }}</div>
                                                </div>
                                                <div class="font-medium text-gray-900">{{ $shipping['price'] }}</div>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="{{ $shipping['icon'] }}" />
                                            </svg>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Metode Pembayaran</h2>

                            <div class="space-y-3">
                                @foreach ([['name' => 'Transfer Bank', 'desc' => 'BCA, Mandiri, BNI, BRI', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'], ['name' => 'E-Wallet', 'desc' => 'OVO, GoPay, Dana, ShopeePay', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'], ['name' => 'Credit Card', 'desc' => 'Visa, Mastercard, JCB', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'], ['name' => 'COD (Cash on Delivery)', 'desc' => 'Bayar saat barang diterima', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z']] as $payment)
                                    <label
                                        class="flex items-start p-4 border border-gray-200 rounded-lg hover:border-blue-500 cursor-pointer">
                                        <input type="radio" name="payment" value="{{ $payment['name'] }}" class="mt-1"
                                            {{ $loop->first ? 'checked' : '' }}>
                                        <div class="ml-3 flex-1">
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="{{ $payment['icon'] }}" />
                                                </svg>
                                                <div>
                                                    <div class="font-medium text-gray-900">{{ $payment['name'] }}</div>
                                                    <div class="text-sm text-gray-600 mt-1">{{ $payment['desc'] }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Delivery Instructions -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Instruksi Pengiriman</h2>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan untuk Kurir</label>
                                    <textarea rows="3"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                        placeholder="Contoh: Tinggalkan di depan pintu, hubungi sebelum datang, dll."></textarea>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pengiriman</label>
                                    <input type="date"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>

                                <div>
                                    <label class="flex items-center">
                                        <input type="checkbox" class="h-4 w-4 text-blue-600 rounded">
                                        <span class="ml-2 text-sm text-gray-700">Kirim sebagai hadiah</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Order Summary -->
                    <div class="lg:w-1/3 mt-8 lg:mt-0">
                        <div class="sticky top-24">
                            <!-- Order Summary -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                                <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h2>

                                <!-- Order Items -->
                                <div class="space-y-4 mb-6 max-h-64 overflow-y-auto">
                                    @foreach ($cartItems as $item)
                                        <div class="flex items-center">
                                            <div class="w-12 h-12 rounded-lg overflow-hidden mr-4 flex-shrink-0">
                                                <img src="{{ $item->obat->foto1 ? asset('storage/' . $item->obat->foto1) : 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}"
                                                    alt="{{ $item->obat->nama_obat }}"
                                                    class="w-full h-full object-cover">
                                            </div>
                                            <div class="flex-1">
                                                <div class="font-medium text-gray-900 text-sm">
                                                    {{ $item->obat->nama_obat }}</div>
                                                <div class="text-xs text-gray-600">x{{ $item->jumlah_order }}</div>
                                            </div>
                                            <div class="font-medium text-gray-900">
                                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Summary Details -->
                                <div class="space-y-3">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Subtotal</span>
                                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Ongkos Kirim</span>
                                        <span class="text-blue-600">Akan dihitung</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Biaya Layanan</span>
                                        <span>Rp 0</span>
                                    </div>
                                    <div class="border-t border-gray-200 pt-3">
                                        <div class="flex justify-between text-lg font-semibold">
                                            <span class="text-gray-900">Total</span>
                                            <span class="text-gray-900">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Terms & Place Order -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <!-- Terms -->
                                <div class="mb-6">
                                    <label class="flex items-start">
                                        <input type="checkbox" required class="mt-1 h-4 w-4 text-blue-600 rounded">
                                        <span class="ml-2 text-sm text-gray-700">
                                            Saya setuju dengan
                                            <a href="#" class="text-blue-600 hover:text-blue-800">Syarat &
                                                Ketentuan</a>
                                            dan
                                            <a href="#" class="text-blue-600 hover:text-blue-800">Kebijakan
                                                Privasi</a>
                                        </span>
                                    </label>
                                </div>

                                <!-- Place Order Button -->
                                <button type="button" onclick="placeOrder()"
                                    class="w-full py-3 px-4 bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-medium rounded-lg hover:from-blue-700 hover:to-cyan-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 mb-4">
                                    <div class="flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                        Buat Pesanan
                                    </div>
                                </button>

                                <!-- Security Info -->
                                <div class="text-center">
                                    <div class="flex items-center justify-center text-sm text-gray-600">
                                        <svg class="w-4 h-4 text-green-600 mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Transaksi 100% aman
                                    </div>
                                </div>
                            </div>

                            <!-- Help Section -->
                            <div class="mt-4 bg-blue-50 rounded-lg p-4">
                                <h3 class="text-sm font-medium text-blue-900 mb-2">Butuh Bantuan?</h3>
                                <div class="flex items-center text-sm text-blue-700">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    (021) 1234-5678
                                </div>
                                <div class="flex items-center text-sm text-blue-700 mt-1">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    support@apoteksehat.com
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function placeOrder() {
            // Validate form
            if (!document.querySelector('input[name="address"]:checked')) {
                alert('Pilih alamat pengiriman');
                return;
            }

            if (!document.querySelector('input[name="shipping"]:checked')) {
                alert('Pilih metode pengiriman');
                return;
            }

            if (!document.querySelector('input[name="payment"]:checked')) {
                alert('Pilih metode pembayaran');
                return;
            }

            if (!document.querySelector('input[type="checkbox"]:checked')) {
                alert('Anda harus menyetujui syarat & ketentuan');
                return;
            }

            // Show loading
            const button = document.querySelector('button[onclick="placeOrder()"]');
            const originalText = button.innerHTML;
            button.innerHTML = `
            <div class="flex items-center justify-center">
                <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></div>
                Memproses...
            </div>
        `;
            button.disabled = true;

            // Simulate API call
            setTimeout(() => {
                // In real implementation, submit form via AJAX
                // For now, redirect to success page
                window.location.href = '/order/success';
            }, 2000);
        }
    </script>
@endpush
