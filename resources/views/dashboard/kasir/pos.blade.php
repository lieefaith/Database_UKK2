@extends('layouts.dashboard')

@section('title', 'Point of Sale - Kasir')

@section('content')
    <div class="h-screen bg-gray-50">
        <div class="h-full flex flex-col">
            <!-- Header -->
            <div class="bg-white border-b border-gray-200 p-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Point of Sale</h1>
                        <p class="text-gray-600">Kasir cepat dan mudah</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <div id="liveDate" class="text-sm text-gray-600"></div>
                            <div id="liveClock" class="text-lg font-semibold text-gray-900"></div>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
                            K
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 flex overflow-hidden">
                <!-- Left Panel - Products -->
                <div class="w-2/3 flex flex-col border-r border-gray-200">
                    <!-- Search Bar -->
                    <div class="bg-white p-4 border-b border-gray-200">
                        <div class="relative">
                            <input type="text" id="searchObat"
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-lg"
                                placeholder="Cari obat...">
                            <svg class="absolute left-3 top-3.5 h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    <div class="flex-1 overflow-y-auto p-4 bg-gray-50">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($obat as $item)
                            <div class="product-card bg-white rounded-lg border border-gray-200 p-4 hover:shadow-md transition-shadow cursor-pointer"
                                 data-id="{{ $item->id }}"
                                 onclick="addToCart({{ $item->id }}, '{{ $item->nama_obat }}', {{ $item->harga_jual }}, {{ $item->stok }})">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-gray-900">{{ $item->nama_obat }}</h3>
                                        <p class="text-sm text-gray-600 mt-1">{{ $item->jenis->jenis ?? 'Generic' }}</p>
                                        <div class="flex items-center justify-between mt-3">
                                            <span class="text-lg font-bold text-green-600">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</span>
                                            <span class="stock-display text-sm px-2 py-1 rounded-full {{ $item->stok > 10 ? 'bg-green-100 text-green-800' : ($item->stok > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}" 
                                                  data-id="{{ $item->id }}">
                                                Stok: {{ $item->stok }}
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
                <div class="w-1/3 flex flex-col bg-white">
                    <!-- Cart Header -->
                    <div class="p-4 border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900">Keranjang</h2>
                        <div class="flex items-center mt-2">
                            <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span id="cartCount" class="text-gray-600">0 item</span>
                        </div>
                    </div>

                    <!-- Cart Items -->
                    <div id="cartItems" class="flex-1 overflow-y-auto p-4">
                        <!-- Items will be added here dynamically -->
                        <div id="emptyCart" class="text-center py-12 text-gray-500">
                            <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <p class="mt-4">Keranjang kosong</p>
                            <p class="text-sm">Tambahkan obat dari panel kiri</p>
                        </div>
                    </div>

                    <!-- Cart Summary -->
                    <div class="border-t border-gray-200 p-4 space-y-4">
                        <!-- Subtotal -->
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span id="subtotal" class="font-semibold">Rp 0</span>
                        </div>

                        <!-- Discount -->
                        <div class="flex justify-between">
                            <span class="text-gray-600">Diskon</span>
                            <span id="discount" class="font-semibold text-green-600">Rp 0</span>
                        </div>

                        <!-- Tax -->
                        <div class="flex justify-between">
                            <span class="text-gray-600">PPN (10%)</span>
                            <span id="tax" class="font-semibold">Rp 0</span>
                        </div>

                        <!-- Total -->
                        <div class="flex justify-between text-lg font-bold border-t border-gray-200 pt-4">
                            <span>Total</span>
                            <span id="total" class="text-green-600">Rp 0</span>
                        </div>

                        <!-- Payment Method -->
                        <div class="pt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                            <select id="paymentMethod" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                @foreach($metodeBayar as $method)
                                <option value="{{ $method->id }}">{{ $method->metode_pembayaran }} - {{ $method->tempat_bayar }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Action Buttons -->
                        <div class="pt-4 space-y-3">
                            <button id="processPayment"
                                    class="w-full py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-semibold rounded-lg hover:from-green-700 hover:to-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed"
                                    disabled>
                                Proses Pembayaran
                            </button>
                            <button onclick="clearCart()"
                                    class="w-full py-3 border border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50">
                                Kosongkan Keranjang
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Receipt Modal -->
    <!-- Receipt Modal -->
    <div id="receiptModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden z-50">
        <!-- Increased width and height to accommodate the full receipt -->
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl h-[90vh] flex flex-col overflow-hidden relative">
            
            <!-- Close button (X) -->
            <button onclick="closeReceiptModal()" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div class="flex-1 bg-gray-50 p-4 overflow-hidden">
                <iframe id="receiptFrame" class="w-full h-full border-0 rounded-lg"></iframe>
            </div>
            
            <!-- Optional: Footer actions if needed outside iframe, but receipt usually has its own keys -->
            <!-- We rely on receipt's internal buttons, but we need 'close' functionality to reset -->
        </div>
    </div>

    <style>
        #cartItems::-webkit-scrollbar {
            width: 6px;
        }

        #cartItems::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        #cartItems::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        #cartItems::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>

    <script>
        let cart = [];

        function addToCart(id, name, price, stock) {
            if (stock <= 0) {
                alert('Stok obat habis!');
                return;
            }

            const existingItem = cart.find(item => item.id === id);

            if (existingItem) {
                if (existingItem.quantity >= stock) {
                    alert('Stok tidak mencukupi!');
                    return;
                }
                existingItem.quantity++;
                existingItem.subtotal = existingItem.quantity * price;
            } else {
                cart.push({
                    id: id,
                    name: name,
                    price: price,
                    quantity: 1,
                    subtotal: price
                });
            }

            updateCartDisplay();
        }

        function updateCartDisplay() {
            const cartItemsContainer = document.getElementById('cartItems');
            const emptyCart = document.getElementById('emptyCart');
            const cartCount = document.getElementById('cartCount');
            const processButton = document.getElementById('processPayment');
            
            let subtotal = 0;

            if (cart.length === 0) {
                if (emptyCart) emptyCart.classList.remove('hidden');
                cartItemsContainer.innerHTML = '<div id="emptyCart" class="text-center py-12 text-gray-500">' + (emptyCart ? emptyCart.innerHTML : 'Keranjang kosong') + '</div>';
                if (cartCount) cartCount.textContent = '0 item';
                if (processButton) processButton.disabled = true;
            } else {
                if (emptyCart) emptyCart.classList.add('hidden');
                let html = '';

                cart.forEach((item, index) => {
                    html += `
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg mb-2">
                            <div class="flex-1">
                                <div class="font-medium text-gray-900">${item.name}</div>
                                <div class="text-sm text-gray-600">Rp ${item.price.toLocaleString('id-ID')}</div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <button onclick="updateQuantity(${index}, -1)" class="w-8 h-8 flex items-center justify-center border border-gray-300 rounded-lg hover:bg-gray-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                    </svg>
                                </button>
                                <span class="font-semibold">${item.quantity}</span>
                                <button onclick="updateQuantity(${index}, 1)" class="w-8 h-8 flex items-center justify-center border border-gray-300 rounded-lg hover:bg-gray-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                </button>
                                <div class="text-right">
                                    <div class="font-semibold text-green-600">Rp ${item.subtotal.toLocaleString('id-ID')}</div>
                                </div>
                            </div>
                        </div>
                    `;
                    subtotal += item.subtotal;
                });

                cartItemsContainer.innerHTML = html;
                cartCount.textContent = `${cart.length} item`;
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
            }
        }

        document.getElementById('processPayment').addEventListener('click', function() {
            const paymentMethod = document.getElementById('paymentMethod').value;
            const total = parseFloat(document.getElementById('total').textContent.replace(/[^\d]/g, ''));

            const payload = {
                items: cart.map(item => ({
                    id: item.id,
                    quantity: item.quantity
                })),
                id_metode_pembayaran: paymentMethod,
                total: total
            };

            fetch('{{ route("kasir.pos.process") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const iframe = document.getElementById('receiptFrame');
                    // Write the HTML to the iframe document
                    const doc = iframe.contentWindow.document;
                    doc.open();
                    doc.write(data.receipt_html);
                    doc.close();

                    // Update stock display logic
                    if (data.updated_stocks) {
                        for (const [id, newStock] of Object.entries(data.updated_stocks)) {
                            // Find the stock element (this depends on your HTML structure)
                            // We need to add IDs or data-attributes to the product cards to make this easier
                            // Since we didn't add IDs, we have to iterate or re-fetch. 
                            // BUT, let's try to update the 'onclick' attribute and visual display if possible. 
                            // For a robust solution without reloading, we should have unique IDs on stock elements.
                            
                            // Let's assume we can reload or we just update what we can. 
                            // Actually, let's reload the page content via AJAX or just refresh for simplicity if complex.
                            // User asked for "without refresh".
                            
                            // Strategy: Add data-id to product card and stock span
                            const stockSpan = document.querySelector(`.stock-display[data-id="${id}"]`);
                            const card = document.querySelector(`.product-card[data-id="${id}"]`);
                            
                            if (stockSpan) {
                                stockSpan.textContent = `Stok: ${newStock}`;
                                // Update color based on new stock
                                stockSpan.className = `stock-display text-sm px-2 py-1 rounded-full ${newStock > 10 ? 'bg-green-100 text-green-800' : (newStock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')}`;
                                stockSpan.setAttribute('data-id', id); // Ensure it keeps the ID
                            }

                            if (card) {
                                // Update the onclick event to have new stock value
                                // Regex to replace the last argument (stock)
                                const oldOnclick = card.getAttribute('onclick');
                                // onclick="addToCart(1, 'Obat', 1000, 50)" -> replace 50 with newStock
                                // simplistic regex: find last number before closing bracket
                                const newOnclick = oldOnclick.replace(/,\s*\d+\s*\)$/, `, ${newStock})`);
                                card.setAttribute('onclick', newOnclick);
                            }
                        }
                    }

                    cart = [];
                    updateCartDisplay();
                    document.getElementById('receiptModal').classList.remove('hidden');
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                alert('Terjadi kesalahan: ' + error.message);
            });
        });

        function printReceipt() {
            window.print();
        }

        function closeReceiptModal() {
            document.getElementById('receiptModal').classList.add('hidden');
            // Reset iframe
            const iframe = document.getElementById('receiptFrame');
            iframe.contentWindow.document.open();
            iframe.contentWindow.document.write('');
            iframe.contentWindow.document.close();
        }

        // Search functionality
        document.getElementById('searchObat').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const productCards = document.querySelectorAll('.product-card');

            productCards.forEach(card => {
                const name = card.querySelector('h3').textContent.toLowerCase();
                if (name.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Live Clock
        function updateClock() {
            const now = new Date();
            
            // Format date: "Senin, 28 Januari 2026"
            const options = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
            const dateStr = now.toLocaleDateString('id-ID', options);
            
            // Format time: "10:18"
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const timeStr = `${hours}:${minutes}`;
            
            document.getElementById('liveDate').textContent = dateStr;
            document.getElementById('liveClock').textContent = timeStr;
        }

        // Update clock immediately and then every second
        updateClock();
        setInterval(updateClock, 1000);
    </script>
@endsection
