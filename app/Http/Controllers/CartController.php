<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\OrderCart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Menampilkan halaman keranjang belanja
     */
    public function index()
    {
        return view('user-layouts.cart');
    }

    /**
     * Mendapatkan semua item di keranjang belanja pengguna melalui API
     */
    public function getCart()
    {
        try {
            $user = Auth::user();
            $cartItems = OrderCart::with('menuItem')
                ->where('user_id', $user->id)
                ->get();

            // Pastikan mengembalikan array kosong, bukan null, jika tidak ada item
            return response()->json([
                'success' => true,
                'items' => $cartItems->isEmpty() ? [] : $cartItems,
                'cart_empty' => $cartItems->isEmpty()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menambahkan item ke keranjang belanja
     */
    public function addToCart(Request $request)
    {
        try {
            $request->validate([
                'menu_item_id' => 'required|exists:menu_items,id',
                'quantity' => 'required|integer|min:1',
                'notes' => 'nullable|string|max:255'
            ]);

            $user = Auth::user();
            $menuItemId = $request->menu_item_id;
            
            // Cek apakah item sudah ada di keranjang
            $existingItem = OrderCart::where('user_id', $user->id)
                ->where('menu_item_id', $menuItemId)
                ->first();

            if ($existingItem) {
                // Update kuantitas jika item sudah ada
                $existingItem->quantity += $request->quantity;
                $existingItem->notes = $request->notes ?? $existingItem->notes;
                $existingItem->save();
                $message = 'Item berhasil diupdate di keranjang';
            } else {
                // Buat item baru jika belum ada
                OrderCart::create([
                    'user_id' => $user->id,
                    'menu_item_id' => $menuItemId,
                    'quantity' => $request->quantity,
                    'notes' => $request->notes
                ]);
                $message = 'Item berhasil ditambahkan ke keranjang';
            }

            // Ambil semua item keranjang untuk update di frontend
            $cartItems = OrderCart::with('menuItem')
                ->where('user_id', $user->id)
                ->get();

            return response()->json([
                'success' => true,
                'message' => $message,
                'items' => $cartItems
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update kuantitas item di keranjang
     */
    public function updateCartItem(Request $request, $id)
    {
        try {
            $request->validate([
                'quantity' => 'required|integer|min:1',
            ]);

            $user = Auth::user();
            $cartItem = OrderCart::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            $cartItem->quantity = $request->quantity;
            $cartItem->save();

            // Ambil harga item untuk update frontend
            $menuItem = MenuItem::findOrFail($cartItem->menu_item_id);
            $price = $menuItem->discount_price > 0 ? $menuItem->discount_price : $menuItem->price;

            // Ambil semua item keranjang untuk update total
            $cartItems = OrderCart::with('menuItem')
                ->where('user_id', $user->id)
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Kuantitas berhasil diupdate',
                'item_price' => $price,
                'items' => $cartItems
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus item dari keranjang
     */
    public function removeCartItem($id)
    {
        try {
            // Pastikan user terautentikasi
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak terautentikasi'
                ], 401);
            }
            
            $user = Auth::user();
            
            // Log untuk debugging
            info('Menghapus item keranjang', ['id' => $id, 'user_id' => $user->id]);
            
            // Cari item di keranjang
            $cartItem = OrderCart::where('id', $id)
                ->where('user_id', $user->id)
                ->first();
                
            // Jika item tidak ditemukan
            if (!$cartItem) {
                info('Item keranjang tidak ditemukan', ['id' => $id, 'user_id' => $user->id]);
                return response()->json([
                    'success' => false,
                    'message' => 'Item tidak ditemukan di keranjang'
                ], 404);
            }
            
            // Force delete untuk memastikan data benar-benar terhapus
            $deleteResult = $cartItem->forceDelete();
            info('Hasil penghapusan', ['result' => $deleteResult]);

            // Ambil semua item keranjang yang tersisa
            $cartItems = OrderCart::with('menuItem')
                ->where('user_id', $user->id)
                ->get();

            $isEmpty = $cartItems->isEmpty();
            
            info('Status keranjang setelah penghapusan', ['isEmpty' => $isEmpty, 'itemCount' => $cartItems->count()]);

            return response()->json([
                'success' => true,
                'message' => 'Item berhasil dihapus dari keranjang',
                'items' => $isEmpty ? [] : $cartItems,
                'cart_empty' => $isEmpty,
                'deleted_id' => $id
            ]);
        } catch (\Exception $e) {
            info('Error saat menghapus item', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'error_trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    /**
     * Kosongkan keranjang
     */
    public function clearCart()
    {
        try {
            $user = Auth::user();
            OrderCart::where('user_id', $user->id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Keranjang berhasil dikosongkan',
                'items' => []
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
