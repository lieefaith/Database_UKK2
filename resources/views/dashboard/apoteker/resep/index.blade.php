@extends('layouts.dashboard')

@section('title', 'Verifikasi Resep - Apoteker')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-stone-200">
            <div>
                <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Verifikasi Resep</h1>
                <p class="mt-1 text-stone-600 text-sm">Verifikasi resep dari pelanggan Apotekita</p>
            </div>
            <div class="flex items-center gap-2 text-sm">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                <span class="text-stone-600">Menunggu: <strong class="text-stone-900">{{ $resep->count() }}</strong></span>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-stone-200 p-4">
                <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Total Resep</div>
                <div class="text-2xl font-bold text-stone-900 mt-1">{{ $totalResep ?? 0 }}</div>
            </div>
            <div class="bg-white rounded-xl border border-stone-200 p-4">
                <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Menunggu</div>
                <div class="text-2xl font-bold text-amber-600 mt-1">{{ $menungguResep ?? 0 }}</div>
            </div>
            <div class="bg-white rounded-xl border border-stone-200 p-4">
                <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Diterima</div>
                <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $diterimaResep ?? 0 }}</div>
            </div>
            <div class="bg-white rounded-xl border border-stone-200 p-4">
                <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Ditolak</div>
                <div class="text-2xl font-bold text-rose-600 mt-1">{{ $ditolakResep ?? 0 }}</div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">No.
                                Invoice</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                                Pelanggan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                                Tanggal</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                                Total</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                                Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse($resep as $item)
                            <tr class="group hover:bg-stone-50 transition-colors">
                                <td class="px-6 py-4">
                                    <span
                                        class="text-sm font-mono font-medium text-stone-900">INV-{{ str_pad($item->id, 6, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div
                                            class="w-10 h-10 bg-stone-200 rounded-full flex items-center justify-center flex-shrink-0">
                                            <span
                                                class="text-sm font-semibold text-stone-700">{{ strtoupper(substr($item->pelanggan->nama_pelanggan ?? 'G', 0, 1)) }}</span>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-stone-900">
                                                {{ $item->pelanggan->nama_pelanggan ?? 'Guest' }}
                                            </p>
                                            <p class="text-xs text-stone-500">{{ $item->pelanggan->email ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-stone-900">{{ $item->created_at->format('d M Y') }}</p>
                                    <p class="text-xs text-stone-500">{{ $item->created_at->format('H:i') }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-semibold text-stone-900">Rp
                                        {{ number_format($item->total_bayar, 0, ',', '.') }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-2"></span>Menunggu
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('apoteker.resep.show', $item) }}"
                                            class="inline-flex items-center justify-center w-9 h-9 text-stone-600 bg-stone-100 rounded-lg hover:bg-indigo-100 hover:text-indigo-700 transition-colors"
                                            title="Lihat Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <!-- FIXED: Use data attributes instead of inline onclick -->
                                        <button type="button"
                                            class="verify-btn inline-flex items-center justify-center w-9 h-9 text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-colors shadow-sm"
                                            data-id="{{ $item->id }}"
                                            data-customer="{{ $item->pelanggan->nama_pelanggan ?? 'Pelanggan' }}"
                                            data-total="Rp {{ number_format($item->total_bayar, 0, ',', '.') }}"
                                            title="Verifikasi Resep">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div
                                        class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <p class="text-stone-900 font-semibold">Semua resep telah diverifikasi! 🎉</p>
                                    <p class="text-stone-500 text-sm mt-1">Tidak ada resep baru yang menunggu</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($resep->hasPages())
                <div class="px-6 py-4 border-t border-stone-200 bg-stone-50">
                    {{ $resep->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- ✨ FIXED Modal: Plain JS, No Alpine ✨ -->
    <div id="verifyModal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-stone-900/50" id="modalBackdrop"></div>

        <!-- Modal Panel -->
        <div class="fixed inset-0 z-10 flex items-center justify-center p-4 pointer-events-none">
            <div class="w-full max-w-lg bg-white rounded-2xl border border-stone-200 shadow-xl pointer-events-auto transform transition-all duration-200 opacity-0 translate-y-4 scale-95"
                id="modalPanel">

                <!-- Header -->
                <div class="px-6 py-5 border-b border-stone-200 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-stone-900">Verifikasi Resep</h3>
                            <p class="text-sm text-stone-500">Konfirmasi status resep</p>
                        </div>
                    </div>
                    <button type="button" id="modalClose"
                        class="p-2 text-stone-400 hover:text-stone-600 hover:bg-stone-100 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Body -->
                <div class="px-6 py-5">
                    <!-- Order Info -->
                    <div class="bg-stone-50 rounded-xl p-4 mb-6 border border-stone-200">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-stone-600">Invoice</span>
                            <span class="font-mono font-medium text-stone-900" id="modalInvoice">INV-000000</span>
                        </div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-stone-600">Pelanggan</span>
                            <span class="font-medium text-stone-900" id="modalCustomer">-</span>
                        </div>
                        <div class="flex justify-between pt-3 border-t border-stone-200">
                            <span class="text-sm font-semibold text-stone-700">Total</span>
                            <span class="text-lg font-bold text-stone-900" id="modalTotal">Rp 0</span>
                        </div>
                    </div>

                    <form id="verifyForm" method="POST" class="space-y-5">
                        @csrf
                        <input type="hidden" id="resepId" name="resep_id">

                        <!-- Status Options -->
                        <div>
                            <label class="block text-sm font-semibold text-stone-900 mb-3">Status Verifikasi</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="status" value="diterima" class="peer sr-only" checked
                                        onchange="toggleRejectReason()">
                                    <div
                                        class="flex items-center p-4 border-2 border-stone-200 rounded-xl peer-checked:border-emerald-500 peer-checked:bg-emerald-50 hover:border-emerald-300 transition-all">
                                        <div
                                            class="w-5 h-5 rounded-full border-2 border-stone-300 peer-checked:border-emerald-500 peer-checked:bg-emerald-500 mr-3 transition-all">
                                        </div>
                                        <div>
                                            <span class="block text-sm font-medium text-stone-900">Terima Resep</span>
                                            <span class="block text-xs text-stone-500">Lanjutkan ke pembayaran</span>
                                        </div>
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="status" value="ditolak" class="peer sr-only"
                                        onchange="toggleRejectReason()">
                                    <div
                                        class="flex items-center p-4 border-2 border-stone-200 rounded-xl peer-checked:border-rose-500 peer-checked:bg-rose-50 hover:border-rose-300 transition-all">
                                        <div
                                            class="w-5 h-5 rounded-full border-2 border-stone-300 peer-checked:border-rose-500 peer-checked:bg-rose-500 mr-3 transition-all">
                                        </div>
                                        <div>
                                            <span class="block text-sm font-medium text-stone-900">Tolak Resep</span>
                                            <span class="block text-xs text-stone-500">Berikan alasan</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Reject Reason -->
                        <div id="rejectReason" class="hidden">
                            <label class="block text-sm font-semibold text-stone-900 mb-2">Alasan Penolakan <span
                                    class="text-rose-500">*</span></label>
                            <textarea name="catatan" rows="3"
                                class="w-full px-4 py-3 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-transparent resize-none"
                                placeholder="Contoh: Resep tidak jelas, obat tidak tersedia..."></textarea>
                        </div>

                        <!-- Actions -->
                        <div class="flex justify-end gap-3 pt-4 border-t border-stone-200">
                            <button type="button" id="modalCancel"
                                class="px-5 py-2.5 border border-stone-300 text-stone-700 text-sm font-medium rounded-xl hover:bg-stone-50 transition-colors">Batal</button>
                            <button type="submit" id="submitBtn"
                                class="px-5 py-2.5 bg-emerald-600 text-white text-sm font-medium rounded-xl hover:bg-emerald-700 transition-colors flex items-center gap-2">
                                <span id="btnText">Konfirmasi</span>
                                <svg id="btnIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Toast -->
    <div id="successToast"
        class="fixed bottom-6 right-6 z-50 hidden bg-emerald-600 text-white px-5 py-3 rounded-xl shadow-lg flex items-center gap-3">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="text-sm font-medium" id="toastMessage">Berhasil!</span>
    </div>

    <script>
        // ===== MODAL FUNCTIONS =====
        const modal = document.getElementById('verifyModal');
        const backdrop = document.getElementById('modalBackdrop');
        const modalPanel = document.getElementById('modalPanel');
        const modalClose = document.getElementById('modalClose');
        const modalCancel = document.getElementById('modalCancel');
        const verifyForm = document.getElementById('verifyForm');

        function openModal(id, customer, total, actionUrl) {
            console.log('Opening modal for ID:', id);

            // Set form values
            document.getElementById('resepId').value = id;
            document.getElementById('modalInvoice').textContent = 'INV-' + String(id).padStart(6, '0');
            document.getElementById('modalCustomer').textContent = customer;
            document.getElementById('modalTotal').textContent = total;

            // ✅ FIX: Use correct URL (no /dashboard prefix)
            const url = actionUrl || `/apoteker/resep/${id}/verify`;
            verifyForm.setAttribute('action', url);
            console.log('Form action:', url);

            // Reset form
            document.querySelector('input[name="status"][value="diterima"]').checked = true;
            document.getElementById('rejectReason').classList.add('hidden');
            const textarea = document.querySelector('#rejectReason textarea');
            if (textarea) {
                textarea.value = '';
                textarea.required = false;
            }

            // Reset button
            resetButton();

            // Show modal
            modal.classList.remove('hidden');

            // Animate in
            setTimeout(() => {
                modalPanel.classList.remove('opacity-0', 'translate-y-4', 'scale-95');
                modalPanel.classList.add('opacity-100', 'translate-y-0', 'scale-100');
            }, 10);
        }

        function closeModal() {
            modalPanel.classList.remove('opacity-100', 'translate-y-0', 'scale-100');
            modalPanel.classList.add('opacity-0', 'translate-y-4', 'scale-95');

            setTimeout(() => {
                modal.classList.add('hidden');
            }, 200);
        }

        function toggleRejectReason() {
            const isReject = document.querySelector('input[name="status"][value="ditolak"]')?.checked;
            const reasonDiv = document.getElementById('rejectReason');
            const textarea = reasonDiv?.querySelector('textarea');

            if (isReject) {
                reasonDiv.classList.remove('hidden');
                if (textarea) {
                    textarea.required = true;
                    textarea.focus();
                }
                updateButtonForReject();
            } else {
                reasonDiv.classList.add('hidden');
                if (textarea) textarea.required = false;
                resetButton();
            }
        }

        function resetButton() {
            const btn = document.getElementById('submitBtn');
            btn.disabled = false;
            btn.className = 'px-5 py-2.5 bg-emerald-600 text-white text-sm font-medium rounded-xl hover:bg-emerald-700 transition-colors flex items-center gap-2';
            document.getElementById('btnText').textContent = 'Konfirmasi';
            document.getElementById('btnIcon').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />';
        }

        function updateButtonForReject() {
            const btn = document.getElementById('submitBtn');
            btn.disabled = false;
            btn.className = 'px-5 py-2.5 bg-rose-600 text-white text-sm font-medium rounded-xl hover:bg-rose-700 transition-colors flex items-center gap-2';
            document.getElementById('btnText').textContent = 'Tolak Resep';
            document.getElementById('btnIcon').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />';
        }

        function showLoading() {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Memproses...';
        }

        function showError(message) {
            alert(message || 'Terjadi kesalahan. Silakan coba lagi.');
        }

        function showSuccess(message) {
            const toast = document.getElementById('successToast');
            if (toast) {
                document.getElementById('toastMessage').textContent = message;
                toast.classList.remove('hidden');
                setTimeout(() => toast.classList.add('hidden'), 3000);
            }
        }

        // ===== EVENT LISTENERS =====

        document.addEventListener('DOMContentLoaded', function () {
            // Attach click listeners to verify buttons
            document.querySelectorAll('.verify-btn').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const id = this.dataset.id;
                    const customer = this.dataset.customer;
                    const total = this.dataset.total;
                    const url = this.dataset.url; // ← Optional: if you add data-url in Blade

                    console.log('Verify button clicked:', { id, customer, total, url });
                    openModal(id, customer, total, url);
                });
            });

            // Close modal events
            if (modalClose) modalClose.addEventListener('click', closeModal);
            if (modalCancel) modalCancel.addEventListener('click', closeModal);
            if (backdrop) backdrop.addEventListener('click', closeModal);

            // Close on Escape
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });

            // Form submit handler
            if (verifyForm) {
                verifyForm.addEventListener('submit', async function (e) {
                    e.preventDefault();

                    const formData = new FormData(this);
                    const actionUrl = this.action;
                    const isReject = document.querySelector('input[name="status"][value="ditolak"]')?.checked;

                    console.log('Submitting form to:', actionUrl);

                    // Validate
                    if (isReject) {
                        const reason = document.querySelector('#rejectReason textarea');
                        if (!reason || !reason.value.trim()) {
                            alert('Harap isi alasan penolakan');
                            return;
                        }
                    }

                    showLoading();

                    try {
                        // Get CSRF token
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                        if (!csrfToken) {
                            console.error('CSRF token not found!');
                            throw new Error('CSRF token tidak ditemukan. Silakan refresh halaman.');
                        }

                        const response = await fetch(actionUrl, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });

                        console.log('Response status:', response.status);

                        if (response.ok) {
                            showSuccess(isReject ? 'Resep ditolak' : 'Resep diterima');

                            setTimeout(() => {
                                closeModal();
                                window.location.reload();
                            }, 1500);
                        } else {
                            let errorMsg = 'Gagal memverifikasi resep';
                            try {
                                const errorData = await response.json();
                                errorMsg = errorData.message || errorMsg;
                            } catch (e) {
                                errorMsg = `Error ${response.status}: ${response.statusText}`;
                            }
                            console.error('Server error:', errorMsg);
                            showError(errorMsg);
                            resetButton();
                        }
                    } catch (error) {
                        console.error('Fetch error:', error);
                        showError('Terjadi kesalahan: ' + error.message);
                        resetButton();
                    }
                });
            }
        });
    </script>

    <style>
        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .animate-spin {
            animation: spin 1s linear infinite;
        }
    </style>

    <style>
        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .animate-spin {
            animation: spin 1s linear infinite;
        }
    </style>
@endsection