@extends('layouts.dashboard')

@section('title', 'Metode Pembayaran')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Metode Pembayaran</h1>
                <p class="text-gray-600">Kelola metode pembayaran yang tersedia</p>
            </div>
            <a href="{{ route('pemilik.metode-bayar.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tambah Metode
            </a>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Logo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Metode Pembayaran</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tempat Bayar / Atas Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($metodeBayar as $item)
                        <tr>
                            <td class="px-6 py-4">
                                @if($item->url_logo)
                                    <img src="{{ asset('storage/' . $item->url_logo) }}" alt="{{ $item->metode_pembayaran }}" class="h-10 w-auto object-contain">
                                @else
                                    <span class="text-xs text-gray-400">No logo</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium">{{ $item->metode_pembayaran }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $item->tempat_bayar }}</td>
                            <td class="px-6 py-4 flex space-x-2">
                                <a href="{{ route('pemilik.metode-bayar.edit', $item) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                <form action="{{ route('pemilik.metode-bayar.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus metode ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada metode pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4">
                {{ $metodeBayar->links() }}
            </div>
        </div>
    </div>
@endsection
