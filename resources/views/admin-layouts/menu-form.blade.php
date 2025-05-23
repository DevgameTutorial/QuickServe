@extends('admin-layouts.admin-sidebar')

@section('container')
<link rel="stylesheet" href="{{ asset('module/sweetalert2/sweetalert2.min.css') }}">
<link rel="stylesheet" href="{{ asset('module/tippy/tippy.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin-layouts/menu-form.css') }}">

<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-brown-900">Form Menu</h1>
        <a href="{{ route('menu.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md flex items-center transition-colors duration-300">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-xl w-full max-w-3xl mx-auto">
        <div class="border-b px-6 py-4 flex justify-between items-center bg-amber-50">
            <h3 id="formTitle" class="text-xl font-bold text-brown-900">{{ isset($menu) ? 'Edit Menu' : 'Tambah Menu Baru' }}</h3>
        </div>
        <form id="menuForm" action="{{ isset($menu) ? route('menu.update', $menu->id) : route('menu.store') }}" method="POST" enctype="multipart/form-data" data-ajax="true">
            @csrf
            @if(isset($menu))
                @method('PUT')
                <input type="hidden" id="menuId" name="id" value="{{ $menu->id }}">
            @endif
            <div class="px-6 py-4 space-y-5">
                <!-- Nama Menu -->
                <div class="bg-gray-50 p-3 rounded-lg transition-all duration-300 hover:shadow-md">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Menu</label>
                    <input type="text" id="name" name="name" class="w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-amber-300 focus:border-amber-500 outline-none transition-all" required value="{{ isset($menu) ? $menu->name : old('name') }}">
                </div>
                
                <!-- Gambar Menu Utama -->
                <div class="bg-gray-50 p-3 rounded-lg transition-all duration-300 hover:shadow-md">
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Gambar Menu Utama</label>
                    <div class="flex items-center space-x-4">
                        <div id="imagePreviewContainer" class="{{ isset($menu) && $menu->image ? '' : 'hidden' }}">
                            <img id="imagePreview" class="w-28 h-28 object-cover rounded-md border-2 border-amber-200" src="{{ isset($menu) && $menu->image ? asset($menu->image) : '' }}" alt="Preview gambar utama">
                        </div>
                        <div class="flex-1">
                            <label for="image" class="cursor-pointer bg-amber-100 hover:bg-amber-200 text-amber-800 px-4 py-2 rounded-md inline-block transition-colors duration-300">
                                <i class="fas fa-camera mr-1"></i> Pilih Gambar
                            </label>
                            <input type="file" id="image" name="image" class="hidden" accept="image/*" onchange="previewMainImage(this)">
                            <span class="text-sm text-gray-500 ml-2">Format: JPG, PNG (Maks: 2MB)</span>
                            <p class="text-xs text-gray-500 mt-1">Gambar akan disimpan di: public/images/menu-items/main-image</p>
                        </div>
                    </div>
                </div>
                
                <!-- Gambar Menu Tambahan -->
                <div class="bg-gray-50 p-3 rounded-lg transition-all duration-300 hover:shadow-md">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Menu Tambahan <span class="text-gray-500 text-xs">(Opsional)</span></label>
                    <div id="additionalImagesContainer" class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-3">
                        @if(isset($menu) && isset($menu->additional_images))
                            @foreach(json_decode($menu->additional_images) as $index => $img)
                            <div class="additional-image-preview relative" data-existing-image="{{ $img }}">
                                <img src="{{ asset($img) }}" class="w-full h-24 object-cover rounded-md border border-gray-200" alt="Gambar tambahan">
                                <button type="button" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600" onclick="removeAdditionalImage(this)">
                                    <i class="fas fa-times"></i>
                                </button>
                                <input type="hidden" name="existing_additional_images[]" value="{{ $img }}">
                            </div>
                            @endforeach
                        @endif
                    </div>
                    <div class="flex items-center">
                        <label for="additionalImages" class="cursor-pointer bg-amber-100 hover:bg-amber-200 text-amber-800 px-4 py-2 rounded-md inline-block transition-colors duration-300">
                            <i class="fas fa-images mr-1"></i> Pilih Gambar Tambahan
                        </label>
                        <input type="file" id="additionalImages" name="additional_images[]" class="hidden" accept="image/*" multiple>
                        <span class="text-sm text-gray-500 ml-2">Dapat menambahkan beberapa gambar sekaligus</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Gambar akan disimpan di: /images/menu-items/additional-image</p>
                    <p class="text-xs text-gray-500 mt-1">Gambar tambahan akan disimpan sebagai array dalam kolom additional_images.</p>
                </div>
                
                <!-- Kategori -->
                <div class="bg-gray-50 p-3 rounded-lg transition-all duration-300 hover:shadow-md">
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <div class="flex space-x-2">
                        <div class="flex-1 relative">
                            <select id="category_id" name="category_id" class="w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-amber-300 focus:border-amber-500 outline-none transition-all" required>
                                <option value="">-- Pilih Kategori --</option>
                                @if(isset($categories))
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ (isset($menu) && $menu->category_id == $category->id) || old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                            <button type="button" id="addNewCategoryBtn" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-amber-600 focus:outline-none" title="Tambah kategori baru">
                                <i class="fas fa-plus-circle"></i>
                            </button>
                            @error('category_id')
                                <div class="text-red-500 mt-1 text-sm">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                </div>
                
                <!-- Harga -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-3 rounded-lg transition-all duration-300 hover:shadow-md">
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Harga Normal (Rp)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">Rp</span>
                            <input type="number" id="price" name="price" class="w-full pl-10 border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-amber-300 focus:border-amber-500 outline-none transition-all" required value="{{ isset($menu) ? $menu->price : old('price') }}">
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 p-3 rounded-lg transition-all duration-300 hover:shadow-md">
                        <label for="discount_price" class="block text-sm font-medium text-gray-700 mb-1">Harga Diskon (Rp) <span class="text-gray-500 text-xs">(Opsional)</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">Rp</span>
                            <input type="number" id="discount_price" name="discount_price" class="w-full pl-10 border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-amber-300 focus:border-amber-500 outline-none transition-all" value="{{ isset($menu) && isset($menu->discount_price) ? $menu->discount_price : old('discount_price') }}">
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ada diskon</p>
                    </div>
                </div>
                
                <!-- Deskripsi -->
                <div class="bg-gray-50 p-3 rounded-lg transition-all duration-300 hover:shadow-md">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea id="description" name="description" rows="3" class="w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-amber-300 focus:border-amber-500 outline-none transition-all">{{ isset($menu) ? $menu->description : old('description') }}</textarea>
                </div>
                
                <!-- Status Ketersediaan -->
                <div class="bg-gray-50 p-3 rounded-lg transition-all duration-300 hover:shadow-md flex items-center">
                    <div class="flex items-center">
                        <label class="switch relative inline-block align-middle select-none mr-3">
                            <input type="checkbox" id="is_available" name="is_available" class="opacity-0 w-0 h-0" {{ (isset($menu) && $menu->is_available) || old('is_available') ? 'checked' : '' }}>
                            <span class="slider round absolute cursor-pointer top-0 left-0 right-0 bottom-0 bg-gray-300 transition-all duration-300"></span>
                        </label>
                        <label for="is_available" class="text-sm font-medium text-gray-700 cursor-pointer">Menu Tersedia</label>
                    </div>
                </div>
            </div>
            <div class="border-t px-6 py-4 flex justify-end space-x-3 bg-gray-50">
                <a href="{{ route('menu.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md transition-colors duration-300 flex items-center">
                    <i class="fas fa-times mr-1"></i> Batal
                </a>
                <button type="submit" id="saveBtn" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-md transition-colors duration-300 flex items-center">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Kategori -->
<div id="categoryModal" class="fixed inset-0 z-50" style="display: none;">
    <div class="absolute inset-0" style="background-color: rgba(0, 0, 0, 0.4);"></div>
    <div class="flex items-center justify-center h-full w-full p-4">
        <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md relative transform transition-all">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-brown-900">Tambah Kategori Baru</h3>
                <button type="button" id="closeCategoryModal" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="mb-4">
                <label for="newCategory" class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" id="newCategory" class="w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-amber-300 focus:border-amber-500 outline-none transition-all">
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" id="cancelCategoryBtn" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md transition-colors duration-300">
                    Batal
                </button>
                <button type="button" id="saveCategoryBtn" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-md transition-colors duration-300">
                    Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="{{ asset('module/tippy/tippy.umd.min.js') }}"></script>
<script src="{{ asset('module/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ asset('js/admin-layouts/menu-form.js') }}"></script>
@endsection
