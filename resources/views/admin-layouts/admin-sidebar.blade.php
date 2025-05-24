<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>QuickServe - Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('module/tippy/tippy.css') }}">
    <link href="{{ asset('css/tailwindcss-output/output.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('module/sweetalert2/sweetalert2.min.css') }}">
    <link href="{{ asset('css/admin-layouts/admin-sidebar.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-amber-50 font-sans">
    <div class="flex">
        <!-- Sidebar untuk desktop - hanya terlihat di layar besar -->
        <div class="bg-brown-800 w-64 fixed h-screen shadow-lg hidden lg:block transition-all duration-300" id="user-sidebar">
            <div class="flex-shrink-0 flex items-center p-4 border-b border-brown-700">
                <a href="/admin" class="flex items-center">
                    <i class="fas fa-mug-hot text-2xl text-amber-400 mr-2"></i>
                    <span class="text-2xl font-bold text-amber-400 font-serif">QuickServe</span>
                </a>
            </div>
            <!-- Profile -->
            <div class="mt-4 border-b border-brown-700 p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-10 w-10 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <div class="text-base font-medium text-amber-200">{{ Auth::user()->fullname ?? 'Admin' }}</div>
                        <div class="text-sm font-medium text-gray-300">{{ Auth::user()->phone ?? 'admin@example.com' }}</div>
                    </div>
                </div>
            </div>
            
            <!-- Navigation Menu -->
            <div class="mt-4 px-2">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-base text-amber-400 border-l-4 border-amber-400 bg-brown-700 font-medium">
                    <i class="fas fa-chart-line mr-2"></i> Dasbor
                </a>
                <a href="{{ route('menu.index') }}" class="block px-4 py-2 text-base {{ request()->routeIs('menu.index') || request()->routeIs('menu.create') || request()->routeIs('menu.edit') ? 'text-amber-400 border-amber-400 bg-brown-700' : 'text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-transparent' }} border-l-4 font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-utensils mr-2"></i> Kelola Menu
                </a>
                <a href="#" class="block px-4 py-2 text-base text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-l-4 border-transparent font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-shopping-cart mr-2"></i> Pesanan Masuk
                </a>
                <a href="#" class="block px-4 py-2 text-base text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-l-4 border-transparent font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-calendar-alt mr-2"></i> Reservasi
                </a>
                <a href="#" class="block px-4 py-2 text-base text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-l-4 border-transparent font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-tags mr-2"></i> Voucher & Promo
                </a>
                <a href="#" class="block px-4 py-2 text-base text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-l-4 border-transparent font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-chart-bar mr-2"></i> Laporan Penjualan
                </a>
                <a href="#" class="block px-4 py-2 text-base text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-l-4 border-transparent font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-users mr-2"></i> Manajemen Pengguna
                </a>
                <a href="#" class="block px-4 py-2 text-base text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-l-4 border-transparent font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-star mr-2"></i> Ulasan & Feedback
                </a>
                <a href="#" class="flex items-center justify-between px-4 py-2 text-base text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-l-4 border-transparent font-medium transition duration-150 ease-in-out">
                    <span><i class="fas fa-bell mr-2"></i> Manajemen Notifikasi</span>
                    <span class="bg-amber-400 text-brown-900 rounded-full text-xs px-2 py-1">5</span>
                </a>
                <a href="#" class="block px-4 py-2 text-base text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-l-4 border-transparent font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-user-circle mr-2"></i> Profil
                </a>
            </div>
            
            <!-- Logout -->
            <div class="absolute bottom-0 w-full p-4 border-t border-brown-700">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-amber-400 text-brown-900 rounded-full font-medium hover:bg-amber-500 transition duration-150 ease-in-out shadow-md">
                        <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- Mobile sidebar (tersembunyi secara default) -->
        <div class="bg-brown-800 w-64 fixed h-screen shadow-lg z-30 transform -translate-x-full transition-transform duration-300 ease-in-out lg:hidden" id="mobile-sidebar">
            <div class="flex justify-between items-center p-4 border-b border-brown-700">
                <a href="/admin" class="flex items-center">
                    <i class="fas fa-mug-hot text-2xl text-amber-400 mr-2"></i>
                    <span class="text-2xl font-bold text-amber-400 font-serif">QuickServe</span>
                </a>
                <button type="button" class="text-amber-400 hover:text-amber-300 focus:outline-none" id="close-sidebar">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <div class="mt-4 border-b border-brown-700 p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-10 w-10 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <div class="text-base font-medium text-amber-200">{{ Auth::user()->fullname ?? 'Admin' }}</div>
                        <div class="text-sm font-medium text-gray-300">{{ Auth::user()->phone ?? 'admin@example.com' }}</div>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 px-2">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-base text-amber-400 border-l-4 border-amber-400 bg-brown-700 font-medium">
                    <i class="fas fa-chart-line mr-2"></i> Dasbor
                </a>
                <a href="{{ route('menu.index') }}" class="block px-4 py-2 text-base {{ request()->routeIs('menu.index') || request()->routeIs('menu.create') || request()->routeIs('menu.edit') ? 'text-amber-400 border-amber-400 bg-brown-700' : 'text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-transparent' }} border-l-4 font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-utensils mr-2"></i> Kelola Menu
                </a>
                <a href="#" class="block px-4 py-2 text-base text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-l-4 border-transparent font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-shopping-cart mr-2"></i> Pesanan Masuk
                </a>
                <a href="#" class="block px-4 py-2 text-base text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-l-4 border-transparent font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-calendar-alt mr-2"></i> Reservasi
                </a>
                <a href="#" class="block px-4 py-2 text-base text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-l-4 border-transparent font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-tags mr-2"></i> Voucher & Promo
                </a>
                <a href="#" class="block px-4 py-2 text-base text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-l-4 border-transparent font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-chart-bar mr-2"></i> Laporan Penjualan
                </a>
                <a href="#" class="block px-4 py-2 text-base text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-l-4 border-transparent font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-users mr-2"></i> Manajemen Pengguna
                </a>
                <a href="#" class="block px-4 py-2 text-base text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-l-4 border-transparent font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-star mr-2"></i> Ulasan & Feedback
                </a>
                <a href="#" class="block px-4 py-2 text-base text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-l-4 border-transparent font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-bell mr-2"></i> Manajemen Notifikasi
                </a>
                <a href="#" class="block px-4 py-2 text-base text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 border-l-4 border-transparent font-medium transition duration-150 ease-in-out">
                    <i class="fas fa-user-circle mr-2"></i> Profil
                </a>
            </div>
            
            <div class="absolute bottom-0 w-full p-4 border-t border-brown-700">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-amber-400 text-brown-900 rounded-full font-medium hover:bg-amber-500 transition duration-150 ease-in-out shadow-md">
                        <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- Overlay untuk sidebar mobile -->
        <div class="fixed inset-0 bg-black opacity-0 pointer-events-none transition-opacity duration-300 z-10" id="sidebar-overlay"></div>

        <div class="w-full">
            <!-- Navbar mobile -->
            <nav class="bg-brown-900 shadow-lg w-full z-10 transition-all duration-300 lg:hidden">
                <div class="px-4 py-3 flex justify-between items-center">
                    <div class="flex items-center">
                        <button class="text-amber-400 hover:text-amber-300 focus:outline-none mr-3" id="toggle-sidebar">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <a href="/admin" class="flex items-center">
                            <i class="fas fa-mug-hot text-2xl text-amber-400 mr-2"></i>
                            <span class="text-2xl font-bold text-amber-400 font-serif">QuickServe</span>
                        </a>
                    </div>
                    <div class="relative">
                        <button type="button" class="bg-amber-400 rounded-full flex text-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 p-1" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                            <span class="sr-only">Buka menu pengguna</span>
                            <svg class="h-6 w-6 text-brown-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </button>
                        <div class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-brown-800 ring-1 ring-black ring-opacity-5 focus:outline-none hidden" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1" id="user-menu">
                            <a href="#" class="block px-4 py-2 text-sm text-amber-200 hover:bg-brown-700" role="menuitem">Profil</a>
                            <a href="#" class="block px-4 py-2 text-sm text-amber-200 hover:bg-brown-700" role="menuitem">Notifikasi</a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-amber-200 hover:bg-brown-700" role="menuitem">Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Content area -->
            <main class="pt-4 lg:pt-0 lg:pl-64">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    @yield('container')
                </div>
            </main>
        </div>
    </div>
    <script src="https://unpkg.com/@popperjs/core@2"></script>
    <script src="{{ asset('module/tippy/tippy.umd.min.js') }}"></script>
    <script src="{{ asset('module/chartjs/chart.umd.js') }}"></script>
    <script src="{{ asset('module/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('js/admin-layouts/admin-sidebar.js') }}"></script>
    <script>
        // Script tambahan untuk memastikan sidebar tertutup saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            const mobileSidebar = document.getElementById('mobile-sidebar');
            if (mobileSidebar) {
                mobileSidebar.classList.add('-translate-x-full');
            }
            const sidebarOverlay = document.getElementById('sidebar-overlay');
            if (sidebarOverlay) {
                sidebarOverlay.classList.remove('opacity-50');
                sidebarOverlay.classList.add('pointer-events-none');
            }
        });
    </script>
</body>
</html>
