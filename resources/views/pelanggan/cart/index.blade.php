@extends('layouts.front')

@section('title', 'Keranjang Belanja - Apotek Sehat')

@section('main')
    <div class="bg-gray-50 min-h-screen">
        <div class="container mx-auto px-4 py-8">
            <div class="max-w-6xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Keranjang Belanja</h1>
                    <p class="text-gray-600 mt-2">Review dan kelola produk dalam keranjang Anda</p>
                </div>

                @if ($cartItems->count() > 0)
                    <div class="lg:flex gap-8">
                        <!-- Cart Items -->
                        <div class="lg:w-2/3">
                            <!-- Cart Header -->
                            <div class="hidden md:grid grid-cols-12 gap-4 mb-4 px-4 text-sm font-medium text-gray-600">
                                <div class="col-span-5">Produk</div>
                                <div class="col-span-2 text-center">Harga</div>
                                <div class="col-span-3 text-center">Jumlah</div>
                                <div class="col-span-2 text-right">Subtotal</div>
                            </div>

                            <!-- Cart Items -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                                @foreach ($cartItems as $item)
                                    <div class="border-b border-gray-200 last:border-b-0" data-item="{{ $item->id }}">
                                        <div class="p-4 md:p-6">
                                            <div class="md:grid md:grid-cols-12 gap-4 items-center">
                                                <!-- Product Info -->
                                                <div class="col-span-5 mb-4 md:mb-0">
                                                    <div class="flex items-center">
                                                        <div
                                                            class="w-20 h-20 rounded-lg overflow-hidden mr-4 flex-shrink-0">
                                                            <img src="{{ $item->obat->foto1 ? asset('storage/' . $item->obat->foto1) : 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}"
                                                                alt="{{ $item->obat->nama_obat }}"
                                                                class="w-full h-full object-cover">
                                                        </div>
                                                        <div>
                                                            <h3 class="font-semibold text-gray-900 mb-1">
                                                                {{ $item->obat->nama_obat }}</h3>
                                                            <p class="text-sm text-gray-600 mb-1">
                                                                {{ $item->obat->jenis->jenis ?? 'Obat' }}</p>
                                                            <div class="flex items-center">
                                                                @if ($item->obat->stok > 10)
                                                                    <span
                                                                        class="px-2 py-0.5 text-xs bg-green-100 text-green-800 rounded">Stok:
                                                                        {{ $item->obat->stok }}</span>
                                                                @elseif($item->obat->stok > 0)
                                                                    <span
                                                                        class="px-2 py-0.5 text-xs bg-yellow-100 text-yellow-800 rounded">Stok:
                                                                        {{ $item->obat->stok }}</span>
                                                                @else
                                                                    <span
                                                                        class="px-2 py-0.5 text-xs bg-red-100 text-red-800 rounded">Habis</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Price -->
                                                <div class="col-span-2 mb-4 md:mb-0">
                                                    <div class="md:hidden text-sm text-gray-600 mb-1">Harga</div>
                                                    <div class="text-gray-900 font-medium">
                                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                                    </div>
                                                </div>

                                                <!-- Quantity -->
                                                <div class="col-span-3 mb-4 md:mb-0">
                                                    <div class="md:hidden text-sm text-gray-600 mb-2">Jumlah</div>
                                                    <div class="flex items-center justify-center">
                                                        <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                                            class="flex items-center" id="updateForm{{ $item->id }}" onsubmit="event.preventDefault()">
                                                            @csrf
                                                            @method('PUT')
                                                            <button type="button"
                                                                onclick="updateQuantity('{{ $item->id }}', 'decrease')"
                                                                class="w-8 h-8 flex items-center justify-center border border-gray-300 rounded-l-lg hover:bg-gray-100"
                                                                {{ $item->jumlah_order <= 1 ? 'disabled' : '' }}>
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2" d="M20 12H4" />
                                                                </svg>
                                                            </button>
                                                            <input type="number" name="jumlah"
                                                                value="{{ $item->jumlah_order }}" min="1"
                                                                max="{{ $item->obat->stok }}"
                                                                class="w-12 h-8 text-center border-y border-gray-300 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                                                id="quantity{{ $item->id }}"
                                                                onchange="updateQuantity('{{ $item->id }}', 'input')">
                                                            <button type="button"
                                                                onclick="updateQuantity('{{ $item->id }}', 'increase')"
                                                                class="w-8 h-8 flex items-center justify-center border border-gray-300 rounded-r-lg hover:bg-gray-100"
                                                                {{ $item->jumlah_order >= $item->obat->stok ? 'disabled' : '' }}>
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2" d="M12 4v16m8-8H4" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>

                                                <!-- Subtotal & Actions -->
                                                <div class="col-span-2">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <div class="md:hidden text-sm text-gray-600 mb-1">Subtotal</div>
                                                            <div class="text-gray-900 font-medium text-lg subtotal">
                                                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center">
                                                            <form action="{{ route('cart.destroy', $item->id) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="p-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg">
                                                                    <svg class="w-5 h-5" fill="none"
                                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="2"
                                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                    </svg>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Continue Shopping -->
                            <div class="mt-6">
                                <a href="{{ route('products.index') }}"
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                    </svg>
                                    Lanjutkan Belanja
                                </a>
                            </div>
                        </div>

                        <!-- Order Summary -->
                        <div class="lg:w-1/3 mt-8 lg:mt-0">
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24">
                                <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h2>

                                <!-- Summary Details -->
                                <div class="space-y-3 mb-6">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Subtotal</span>
                                        <span class="font-medium total-amount">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Ongkos Kirim</span>
                                        <span class="font-medium text-blue-600">Akan dihitung</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Biaya Layanan</span>
                                        <span class="font-medium">Rp 0</span>
                                    </div>
                                    <div class="border-t border-gray-200 pt-3">
                                        <div class="flex justify-between">
                                            <span class="text-lg font-semibold text-gray-900">Total</span>
                                            <span class="text-xl font-bold text-gray-900 total-amount">Rp
                                                {{ number_format($total, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Delivery Info -->
                                <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                                    <div class="flex items-center mb-2">
                                        <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                        <span class="text-sm font-medium text-blue-800">Gratis Ongkir</span>
                                    </div>
                                    <p class="text-xs text-blue-700">
                                        Dapatkan gratis ongkir untuk pembelian di atas Rp 150.000
                                    </p>
                                </div>

                                <!-- Checkout Button -->
                                <a href="{{ route('checkout.index') }}"
                                    class="block w-full py-3 px-4 bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-medium rounded-lg text-center hover:from-blue-700 hover:to-cyan-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 mb-4">
                                    Lanjut ke Pembayaran
                                </a>

                                <!-- Payment Methods -->
                                <div class="border-t border-gray-200 pt-4">
                                    <h3 class="text-sm font-medium text-gray-900 mb-3">Metode Pembayaran</h3>
                                    <div class="flex space-x-2">
                                        <div class="w-10 h-6 bg-blue-100 rounded"></div>
                                        <div class="w-10 h-6 bg-green-100 rounded"></div>
                                        <div class="w-10 h-6 bg-yellow-100 rounded"></div>
                                        <div class="w-10 h-6 bg-purple-100 rounded"></div>
                                    </div>
                                </div>

                                <!-- Security Info -->
                                <div class="mt-4 pt-4 border-t border-gray-200">
                                    <div class="flex items-center text-sm text-gray-600">
                                        <svg class="w-4 h-4 text-green-600 mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Transaksi aman & terenkripsi
                                    </div>
                                </div>
                            </div>

                            <!-- Need Help -->
                            <div class="mt-4 bg-gray-50 rounded-lg p-4">
                                <h3 class="text-sm font-medium text-gray-900 mb-2">Butuh Bantuan?</h3>
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    (021) 1234-5678
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Empty Cart -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <h3 class="text-xl font-medium text-gray-900 mb-2">Keranjang Belanja Kosong</h3>
                        <p class="text-gray-600 mb-6">Tambahkan produk ke keranjang untuk memulai belanja</p>
                        <a href="{{ route('products.index') }}"
                            class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700">
                            Mulai Belanja
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function updateQuantity(itemId, action) {
            const quantityInput = document.getElementById('quantity' + itemId);
            const form = document.getElementById('updateForm' + itemId);
            let quantity = parseInt(quantityInput.value);

            if (action === 'increase') {
                quantityInput.value = quantity + 1;
            } else if (action === 'decrease' && quantity > 1) {
                quantityInput.value = quantity - 1;
            }

            // Submit form using AJAX
            const formData = new FormData(form);

            fetch(form.action, {
                    method: 'PUT',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update subtotal and total on the page
                        const subtotalElement = document.querySelector(`[data-item="${itemId}"] .subtotal`);
                        if (subtotalElement) {
                            subtotalElement.textContent = 'Rp ' + data.subtotal;
                        }

                        // Update total (select all elements with class total-amount)
                        const totalElements = document.querySelectorAll('.total-amount');
                        totalElements.forEach(element => {
                            element.textContent = 'Rp ' + data.total;
                        });

                        // Show success message
                        showNotification('Jumlah produk berhasil diperbarui', 'success');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Terjadi kesalahan', 'error');
                });
        }

        function showNotification(message, type) {
            // Create notification element
            const notification = document.createElement('div');
            notification.className =
                `fixed top-4 right-4 z-50 px-4 py-3 rounded-lg shadow-lg ${type === 'success' ? 'bg-green-50 border-l-4 border-green-500 text-green-700' : 'bg-red-50 border-l-4 border-red-500 text-red-700'}`;
            notification.innerHTML = `
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 ${type === 'success' ? 'text-green-400' : 'text-red-400'}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${type === 'success' ? 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' : 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'}"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm">${message}</p>
                </div>
            </div>
        `;

            document.body.appendChild(notification);

            // Remove notification after 3 seconds
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
    </script>
@endpush
