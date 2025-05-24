@extends('admin-layouts.admin-sidebar')

@section('container')
<link rel="stylesheet" href="{{ asset('css/admin-layouts/menu-management.css') }}">

<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-brown-900">Kelola Menu</h1>
        <a href="{{ route('menu.create') }}" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-md flex items-center transition-colors duration-300">
            <i class="fas fa-plus mr-2"></i> Tambah Menu Baru
        </a>
    </div>

    <!-- Filter dan Pencarian -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">
        <div class="flex items-center space-x-4">
            <select id="filterKategori" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-md p-2">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            <select id="filterStatus" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-md p-2">
                <option value="">Semua Status</option>
                <option value="tersedia">Tersedia</option>
                <option value="habis">Habis</option>
            </select>
        </div>
        <div class="relative">
            <input type="text" id="pencarianMenu" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-md pl-10 pr-4 py-2 w-full md:w-64" placeholder="Cari menu...">
            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        </div>
    </div>


    <div id="menuCardsContainer" class="menu-cards-container">
        @php
            $menuByCategory = $menuItems->groupBy('category_id');
        @endphp

        @if($menuItems->isEmpty())
            <div class="text-center py-10 bg-gray-50 rounded-lg">
                <p class="text-gray-500">Belum ada data menu</p>
            </div>
        @else
            @foreach($categories as $category)
                @if($menuByCategory->has($category->id) && $menuByCategory[$category->id]->count() > 0)
                    <!-- Header Kategori dengan Garis Pemisah -->
                    <div class="category-divider mb-6 mt-8">
                        <h2 class="category-title text-xl font-bold text-brown-800 mb-4">{{ $category->name }}</h2>
                        <div class="category-line"></div>
                    </div>

                    <!-- Grid untuk Kategori Ini -->
                    <div class="menu-grid">
                        @foreach($menuByCategory[$category->id] as $item)
                            <div class="menu-card card-menu" data-category="{{ $category->id }}" data-status="{{ $item->is_available ? 'tersedia' : 'habis' }}" data-name="{{ $item->name }}">
                                <div class="menu-card-inner bg-white rounded-lg shadow-md overflow-hidden">
                                    <!-- Status Badge -->
                                    <div class="absolute top-3 right-3 z-10">
                                        <span class="status-badge px-2 py-1 rounded-full text-xs {{ $item->is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $item->is_available ? 'Tersedia' : 'Habis' }}
                                        </span>
                                    </div>
                                    
                                    <!-- Menu Image -->
                                    <div class="menu-image-container overflow-hidden relative">
                                        <img src="{{ asset($item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                    </div>
                                    
                                    <!-- Menu Info -->
                                    <div class="p-4 flex-grow">
                                        <h3 class="text-lg font-semibold text-brown-900 mb-1">{{ $item->name }}</h3>
                                        <div class="flex justify-between items-center mb-3">
                                            <div>
                                                @if($item->discount_price > 0)
                                                <span class="text-gray-500 text-sm line-through">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                                <span class="text-amber-600 font-bold block">Rp {{ number_format($item->discount_price, 0, ',', '.') }}</span>
                                                @else
                                                <span class="text-amber-600 font-bold">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                                @endif
                                            </div>
                                            <span class="px-2 py-1 rounded-full text-xs bg-amber-100 text-amber-800">
                                                {{ $category->name }}
                                            </span>
                                        </div>
                                        @if($item->description)
                                        <p class="text-gray-700 mb-3 text-sm line-clamp-2 h-10 overflow-hidden">{{ $item->description }}</p>
                                        @endif
                                        
                                        <!-- Action Buttons -->
                                        <div class="flex mt-auto pt-3 border-t border-gray-200">
                                            <div class="flex space-x-2 w-full">
                                                <a href="{{ route('menu.edit', $item->id) }}" class="bg-amber-400 hover:bg-amber-500 text-white p-1 rounded-md flex-1 action-button text-center">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <button class="deleteMenuBtn bg-red-500 hover:bg-red-600 text-white p-1 rounded-md flex-1 action-button" data-id="{{ $item->id }}">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endforeach
        @endif
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $menuItems->links() }}
    </div>
</div>

<!-- Modal Tambah/Edit Menu -->
<div id="menuModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
        <div class="border-b px-6 py-4 flex justify-between items-center">
            <h3 id="modalTitle" class="text-xl font-bold text-brown-900">Tambah Menu Baru</h3>
            <button id="closeModalBtn" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="menuForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="menuId" name="id">
            <div class="px-6 py-4 space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Menu</label>
                    <input type="text" id="name" name="name" class="w-full border border-gray-300 rounded-md p-2" required>
                </div>
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select id="category_id" name="category_id" class="w-full border border-gray-300 rounded-md p-2" required>
                        @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                    <input type="number" id="price" name="price" class="w-full border border-gray-300 rounded-md p-2" required>
                </div>
                <div>
                    <label for="discount_price" class="block text-sm font-medium text-gray-700 mb-1">Harga Diskon (Rp)</label>
                    <input type="number" id="discount_price" name="discount_price" class="w-full border border-gray-300 rounded-md p-2" value="0">
                    <p class="text-xs text-gray-500 mt-1">Biarkan 0 jika tidak ada diskon</p>
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea id="description" name="description" rows="3" class="w-full border border-gray-300 rounded-md p-2"></textarea>
                </div>
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Gambar Menu</label>
                    <div class="flex items-center space-x-4">
                        <div id="imagePreviewContainer" class="hidden">
                            <img id="imagePreview" class="w-20 h-20 object-cover rounded-md" src="" alt="Preview gambar">
                        </div>
                        <input type="file" id="image" name="image" class="border border-gray-300 rounded-md p-2" accept="image/*">
                    </div>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" id="is_available" name="is_available" class="h-4 w-4 text-amber-500 focus:ring-amber-400 border-gray-300 rounded">
                    <label for="is_available" class="ml-2 block text-sm text-gray-700">Tersedia</label>
                </div>
            </div>
            <div class="border-t px-6 py-4 flex justify-end space-x-3">
                <button type="button" id="cancelBtn" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md transition-colors duration-300">Batal</button>
                <button type="submit" id="saveBtn" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-md transition-colors duration-300">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div id="deleteConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
        <div class="px-6 py-4">
            <h3 class="text-xl font-bold text-brown-900 mb-4">Konfirmasi Hapus</h3>
            <p class="text-gray-700">Apakah Anda yakin ingin menghapus menu ini? Tindakan ini tidak dapat dibatalkan.</p>
        </div>
        <div class="border-t px-6 py-4 flex justify-end space-x-3">
            <button id="cancelDeleteBtn" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md transition-colors duration-300">Batal</button>
            <button id="confirmDeleteBtn" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md transition-colors duration-300">Hapus</button>
        </div>
    </div>
</div>

<script src="{{ asset('js/admin-layouts/menu-management.js') }}"></script>
@endsection