<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuManagementController extends Controller
{
    /**
     * Tampilkan halaman kelola menu dengan data dari database
     */
    public function index()
    {
        // Ambil semua kategori
        $categories = Category::all();
        
        // Ambil menu items dengan pagination
        $menuItems = MenuItem::with('category')
            ->orderBy('category_id')
            ->orderBy('name')
            ->paginate(10);
        
        return view('admin-layouts.menu-management', compact('menuItems', 'categories'));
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
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_available' => 'sometimes|boolean',
        ]);

        $menuItem = new MenuItem();
        $menuItem->name = $validated['name'];
        $menuItem->category_id = $validated['category_id'];
        $menuItem->price = $validated['price'];
        $menuItem->description = $validated['description'] ?? null;
        $menuItem->is_available = $request->has('is_available');

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = 'menu-' . Str::slug($validated['name']) . '-' . time() . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('public/menu-images', $imageName);
            $menuItem->image = str_replace('public/', '', $path);
        }

        $menuItem->save();

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil ditambahkan'
        ]);
    }

    /**
     * Dapatkan data menu untuk edit
     */
    public function edit(MenuItem $menu)
    {
        return response()->json([
            'success' => true,
            'menu' => $menu
        ]);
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
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_available' => 'sometimes|boolean',
        ]);

        $menu->name = $validated['name'];
        $menu->category_id = $validated['category_id'];
        $menu->price = $validated['price'];
        $menu->description = $validated['description'] ?? null;
        $menu->is_available = $request->has('is_available');

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($menu->image && Storage::exists('public/' . $menu->image)) {
                Storage::delete('public/' . $menu->image);
            }

            $image = $request->file('image');
            $imageName = 'menu-' . Str::slug($validated['name']) . '-' . time() . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('public/menu-images', $imageName);
            $menu->image = str_replace('public/', '', $path);
        }

        $menu->save();

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil diperbarui'
        ]);
    }

    /**
     * Hapus menu
     */
    public function destroy(MenuItem $menu)
    {
        // Hapus gambar jika ada
        if ($menu->image && Storage::exists('public/' . $menu->image)) {
            Storage::delete('public/' . $menu->image);
        }

        $menu->delete();

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil dihapus'
        ]);
    }

    /**
     * Toggle status ketersediaan menu
     */
    public function toggleStatus(Request $request, MenuItem $menu)
    {
        $validated = $request->validate([
            'is_available' => 'required|boolean'
        ]);

        $menu->is_available = $validated['is_available'];
        $menu->save();

        $status = $validated['is_available'] ? 'tersedia' : 'habis';

        return response()->json([
            'success' => true,
            'message' => 'Status menu berhasil diubah menjadi ' . $status
        ]);
    }
}
