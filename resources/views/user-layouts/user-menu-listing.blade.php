@extends('user-layouts.user-sidebar')

@section('container')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset('module/sweetalert2/sweetalert2.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/user-layouts/user-menu-listing.css') }}">

<!-- Form tersembunyi untuk CSRF token sebagai fallback -->
<form id="csrf-form" style="display: none;">
    @csrf
</form>

<div class="menu-listing-container">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-brown-800">Menu Kami</h1>
        <p class="text-gray-600">Pilihan menu terbaik untuk Anda</p>
    </div>

    <!-- Filter dan Pencarian -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <div class="flex flex-col md:flex-row gap-4 justify-between">
            <div class="flex-1">
                <input type="text" id="search-menu" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-amber-500 focus:border-amber-500" placeholder="Cari menu...">
            </div>
            <div class="flex-1">
                <select id="category-filter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-amber-500 focus:border-amber-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1">
                <select id="sort-menu" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-amber-500 focus:border-amber-500">
                    <option value="name-asc">Nama (A-Z)</option>
                    <option value="name-desc">Nama (Z-A)</option>
                    <option value="price-asc">Harga (Rendah-Tinggi)</option>
                    <option value="price-desc">Harga (Tinggi-Rendah)</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Menu Items Grid -->
    <div id="menu-container" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($menuItems as $menuItem)
        <div class="menu-item bg-white rounded-lg shadow-md overflow-hidden transition-transform duration-300 hover:shadow-lg hover:-translate-y-1 hover:scale-[1.02]" data-category="{{ $menuItem->category_id }}" data-id="{{ $menuItem->id }}">
            <div class="relative cursor-pointer menu-image" data-id="{{ $menuItem->id }}">
                @if($menuItem->image)
                    <img src="{{ asset($menuItem->image) }}" alt="{{ $menuItem->name }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <i class="fas fa-utensils text-gray-400 text-4xl"></i>
                    </div>
                @endif
                @if($menuItem->discount_price > 0)
                    <div class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                        {{ round((($menuItem->price - $menuItem->discount_price) / $menuItem->price) * 100) }}% OFF
                    </div>
                @endif
                @if($menuItem->is_available == 0)
                    <div class="absolute inset-0 bg-black bg-opacity-60 flex items-center justify-center">
                        <span class="text-white font-bold text-lg">Tidak Tersedia</span>
                    </div>
                @endif
            </div>
            <div class="p-4">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-lg font-bold text-brown-800 menu-name cursor-pointer menu-title" data-id="{{ $menuItem->id }}">{{ $menuItem->name }}</h3>
                    <div class="flex flex-col items-end">
                        <span class="text-sm font-medium text-gray-500">{{ $categories->find($menuItem->category_id)->name }}</span>
                        <span class="text-xs font-medium mt-1 px-2 py-1 rounded-full {{ $menuItem->is_available == 1 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $menuItem->is_available == 1 ? 'Tersedia' : 'Tidak Tersedia' }}
                        </span>
                    </div>
                </div>
                @if($menuItem->discount_price > 0)
                    <div class="flex items-center mb-2">
                        <span class="text-lg font-bold text-brown-800 mr-2">Rp {{ number_format($menuItem->discount_price, 0, ',', '.') }}</span>
                        <span class="text-sm text-gray-500 line-through">Rp {{ number_format($menuItem->price, 0, ',', '.') }}</span>
                    </div>
                @else
                    <div class="mb-2">
                        <span class="text-lg font-bold text-brown-800">Rp {{ number_format($menuItem->price, 0, ',', '.') }}</span>
                    </div>
                @endif
                <p class="text-gray-600 text-sm mb-4 menu-description">{{ Str::limit($menuItem->description, 100) }}</p>
                <div class="flex justify-between items-center">
                    <button class="order-now bg-amber-400 hover:bg-amber-500 text-brown-900 px-5 py-2 rounded-full text-base font-semibold transition duration-300 flex-grow mr-2" data-id="{{ $menuItem->id }}" {{ $menuItem->is_available == 0 ? 'disabled' : '' }} {{ $menuItem->is_available == 0 ? 'class=bg-gray-300 cursor-not-allowed' : '' }}>
                        {{ $menuItem->is_available == 1 ? 'Pesan' : 'Tidak Tersedia' }}
                    </button>
                    @if($menuItem->is_available == 1)
                    <button class="add-to-cart bg-brown-800 hover:bg-brown-700 text-amber-400 w-10 h-10 rounded-full flex items-center justify-center text-sm font-medium transition duration-300" data-id="{{ $menuItem->id }}">
                        <i class="fas fa-cart-plus"></i>
                    </button>
                    @else
                    <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-400">
                        <i class="fas fa-ban"></i>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- No Results Message -->
    <div id="no-results" class="hidden text-center py-10">
        <i class="fas fa-search text-gray-400 text-5xl mb-4"></i>
        <h3 class="text-xl font-bold text-gray-600 mb-2">Tidak Ada Menu Ditemukan</h3>
        <p class="text-gray-500">Silakan coba dengan kata kunci atau filter yang berbeda</p>
    </div>

    <!-- Menu Detail Modal -->
    <style>
        .modal-backdrop {
            background-color: rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(3px);
        }
    </style>
    <div id="menu-detail-modal" class="fixed inset-0 modal-backdrop z-50 items-center justify-center hidden">
        <!-- Modal container akan menggunakan display flex hanya ketika modal ditampilkan melalui JavaScript -->
        <div class="bg-white rounded-lg max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold text-brown-800" id="modal-menu-name"></h2>
                    <button id="close-modal" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="relative rounded-lg overflow-hidden mb-4">
                            <img id="modal-menu-image" src="" alt="" class="w-full h-auto object-cover rounded-lg">
                            <div id="modal-discount-badge" class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full hidden"></div>
                        </div>
                        <div id="modal-additional-images" class="grid grid-cols-4 gap-2"></div>
                    </div>
                    <div>
                        <div class="mb-4">
                            <span class="text-sm font-medium text-gray-500" id="modal-category"></span>
                        </div>
                        <div id="modal-price-container" class="mb-4"></div>
                        <div class="mb-6">
                            <h3 class="text-lg font-bold text-brown-800 mb-2">Deskripsi</h3>
                            <p class="text-gray-600" id="modal-description"></p>
                        </div>
                        <div id="modal-availability-container" class="mb-6">
                            <div class="flex items-center">
                                <span class="text-lg font-medium mr-2">Status:</span>
                                <span id="modal-availability-status" class="px-3 py-1 rounded-full text-sm font-medium"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('module/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ asset('js/user-layouts/user-menu-listing.js') }}"></script>
@endsection