// Data koleksi (simulasi database)
let collections = JSON.parse(localStorage.getItem('collections')) || [
    {
        id: 1,
        name: "Kompor Kuno",
        category: "Peralatan Dapur",
        condition: "Perlu Perawatan",
        dateAdded: "15 Maret 2024"
    },
    {
        id: 2,
        name: "Lumpang Batu",
        category: "Peralatan Dapur",
        condition: "Baik",
        dateAdded: "10 Februari 2024"
    },
    {
        id: 3,
        name: "Keris Majapahit",
        category: "Senjata Tradisional",
        condition: "Baik",
        dateAdded: "28 Januari 2024"
    },
    {
        id: 4,
        name: "Bajak Sawah Tradisional",
        category: "Alat Pertanian",
        condition: "Rusak Ringan",
        dateAdded: "5 Januari 2024"
    }
];

// Daftar kategori yang tersedia
let categories = JSON.parse(localStorage.getItem('categories')) || [
    "Peralatan Dapur",
    "Alat Pertanian",
    "Senjata Tradisional",
    "Alat Musik",
    "Pakaian Adat",
    "Perhiasan"
];

// Konfigurasi pagination
let currentPage = 1;
const itemsPerPage = 5;
let filteredCollections = [...collections];

// Inisialisasi
document.addEventListener('DOMContentLoaded', function() {
    initCollectionsTable();
    initCategoryDatalist();
    initEventListeners();
});

// Inisialisasi tabel koleksi
function initCollectionsTable() {
    renderTable();
    updatePagination();
}

// Inisialisasi datalist kategori
function initCategoryDatalist() {
    const categoryList = document.getElementById('categoryList');
    categoryList.innerHTML = '';
    
    categories.forEach(category => {
        const option = document.createElement('option');
        option.value = category;
        categoryList.appendChild(option);
    });
}

// Inisialisasi event listeners
function initEventListeners() {
    // Switch panel (Daftar Koleksi <-> Tambah Koleksi)
    document.getElementById('btnShowForm').onclick = function() {
        document.getElementById('formPanel').style.display = '';
        document.getElementById('tablePanel').style.display = 'none';
        this.classList.add('active');
        document.getElementById('btnShowTable').classList.remove('active');
    };
    
    document.getElementById('btnShowTable').onclick = function() {
        document.getElementById('formPanel').style.display = 'none';
        document.getElementById('tablePanel').style.display = '';
        this.classList.add('active');
        document.getElementById('btnShowForm').classList.remove('active');
    };

    // Batal form kembali ke tabel
    document.getElementById('cancelBtn').onclick = function() {
        document.getElementById('btnShowTable').click();
        resetForm();
    };

    // Form submission
    document.getElementById('collectionForm').addEventListener('submit', function(e) {
        e.preventDefault();
        saveCollection();
    });

    // Pencarian
    document.getElementById('searchInput').addEventListener('input', function() {
        filterCollections(this.value);
    });

    // Pagination
    document.getElementById('prevPage').addEventListener('click', function() {
        if (currentPage > 1) {
            currentPage--;
            renderTable();
            updatePagination();
        }
    });

    document.getElementById('nextPage').addEventListener('click', function() {
        const totalPages = Math.ceil(filteredCollections.length / itemsPerPage);
        if (currentPage < totalPages) {
            currentPage++;
            renderTable();
            updatePagination();
        }
    });

    // Image upload
    initImageUpload();
}

// Inisialisasi upload gambar
function initImageUpload() {
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    const previewImage = document.getElementById('previewImage');
    const imageUpload = document.getElementById('imageUpload');
    const removeImageBtn = document.getElementById('removeImageBtn');

    // Setelah gambar dipilih, tampilkan preview
    imageInput.addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            let reader = new FileReader();
            reader.onload = function(evt) {
                previewImage.src = evt.target.result;
                imagePreview.style.display = 'flex';
                imageUpload.style.display = 'none';
            }
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    // Klik gambar preview = upload gambar baru
    previewImage.addEventListener('click', function() {
        imageInput.click();
    });

    // Klik tombol hapus gambar
    removeImageBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        previewImage.src = '';
        imagePreview.style.display = 'none';
        imageUpload.style.display = 'block';
        imageInput.value = '';
    });

    // Drag & drop support untuk upload gambar
    imageUpload.addEventListener('dragover', function(e) {
        e.preventDefault();
        imageUpload.style.background = "#e0f7fa";
    });
    
    imageUpload.addEventListener('dragleave', function(e) {
        imageUpload.style.background = "#f1f8e9";
    });
    
    imageUpload.addEventListener('drop', function(e) {
        e.preventDefault();
        imageUpload.style.background = "#f1f8e9";
        if (e.dataTransfer.files && e.dataTransfer.files[0]) {
            imageInput.files = e.dataTransfer.files;
            let event = new Event('change');
            imageInput.dispatchEvent(event);
        }
    });
}

// Filter koleksi berdasarkan pencarian
function filterCollections(searchTerm) {
    if (!searchTerm) {
        filteredCollections = [...collections];
    } else {
        const term = searchTerm.toLowerCase();
        filteredCollections = collections.filter(collection => 
            collection.name.toLowerCase().includes(term) ||
            collection.category.toLowerCase().includes(term) ||
            collection.condition.toLowerCase().includes(term) ||
            collection.dateAdded.toLowerCase().includes(term)
        );
    }
    
    currentPage = 1;
    renderTable();
    updatePagination();
}

// Render tabel koleksi
function renderTable() {
    const tableBody = document.getElementById('tableBody');
    tableBody.innerHTML = '';
    
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = Math.min(startIndex + itemsPerPage, filteredCollections.length);
    
    for (let i = startIndex; i < endIndex; i++) {
        const collection = filteredCollections[i];
        const row = document.createElement('tr');
        
        row.innerHTML = `
            <td>${collection.name}</td>
            <td>${collection.category}</td>
            <td>${collection.condition}</td>
            <td>${collection.dateAdded}</td>
            <td>
                <button class="action-btn edit-btn" data-id="${collection.id}"><i class="fas fa-edit"></i></button>
                <button class="action-btn delete-btn" data-id="${collection.id}"><i class="fas fa-trash"></i></button>
            </td>
        `;
        
        tableBody.appendChild(row);
    }
    
    // Tambahkan event listener untuk tombol edit dan hapus
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = parseInt(this.getAttribute('data-id'));
            editCollection(id);
        });
    });
    
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = parseInt(this.getAttribute('data-id'));
            deleteCollection(id);
        });
    });
}

// Update pagination
function updatePagination() {
    const totalItems = filteredCollections.length;
    const totalPages = Math.ceil(totalItems / itemsPerPage);
    
    // Update info pagination
    const startItem = (currentPage - 1) * itemsPerPage + 1;
    const endItem = Math.min(currentPage * itemsPerPage, totalItems);
    
    document.getElementById('paginationInfo').textContent = 
        `Menampilkan ${startItem}-${endItem} dari ${totalItems} koleksi`;
    
    // Update tombol navigasi
    document.getElementById('prevPage').disabled = currentPage === 1;
    document.getElementById('nextPage').disabled = currentPage === totalPages;
    
    // Update nomor halaman
    const pageNumbersContainer = document.getElementById('pageNumbers');
    pageNumbersContainer.innerHTML = '';
    
    const maxVisiblePages = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
    let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
    
    if (endPage - startPage + 1 < maxVisiblePages) {
        startPage = Math.max(1, endPage - maxVisiblePages + 1);
    }
    
    for (let i = startPage; i <= endPage; i++) {
        const pageNumber = document.createElement('div');
        pageNumber.className = `page-number ${i === currentPage ? 'active' : ''}`;
        pageNumber.textContent = i;
        pageNumber.addEventListener('click', () => {
            currentPage = i;
            renderTable();
            updatePagination();
        });
        
        pageNumbersContainer.appendChild(pageNumber);
    }
}

// Simpan koleksi baru
function saveCollection() {
    const name = document.getElementById('title').value;
    const category = document.getElementById('category').value;
    const condition = document.getElementById('condition').value;
    const dimension = document.getElementById('dimension').value;
    const weight = document.getElementById('weight').value;
    const material = document.getElementById('material').value;
    const description = document.getElementById('description').value;
    const history = document.getElementById('history').value;
    const conservation = document.getElementById('conservation').value;
    
    // Validasi
    if (!name || !category) {
        alert('Nama koleksi dan kategori harus diisi!');
        return;
    }
    
    // Tambahkan kategori baru jika belum ada
    if (!categories.includes(category)) {
        categories.push(category);
        localStorage.setItem('categories', JSON.stringify(categories));
        initCategoryDatalist();
    }
    
    // Buat ID unik
    const newId = collections.length > 0 ? Math.max(...collections.map(c => c.id)) + 1 : 1;
    
    // Buat objek koleksi baru
    const newCollection = {
        id: newId,
        name,
        category,
        condition,
        dimension,
        weight,
        material,
        description,
        history,
        conservation,
        dateAdded: new Date().toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        })
    };
    
    // Tambahkan ke array
    collections.push(newCollection);
    localStorage.setItem('collections', JSON.stringify(collections));
    
    // Reset form dan kembali ke tabel
    resetForm();
    document.getElementById('btnShowTable').click();
    
    // Update tampilan tabel
    filterCollections(document.getElementById('searchInput').value);
    
    alert('Koleksi berhasil ditambahkan!');
}

// Edit koleksi
function editCollection(id) {
    const collection = collections.find(c => c.id === id);
    if (!collection) return;
    
    // Isi form dengan data koleksi
    document.getElementById('title').value = collection.name;
    document.getElementById('category').value = collection.category;
    document.getElementById('condition').value = collection.condition;
    document.getElementById('dimension').value = collection.dimension || '';
    document.getElementById('weight').value = collection.weight || '';
    document.getElementById('material').value = collection.material || '';
    document.getElementById('description').value = collection.description || '';
    document.getElementById('history').value = collection.history || '';
    document.getElementById('conservation').value = collection.conservation || '';
    
    // Ubah teks tombol simpan
    document.getElementById('saveBtn').innerHTML = '<i class="fas fa-save"></i> Perbarui Koleksi';
    
    // Hapus event listener lama dan tambahkan yang baru untuk update
    const form = document.getElementById('collectionForm');
    const newForm = form.cloneNode(true);
    form.parentNode.replaceChild(newForm, form);
    
    newForm.addEventListener('submit', function(e) {
        e.preventDefault();
        updateCollection(id);
    });
    
    // Buka form
    document.getElementById('btnShowForm').click();
}

// Update koleksi
function updateCollection(id) {
    const name = document.getElementById('title').value;
    const category = document.getElementById('category').value;
    const condition = document.getElementById('condition').value;
    const dimension = document.getElementById('dimension').value;
    const weight = document.getElementById('weight').value;
    const material = document.getElementById('material').value;
    const description = document.getElementById('description').value;
    const history = document.getElementById('history').value;
    const conservation = document.getElementById('conservation').value;
    
    // Validasi
    if (!name || !category) {
        alert('Nama koleksi dan kategori harus diisi!');
        return;
    }
    
    // Temukan indeks koleksi
    const index = collections.findIndex(c => c.id === id);
    if (index === -1) return;
    
    // Perbarui data
    collections[index] = {
        ...collections[index],
        name,
        category,
        condition,
        dimension,
        weight,
        material,
        description,
        history,
        conservation
    };
    
    localStorage.setItem('collections', JSON.stringify(collections));
    
    // Reset form dan kembali ke tabel
    resetForm();
    document.getElementById('btnShowTable').click();
    
    // Update tampilan tabel
    filterCollections(document.getElementById('searchInput').value);
    
    alert('Koleksi berhasil diperbarui!');
}

// Hapus koleksi
function deleteCollection(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus koleksi ini?')) return;
    
    collections = collections.filter(c => c.id !== id);
    localStorage.setItem('collections', JSON.stringify(collections));
    
    // Update tampilan tabel
    filterCollections(document.getElementById('searchInput').value);
    
    alert('Koleksi berhasil dihapus!');
}

// Reset form
function resetForm() {
    document.getElementById('collectionForm').reset();
    document.getElementById('saveBtn').innerHTML = '<i class="fas fa-save"></i> Simpan Koleksi';
    
    // Reset preview gambar
    document.getElementById('previewImage').src = '';
    document.getElementById('imagePreview').style.display = 'none';
    document.getElementById('imageUpload').style.display = 'block';
    document.getElementById('imageInput').value = '';
    
    // Kembalikan event listener ke fungsi simpan
    const form = document.getElementById('collectionForm');
    const newForm = form.cloneNode(true);
    form.parentNode.replaceChild(newForm, form);
    
    newForm.addEventListener('submit', function(e) {
        e.preventDefault();
        saveCollection();
    });
}