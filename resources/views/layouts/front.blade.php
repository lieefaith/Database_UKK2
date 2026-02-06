@extends('layouts.app')

@section('content')
    <!-- Header/Navigation -->
    <header class="fixed w-full top-0 z-50 bg-white shadow-sm" x-data="{ mobileMenuOpen: false }">
        <nav class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('landing') }}" class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-gray-900">Apotek<span class="text-blue-600">Sehat</span></span>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('landing') }}"
                        class="text-gray-700 hover:text-blue-600 font-medium transition-colors {{ request()->routeIs('landing') ? 'text-blue-600' : '' }}">
                        Home
                    </a>

                    <!-- Products Dropdown -->
                    <div class="relative group" x-data="{ open: false }" @mouseenter="open = true"
                        @mouseleave="open = false">
                        <button
                            class="flex items-center space-x-1 text-gray-700 hover:text-blue-600 font-medium transition-colors">
                            <span>Products</span>
                            <svg class="w-4 h-4" :class="{ 'transform rotate-180': open }" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open" x-transition
                            class="absolute top-full left-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 border border-gray-100 z-50">
                            @foreach (App\Models\JenisObat::all() as $category)
                                <a href="{{ route('products.index', ['jenis' => $category->id]) }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                    {{ $category->jenis }}
                                </a>
                            @endforeach
                            <div class="border-t border-gray-100 my-1"></div>
                            <a href="{{ route('products.index') }}"
                                class="block px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 font-medium">
                                Lihat Semua Produk
                            </a>
                        </div>
                    </div>

                    <!-- About Dropdown -->
                    <div class="relative group" x-data="{ open: false }" @mouseenter="open = true"
                        @mouseleave="open = false">
                        <button
                            class="flex items-center space-x-1 text-gray-700 hover:text-blue-600 font-medium transition-colors">
                            <span>Tentang Kami</span>
                            <svg class="w-4 h-4" :class="{ 'transform rotate-180': open }" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open" x-transition
                            class="absolute top-full left-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 border border-gray-100 z-50">
                            <a href="{{ route('about.profil') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                Profil Perusahaan
                            </a>
                            <a href="{{ route('about.visi-misi') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                Visi & Misi
                            </a>
                            <a href="{{ route('about.sejarah') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                Sejarah Perusahaan
                            </a>
                        </div>
                    </div>


                </div>

                <!-- Right Side: Auth & Hamburger -->
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <!-- Auth Buttons / User Menu -->
                    <div class="flex items-center space-x-3 sm:space-x-4">
                        @auth('pelanggan')
                            <a href="{{ route('cart.index') }}"
                                class="relative p-2 text-gray-700 hover:text-blue-600 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                @php
                                    $cartCount = App\Models\Keranjang::where(
                                        'id_pelanggan',
                                        '=',
                                        Auth::guard('pelanggan')->id(),
                                        'and'
                                    )->count();
                                @endphp
                                @if ($cartCount > 0)
                                    <span
                                        class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </a>
                        @endauth
    
                        @if (Auth::guard('pelanggan')->check() || Auth::check())
                            <!-- User Dropdown -->
                            <div class="relative" x-data="{ open: false }" @click.away="open = false">
                                <button @click="open = !open"
                                    class="flex items-center space-x-2 p-2 rounded-lg hover:bg-gray-100 transition-colors">
                                    @if (Auth::guard('pelanggan')->check())
                                        @php
                                            $pelanggan = Auth::guard('pelanggan')->user();
                                        @endphp
                                        @if($pelanggan->foto)
                                            <img src="{{ asset('storage/' . $pelanggan->foto) }}" alt="{{ $pelanggan->nama_pelanggan }}" 
                                                class="w-8 h-8 rounded-full object-cover">
                                        @else
                                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                                                {{ strtoupper(substr($pelanggan->nama_pelanggan, 0, 1)) }}
                                            </div>
                                        @endif
                                    @else
                                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <span class="hidden md:inline text-sm font-medium text-gray-700">
                                        @if (Auth::guard('pelanggan')->check())
                                            {{ Auth::guard('pelanggan')->user()->nama_pelanggan }}
                                        @else
                                            {{ Auth::user()->name }}
                                        @endif
                                    </span>
                                    <svg class="w-4 h-4 text-gray-500" :class="{ 'transform rotate-180': open }" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
    
                                <div x-show="open" x-transition
                                    class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 border border-gray-100 z-50">
                                    @if (Auth::check() && !Auth::guard('pelanggan')->check())
                                        <a href="{{ route('dashboard') }}"
                                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                <span>Dashboard</span>
                                            </div>
                                        </a>
                                    @endif
    
                                    @auth('pelanggan')
                                        <a href="{{ route('cart.index') }}"
                                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                                <span>Keranjang Saya</span>
                                            </div>
                                        </a>
    
                                        <a href="{{ route('pelanggan.orders.index') }}"
                                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                                </svg>
                                                <span>Riwayat Pesanan</span>
                                            </div>
                                        </a>
                                        
                                        <a href="{{ route('pelanggan.profil.index') }}"
                                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                <span>Pengaturan Akun</span>
                                            </div>
                                        </a>
                                    @endauth
    
                                    <div class="border-t border-gray-100 my-1"></div>
    
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                                </svg>
                                                <span>Logout</span>
                                            </div>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <!-- Login/Register Buttons -->
                            <a href="{{ route('login') }}"
                                class="text-gray-700 hover:text-blue-600 font-medium transition-colors">
                                Login
                            </a>
                            <a href="{{ route('register') }}"
                                class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm">
                                Daftar
                            </a>
                        @endif
                    </div>
    
                    <!-- Mobile menu button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="md:hidden p-2 rounded-md text-gray-700 hover:text-blue-600 hover:bg-gray-100 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                :d="mobileMenuOpen ? 'M6 18L18 6M6 6l12 12' : 'M4 6h16M4 12h16M4 18h16'" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile menu -->
            <div x-show="mobileMenuOpen" x-transition class="md:hidden py-4 border-t border-gray-100">
                <div class="space-y-2">
                    <a href="{{ route('landing') }}"
                        class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                        Home
                    </a>

                    <!-- Mobile Products -->
                    <div class="px-3 py-2">
                        <div class="font-medium text-gray-900 mb-2">Products</div>
                        <div class="space-y-1 pl-3">
                            @foreach (App\Models\JenisObat::all() as $category)
                                <a href="{{ route('products.index', ['jenis' => $category->id]) }}"
                                    class="block py-1 text-sm text-gray-600 hover:text-blue-600">
                                    {{ $category->jenis }}
                                </a>
                            @endforeach
                            <a href="{{ route('products.index') }}" class="block py-1 text-sm text-blue-600 font-medium">
                                Lihat Semua
                            </a>
                        </div>
                    </div>

                    <!-- Mobile About -->
                    <div class="px-3 py-2">
                        <div class="font-medium text-gray-900 mb-2">Tentang Kami</div>
                        <div class="space-y-1 pl-3">
                            <a href="{{ route('about.profil') }}"
                                class="block py-1 text-sm text-gray-600 hover:text-blue-600">
                                Profil Perusahaan
                            </a>
                            <a href="{{ route('about.visi-misi') }}"
                                class="block py-1 text-sm text-gray-600 hover:text-blue-600">
                                Visi & Misi
                            </a>
                            <a href="{{ route('about.sejarah') }}"
                                class="block py-1 text-sm text-gray-600 hover:text-blue-600">
                                Sejarah Perusahaan
                            </a>
                        </div>
                    </div>


                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="min-h-screen pt-16">
        @yield('main')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-12 pb-8">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div>
                    <h3 class="text-lg font-bold mb-4">ApotekSehat</h3>
                    <p class="text-gray-400 text-sm">
                        Layanan apotek sehat terpercaya dengan obat-obatan berkualitas dan layanan 24 jam.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('landing') }}" class="text-gray-400 hover:text-white text-sm">Home</a></li>
                        <li><a href="{{ route('products.index') }}"
                                class="text-gray-400 hover:text-white text-sm">Products</a></li>
                        <li><a href="{{ route('about.profil') }}" class="text-gray-400 hover:text-white text-sm">Tentang
                                Kami</a></li>
                    </ul>
                </div>

                <!-- About -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Tentang</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('about.profil') }}" class="text-gray-400 hover:text-white text-sm">Profil
                                Perusahaan</a></li>
                        <li><a href="{{ route('about.visi-misi') }}" class="text-gray-400 hover:text-white text-sm">Visi
                                & Misi</a></li>
                        <li><a href="{{ route('about.sejarah') }}"
                                class="text-gray-400 hover:text-white text-sm">Sejarah</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>+62 812 3456 7890</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>info@apoteksehat.com</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Jl. Kesehatan No. 123, Jakarta</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Bottom Footer -->
        <div class="col-span-1 md:col-span-4 pt-8 border-t border-gray-800 mt-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm">
                    &copy; {{ date('Y') }} ApotekSehat. All rights reserved.
                </p>
            </div>
        </div>
        </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Mobile menu state
        document.addEventListener('alpine:init', () => {
            Alpine.data('app', () => ({
                mobileMenuOpen: false,

                init() {
                    // Any initialization code
                },

                closeMobileMenu() {
                    this.mobileMenuOpen = false;
                }
            }));
        });
    </script>



    <!-- Flash Messages -->
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
            class="fixed top-4 right-4 z-50 max-w-sm w-full">
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg shadow-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm text-green-700">{{ session('success') }}</p>
                    </div>
                    <div class="ml-auto pl-3">
                        <div class="-mx-1.5 -my-1.5">
                            <button @click="show = false" type="button"
                                class="inline-flex bg-green-50 rounded-md p-1.5 text-green-500 hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-green-50 focus:ring-green-600">
                                <span class="sr-only">Dismiss</span>
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                    fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
            class="fixed top-4 right-4 z-50 max-w-sm w-full">
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm text-red-700">{{ session('error') }}</p>
                    </div>
                    <div class="ml-auto pl-3">
                        <div class="-mx-1.5 -my-1.5">
                            <button @click="show = false" type="button"
                                class="inline-flex bg-red-50 rounded-md p-1.5 text-red-500 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-red-50 focus:ring-red-600">
                                <span class="sr-only">Dismiss</span>
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                    fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@include('partials.chat-widget')

@push('scripts')
    <script>
        // Auto-hide flash messages
        setTimeout(() => {
            const alerts = document.querySelectorAll('[x-data*="show"]');
            alerts.forEach(alert => {
                alert.style.display = 'none';
            });
        }, 5000);
    </script>
@endpush
