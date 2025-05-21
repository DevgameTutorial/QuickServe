/**
 * QuickServe - User Dashboard JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi komponen dashboard
    initDashboard();
    
    // Menerapkan style untuk status badge
    applyStatusBadgeStyles();
    
    // Inisialisasi tooltips dengan tippyjs
    initTooltips();
});

/**
 * Inisialisasi semua komponen dashboard
 */
function initDashboard() {
    // Mengaktifkan tombol pesan sekarang pada rekomendasi produk
    initOrderButtons();
    
    // Inisialisasi chart statistik jika ada
    if (document.getElementById('orderChart')) {
        initOrderChart();
    }
    
    // Menginisialisasi fungsi modal untuk melihat detail
    initDetailModals();
    
    // Menangani reload data secara dinamis jika diperlukan
    setupDataRefresh();
}

/**
 * Menginisialisasi tombol pesan untuk produk rekomendasi
 */
function initOrderButtons() {
    const orderButtons = document.querySelectorAll('.recommendation-item button');
    
    orderButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const productId = this.getAttribute('data-product-id');
            if (!productId) return;
            
            // Animasi tombol saat diklik
            this.classList.add('clicked');
            
            // Menambahkan produk ke keranjang
            addToCart(productId);
            
            // Setelah 300ms, hapus kelas untuk efek animasi
            setTimeout(() => {
                this.classList.remove('clicked');
            }, 300);
        });
    });
}

/**
 * Menambahkan produk ke keranjang belanja
 * @param {number} productId - ID produk yang ditambahkan
 */
function addToCart(productId) {
    // Fitur ini akan diimplementasikan saat model Product tersedia
    console.log('Fitur menambahkan ke keranjang belum tersedia');
    showNotification('Fungsi keranjang belanja belum tersedia.', 'info');
}

/**
 * Menampilkan notifikasi kepada pengguna
 * @param {string} message - Pesan notifikasi
 * @param {string} type - Tipe notifikasi (success, error, warning, info)
 */
function showNotification(message, type = 'info') {
    // Cek apakah container notifikasi sudah ada
    let notifContainer = document.getElementById('notification-container');
    
    if (!notifContainer) {
        // Buat container notifikasi jika belum ada
        notifContainer = document.createElement('div');
        notifContainer.id = 'notification-container';
        notifContainer.style.position = 'fixed';
        notifContainer.style.top = '20px';
        notifContainer.style.right = '20px';
        notifContainer.style.zIndex = '9999';
        document.body.appendChild(notifContainer);
    }
    
    // Buat elemen notifikasi
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-message">${message}</span>
        </div>
        <button class="notification-close">&times;</button>
    `;
    
    // Style notifikasi berdasarkan tipe
    notification.style.backgroundColor = type === 'success' ? '#f0faf0' : 
                                        type === 'error' ? '#fef2f2' : 
                                        type === 'warning' ? '#fefbf0' : '#f0f7ff';
    notification.style.borderLeft = `4px solid ${
        type === 'success' ? '#10b981' : 
        type === 'error' ? '#ef4444' : 
        type === 'warning' ? '#f59e0b' : '#3b82f6'
    }`;
    notification.style.padding = '12px 15px';
    notification.style.marginBottom = '10px';
    notification.style.borderRadius = '4px';
    notification.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1)';
    notification.style.display = 'flex';
    notification.style.justifyContent = 'space-between';
    notification.style.alignItems = 'center';
    
    // Tambahkan notifikasi ke container
    notifContainer.appendChild(notification);
    
    // Tambahkan event handler untuk tombol tutup
    const closeButton = notification.querySelector('.notification-close');
    closeButton.addEventListener('click', () => {
        notifContainer.removeChild(notification);
    });
    
    // Hapus notifikasi setelah 5 detik
    setTimeout(() => {
        if (notification.parentNode) {
            notification.classList.add('fade-out');
            setTimeout(() => {
                if (notification.parentNode) {
                    notifContainer.removeChild(notification);
                }
            }, 300);
        }
    }, 5000);
}

/**
 * Inisialisasi chart untuk statistik pesanan
 */
function initOrderChart() {
    const ctx = document.getElementById('orderChart').getContext('2d');
    
    // Data dummy untuk chart, idealnya diambil dari server via AJAX
    const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
    const orderData = [4, 6, 8, 5, 12, 8];
    
    // Buat chart dengan Chart.js (pastikan Chart.js sudah di-include)
    if (typeof Chart !== 'undefined') {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Pesanan',
                    data: orderData,
                    borderColor: '#D97706',
                    backgroundColor: 'rgba(217, 119, 6, 0.1)',
                    borderWidth: 2,
                    pointBackgroundColor: '#D97706',
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }
}

/**
 * Inisialisasi modal untuk melihat detail
 */
function initDetailModals() {
    // Tombol untuk membuka modal detail pesanan
    const orderDetailButtons = document.querySelectorAll('.view-order-detail');
    orderDetailButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const orderId = this.getAttribute('data-order-id');
            if (!orderId) return;
            
            fetchOrderDetails(orderId);
        });
    });
    
    // Tombol untuk membuka modal detail reservasi
    const reservationDetailButtons = document.querySelectorAll('.view-reservation-detail');
    reservationDetailButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const reservationId = this.getAttribute('data-reservation-id');
            if (!reservationId) return;
            
            fetchReservationDetails(reservationId);
        });
    });
}

/**
 * Mengambil detail pesanan dari server
 * @param {number} orderId - ID pesanan
 */
function fetchOrderDetails(orderId) {
    // Fitur ini akan diimplementasikan saat model Order tersedia
    console.log('Fitur melihat detail pesanan belum tersedia');
    showNotification('Detail pesanan belum tersedia.', 'info');
}

/**
 * Mengambil detail reservasi dari server
 * @param {number} reservationId - ID reservasi
 */
function fetchReservationDetails(reservationId) {
    // Fitur ini akan diimplementasikan saat model Reservation tersedia
    console.log('Fitur melihat detail reservasi belum tersedia');
    showNotification('Detail reservasi belum tersedia.', 'info');
}

/**
 * Menampilkan modal dengan detail
 * @param {string} title - Judul modal
 * @param {string} content - Konten HTML modal
 */
function showDetailModal(title, content) {
    // Cek apakah elemen modal sudah ada
    let modalContainer = document.getElementById('detail-modal-container');
    
    if (!modalContainer) {
        // Buat container modal jika belum ada
        modalContainer = document.createElement('div');
        modalContainer.id = 'detail-modal-container';
        document.body.appendChild(modalContainer);
    }
    
    // Buat elemen modal
    modalContainer.innerHTML = `
        <div class="fixed inset-0 bg-black bg-opacity-50 z-40 flex items-center justify-center p-4" id="modal-backdrop">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[80vh] overflow-hidden z-50">
                <div class="px-6 py-4 border-b flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">${title}</h3>
                    <button type="button" class="text-gray-400 hover:text-gray-500" id="modal-close">
                        <span class="sr-only">Tutup</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="px-6 py-4 overflow-y-auto max-h-[calc(80vh-10rem)]">
                    ${content}
                </div>
                <div class="px-6 py-3 bg-gray-50 text-right">
                    <button type="button" class="py-2 px-4 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400" id="modal-close-btn">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    `;
    
    // Tambahkan event listener untuk tombol tutup
    document.getElementById('modal-close').addEventListener('click', closeModal);
    document.getElementById('modal-close-btn').addEventListener('click', closeModal);
    document.getElementById('modal-backdrop').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
    
    // Mencegah scrolling di background
    document.body.style.overflow = 'hidden';
    
    // Fungsi untuk menutup modal
    function closeModal() {
        modalContainer.innerHTML = '';
        document.body.style.overflow = '';
    }
}

/**
 * Render HTML untuk detail pesanan
 * @param {Object} order - Data pesanan
 * @return {string} - HTML content
 */
function renderOrderDetails(order) {
    // Fungsi ini akan diimplementasikan saat model Order tersedia
    return '<p class="p-4 text-center text-gray-500">Detail pesanan belum tersedia. Fitur ini akan diimplementasikan nanti.</p>';
}

/**
 * Render HTML untuk detail reservasi
 * @param {Object} reservation - Data reservasi
 * @return {string} - HTML content
 */
function renderReservationDetails(reservation) {
    // Fungsi ini akan diimplementasikan saat model Reservation tersedia
    return '<p class="p-4 text-center text-gray-500">Detail reservasi belum tersedia. Fitur ini akan diimplementasikan nanti.</p>';
}

/**
 * Menyiapkan refresh data secara otomatis
 */
function setupDataRefresh() {
    // Cek apakah perlu refresh otomatis (jika ada elemen dengan data-auto-refresh="true")
    const autoRefreshElements = document.querySelectorAll('[data-auto-refresh="true"]');
    
    if (autoRefreshElements.length > 0) {
        // Set interval untuk refresh data setiap 5 menit
        setInterval(() => {
            refreshDashboardData();
        }, 5 * 60 * 1000); // 5 menit
    }
}

/**
 * Refresh data dashboard melalui AJAX
 */
function refreshDashboardData() {
    // Fungsi ini akan diimplementasikan saat API dan model tersedia
    console.log('Refresh dashboard data: fitur belum tersedia');
}

/**
 * Update bagian pesanan terbaru
 * @param {Array} orders - Data pesanan terbaru
 */
function updateRecentOrders(orders) {
    // Fungsi ini akan diimplementasikan saat model Order tersedia
    console.log('Update recent orders: fitur belum tersedia');
}

/**
 * Update bagian reservasi mendatang
 * @param {Array} reservations - Data reservasi mendatang
 */
function updateUpcomingReservations(reservations) {
    // Fungsi ini akan diimplementasikan saat model Reservation tersedia
    console.log('Update upcoming reservations: fitur belum tersedia');
}

/**
 * Update statistik di dashboard
 * @param {Object} stats - Data statistik dashboard
 */
function updateDashboardStats(stats) {
    // Update card total pesanan
    const totalOrdersEl = document.getElementById('total-orders');
    if (totalOrdersEl && stats.totalOrders !== undefined) {
        totalOrdersEl.textContent = stats.totalOrders;
    }
    
    // Update card total reservasi
    const totalReservationsEl = document.getElementById('total-reservations');
    if (totalReservationsEl && stats.totalReservations !== undefined) {
        totalReservationsEl.textContent = stats.totalReservations;
    }
    
    // Update card total layanan
    const totalServicesEl = document.getElementById('total-services');
    if (totalServicesEl && stats.totalServices !== undefined) {
        totalServicesEl.textContent = stats.totalServices;
    }
    
    // Update card total pengeluaran
    const totalSpentEl = document.getElementById('total-spent');
    if (totalSpentEl && stats.totalSpent !== undefined) {
        totalSpentEl.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(stats.totalSpent);
    }
}

/**
 * Menerapkan style CSS untuk status badge berdasarkan atribut data-status
 */
function applyStatusBadgeStyles() {
    const statusBadges = document.querySelectorAll('.status-badge');
    
    statusBadges.forEach(badge => {
        const status = badge.getAttribute('data-status');
        
        switch(status) {
            case 'pending':
                badge.classList.add('bg-yellow-100', 'text-yellow-700');
                break;
            case 'processing':
                badge.classList.add('bg-blue-100', 'text-blue-700');
                break;
            case 'completed':
                badge.classList.add('bg-green-100', 'text-green-700');
                break;
            case 'cancelled':
                badge.classList.add('bg-red-100', 'text-red-700');
                break;
            case 'delivered':
                badge.classList.add('bg-green-100', 'text-green-700');
                break;
            case 'confirmed':
                badge.classList.add('bg-teal-100', 'text-teal-700');
                break;
            case 'accepted':
                badge.classList.add('bg-blue-100', 'text-blue-700');
                break;
            case 'rejected':
                badge.classList.add('bg-red-100', 'text-red-700');
                break;
            default:
                badge.classList.add('bg-gray-100', 'text-gray-700');
                break;
        }
    });
}

/**
 * Menginisialisasi tooltip pada seluruh elemen info-icon dan info-status
 */
function initTooltips() {
    // Pastikan tippy tersedia
    if (typeof tippy === 'undefined') {
        console.error('Tippy.js tidak tersedia. Pastikan library telah dimuat dengan benar.');
        return;
    }
    
    // Menginisialisasi tippy untuk semua elemen dengan kelas info-icon
    tippy('.info-icon', {
        placement: 'top',
        arrow: true,
        animation: 'scale',
        theme: 'amber',
        duration: [300, 250],
        offset: [0, 8],
        // Gunakan data-tippy-content dari HTML untuk konten tooltip
    });
    
    // Menginisialisasi tippy untuk semua elemen status badge yang memiliki data-tippy-content
    tippy('.info-status', {
        placement: 'top',
        arrow: true,
        animation: 'scale',
        theme: 'amber',
        duration: [300, 250],
        offset: [0, 8],
        // Gunakan data-tippy-content dari HTML untuk konten tooltip
    });
    
    // Inisialisasi icon informasi dinamis jika ada
    addInfoIconToDynamicElements();
}

/**
 * Menambahkan icon informasi pada elemen yang dimuat secara dinamis
 */
function addInfoIconToDynamicElements() {
    // Fungsi ini akan dipanggil setelah AJAX request atau setelah elemen baru ditambahkan ke DOM
    
    // Observer untuk mendeteksi perubahan DOM
    const observer = new MutationObserver(function(mutations) {
        // Cek apakah ada elemen baru yang ditambahkan
        let needToRefreshTooltips = false;
        
        mutations.forEach(function(mutation) {
            if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
                mutation.addedNodes.forEach(function(node) {
                    // Cek apakah node adalah elemen HTML
                    if (node.nodeType === 1) {
                        // Cek apakah elemen baru memiliki elemen dengan kelas info-icon atau info-status
                        if (node.querySelector('.info-icon, .info-status')) {
                            needToRefreshTooltips = true;
                        }
                    }
                });
            }
        });
        
        // Jika ada elemen baru yang memerlukan tooltip, inisialisasi ulang tippy
        if (needToRefreshTooltips && typeof tippy !== 'undefined') {
            tippy('.info-icon:not([data-tippy-content=""])', {
                placement: 'top',
                arrow: true,
                animation: 'scale',
                theme: 'light',
                duration: [300, 250],
                offset: [0, 8],
            });
            
            tippy('.info-status:not([data-tippy-content=""])', {
                placement: 'top',
                arrow: true,
                animation: 'scale',
                theme: 'light',
                duration: [300, 250],
                offset: [0, 8],
            });
        }
    });
    
    // Mulai mengobservasi DOM
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
}
