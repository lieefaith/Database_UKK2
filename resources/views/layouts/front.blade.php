@extends('layouts.app')

@section('content')
    <!-- Clean Header -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-sm border-b border-stone-200" x-data="{ mobileMenuOpen: false }">
        <nav class="container mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-18">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('landing') }}" class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-stone-900 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                        </div>
                        <span class="text-lg font-semibold tracking-tight">Apotekita</span>
                    </a>
                </div>

                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('landing') }}"
                        class="text-stone-600 hover:text-stone-900 text-sm font-medium transition-colors {{ request()->routeIs('landing') ? 'text-stone-900' : '' }}">
                        Beranda
                    </a>

                    <a href="{{ route('about.profil') }}"
                        class="text-stone-600 hover:text-stone-900 text-sm font-medium transition-colors">
                        Tentang
                    </a>

                    <!-- Products Dropdown -->
                    <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="flex items-center gap-1 text-stone-600 hover:text-stone-900 text-sm font-medium transition-colors">
                            <span>Produk</span>
                            <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open" x-transition
                            class="absolute top-full left-0 mt-2 w-52 bg-white rounded-xl border border-stone-200 py-2 shadow-sm z-50">
                            @foreach (App\Models\JenisObat::all() as $category)
                                <a href="{{ route('products.index', ['jenis' => $category->id]) }}"
                                    class="block px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50 hover:text-stone-900 transition-colors">
                                    {{ $category->jenis }}
                                </a>
                            @endforeach
                            <div class="border-t border-stone-100 my-1"></div>
                            <a href="{{ route('products.index') }}"
                                class="block px-4 py-2.5 text-sm font-medium text-stone-900 hover:bg-stone-50">
                                Lihat Semua →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Side -->
                <div class="flex items-center gap-3">
                    @auth('pelanggan')
                        <a href="{{ route('cart.index') }}" class="relative p-2.5 text-stone-600 hover:text-stone-900 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            @php $cartCount = App\Models\Keranjang::where('id_pelanggan', Auth::guard('pelanggan')->id())->count(); @endphp
                            @if ($cartCount > 0)
                                <span class="absolute -top-0.5 -right-0.5 bg-stone-900 text-white text-[10px] font-medium rounded-full w-4.5 h-4.5 flex items-center justify-center">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    @endauth

                    @if (Auth::guard('pelanggan')->check() || Auth::check())
                        <div class="relative" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open" class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-stone-50 transition-colors">
                                @if (Auth::guard('pelanggan')->check())
                                    @php $pelanggan = Auth::guard('pelanggan')->user(); @endphp
                                    @if($pelanggan->foto)
                                        <img src="{{ asset('storage/' . $pelanggan->foto) }}" class="w-8 h-8 rounded-full object-cover">
                                    @else
                                        <div class="w-8 h-8 bg-stone-200 rounded-full flex items-center justify-center text-stone-700 text-sm font-medium">
                                            {{ strtoupper(substr($pelanggan->nama_pelanggan, 0, 1)) }}
                                        </div>
                                    @endif
                                @else
                                    <div class="w-8 h-8 bg-stone-200 rounded-full flex items-center justify-center text-stone-700 text-sm font-medium">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                @endif
                                <svg class="w-4 h-4 text-stone-500 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="open" x-transition
                                class="absolute right-0 mt-2 w-56 bg-white rounded-xl border border-stone-200 py-1.5 shadow-sm z-50">
                                @if (Auth::check() && !Auth::guard('pelanggan')->check())
                                    <a href="{{ route('dashboard') }}" class="block px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">Dashboard</a>
                                @endif
                                @auth('pelanggan')
                                    <a href="{{ route('cart.index') }}" class="block px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">Keranjang</a>
                                    <a href="{{ route('pelanggan.orders.index') }}" class="block px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">Pesanan</a>
                                    <a href="{{ route('pelanggan.profil.index') }}" class="block px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">Akun</a>
                                @endauth
                                <div class="border-t border-stone-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">Logout</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-stone-700 hover:text-stone-900 text-sm font-medium transition-colors px-3 py-2">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-stone-900 text-white text-sm font-medium px-4 py-2.5 rounded-lg hover:bg-stone-800 transition-colors">Daftar</a>
                    @endif

                    <!-- Mobile Menu Button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 text-stone-600 hover:text-stone-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            :d="mobileMenuOpen ? 'M6 18L18 6M6 6l12 12' : 'M4 6h16M4 12h16M4 18h16'" />
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen" x-transition class="md:hidden py-4 border-t border-stone-200">
                <div class="space-y-1">
                    <a href="{{ route('landing') }}" class="block px-4 py-2.5 text-stone-700 hover:bg-stone-50 rounded-lg">Beranda</a>
                    <a href="{{ route('products.index') }}" class="block px-4 py-2.5 text-stone-700 hover:bg-stone-50 rounded-lg">Produk</a>
                    <a href="{{ route('about.profil') }}" class="block px-4 py-2.5 text-stone-700 hover:bg-stone-50 rounded-lg">Tentang</a>
                    @guest
                        <div class="border-t border-stone-200 my-2 pt-2">
                            <a href="{{ route('login') }}" class="block px-4 py-2.5 text-stone-700">Masuk</a>
                            <a href="{{ route('register') }}" class="block px-4 py-2.5 text-stone-900 font-medium">Daftar</a>
                        </div>
                    @endguest
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="min-h-screen pt-18">
        @yield('main')
    </main>

    <!-- Clean Footer -->
    <footer class="bg-stone-50 border-t border-stone-200 mt-24">
        <div class="container mx-auto px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <!-- Brand -->
                <div class="md:col-span-1">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-stone-900 rounded-md flex items-center justify-center">
                            <svg class="w-4.5 h-4.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                        </div>
                        <span class="text-base font-semibold">ApoteKita</span>
                    </div>
                    <p class="text-stone-600 text-sm leading-relaxed">
                        Apotek online terpercaya untuk kebutuhan kesehatan keluarga Indonesia.
                    </p>
                </div>

                <!-- Links -->
                <div>
                    <h4 class="font-medium text-stone-900 mb-4 text-sm">Menu</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('landing') }}" class="text-stone-600 hover:text-stone-900 transition-colors">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-stone-600 hover:text-stone-900 transition-colors">Produk</a></li>
                        <li><a href="{{ route('about.profil') }}" class="text-stone-600 hover:text-stone-900 transition-colors">Tentang Kami</a></li>
                    </ul>
                </div>

                <!-- Legal -->
                <div>
                    <h4 class="font-medium text-stone-900 mb-4 text-sm">Legal</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="#" class="text-stone-600 hover:text-stone-900 transition-colors">Kebijakan Privasi</a></li>
                        <li><a href="#" class="text-stone-600 hover:text-stone-900 transition-colors">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="text-stone-600 hover:text-stone-900 transition-colors">Kebijakan Pengembalian</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="font-medium text-stone-900 mb-4 text-sm">Kontak</h4>
                    <ul class="space-y-3 text-sm text-stone-600">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4.5 h-4.5 flex-shrink-0 text-stone-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Jl. Sehat No. 123, Jakarta Selatan</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4.5 h-4.5 flex-shrink-0 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>halo@apoteKita.id</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4.5 h-4.5 flex-shrink-0 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>021-1234-5678</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom -->
            <div class="border-t border-stone-200 mt-12 pt-6 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-stone-600 text-xs">© {{ date('Y') }} ApoteKita. All rights reserved.</p>
                <div class="flex items-center gap-5">
                    <a href="#" class="text-stone-400 hover:text-stone-600 transition-colors" aria-label="Instagram">
                        <svg class="w-4.5 h-4.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="#" class="text-stone-400 hover:text-stone-600 transition-colors" aria-label="Twitter">
                        <svg class="w-4.5 h-4.5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Flash Messages (Clean Style) -->
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
            class="fixed top-5 right-5 z-50 max-w-sm">
            <div class="bg-white border border-stone-200 rounded-xl p-4 shadow-sm flex items-start gap-3">
                <svg class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-sm text-stone-700">{{ session('success') }}</p>
                <button @click="show = false" class="ml-auto text-stone-400 hover:text-stone-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
            class="fixed top-5 right-5 z-50 max-w-sm">
            <div class="bg-white border border-stone-200 rounded-xl p-4 shadow-sm flex items-start gap-3">
                <svg class="w-5 h-5 text-rose-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-sm text-stone-700">{{ session('error') }}</p>
                <button @click="show = false" class="ml-auto text-stone-400 hover:text-stone-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </div>
    @endif
@endsection

@include('partials.chat-widget')