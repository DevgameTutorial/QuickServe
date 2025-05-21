@extends('layouts.navbar')

@section('container')
<!-- Hero Section -->
<section id="beranda" class="relative bg-cover bg-center h-screen flex items-center" style="background-image: url('https://images.unsplash.com/photo-1559925393-8be0ec4767c8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1951&q=80');">
    <div class="absolute inset-0 bg-black opacity-60"></div>
    <div class="container mx-auto px-4 z-5 text-center">
        <h1 class="text-5xl md:text-6xl font-bold text-white mb-4 font-serif">QuickServe Café</h1>
        <p class="text-xl text-amber-200 mb-8">Nikmati pengalaman kopi dan hidangan berkualitas dalam suasana yang nyaman</p>
        <div class="flex justify-center space-x-4">
            <a href="#menu" class="px-6 py-3 bg-amber-400 text-brown-900 rounded-full font-medium hover:bg-amber-500 transition duration-150 ease-in-out shadow-md">Lihat Menu</a>
            <a href="#reservasi" class="px-6 py-3 border-2 border-amber-400 text-amber-400 rounded-full font-medium hover:bg-amber-400 hover:text-brown-900 transition duration-150 ease-in-out">Reservasi</a>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-16 bg-amber-50">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 mb-10 md:mb-0">
                <img src="https://images.unsplash.com/photo-1559925393-8be0ec4767c8?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" alt="Cafe Interior" class="rounded-lg shadow-lg w-full h-auto object-cover">
            </div>
            <div class="md:w-1/2 md:pl-10">
                <h2 class="text-3xl font-serif font-bold text-brown-900 mb-4">Tentang QuickServe</h2>
                <p class="text-gray-700 mb-6">QuickServe didirikan pada tahun 2020 dengan visi untuk menyajikan kopi berkualitas tinggi dan hidangan lezat dengan layanan yang cepat dan ramah. Kami menggunakan bahan-bahan segar dan berkualitas untuk menjamin kepuasan pelanggan kami.</p>
                <p class="text-gray-700 mb-6">Café kami menawarkan suasana yang nyaman dan santai, cocok untuk bertemu teman, bekerja, atau sekadar menikmati waktu sendiri dengan secangkir kopi.</p>
                <div class="flex items-center space-x-8">
                    <div class="text-center">
                        <span class="block text-4xl font-bold text-amber-500">3+</span>
                        <span class="text-gray-600">Tahun Pengalaman</span>
                    </div>
                    <div class="text-center">
                        <span class="block text-4xl font-bold text-amber-500">20+</span>
                        <span class="text-gray-600">Menu Spesial</span>
                    </div>
                    <div class="text-center">
                        <span class="block text-4xl font-bold text-amber-500">1000+</span>
                        <span class="text-gray-600">Pelanggan Puas</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Menu Section -->
<section id="menu" class="py-16 bg-brown-800 text-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-serif font-bold text-amber-400 mb-4">Menu Favorit Kami</h2>
            <p class="text-gray-300 max-w-2xl mx-auto">Nikmati berbagai pilihan kopi premium dan hidangan lezat yang kami sajikan dengan cinta dan dedikasi</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Menu Item 1 -->
            <div class="bg-brown-700 rounded-lg overflow-hidden shadow-lg transition-transform duration-300 hover:scale-105">
                <img src="https://images.unsplash.com/photo-1541167760496-1628856ab772?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" alt="Cappuccino" class="w-full h-56 object-cover">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-amber-300">Cappuccino</h3>
                        <span class="bg-amber-400 text-brown-900 px-2 py-1 rounded-full text-sm font-bold">Rp 35.000</span>
                    </div>
                    <p class="text-gray-300 mb-4">Espresso yang dicampur dengan susu yang dikukus dan berbusa, disajikan dengan taburan bubuk cokelat.</p>
                    <button class="w-full py-2 bg-amber-400 text-brown-900 rounded-md font-medium hover:bg-amber-500 transition duration-150 ease-in-out">Pesan Sekarang</button>
                </div>
            </div>
            
            <!-- Menu Item 2 -->
            <div class="bg-brown-700 rounded-lg overflow-hidden shadow-lg transition-transform duration-300 hover:scale-105">
                <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" alt="Latte" class="w-full h-56 object-cover">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-amber-300">Caramel Latte</h3>
                        <span class="bg-amber-400 text-brown-900 px-2 py-1 rounded-full text-sm font-bold">Rp 38.000</span>
                    </div>
                    <p class="text-gray-300 mb-4">Espresso yang dicampur dengan susu panas dan sirup karamel, disajikan dengan whipped cream.</p>
                    <button class="w-full py-2 bg-amber-400 text-brown-900 rounded-md font-medium hover:bg-amber-500 transition duration-150 ease-in-out">Pesan Sekarang</button>
                </div>
            </div>
            
            <!-- Menu Item 3 -->
            <div class="bg-brown-700 rounded-lg overflow-hidden shadow-lg transition-transform duration-300 hover:scale-105">
                <img src="https://images.unsplash.com/photo-1608198093002-ad4e005484ec?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" alt="Croissant" class="w-full h-56 object-cover">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-amber-300">Croissant Sandwich</h3>
                        <span class="bg-amber-400 text-brown-900 px-2 py-1 rounded-full text-sm font-bold">Rp 45.000</span>
                    </div>
                    <p class="text-gray-300 mb-4">Croissant segar diisi dengan keju, ham, dan sayuran, disajikan dengan salad segar.</p>
                    <button class="w-full py-2 bg-amber-400 text-brown-900 rounded-md font-medium hover:bg-amber-500 transition duration-150 ease-in-out">Pesan Sekarang</button>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-10">
            <a href="#" class="inline-block px-6 py-3 border-2 border-amber-400 text-amber-400 rounded-lg font-medium hover:bg-amber-400 hover:text-brown-900 transition duration-150 ease-in-out">Lihat Menu Lengkap</a>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="layanan" class="py-16 bg-amber-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-serif font-bold text-brown-900 mb-4">Layanan Kami</h2>
            <p class="text-gray-700 max-w-2xl mx-auto">Kami menawarkan berbagai layanan untuk memenuhi kebutuhan Anda</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <div class="bg-white p-8 rounded-lg shadow-md text-center transition-transform duration-300 hover:scale-105">
                <div class="bg-amber-400 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-coffee text-brown-900 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-brown-900 mb-3">Coffee-to-Go</h3>
                <p class="text-gray-600">Pesan kopi favorit Anda dan ambil tanpa harus menunggu lama. Sempurna untuk mereka yang sibuk.</p>
            </div>
            
            <!-- Service 2 -->
            <div class="bg-white p-8 rounded-lg shadow-md text-center transition-transform duration-300 hover:scale-105">
                <div class="bg-amber-400 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-utensils text-brown-900 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-brown-900 mb-3">Dine-In Experience</h3>
                <p class="text-gray-600">Nikmati makanan dan minuman Anda di café kami yang nyaman dengan suasana yang santai dan pelayanan ramah.</p>
            </div>
            
            <!-- Service 3 -->
            <div class="bg-white p-8 rounded-lg shadow-md text-center transition-transform duration-300 hover:scale-105">
                <div class="bg-amber-400 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-birthday-cake text-brown-900 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-brown-900 mb-3">Event Catering</h3>
                <p class="text-gray-600">Kami menyediakan layanan katering untuk acara khusus seperti ulang tahun, rapat, dan acara perusahaan.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section id="testimoni" class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-serif font-bold text-brown-900 mb-4">Apa Kata Pelanggan Kami</h2>
            <p class="text-gray-700 max-w-2xl mx-auto">Dengarkan pengalaman pelanggan yang telah menikmati kopi dan makanan di QuickServe</p>
        </div>
        
        <div id="testimonial-slider" class="flex overflow-x-hidden">
            <div class="testimonial-slide flex-shrink-0 w-full md:w-1/2 lg:w-1/3 px-4">
                <div class="bg-white p-8 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="flex-shrink-0">
                            <img class="h-12 w-12 rounded-full" src="https://randomuser.me/api/portraits/women/32.jpg" alt="Customer">
                        </div>
                        <div class="ml-4">
                            <h4 class="text-lg font-bold text-brown-900">Sarah J.</h4>
                            <div class="flex text-amber-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"Kopi terbaik di kota! Saya selalu mampir ke QuickServe sebelum bekerja. Cappuccino mereka sempurna dan pelayanannya selalu ramah."</p>
                </div>
            </div>
            
            <div class="testimonial-slide flex-shrink-0 w-full md:w-1/2 lg:w-1/3 px-4">
                <div class="bg-white p-8 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="flex-shrink-0">
                            <img class="h-12 w-12 rounded-full" src="https://randomuser.me/api/portraits/men/46.jpg" alt="Customer">
                        </div>
                        <div class="ml-4">
                            <h4 class="text-lg font-bold text-brown-900">Ahmad R.</h4>
                            <div class="flex text-amber-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"Saya sering mengadakan pertemuan bisnis kecil di sini. Suasananya tenang, Wi-Fi cepat, dan croissant sandwich mereka luar biasa!"</p>
                </div>
            </div>
            
            <div class="testimonial-slide flex-shrink-0 w-full md:w-1/2 lg:w-1/3 px-4">
                <div class="bg-white p-8 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="flex-shrink-0">
                            <img class="h-12 w-12 rounded-full" src="https://randomuser.me/api/portraits/women/65.jpg" alt="Customer">
                        </div>
                        <div class="ml-4">
                            <h4 class="text-lg font-bold text-brown-900">Dewi K.</h4>
                            <div class="flex text-amber-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"QuickServe adalah tempat favorit saya untuk bersantai di akhir pekan. Hidangan penutup mereka sangat enak, terutama tiramisu!"</p>
                </div>
            </div>
        </div>
        
        <div class="flex justify-center mt-6 space-x-2" id="testimonial-dots">
            <button class="w-3 h-3 rounded-full bg-amber-400 testimonial-dot active"></button>
            <button class="w-3 h-3 rounded-full bg-gray-300 testimonial-dot"></button>
            <button class="w-3 h-3 rounded-full bg-gray-300 testimonial-dot"></button>
        </div>
    </div>
</section>

<!-- Contact and Reservation Section -->
<section id="kontak" class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row">
            <!-- Contact Info -->
            <div class="md:w-1/2 md:pr-10 mb-10 md:mb-0">
                <h2 class="text-4xl font-serif font-bold text-brown-900 mb-6">Hubungi Kami</h2>
                <p class="text-gray-700 mb-8">Jangan ragu untuk menghubungi kami jika Anda memiliki pertanyaan atau ingin membuat reservasi.</p>
                
                <div class="mb-6 flex items-start">
                    <div class="bg-amber-400 rounded-full w-10 h-10 flex items-center justify-center mr-4 mt-1">
                        <i class="fas fa-map-marker-alt text-brown-900"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-brown-900 mb-1">Lokasi</h4>
                        <p class="text-gray-600">Jl. Merdeka No. 123, Jakarta Pusat, 10110</p>
                    </div>
                </div>
                
                <div class="mb-6 flex items-start">
                    <div class="bg-amber-400 rounded-full w-10 h-10 flex items-center justify-center mr-4 mt-1">
                        <i class="fas fa-phone text-brown-900"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-brown-900 mb-1">Telepon</h4>
                        <p class="text-gray-600">+62 21 1234 5678</p>
                    </div>
                </div>
                
                <div class="mb-6 flex items-start">
                    <div class="bg-amber-400 rounded-full w-10 h-10 flex items-center justify-center mr-4 mt-1">
                        <i class="fas fa-envelope text-brown-900"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-brown-900 mb-1">Email</h4>
                        <p class="text-gray-600">info@quickservecafe.com</p>
                    </div>
                </div>
                
                <div class="mb-6 flex items-start">
                    <div class="bg-amber-400 rounded-full w-10 h-10 flex items-center justify-center mr-4 mt-1">
                        <i class="fas fa-clock text-brown-900"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-brown-900 mb-1">Jam Operasional</h4>
                        <p class="text-gray-600">Senin - Jumat: 08:00 - 22:00<br>Sabtu - Minggu: 09:00 - 23:00</p>
                    </div>
                </div>
                
                <div class="flex space-x-4 mt-8">
                    <a href="#" class="bg-amber-400 rounded-full w-10 h-10 flex items-center justify-center text-brown-900 transition-colors duration-300 hover:bg-amber-500">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="bg-amber-400 rounded-full w-10 h-10 flex items-center justify-center text-brown-900 transition-colors duration-300 hover:bg-amber-500">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="bg-amber-400 rounded-full w-10 h-10 flex items-center justify-center text-brown-900 transition-colors duration-300 hover:bg-amber-500">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>
            
            <!-- Reservation Form -->
            <div class="md:w-1/2" id="reservasi">
                <div class="bg-brown-800 rounded-lg p-8 shadow-xl">
                    <h3 class="text-2xl font-serif font-bold text-amber-400 mb-6 text-center">Reservasi Meja</h3>
                    <form>
                        <div class="mb-4">
                            <label class="block text-amber-200 mb-2" for="name">Nama Lengkap</label>
                            <input type="text" id="name" class="w-full px-4 py-2 rounded-md bg-brown-700 border border-brown-600 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-400" placeholder="Masukkan nama Anda">
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-amber-200 mb-2" for="email">Email</label>
                            <input type="email" id="email" class="w-full px-4 py-2 rounded-md bg-brown-700 border border-brown-600 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-400" placeholder="Masukkan email Anda">
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-amber-200 mb-2" for="phone">Nomor Telepon</label>
                            <input type="tel" id="phone" class="w-full px-4 py-2 rounded-md bg-brown-700 border border-brown-600 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-400" placeholder="Masukkan nomor telepon Anda">
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-amber-200 mb-2" for="date">Tanggal</label>
                                <input type="date" id="date" class="w-full px-4 py-2 rounded-md bg-brown-700 border border-brown-600 text-white focus:outline-none focus:ring-2 focus:ring-amber-400">
                            </div>
                            
                            <div>
                                <label class="block text-amber-200 mb-2" for="time">Waktu</label>
                                <input type="time" id="time" class="w-full px-4 py-2 rounded-md bg-brown-700 border border-brown-600 text-white focus:outline-none focus:ring-2 focus:ring-amber-400">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-amber-200 mb-2" for="guests">Jumlah Tamu</label>
                            <select id="guests" class="w-full px-4 py-2 rounded-md bg-brown-700 border border-brown-600 text-white focus:outline-none focus:ring-2 focus:ring-amber-400">
                                <option value="1">1 orang</option>
                                <option value="2">2 orang</option>
                                <option value="3">3 orang</option>
                                <option value="4">4 orang</option>
                                <option value="5+">5+ orang</option>
                            </select>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-amber-200 mb-2" for="message">Pesan Tambahan (Opsional)</label>
                            <textarea id="message" rows="3" class="w-full px-4 py-2 rounded-md bg-brown-700 border border-brown-600 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-400" placeholder="Masukkan pesan atau permintaan khusus Anda"></textarea>
                        </div>
                        
                        <button type="submit" class="w-full py-3 bg-amber-400 text-brown-900 rounded-md font-medium hover:bg-amber-500 transition duration-150 ease-in-out shadow-md">Kirim Reservasi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection