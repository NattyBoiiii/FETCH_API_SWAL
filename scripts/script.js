document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('usersTableBody')) {
        loadUsers();
        initializeSearch();
        initializeAddUserModal();
    }
    
    if (document.getElementById('registerForm')) {
        initializeRegisterForm();
    }
});

function loadUsers() {
    fetch('api.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=get_users'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayUsers(data.users);
        } else {
            showError('Failed to load users: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Failed to load users');
    });
}

function displayUsers(users) {
    const tbody = document.getElementById('usersTableBody');
    tbody.innerHTML = '';
    
    users.forEach(user => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${user.user_id}</td>
            <td>${user.username}</td>
            <td>${user.first_name}</td>
            <td>${user.last_name}</td>
            <td><span class="badge ${user.is_admin ? 'bg-danger' : 'bg-secondary'}">${user.is_admin ? 'Admin' : 'User'}</span></td>
            <td>${new Date(user.created_at).toLocaleDateString()}</td>
        `;
        tbody.appendChild(row);
    });
}

function initializeSearch() {
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchBtn');
    
    if (searchInput && searchBtn) {
        searchBtn.addEventListener('click', performSearch);
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });
    }
}

function performSearch() {
    const searchTerm = document.getElementById('searchInput').value;
    
    fetch('api.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=search_users&search=${encodeURIComponent(searchTerm)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayUsers(data.users);
        } else {
            showError('Search failed: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Search failed');
    });
}

function initializeAddUserModal() {
    const saveBtn = document.getElementById('saveUserBtn');
    if (saveBtn) {
        saveBtn.addEventListener('click', addUser);
    }
}

function addUser() {
    const form = document.getElementById('addUserForm');
    const formData = new FormData(form);
    formData.append('action', 'add_user');
    
    const username = formData.get('username');
    const firstName = formData.get('first_name');
    const lastName = formData.get('last_name');
    const password = formData.get('password');
    const confirmPassword = formData.get('confirm_password');
    
    if (!username || !firstName || !lastName || !password || !confirmPassword) {
        showError('All fields are required');
        return;
    }
    
    if (password !== confirmPassword) {
        showError('Passwords do not match');
        return;
    }
    
    if (password.length < 8) {
        showError('Password must be at least 8 characters long');
        return;
    }
    
    fetch('api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccess('User added successfully!');
            form.reset();
            bootstrap.Modal.getInstance(document.getElementById('addUserModal')).hide();
            loadUsers();
        } else {
            showError(data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Failed to add user');
    });
}

function initializeRegisterForm() {
    const form = document.getElementById('registerForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            const password = formData.get('password');
            const confirmPassword = formData.get('confirm_password');
            
            if (password !== confirmPassword) {
                showError('Passwords do not match');
                return;
            }
            
            if (password.length < 8) {
                showError('Password must be at least 8 characters long');
                return;
            }
            
            form.submit();
        });
    }
}

function showUserList() {
    fetch('api.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=get_users'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            let userList = '<div class="text-start">';
            data.users.forEach(user => {
                userList += `<p><strong>${user.username}</strong> - ${user.first_name} ${user.last_name} (${user.is_admin ? 'Admin' : 'User'})</p>`;
            });
            userList += '</div>';
            
            Swal.fire({
                title: 'All Users',
                html: userList,
                width: '600px',
                showConfirmButton: true,
                confirmButtonText: 'Close'
            });
        } else {
            showError('Failed to load user list');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Failed to load user list');
    });
}

function showSuccess(message) {
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: message,
        timer: 3000,
        showConfirmButton: false
    });
}

function showError(message) {
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: message
    });
}

function showWarning(message) {
    Swal.fire({
        icon: 'warning',
        title: 'Warning!',
        text: message
    });
}

function showInfo(message) {
    Swal.fire({
        icon: 'info',
        title: 'Info',
        text: message
    });
}