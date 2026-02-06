@extends('layouts.dashboard')

@section('title', 'Buat Purchase Order - Admin')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Buat Purchase Order</h1>
                <p class="text-gray-600">Pesan obat dari distributor</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.pembelian.index') }}"
                    class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Create Order Form -->
        <form action="{{ route('admin.pembelian.store') }}" method="POST" id="purchaseOrderForm">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column - Order Info -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Distributor Selection -->
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pilih Distributor</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Distributor</label>
                                <select name="id_distributor" required
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Pilih Distributor</option>
                                    @foreach($distributor as $dist)
                                    <option value="{{ $dist->id }}">{{ $dist->nama_distributor }}</option>
                                    @endforeach
                                </select>
                            </div>

                            @if($distributor->isNotEmpty())
                            <div id="distributorContainer" class="grid grid-cols-1 md:grid-cols-2 gap-4 min-h-[140px]">
                                <!-- Distributors will be rendered here -->
                            </div>
                            
                            <!-- Pagination Controls -->
                            <div class="flex justify-between items-center mt-4">
                                <button type="button" id="prevDistBtn" onclick="prevDistributorPage()" 
                                        class="text-sm text-gray-600 hover:text-blue-600 disabled:opacity-50 disabled:cursor-not-allowed flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                    </svg>
                                    Sebelumnya
                                </button>
                                <span class="text-xs text-gray-500" id="distPageIndicator">1 / 1</span>
                                <button type="button" id="nextDistBtn" onclick="nextDistributorPage()" 
                                        class="text-sm text-gray-600 hover:text-blue-600 disabled:opacity-50 disabled:cursor-not-allowed flex items-center">
                                    Selanjutnya
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Items to Order -->
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-semibold text-gray-900">Obat yang Akan Dipesan</h3>
                        </div>

                        <!-- Items Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Obat</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Saat Ini</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Pesan</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Satuan</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="itemsContainer" class="bg-white divide-y divide-gray-200">
                                    <!-- Items will be added here dynamically -->
                                    <tr id="noItemsMessage">
                                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                            Belum ada item. Tambahkan item dari daftar obat stok rendah di samping atau klik "Tambah Item".
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot class="bg-gray-50">
                                    <tr>
                                        <td colspan="4" class="px-4 py-4 text-right text-sm font-semibold text-gray-900">Total</td>
                                        <td id="totalAmount" class="px-4 py-4 text-sm font-bold text-green-600">Rp 0</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Available Drugs & Order Summary -->
                <div class="space-y-6">
                    <!-- Available Drugs with Low Stock -->
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Stok Obat</h3>

                        <div class="space-y-3 max-h-96 overflow-y-auto">
                            @forelse($obat as $item)
                            <div class="border border-gray-200 rounded-lg p-3 hover:border-blue-500 cursor-pointer"
                                 onclick="addDrugToOrder({{ json_encode($item) }})">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-medium text-gray-900">{{ $item->nama_obat }}</h4>
                                    <span class="px-2 py-1 text-xs rounded-full {{ $item->stok < 10 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">Stok: {{ $item->stok }}</span>
                                </div>
                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>{{ $item->jenis->jenis ?? 'Umum' }}</span>
                                    <span>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-4 text-gray-500">
                                Tidak ada data obat
                            </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h3>

                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Jumlah Item:</span>
                                <span id="itemCount" class="font-semibold">0</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Quantity:</span>
                                <span id="totalQuantity" class="font-semibold">0</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Estimasi Total:</span>
                                <span id="summaryTotal" class="text-lg font-bold text-green-600">Rp 0</span>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                            <textarea name="notes" rows="3"
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Tambahkan catatan untuk pemesanan..."></textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-6">
                            <button type="submit"
                                    class="w-full py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-semibold rounded-lg hover:from-green-700 hover:to-emerald-700">
                                Buat Purchase Order
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        let items = [];
        let itemCounter = 0;
        
        // Distributor Pagination Logic
        const distributors = @json($distributor);
        let distPage = 0;
        const distPerPage = 2; // Show 2 at a time
        let selectedDistId = null;

        function initDistributors() {
            renderDistributors();
            updateDistControls();
        }

        function renderDistributors() {
            const container = document.getElementById('distributorContainer');
            if (!container) return;

            const start = distPage * distPerPage;
            const end = start + distPerPage;
            const pageItems = distributors.slice(start, end);
            
            let html = '';
            pageItems.forEach(dist => {
                const isSelected = selectedDistId == dist.id;
                const borderClass = isSelected ? 'border-blue-500 ring-1 ring-blue-500 bg-blue-50' : 'border-gray-200 hover:border-blue-300';
                
                html += `
                <div class="border ${borderClass} rounded-lg p-4 cursor-pointer transition-all duration-200"
                     onclick="selectDistributor(${dist.id})">
                    <div class="flex items-center justify-between mb-2">
                        <h4 class="font-semibold text-gray-900">${dist.nama_distributor}</h4>
                        <div class="text-sm text-gray-500">${dist.telepon}</div>
                    </div>
                    <p class="text-sm text-gray-600 truncate">${dist.alamat}</p>
                </div>
                `;
            });
            
            // Fill empty slots to maintain height if needed, but grid handles it well.
            container.innerHTML = html;
        }

        function updateDistControls() {
            const totalPages = Math.ceil(distributors.length / distPerPage);
            const current = distPage + 1;
            
            document.getElementById('distPageIndicator').textContent = `${current} / ${totalPages > 0 ? totalPages : 1}`;
            document.getElementById('prevDistBtn').disabled = distPage === 0;
            document.getElementById('nextDistBtn').disabled = distPage >= totalPages - 1;
        }

        function nextDistributorPage() {
            const totalPages = Math.ceil(distributors.length / distPerPage);
            if (distPage < totalPages - 1) {
                distPage++;
                renderDistributors();
                updateDistControls();
            }
        }

        function prevDistributorPage() {
            if (distPage > 0) {
                distPage--;
                renderDistributors();
                updateDistControls();
            }
        }

        function selectDistributor(id) {
            selectedDistId = id;
            document.querySelector('select[name="id_distributor"]').value = id;
            renderDistributors(); // Re-render to show selection highlight
        }

        function addDrugToOrder(drug) {
            // Remove no items message
            const noItemsMessage = document.getElementById('noItemsMessage');
            if (noItemsMessage) {
                noItemsMessage.remove();
            }

            const existingItem = items.find(item => item.id_obat === drug.id);

            if (existingItem) {
                existingItem.jumlah++;
                existingItem.subtotal = existingItem.jumlah * existingItem.harga;
            } else {
                itemCounter++;
                items.push({
                    id: itemCounter,
                    id_obat: drug.id,
                    nama_obat: drug.nama_obat,
                    stok_saat_ini: drug.stok,
                    jumlah: 10, // Default quantity
                    harga: Math.round(drug.harga_jual * 0.7), // 70% of selling price as estimated purchase price
                    subtotal: Math.round(drug.harga_jual * 0.7) * 10
                });
            }

            renderItems();
        }

        function addEmptyItem() {
            // Remove no items message
            const noItemsMessage = document.getElementById('noItemsMessage');
            if (noItemsMessage) {
                noItemsMessage.remove();
            }

            itemCounter++;
            items.push({
                id: itemCounter,
                id_obat: '',
                nama_obat: '',
                stok_saat_ini: 0,
                jumlah: 1,
                harga: 0,
                subtotal: 0
            });

            renderItems();
        }

        function removeItem(id) {
            items = items.filter(item => item.id !== id);
            if (items.length === 0) {
                addNoItemsMessage();
            }
            renderItems();
        }

        function updateItemQuantity(id, value) {
            const item = items.find(item => item.id === id);
            if (item) {
                item.jumlah = parseInt(value) || 1;
                item.subtotal = item.jumlah * item.harga;
                renderItems();
            }
        }

        function updateItemPrice(id, value) {
            const item = items.find(item => item.id === id);
            if (item) {
                item.harga = parseInt(value) || 0;
                item.subtotal = item.jumlah * item.harga;
                renderItems();
            }
        }

        function renderItems() {
            const container = document.getElementById('itemsContainer');
            let html = '';

            items.forEach(item => {
                html += `
                    <tr>
                        <td class="px-4 py-4">
                            <input type="hidden" name="items[${item.id}][id_obat]" value="${item.id_obat}">
                            <input type="text"
                                   value="${item.nama_obat}"
                                   placeholder="Nama obat"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"
                                   onchange="updateItemName(${item.id}, this.value)">
                        </td>
                        <td class="px-4 py-4">
                            <div class="text-sm text-gray-900">${item.stok_saat_ini}</div>
                        </td>
                        <td class="px-4 py-4">
                            <input type="number"
                                   name="items[${item.id}][jumlah]"
                                   value="${item.jumlah}"
                                   min="1"
                                   class="w-24 border border-gray-300 rounded-lg px-3 py-2 text-sm"
                                   onchange="updateItemQuantity(${item.id}, this.value)">
                        </td>
                        <td class="px-4 py-4">
                            <input type="number"
                                   name="items[${item.id}][harga]"
                                   value="${item.harga}"
                                   min="0"
                                   class="w-32 border border-gray-300 rounded-lg px-3 py-2 text-sm"
                                   onchange="updateItemPrice(${item.id}, this.value)">
                        </td>
                        <td class="px-4 py-4">
                            <div class="text-sm font-semibold text-green-600">Rp ${item.subtotal.toLocaleString('id-ID')}</div>
                        </td>
                        <td class="px-4 py-4">
                            <button type="button"
                                    onclick="removeItem(${item.id})"
                                    class="text-red-600 hover:text-red-900">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                `;
            });

            container.innerHTML = html;

            // Update totals
            updateTotals();
        }

        function updateItemName(id, value) {
            const item = items.find(item => item.id === id);
            if (item) {
                item.nama_obat = value;
            }
        }

        function updateTotals() {
            const totalAmount = items.reduce((sum, item) => sum + item.subtotal, 0);
            const totalQuantity = items.reduce((sum, item) => sum + item.jumlah, 0);

            document.getElementById('totalAmount').textContent = `Rp ${totalAmount.toLocaleString('id-ID')}`;
            document.getElementById('summaryTotal').textContent = `Rp ${totalAmount.toLocaleString('id-ID')}`;
            document.getElementById('itemCount').textContent = items.length;
            document.getElementById('totalQuantity').textContent = totalQuantity;
        }

        function addNoItemsMessage() {
            const container = document.getElementById('itemsContainer');
            container.innerHTML = `
                <tr id="noItemsMessage">
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                        Belum ada item. Tambahkan item dari daftar obat stok rendah di samping atau klik "Tambah Item".
                    </td>
                </tr>
            `;
        }

        // Form submission
        document.getElementById('purchaseOrderForm').addEventListener('submit', function(e) {
            if (items.length === 0) {
                e.preventDefault();
                alert('Tambahkan minimal 1 item untuk membuat purchase order.');
                return;
            }

            // Validate distributor
            const distributorSelect = this.querySelector('select[name="id_distributor"]');
            if (!distributorSelect.value) {
                e.preventDefault();
                alert('Pilih distributor terlebih dahulu.');
                distributorSelect.focus();
                return;
            }

            // Validate all items have nama_obat
            const invalidItems = items.filter(item => !item.nama_obat.trim());
            if (invalidItems.length > 0) {
                e.preventDefault();
                alert('Semua item harus memiliki nama obat.');
                return;
            }
        });

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            initDistributors();
        });
    </script>
@endsection
