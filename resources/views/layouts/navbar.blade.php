<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickServe - Cafe & Restaurant</title>
    <link href="{{ asset('css/tailwindcss-output/output.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-amber-50 font-sans">
    <nav class="bg-brown-900 shadow-lg fixed w-full z-10 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <a href="/" class="flex items-center">
                            <i class="fas fa-mug-hot text-2xl text-amber-400 mr-2"></i>
                            <span class="text-2xl font-bold text-amber-400 font-serif">QuickServe</span>
                        </a>
                    </div>
                    <div class="hidden sm:ml-8 sm:flex sm:space-x-8">
                        <a href="#beranda" class="text-amber-400 hover:text-amber-300 inline-flex items-center px-1 pt-1 border-b-2 border-amber-400 text-md font-medium transition duration-150 ease-in-out">
                            Beranda
                        </a>
                        <a href="#menu" class="border-transparent text-gray-200 hover:text-amber-300 hover:border-amber-300 inline-flex items-center px-1 pt-1 border-b-2 text-md font-medium transition duration-150 ease-in-out">
                            Menu
                        </a>
                        <a href="#layanan" class="border-transparent text-gray-200 hover:text-amber-300 hover:border-amber-300 inline-flex items-center px-1 pt-1 border-b-2 text-md font-medium transition duration-150 ease-in-out">
                            Layanan
                        </a>
                        <a href="#testimoni" class="border-transparent text-gray-200 hover:text-amber-300 hover:border-amber-300 inline-flex items-center px-1 pt-1 border-b-2 text-md font-medium transition duration-150 ease-in-out">
                            Testimoni
                        </a>
                        <a href="#kontak" class="border-transparent text-gray-200 hover:text-amber-300 hover:border-amber-300 inline-flex items-center px-1 pt-1 border-b-2 text-md font-medium transition duration-150 ease-in-out">
                            Kontak
                        </a>
                    </div>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center">
                    <a href="#reservasi" class="ml-3 px-4 py-2 bg-amber-400 text-brown-900 rounded-full font-medium hover:bg-amber-500 transition duration-150 ease-in-out shadow-md">
                        Reservasi Sekarang
                    </a>
                    <!-- Profile dropdown -->
                    <div class="ml-4 relative">
                        <div>
                            <button type="button" class="bg-amber-400 rounded-full flex text-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 p-1" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                <span class="sr-only">Buka menu pengguna</span>
                                <svg class="h-6 w-6 text-brown-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-brown-800 ring-1 ring-black ring-opacity-5 focus:outline-none hidden" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1" id="user-menu">
                            <a href="{{ route('login') }}" class="block px-4 py-2 text-sm text-amber-200 hover:bg-brown-700" role="menuitem">Masuk</a>
                            <a href="{{ route('register') }}" class="block px-4 py-2 text-sm text-amber-200 hover:bg-brown-700" role="menuitem">Daftar</a>
                        </div>
                    </div>
                </div>
                <div class="-mr-2 flex items-center sm:hidden">
                    <!-- Mobile menu button -->
                    <button type="button" class="inline-flex items-center justify-center p-2 rounded-md text-amber-400 hover:text-amber-300 hover:bg-brown-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-amber-400" aria-controls="mobile-menu" aria-expanded="false" id="mobile-menu-button">
                        <span class="sr-only">Buka menu utama</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu, show/hide based on menu state. -->
        <div class="sm:hidden hidden" id="mobile-menu">
            <div class="pt-2 pb-3 space-y-1 bg-brown-800">
                <a href="#beranda" class="bg-brown-700 border-amber-400 text-amber-400 block pl-3 pr-4 py-2 border-l-4 text-base font-medium">Beranda</a>
                <a href="#menu" class="border-transparent text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 block pl-3 pr-4 py-2 border-l-4 text-base font-medium">Menu</a>
                <a href="#layanan" class="border-transparent text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 block pl-3 pr-4 py-2 border-l-4 text-base font-medium">Layanan</a>
                <a href="#testimoni" class="border-transparent text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 block pl-3 pr-4 py-2 border-l-4 text-base font-medium">Testimoni</a>
                <a href="#kontak" class="border-transparent text-gray-200 hover:bg-brown-700 hover:border-amber-300 hover:text-amber-300 block pl-3 pr-4 py-2 border-l-4 text-base font-medium">Kontak</a>
                <a href="#reservasi" class="bg-amber-400 text-brown-900 block mx-3 my-2 px-4 py-2 rounded-md text-base font-medium text-center shadow-md">Reservasi Sekarang</a>
            </div>
            <div class="pt-4 pb-3 border-t border-brown-700 bg-brown-800">
                <div class="flex items-center px-4">
                    <div class="flex-shrink-0">
                        <svg class="h-10 w-10 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <div class="text-base font-medium text-amber-200">Pengguna</div>
                        <div class="text-sm font-medium text-gray-300">user@example.com</div>
                    </div>
                </div>
                <div class="mt-3 space-y-1">
                    <a href="{{ route('login') }}" class="block px-4 py-2 text-base font-medium text-gray-200 hover:text-amber-300 hover:bg-brown-700">Masuk</a>
                    <a href="{{ route('register') }}" class="block px-4 py-2 text-base font-medium text-gray-200 hover:text-amber-300 hover:bg-brown-700">Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="pt-20">
        @yield('container')
    </main>

    <script src="{{ asset('js/layouts/navbar.js') }}"></script>
<style>
    .bg-brown-800 {
        background-color: #3c2a21;
    }
    .bg-brown-900 {
        background-color: #1a1207;
    }
    .bg-brown-700 {
        background-color: #5c3d2e;
    }
    .text-brown-900 {
        color: #1a1207;
    }
</style>
</body>
</html>