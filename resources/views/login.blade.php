<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventory Sekolah - Login & Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <div class="container">
        <header>
            <h1>Sistem Inventory Sekolah</h1>
            <p style="color: var(--text-secondary)">Sistem Manajemen Barang & Transaksi</p>
        </header>

        <!-- Auth Section -->
        <section id="auth-section" class="glass-card" style="max-width: 500px; margin: 0 auto;">
            <div id="login-view">
                <h2 style="margin-bottom: 1.5rem">Login Admin/Petugas</h2>
                <label>Email</label>
                <input type="email" id="login-email" placeholder="admin@sekolah.com">
                <label>Password</label>
                <input type="password" id="login-password" placeholder="********">
                <button class="btn btn-primary" style="width: 100%" onclick="login()">Masuk</button>
                <p style="margin-top: 1rem; text-align: center; color: var(--text-secondary); font-size: 0.875rem">
                    Belum punya akun? <a href="#" onclick="toggleAuthView()" style="color: var(--primary)">Daftar dulu</a>
                </p>
            </div>
            <div id="register-view" class="hidden">
                <h2 style="margin-bottom: 1.5rem">Registrasi Akun Baru</h2>
                <label>Nama Lengkap</label>
                <input type="text" id="reg-name" placeholder="Nama Anda">
                <label>Email</label>
                <input type="email" id="reg-email" placeholder="email@sekolah.com">
                <label>Password</label>
                <input type="password" id="reg-password" placeholder="********">
                <label>Role</label>
                <select id="reg-role">
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                </select>
                <button class="btn btn-primary" style="width: 100%" onclick="register()">Daftar</button>
                <p style="margin-top: 1rem; text-align: center; color: var(--text-secondary); font-size: 0.875rem">
                    Sudah ada akun? <a href="#" onclick="toggleAuthView()" style="color: var(--primary)">Login</a>
                </p>
            </div>
        </section>

        <!-- Dashboard Section -->
        <section id="main-section" class="hidden">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <div>
                    <h2 id="welcome-text">Selamat Datang</h2>
                    <span class="status-badge badge-success" id="user-role-badge">ROLE</span>
                </div>
                <button class="btn btn-primary" style="background: #ef4444" onclick="logout()">Logout</button>
            </div>

            <div class="grid">
                <!-- Categories -->
                <div class="glass-card">
                    <h3>Kelola Kategori</h3>
                    <div style="margin-top: 1rem">
                        <input type="text" id="cat-name" placeholder="Nama Kategori Baru">
                        <button class="btn btn-primary" onclick="addCategory()">Simpan Kategori</button>
                    </div>
                    <ul id="category-list" style="margin-top: 1.5rem; list-style: none;"></ul>
                </div>

                <!-- Transactions -->
                <div class="glass-card">
                    <h3>Catat Transaksi</h3>
                    <div style="margin-top: 1rem">
                        <label>Pilih Barang</label>
                        <select id="trans-item-id"></select>
                        <label>Tipe</label>
                        <select id="trans-type">
                            <option value="peminjaman">Peminjaman (Stok -)</option>
                            <option value="pengembalian">Pengembalian (Stok +)</option>
                        </select>
                        <label>Jumlah</label>
                        <input type="number" id="trans-qty" value="1">
                        <label>Tanggal</label>
                        <input type="date" id="trans-date">
                        <button class="btn btn-primary" onclick="submitTransaction()">Proses Transaksi</button>
                    </div>
                </div>
            </div>

            <!-- Items Section -->
            <div class="glass-card" style="margin-top: 2rem">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem">
                    <h3>Daftar Barang</h3>
                    <div style="display: flex; gap: 1rem">
                        <input type="text" id="search-q" placeholder="Cari barang..." style="margin-bottom: 0" onkeyup="searchItems()">
                        <button class="btn btn-primary" onclick="showItemModal()">+ Tambah Barang</button>
                    </div>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="item-table-body"></tbody>
                </table>
            </div>

            <!-- History Section -->
            <div class="glass-card" style="margin-top: 2rem">
                <h3>Riwayat Peminjaman & Pengembalian</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Petugas</th>
                            <th>Barang</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody id="history-table-body"></tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Simple Item Modal -->
    <div id="item-modal" class="hidden" style="position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); display:flex; align-items:center; justify-content:center; z-index:100;">
        <div class="glass-card" style="width: 400px;">
            <h3>Tambah/Edit Barang</h3>
            <div style="margin-top: 1rem">
                <label>Kategori</label>
                <select id="modal-cat-id"></select>
                <label>Nama Barang</label>
                <input type="text" id="modal-item-name">
                <label>Stok Awal</label>
                <input type="number" id="modal-item-stock">
                <label>Foto (Optional)</label>
                <input type="file" id="modal-item-photo" accept="image/*">
                <div style="display: flex; gap: 1rem; margin-top: 1rem">
                    <button class="btn btn-primary" onclick="saveItem()">Simpan</button>
                    <button class="btn" style="background: #334155" onclick="hideItemModal()">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const API_URL = '/api';
        let token = localStorage.getItem('token');

        function toggleAuthView() {
            document.getElementById('login-view').classList.toggle('hidden');
            document.getElementById('register-view').classList.toggle('hidden');
        }

        async function login() {
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;

            try {
                const res = await fetch(`${API_URL}/login`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });
                const data = await res.json();
                if (res.ok) {
                    token = data.access_token;
                    localStorage.setItem('token', token);
                    localStorage.setItem('user', JSON.stringify(data.user));
                    showDashboard();
                } else {
                    alert(data.message || 'Login Gagal');
                }
            } catch (err) { alert('Terjadi kesalahan koneksi'); }
        }

        async function register() {
            const name = document.getElementById('reg-name').value;
            const email = document.getElementById('reg-email').value;
            const password = document.getElementById('reg-password').value;
            const role = document.getElementById('reg-role').value;

            try {
                const res = await fetch(`${API_URL}/register`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name, email, password, role })
                });
                const data = await res.json();
                if (res.ok) {
                    alert('Berhasil daftar! Silakan login.');
                    toggleAuthView();
                } else {
                    alert(JSON.stringify(data.errors || data.message));
                }
            } catch (err) { alert('Terjadi kesalahan koneksi'); }
        }

        function logout() {
            localStorage.removeItem('token');
            location.reload();
        }

        function showDashboard() {
            document.getElementById('auth-section').classList.add('hidden');
            document.getElementById('main-section').classList.remove('hidden');
            
            const user = JSON.parse(localStorage.getItem('user'));
            document.getElementById('welcome-text').innerText = `Selamat Datang, ${user.name}`;
            document.getElementById('user-role-badge').innerText = user.role.toUpperCase();
            
            refreshAll();
        }

        function refreshAll() {
            loadCategories();
            loadItems();
            loadHistory();
        }

        async function apiFetch(endpoint, options = {}) {
            options.headers = {
                ...options.headers,
                'Authorization': `Bearer ${token}`
            };
            return fetch(`${API_URL}/${endpoint}`, options).then(res => res.json());
        }

        async function loadCategories() {
            const cats = await apiFetch('categories');
            const list = document.getElementById('category-list');
            const select = document.getElementById('modal-cat-id');
            list.innerHTML = '';
            select.innerHTML = '<option value="">Pilih Kategori</option>';
            
            if (Array.isArray(cats)) {
                cats.forEach(c => {
                    list.innerHTML += `<li style="display:flex; justify-content:space-between; margin-bottom:0.5rem">
                        <span>${c.name}</span>
                        <button onclick="deleteCategory(${c.id})" style="color:#ef4444; border:none; background:none; cursor:pointer">Hapus</button>
                    </li>`;
                    select.innerHTML += `<option value="${c.id}">${c.name}</option>`;
                });
            }
        }

        async function loadItems() {
            const items = await apiFetch('items');
            renderItems(items);
            
            const transSelect = document.getElementById('trans-item-id');
            transSelect.innerHTML = '<option value="">Pilih Barang</option>';
            if (Array.isArray(items)) {
                items.forEach(i => {
                    transSelect.innerHTML += `<option value="${i.id}">${i.name} (Stok: ${i.stock})</option>`;
                });
            }
        }

        function renderItems(items) {
            const tbody = document.getElementById('item-table-body');
            tbody.innerHTML = '';
            if (Array.isArray(items)) {
                items.forEach(i => {
                    tbody.innerHTML += `<tr>
                        <td><img src="${i.photo ? '/storage/'+i.photo : 'https://placehold.co/50'}" class="item-img"></td>
                        <td>${i.name}</td>
                        <td>${i.category ? i.category.name : '-'}</td>
                        <td>${i.stock}</td>
                        <td><button onclick="deleteItem(${i.id})" style="color:#ef4444; border:none; background:none; cursor:pointer">Hapus</button></td>
                    </tr>`;
                });
            }
        }

        async function loadHistory() {
            const logs = await apiFetch('transactions/history');
            const tbody = document.getElementById('history-table-body');
            tbody.innerHTML = '';
            if (Array.isArray(logs)) {
                logs.forEach(l => {
                    tbody.innerHTML += `<tr>
                        <td>${l.transaction_date}</td>
                        <td>${l.user.name}</td>
                        <td>${l.item.name}</td>
                        <td><span class="status-badge ${l.type === 'peminjaman' ? 'badge-danger' : 'badge-success'}">${l.type.toUpperCase()}</span></td>
                        <td>${l.quantity}</td>
                    </tr>`;
                });
            }
        }

        async function addCategory() {
            const name = document.getElementById('cat-name').value;
            await apiFetch('categories', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name })
            });
            document.getElementById('cat-name').value = '';
            loadCategories();
        }

        async function deleteCategory(id) {
            if (!confirm('Hapus kategori ini?')) return;
            await apiFetch(`categories/${id}`, { method: 'DELETE' });
            loadCategories();
        }

        async function deleteItem(id) {
            if (!confirm('Hapus barang ini?')) return;
            await apiFetch(`items/${id}`, { method: 'DELETE' });
            loadItems();
        }

        function showItemModal() { document.getElementById('item-modal').style.display = 'flex'; }
        function hideItemModal() { document.getElementById('item-modal').style.display = 'none'; }

        async function saveItem() {
            const catId = document.getElementById('modal-cat-id').value;
            const name = document.getElementById('modal-item-name').value;
            const stock = document.getElementById('modal-item-stock').value;
            const photo = document.getElementById('modal-item-photo').files[0];

            const formData = new FormData();
            formData.append('category_id', catId);
            formData.append('name', name);
            formData.append('stock', stock);
            if (photo) formData.append('photo', photo);

            await apiFetch('items', {
                method: 'POST',
                body: formData
            });
            
            hideItemModal();
            refreshAll();
        }

        async function submitTransaction() {
            const itemId = document.getElementById('trans-item-id').value;
            const type = document.getElementById('trans-type').value;
            const qty = document.getElementById('trans-qty').value;
            const date = document.getElementById('trans-date').value;

            const res = await apiFetch('transactions', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ item_id: itemId, type, quantity: qty, transaction_date: date })
            });

            if (res.message) alert(res.message);
            refreshAll();
        }

        async function searchItems() {
            const q = document.getElementById('search-q').value;
            if (!q) { loadItems(); return; }
            const items = await apiFetch(`items/search?q=${q}`);
            renderItems(items);
        }

        // Auto Login if token exists
        if (token) showDashboard();
    </script>
</body>
</html>
