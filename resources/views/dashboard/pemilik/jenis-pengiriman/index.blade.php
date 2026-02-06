@extends('layouts.dashboard')

@section('title', 'Jenis Pengiriman')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Jenis Pengiriman</h1>
                <p class="text-gray-600">Kelola opsi pengiriman dan tarif</p>
            </div>
            <a href="{{ route('pemilik.jenis-pengiriman.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tambah Jenis
            </a>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Logo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Ekspedisi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Layanan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($jenisPengiriman as $item)
                        <tr>
                            <td class="px-6 py-4">
                                @if($item->logo_ekspedisi)
                                    <img src="{{ asset($item->logo_ekspedisi) }}" alt="{{ $item->nama_ekspedisi }}" class="h-10 w-auto object-contain">
                                @else
                                    <span class="text-gray-400 text-xs">No logo</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium">{{ $item->nama_ekspedisi }}</td>
                            <td class="px-6 py-4">{{ ucfirst($item->jenis) }}</td>
                            <td class="px-6 py-4 flex space-x-2">
                                <a href="{{ route('pemilik.jenis-pengiriman.edit', $item) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                <form action="{{ route('pemilik.jenis-pengiriman.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus jenis pengiriman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada jenis pengiriman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4">
                {{ $jenisPengiriman->links() }}
            </div>
        </div>
    </div>
@endsection
