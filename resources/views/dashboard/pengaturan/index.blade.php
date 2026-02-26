@extends('layouts.dashboard')

@section('title', 'Pengaturan Profil')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">
        <!-- Header -->
        <div class="pb-4 border-b border-stone-200">
            <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Pengaturan Profil</h1>
            <p class="mt-1 text-stone-600 text-sm">Kelola informasi profil dan keamanan akun Apotekita Anda</p>
        </div>

        <!-- Profile Form Card -->
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors duration-300">
            <form action="{{ route('pengaturan.update') }}" method="POST" class="p-6 space-y-8">
                @csrf
                @method('PUT')

                <!-- Section: Basic Info -->
                <div>
                    <div class="flex items-center gap-2 mb-5">
                        <div class="w-8 h-8 bg-stone-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-stone-900 uppercase tracking-wide">Informasi Dasar</h3>
                    </div>
                    
                    <div class="space-y-5">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-stone-700 mb-1.5">Nama Lengkap</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                                class="block w-full px-4 py-3 border border-stone-300 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all sm:text-sm"
                                placeholder="Masukkan nama lengkap">
                            @error('name')
                                <p class="mt-1.5 text-sm text-rose-600 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-stone-700 mb-1.5">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                class="block w-full px-4 py-3 border border-stone-300 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all sm:text-sm"
                                placeholder="email@contoh.com">
                            @error('email')
                                <p class="mt-1.5 text-sm text-rose-600 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-stone-200"></div>

                <!-- Section: Security -->
                <div>
                    <div class="flex items-center gap-2 mb-5">
                        <div class="w-8 h-8 bg-stone-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-stone-900 uppercase tracking-wide">Keamanan</h3>
                    </div>
                    
                    @if(Auth::user()->jabatan !== 'pemilik' && Auth::user()->role !== 'pemilik')
                        <div class="space-y-5">
                            <!-- Current Password -->
                            <div>
                                <label for="current_password" class="block text-sm font-medium text-stone-700 mb-1.5">Password Saat Ini</label>
                                <input type="password" name="current_password" id="current_password"
                                    class="block w-full px-4 py-3 border border-stone-300 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all sm:text-sm"
                                    placeholder="••••••••">
                                <p class="mt-1.5 text-xs text-stone-500">Kosongkan jika tidak ingin mengubah password</p>
                                @error('current_password')
                                    <p class="mt-1.5 text-sm text-rose-600 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- New Password Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label for="new_password" class="block text-sm font-medium text-stone-700 mb-1.5">Password Baru</label>
                                    <input type="password" name="new_password" id="new_password"
                                        class="block w-full px-4 py-3 border border-stone-300 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all sm:text-sm"
                                        placeholder="••••••••">
                                    @error('new_password')
                                        <p class="mt-1.5 text-sm text-rose-600 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="new_password_confirmation" class="block text-sm font-medium text-stone-700 mb-1.5">Konfirmasi Password Baru</label>
                                    <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                                        class="block w-full px-4 py-3 border border-stone-300 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all sm:text-sm"
                                        placeholder="••••••••">
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Pemilik Notice -->
                        <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <p class="text-sm text-amber-800">
                                <strong class="font-medium">Catatan:</strong> Akun Pemilik tidak dapat mengubah password melalui halaman ini. Hubungi Administrator sistem jika diperlukan.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end pt-4 border-t border-stone-200">
                    <button type="submit"
                        class="group inline-flex items-center px-6 py-3 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 transition-all duration-200">
                        <span>Simpan Perubahan</span>
                        <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Additional Info Card -->
        <div class="bg-stone-50 rounded-2xl border border-stone-200 p-5">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-stone-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-sm text-stone-600">
                    <p class="font-medium text-stone-900 mb-1">Tips Keamanan</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li>Gunakan password minimal 8 karakter dengan kombinasi huruf, angka, dan simbol</li>
                        <li>Jangan gunakan password yang sama dengan akun lain</li>
                        <li>Update password secara berkala untuk keamanan maksimal</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection