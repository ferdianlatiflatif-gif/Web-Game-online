<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Game Online</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    // Check session - validasi user sudah login
    session_start();
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
        header('Location: login.php');
        exit();
    }
    ?>
    
    <div class="container">
        <header>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div>
                    <h1>🎮 Toko Game Online</h1>
                    <p>Platform jual-beli game digital terlengkap</p>
                </div>
                <div style="text-align: right; color: white; font-size: 14px;">
                    <p>Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></strong></p>
                    <a href="process_logout.php" style="color: #ff6b6b; text-decoration: none; font-weight: bold; margin-top: 8px; display: inline-block;">🚪 Logout</a>
                </div>
            </div>
            <nav>
                <button class="nav-btn" onclick="tampilkanSection('daftar')">Daftar Produk</button>
                <button class="nav-btn" onclick="tampilkanSection('tambah')">Tambah Produk</button>
                <button class="nav-btn" onclick="tampilkanSection('transaksi')">Riwayat Transaksi</button>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="manage_users.php" class="nav-btn" style="text-decoration: none;">👥 Manajemen User</a>
                <?php endif; ?>
            </nav>
        </header>

        <!-- Section Daftar Produk -->
        <div id="daftar" class="section active">
            <div class="search-container">
                <input type="text" id="cariInput" placeholder="Cari game berdasarkan nama, genre, atau developer...">
                <button onclick="cariProduk()">Cari</button>
                <button onclick="tampilkanSemuaProduk()">Reset</button>
            </div>
            <div id="produk-list"></div>
        </div>

        <!-- Section Tambah Produk -->
        <div id="tambah" class="section">
            <div class="form-container">
                <h2>Tambah Produk Game Baru</h2>
                <div id="tambah-message"></div>
                <form id="formTambah" onsubmit="handleTambahProduk(event)">
                    <div class="form-group">
                        <label for="nama">Nama Game:</label>
                        <input type="text" id="nama" name="nama" required>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi:</label>
                        <textarea id="deskripsi" name="deskripsi" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="harga">Harga (Rp):</label>
                        <input type="number" id="harga" name="harga" step="1000" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="genre">Genre:</label>
                        <select id="genre" name="genre" required>
                            <option value="">Pilih Genre</option>
                            <option value="Action">Action</option>
                            <option value="RPG">RPG</option>
                            <option value="Strategy">Strategy</option>
                            <option value="Sports">Sports</option>
                            <option value="Puzzle">Puzzle</option>
                            <option value="Adventure">Adventure</option>
                            <option value="Simulation">Simulation</option>
                            <option value="FPS">FPS</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="platform">Platform:</label>
                        <select id="platform" name="platform" required>
                            <option value="">Pilih Platform</option>
                            <option value="PC">PC</option>
                            <option value="PlayStation">PlayStation</option>
                            <option value="Xbox">Xbox</option>
                            <option value="Nintendo">Nintendo Switch</option>
                            <option value="Mobile">Mobile</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="stok">Stok:</label>
                        <input type="number" id="stok" name="stok" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="developer">Developer:</label>
                        <input type="text" id="developer" name="developer" required>
                    </div>

                    <div class="form-group">
                        <label for="rating">Rating (0-10):</label>
                        <input type="number" id="rating" name="rating" step="0.1" min="0" max="10" required>
                    </div>

                    <div class="form-group">
                        <label for="gambar">URL Gambar:</label>
                        <input type="text" id="gambar" name="gambar" placeholder="https://example.com/game.jpg">
                    </div>

                    <button type="submit" class="btn btn-primary">Tambah Produk</button>
                </form>
            </div>
        </div>

        <!-- Section Edit Produk -->
        <div id="edit" class="section">
            <div class="form-container">
                <h2>Edit Produk Game</h2>
                <div id="edit-message"></div>
                <form id="formEdit" onsubmit="handleEditProduk(event)">
                    <input type="hidden" id="editId" name="editId">

                    <div class="form-group">
                        <label for="editNama">Nama Game:</label>
                        <input type="text" id="editNama" name="editNama" required>
                    </div>

                    <div class="form-group">
                        <label for="editDeskripsi">Deskripsi:</label>
                        <textarea id="editDeskripsi" name="editDeskripsi" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="editHarga">Harga (Rp):</label>
                        <input type="number" id="editHarga" name="editHarga" step="1000" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="editGenre">Genre:</label>
                        <select id="editGenre" name="editGenre" required>
                            <option value="">Pilih Genre</option>
                            <option value="Action">Action</option>
                            <option value="RPG">RPG</option>
                            <option value="Strategy">Strategy</option>
                            <option value="Sports">Sports</option>
                            <option value="Puzzle">Puzzle</option>
                            <option value="Adventure">Adventure</option>
                            <option value="Simulation">Simulation</option>
                            <option value="FPS">FPS</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="editPlatform">Platform:</label>
                        <select id="editPlatform" name="editPlatform" required>
                            <option value="">Pilih Platform</option>
                            <option value="PC">PC</option>
                            <option value="PlayStation">PlayStation</option>
                            <option value="Xbox">Xbox</option>
                            <option value="Nintendo">Nintendo Switch</option>
                            <option value="Mobile">Mobile</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="editStok">Stok:</label>
                        <input type="number" id="editStok" name="editStok" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="editDeveloper">Developer:</label>
                        <input type="text" id="editDeveloper" name="editDeveloper" required>
                    </div>

                    <div class="form-group">
                        <label for="editRating">Rating (0-10):</label>
                        <input type="number" id="editRating" name="editRating" step="0.1" min="0" max="10" required>
                    </div>

                    <div class="form-group">
                        <label for="editGambar">URL Gambar:</label>
                        <input type="text" id="editGambar" name="editGambar" placeholder="https://example.com/game.jpg">
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <button type="button" class="btn btn-warning" onclick="tampilkanSection('daftar')">Batal</button>
                </form>
            </div>
        </div>

        <!-- Section Beli Produk -->
        <div id="beli" class="section">
            <div class="form-container">
                <h2>Beli Game</h2>
                <div id="beli-message"></div>
                <form id="formBeli" onsubmit="handleBeliProduk(event)">
                    <input type="hidden" id="beliProductId" name="beliProductId">
                    <input type="hidden" id="beliProductNama" name="beliProductNama">
                    <input type="hidden" id="beliProductHarga" name="beliProductHarga">

                    <div class="form-group">
                        <label>Produk: <strong id="beliProductDisplay"></strong></label>
                    </div>

                    <div class="form-group">
                        <label>Harga per item: <strong id="beliHargaDisplay"></strong></label>
                    </div>

                    <div class="form-group">
                        <label for="beliJumlah">Jumlah:</label>
                        <input type="number" id="beliJumlah" name="beliJumlah" min="1" value="1" required onchange="hitungTotalBeli()">
                    </div>

                    <div class="form-group">
                        <label>Total Harga: <strong id="beliTotalDisplay">Rp 0</strong></label>
                    </div>

                    <div class="form-group">
                        <label for="beliNama">Nama Pembeli:</label>
                        <input type="text" id="beliNama" name="beliNama" required>
                    </div>

                    <div class="form-group">
                        <label for="beliNoTelepon">Nomor Telepon:</label>
                        <input type="tel" id="beliNoTelepon" name="beliNoTelepon" required>
                    </div>

                    <div class="form-group">
                        <label for="beliAlamat">Alamat:</label>
                        <textarea id="beliAlamat" name="beliAlamat" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-success">Konfirmasi Pembelian</button>
                    <button type="button" class="btn btn-warning" onclick="tampilkanSection('daftar')">Batal</button>
                </form>
            </div>
        </div>

        <!-- Section Riwayat Transaksi -->
        <div id="transaksi" class="section">
            <div class="form-container">
                <h2>Riwayat Transaksi</h2>
                <div id="transaksi-list"></div>
            </div>
        </div>
    </div>

    <script>
        // Tampilkan section
        function tampilkanSection(section) {
            const sections = document.querySelectorAll('.section');
            sections.forEach(s => s.classList.remove('active'));
            document.getElementById(section).classList.add('active');

            if (section === 'daftar') {
                tampilkanSemuaProduk();
            } else if (section === 'transaksi') {
                tampilkanRiwayatTransaksi();
            }
        }

        // Tampilkan semua produk
        function tampilkanSemuaProduk() {
            fetch('get_produk.php')
                .then(response => response.json())
                .then(data => {
                    const listDiv = document.getElementById('produk-list');
                    if (data.length === 0) {
                        listDiv.innerHTML = '<div class="empty-state">Belum ada produk tersedia</div>';
                        return;
                    }

                    let html = '<div class="products-grid">';
                    data.forEach(produk => {
                        const stokClass = produk.stok < 5 ? 'low' : '';
                        html += `
                            <div class="product-card">
                                <div class="product-image">
                                    ${produk.gambar_url ? `<img src="${produk.gambar_url}" alt="${produk.nama_game}">` : 'Gambar tidak tersedia'}
                                </div>
                                <div class="product-name">${produk.nama_game}</div>
                                <div class="product-info">
                                    <strong>Genre:</strong> ${produk.genre}<br>
                                    <strong>Platform:</strong> ${produk.platform}<br>
                                    <strong>Developer:</strong> ${produk.developer}<br>
                                    <strong>Rating:</strong> ⭐ ${produk.rating}/10
                                </div>
                                <div class="product-price">Rp ${new Intl.NumberFormat('id-ID').format(produk.harga)}</div>
                                <div class="product-stok ${stokClass}">Stok: ${produk.stok}</div>
                                <p style="font-size: 13px; color: #666; margin-bottom: 10px;">${produk.deskripsi}</p>
                                <div class="product-actions">
                                    <button class="btn-buy" onclick="bukaBeli(${produk.id}, '${produk.nama_game}', ${produk.harga})">Beli</button>
                                    <button class="btn-edit" onclick="bukaEdit(${produk.id})">Edit</button>
                                    <button class="btn-delete" onclick="hapusProdukConfirm(${produk.id})">Hapus</button>
                                </div>
                            </div>
                        `;
                    });
                    html += '</div>';
                    listDiv.innerHTML = html;
                })
                .catch(error => console.error('Error:', error));
        }

        // Cari produk
        function cariProduk() {
            const keyword = document.getElementById('cariInput').value;
            if (!keyword.trim()) {
                tampilkanSemuaProduk();
                return;
            }

            fetch('search_produk.php?q=' + encodeURIComponent(keyword))
                .then(response => response.json())
                .then(data => {
                    const listDiv = document.getElementById('produk-list');
                    if (data.length === 0) {
                        listDiv.innerHTML = '<div class="empty-state">Tidak ada produk yang sesuai dengan pencarian</div>';
                        return;
                    }

                    let html = '<div class="products-grid">';
                    data.forEach(produk => {
                        const stokClass = produk.stok < 5 ? 'low' : '';
                        html += `
                            <div class="product-card">
                                <div class="product-image">
                                    ${produk.gambar_url ? `<img src="${produk.gambar_url}" alt="${produk.nama_game}">` : 'Gambar tidak tersedia'}
                                </div>
                                <div class="product-name">${produk.nama_game}</div>
                                <div class="product-info">
                                    <strong>Genre:</strong> ${produk.genre}<br>
                                    <strong>Platform:</strong> ${produk.platform}<br>
                                    <strong>Developer:</strong> ${produk.developer}<br>
                                    <strong>Rating:</strong> ⭐ ${produk.rating}/10
                                </div>
                                <div class="product-price">Rp ${new Intl.NumberFormat('id-ID').format(produk.harga)}</div>
                                <div class="product-stok ${stokClass}">Stok: ${produk.stok}</div>
                                <p style="font-size: 13px; color: #666; margin-bottom: 10px;">${produk.deskripsi}</p>
                                <div class="product-actions">
                                    <button class="btn-buy" onclick="bukaBeli(${produk.id}, '${produk.nama_game}', ${produk.harga})">Beli</button>
                                    <button class="btn-edit" onclick="bukaEdit(${produk.id})">Edit</button>
                                    <button class="btn-delete" onclick="hapusProdukConfirm(${produk.id})">Hapus</button>
                                </div>
                            </div>
                        `;
                    });
                    html += '</div>';
                    listDiv.innerHTML = html;
                })
                .catch(error => console.error('Error:', error));
        }

        // Handle tambah produk
        function handleTambahProduk(event) {
            event.preventDefault();
            const formData = new FormData(document.getElementById('formTambah'));

            fetch('process_tambah.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const messageDiv = document.getElementById('tambah-message');
                if (data.status === 'success') {
                    messageDiv.innerHTML = `<div class="message success">${data.message}</div>`;
                    document.getElementById('formTambah').reset();
                    setTimeout(() => {
                        tampilkanSection('daftar');
                        tampilkanSemuaProduk();
                    }, 1500);
                } else {
                    messageDiv.innerHTML = `<div class="message error">${data.message}</div>`;
                }
            })
            .catch(error => {
                document.getElementById('tambah-message').innerHTML = `<div class="message error">Error: ${error}</div>`;
            });
        }

        // Buka form edit
        function bukaEdit(id) {
            fetch('get_produk.php?id=' + id)
                .then(response => response.json())
                .then(produk => {
                    document.getElementById('editId').value = produk.id;
                    document.getElementById('editNama').value = produk.nama_game;
                    document.getElementById('editDeskripsi').value = produk.deskripsi;
                    document.getElementById('editHarga').value = produk.harga;
                    document.getElementById('editGenre').value = produk.genre;
                    document.getElementById('editPlatform').value = produk.platform;
                    document.getElementById('editStok').value = produk.stok;
                    document.getElementById('editDeveloper').value = produk.developer;
                    document.getElementById('editRating').value = produk.rating;
                    document.getElementById('editGambar').value = produk.gambar_url;

                    tampilkanSection('edit');
                })
                .catch(error => console.error('Error:', error));
        }

        // Handle edit produk
        function handleEditProduk(event) {
            event.preventDefault();
            const formData = new FormData(document.getElementById('formEdit'));

            fetch('process_edit.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const messageDiv = document.getElementById('edit-message');
                if (data.status === 'success') {
                    messageDiv.innerHTML = `<div class="message success">${data.message}</div>`;
                    setTimeout(() => {
                        tampilkanSection('daftar');
                        tampilkanSemuaProduk();
                    }, 1500);
                } else {
                    messageDiv.innerHTML = `<div class="message error">${data.message}</div>`;
                }
            })
            .catch(error => {
                document.getElementById('edit-message').innerHTML = `<div class="message error">Error: ${error}</div>`;
            });
        }

        // Hapus produk dengan konfirmasi
        function hapusProdukConfirm(id) {
            if (confirm('Yakin ingin menghapus produk ini?')) {
                fetch('process_hapus.php?id=' + id)
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            alert(data.message);
                            tampilkanSemuaProduk();
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }
        }

        // Buka form beli
        function bukaBeli(id, nama, harga) {
            document.getElementById('beliProductId').value = id;
            document.getElementById('beliProductNama').value = nama;
            document.getElementById('beliProductHarga').value = harga;
            document.getElementById('beliProductDisplay').textContent = nama;
            document.getElementById('beliHargaDisplay').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(harga);
            document.getElementById('beliJumlah').value = 1;
            hitungTotalBeli();
            tampilkanSection('beli');
        }

        // Hitung total beli
        function hitungTotalBeli() {
            const jumlah = parseInt(document.getElementById('beliJumlah').value) || 1;
            const harga = parseInt(document.getElementById('beliProductHarga').value);
            const total = jumlah * harga;
            document.getElementById('beliTotalDisplay').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        }

        // Handle beli produk
        function handleBeliProduk(event) {
            event.preventDefault();
            const formData = new FormData(document.getElementById('formBeli'));

            fetch('process_beli.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const messageDiv = document.getElementById('beli-message');
                if (data.status === 'success') {
                    messageDiv.innerHTML = `<div class="message success">${data.message}</div>`;
                    document.getElementById('formBeli').reset();
                    setTimeout(() => {
                        tampilkanSection('transaksi');
                        tampilkanRiwayatTransaksi();
                    }, 1500);
                } else {
                    messageDiv.innerHTML = `<div class="message error">${data.message}</div>`;
                }
            })
            .catch(error => {
                document.getElementById('beli-message').innerHTML = `<div class="message error">Error: ${error}</div>`;
            });
        }

        // Tampilkan riwayat transaksi
        function tampilkanRiwayatTransaksi() {
            fetch('get_transaksi.php')
                .then(response => response.json())
                .then(data => {
                    const listDiv = document.getElementById('transaksi-list');
                    if (data.length === 0) {
                        listDiv.innerHTML = '<div class="empty-state">Belum ada transaksi</div>';
                        return;
                    }

                    let html = '<table class="table"><thead><tr><th>No</th><th>Game</th><th>Pembeli</th><th>Jumlah</th><th>Total Harga</th><th>Tanggal</th><th>Status</th></tr></thead><tbody>';
                    data.forEach((transaksi, index) => {
                        const tanggal = new Date(transaksi.tanggal_transaksi).toLocaleDateString('id-ID');
                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${transaksi.nama_game}</td>
                                <td>${transaksi.nama_pembeli}</td>
                                <td>${transaksi.jumlah}</td>
                                <td>Rp ${new Intl.NumberFormat('id-ID').format(transaksi.total_harga)}</td>
                                <td>${tanggal}</td>
                                <td>${transaksi.status}</td>
                            </tr>
                        `;
                    });
                    html += '</tbody></table>';
                    listDiv.innerHTML = html;
                })
                .catch(error => console.error('Error:', error));
        }

        // Load produk saat halaman dimuat
        window.addEventListener('load', tampilkanSemuaProduk);
    </script>
</body>
</html>
