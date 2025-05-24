document.addEventListener('DOMContentLoaded', function() {
    // Variabel untuk menyimpan data menu yang diambil dari server
    let menuItems = [];
    
    // Inisialisasi pencarian dan filter
    const searchInput = document.getElementById('search-menu');
    const categoryFilter = document.getElementById('category-filter');
    const sortMenu = document.getElementById('sort-menu');
    const menuContainer = document.getElementById('menu-container');
    const noResults = document.getElementById('no-results');
    
    // Modal elements
    const menuDetailModal = document.getElementById('menu-detail-modal');
    const closeModal = document.getElementById('close-modal');
    const modalMenuName = document.getElementById('modal-menu-name');
    const modalMenuImage = document.getElementById('modal-menu-image');
    const modalCategory = document.getElementById('modal-category');
    const modalDescription = document.getElementById('modal-description');
    const modalPriceContainer = document.getElementById('modal-price-container');
    const modalDiscountBadge = document.getElementById('modal-discount-badge');
    const modalAdditionalImages = document.getElementById('modal-additional-images');
    const modalAvailabilityContainer = document.getElementById('modal-availability-container');
    
    // Ambil data menu dari server menggunakan AJAX
    function fetchMenuData() {
        fetch('/user/menu-data')
            .then(response => response.json())
            .then(data => {
                menuItems = data.menuItems;
                // Menyimpan data asli untuk filtering
                initEventListeners();
            })
            .catch(error => {
                console.error('Error fetching menu data:', error);
            });
    }
    
    // Fungsi untuk filter dan sort menu
    function filterAndSortMenu() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        const selectedCategory = categoryFilter.value;
        const sortOption = sortMenu.value;
        
        // Filter berdasarkan search dan kategori
        let filteredItems = Array.from(document.querySelectorAll('.menu-item'));
        
        filteredItems.forEach(item => {
            const menuName = item.querySelector('.menu-name').textContent.toLowerCase();
            const menuDescription = item.querySelector('.menu-description').textContent.toLowerCase();
            const menuCategory = item.getAttribute('data-category');
            
            const matchesSearch = menuName.includes(searchTerm) || menuDescription.includes(searchTerm);
            const matchesCategory = selectedCategory === '' || menuCategory === selectedCategory;
            
            if (matchesSearch && matchesCategory) {
                item.classList.remove('hidden');
            } else {
                item.classList.add('hidden');
            }
        });
        
        // Cek apakah tidak ada hasil
        const visibleItems = menuContainer.querySelectorAll('.menu-item:not(.hidden)');
        if (visibleItems.length === 0) {
            noResults.classList.remove('hidden');
        } else {
            noResults.classList.add('hidden');
        }
        
        // Sort menu items
        const menuItemsArray = Array.from(visibleItems);
        
        menuItemsArray.sort((a, b) => {
            const nameA = a.querySelector('.menu-name').textContent;
            const nameB = b.querySelector('.menu-name').textContent;
            
            // Ekstrak harga dari elemen (menghapus format rupiah dan komma)
            let priceA = a.querySelector('.text-lg.font-bold').textContent;
            let priceB = b.querySelector('.text-lg.font-bold').textContent;
            
            priceA = parseInt(priceA.replace(/[^\d]/g, ''));
            priceB = parseInt(priceB.replace(/[^\d]/g, ''));
            
            switch (sortOption) {
                case 'name-asc':
                    return nameA.localeCompare(nameB);
                case 'name-desc':
                    return nameB.localeCompare(nameA);
                case 'price-asc':
                    return priceA - priceB;
                case 'price-desc':
                    return priceB - priceA;
                default:
                    return 0;
            }
        });
        
        // Tampilkan menu yang sudah di-sort
        menuItemsArray.forEach(item => {
            menuContainer.appendChild(item);
        });
    }
    
    // Fungsi untuk membuka modal detail menu
    function openMenuModal(menuId) {
        fetch(`/menu-data?menu_id=${menuId}`)
            .then(response => response.json())
            .then(data => {
                const menu = data.menuItem;
                const category = data.category;
                
                // Isi detail menu di modal
                modalMenuName.textContent = menu.name;
                modalCategory.textContent = category.name;
                modalDescription.textContent = menu.description || 'Tidak ada deskripsi';
                
                // Set gambar utama menu
                if (menu.image) {
                    modalMenuImage.src = `/${menu.image}`;
                    modalMenuImage.alt = menu.name;
                } else {
                    modalMenuImage.src = '/images/placeholder-food.jpg';
                    modalMenuImage.alt = 'Gambar tidak tersedia';
                }
                
                // Handle discount badge
                if (menu.discount_price > 0) {
                    const discountPercentage = Math.round(((menu.price - menu.discount_price) / menu.price) * 100);
                    modalDiscountBadge.textContent = `${discountPercentage}% OFF`;
                    modalDiscountBadge.classList.remove('hidden');
                    
                    // Set harga dengan diskon
                    modalPriceContainer.innerHTML = `
                        <div class="flex items-center">
                            <span class="text-2xl font-bold text-brown-800 mr-2">Rp ${formatNumber(menu.discount_price)}</span>
                            <span class="text-lg text-gray-500 line-through">Rp ${formatNumber(menu.price)}</span>
                        </div>
                    `;
                } else {
                    modalDiscountBadge.classList.add('hidden');
                    modalPriceContainer.innerHTML = `
                        <div>
                            <span class="text-2xl font-bold text-brown-800">Rp ${formatNumber(menu.price)}</span>
                        </div>
                    `;
                }
                
                // Tambahkan gambar tambahan jika ada
                modalAdditionalImages.innerHTML = '';
                if (menu.additional_images) {
                    try {
                        const additionalImages = typeof menu.additional_images === 'string' ? JSON.parse(menu.additional_images) : menu.additional_images;
                        additionalImages.forEach(imgPath => {
                            const imgElement = document.createElement('div');
                            imgElement.className = 'cursor-pointer rounded overflow-hidden';
                            imgElement.innerHTML = `<img src="/${imgPath}" alt="${menu.name}" class="w-full h-20 object-cover">`;
                            
                            // Event click untuk mengganti gambar utama dengan gambar thumbnail
                            imgElement.addEventListener('click', () => {
                                modalMenuImage.src = `/${imgPath}`;
                            });
                            
                            modalAdditionalImages.appendChild(imgElement);
                        });
                    } catch (e) {
                        console.error('Error parsing additional images:', e);
                    }
                }
                
                // Set status ketersediaan
                if (menu.is_available == 1) {
                    modalAvailabilityContainer.innerHTML = `
                        <div class="flex items-center text-green-600">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span>Tersedia untuk dipesan</span>
                        </div>
                    `;
                } else {
                    modalAvailabilityContainer.innerHTML = `
                        <div class="flex items-center text-red-600">
                            <i class="fas fa-times-circle mr-2"></i>
                            <span>Tidak tersedia saat ini</span>
                        </div>
                    `;
                }
                
                // Tampilkan modal
                menuDetailModal.classList.remove('hidden');
                menuDetailModal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            })
            .catch(error => {
                console.error('Error fetching menu details:', error);
            });
    }
    
    // Fungsi untuk menutup modal
    function closeMenuModal() {
        menuDetailModal.classList.add('hidden');
        menuDetailModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }
    
    // Format angka ke format rupiah
    function formatNumber(number) {
        return new Intl.NumberFormat('id-ID').format(number);
    }
    
    // Tambahkan item ke keranjang
    function addToCart(menuId, redirect = false) {
        // Mendapatkan CSRF token dari berbagai sumber
        let csrfToken = '';
        // Coba dapatkan dari meta tag
        const metaToken = document.querySelector('meta[name="csrf-token"]');
        if (metaToken) {
            csrfToken = metaToken.getAttribute('content');
        } 
        // Jika tidak ada meta tag, coba dapatkan dari input hidden dengan name="_token"
        else {
            const tokenInput = document.querySelector('input[name="_token"]');
            if (tokenInput) {
                csrfToken = tokenInput.value;
            }
        }
        
        fetch('/cart/add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                menu_id: menuId,
                quantity: 1
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Gunakan SweetAlert2 untuk notifikasi berhasil
                if (!redirect) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Barang telah ditambahkan ke keranjang',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                }
                
                // Update counter keranjang jika ada
                if (document.getElementById('cart-counter')) {
                    document.getElementById('cart-counter').textContent = data.cartCount;
                }
                
                // Jika redirect=true, arahkan ke halaman cart
                if (redirect) {
                    window.location.href = '/cart';
                }
            } else {
                Swal.fire({
                    title: 'Gagal!',
                    text: data.message || 'Gagal menambahkan ke keranjang',
                    icon: 'error',
                    timer: 3000,
                    showConfirmButton: true
                });
            }
        })
        .catch(error => {
            console.error('Error adding to cart:', error);
            Swal.fire({
                title: 'Terjadi Kesalahan',
                text: 'Silakan coba lagi',
                icon: 'error',
                timer: 3000,
                showConfirmButton: true
            });
        });
    }
    
    // Tampilkan notifikasi dengan SweetAlert2 (untuk kompatibilitas)
    function showNotification(message, type = 'success') {
        Swal.fire({
            title: type === 'success' ? 'Berhasil!' : 'Gagal!',
            text: message,
            icon: type,
            timer: type === 'success' ? 1500 : 3000,
            showConfirmButton: type !== 'success',
            toast: type === 'success',
            position: type === 'success' ? 'top-end' : 'center'
        });
    }
    
    // Initialize event listeners
    function initEventListeners() {
        // Event listener untuk search input
        searchInput.addEventListener('input', filterAndSortMenu);
        
        // Event listener untuk category filter
        categoryFilter.addEventListener('change', filterAndSortMenu);
        
        // Event listener untuk sort menu
        sortMenu.addEventListener('change', filterAndSortMenu);
        
        // Event listener untuk gambar menu (untuk membuka modal)
        document.querySelectorAll('.menu-image').forEach(element => {
            element.addEventListener('click', () => {
                const menuId = element.getAttribute('data-id');
                openMenuModal(menuId);
            });
        });

        // Event listener untuk judul menu (untuk membuka modal)
        document.querySelectorAll('.menu-title').forEach(element => {
            element.addEventListener('click', () => {
                const menuId = element.getAttribute('data-id');
                openMenuModal(menuId);
            });
        });
        
        // Event listener untuk tombol pesan
        document.querySelectorAll('.order-now').forEach(button => {
            button.addEventListener('click', (e) => {
                e.stopPropagation(); // Mencegah event click menyebar ke parent
                const menuId = button.getAttribute('data-id');
                // Cek apakah tombol tidak disabled
                if (!button.hasAttribute('disabled')) {
                    // Tambahkan ke cart dan redirect ke halaman cart
                    addToCart(menuId, true); // Parameter true berarti redirect ke cart
                } else {
                    // Jika disabled, tampilkan pesan bahwa item tidak tersedia
                    Swal.fire({
                        title: 'Tidak Tersedia',
                        text: 'Menu ini sedang tidak tersedia',
                        icon: 'info',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        });
        
        // Event listener untuk tombol add to cart
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', (e) => {
                e.stopPropagation(); // Mencegah event click menyebar ke parent
                const menuId = button.getAttribute('data-id');
                addToCart(menuId, false); // Parameter false berarti tidak redirect
            });
        });
        
        // Event listener untuk close modal
        closeModal.addEventListener('click', closeMenuModal);
        
        // Tutup modal ketika klik di luar modal content
        menuDetailModal.addEventListener('click', (e) => {
            if (e.target === menuDetailModal) {
                closeMenuModal();
            }
        });
        
        // Event listener untuk escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !menuDetailModal.classList.contains('hidden')) {
                closeMenuModal();
            }
        });
        
        // Modal action buttons sudah dihapus, jadi kita tidak perlu menambahkan event listener untuk mereka
    }
    
    // Inisialisasi data menu pada load halaman
    initEventListeners();
});
