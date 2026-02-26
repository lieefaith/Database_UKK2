@extends('layouts.dashboard')

@section('title', 'Manajemen Staff - Pemilik')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center pb-4 border-b border-stone-200">
            <div>
                <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Manajemen Staff</h1>
                <p class="mt-1 text-stone-600 text-sm">Kelola akun pengguna dan hak akses sistem Apotekita</p>
            </div>
            <a href="{{ route('pemilik.user.create') }}" 
               class="group inline-flex items-center px-4 py-2.5 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 transition-all duration-200">
                <svg class="w-4 h-4 mr-2 group-hover:rotate-90 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah User
            </a>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors duration-300">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Nama</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Jabatan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @foreach ($users as $user)
                            <tr class="group hover:bg-stone-50 transition-colors duration-150">
                                <!-- Name with Avatar -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-br from-stone-200 to-stone-300 rounded-full flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition-transform duration-200">
                                            <span class="text-sm font-semibold text-stone-700">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </span>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-semibold text-stone-900 group-hover:text-stone-700 transition-colors">
                                                {{ $user->name }}
                                            </p>
                                            @if(auth()->id() === $user->id)
                                                <span class="text-xs text-stone-500">• Anda</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- Email -->
                                <td class="px-6 py-4">
                                    <span class="text-sm text-stone-600 group-hover:text-stone-800 transition-colors">
                                        {{ $user->email }}
                                    </span>
                                </td>
                                
                                <!-- Role Badge -->
                                <td class="px-6 py-4">
                                    @php
                                        $roleConfig = [
                                            'admin' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-800', 'border' => 'border-purple-200'],
                                            'apoteker' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-800', 'border' => 'border-blue-200'],
                                            'kasir' => ['bg' => 'bg-green-50', 'text' => 'text-green-800', 'border' => 'border-green-200'],
                                            'gudang' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-800', 'border' => 'border-amber-200'],
                                        ];
                                        $config = $roleConfig[strtolower($user->jabatan ?? '')] ?? ['bg' => 'bg-stone-50', 'text' => 'text-stone-800', 'border' => 'border-stone-200'];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium border {{ $config['bg'] }} {{ $config['text'] }} {{ $config['border'] }} group-hover:scale-105 transition-transform">
                                        {{ ucfirst($user->jabatan ?? 'Staff') }}
                                    </span>
                                </td>
                                
                                <!-- Actions -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('pemilik.user.edit', $user) }}" 
                                           class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-stone-700 bg-stone-100 rounded-lg hover:bg-stone-200 hover:text-stone-900 transition-colors">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Edit
                                        </a>
                                        @if(auth()->id() !== $user->id)
                                            <form action="{{ route('pemilik.user.destroy', $user) }}" 
                                                  method="POST" 
                                                  onsubmit="return confirm('Hapus user ini dari sistem?')"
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
                                        @else
                                            <span class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-stone-400 bg-stone-100 rounded-lg cursor-not-allowed">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                </svg>
                                                Tidak bisa dihapus
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($users->hasPages())
                <div class="px-6 py-4 border-t border-stone-200 bg-stone-50">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-stone-200 p-4 hover:border-stone-300 transition-colors">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-stone-500 uppercase tracking-wide">Total Staff</p>
                        <p class="text-2xl font-bold text-stone-900 mt-1">{{ $users->total() }}</p>
                    </div>
                    <div class="w-10 h-10 bg-stone-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-stone-200 p-4 hover:border-stone-300 transition-colors">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-stone-500 uppercase tracking-wide">Admin</p>
                        <p class="text-2xl font-bold text-purple-800 mt-1">{{ $users->where('jabatan', 'admin')->count() }}</p>
                    </div>
                    <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-stone-200 p-4 hover:border-stone-300 transition-colors">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-stone-500 uppercase tracking-wide">Apoteker</p>
                        <p class="text-2xl font-bold text-blue-800 mt-1">{{ $users->where('jabatan', 'apoteker')->count() }}</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-stone-200 p-4 hover:border-stone-300 transition-colors">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-stone-500 uppercase tracking-wide">Kasir</p>
                        <p class="text-2xl font-bold text-green-800 mt-1">{{ $users->where('jabatan', 'kasir')->count() }}</p>
                    </div>
                    <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection