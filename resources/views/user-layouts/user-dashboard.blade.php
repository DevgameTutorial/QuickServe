@extends('user-layouts.user-sidebar')

@section('container')
<link rel="stylesheet" href="{{ asset('module/tippy/tippy.css') }}">
<link href="{{ asset('css/user-layouts/user-dashboard.css') }}" rel="stylesheet">

<!-- Dashboard Utama -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between">
        <div>
            <h1 class="text-2xl font-serif font-bold text-brown-900 mb-2">Selamat Datang!</h1>
            <span class="text-lg text-amber-600">{{ $user->fullname }}</span>
            <p class="text-gray-600">Hari ini, {{ now()->format('d F Y') }}</p>
        </div>
        <div class="mt-4 lg:mt-0">
            <a href="{{ route('user.orders') }}" class="px-4 py-2 bg-amber-400 text-brown-900 rounded-md font-medium hover:bg-amber-500 transition duration-150 ease-in-out shadow-md mr-2">
                <i class="fas fa-utensils mr-1"></i> Pesan Sekarang
            </a>
            <a href="{{ route('user.reservations') }}" class="px-4 py-2 border border-amber-400 text-amber-600 rounded-md font-medium hover:bg-amber-50 transition duration-150 ease-in-out">
                <i class="fas fa-calendar-alt mr-1"></i> Reservasi Meja
            </a>
        </div>
    </div>
</div>

<!-- Dashboard Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card 1 -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-amber-400">
        <div class="flex items-center">
            <div class="rounded-full bg-amber-100 p-3 mr-4">
                <i class="fas fa-coffee text-amber-500 text-xl"></i>
            </div>
            <div class="flex-grow">
                <div class="flex items-center">
                    <p class="text-gray-500 text-sm mr-1">Total Pesanan</p>
                    <span class="info-icon" data-tippy-content="Jumlah total pesanan yang telah Anda buat di QuickServe">
                        <i class="fas fa-info-circle text-amber-400 text-xs"></i>
                    </span>
                </div>
                <h3 class="text-2xl font-bold text-gray-700">0</h3>
            </div>
        </div>
    </div>
    
    <!-- Card 2 -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-400">
        <div class="flex items-center">
            <div class="rounded-full bg-green-100 p-3 mr-4">
                <i class="fas fa-calendar-check text-green-500 text-xl"></i>
            </div>
            <div class="flex-grow">
                <div class="flex items-center">
                    <p class="text-gray-500 text-sm mr-1">Reservasi Aktif</p>
                    <span class="info-icon" data-tippy-content="Jumlah reservasi meja yang aktif saat ini">
                        <i class="fas fa-info-circle text-green-400 text-xs"></i>
                    </span>
                </div>
                <h3 class="text-2xl font-bold text-gray-700">0</h3>
            </div>
        </div>
    </div>
    
    <!-- Card 3 -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-400">
        <div class="flex items-center">
            <div class="rounded-full bg-purple-100 p-3 mr-4">
                <i class="fas fa-coins text-purple-500 text-xl"></i>
            </div>
            <div class="flex-grow">
                <div class="flex items-center">
                    <p class="text-gray-500 text-sm mr-1">Poin Loyalty</p>
                    <span class="info-icon" data-tippy-content="Poin yang Anda dapatkan dari setiap transaksi. Poin dapat ditukarkan dengan hadiah atau diskon">
                        <i class="fas fa-info-circle text-purple-400 text-xs"></i>
                    </span>
                </div>
                <h3 class="text-2xl font-bold text-gray-700">350</h3>
            </div>
        </div>
    </div>
    
    <!-- Card 4 -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-400">
        <div class="flex items-center">
            <div class="rounded-full bg-blue-100 p-3 mr-4">
                <i class="fas fa-gift text-blue-500 text-xl"></i>
            </div>
            <div class="flex-grow">
                <div class="flex items-center">
                    <p class="text-gray-500 text-sm mr-1">Voucher Tersedia</p>
                    <span class="info-icon" data-tippy-content="Jumlah voucher diskon yang dapat Anda gunakan pada pesanan berikutnya">
                        <i class="fas fa-info-circle text-blue-400 text-xs"></i>
                    </span>
                </div>
                <h3 class="text-2xl font-bold text-gray-700">2</h3>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders & Upcoming Reservations -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Recent Orders -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-brown-800 py-4 px-6">
            <div class="flex items-center">
                <h2 class="text-lg font-bold text-amber-400 mr-2">Pesanan Terbaru</h2>
                <span class="info-icon" data-tippy-content="Daftar pesanan terbaru yang Anda buat">
                    <i class="fas fa-info-circle text-amber-300 text-sm"></i>
                </span>
            </div>
        </div>
        
        <div class="divide-y divide-gray-200">
            @forelse($recentOrders as $order)
                <div class="p-4 hover:bg-gray-50 transition duration-150 ease-in-out">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-medium text-gray-800">Order #{{ $order->id }}</p>
                            <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div>
                            <span class="px-2 py-1 text-xs rounded status-badge info-status"
                                 data-status="{{ $order->status ?? 'default' }}"
                                 data-tippy-content="Status terkini pesanan Anda">
                                {{ ucfirst($order->status ?? 'Menunggu') }}
                            </span>
                            <p class="text-right mt-1 font-bold text-gray-800">Rp {{ number_format($order->total ?? 0, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-gray-500">
                    <i class="fas fa-receipt text-gray-300 text-4xl mb-2"></i>
                    <p>Anda belum memiliki pesanan</p>
                    <a href="{{ route('user.orders') }}" class="mt-2 inline-block text-amber-500 hover:text-amber-600">Pesan Sekarang</a>
                </div>
            @endforelse
        </div>
        
        @if(count($recentOrders) > 0)
        <div class="bg-gray-50 p-3 text-center">
            <a href="{{ route('user.orders') }}" class="text-amber-500 hover:text-amber-600 text-sm font-medium">
                Lihat Semua Pesanan <i class="fas fa-chevron-right ml-1 text-xs"></i>
            </a>
        </div>
        @endif
    </div>
    
    <!-- Upcoming Reservations -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-brown-800 py-4 px-6">
            <div class="flex items-center">
                <h2 class="text-lg font-bold text-amber-400 mr-2">Reservasi Mendatang</h2>
                <span class="info-icon" data-tippy-content="Daftar reservasi meja yang akan datang">
                    <i class="fas fa-info-circle text-amber-300 text-sm"></i>
                </span>
            </div>
        </div>
        
        <div class="divide-y divide-gray-200">
            @forelse($upcomingReservations as $reservation)
                <div class="p-4 hover:bg-gray-50 transition duration-150 ease-in-out">
                    <div class="flex justify-between">
                        <div>
                            <p class="font-medium text-gray-800">{{ $reservation->name ?? 'Reservasi' }} - {{ $reservation->guests ?? 2 }} Orang</p>
                            <p class="text-sm text-gray-500">
                                <i class="fas fa-calendar-day mr-1 text-gray-400"></i> 
                                {{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d M Y') }}
                                <i class="fas fa-clock ml-2 mr-1 text-gray-400"></i>
                                {{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <span class="px-2 py-1 text-xs rounded bg-amber-100 text-amber-700 info-status" data-tippy-content="Reservasi Anda telah dikonfirmasi oleh pihak restoran">Dikonfirmasi</span>
                            <p class="text-right mt-1 text-gray-500 text-sm">
                                <i class="fas fa-map-marker-alt mr-1"></i> {{ $reservation->table_location ?? 'Indoor' }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-gray-500">
                    <i class="fas fa-calendar-alt text-gray-300 text-4xl mb-2"></i>
                    <p>Anda belum memiliki reservasi mendatang</p>
                    <a href="{{ route('user.reservations') }}" class="mt-2 inline-block text-amber-500 hover:text-amber-600">Buat Reservasi</a>
                </div>
            @endforelse
        </div>
        
        @if(count($upcomingReservations) > 0)
        <div class="bg-gray-50 p-3 text-center">
            <a href="{{ route('user.reservations') }}" class="text-amber-500 hover:text-amber-600 text-sm font-medium">
                Lihat Semua Reservasi <i class="fas fa-chevron-right ml-1 text-xs"></i>
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Recommended Products -->
<div class="mb-8">
    <div class="flex items-center justify-between mb-5">
        <div class="flex items-center">
            <h2 class="text-xl font-serif font-bold text-brown-900 mr-2">Rekomendasi untuk Anda</h2>
            <span class="info-icon" data-tippy-content="Menu yang direkomendasikan berdasarkan preferensi dan pesanan Anda sebelumnya">
                <i class="fas fa-info-circle text-amber-500 text-sm"></i>
            </span>
        </div>
        <a href="#" class="text-amber-500 hover:text-amber-600 text-sm font-medium">
            Lihat Semua <i class="fas fa-chevron-right ml-1 text-xs"></i>
        </a>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($recommendations as $item)
        <div class="bg-white rounded-lg shadow-md overflow-hidden transition-all duration-300 hover:shadow-lg">
            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-40 object-cover">
            <div class="p-4">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="font-bold text-gray-800">{{ $item['name'] }}</h3>
                    <span class="font-bold text-amber-500">{{ $item['price'] }}</span>
                </div>
                <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $item['description'] }}</p>
                <button class="w-full py-2 bg-amber-400 text-brown-900 rounded-md font-medium hover:bg-amber-500 transition duration-150 ease-in-out">
                    <i class="fas fa-shopping-cart mr-1"></i> Pesan Sekarang
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Special Offer Banner -->
<div class="bg-gradient-to-r from-amber-500 to-brown-800 rounded-lg p-6 shadow-lg mb-8 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-32 h-32 -mt-8 -mr-8 rounded-full bg-amber-400 opacity-20"></div>
    <div class="absolute bottom-0 left-0 w-24 h-24 -mb-6 -ml-6 rounded-full bg-amber-400 opacity-20"></div>
    <div class="flex flex-col md:flex-row items-center justify-between relative z-10">
        <div class="mb-6 md:mb-0 md:mr-8 max-w-xl">
            <div class="flex items-center px-3 py-1 bg-amber-400 text-brown-900 rounded-full text-sm font-bold mb-3 shadow-sm">
                <span class="mr-1">Penawaran Khusus Hari Ini!</span>
                <span class="info-icon" data-tippy-content="Penawaran spesial yang hanya berlaku hari ini saja. Segera klaim sebelum berakhir!">
                    <i class="fas fa-info-circle text-brown-700 text-xs"></i>
                </span>
            </div>
            <h3 class="text-2xl md:text-3xl font-bold text-white mb-3">Dapatkan dua cangkir kopi apa saja dengan harga satu. 🔥</h3>
            <p class="text-amber-100 mb-5 text-lg">Penawaran khusus untuk hari ini!</p>
            <button class="px-6 py-3 bg-amber-400 text-brown-900 rounded-md font-bold hover:bg-amber-500 transition duration-150 ease-in-out shadow-md transform hover:scale-105">
                <i class="fas fa-ticket-alt mr-2"></i> Klaim Penawaran
            </button>
        </div>
        <div class="block w-full md:w-auto">
            <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-1.2.1&auto=format&fit=crop&w=300&q=80" alt="Special Offer" class="rounded-lg h-40 w-full md:w-56 object-cover shadow-md border-2 border-amber-300">
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="bg-amber-50 rounded-lg p-6 shadow-sm mb-8">
    <div class="flex items-center mb-4">
        <h2 class="text-md font-bold text-brown-900 mr-2">Tautan Cepat</h2>
        <span class="info-icon" data-tippy-content="Akses cepat ke halaman yang sering dikunjungi">
            <i class="fas fa-info-circle text-amber-500 text-sm"></i>
        </span>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <a href="#" class="flex items-center p-3 bg-white rounded-md shadow-sm hover:bg-gray-50 transition duration-150 ease-in-out">
            <i class="fas fa-clipboard-list text-amber-500 mr-2"></i> Menu
        </a>
        <a href="#" class="flex items-center p-3 bg-white rounded-md shadow-sm hover:bg-gray-50 transition duration-150 ease-in-out">
            <i class="fas fa-tags text-amber-500 mr-2"></i> Promo
        </a>
        <a href="#" class="flex items-center p-3 bg-white rounded-md shadow-sm hover:bg-gray-50 transition duration-150 ease-in-out">
            <i class="fas fa-star text-amber-500 mr-2"></i> Ulasan
        </a>
        <a href="#" class="flex items-center p-3 bg-white rounded-md shadow-sm hover:bg-gray-50 transition duration-150 ease-in-out">
            <i class="fas fa-headset text-amber-500 mr-2"></i> Bantuan
        </a>
    </div>
</div>

<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="{{ asset('module/tippy/tippy.umd.min.js') }}"></script>
<script src="{{ asset('js/user-layouts/user-dashboard.js') }}"></script>
@endsection
