@extends('layouts.dashboard')

@section('title', 'Update Status Pengiriman')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex items-center gap-3 pb-4 border-b border-stone-200">
            <a href="{{ route('karyawan.pengiriman.index') }}" 
               class="p-2 text-stone-400 hover:text-stone-700 hover:bg-stone-100 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Update Status Pengiriman</h1>
                <p class="mt-1 text-stone-600 text-sm font-mono">{{ $pengiriman->no_invoice }}</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors duration-300">
            <form action="{{ route('karyawan.pengiriman.update', $pengiriman) }}" method="POST" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <!-- Section: Status -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-stone-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-stone-900 uppercase tracking-wide">Status Pengiriman</h3>
                    </div>
                    
                    <div class="relative">
                        <select name="status_kirim" 
                                class="w-full px-4 py-3 border border-stone-300 rounded-xl text-stone-900 appearance-none focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all bg-white cursor-pointer">
                            <option value="Sedang dikirim" {{ $pengiriman->status_kirim == 'Sedang dikirim' ? 'selected' : '' }}>Sedang Dikirim</option>
                            <option value="Tiba di Tujuan" {{ $pengiriman->status_kirim == 'Tiba di Tujuan' ? 'selected' : '' }}>Tiba di Tujuan</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg class="w-5 h-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-stone-200"></div>

                <!-- Section: Courier Info -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-stone-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-stone-900 uppercase tracking-wide">Informasi Kurir</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Courier Name -->
                        <div>
                            <label class="block text-sm font-medium text-stone-700 mb-1.5">Nama Kurir</label>
                            <input type="text" name="nama_kurir" value="{{ $pengiriman->nama_kurir }}" 
                                   class="block w-full px-4 py-3 border border-stone-300 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all"
                                   placeholder="Nama kurir" required>
                            @error('nama_kurir')
                                <p class="mt-1.5 text-sm text-rose-600 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Courier Phone -->
                        <div>
                            <label class="block text-sm font-medium text-stone-700 mb-1.5">Telepon Kurir</label>
                            <input type="text" name="telpon_kurir" value="{{ $pengiriman->telpon_kurir }}" 
                                   class="block w-full px-4 py-3 border border-stone-300 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all"
                                   placeholder="08xx-xxxx-xxxx" required>
                            @error('telpon_kurir')
                                <p class="mt-1.5 text-sm text-rose-600 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-stone-200"></div>

                <!-- Section: Notes -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-stone-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-stone-900 uppercase tracking-wide">Keterangan</h3>
                    </div>
                    
                    <textarea name="keterangan" rows="4" 
                              class="block w-full px-4 py-3 border border-stone-300 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all resize-none"
                              placeholder="Contoh: Paket telah diterima oleh pelanggan dengan baik">{{ $pengiriman->keterangan }}</textarea>
                    @error('keterangan')
                        <p class="mt-1.5 text-sm text-rose-600 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3 pt-4 border-t border-stone-200">
                    <a href="{{ route('karyawan.pengiriman.index') }}" 
                       class="px-5 py-2.5 border border-stone-300 text-stone-700 text-sm font-medium rounded-xl hover:bg-stone-50 hover:text-stone-900 transition-all duration-200">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-5 py-2.5 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 transition-all duration-200 flex items-center gap-2">
                        <span>Simpan Perubahan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Card -->
        <div class="bg-stone-50 rounded-2xl border border-stone-200 p-5">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-stone-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-sm text-stone-600">
                    <p class="font-medium text-stone-900 mb-1">Catatan Penting</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li>Pastikan status pengiriman sesuai dengan kondisi aktual</li>
                        <li>Verifikasi nomor telepon kurir sebelum menyimpan</li>
                        <li>Isi keterangan jika ada hal khusus yang perlu dicatat</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection