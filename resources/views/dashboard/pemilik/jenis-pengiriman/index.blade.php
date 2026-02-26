@extends('layouts.dashboard')

@section('title', 'Jenis Pengiriman')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center pb-4 border-b border-stone-200">
            <div>
                <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Jenis Pengiriman</h1>
                <p class="mt-1 text-stone-600 text-sm">Kelola opsi pengiriman dan tarif untuk pelanggan Apotekita</p>
            </div>
            <a href="{{ route('pemilik.jenis-pengiriman.create') }}" 
               class="group inline-flex items-center px-4 py-2.5 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 transition-all duration-200">
                <svg class="w-4 h-4 mr-2 group-hover:rotate-90 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Jenis
            </a>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors duration-300">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Logo</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Nama Ekspedisi</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Jenis Layanan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse ($jenisPengiriman as $item)
                            <tr class="group hover:bg-stone-50 transition-colors duration-150">
                                <!-- Logo -->
                                <td class="px-6 py-4">
                                    @if($item->logo_ekspedisi)
                                        <div class="w-16 h-10 bg-stone-100 rounded-lg flex items-center justify-center p-2 group-hover:bg-stone-200 transition-colors">
                                            <img src="{{ asset($item->logo_ekspedisi) }}" 
                                                 alt="{{ $item->nama_ekspedisi }}" 
                                                 class="h-full w-auto object-contain">
                                        </div>
                                    @else
                                        <div class="w-16 h-10 bg-stone-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-6 h-6 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                </td>
                                
                                <!-- Expedition Name -->
                                <td class="px-6 py-4">
                                    <span class="text-sm font-semibold text-stone-900 group-hover:text-stone-700 transition-colors">
                                        {{ $item->nama_ekspedisi }}
                                    </span>
                                </td>
                                
                                <!-- Service Type Badge -->
                                <td class="px-6 py-4">
                                    @php
                                        $serviceConfig = [
                                            'reguler' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-800', 'border' => 'border-blue-200'],
                                            'cepat' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-800', 'border' => 'border-amber-200'],
                                            'instant' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-800', 'border' => 'border-purple-200'],
                                            'kargo' => ['bg' => 'bg-green-50', 'text' => 'text-green-800', 'border' => 'border-green-200'],
                                        ];
                                        $config = $serviceConfig[strtolower($item->jenis ?? '')] ?? ['bg' => 'bg-stone-50', 'text' => 'text-stone-800', 'border' => 'border-stone-200'];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium border {{ $config['bg'] }} {{ $config['text'] }} {{ $config['border'] }} group-hover:scale-105 transition-transform">
                                        {{ ucfirst($item->jenis ?? 'Reguler') }}
                                    </span>
                                </td>
                                
                                <!-- Actions -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('pemilik.jenis-pengiriman.edit', $item) }}" 
                                           class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-stone-700 bg-stone-100 rounded-lg hover:bg-stone-200 hover:text-stone-900 transition-colors">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Edit
                                        </a>
                                        <form action="{{ route('pemilik.jenis-pengiriman.destroy', $item) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Hapus jenis pengiriman ini?')"
                                              class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-rose-700 bg-rose-50 rounded-lg hover:bg-rose-100 hover:text-rose-900 transition-colors">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <div class="w-16 h-16 bg-stone-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                                        </svg>
                                    </div>
                                    <p class="text-stone-600 font-medium mb-1">Belum ada jenis pengiriman</p>
                                    <p class="text-stone-500 text-sm">Tambahkan ekspedisi pertama Anda</p>
                                    <a href="{{ route('pemilik.jenis-pengiriman.create') }}" 
                                       class="mt-4 inline-flex items-center px-4 py-2 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 transition-colors">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        Tambah Ekspedisi
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($jenisPengiriman->hasPages())
                <div class="px-6 py-4 border-t border-stone-200 bg-stone-50">
                    {{ $jenisPengiriman->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection