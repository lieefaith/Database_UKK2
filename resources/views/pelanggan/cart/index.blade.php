@extends('layouts.front')

@section('title', 'Keranjang Belanja - Apotek Sehat')

@section('main')
    <div class="bg-white min-h-screen">
        <div class="container mx-auto px-6 lg:px-8 py-12">
            <div class="max-w-6xl mx-auto">
                <!-- Header -->
                <div class="mb-10">
                    <h1 class="text-3xl font-semibold text-stone-900 tracking-tight">Keranjang Belanja</h1>
                    <p class="mt-2 text-stone-600">Review pesanan Anda sebelum melanjutkan pembayaran</p>
                </div>

                @if ($cartItems->count() > 0)
                    <div class="lg:flex gap-10">
                        <!-- Cart Items -->
                        <div class="lg:w-2/3">
                            <!-- Desktop Header -->
                            <div class="hidden md:grid grid-cols-12 gap-4 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-stone-500 border-b border-stone-200">
                                <div class="col-span-5">Produk</div>
                                <div class="col-span-2 text-center">Harga</div>
                                <div class="col-span-3 text-center">Jumlah</div>
                                <div class="col-span-2 text-right">Subtotal</div>
                            </div>

                            <!-- Cart Items List -->
                            <div class="divide-y divide-stone-200">
                                @foreach ($cartItems as $item)
                                    <div class="py-6 group" data-item="{{ $item->id }}">
                                        <div class="md:grid md:grid-cols-12 gap-5 items-center">
                                            <!-- Product Info -->
                                            <div class="col-span-5 mb-4 md:mb-0">
                                                <div class="flex items-center">
                                                    <div class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0 bg-stone-100 border border-stone-200">
                                                        <img src="{{ $item->obat->foto1 ? asset('storage/' . $item->obat->foto1) : 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80' }}"
                                                            alt="{{ $item->obat->nama_obat }}"
                                                            class="w-full h-full object-cover">
                                                    </div>
                                                    <div class="ml-4">
                                                        <h3 class="font-medium text-stone-900 group-hover:text-stone-600 transition-colors">
                                                            {{ $item->obat->nama_obat }}
                                                        </h3>
                                                        <p class="text-sm text-stone-500 mt-1">{{ $item->obat->jenis->jenis ?? 'Obat' }}</p>
                                                        
                                                        <!-- Stock Status -->
                                                        <div class="mt-2">
                                                            @if ($item->obat->stok > 10)
                                                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-green-50 text-green-700 border border-green-200">
                                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                                    </svg>
                                                                    Tersedia ({{ $item->obat->stok }})
                                                                </span>
                                                            @elseif($item->obat->stok > 0)
                                                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                                    </svg>
                                                                    Stok terbatas
                                                                </span>
                                                            @else
                                                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">
                                                                    Stok habis
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Price -->
                                            <div class="col-span-2 mb-4 md:mb-0">
                                                <div class="md:hidden text-sm text-stone-500 mb-1">Harga</div>
                                                <div class="text-stone-900 font-medium">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                                            </div>

                                            <!-- Quantity Controls -->
                                            <div class="col-span-3 mb-4 md:mb-0">
                                                <div class="md:hidden text-sm text-stone-500 mb-2">Jumlah</div>
                                                <div class="flex items-center justify-center">
                                                    <form action="{{ route('cart.update', $item->id) }}" method="POST"
    class="flex items-center border border-stone-300 rounded-lg overflow-hidden"
    id="updateForm{{ $item->id }}">
    @csrf
    @method('PUT')

    <button type="button"
        onclick="updateQuantity('{{ $item->id }}', 'decrease')"
        class="minus-btn w-9 h-9 flex items-center justify-center hover:bg-stone-50 transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
        <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
        </svg>
    </button>

    <input type="number" name="jumlah"
        value="{{ $item->jumlah_order }}" min="1"
        max="{{ $item->obat->stok }}"
        class="w-14 h-9 text-center border-x border-stone-300 focus:outline-none focus:ring-2 focus:ring-stone-900 text-sm font-medium"
        id="quantity{{ $item->id }}"
        onchange="updateQuantity('{{ $item->id }}', 'input')">

    <button type="button"
        onclick="updateQuantity('{{ $item->id }}', 'increase')"
        class="plus-btn w-9 h-9 flex items-center justify-center hover:bg-stone-50 transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
        <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
    </button>
</form>
                                                </div>
                                            </div>

                                            <!-- Subtotal & Remove -->
                                            <div class="col-span-2">
                                                <div class="flex items-center justify-between md:justify-end">
                                                    <div class="text-right">
                                                        <div class="md:hidden text-sm text-stone-500 mb-1">Subtotal</div>
                                                        <div class="text-lg font-semibold text-stone-900 subtotal">
                                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                                        </div>
                                                    </div>
                                                    <form action="{{ route('cart.destroy', $item->id) }}" method="POST"
                                                        onsubmit="return confirm('Hapus produk ini dari keranjang?')"
                                                        class="ml-3">
                                                        @csrf @method('DELETE')
                                                        <button type="submit"
                                                            class="p-2 text-stone-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Continue Shopping -->
                            <div class="mt-8">
                                <a href="{{ route('products.index') }}"
                                    class="inline-flex items-center text-sm font-medium text-stone-700 hover:text-stone-900 transition-colors">
                                    <svg class="w-4 h-4 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                    </svg>
                                    Lanjutkan Belanja
                                </a>
                            </div>
                        </div>

                        <!-- Order Summary -->
                        <div class="lg:w-1/3 mt-10 lg:mt-0">
                            <div class="bg-stone-50 rounded-2xl border border-stone-200 p-6 sticky top-24">
                                <h2 class="text-lg font-semibold text-stone-900 mb-6">Ringkasan Pesanan</h2>

                                <!-- Summary Details -->
                                <div class="space-y-4 mb-6">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-stone-600">Subtotal ({{ $cartItems->sum('jumlah_order') }} item)</span>
                                        <span class="font-medium text-stone-900 total-amount">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-stone-600">Ongkos Kirim</span>
                                        <span class="font-medium text-stone-500">Dihitung nanti</span>
                                    </div>
                                    <div class="border-t border-stone-200 pt-4">
                                        <div class="flex justify-between items-center">
                                            <span class="text-base font-semibold text-stone-900">Total</span>
                                            <span class="text-2xl font-bold text-stone-900 total-amount">
                                                Rp {{ number_format($total, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Free Shipping Info -->
                                <div class="mb-6 p-4 bg-white rounded-xl border border-stone-200">
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-green-600 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-stone-900">Gratis Ongkos Kirim</p>
                                            @if ($total >= 150000)
                                                <p class="text-xs text-green-600 mt-1">✓ Pesanan Anda memenuhi syarat gratis ongkir!</p>
                                            @else
                                                <p class="text-xs text-stone-600 mt-1">
                                                    Tambah belanja Rp {{ number_format(150000 - $total, 0, ',', '.') }} untuk gratis ongkir
                                                </p>
                                                <!-- Progress Bar -->
                                                <div class="mt-2 w-full h-1.5 bg-stone-200 rounded-full overflow-hidden">
                                                    <div class="h-full bg-green-500 rounded-full transition-all duration-500"
                                                        style="width: {{ ($total / 150000) * 100 }}%"></div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Checkout Button -->
                                <a href="{{ route('checkout.index') }}"
                                    class="block w-full py-3 px-4 bg-stone-900 text-white text-sm font-medium rounded-xl text-center hover:bg-stone-800 transition-colors mb-4">
                                    Lanjut ke Pembayaran
                                </a>

                                <!-- Payment Methods -->
                                <div class="border-t border-stone-200 pt-5">
                                    <p class="text-xs text-stone-500 mb-3">Metode Pembayaran Tersedia:</p>
                                    <div class="flex flex-wrap gap-2">
                                        <span class="px-2.5 py-1.5 bg-white border border-stone-200 rounded-md text-xs text-stone-700">Transfer Bank</span>
                                        <span class="px-2.5 py-1.5 bg-white border border-stone-200 rounded-md text-xs text-stone-700">E-Wallet</span>
                                        <span class="px-2.5 py-1.5 bg-white border border-stone-200 rounded-md text-xs text-stone-700">COD</span>
                                    </div>
                                </div>

                                <!-- Security Badge -->
                                <div class="mt-5 pt-4 border-t border-stone-200 flex items-center justify-center text-xs text-stone-500">
                                    <svg class="w-4 h-4 text-green-600 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                    Transaksi aman & terenkripsi
                                </div>
                            </div>

                            <!-- Help Card -->
                            <div class="mt-4 p-4 bg-white rounded-xl border border-stone-200">
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-stone-400 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                    <div>
                                        <h3 class="text-sm font-medium text-stone-900">Butuh Bantuan?</h3>
                                        <p class="text-xs text-stone-600 mt-0.5">Hubungi kami di (021) 1234-5678</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Empty Cart -->
                    <div class="bg-stone-50 rounded-2xl border border-stone-200 p-12 text-center">
                        <div class="w-20 h-20 bg-stone-200 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-stone-900 mb-2">Keranjang Belanja Kosong</h3>
                        <p class="text-stone-600 mb-6 max-w-sm mx-auto">Mulai belanja produk kesehatan favorit Anda dan tambahkan ke keranjang</p>
                        <a href="{{ route('products.index') }}"
                            class="inline-flex items-center px-6 py-3 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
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

    let quantity = parseInt(quantityInput.value) || 1;
    const max = parseInt(quantityInput.max) || 999999;

    if (action === 'increase' && quantity < max) {
        quantity++;
    }

    if (action === 'decrease' && quantity > 1) {
        quantity--;
    }

    if (action === 'input') {
        if (quantity < 1) quantity = 1;
        if (quantity > max) quantity = max;
    }

    quantityInput.value = quantity;

    fetch(form.action, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            _method: 'PUT',
            jumlah: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {

            // Update subtotal
            const subtotalElement = document.querySelector(`[data-item="${itemId}"] .subtotal`);
            if (subtotalElement) {
                subtotalElement.textContent = 'Rp ' + data.subtotal;
            }

            // Update total
            document.querySelectorAll('.total-amount').forEach(el => {
                el.textContent = 'Rp ' + data.total;
            });

            // Update tombol disable
            const minusBtn = form.querySelector('.minus-btn');
            const plusBtn = form.querySelector('.plus-btn');

            minusBtn.disabled = quantity <= 1;
            plusBtn.disabled = quantity >= max;
        }
    })
    .catch(error => {
        console.error(error);
        alert('Terjadi kesalahan');
    });
}
</script>
@endpush