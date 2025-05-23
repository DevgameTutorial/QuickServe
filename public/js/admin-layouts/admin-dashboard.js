// Inisialisasi Tippy.js untuk tooltips
document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi komponen dashboard dan tooltips
    initTooltips();
});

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
            tippy('.info-icon:not([data-tippy-content=""]):not([data-tippy])', {
                placement: 'top',
                arrow: true,
                animation: 'scale',
                theme: 'amber',
                duration: [300, 250],
                offset: [0, 8],
            });
            
            tippy('.info-status:not([data-tippy-content=""]):not([data-tippy])', {
                placement: 'top',
                arrow: true,
                animation: 'scale',
                theme: 'amber',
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

// Inisialisasi Chart.js untuk Grafik Penjualan
const salesChartCtx = document.getElementById('salesChart').getContext('2d');
const salesChart = new Chart(salesChartCtx, {
    type: 'line',
    data: {
        labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
        datasets: [{
            label: 'Penjualan (dalam ribu Rupiah)',
            data: [150, 220, 180, 200, 250, 300, 280],
            backgroundColor: 'rgba(217, 119, 6, 0.2)',
            borderColor: 'rgba(217, 119, 6, 1)',
            borderWidth: 2,
            tension: 0.3,
            pointBackgroundColor: 'rgba(217, 119, 6, 1)',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)',
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

// Inisialisasi Chart.js untuk Menu Populer
const popularItemsChartCtx = document.getElementById('popularItemsChart').getContext('2d');
const popularItemsChart = new Chart(popularItemsChartCtx, {
    type: 'doughnut',
    data: {
        labels: ['Nasi Goreng Spesial', 'Ayam Bakar', 'Es Teh Manis', 'Sate Ayam', 'Mie Goreng'],
        datasets: [{
            data: [30, 25, 15, 18, 12],
            backgroundColor: [
                'rgba(245, 158, 11, 0.8)',
                'rgba(5, 150, 105, 0.8)',
                'rgba(59, 130, 246, 0.8)',
                'rgba(139, 92, 246, 0.8)',
                'rgba(239, 68, 68, 0.8)'
            ],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'right',
                labels: {
                    usePointStyle: true,
                    padding: 15,
                    font: {
                        size: 11
                    }
                }
            }
        },
        cutout: '65%'
    }
});