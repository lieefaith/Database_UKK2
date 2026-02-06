@extends('layouts.dashboard')

@section('title', 'Data Distributor')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Data Distributor</h1>
                <p class="text-gray-600">Kelola data distributor obat</p>
            </div>
            <a href="{{ route('pemilik.distributor.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tambah Distributor
            </a>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Distributor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Telepon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Alamat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($distributor as $item)
                        <tr>
                            <td class="px-6 py-4 font-medium">{{ $item->nama_distributor }}</td>
                            <td class="px-6 py-4">{{ $item->telepon }}</td>
                            <td class="px-6 py-4">{{ Str::limit($item->alamat, 50) }}</td>
                            <td class="px-6 py-4 flex space-x-2">
                                <a href="{{ route('pemilik.distributor.edit', $item) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                <form action="{{ route('pemilik.distributor.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus distributor ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada data distributor.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4">
                {{ $distributor->links() }}
            </div>
        </div>
    </div>
@endsection
