<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem;
use App\Models\Category;
use App\Models\OrderCart;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class UserMenuListingController extends Controller
{
    /**
     * Tampilkan halaman daftar menu
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $menuItems = MenuItem::where('is_available', 1)->get();
        $categories = Category::all();
        
        return view('user-layouts.user-menu-listing', [
            'menuItems' => $menuItems,
            'categories' => $categories
        ]);
    }
    
    /**
     * Ambil data menu untuk AJAX request
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMenuData(Request $request)
    {
        if ($request->has('menu_id')) {
            $menuId = $request->menu_id;
            $menuItem = MenuItem::findOrFail($menuId);
            $category = Category::findOrFail($menuItem->category_id);
            
            return response()->json([
                'menuItem' => $menuItem,
                'category' => $category
            ]);
        }
        
        $menuItems = MenuItem::all();
        
        return response()->json([
            'menuItems' => $menuItems
        ]);
    }
    
    /**
     * Ambil detail menu berdasarkan ID
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMenuDetail($id)
    {
        $menuItem = MenuItem::findOrFail($id);
        $category = Category::findOrFail($menuItem->category_id);
        
        return response()->json([
            'menuItem' => $menuItem,
            'category' => $category
        ]);
    }
    
    /**
     * Tambahkan item ke keranjang
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menu_items,id',
            'quantity' => 'required|integer|min:1'
        ]);
        
        $menuId = $request->menu_id;
        $quantity = $request->quantity;
        $userId = Auth::id();
        
        // Cek apakah menu tersedia
        $menuItem = MenuItem::findOrFail($menuId);
        if ($menuItem->is_available == 0) {
            return response()->json([
                'success' => false,
                'message' => 'Menu tidak tersedia saat ini'
            ]);
        }
        
        // Implementasi penambahan ke keranjang dalam database
        // Cek apakah item sudah ada di keranjang user
        $cartItem = OrderCart::where('user_id', $userId)
            ->where('menu_item_id', $menuId)
            ->first();
            
        if ($cartItem) {
            // Jika item sudah ada di keranjang, tambahkan quantity
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            // Jika item belum ada di keranjang, tambahkan item baru
            OrderCart::create([
                'user_id' => $userId,
                'menu_item_id' => $menuId,
                'quantity' => $quantity,
                'notes' => $request->notes ?? null
            ]);
        }
        
        // Tetap simpan di session untuk compatibility dengan kode lama
        $cart = session()->get('cart', []);
        
        if (isset($cart[$menuId])) {
            $cart[$menuId]['quantity'] += $quantity;
        } else {
            $cart[$menuId] = [
                'id' => $menuId,
                'name' => $menuItem->name,
                'price' => $menuItem->discount_price > 0 ? $menuItem->discount_price : $menuItem->price,
                'quantity' => $quantity,
                'image' => $menuItem->image
            ];
        }
        
        session()->put('cart', $cart);
        
        // Hitung total item di keranjang
        $cartCount = OrderCart::where('user_id', $userId)->count();
        
        return response()->json([
            'success' => true,
            'message' => 'Item berhasil ditambahkan ke keranjang',
            'cartCount' => $cartCount
        ]);
    }
    
    /**
     * Redirect ke halaman cart setelah menambahkan item
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function orderNow(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menu_items,id'
        ]);
        
        $menuId = $request->menu_id;
        $quantity = $request->quantity ?? 1;
        $userId = Auth::id();
        
        // Cek apakah menu tersedia
        $menuItem = MenuItem::findOrFail($menuId);
        if ($menuItem->is_available == 0) {
            return redirect()->back()->with('error', 'Menu tidak tersedia saat ini');
        }
        
        // Tambahkan ke keranjang dalam database
        // Cek apakah item sudah ada di keranjang user
        $cartItem = OrderCart::where('user_id', $userId)
            ->where('menu_item_id', $menuId)
            ->first();
            
        if ($cartItem) {
            // Jika item sudah ada di keranjang, tambahkan quantity
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            // Jika item belum ada di keranjang, tambahkan item baru
            OrderCart::create([
                'user_id' => $userId,
                'menu_item_id' => $menuId,
                'quantity' => $quantity,
                'notes' => $request->notes ?? null
            ]);
        }
        
        // Tetap simpan di session untuk compatibility dengan kode lama
        $cart = session()->get('cart', []);
        
        if (isset($cart[$menuId])) {
            $cart[$menuId]['quantity'] += $quantity;
        } else {
            $cart[$menuId] = [
                'id' => $menuId,
                'name' => $menuItem->name,
                'price' => $menuItem->discount_price > 0 ? $menuItem->discount_price : $menuItem->price,
                'quantity' => $quantity,
                'image' => $menuItem->image
            ];
        }
        
        session()->put('cart', $cart);
        
        // Redirect ke halaman cart
        return redirect()->route('user.cart');
    }
}
