@extends('layouts.dashboard')

@section('title', 'Kasir Express - Apotekita')

@section('content')
    <div class="h-screen bg-stone-50">
        <div class="h-full flex flex-col">
            <!-- Header -->
            <div class="bg-white border-b border-stone-200 p-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Kasir Express</h1>
                        <p class="mt-1 text-stone-600 text-sm">Transaksi cepat dan mudah untuk Apotekita</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <div id="liveDate" class="text-xs text-stone-500"></div>
                            <div id="liveClock" class="text-lg font-semibold text-stone-900"></div>
                        </div>
                        <div
                            class="w-10 h-10 bg-stone-200 rounded-full flex items-center justify-center text-stone-700 font-semibold">
                            {{ strtoupper(substr(Auth::user()->name ?? 'K', 0, 1)) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 flex overflow-hidden">
                <!-- Left Panel - Products -->
                <div class="w-2/3 flex flex-col border-r border-stone-200">
                    <!-- Search Bar -->
                    <div class="bg-white p-4 border-b border-stone-200">
                        <div class="relative">
                            <input type="text" id="searchObat"
                                class="w-full pl-10 pr-4 py-3 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all text-sm"
                                placeholder="Cari obat...">
                            <svg class="absolute left-3.5 top-3.5 h-5 w-5 text-stone-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    <div class="flex-1 overflow-y-auto p-4 bg-stone-50">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($obat as $item)
                                                    <div class="product-card group bg-white rounded-xl border border-stone-200 p-4 hover:border-stone-400 hover:shadow-sm transition-all duration-200 cursor-pointer"
                                                        data-id="{{ $item->id }}"
                                                        onclick="addToCart({{ $item->id }}, '{{ addslashes($item->nama_obat) }}', {{ $item->harga_jual }}, {{ $item->stok }})">
                                                        <div class="flex items-start justify-between">
                                                            <div class="flex-1">
                                                                <h3 class="font-medium text-stone-900 group-hover:text-stone-700 transition-colors">
                                                                    {{ $item->nama_obat }}</h3>
                                                                <p class="text-xs text-stone-500 mt-1">{{ $item->jenis->jenis ?? 'Generic' }}</p>
                                                                <div class="flex items-center justify-between mt-3">
                                                                    <span class="text-base font-semibold text-stone-900">Rp
                                                                        {{ number_format($item->harga_jual, 0, ',', '.') }}</span>
                                                                    <span class="stock-display inline-flex items-center gap-1 text-xs font-semibold px-2 py-1 rounded-md {{ 
                                $item->stok > 10 ? 'text-emerald-700' :
                                    ($item->stok > 0 ? 'text-amber-700' :
                                        'text-rose-700') }}" data-id="{{ $item->id }}">
                                                                        @if($item->stok > 0)
                                                                            <span
                                                                                class="w-1.5 h-1.5 rounded-full {{ $item->stok > 10 ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                                                            {{ $item->stok }}
                                                                        @else
                                                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                                            0
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Right Panel - Cart -->
                <div class="w-1/3 flex flex-col bg-white border-l border-stone-200">
                    <!-- Cart Header -->
                    <div class="p-4 border-b border-stone-200">
                        <h2 class="text-lg font-semibold text-stone-900">Keranjang</h2>
                        <div class="flex items-center mt-2">
                            <svg class="w-5 h-5 text-stone-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span id="cartCount" class="text-sm text-stone-600">0 item</span>
                        </div>
                    </div>

                    <!-- Cart Items -->
                    <div id="cartItems" class="flex-1 overflow-y-auto p-4">
                        <!-- Items will be added here dynamically -->
                        <div id="emptyCart" class="text-center py-12 text-stone-500">
                            <svg class="w-16 h-16 mx-auto text-stone-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <p class="mt-4 text-stone-700 font-medium">Keranjang kosong</p>
                            <p class="text-xs">Pilih obat dari panel kiri</p>
                        </div>
                    </div>

                    <!-- Cart Summary -->
                    <div class="border-t border-stone-200 p-4 space-y-4">
                        <!-- Subtotal -->
                        <div class="flex justify-between text-sm">
                            <span class="text-stone-600">Subtotal</span>
                            <span id="subtotal" class="font-medium text-stone-900">Rp 0</span>
                        </div>

                        <!-- Discount -->
                        <div class="flex justify-between text-sm">
                            <span class="text-stone-600">Diskon</span>
                            <span id="discount" class="font-medium text-emerald-600">Rp 0</span>
                        </div>

                        <!-- Tax -->
                        <div class="flex justify-between text-sm">
                            <span class="text-stone-600">PPN (10%)</span>
                            <span id="tax" class="font-medium text-stone-900">Rp 0</span>
                        </div>

                        <!-- Total -->
                        <div class="flex justify-between text-base font-semibold border-t border-stone-200 pt-4">
                            <span class="text-stone-900">Total</span>
                            <span id="total" class="text-stone-900">Rp 0</span>
                        </div>

                        <!-- Payment Method -->
                        <div class="pt-2">
                            <label class="block text-xs font-semibold uppercase tracking-wide text-stone-500 mb-2">Metode
                                Pembayaran</label>
                            <div class="relative">
                                <select id="paymentMethod"
                                    class="w-full px-4 py-2.5 border border-stone-300 rounded-xl text-stone-900 appearance-none focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all bg-white cursor-pointer text-sm">
                                    @foreach($metodeBayar as $method)
                                        <option value="{{ $method->id }}">{{ $method->metode_pembayaran }} -
                                            {{ $method->tempat_bayar }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="pt-4 space-y-3">
                            <button id="processPayment"
                                class="w-full py-3 px-4 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                                Proses Pembayaran
                            </button>
                            <button onclick="clearCart()"
                                class="w-full py-3 px-4 border border-stone-300 text-stone-700 text-sm font-medium rounded-xl hover:bg-stone-50 hover:text-stone-900 transition-all duration-200">
                                Kosongkan Keranjang
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Receipt Modal -->
    <div id="receiptModal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-stone-900/50" id="modalBackdrop"></div>

        <!-- Modal Panel -->
        <div class="fixed inset-0 z-10 flex items-center justify-center p-4">
            <div
                class="bg-white rounded-2xl border border-stone-200 shadow-xl w-full max-w-2xl h-[90vh] flex flex-col overflow-hidden">

                <!-- Header -->
                <div class="px-6 py-4 border-b border-stone-200 bg-stone-50 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-stone-900">Struk Pembayaran</h3>
                    <button onclick="closeReceiptModal()"
                        class="p-2 text-stone-400 hover:text-stone-600 hover:bg-stone-100 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Receipt Content -->
                <div class="flex-1 bg-stone-50 p-4 overflow-hidden">
                    <iframe id="receiptFrame" class="w-full h-full border-0 rounded-xl"></iframe>
                </div>
            </div>
        </div>
    </div>

    <style>
        #cartItems::-webkit-scrollbar {
            width: 6px;
        }

        #cartItems::-webkit-scrollbar-track {
            background: #f5f5f4;
        }

        #cartItems::-webkit-scrollbar-thumb {
            background: #d6d3d1;
            border-radius: 3px;
        }

        #cartItems::-webkit-scrollbar-thumb:hover {
            background: #a8a29e;
        }
    </style>

    <script>
        let cart = [];

        function addToCart(id, name, price, stock) {
            if (stock <= 0) {
                showNotification('Stok obat habis!', 'error');
                return;
            }

            const existingItem = cart.find(item => item.id === id);

            if (existingItem) {
                if (existingItem.quantity >= stock) {
                    showNotification('Stok tidak mencukupi!', 'error');
                    return;
                }
                existingItem.quantity++;
                existingItem.subtotal = existingItem.quantity * price;
            } else {
                cart.push({ id, name, price, quantity: 1, subtotal: price });
            }

            updateCartDisplay();
            showNotification(`${name} ditambahkan ke keranjang`, 'success');
        }

        function updateCartDisplay() {
            const cartItemsContainer = document.getElementById('cartItems');
            const emptyCart = document.getElementById('emptyCart');
            const cartCount = document.getElementById('cartCount');
            const processButton = document.getElementById('processPayment');

            let subtotal = 0;

            if (cart.length === 0) {
                if (emptyCart) emptyCart.classList.remove('hidden');
                cartItemsContainer.innerHTML = `<div id="emptyCart" class="text-center py-12 text-stone-500">
                        <svg class="w-16 h-16 mx-auto text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <p class="mt-4 text-stone-700 font-medium">Keranjang kosong</p>
                        <p class="text-xs">Pilih obat dari panel kiri</p>
                    </div>`;
                if (cartCount) cartCount.textContent = '0 item';
                if (processButton) processButton.disabled = true;
            } else {
                if (emptyCart) emptyCart.classList.add('hidden');
                let html = '';

                cart.forEach((item, index) => {
                    html += `
                            <div class="flex items-center justify-between p-3 bg-stone-50 rounded-xl mb-2 border border-stone-200">
                                <div class="flex-1">
                                    <div class="font-medium text-stone-900 text-sm">${item.name}</div>
                                    <div class="text-xs text-stone-500">Rp ${item.price.toLocaleString('id-ID')}</div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <button onclick="updateQuantity(${index}, -1)" class="w-7 h-7 flex items-center justify-center border border-stone-300 rounded-lg hover:bg-stone-100 transition-colors">
                                        <svg class="w-3.5 h-3.5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                        </svg>
                                    </button>
                                    <span class="font-medium text-stone-900 text-sm">${item.quantity}</span>
                                    <button onclick="updateQuantity(${index}, 1)" class="w-7 h-7 flex items-center justify-center border border-stone-300 rounded-lg hover:bg-stone-100 transition-colors">
                                        <svg class="w-3.5 h-3.5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                    </button>
                                    <div class="text-right">
                                        <div class="font-semibold text-stone-900 text-sm">Rp ${item.subtotal.toLocaleString('id-ID')}</div>
                                    </div>
                                </div>
                            </div>
                        `;
                    subtotal += item.subtotal;
                });

                cartItemsContainer.innerHTML = html;
                cartCount.textContent = `${cart.reduce((sum, item) => sum + item.quantity, 0)} item`;
                processButton.disabled = false;
            }

            updateSummary(subtotal);
        }

        function updateQuantity(index, change) {
            const item = cart[index];
            const newQuantity = item.quantity + change;

            if (newQuantity < 1) {
                cart.splice(index, 1);
            } else {
                item.quantity = newQuantity;
                item.subtotal = newQuantity * item.price;
            }

            updateCartDisplay();
        }

        function updateSummary(subtotal) {
            const discount = 0;
            const tax = subtotal * 0.1;
            const total = subtotal + tax - discount;

            document.getElementById('subtotal').textContent = `Rp ${subtotal.toLocaleString('id-ID')}`;
            document.getElementById('tax').textContent = `Rp ${tax.toLocaleString('id-ID')}`;
            document.getElementById('total').textContent = `Rp ${total.toLocaleString('id-ID')}`;
        }

        function clearCart() {
            if (cart.length > 0 && confirm('Yakin ingin mengosongkan keranjang?')) {
                cart = [];
                updateCartDisplay();
                showNotification('Keranjang dikosongkan', 'success');
            }
        }

        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 px-4 py-3 rounded-xl shadow-lg backdrop-blur-sm ${type === 'success' ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white'
                }`;
            notification.innerHTML = `<p class="text-sm font-medium">${message}</p>`;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transition = 'opacity 0.3s';
                setTimeout(() => notification.remove(), 300);
            }, 2500);
        }

        document.getElementById('processPayment').addEventListener('click', async function () {
            const paymentMethod = document.getElementById('paymentMethod').value;
            const total = parseFloat(document.getElementById('total').textContent.replace(/[^\d]/g, ''));

            const payload = {
                items: cart.map(item => ({ id: item.id, quantity: item.quantity })),
                id_metode_pembayaran: paymentMethod,
                total: total
            };

            // Show loading state
            const btn = this;
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="flex items-center justify-center gap-2"><svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Memproses...</span>';

            try {
                const response = await fetch('{{ route("kasir.pos.process") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (data.success) {
                    // Show receipt in modal
                    const iframe = document.getElementById('receiptFrame');
                    const doc = iframe.contentWindow.document;
                    doc.open();
                    doc.write(data.receipt_html);
                    doc.close();

                    // Update stock display
                    if (data.updated_stocks) {
                        for (const [id, newStock] of Object.entries(data.updated_stocks)) {
                            const stockSpan = document.querySelector(`.stock-display[data-id="${id}"]`);
                            const card = document.querySelector(`.product-card[data-id="${id}"]`);

                            if (stockSpan) {
                                stockSpan.textContent = newStock > 10 ? '✓ Tersedia' : (newStock > 0 ? '⚡ ' + newStock : '✕ Habis');
                                stockSpan.className = `stock-display text-xs px-2 py-1 rounded-lg ${newStock > 10 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : (newStock > 0 ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200')}`;
                            }

                            if (card) {
                                const oldOnclick = card.getAttribute('onclick');
                                const newOnclick = oldOnclick.replace(/,\s*\d+\s*\)$/, `, ${newStock})`);
                                card.setAttribute('onclick', newOnclick);
                            }
                        }
                    }

                    cart = [];
                    updateCartDisplay();
                    document.getElementById('receiptModal').classList.remove('hidden');
                    showNotification('Pembayaran berhasil!', 'success');
                } else {
                    showNotification('Error: ' + data.message, 'error');
                }
            } catch (error) {
                showNotification('Terjadi kesalahan: ' + error.message, 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        });

        function closeReceiptModal() {
            document.getElementById('receiptModal').classList.add('hidden');
            const iframe = document.getElementById('receiptFrame');
            iframe.contentWindow.document.open();
            iframe.contentWindow.document.write('');
            iframe.contentWindow.document.close();
        }

        // Close modal on backdrop click
        document.getElementById('modalBackdrop')?.addEventListener('click', closeReceiptModal);

        // Search functionality
        document.getElementById('searchObat').addEventListener('input', function (e) {
            const searchTerm = e.target.value.toLowerCase();
            const productCards = document.querySelectorAll('.product-card');

            productCards.forEach(card => {
                const name = card.querySelector('h3').textContent.toLowerCase();
                card.style.display = name.includes(searchTerm) ? 'block' : 'none';
            });
        });

        // Live Clock
        function updateClock() {
            const now = new Date();
            const options = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
            const dateStr = now.toLocaleDateString('id-ID', options);
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');

            document.getElementById('liveDate').textContent = dateStr;
            document.getElementById('liveClock').textContent = `${hours}:${minutes}`;
        }

        updateClock();
        setInterval(updateClock, 1000);
    </script>
@endsection