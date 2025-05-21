<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Data dummy untuk pesanan terbaru (akan diganti dengan model yang sebenarnya nanti)
        $recentOrders = [];
            
        // Data dummy untuk reservasi terbaru (akan diganti dengan model yang sebenarnya nanti)
        $upcomingReservations = [];
            
        // Rekomendasi makanan/minuman (bisa diperluas dengan logika rekomendasi)
        $recommendations = [
            [
                'name' => 'Cappuccino',
                'image' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
                'price' => 'Rp 35.000',
                'description' => 'Espresso yang dicampur dengan susu yang dikukus dan berbusa, disajikan dengan taburan bubuk cokelat.'
            ],
            [
                'name' => 'Caramel Latte',
                'image' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
                'price' => 'Rp 38.000',
                'description' => 'Espresso yang dicampur dengan susu panas dan sirup karamel, disajikan dengan whipped cream.'
            ],
            [
                'name' => 'Croissant Sandwich',
                'image' => 'https://images.unsplash.com/photo-1608198093002-ad4e005484ec?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
                'price' => 'Rp 45.000',
                'description' => 'Croissant segar diisi dengan keju, ham, dan sayuran, disajikan dengan salad segar.'
            ]
        ];
        
        return view('user-layouts.user-dashboard', compact('user', 'recentOrders', 'upcomingReservations', 'recommendations'));
    }
    
    /**
     * Menampilkan halaman daftar pesanan pengguna
     */
    public function orders()
    {
        $user = Auth::user();
        
        // Data dummy untuk pesanan (akan diganti dengan model yang sebenarnya nanti)
        $orders = [];
            
        return view('user-layouts.user-orders', compact('user', 'orders'));
    }
    
    /**
     * Menampilkan halaman daftar reservasi pengguna
     */
    public function reservations()
    {
        $user = Auth::user();
        
        // Data dummy untuk reservasi aktif (akan diganti dengan model yang sebenarnya nanti)
        $activeReservations = [];
            
        // Data dummy untuk riwayat reservasi (akan diganti dengan model yang sebenarnya nanti)
        $pastReservations = [];
            
        return view('user-layouts.user-reservations', compact('user', 'activeReservations', 'pastReservations'));
    }
}
