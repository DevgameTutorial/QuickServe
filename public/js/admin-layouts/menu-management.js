document.addEventListener('DOMContentLoaded', function() {
    // Element references
    const tambahMenuBtn = document.getElementById('tambahMenuBtn');
    const menuModal = document.getElementById('menuModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const menuForm = document.getElementById('menuForm');
    const modalTitle = document.getElementById('modalTitle');
    const menuId = document.getElementById('menuId');
    const deleteConfirmModal = document.getElementById('deleteConfirmModal');
    const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    const filterKategori = document.getElementById('filterKategori');
    const filterStatus = document.getElementById('filterStatus');
    const pencarianMenu = document.getElementById('pencarianMenu');
    
    // Token CSRF
    let csrfToken = '';
    const metaToken = document.querySelector('meta[name="csrf-token"]');
    if (metaToken) {
        csrfToken = metaToken.getAttribute('content');
    }
    
    // Event untuk tombol tambah menu
    if (tambahMenuBtn) {
        tambahMenuBtn.addEventListener('click', function() {
            resetForm();
            if (modalTitle) modalTitle.textContent = 'Tambah Menu Baru';
            if (menuModal) {
                menuModal.classList.remove('hidden');
                menuModal.classList.add('flex');
            }
        });
    }
    
    // Event untuk tombol close modal
    if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
    if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
    
    // Fungsi tutup modal
    function closeModal() {
        if (menuModal) {
            menuModal.classList.add('hidden');
            menuModal.classList.remove('flex');
        }
        if (deleteConfirmModal) {
            deleteConfirmModal.classList.add('hidden');
            deleteConfirmModal.classList.remove('flex');
        }
    }
    
    // Reset form
    function resetForm() {
        if (menuForm) menuForm.reset();
        if (menuId) menuId.value = '';
        const imagePreviewContainer = document.getElementById('imagePreviewContainer');
        const imagePreview = document.getElementById('imagePreview');
        if (imagePreviewContainer) imagePreviewContainer.classList.add('hidden');
        if (imagePreview) imagePreview.src = '';
    }
    
    // Preview gambar
    const imageInput = document.getElementById('image');
    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const imagePreview = document.getElementById('imagePreview');
                    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
                    if (imagePreview) imagePreview.src = e.target.result;
                    if (imagePreviewContainer) imagePreviewContainer.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Submit form
    if (menuForm) {
        menuForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(menuForm);
            const url = menuId && menuId.value ? `/admin/menu/${menuId.value}` : '/admin/menu';
            const method = menuId && menuId.value ? 'PUT' : 'POST';
            
            // Jika method PUT, tambahkan _method untuk Laravel
            if (method === 'PUT') {
                formData.append('_method', 'PUT');
            }
            
            fetch(url, {
                method: 'POST', // Selalu POST karena form data, Laravel akan menangani method spoofing
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal();
                    // Tampilkan notifikasi sukses
                    showNotification(data.message, 'success');
                    // Reload halaman untuk menampilkan perubahan
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    showNotification(data.message || 'Terjadi kesalahan', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan pada server', 'error');
            });
        });
    }
    // Event delegasi untuk tombol edit
    document.addEventListener('click', function(e) {
        if (e.target.closest('.editMenuBtn')) {
            const btn = e.target.closest('.editMenuBtn');
            const id = btn.dataset.id;
            fetchMenuData(id);
        } else if (e.target.closest('.deleteMenuBtn')) {
            const btn = e.target.closest('.deleteMenuBtn');
            const id = btn.dataset.id;
            openDeleteConfirmation(id);
        } else if (e.target.closest('.toggleStatusBtn')) {
            const btn = e.target.closest('.toggleStatusBtn');
            const id = btn.dataset.id;
            const currentStatus = btn.dataset.status === '1';
            toggleMenuStatus(id, !currentStatus);
        }
    });
    
    // Fetch data menu untuk edit
    function fetchMenuData(id) {
        fetch(`/admin/menu/${id}/edit`, {
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.menu) {
                populateForm(data.menu);
                modalTitle.textContent = 'Edit Menu';
                menuModal.classList.remove('hidden');
                menuModal.classList.add('flex');
            } else {
                showNotification('Data menu tidak ditemukan', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Terjadi kesalahan saat mengambil data menu', 'error');
        });
    }
    
    // Populate form dengan data menu yang ada
    function populateForm(menu) {
        if (menuId) menuId.value = menu.id;
        
        const nameInput = document.getElementById('name');
        const categoryInput = document.getElementById('category_id');
        const priceInput = document.getElementById('price');
        const descriptionInput = document.getElementById('description');
        const isAvailableInput = document.getElementById('is_available');
        
        if (nameInput) nameInput.value = menu.name;
        if (categoryInput) categoryInput.value = menu.category_id;
        if (priceInput) priceInput.value = menu.price;
        if (descriptionInput) descriptionInput.value = menu.description || '';
        if (isAvailableInput) isAvailableInput.checked = menu.is_available;
        
        // Tampilkan preview gambar jika ada
        if (menu.image) {
            const imagePreview = document.getElementById('imagePreview');
            const imagePreviewContainer = document.getElementById('imagePreviewContainer');
            
            if (imagePreview) imagePreview.src = menu.image.startsWith('http') ? menu.image : `/storage/${menu.image}`;
            if (imagePreviewContainer) imagePreviewContainer.classList.remove('hidden');
        }
    }
    
    // Konfirmasi hapus menu
    function openDeleteConfirmation(id) {
        if (confirmDeleteBtn) confirmDeleteBtn.dataset.id = id;
        if (deleteConfirmModal) {
            deleteConfirmModal.classList.remove('hidden');
            deleteConfirmModal.classList.add('flex');
        }
    }
    
    // Event untuk tombol konfirmasi hapus
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function() {
            const id = this.dataset.id;
            deleteMenu(id);
        });
    }
    
    // Hapus menu
    function deleteMenu(id) {
        // Gunakan FormData untuk mengirim CSRF token dengan benar
        const formData = new FormData();
        formData.append('_method', 'DELETE');
        
        fetch(`/admin/menu/${id}`, {
            method: 'POST', // Gunakan POST dengan _method=DELETE untuk Laravel
            headers: {
                'X-CSRF-TOKEN': csrfToken
                // Jangan set 'Content-Type' dengan FormData
            },
            body: formData
        })
        .then(response => {
            // Periksa terlebih dahulu apakah response dapat diparse sebagai JSON
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            closeModal();
            if (data.success) {
                showNotification(data.message, 'success');
                // Hapus baris dari tabel
                const row = document.querySelector(`[data-id="${id}"]`).closest('tr');
                if (row) row.remove();
                
                // Jika ada elemen kartu menu, hapus juga
                const menuCard = document.querySelector(`.menu-card[data-id="${id}"]`);
                if (menuCard) menuCard.remove();
                
                // Reload halaman jika tidak ada item tersisa
                const tableRows = document.querySelectorAll('#tabelMenu tbody tr').length;
                if (tableRows <= 1) {
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                }
            } else {
                showNotification(data.message || 'Gagal menghapus menu', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            closeModal();
            showNotification('Terjadi kesalahan pada server', 'error');
        });
    }
    
    // Toggle status menu (tersedia/habis)
    function toggleMenuStatus(id, newStatus) {
        fetch(`/admin/menu/${id}/toggle-status`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ is_available: newStatus })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message, 'success');
                // Reload halaman untuk menampilkan perubahan
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                showNotification(data.message || 'Gagal mengubah status menu', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Terjadi kesalahan pada server', 'error');
        });
    }
    
    // Filter dan pencarian
    if (filterKategori) filterKategori.addEventListener('change', applyFilters);
    if (filterStatus) filterStatus.addEventListener('change', applyFilters);
    if (pencarianMenu) pencarianMenu.addEventListener('keyup', applyFilters);
    
    // Fungsi untuk menerapkan filter dan pencarian
    function applyFilters() {
        const kategori = filterKategori ? filterKategori.value : '';
        const status = filterStatus ? filterStatus.value : '';
        const keyword = pencarianMenu ? pencarianMenu.value.toLowerCase() : '';
        
        // Mendapatkan semua card menu
        const menuCards = document.querySelectorAll('.menu-card');
        let visibleCardsCount = 0;
        
        // Untuk setiap kategori, periksa apakah ada menu yang terlihat
        const visibleCategories = {};
        
        menuCards.forEach(card => {
            const cardCategory = card.dataset.category;
            const cardStatus = card.dataset.status;
            const cardName = card.dataset.name.toLowerCase();
            
            // Perbaikan filter kategori berdasarkan ID kategori
            const matchKategori = !kategori || cardCategory === kategori;
            
            // Perbaikan filter status - menyesuaikan dengan nilai 'tersedia' dan 'habis' dari data-status
            const matchStatus = !status || cardStatus === status;
            
            // Perbaikan pencarian nama - memastikan pencarian yang tepat
            const matchKeyword = !keyword || cardName.includes(keyword);
            
            if (matchKategori && matchStatus && matchKeyword) {
                card.style.display = '';
                visibleCardsCount++;
                
                // Catat kategori yang memiliki item terlihat berdasarkan ID kategori
                if (!visibleCategories[cardCategory]) {
                    visibleCategories[cardCategory] = 1;
                } else {
                    visibleCategories[cardCategory]++;
                }
            } else {
                card.style.display = 'none';
            }
        });
        
        // Tampilkan/sembunyikan divider kategori berdasarkan hasil filter
        const categoryDividers = document.querySelectorAll('.category-divider');
        categoryDividers.forEach(divider => {
            // Cari elemen kategori terdekat dan dapatkan ID kategori dari elemen menu berikutnya
            const categorySection = divider.nextElementSibling;
            const menuCardsInCategory = categorySection ? categorySection.querySelectorAll('.menu-card') : [];
            let categoryId = '';
            
            // Coba dapatkan ID kategori dari kartu menu pertama (jika ada)
            if (menuCardsInCategory.length > 0) {
                categoryId = menuCardsInCategory[0].dataset.category;
            }
            
            // Jika tidak ada item yang terlihat dalam kategori ini, sembunyikan divider dan grid kategori
            if (!visibleCategories[categoryId]) {
                divider.style.display = 'none';
                if (categorySection) categorySection.style.display = 'none';
            } else {
                divider.style.display = '';
                if (categorySection) categorySection.style.display = '';
            }
        });
        
        // Tampilkan pesan jika tidak ada hasil yang cocok
        const noResultsMessage = document.getElementById('noResultsMessage');
        if (visibleCardsCount === 0) {
            // Jika belum ada pesan 'tidak ada hasil', buat elemen baru
            if (!noResultsMessage) {
                const messageDiv = document.createElement('div');
                messageDiv.id = 'noResultsMessage';
                messageDiv.className = 'text-center py-10 bg-gray-50 rounded-lg mt-4';
                messageDiv.innerHTML = '<p class="text-gray-500">Tidak ada menu yang sesuai dengan filter</p>';
                document.getElementById('menuCardsContainer').appendChild(messageDiv);
            } else {
                noResultsMessage.style.display = '';
            }
        } else if (noResultsMessage) {
            // Sembunyikan pesan jika ada hasil
            noResultsMessage.style.display = 'none';
        }
    }
    
    // Fungsi untuk menampilkan notifikasi
    function showNotification(message, type) {
        // Cek jika container notifikasi sudah ada
        let notifContainer = document.getElementById('notifContainer');
        
        if (!notifContainer) {
            notifContainer = document.createElement('div');
            notifContainer.id = 'notifContainer';
            notifContainer.className = 'fixed top-4 right-4 z-50';
            document.body.appendChild(notifContainer);
        }
        
        const notif = document.createElement('div');
        notif.className = `bg-white border-l-4 p-4 mb-3 shadow-md rounded-r-md transition-all duration-300 transform translate-x-full ${type === 'success' ? 'border-green-500' : 'border-red-500'}`;
        
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        const color = type === 'success' ? 'text-green-500' : 'text-red-500';
        
        notif.innerHTML = `
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas ${icon} ${color} text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-gray-800">${message}</p>
                </div>
                <div class="ml-auto pl-3">
                    <div class="-mx-1.5 -my-1.5">
                        <button class="inline-flex text-gray-400 hover:text-gray-500 p-1.5 rounded-md">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        notifContainer.appendChild(notif);
        
        // Animasi masuk
        setTimeout(() => {
            notif.classList.remove('translate-x-full');
        }, 10);
        
        // Tombol tutup notifikasi
        notif.querySelector('button').addEventListener('click', function() {
            notif.classList.add('translate-x-full');
            setTimeout(() => {
                notif.remove();
            }, 300);
        });
        
        // Otomatis hilang setelah 5 detik
        setTimeout(() => {
            if (notif.parentNode) {
                notif.classList.add('translate-x-full');
                setTimeout(() => {
                    if (notif.parentNode) notif.remove();
                }, 300);
            }
        }, 5000);
    }
});
