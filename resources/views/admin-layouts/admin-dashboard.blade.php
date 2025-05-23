@extends('admin-layouts.admin-sidebar')

@section('container')
<link rel="stylesheet" href="{{ asset('module/tippy/tippy.css') }}">
<link href="{{ asset('css/admin-layouts/admin-dashboard.css') }}" rel="stylesheet">

<!-- Dashboard Utama -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between">
        <div>
            <h1 class="text-2xl font-serif font-bold text-brown-900 mb-2">Selamat Datang di Panel Admin!</h1>
            <span class="text-lg text-amber-600">{{ Auth::user()->fullname ?? 'Admin' }}</span>
            <p class="text-gray-600">Hari ini, {{ now()->format('d F Y') }}</p>
        </div>
        <div class="mt-4 lg:mt-0">
            <a href="#" class="px-4 py-2 bg-amber-400 text-brown-900 rounded-md font-medium hover:bg-amber-500 transition duration-150 ease-in-out shadow-md mr-2">
                <i class="fas fa-utensils mr-1"></i> Kelola Menu
            </a>
            <a href="#" class="px-4 py-2 border border-amber-400 text-amber-600 rounded-md font-medium hover:bg-amber-50 transition duration-150 ease-in-out">
                <i class="fas fa-shopping-cart mr-1"></i> Lihat Pesanan
            </a>
        </div>
    </div>
</div>

<!-- Dashboard Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card 1: Total Pengguna -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-400">
        <div class="flex items-center">
            <div class="rounded-full bg-blue-100 p-3 mr-4">
                <i class="fas fa-users text-blue-500 text-xl"></i>
            </div>
            <div class="flex-grow">
                <div class="flex items-center">
                    <p class="text-gray-500 text-sm mr-1">Total Pengguna</p>
                    <span class="info-icon" data-tippy-content="Jumlah total pengguna yang terdaftar di QuickServe">
                        <i class="fas fa-info-circle text-blue-400 text-xs"></i>
                    </span>
                </div>
                <h3 class="text-2xl font-bold text-gray-700">{{ $totalUsers ?? 0 }}</h3>
            </div>
        </div>
    </div>
    
    <!-- Card 2: Pesanan Hari Ini -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-amber-400">
        <div class="flex items-center">
            <div class="rounded-full bg-amber-100 p-3 mr-4">
                <i class="fas fa-shopping-cart text-amber-500 text-xl"></i>
            </div>
            <div class="flex-grow">
                <div class="flex items-center">
                    <p class="text-gray-500 text-sm mr-1">Pesanan Hari Ini</p>
                    <span class="info-icon" data-tippy-content="Jumlah pesanan yang masuk hari ini">
                        <i class="fas fa-info-circle text-amber-400 text-xs"></i>
                    </span>
                </div>
                <h3 class="text-2xl font-bold text-gray-700">{{ $todayOrders ?? 0 }}</h3>
            </div>
        </div>
    </div>
    
    <!-- Card 3: Pendapatan -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-400">
        <div class="flex items-center">
            <div class="rounded-full bg-green-100 p-3 mr-4">
                <i class="fas fa-money-bill-wave text-green-500 text-xl"></i>
            </div>
            <div class="flex-grow">
                <div class="flex items-center">
                    <p class="text-gray-500 text-sm mr-1">Pendapatan Bulan Ini</p>
                    <span class="info-icon" data-tippy-content="Total pendapatan yang diterima bulan ini">
                        <i class="fas fa-info-circle text-green-400 text-xs"></i>
                    </span>
                </div>
                <h3 class="text-2xl font-bold text-gray-700">Rp {{ number_format($monthlyRevenue ?? 0, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    
    <!-- Card 4: Reservasi Aktif -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-400">
        <div class="flex items-center">
            <div class="rounded-full bg-purple-100 p-3 mr-4">
                <i class="fas fa-calendar-check text-purple-500 text-xl"></i>
            </div>
            <div class="flex-grow">
                <div class="flex items-center">
                    <p class="text-gray-500 text-sm mr-1">Reservasi Hari Ini</p>
                    <span class="info-icon" data-tippy-content="Jumlah reservasi meja untuk hari ini">
                        <i class="fas fa-info-circle text-purple-400 text-xs"></i>
                    </span>
                </div>
                <h3 class="text-2xl font-bold text-gray-700">{{ $todayReservations ?? 0 }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders & Reservations -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Recent Orders -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-brown-800 py-4 px-6">
            <div class="flex items-center">
                <h2 class="text-lg font-bold text-amber-400 mr-2">Pesanan Terbaru</h2>
                <span class="info-icon" data-tippy-content="Daftar pesanan terbaru yang masuk ke sistem">
                    <i class="fas fa-info-circle text-amber-300 text-sm"></i>
                </span>
            </div>
        </div>
        
        <div class="divide-y divide-gray-200">
            @forelse($recentOrders ?? [] as $order)
                <div class="p-4 hover:bg-gray-50 transition duration-150 ease-in-out">
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-sm text-gray-500">#{{ $order->order_number }}</span>
                            <h3 class="font-medium text-gray-800">{{ $order->user->fullname }}</h3>
                            <div class="flex items-center text-sm text-gray-500 mt-1">
                                <i class="fas fa-clock mr-1"></i> {{ $order->created_at->diffForHumans() }}
                            </div>
                        </div>
                        <div>
                            <span class="px-2 py-1 rounded text-xs font-medium {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : ($order->status === 'processing' ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ ucfirst($order->status ?? 'pending') }}
                            </span>
                            <p class="text-right mt-1 font-bold text-gray-800">Rp {{ number_format($order->total ?? 0, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-gray-500">
                    <i class="fas fa-receipt text-gray-300 text-4xl mb-2"></i>
                    <p>Belum ada pesanan masuk</p>
                </div>
            @endforelse
        </div>
        
        @if(isset($recentOrders) && count($recentOrders) > 0)
        <div class="bg-gray-50 p-3 text-center">
            <a href="#" class="text-amber-500 hover:text-amber-600 text-sm font-medium">
                Lihat Semua Pesanan <i class="fas fa-chevron-right ml-1 text-xs"></i>
            </a>
        </div>
        @endif
    </div>
    
    <!-- Recent Users -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-brown-800 py-4 px-6">
            <div class="flex items-center">
                <h2 class="text-lg font-bold text-amber-400 mr-2">Pengguna Terbaru</h2>
                <span class="info-icon" data-tippy-content="Daftar pengguna yang baru terdaftar di sistem">
                    <i class="fas fa-info-circle text-amber-300 text-sm"></i>
                </span>
            </div>
        </div>
        
        <div class="divide-y divide-gray-200">
            @forelse($recentUsers ?? [] as $user)
                <div class="p-4 hover:bg-gray-50 transition duration-150 ease-in-out">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <div class="rounded-full bg-gray-200 p-2 mr-3">
                                <i class="fas fa-user text-gray-500"></i>
                            </div>
                            <div>
                                <h3 class="font-medium text-gray-800">{{ $user->fullname }}</h3>
                                <div class="flex items-center text-sm text-gray-500 mt-1">
                                    <i class="fas fa-envelope mr-1"></i> {{ $user->email }}
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Bergabung {{ $user->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-gray-500">
                    <i class="fas fa-users text-gray-300 text-4xl mb-2"></i>
                    <p>Belum ada pengguna baru</p>
                </div>
            @endforelse
        </div>
        
        @if(isset($recentUsers) && count($recentUsers) > 0)
        <div class="bg-gray-50 p-3 text-center">
            <a href="{{ route('admin.users') }}" class="text-amber-500 hover:text-amber-600 text-sm font-medium">
                Lihat Semua Pengguna <i class="fas fa-chevron-right ml-1 text-xs"></i>
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Overview Charts -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Sales Chart -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-brown-800 py-4 px-6">
            <div class="flex items-center">
                <h2 class="text-lg font-bold text-amber-400 mr-2">Grafik Penjualan</h2>
                <span class="info-icon" data-tippy-content="Tren penjualan selama 7 hari terakhir">
                    <i class="fas fa-info-circle text-amber-300 text-sm"></i>
                </span>
            </div>
        </div>
        <div class="p-4">
            <div class="h-64 flex items-center justify-center">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Popular Items -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-brown-800 py-4 px-6">
            <div class="flex items-center">
                <h2 class="text-lg font-bold text-amber-400 mr-2">Menu Populer</h2>
                <span class="info-icon" data-tippy-content="Item menu yang paling banyak dipesan bulan ini">
                    <i class="fas fa-info-circle text-amber-300 text-sm"></i>
                </span>
            </div>
        </div>
        <div class="p-4">
            <div class="h-64 flex items-center justify-center">
                <canvas id="popularItemsChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Quick Action Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Quick Action 1 -->
    <div class="bg-amber-50 rounded-lg shadow-sm p-6 transition-transform duration-300 transform hover:scale-105">
        <div class="flex items-center justify-center flex-col text-center">
            <div class="rounded-full bg-amber-100 p-4 mb-4">
                <i class="fas fa-plus text-amber-500 text-2xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Tambah Menu Baru</h3>
            <p class="text-gray-600 text-sm mb-4">Tambahkan item menu baru ke katalog restoran</p>
            <a href="#" class="px-4 py-2 bg-amber-400 text-brown-900 rounded-md font-medium hover:bg-amber-500 transition duration-150 ease-in-out shadow-sm w-full text-center">
                Tambah Menu
            </a>
        </div>
    </div>
    
    <!-- Quick Action 2 -->
    <div class="bg-amber-50 rounded-lg shadow-sm p-6 transition-transform duration-300 transform hover:scale-105">
        <div class="flex items-center justify-center flex-col text-center">
            <div class="rounded-full bg-green-100 p-4 mb-4">
                <i class="fas fa-tag text-green-500 text-2xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Buat Promo</h3>
            <p class="text-gray-600 text-sm mb-4">Buat voucher atau promo baru untuk pelanggan</p>
            <a href="#" class="px-4 py-2 bg-green-400 text-green-900 rounded-md font-medium hover:bg-green-500 transition duration-150 ease-in-out shadow-sm w-full text-center">
                Buat Promo
            </a>
        </div>
    </div>
    
    <!-- Quick Action 3 -->
    <div class="bg-amber-50 rounded-lg shadow-sm p-6 transition-transform duration-300 transform hover:scale-105">
        <div class="flex items-center justify-center flex-col text-center">
            <div class="rounded-full bg-blue-100 p-4 mb-4">
                <i class="fas fa-chart-line text-blue-500 text-2xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Laporan Penjualan</h3>
            <p class="text-gray-600 text-sm mb-4">Lihat dan unduh laporan penjualan lengkap</p>
            <a href="#" class="px-4 py-2 bg-blue-400 text-blue-900 rounded-md font-medium hover:bg-blue-500 transition duration-150 ease-in-out shadow-sm w-full text-center">
                Buka Laporan
            </a>
        </div>
    </div>
    
    <!-- Quick Action 4 -->
    <div class="bg-amber-50 rounded-lg shadow-sm p-6 transition-transform duration-300 transform hover:scale-105">
        <div class="flex items-center justify-center flex-col text-center">
            <div class="rounded-full bg-purple-100 p-4 mb-4">
                <i class="fas fa-cog text-purple-500 text-2xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Pengaturan Sistem</h3>
            <p class="text-gray-600 text-sm mb-4">Ubah pengaturan aplikasi dan konfigurasi</p>
            <a href="#" class="px-4 py-2 bg-purple-400 text-purple-900 rounded-md font-medium hover:bg-purple-500 transition duration-150 ease-in-out shadow-sm w-full text-center">
                Buka Pengaturan
            </a>
        </div>
    </div>
</div>

<!-- Include Chart.js -->
<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="{{ asset('module/tippy/tippy.umd.min.js') }}"></script>
<script src="{{ asset('module/chartjs/chart.umd.js') }}"></script>
<script src="{{ asset('js/admin-layouts/admin-dashboard.js') }}"></script>
@endsection
