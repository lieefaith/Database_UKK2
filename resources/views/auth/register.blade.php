@extends('layouts.front')

@section('title', 'Daftar - ApoteKita')

@section('main')
<div class="min-h-screen bg-gradient-to-br from-stone-50 via-white to-stone-50 py-16 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <!-- Floating Medical Icons -->
        <div class="absolute top-20 left-10 opacity-20 animate-float">
            <svg class="w-16 h-16 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
            </svg>
        </div>
        <div class="absolute bottom-20 right-10 opacity-20 animate-float-delay">
            <svg class="w-20 h-20 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        
        <!-- Animated Particles -->
        <div class="absolute top-1/4 left-1/4 w-1 h-1 bg-stone-400/30 rounded-full animate-ping"></div>
        <div class="absolute top-3/4 right-1/3 w-1.5 h-1.5 bg-stone-400/20 rounded-full animate-ping delay-300"></div>
        <div class="absolute bottom-1/3 left-1/2 w-1 h-1 bg-stone-400/25 rounded-full animate-ping delay-700"></div>
        
        <!-- Gradient Orbs -->
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-stone-200/30 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-stone-300/20 rounded-full blur-3xl animate-pulse delay-1000"></div>
    </div>

    <div class="max-w-5xl mx-auto relative">
        <!-- Header dengan Animasi -->
        <div class="text-center mb-10 transform transition-all duration-700 hover:scale-105">
            <div class="relative inline-flex">
                <!-- Animated Ring -->
                <div class="absolute inset-0 rounded-2xl bg-stone-300/30 animate-ping"></div>
                
                <!-- Logo Container -->
                <div class="relative w-16 h-16 bg-gradient-to-br from-stone-800 to-stone-900 rounded-2xl flex items-center justify-center shadow-lg transform transition-all duration-500 hover:rotate-12 hover:scale-110">
                    <svg class="w-8 h-8 text-white animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="animation-duration: 3s;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                </div>
            </div>
            
            <h2 class="mt-4 text-3xl font-light text-stone-800 tracking-tight">
                Create <span class="font-semibold bg-gradient-to-r from-stone-700 to-stone-900 bg-clip-text text-transparent">Account</span>
            </h2>
            
            <p class="mt-2 text-sm text-stone-600 group">
                Already have an account? 
                <a href="{{ route('login') }}" class="relative font-medium text-stone-900 inline-block group">
                    <span class="relative z-10">Sign in here</span>
                    <span class="absolute bottom-0 left-0 w-full h-0.5 bg-stone-900 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></span>
                </a>
            </p>
        </div>

        <!-- Main Form Card dengan Glassmorphism -->
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/30 shadow-2xl overflow-hidden transform transition-all duration-500 hover:shadow-3xl">
            
            <!-- Animated Progress Steps -->
            <div class="px-8 pt-8 pb-4 border-b border-stone-200/50">
                <div class="flex items-center justify-between max-w-md mx-auto">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-stone-900 text-white rounded-full flex items-center justify-center text-sm font-medium animate-pulse">1</div>
                        <span class="ml-2 text-sm font-medium text-stone-700">Personal</span>
                    </div>
                    <div class="flex-1 h-0.5 mx-4 bg-stone-200 relative">
                        <div class="absolute left-0 top-0 h-full w-1/2 bg-stone-900 rounded-full animate-loading"></div>
                    </div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-stone-200 text-stone-600 rounded-full flex items-center justify-center text-sm font-medium">2</div>
                        <span class="ml-2 text-sm font-medium text-stone-500">Address</span>
                    </div>
                    <div class="flex-1 h-0.5 mx-4 bg-stone-200"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-stone-200 text-stone-600 rounded-full flex items-center justify-center text-sm font-medium">3</div>
                        <span class="ml-2 text-sm font-medium text-stone-500">Verify</span>
                    </div>
                </div>
            </div>

            <div class="md:flex">
                <!-- Form Section -->
                <div class="md:w-2/3 p-8">
                    <form action="{{ route('register') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Section: Personal Info dengan Animasi -->
                        <div class="space-y-5">
                            <h3 class="text-sm font-semibold text-stone-900 uppercase tracking-wide mb-4 flex items-center">
                                <span class="w-1 h-4 bg-stone-900 rounded-full mr-2"></span>
                                Informasi Pribadi
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <!-- Nama Lengkap Field -->
                                <div class="md:col-span-2 group">
                                    <label for="nama_pelanggan" class="block text-xs font-medium text-stone-600 mb-1.5 transition-all duration-300 group-focus-within:text-stone-900">
                                        Nama Lengkap <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-stone-400 group-focus-within:text-stone-700 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                        </div>
                                        <input type="text" name="nama_pelanggan" id="nama_pelanggan" required
                                               value="{{ old('nama_pelanggan') }}"
                                               class="w-full pl-10 pr-4 py-3 bg-stone-50 border border-stone-200 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all duration-300 hover:border-stone-400"
                                               placeholder="John Doe">
                                    </div>
                                    @error('nama_pelanggan')
                                        <p class="mt-1.5 text-sm text-rose-600 animate-shake">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Email Field -->
                                <div class="group">
                                    <label for="email" class="block text-xs font-medium text-stone-600 mb-1.5 transition-all duration-300 group-focus-within:text-stone-900">
                                        Email <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-stone-400 group-focus-within:text-stone-700 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 12H8m0 0l4-4m-4 4l4 4m8-4a8 8 0 11-16 0 8 8 0 0116 0z"/>
                                            </svg>
                                        </div>
                                        <input type="email" name="email" id="email" required
                                               value="{{ old('email') }}"
                                               class="w-full pl-10 pr-4 py-3 bg-stone-50 border border-stone-200 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all duration-300 hover:border-stone-400"
                                               placeholder="hello@example.com">
                                    </div>
                                    @error('email')
                                        <p class="mt-1.5 text-sm text-rose-600 animate-shake">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- No. Telepon Field -->
                                <div class="group">
                                    <label for="no_telp" class="block text-xs font-medium text-stone-600 mb-1.5 transition-all duration-300 group-focus-within:text-stone-900">
                                        No. Telepon <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-stone-400 group-focus-within:text-stone-700 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                        </div>
                                        <input type="tel" name="no_telp" id="no_telp" required
                                               value="{{ old('no_telp') }}"
                                               class="w-full pl-10 pr-4 py-3 bg-stone-50 border border-stone-200 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all duration-300 hover:border-stone-400"
                                               placeholder="081234567890">
                                    </div>
                                    @error('no_telp')
                                        <p class="mt-1.5 text-sm text-rose-600 animate-shake">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Password Field dengan Strength Meter -->
                                <div class="group">
                                    <label for="password" class="block text-xs font-medium text-stone-600 mb-1.5 transition-all duration-300 group-focus-within:text-stone-900">
                                        Password <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-stone-400 group-focus-within:text-stone-700 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                            </svg>
                                        </div>
                                        <input type="password" name="password" id="password" required
                                               class="w-full pl-10 pr-12 py-3 bg-stone-50 border border-stone-200 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all duration-300 hover:border-stone-400"
                                               placeholder="••••••••"
                                               onkeyup="checkPasswordStrength(this.value)">
                                        
                                        <!-- Toggle Password -->
                                        <button type="button" onclick="togglePassword('password')" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                            <svg id="eye-icon-password" class="h-5 w-5 text-stone-400 hover:text-stone-600 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                    </div>
                                    
                                    <!-- Password Strength Meter -->
                                    <div class="mt-2 space-y-1">
                                        <div class="flex gap-1 h-1">
                                            <div id="strength-1" class="flex-1 bg-stone-200 rounded-full transition-all duration-300"></div>
                                            <div id="strength-2" class="flex-1 bg-stone-200 rounded-full transition-all duration-300"></div>
                                            <div id="strength-3" class="flex-1 bg-stone-200 rounded-full transition-all duration-300"></div>
                                        </div>
                                        <p id="strength-text" class="text-xs text-stone-500">Minimal 8 karakter</p>
                                    </div>
                                    
                                    @error('password')
                                        <p class="mt-1.5 text-sm text-rose-600 animate-shake">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Konfirmasi Password Field -->
                                <div class="group">
                                    <label for="password_confirmation" class="block text-xs font-medium text-stone-600 mb-1.5 transition-all duration-300 group-focus-within:text-stone-900">
                                        Konfirmasi Password <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-stone-400 group-focus-within:text-stone-700 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                            </svg>
                                        </div>
                                        <input type="password" name="password_confirmation" id="password_confirmation" required
                                               class="w-full pl-10 pr-12 py-3 bg-stone-50 border border-stone-200 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all duration-300 hover:border-stone-400"
                                               placeholder="••••••••"
                                               onkeyup="checkPasswordMatch(this.value)">
                                        
                                        <!-- Toggle Password -->
                                        <button type="button" onclick="togglePassword('password_confirmation')" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                            <svg id="eye-icon-confirm" class="h-5 w-5 text-stone-400 hover:text-stone-600 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                    </div>
                                    
                                    <!-- Match Indicator -->
                                    <div id="match-indicator" class="mt-1 text-xs hidden"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Section: Address dengan Animasi -->
                        <div class="space-y-5 pt-4">
                            <h3 class="text-sm font-semibold text-stone-900 uppercase tracking-wide mb-4 flex items-center">
                                <span class="w-1 h-4 bg-stone-900 rounded-full mr-2"></span>
                                Alamat Pengiriman
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <!-- Alamat Lengkap -->
                                <div class="md:col-span-2 group">
                                    <label for="alamat1" class="block text-xs font-medium text-stone-600 mb-1.5 transition-all duration-300 group-focus-within:text-stone-900">
                                        Alamat Lengkap <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute top-3 left-3 pointer-events-none">
                                            <svg class="h-5 w-5 text-stone-400 group-focus-within:text-stone-700 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </div>
                                        <textarea name="alamat1" id="alamat1" rows="3" required
                                                  class="w-full pl-10 pr-4 py-3 bg-stone-50 border border-stone-200 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all duration-300 hover:border-stone-400"
                                                  placeholder="Jl. Contoh No. 123, RT 01/RW 01">{{ old('alamat1') }}</textarea>
                                    </div>
                                    @error('alamat1')
                                        <p class="mt-1.5 text-sm text-rose-600 animate-shake">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Kota -->
                                <div class="group">
                                    <label for="kota1" class="block text-xs font-medium text-stone-600 mb-1.5 transition-all duration-300 group-focus-within:text-stone-900">
                                        Kota <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-stone-400 group-focus-within:text-stone-700 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </div>
                                        <input type="text" name="kota1" id="kota1" required
                                               value="{{ old('kota1') }}"
                                               class="w-full pl-10 pr-4 py-3 bg-stone-50 border border-stone-200 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all duration-300 hover:border-stone-400"
                                               placeholder="Jakarta">
                                    </div>
                                    @error('kota1')
                                        <p class="mt-1.5 text-sm text-rose-600 animate-shake">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Provinsi -->
                                <div class="group">
                                    <label for="propinsi1" class="block text-xs font-medium text-stone-600 mb-1.5 transition-all duration-300 group-focus-within:text-stone-900">
                                        Provinsi <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-stone-400 group-focus-within:text-stone-700 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2 2 2 2-2 2 2 2-2 2 2 2-2 2 2 2-2 2 2M5 21v-7m4 7v-7m4 7v-7m4 7v-7m4 7v-7"/>
                                            </svg>
                                        </div>
                                        <input type="text" name="propinsi1" id="propinsi1" required
                                               value="{{ old('propinsi1') }}"
                                               class="w-full pl-10 pr-4 py-3 bg-stone-50 border border-stone-200 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all duration-300 hover:border-stone-400"
                                               placeholder="DKI Jakarta">
                                    </div>
                                    @error('propinsi1')
                                        <p class="mt-1.5 text-sm text-rose-600 animate-shake">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Kode Pos -->
                                <div class="group">
                                    <label for="kodepos1" class="block text-xs font-medium text-stone-600 mb-1.5 transition-all duration-300 group-focus-within:text-stone-900">
                                        Kode Pos <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-stone-400 group-focus-within:text-stone-700 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <input type="text" name="kodepos1" id="kodepos1" required
                                               value="{{ old('kodepos1') }}"
                                               class="w-full pl-10 pr-4 py-3 bg-stone-50 border border-stone-200 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all duration-300 hover:border-stone-400"
                                               placeholder="12345">
                                    </div>
                                    @error('kodepos1')
                                        <p class="mt-1.5 text-sm text-rose-600 animate-shake">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Terms & Submit dengan Animasi -->
                        <div class="pt-6 border-t border-stone-200/50">
                            <div class="flex items-start group">
                                <div class="relative">
                                    <input id="terms" name="terms" type="checkbox" required
                                           class="peer h-4 w-4 rounded border-stone-300 text-stone-900 focus:ring-stone-900 cursor-pointer transition-all duration-200 hover:border-stone-600">
                                    <!-- Checkmark Animation -->
                                    <svg class="absolute top-0 left-0 w-4 h-4 pointer-events-none opacity-0 peer-checked:opacity-100 text-stone-900 transition-opacity duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <label for="terms" class="ml-3 block text-sm text-stone-600 group-hover:text-stone-900 transition-colors duration-200">
                                    I agree to the
                                    <a href="#" class="font-medium text-stone-900 hover:underline">Terms & Conditions</a>
                                    and
                                    <a href="#" class="font-medium text-stone-900 hover:underline">Privacy Policy</a>
                                </label>
                            </div>

                            <div class="mt-6">
                                <button type="submit"
                                        class="group relative w-full flex justify-center py-4 px-4 bg-gradient-to-r from-stone-800 to-stone-900 text-white text-sm font-medium rounded-xl overflow-hidden transform transition-all duration-300 hover:scale-[1.02] hover:shadow-xl active:scale-95">
                                    
                                    <!-- Background Animation -->
                                    <span class="absolute inset-0 bg-gradient-to-r from-stone-700 to-stone-800 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></span>
                                    
                                    <!-- Shine Effect -->
                                    <span class="absolute inset-0 -translate-x-full group-hover:translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent transition-transform duration-1000"></span>
                                    
                                    <!-- Button Content -->
                                    <span class="relative flex items-center">
                                        <svg class="w-5 h-5 mr-2 transform group-hover:rotate-12 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                        </svg>
                                        Create Account
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Sidebar: Benefits dengan Animasi -->
                <div class="md:w-1/3 bg-gradient-to-b from-stone-50 to-white p-8 border-t md:border-t-0 md:border-l border-stone-200/50 relative overflow-hidden">
                    
                    <!-- Animated Background -->
                    <div class="absolute inset-0 opacity-30">
                        <div class="absolute top-10 right-10 w-20 h-20 bg-stone-300/30 rounded-full blur-2xl animate-pulse"></div>
                        <div class="absolute bottom-10 left-10 w-32 h-32 bg-stone-400/20 rounded-full blur-2xl animate-pulse delay-700"></div>
                    </div>

                    <div class="relative">
                        <h3 class="text-lg font-semibold text-stone-900 mb-6 flex items-center">
                            <span class="w-1 h-5 bg-stone-900 rounded-full mr-2"></span>
                            Member Benefits
                        </h3>
                        
                        <ul class="space-y-4">
                            @php
                                $benefits = [
                                    ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'text' => 'Faster checkout & ordering'],
                                    ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'text' => 'Access to order history'],
                                    ['icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9', 'text' => 'Stock availability alerts'],
                                    ['icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 'text' => 'Free pharmacist consultation'],
                                    ['icon' => 'M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7', 'text' => 'Exclusive member discounts']
                                ];
                            @endphp
                            
                            @foreach($benefits as $index => $benefit)
                            <li class="flex items-start group hover:translate-x-1 transition-transform duration-300">
                                <div class="relative">
                                    <div class="absolute inset-0 bg-stone-300/30 rounded-full blur-md opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                    <svg class="w-5 h-5 text-stone-600 mt-0.5 mr-3 flex-shrink-0 transform group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $benefit['icon'] }}"/>
                                    </svg>
                                </div>
                                <span class="text-sm text-stone-700 group-hover:text-stone-900 transition-colors duration-300">{{ $benefit['text'] }}</span>
                            </li>
                            @endforeach
                        </ul>

                        <!-- Help Box dengan Animasi -->
                        <div class="mt-8 p-6 bg-white/80 backdrop-blur-sm rounded-2xl border border-stone-200/50 shadow-lg transform transition-all duration-300 hover:scale-105 hover:shadow-xl">
                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-stone-900/5 rounded-full animate-ping"></div>
                            
                            <h4 class="text-sm font-semibold text-stone-900 mb-2 flex items-center">
                                <svg class="w-4 h-4 mr-1 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                Need Help?
                            </h4>
                            <p class="text-xs text-stone-600 mb-4">Our team is available 24/7</p>
                            
                            <div class="space-y-3 text-xs">
                                <div class="flex items-center group cursor-pointer">
                                    <div class="w-6 h-6 bg-stone-100 rounded-full flex items-center justify-center mr-2 group-hover:bg-stone-200 transition-colors duration-300">
                                        <svg class="w-3 h-3 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </div>
                                    <span class="text-stone-700 group-hover:text-stone-900 transition-colors duration-300">(021) 1234-5678</span>
                                </div>
                                <div class="flex items-center group cursor-pointer">
                                    <div class="w-6 h-6 bg-stone-100 rounded-full flex items-center justify-center mr-2 group-hover:bg-stone-200 transition-colors duration-300">
                                        <svg class="w-3 h-3 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <span class="text-stone-700 group-hover:text-stone-900 transition-colors duration-300">hello@apoteKita.id</span>
                                </div>
                            </div>

                            <!-- Live Chat Button -->
                            <button class="mt-4 w-full py-2 bg-stone-900 text-white text-xs font-medium rounded-xl hover:bg-stone-800 transform transition-all duration-300 hover:scale-105 active:scale-95 flex items-center justify-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                                Start Live Chat
                            </button>
                        </div>

                        <!-- Security Badge -->
                        <div class="mt-4 flex items-center justify-center space-x-2 text-xs text-stone-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <span>SSL Secured & Encrypted</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer dengan Animasi -->
        <div class="mt-8 text-center">
            <p class="text-xs text-stone-400 animate-pulse">
                &copy; {{ date('Y') }} ApoteKita. All rights reserved.
            </p>
        </div>
    </div>
</div>

<!-- Custom CSS untuk Animasi Tambahan -->
<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
    }
    
    @keyframes float-delay {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(20px) rotate(-5deg); }
    }
    
    @keyframes loading {
        0% { left: -50%; }
        100% { left: 100%; }
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-2px); }
        20%, 40%, 60%, 80% { transform: translateX(2px); }
    }
    
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
    .animate-float-delay {
        animation: float-delay 7s ease-in-out infinite;
    }
    
    .animate-loading {
        animation: loading 2s ease-in-out infinite;
    }
    
    .animate-shake {
        animation: shake 0.5s ease-in-out;
    }
    
    .hover\:shadow-3xl:hover {
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }
    
    /* Smooth transitions */
    .transition-all {
        transition-property: all;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 300ms;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
</style>

<!-- JavaScript untuk Interaktivitas -->
<script>
    // Toggle Password Visibility
    function togglePassword(fieldId) {
        const passwordInput = document.getElementById(fieldId);
        const eyeIcon = document.getElementById(`eye-icon-${fieldId === 'password' ? 'password' : 'confirm'}`);
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
        } else {
            passwordInput.type = 'password';
            eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
        }
    }

    // Password Strength Checker
    function checkPasswordStrength(password) {
        const strengthBars = [
            document.getElementById('strength-1'),
            document.getElementById('strength-2'),
            document.getElementById('strength-3')
        ];
        const strengthText = document.getElementById('strength-text');
        
        let strength = 0;
        
        if (password.length >= 8) strength++;
        if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
        if (password.match(/[0-9]/) && password.match(/[^a-zA-Z0-9]/)) strength++;
        
        // Reset bars
        strengthBars.forEach(bar => {
            bar.classList.remove('bg-red-500', 'bg-yellow-500', 'bg-green-500');
            bar.classList.add('bg-stone-200');
        });
        
        // Update bars based on strength
        if (password.length > 0) {
            if (strength === 1) {
                strengthBars[0].classList.remove('bg-stone-200');
                strengthBars[0].classList.add('bg-red-500');
                strengthText.textContent = 'Weak password';
                strengthText.classList.add('text-red-500');
            } else if (strength === 2) {
                strengthBars[0].classList.remove('bg-stone-200');
                strengthBars[1].classList.remove('bg-stone-200');
                strengthBars[0].classList.add('bg-yellow-500');
                strengthBars[1].classList.add('bg-yellow-500');
                strengthText.textContent = 'Medium password';
                strengthText.classList.add('text-yellow-600');
            } else if (strength === 3) {
                strengthBars.forEach(bar => {
                    bar.classList.remove('bg-stone-200');
                    bar.classList.add('bg-green-500');
                });
                strengthText.textContent = 'Strong password';
                strengthText.classList.add('text-green-600');
            }
        } else {
            strengthText.textContent = 'Minimal 8 karakter';
            strengthText.classList.remove('text-red-500', 'text-yellow-600', 'text-green-600');
        }
    }

    // Password Match Checker
    function checkPasswordMatch(confirmPassword) {
        const password = document.getElementById('password').value;
        const indicator = document.getElementById('match-indicator');
        
        if (confirmPassword.length > 0) {
            if (password === confirmPassword) {
                indicator.textContent = '✓ Passwords match';
                indicator.classList.remove('text-rose-600', 'hidden');
                indicator.classList.add('text-green-600');
            } else {
                indicator.textContent = '✗ Passwords do not match';
                indicator.classList.remove('text-green-600', 'hidden');
                indicator.classList.add('text-rose-600');
            }
        } else {
            indicator.classList.add('hidden');
        }
    }

    // Parallax Effect on Mouse Move
    document.addEventListener('mousemove', (e) => {
        const moveX = (e.clientX - window.innerWidth / 2) * 0.01;
        const moveY = (e.clientY - window.innerHeight / 2) * 0.01;
        
        const backgroundElements = document.querySelectorAll('.absolute.inset-0.overflow-hidden > div');
        backgroundElements.forEach((el, index) => {
            if (el.classList.contains('animate-float') || el.classList.contains('animate-float-delay')) {
                el.style.transform = `translate(${moveX * (index + 1)}px, ${moveY * (index + 1)}px)`;
            }
        });
    });

    // Input Focus Effects
    document.querySelectorAll('input, textarea').forEach(input => {
        input.addEventListener('focus', () => {
            input.closest('.group')?.classList.add('focused');
        });
        
        input.addEventListener('blur', () => {
            input.closest('.group')?.classList.remove('focused');
        });
    });

    // Form Validation Animation
    document.querySelector('form').addEventListener('submit', function(e) {
        const requiredFields = this.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('border-rose-500', 'animate-shake');
                setTimeout(() => {
                    field.classList.remove('animate-shake');
                }, 500);
            }
        });
        
        if (!isValid) {
            e.preventDefault();
        }
    });
</script>
@endsection