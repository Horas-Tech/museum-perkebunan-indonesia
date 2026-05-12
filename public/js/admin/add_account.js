// DOM Elements
const listTab = document.getElementById('list-tab');
const addTab = document.getElementById('add-tab');
const accountListContainer = document.getElementById('account-list-container');
const accountFormContainer = document.getElementById('account-form-container');
const cancelBtn = document.getElementById('cancel-btn');
const saveBtn = document.getElementById('save-btn');
const accountForm = document.getElementById('account-form');
const togglePasswordBtns = document.querySelectorAll('.toggle-password');
const searchInput = document.getElementById('search-input');
const prevBtn = document.getElementById('prev-btn');
const nextBtn = document.getElementById('next-btn');
const paginationInfo = document.getElementById('pagination-info');

// Variables for tracking edit mode
let editMode = false;
let editingRow = null;

// Pagination variables
let currentPage = 1;
let itemsPerPage = 4;
let allRows = [];
let filteredRows = [];

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

function initializeApp() {
    // Get all existing rows and store them
    allRows = Array.from(document.querySelectorAll('.account-table tbody tr'));
    filteredRows = [...allRows];
    
    // Add event listeners to existing buttons
    addButtonEventListenersToExistingRows();
    
    // Initialize pagination
    updatePagination();
    
    // Set up event listeners
    setupEventListeners();
}

function setupEventListeners() {
    // Toggle password visibility
    togglePasswordBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            togglePasswordVisibility(this);
        });
    });

    // Tab navigation
    addTab.addEventListener('click', function() {
        switchToAddForm();
    });

    listTab.addEventListener('click', function() {
        switchToAccountList();
    });

    // Form actions
    cancelBtn.addEventListener('click', function() {
        resetFormAndSwitchToList();
    });

    accountForm.addEventListener('submit', function(e) {
        handleFormSubmission(e);
    });

    // Search functionality
    searchInput.addEventListener('input', function() {
        handleSearch(this.value);
    });

    // Pagination
    prevBtn.addEventListener('click', function() {
        if (currentPage > 1) {
            currentPage--;
            updatePagination();
        }
    });

    nextBtn.addEventListener('click', function() {
        const totalPages = Math.ceil(filteredRows.length / itemsPerPage);
        if (currentPage < totalPages) {
            currentPage++;
            updatePagination();
        }
    });

    // Form input handlers
    document.getElementById('role').addEventListener('change', function() {
        updateSelectColor(this);
    });

    document.getElementById('password').addEventListener('input', function() {
        validatePasswordMatch();
    });

    document.getElementById('confirm-password').addEventListener('input', function() {
        validatePasswordMatch();
    });
}

// Toggle password visibility
function togglePasswordVisibility(btn) {
    const input = btn.previousElementSibling;
    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
    input.setAttribute('type', type);

    // Toggle eye icon
    btn.querySelector('i').classList.toggle('fa-eye');
    btn.querySelector('i').classList.toggle('fa-eye-slash');
}

// Switch to add account form
function switchToAddForm() {
    if (!addTab.classList.contains('active')) {
        listTab.classList.remove('active');
        addTab.classList.add('active');
        accountListContainer.style.display = 'none';
        accountFormContainer.style.display = 'block';
        accountFormContainer.classList.add('fade-in');
        
        // Reset form and mode
        resetForm();
        editMode = false;
        editingRow = null;
        document.querySelector('.form-title').textContent = 'Tambah Akun Baru';
        saveBtn.innerHTML = '<i class="fas fa-save"></i> Simpan';
    }
}

// Switch to account list
function switchToAccountList() {
    if (!listTab.classList.contains('active')) {
        addTab.classList.remove('active');
        listTab.classList.add('active');
        accountFormContainer.style.display = 'none';
        accountListContainer.style.display = 'block';
        accountListContainer.classList.add('fade-in');
        
        // Reset form and mode
        resetForm();
        editMode = false;
        editingRow = null;
    }
}

// Reset form and switch to list
function resetFormAndSwitchToList() {
    resetForm();
    switchToAccountList();
}

// Reset form function
function resetForm() {
    accountForm.reset();
    
    // Reset password field types
    togglePasswordBtns.forEach(btn => {
        const input = btn.previousElementSibling;
        input.setAttribute('type', 'password');
        btn.querySelector('i').className = 'fas fa-eye';
    });
    
    // Reset select color
    const roleSelect = document.getElementById('role');
    roleSelect.style.color = '#757575';
}

// Handle search functionality
function handleSearch(searchTerm) {
    const term = searchTerm.toLowerCase().trim();
    
    if (term === '') {
        filteredRows = [...allRows];
    } else {
        filteredRows = allRows.filter(row => {
            const fullname = row.querySelector('[data-field="fullname"]').textContent.toLowerCase();
            const username = row.querySelector('[data-field="username"]').textContent.toLowerCase();
            const role = row.querySelector('.role-badge').textContent.toLowerCase();
            
            return fullname.includes(term) || username.includes(term) || role.includes(term);
        });
    }
    
    // Reset to first page
    currentPage = 1;
    updatePagination();
}

// Update pagination
function updatePagination() {
    const totalItems = filteredRows.length;
    const totalPages = Math.ceil(totalItems / itemsPerPage);
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
    
    // Hide all rows first
    allRows.forEach(row => {
        row.style.display = 'none';
    });
    
    // Show only filtered and paginated rows
    const rowsToShow = filteredRows.slice(startIndex, endIndex);
    rowsToShow.forEach(row => {
        row.style.display = '';
    });
    
    // Update pagination info
    if (totalItems === 0) {
        paginationInfo.innerHTML = 'Tidak ada data yang ditemukan';
    } else {
        paginationInfo.innerHTML = `Menampilkan <strong>${startIndex + 1}-${endIndex}</strong> dari <strong>${totalItems}</strong> data`;
    }
    
    // Update pagination controls
    prevBtn.disabled = currentPage === 1;
    nextBtn.disabled = currentPage === totalPages || totalPages === 0;
    
    // Update page numbers
    updatePageNumbers(totalPages);
}

// Update page numbers
function updatePageNumbers(totalPages) {
    const paginationNumbers = document.querySelector('.pagination-numbers');
    paginationNumbers.innerHTML = '';
    
    // Show page numbers (limit to 5 for mobile compatibility)
    const maxVisiblePages = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
    let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
    
    if (endPage - startPage + 1 < maxVisiblePages) {
        startPage = Math.max(1, endPage - maxVisiblePages + 1);
    }
    
    for (let i = startPage; i <= endPage; i++) {
        const pageBtn = document.createElement('button');
        pageBtn.className = i === currentPage ? 'page-number active' : 'page-number';
        pageBtn.textContent = i;
        pageBtn.addEventListener('click', () => {
            currentPage = i;
            updatePagination();
        });
        paginationNumbers.appendChild(pageBtn);
    }
}

// Form submission handler
function handleFormSubmission(e) {
    e.preventDefault();

    // Get form values
    const fullname = document.getElementById('fullname').value.trim();
    const username = document.getElementById('username').value.trim();
    const role = document.getElementById('role').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm-password').value;

    // Validation
    if (!validateForm(fullname, username, role, password, confirmPassword)) {
        return;
    }

    if (editMode && editingRow) {
        updateExistingAccount(fullname, username, role);
    } else {
        addNewAccount(fullname, username, role);
    }

    // Reset form and switch to account list
    resetFormAndSwitchToList();
}

// Form validation
function validateForm(fullname, username, role, password, confirmPassword) {
    if (!fullname || !username || !role || !password || !confirmPassword) {
        alert('Semua field wajib diisi!');
        return false;
    }

    if (password !== confirmPassword) {
        alert('Password dan konfirmasi password tidak cocok!');
        return false;
    }

    if (password.length < 6) {
        alert('Password minimal 6 karakter!');
        return false;
    }

    // Check username duplicate
    const existingUsernames = allRows.map(row => {
        return row.querySelector('td[data-field="username"]').textContent.trim();
    });

    if (!editMode && existingUsernames.includes(username)) {
        alert('Username sudah digunakan!');
        return false;
    }

    if (editMode && editingRow) {
        const currentUsername = editingRow.querySelector('td[data-field="username"]').textContent.trim();
        if (username !== currentUsername && existingUsernames.includes(username)) {
            alert('Username sudah digunakan!');
            return false;
        }
    }

    return true;
}

// Update existing account
function updateExistingAccount(fullname, username, role) {
    editingRow.querySelector('td[data-field="fullname"]').textContent = fullname;
    editingRow.querySelector('td[data-field="username"]').textContent = username;
    
    const roleBadge = editingRow.querySelector('.role-badge');
    roleBadge.textContent = role.charAt(0).toUpperCase() + role.slice(1);
    roleBadge.className = role === 'staff' ? 'role-badge role-staff' : 'role-badge';

    alert(`Akun ${username} berhasil diupdate!`);
    
    // Reset edit mode
    editMode = false;
    editingRow = null;
}

// Add new account
function addNewAccount(fullname, username, role) {
    const tbody = document.querySelector('.account-table tbody');
    const newRow = document.createElement('tr');
    
    // Generate new ID
    const existingIds = allRows.map(row => 
        parseInt(row.getAttribute('data-id')) || 0
    );
    const newId = Math.max(...existingIds, 0) + 1;
    
    newRow.setAttribute('data-id', newId);
    newRow.innerHTML = `
        <td data-field="fullname">${fullname}</td>
        <td data-field="username">${username}</td>
        <td data-field="role"><span class="role-badge ${role === 'staff' ? 'role-staff' : ''}">${role.charAt(0).toUpperCase() + role.slice(1)}</span></td>
        <td class="action-buttons">
            <button class="btn btn-edit"><i class="fas fa-edit"></i> Edit</button>
            <button class="btn btn-delete"><i class="fas fa-trash"></i> Hapus</button>
        </td>
    `;

    tbody.appendChild(newRow);

    // Add event listeners to new buttons
    addButtonEventListeners(newRow);
    
    // Update arrays
    allRows.push(newRow);
    
    // Re-filter based on current search
    handleSearch(searchInput.value);

    alert(`Akun ${username} berhasil ditambahkan!`);
}

// Add event listeners to existing rows
function addButtonEventListenersToExistingRows() {
    allRows.forEach(row => {
        addButtonEventListeners(row);
    });
}

// Add event listeners to buttons in a row
function addButtonEventListeners(row) {
    const editBtn = row.querySelector('.btn-edit');
    const deleteBtn = row.querySelector('.btn-delete');

    editBtn.addEventListener('click', function() {
        editAccount(row);
    });

    deleteBtn.addEventListener('click', function() {
        deleteAccount(row);
    });
}

// Edit account function
function editAccount(row) {
    const fullname = row.querySelector('td[data-field="fullname"]').textContent.trim();
    const username = row.querySelector('td[data-field="username"]').textContent.trim();
    const roleText = row.querySelector('.role-badge').textContent.trim().toLowerCase();

    // Switch to form
    switchToAddForm();

    // Pre-fill form
    document.getElementById('fullname').value = fullname;
    document.getElementById('username').value = username;
    document.getElementById('role').value = roleText;

    // Set edit mode
    editMode = true;
    editingRow = row;

    // Change form title and button
    document.querySelector('.form-title').textContent = 'Edit Akun';
    saveBtn.innerHTML = '<i class="fas fa-save"></i> Update';

    // Clear password fields for security
    document.getElementById('password').value = '';
    document.getElementById('confirm-password').value = '';
    
    // Update select color
    updateSelectColor(document.getElementById('role'));
}

// Delete account function
function deleteAccount(row) {
    const username = row.querySelector('td[data-field="username"]').textContent.trim();

    if (confirm(`Apakah Anda yakin ingin menghapus akun ${username}?`)) {
        // Remove from arrays
        const rowIndex = allRows.indexOf(row);
        if (rowIndex > -1) {
            allRows.splice(rowIndex, 1);
        }
        
        const filteredIndex = filteredRows.indexOf(row);
        if (filteredIndex > -1) {
            filteredRows.splice(filteredIndex, 1);
        }
        
        // Remove from DOM
        row.remove();
        
        // Update pagination
        updatePagination();
        
        alert(`Akun ${username} berhasil dihapus!`);
    }
}

// Update select color based on value
function updateSelectColor(select) {
    if (select.value) {
        select.style.color = '#43a047';
    } else {
        select.style.color = '#757575';
    }
}

// Validate password match
function validatePasswordMatch() {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm-password');
    
    if (confirmPassword.value && confirmPassword.value !== password) {
        confirmPassword.setCustomValidity('Password tidak cocok');
    } else {
        confirmPassword.setCustomValidity('');
    }
}

// Animation cleanup
function removeAnimationClass(element, className) {
    setTimeout(() => {
        element.classList.remove(className);
    }, 300);
}

// Clean up animations on tab switches
listTab.addEventListener('click', function() {
    if (accountListContainer.classList.contains('fade-in')) {
        removeAnimationClass(accountListContainer, 'fade-in');
    }
});

addTab.addEventListener('click', function() {
    if (accountFormContainer.classList.contains('fade-in')) {
        removeAnimationClass(accountFormContainer, 'fade-in');
    }
});

// Handle window resize for responsive behavior
window.addEventListener('resize', function() {
    updatePagination();
});