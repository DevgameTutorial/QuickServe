<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MenuFormController extends Controller
{
    // Konstanta untuk direktori penyimpanan
    const MAIN_IMAGE_PATH = 'images/menu-items/main-image';
    const ADDITIONAL_IMAGE_PATH = 'images/menu-items/additional-image';
    
    /**
     * Tampilkan form tambah menu baru
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin-layouts.menu-form', compact('categories'));
    }

    /**
     * Tampilkan form edit menu
     */
    public function edit(MenuItem $menu)
    {
        $categories = Category::all();
        return view('admin-layouts.menu-form', compact('menu', 'categories'));
    }

    /**
     * Membuat direktori jika belum ada
     */
    private function createDirectoryIfNotExists($path)
    {
        $fullPath = public_path($path);
        if (!File::isDirectory($fullPath)) {
            File::makeDirectory($fullPath, 0755, true);
        }
    }

    /**
     * Simpan menu baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:category,id',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'additional_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_available' => 'sometimes',
        ]);

        // Pastikan direktori ada
        $this->createDirectoryIfNotExists(self::MAIN_IMAGE_PATH);
        $this->createDirectoryIfNotExists(self::ADDITIONAL_IMAGE_PATH);

        $menuItem = new MenuItem();
        $menuItem->name = $validated['name'];
        $menuItem->category_id = $validated['category_id'];
        $menuItem->price = $validated['price'];
        $menuItem->discount_price = $validated['discount_price'] ?? 0;
        $menuItem->description = $validated['description'] ?? null;
        $menuItem->is_available = $request->has('is_available') ? 1 : 0;

        // Upload gambar utama
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = 'menu-' . Str::slug($validated['name']) . '-' . time() . '.' . $image->getClientOriginalExtension();
            $path = self::MAIN_IMAGE_PATH . '/' . $imageName;
            $image->move(public_path(self::MAIN_IMAGE_PATH), $imageName);
            $menuItem->image = $path;
        }

        // Upload gambar tambahan
        if ($request->hasFile('additional_images')) {
            $additionalImages = [];
            foreach ($request->file('additional_images') as $index => $image) {
                $imageName = 'menu-additional-' . Str::slug($validated['name']) . '-' . $index . '-' . time() . '.' . $image->getClientOriginalExtension();
                $path = self::ADDITIONAL_IMAGE_PATH . '/' . $imageName;
                $image->move(public_path(self::ADDITIONAL_IMAGE_PATH), $imageName);
                $additionalImages[] = $path;
            }
            $menuItem->additional_images = json_encode($additionalImages);
        }

        $menuItem->save();

        // Cek apakah request mengharapkan respons JSON
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Menu berhasil ditambahkan',
                'redirect' => route('menu.index')
            ]);
        }
        
        return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan');
    }

    /**
     * Update menu yang sudah ada
     */
    public function update(Request $request, MenuItem $menu)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:category,id',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'additional_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'existing_additional_images' => 'nullable|array',
            'is_available' => 'sometimes',
        ]);

        // Pastikan direktori ada
        $this->createDirectoryIfNotExists(self::MAIN_IMAGE_PATH);
        $this->createDirectoryIfNotExists(self::ADDITIONAL_IMAGE_PATH);
        
        $menu->name = $validated['name'];
        $menu->category_id = $validated['category_id'];
        $menu->price = $validated['price'];
        $menu->discount_price = $validated['discount_price'] ?? 0;
        $menu->description = $validated['description'] ?? null;
        $menu->is_available = $request->has('is_available') ? 1 : 0;

        // Upload gambar utama
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($menu->image && File::exists(public_path($menu->image))) {
                File::delete(public_path($menu->image));
            }

            $image = $request->file('image');
            $imageName = 'menu-' . Str::slug($validated['name']) . '-' . time() . '.' . $image->getClientOriginalExtension();
            $path = self::MAIN_IMAGE_PATH . '/' . $imageName;
            $image->move(public_path(self::MAIN_IMAGE_PATH), $imageName);
            $menu->image = $path;
        }

        // Kelola gambar tambahan
        $existingImages = $menu->additional_images ? json_decode($menu->additional_images, true) : [];
        $newAdditionalImages = $request->input('existing_additional_images', []);
        
        // Hapus gambar yang tidak ada di daftar existing_additional_images
        foreach ($existingImages as $path) {
            if (!in_array($path, $newAdditionalImages)) {
                if (File::exists(public_path($path))) {
                    File::delete(public_path($path));
                }
            }
        }

        // Upload gambar tambahan baru
        if ($request->hasFile('additional_images')) {
            foreach ($request->file('additional_images') as $index => $image) {
                $imageName = 'menu-additional-' . Str::slug($validated['name']) . '-' . $index . '-' . time() . '.' . $image->getClientOriginalExtension();
                $path = self::ADDITIONAL_IMAGE_PATH . '/' . $imageName;
                $image->move(public_path(self::ADDITIONAL_IMAGE_PATH), $imageName);
                $newAdditionalImages[] = $path;
            }
        }

        $menu->additional_images = json_encode($newAdditionalImages);
        $menu->save();

        // Cek apakah request mengharapkan respons JSON
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Menu berhasil diperbarui',
                'redirect' => route('menu.index')
            ]);
        }
        
        return redirect()->route('menu.index')->with('success', 'Menu berhasil diperbarui');
    }
}
