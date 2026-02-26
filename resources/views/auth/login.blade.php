@extends('layouts.front')

@section('title', 'Login - ApoteKita')

@section('main')
<div class="min-h-screen bg-gradient-to-br from-stone-50 via-white to-stone-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <!-- Floating Capsules -->
        <div class="absolute -top-20 -right-20 w-64 h-64 bg-stone-200/30 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-stone-300/20 rounded-full blur-3xl animate-pulse delay-1000"></div>
        
        <!-- Animated Particles -->
        <div class="absolute top-1/4 left-1/4 w-2 h-2 bg-stone-400/30 rounded-full animate-ping"></div>
        <div class="absolute top-3/4 right-1/4 w-2 h-2 bg-stone-400/30 rounded-full animate-ping delay-300"></div>
        <div class="absolute bottom-1/4 left-1/2 w-3 h-3 bg-stone-400/20 rounded-full animate-ping delay-700"></div>
    </div>

    <div class="max-w-md w-full relative">
        <!-- Logo dengan Animasi -->
        <div class="text-center mb-8 transform transition-all duration-700 hover:scale-105">
            <div class="relative inline-flex">
                <!-- Animated Ring -->
                <div class="absolute inset-0 rounded-full bg-stone-300/30 animate-ping"></div>
                
                <!-- Logo Container -->
                <div class="relative w-16 h-16 bg-gradient-to-br from-stone-800 to-stone-900 rounded-2xl flex items-center justify-center shadow-lg transform transition-all duration-500 hover:rotate-12 hover:scale-110">
                    <svg class="w-8 h-8 text-white animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="animation-duration: 3s;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                </div>
            </div>
            
            <!-- Animated Text -->
            <h2 class="mt-4 text-3xl font-light text-stone-800 tracking-tight">
                Welcome <span class="font-semibold bg-gradient-to-r from-stone-700 to-stone-900 bg-clip-text text-transparent">Back</span>
            </h2>
            
            <!-- Interactive Register Link -->
            <p class="mt-2 text-sm text-stone-600 group">
                New here? 
                <a href="{{ route('register') }}" class="relative font-medium text-stone-900 inline-block group">
                    <span class="relative z-10">Create account</span>
                    <span class="absolute bottom-0 left-0 w-full h-0.5 bg-stone-900 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></span>
                </a>
            </p>
        </div>

        <!-- Main Card dengan Glassmorphism -->
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/30 shadow-2xl p-8 transform transition-all duration-500 hover:shadow-3xl">
            
            <!-- Interactive Progress Bar -->
            <div class="relative mb-6 h-1 bg-stone-200 rounded-full overflow-hidden">
                <div class="absolute left-0 top-0 h-full w-1/3 bg-gradient-to-r from-stone-600 to-stone-800 rounded-full animate-loading"></div>
            </div>

            <form class="space-y-6" action="{{ route('login') }}" method="POST">
                @csrf

                <!-- Email Field dengan Animasi -->
                <div class="group">
                    <label for="email" class="block text-xs font-medium text-stone-600 mb-1.5 transition-all duration-300 group-focus-within:text-stone-900">
                        Email Address
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-stone-400 group-focus-within:text-stone-700 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 12H8m0 0l4-4m-4 4l4 4m8-4a8 8 0 11-16 0 8 8 0 0116 0z"/>
                            </svg>
                        </div>
                        <input id="email" name="email" type="email" autocomplete="email" required
                               class="block w-full pl-10 pr-4 py-3.5 bg-stone-50 border border-stone-200 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all duration-300 hover:border-stone-400"
                               placeholder="hello@example.com"
                               value="{{ old('email') }}"
                               onfocus="this.parentElement.classList.add('focused')"
                               onblur="this.parentElement.classList.remove('focused')">
                        
                        <!-- Animated Border -->
                        <div class="absolute bottom-0 left-0 w-full h-0.5 bg-stone-900 transform scale-x-0 group-focus-within:scale-x-100 transition-transform duration-500 origin-left rounded-full"></div>
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-sm text-rose-600 animate-shake">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Field dengan Interaksi -->
                <div class="group">
                    <label for="password" class="block text-xs font-medium text-stone-600 mb-1.5 transition-all duration-300 group-focus-within:text-stone-900">
                        Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-stone-400 group-focus-within:text-stone-700 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                               class="block w-full pl-10 pr-12 py-3.5 bg-stone-50 border border-stone-200 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all duration-300 hover:border-stone-400"
                               placeholder="••••••••">
                        
                        <!-- Toggle Password Visibility (Interactive) -->
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg id="eye-icon" class="h-5 w-5 text-stone-400 hover:text-stone-600 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-sm text-rose-600 animate-shake">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Interactive Checkbox & Forgot Password -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center cursor-pointer group">
                        <input id="remember-me" name="remember" type="checkbox"
                               class="h-4 w-4 rounded border-stone-300 text-stone-900 focus:ring-stone-900 cursor-pointer transition-all duration-200 hover:border-stone-600">
                        <span class="ml-2 block text-sm text-stone-600 group-hover:text-stone-900 transition-colors duration-200">
                            Remember me
                        </span>
                    </label>
                    
                    <a href="#" class="relative text-sm text-stone-600 hover:text-stone-900 transition-colors duration-200 overflow-hidden group">
                        <span>Forgot password?</span>
                        <span class="absolute bottom-0 left-0 w-full h-0.5 bg-stone-900 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-300"></span>
                    </a>
                </div>

                <!-- Submit Button dengan Efek Keren -->
                <div class="pt-2">
                    <button type="submit"
                            class="group relative w-full flex justify-center py-4 px-4 bg-gradient-to-r from-stone-800 to-stone-900 text-white text-sm font-medium rounded-xl overflow-hidden transform transition-all duration-300 hover:scale-[1.02] hover:shadow-xl active:scale-95">
                        
                        <!-- Background Animation -->
                        <span class="absolute inset-0 bg-gradient-to-r from-stone-700 to-stone-800 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></span>
                        
                        <!-- Shine Effect -->
                        <span class="absolute inset-0 -translate-x-full group-hover:translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent transition-transform duration-1000"></span>
                        
                        <!-- Button Content -->
                        <span class="relative flex items-center">
                            <svg class="w-5 h-5 mr-2 transform group-hover:rotate-12 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            Sign In
                        </span>
                    </button>
                </div>


            <!-- Interactive Credit dengan Animasi -->
            <div class="mt-6 relative group">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-stone-200"></div>
                </div>
                <div class="relative flex justify-center">
                    <span class="px-3 bg-white/80 text-stone-500 text-xs backdrop-blur-sm group-hover:text-stone-700 transition-colors duration-300"> 
                        crafted by  <span class="font-medium">Adli</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Animated Footer -->
        <p class="mt-6 text-center text-xs text-stone-400 animate-pulse">
            &copy; {{ date('Y') }} ApoteKita. Secure & encrypted
        </p>
    </div>
</div>

<!-- Custom CSS untuk Animasi Tambahan -->
<style>
    @keyframes loading {
        0% { left: -100%; }
        100% { left: 100%; }
    }
    
    .animate-loading {
        animation: loading 2s ease-in-out infinite;
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-2px); }
        20%, 40%, 60%, 80% { transform: translateX(2px); }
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
</style>

<!-- JavaScript untuk Interaktivitas -->
<script>
    // Toggle Password Visibility
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
        } else {
            passwordInput.type = 'password';
            eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
        }
    }

    // Parallax Effect on Mouse Move
    document.addEventListener('mousemove', (e) => {
        const moveX = (e.clientX - window.innerWidth / 2) * 0.01;
        const moveY = (e.clientY - window.innerHeight / 2) * 0.01;
        
        const backgroundElements = document.querySelectorAll('.absolute.inset-0.overflow-hidden > div');
        backgroundElements.forEach((el, index) => {
            el.style.transform = `translate(${moveX * (index + 1)}px, ${moveY * (index + 1)}px)`;
        });
    });

    // Input Focus Effects
    document.querySelectorAll('input').forEach(input => {
        input.addEventListener('focus', () => {
            input.closest('.group').classList.add('focused');
        });
        
        input.addEventListener('blur', () => {
            input.closest('.group').classList.remove('focused');
        });
    });
</script>
@endsection