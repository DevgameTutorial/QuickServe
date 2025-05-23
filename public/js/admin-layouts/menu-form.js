document.addEventListener('DOMContentLoaded', function() {
    // Referensi untuk file inputs
    const additionalImagesInput = document.getElementById('additionalImages');
    const additionalImagesContainer = document.getElementById('additionalImagesContainer');
    
    // Global variabel untuk menyimpan gambar tambahan yang dipilih oleh user
    let selectedAdditionalImages = [];
    
    function initCategoryModal() {
        const addNewCategoryBtn = document.getElementById('addNewCategoryBtn');
        const categoryModal = document.getElementById('categoryModal');
        const closeCategoryModal = document.getElementById('closeCategoryModal');
        const cancelCategoryBtn = document.getElementById('cancelCategoryBtn');
        const saveCategoryBtn = document.getElementById('saveCategoryBtn');
        const newCategoryInput = document.getElementById('newCategory');
        const categorySelect = document.getElementById('category_id');
        
        if (!addNewCategoryBtn || !categoryModal) {
            console.error('Element tidak ditemukan: addNewCategoryBtn atau categoryModal');
            return;
        }
        
        // Tampilkan modal ketika tombol tambah kategori diklik
        addNewCategoryBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            categoryModal.classList.remove('hidden');
            categoryModal.style.display = 'block';
            setTimeout(() => {
                if (newCategoryInput) newCategoryInput.focus();
            }, 100);
        });
        
        // Tutup modal
        function closeModal() {
            categoryModal.classList.add('hidden');
            categoryModal.style.display = 'none';
            if (newCategoryInput) newCategoryInput.value = '';
        }
        
        // Event listeners untuk menutup modal
        if (closeCategoryModal) {
            closeCategoryModal.addEventListener('click', function(e) {
                e.preventDefault();
                closeModal();
            });
        }
        
        if (cancelCategoryBtn) {
            cancelCategoryBtn.addEventListener('click', function(e) {
                e.preventDefault();
                closeModal();
            });
        }
        
        // Klik di luar modal untuk menutup
        categoryModal.addEventListener('click', function(e) {
            if (e.target === categoryModal || e.target.classList.contains('modal-overlay')) {
                closeModal();
            }
        });
        
        // Simpan kategori baru
        if (saveCategoryBtn) {
            saveCategoryBtn.addEventListener('click', function() {
                const categoryName = newCategoryInput.value.trim();
                
                if (!categoryName) {
                    showError(newCategoryInput, 'Nama kategori tidak boleh kosong');
                    return;
                }
                
                // Periksa apakah kategori sudah ada
                let categoryExists = false;
                for (let i = 0; i < categorySelect.options.length; i++) {
                    if (categorySelect.options[i].text.toLowerCase() === categoryName.toLowerCase()) {
                        categoryExists = true;
                        break;
                    }
                }
                
                if (categoryExists) {
                    showError(newCategoryInput, 'Kategori ini sudah ada');
                    return;
                }
                
                // Kirim permintaan AJAX untuk menambahkan kategori
                // Mendapatkan CSRF token dari form atau dari meta tag jika tersedia
                const csrfToken = document.querySelector('input[name="_token"]') 
                    ? document.querySelector('input[name="_token"]').value 
                    : (document.querySelector('meta[name="csrf-token"]') 
                        ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
                        : '');
                
                fetch('/admin/category', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        name: categoryName
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Tambahkan kategori baru ke dropdown
                        const newOption = document.createElement('option');
                        newOption.value = data.category.id;
                        newOption.text = data.category.name;
                        newOption.selected = true;
                        categorySelect.appendChild(newOption);
                        
                        // Tutup modal
                        closeModal();
                        
                        // Tampilkan pesan sukses
                        const successMessage = document.createElement('div');
                        successMessage.className = 'bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4';
                        successMessage.textContent = data.message;
                        document.querySelector('.px-6.py-4.space-y-5').prepend(successMessage);
                        
                        // Hilangkan pesan sukses setelah 3 detik
                        setTimeout(() => {
                            successMessage.remove();
                        }, 3000);
                    } else {
                        showError(newCategoryInput, data.message || 'Terjadi kesalahan saat menambahkan kategori');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showError(newCategoryInput, 'Terjadi kesalahan pada server');
                });
            });
        }
        
        // Tangani enter key pada input kategori
        if (newCategoryInput) {
            newCategoryInput.addEventListener('keyup', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    saveCategoryBtn.click();
                }
                
                // Hapus pesan error saat mengetik
                clearError(newCategoryInput);
            });
        }
    }
    
    // Inisialisasi Tippy.js untuk tooltip
    initTippyTooltips();
    
    // Inisialisasi file input untuk preview gambar
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');

    // Inisialisasi fungsi tambah kategori baru
    initCategoryModal();

    if (imageInput) {
        imageInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreviewContainer.classList.remove('hidden');
                }
                
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    // Menambahkan event listener untuk input gambar tambahan
    if (additionalImagesInput) {
        additionalImagesInput.addEventListener('change', function() {
            previewAdditionalImages(this);
        });
    }
    
    // Form validation dan persiapan submit
    const menuForm = document.getElementById('menuForm');
    if (menuForm) {
        menuForm.addEventListener('submit', function(e) {
            e.preventDefault(); // Tahan form submission untuk diproses secara manual
            
            const nameField = document.getElementById('name');
            const priceField = document.getElementById('price');
            const categoryField = document.getElementById('category_id');
            
            let isValid = true;
            
            // Validasi nama menu
            if (!nameField.value.trim()) {
                showError(nameField, 'Nama menu tidak boleh kosong');
                isValid = false;
            } else {
                clearError(nameField);
            }
            
            // Validasi harga
            if (!priceField.value || isNaN(priceField.value) || parseInt(priceField.value) <= 0) {
                showError(priceField, 'Harga harus berupa angka lebih dari 0');
                isValid = false;
            } else {
                clearError(priceField);
            }
            
            // Validasi kategori
            if (!categoryField.value) {
                showError(categoryField, 'Kategori harus dipilih');
                isValid = false;
            } else {
                clearError(categoryField);
            }
            
            if (!isValid) {
                return false;
            }
            
            // Proses form submission jika valid
            const formData = new FormData(menuForm);
            
            // Tambahkan semua gambar tambahan ke formData
            selectedAdditionalImages.forEach((file, index) => {
                if (file !== null) { // Skip yang sudah dihapus
                    formData.append(`additional_images[]`, file);
                }
            });
            
            // Kirim form dengan fetch API
            // Mendapatkan CSRF token dari form atau dari meta tag jika tersedia
            const csrfToken = document.querySelector('input[name="_token"]') 
                ? document.querySelector('input[name="_token"]').value 
                : (document.querySelector('meta[name="csrf-token"]') 
                    ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
                    : '');
                
            fetch(menuForm.action, {
                method: menuForm.method,
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => {
                if (response.redirected) {
                    window.location.href = response.url;
                } else {
                    return response.json();
                }
            })
            .then(data => {
                if (data && data.success) {
                    // Tampilkan notifikasi sukses menggunakan Sweetalert2
                    Swal.fire({
                        title: 'Berhasil!',
                        text: data.message || 'Data menu berhasil disimpan',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#d97706' // amber-600
                    }).then((result) => {
                        // Redirect ke halaman menu index setelah user menekan OK
                        if (result.isConfirmed) {
                            window.location.href = data.redirect || '/admin/menu';
                        }
                    });
                } else if (data && data.errors) {
                    // Tampilkan error validasi dari server
                    Object.keys(data.errors).forEach(field => {
                        const fieldElement = document.getElementById(field);
                        if (fieldElement) {
                            showError(fieldElement, data.errors[field][0]);
                        }
                    });
                    
                    // Tampilkan notifikasi error menggunakan Sweetalert2
                    Swal.fire({
                        title: 'Error!',
                        text: 'Terdapat kesalahan pada form. Silakan periksa kembali.',
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#d97706' // amber-600
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
            });
        });
    }

    // Preview gambar utama
    window.previewMainImage = function(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('imagePreviewContainer').classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    // Preview dan menambahkan gambar tambahan
    window.previewAdditionalImages = function(input) {
        const container = document.getElementById('additionalImagesContainer');
        
        if (input.files) {
            // Simpan referensi file untuk diupload nanti
            for (let i = 0; i < input.files.length; i++) {
                const file = input.files[i];
                selectedAdditionalImages.push(file);
                
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'additional-image-preview relative';
                    div.dataset.index = selectedAdditionalImages.length - 1; // Menyimpan index di dataset
                    div.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-24 object-cover rounded-md border border-gray-200" alt="Gambar tambahan">
                        <button type="button" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600" onclick="removeAdditionalImage(this)">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    container.appendChild(div);
                };
                
                reader.readAsDataURL(file);
            }
        }
        
        // Reset input file agar dapat menambahkan gambar yang sama berulang kali
        input.value = '';
    }
    
    // Menghapus gambar tambahan
    window.removeAdditionalImage = function(button) {
        const div = button.closest('.additional-image-preview');
        
        // Cek apakah ini gambar yang sudah ada atau gambar baru
        if (div.dataset.existingImage) {
            // Ini adalah gambar yang sudah ada, tandai untuk dihapus
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'remove_additional_images[]';
            input.value = div.dataset.existingImage;
            document.getElementById('menuForm').appendChild(input);
        } else if (div.dataset.index) {
            // Ini adalah gambar baru yang belum diupload, hapus dari array
            const index = parseInt(div.dataset.index);
            if (!isNaN(index) && index < selectedAdditionalImages.length) {
                // Hapus dari array (set ke null untuk mempertahankan indeks)                
                selectedAdditionalImages[index] = null;
            }
        }
        
        // Hapus div dari DOM
        div.remove();
    }

    // Fungsi helper untuk menampilkan error
    function showError(field, message) {
        // Hapus error message sebelumnya jika ada
        clearError(field);
        
        // Buat elemen error message
        const errorMessage = document.createElement('p');
        errorMessage.className = 'text-red-500 text-sm mt-1 error-message';
        errorMessage.textContent = message;
        
        // Tambahkan error message setelah field
        field.parentNode.appendChild(errorMessage);
        
        // Tambahkan class error pada field
        field.classList.add('border-red-500');
        
        // Tambahkan tooltip error dengan Tippy
        tippy(field, {
            content: message,
            theme: 'error',
            placement: 'right',
            arrow: true,
            trigger: 'mouseenter focus',
            appendTo: document.body
        });
    }

    // Fungsi helper untuk menghapus error
    function clearError(field) {
        // Hapus class error dari field
        field.classList.remove('border-red-500');
        
        // Hapus pesan error jika ada
        const errorMessage = field.parentNode.querySelector('.error-message');
        if (errorMessage) {
            errorMessage.remove();
        }
        
        // Hapus tooltip error jika ada
        const tippyInstance = field._tippy;
        if (tippyInstance) {
            tippyInstance.destroy();
        }
    }
    
    /**
     * Menginisialisasi tooltip pada seluruh elemen form menu
     */
    function initTippyTooltips() {
        // Pastikan tippy tersedia
        if (typeof tippy === 'undefined') {
            console.error('Tippy.js tidak tersedia. Pastikan library telah dimuat dengan benar.');
            return;
        }
        
        // Konfigurasi default untuk semua tooltip
        const defaultConfig = {
            placement: 'top',
            arrow: true,
            animation: 'scale',
            theme: 'amber',
            duration: [300, 250],
            offset: [0, 8],
        };
        
        // Tooltip untuk semua elemen dengan data-tippy-content
        tippy('[data-tippy-content]', defaultConfig);
        
        // Tooltip untuk elemen form dengan konfigurasi khusus
        const tooltipElements = [
            {
                selector: '#addNewCategoryBtn',
                content: 'Tambahkan kategori baru jika belum tersedia',
                placement: 'right'
            },
            {
                selector: '#image',
                content: 'Upload gambar utama menu',
                placement: 'right'
            },
            {
                selector: '#additionalImages',
                content: 'Upload beberapa gambar tambahan sekaligus',
                placement: 'right'
            },
            {
                selector: '#price',
                content: 'Masukkan harga normal menu dalam Rupiah'
            },
            {
                selector: '#discount_price',
                content: 'Masukkan harga promo jika menu sedang diskon'
            },
            {
                selector: '#saveBtn',
                content: 'Simpan data menu',
                placement: 'left'
            },
            {
                selector: '.switch',
                content: 'Aktifkan jika menu tersedia untuk dijual',
                placement: 'right'
            },
            {
                selector: '#category',
                content: 'Pilih kategori yang sesuai untuk menu ini'
            },
            {
                selector: '#description',
                content: 'Deskripsikan menu dengan detail seperti bahan, rasa, atau keunikan lainnya'
            }
        ];
        
        // Terapkan tooltip untuk setiap elemen
        tooltipElements.forEach(item => {
            const elements = document.querySelectorAll(item.selector);
            if (elements.length > 0) {
                tippy(item.selector, {
                    ...defaultConfig,
                    content: item.content,
                    placement: item.placement || defaultConfig.placement
                });
            }
        });
    }
});
